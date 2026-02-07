<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilyMember;
use App\Notifications\FamilyMemberApprovedNotification;
use App\Notifications\FamilyMemberRejectedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FamilyMemberApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = FamilyMember::with(['user', 'approver'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('approval_status', $request->status);
        }

        // Search by name or NIK
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $familyMembers = $query->paginate(15);

        // Statistics
        $stats = [
            'total' => FamilyMember::count(),
            'pending' => FamilyMember::pending()->count(),
            'approved' => FamilyMember::approved()->count(),
            'rejected' => FamilyMember::rejected()->count(),
        ];

        return view('admin.family-member-approvals.index', compact('familyMembers', 'stats'));
    }

    public function show(FamilyMember $familyMember)
    {
        $familyMember->load(['user', 'approver']);

        return view('admin.family-member-approvals.show', compact('familyMember'));
    }

    public function approve(Request $request, FamilyMember $familyMember)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500'
        ]);

        $familyMember->update([
            'approval_status' => 'approved',
            'approved_by_email' => Auth::user()->email,
            'approved_at' => now(),
            'rejection_reason' => null
        ]);

        $familyMember->loadMissing('user');
        if ($familyMember->user) {
            $familyMember->user->notify(new FamilyMemberApprovedNotification($familyMember));
        }

        return redirect()->route('admin.family-member-approvals.index')
            ->with('success', "Anggota keluarga {$familyMember->name} telah disetujui!");
    }

    public function reject(Request $request, FamilyMember $familyMember)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi'
        ]);

        $familyMember->loadMissing('user');

        // Send email notification first, then delete the data so the NIK can be re-submitted.
        if ($familyMember->user) {
            $familyMember->user->notify(new FamilyMemberRejectedNotification(
                familyMemberName: $familyMember->name,
                familyMemberNik: $familyMember->nik,
                rejectionReason: $request->rejection_reason,
                rejectedByName: Auth::user()->name,
            ));
        }

        // Clean up uploaded document
        if ($familyMember->supporting_document) {
            Storage::disk('public')->delete($familyMember->supporting_document);
        }

        // Hard delete from DB to avoid duplicate NIK constraint issues on re-submission
        $familyMember->delete();

        return redirect()->route('admin.family-member-approvals.index')
            ->with('success', "Anggota keluarga {$familyMember->name} telah ditolak dan dihapus. Notifikasi email telah dikirim.");
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'family_member_niks' => 'required|array',
            'family_member_niks.*' => 'exists:family_members,nik'
        ]);

        $members = FamilyMember::with('user')
            ->whereIn('nik', $request->family_member_niks)
            ->where('approval_status', 'pending')
            ->get();

        $count = FamilyMember::whereIn('nik', $members->pluck('nik'))
            ->update([
                'approval_status' => 'approved',
                'approved_by_email' => Auth::user()->email,
                'approved_at' => now(),
                'rejection_reason' => null
            ]);

        foreach ($members as $member) {
            if ($member->user) {
                $member->user->notify(new FamilyMemberApprovedNotification($member));
            }
        }

        return redirect()->route('admin.family-member-approvals.index')
            ->with('success', "{$count} anggota keluarga telah disetujui!");
    }

    public function downloadDocument(FamilyMember $familyMember)
    {
        if (!$familyMember->supporting_document) {
            abort(404, 'Dokumen tidak ditemukan');
        }

        $filePath = storage_path('app/public/' . $familyMember->supporting_document);

        if (!file_exists($filePath)) {
            abort(404, 'File dokumen tidak ditemukan');
        }

        return response()->download($filePath);
    }
}
