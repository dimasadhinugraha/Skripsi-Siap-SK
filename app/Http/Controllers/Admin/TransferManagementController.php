<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransferRequest;
use App\Notifications\TransferApprovedNotification;
use App\Notifications\TransferRejectedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransferManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $requests = TransferRequest::with(['familyMember.user', 'requester', 'approver'])
            ->latest()
            ->get();

        $stats = [
            'total' => $requests->count(),
            'pending' => $requests->where('status', TransferRequest::STATUS_PENDING)->count(),
            'approved' => $requests->where('status', TransferRequest::STATUS_APPROVED)->count(),
            'rejected' => $requests->where('status', TransferRequest::STATUS_REJECTED)->count(),
        ];

        return view('admin.transfer-requests.index', compact('requests', 'stats'));
    }

    public function show(TransferRequest $transferRequest)
    {
        $transferRequest->load(['familyMember.user', 'requester', 'approver']);
        return view('admin.transfer-requests.show', compact('transferRequest'));
    }

    public function approve(Request $request, TransferRequest $transferRequest)
    {
        if ($transferRequest->status !== TransferRequest::STATUS_PENDING) {
            return back()->with('warning', 'Permintaan sudah diproses sebelumnya.');
        }

        DB::beginTransaction();
        try {
            // Update transfer request status
            $transferRequest->update([
                'status' => TransferRequest::STATUS_APPROVED,
                'approved_by_email' => auth()->user()->email,
                'approved_at' => now(),
            ]);

            // Soft delete: Mark the family member as inactive (moved out)
            $transferRequest->familyMember->update([
                'is_active' => false,
            ]);

            // Send notification to the requester
            $transferRequest->requester->notify(new TransferApprovedNotification($transferRequest));

            DB::commit();

            return redirect()
                ->route('admin.transfer-requests.index')
                ->with('success', 'Pengajuan perpindahan berhasil disetujui. Anggota keluarga telah dipindahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, TransferRequest $transferRequest)
    {
        $validated = $request->validate([
            'rejection_reason' => 'nullable|string|max:2000'
        ], [
            'rejection_reason.max' => 'Alasan penolakan maksimal 2000 karakter.'
        ]);

        if ($transferRequest->status !== TransferRequest::STATUS_PENDING) {
            return back()->with('warning', 'Permintaan sudah diproses sebelumnya.');
        }

        DB::beginTransaction();
        try {
            // Update transfer request status
            $transferRequest->update([
                'status' => TransferRequest::STATUS_REJECTED,
                'approved_by_email' => auth()->user()->email,
                'approved_at' => now(),
                'rejection_reason' => $validated['rejection_reason'] ?? null,
            ]);

            // Family member remains active (stays in current family)
            // No changes needed to family_member record

            // Send notification to the requester
            $transferRequest->requester->notify(new TransferRejectedNotification($transferRequest));

            DB::commit();

            return redirect()
                ->route('admin.transfer-requests.index')
                ->with('success', 'Pengajuan perpindahan berhasil ditolak. Anggota keluarga tetap dalam keluarga saat ini.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
