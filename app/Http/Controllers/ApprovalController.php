<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use App\Models\LetterApproval;
use App\Models\User;
use App\Jobs\GenerateLetterPdf;
use App\Services\PdfService;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    // Middleware will be applied via routes

    public function index()
    {
        $user = auth()->user();

        if ($user->isRT()) {
            // RT hanya lihat surat dari warga yang rt_code nya sama dengan RT official ini
            // First find the RT official record for this user
            $rtOfficial = \App\Models\RtRwOfficial::where('user_email', $user->email)
                ->where('type', 'rt')
                ->first();

            if (!$rtOfficial) {
                abort(403, 'RT official record not found');
            }

            $requests = LetterRequest::with(['user.biodata', 'letterType', 'subject'])
                ->where('status', 'pending_rt')
                ->whereHas('user.biodata', function ($query) use ($rtOfficial) {
                    $query->where('rt_code', $rtOfficial->code);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } elseif ($user->isRW()) {
            // RW hanya lihat surat dari warga yang rw_code nya sama dengan RW official ini
            // First find the RW official record for this user
            $rwOfficial = \App\Models\RtRwOfficial::where('user_email', $user->email)
                ->where('type', 'rw')
                ->first();

            if (!$rwOfficial) {
                abort(403, 'RW official record not found');
            }

            $requests = LetterRequest::with(['user.biodata', 'letterType', 'subject'])
                ->where('status', 'pending_rw')
                ->whereHas('user.biodata', function ($query) use ($rwOfficial) {
                    $query->where('rw_code', $rwOfficial->code);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            abort(403);
        }

        return view('approvals.index', compact('requests'));
    }

    public function history()
    {
        $user = auth()->user();

        if ($user->isRT()) {
            // Get letters that have been processed by this RT
            $requests = LetterRequest::with(['user', 'letterType', 'approvals.approver'])
                ->whereHas('approvals', function ($query) use ($user) {
                    $query->where('approved_by_email', $user->email)
                        ->where('approval_level', 'rt');
                })
                ->whereIn('status', ['pending_rw', 'pending_kades', 'approved_final', 'rejected_rt'])
                ->orderBy('rt_processed_at', 'desc')
                ->paginate(10);
        } elseif ($user->isRW()) {
            // Get letters that have been processed by this RW
            $requests = LetterRequest::with(['user', 'letterType', 'approvals.approver'])
                ->whereHas('approvals', function ($query) use ($user) {
                    $query->where('approved_by_email', $user->email)
                        ->where('approval_level', 'rw');
                })
                ->whereIn('status', ['approved_final', 'rejected_rw'])
                ->orderBy('rw_processed_at', 'desc')
                ->paginate(10);
        } else {
            abort(403);
        }

        return view('approvals.history', compact('requests'));
    }

    public function show(LetterRequest $letterRequest)
    {
        $user = auth()->user();

        // Check if user has permission to view this request
        $canView = false;

        if ($user->isRT()) {
            // RT can view pending_rt requests or requests they have processed
            $canView = in_array($letterRequest->status, ['pending_rt', 'pending_rw', 'approved_final', 'rejected_rt']) ||
                $letterRequest->approvals()->where('approved_by_email', $user->email)
                    ->where('approval_level', 'rt')
                    ->exists();
        }

        if ($user->isRW()) {
            // RW can view pending_rw requests or requests they have processed
            $canView = in_array($letterRequest->status, ['pending_rw', 'approved_final', 'rejected_rw']) ||
                $letterRequest->approvals()->where('approved_by_email', $user->email)
                    ->where('approval_level', 'rw')
                    ->exists();
        }

        if (!$canView) {
            abort(403);
        }

        $letterRequest->load(['user.biodata.rt', 'user.biodata.rw', 'letterType', 'approvals.approver', 'subject']);

        return view('approvals.show', compact('letterRequest'));
    }

    public function approve(Request $request, LetterRequest $letterRequest)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500'
        ]);

        $user = auth()->user();
        $approvalLevel = $user->isRT() ? 'rt' : ($user->isRW() ? 'rw' : null);

        if (!$approvalLevel) {
            abort(403);
        }

        $expectedStatus = match ($approvalLevel) {
            'rt' => 'pending_rt',
            'rw' => 'pending_rw',
            default => null,
        };
        if ($expectedStatus && $letterRequest->status !== $expectedStatus) {
            return redirect()->back()->with('error', 'Status surat tidak sesuai untuk diproses pada level ini.');
        }

        // Check if already approved at this level
        $existingApproval = LetterApproval::where('letter_request_number', $letterRequest->request_number)
            ->where('approval_level', $approvalLevel)
            ->first();

        if ($existingApproval) {
            return redirect()->back()->with('error', 'Surat sudah diproses sebelumnya.');
        }

        // Create approval record
        LetterApproval::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'letter_request_number' => $letterRequest->request_number,
            'approved_by_email' => $user->email,
            'approval_level' => $approvalLevel,
            'status' => 'approved',
            'notes' => $request->notes,
        ]);

        // Update letter request status
        if ($approvalLevel === 'rt') {
            $letterRequest->update([
                'status' => 'pending_rw',
                'rt_processed_at' => now(),
            ]);

            // Notify RW that a letter needs approval
            try {
                $requester = $letterRequest->user;
                if ($requester->biodata && $requester->biodata->rw_code) {
                    $rwOfficial = \App\Models\RtRwOfficial::find($requester->biodata->rw_code);
                    if ($rwOfficial && $rwOfficial->user_email) {
                        $rwUser = User::find($rwOfficial->user_email);
                        if ($rwUser && $rwUser->role === 'rw') {
                            $rwUser->notify(new \App\Notifications\NewLetterRequestNotification($letterRequest));
                            \Log::info('RW notified after RT approval', ['rw_user_email' => $rwUser->email, 'letter_request_number' => $letterRequest->request_number]);
                        }
                    }
                }
            } catch (\Throwable $e) {
                \Log::warning('Failed to notify RW after RT approval', [
                    'request_number' => $letterRequest->request_number,
                    'error' => $e->getMessage(),
                ]);
            }

            $message = 'Surat berhasil disetujui. Menunggu persetujuan RW.';
        } elseif ($approvalLevel === 'rw') {
            $letterRequest->update([
                'status' => 'approved_final',
                'rw_processed_at' => now(),
                'final_processed_at' => now(),
            ]);

            // Send notification to user that their letter is approved
            try {
                // Email + Database notification
                $letterRequest->user->notify(new \App\Notifications\LetterApprovedNotification($letterRequest));

                // WhatsApp notification
                $whatsapp = app(\App\Services\WhatsAppService::class);
                if ($whatsapp->isConfigured() && $letterRequest->user->biodata?->phone) {
                    $whatsapp->sendLetterApprovedNotification($letterRequest->user, $letterRequest);
                }
            } catch (\Throwable $e) {
                \Log::warning('Failed to send letter approved notification', [
                    'request_number' => $letterRequest->request_number,
                    'user_email' => $letterRequest->user_email,
                    'error' => $e->getMessage()
                ]);
            }

            $message = 'Surat berhasil disetujui. Notifikasi telah dikirim ke pemohon.';
        }

        return redirect()->route('approvals.index')
            ->with('success', $message ?? 'Surat berhasil disetujui.');
    }

    public function reject(Request $request, LetterRequest $letterRequest)
    {
        $request->validate([
            'notes' => 'required|string|max:500'
        ]);

        $user = auth()->user();
        $approvalLevel = $user->isRT() ? 'rt' : ($user->isRW() ? 'rw' : null);

        if (!$approvalLevel) {
            abort(403);
        }

        $expectedStatus = match ($approvalLevel) {
            'rt' => 'pending_rt',
            'rw' => 'pending_rw',
            default => null,
        };
        if ($expectedStatus && $letterRequest->status !== $expectedStatus) {
            return redirect()->back()->with('error', 'Status surat tidak sesuai untuk diproses pada level ini.');
        }

        // Check if already processed at this level
        $existingApproval = LetterApproval::where('letter_request_number', $letterRequest->request_number)
            ->where('approval_level', $approvalLevel)
            ->first();

        if ($existingApproval) {
            return redirect()->back()->with('error', 'Surat sudah diproses sebelumnya.');
        }

        // Create rejection record
        LetterApproval::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'letter_request_number' => $letterRequest->request_number,
            'approved_by_email' => $user->email,
            'approval_level' => $approvalLevel,
            'status' => 'rejected',
            'notes' => $request->notes,
        ]);

        // Update letter request status
        $letterRequest->update([
            'status' => $approvalLevel === 'rt' ? 'rejected_rt' : 'rejected_rw',
            'rejection_reason' => $request->notes,
            ($approvalLevel . '_processed_at') => now(),
        ]);

        return redirect()->route('approvals.index')
            ->with('success', 'Surat berhasil ditolak.');
    }
}
