<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use App\Models\LetterApproval;
use App\Models\User;
use App\Jobs\GenerateLetterPdf;
use App\Services\PdfService;
use Illuminate\Http\Request;

class KontrolerPersetujuan extends Controller
{
    // Middleware will be applied via routes

    public function index()
    {
        $user = auth()->user();

        if ($user->isRT()) {
            // RT hanya lihat surat dari warga yang rt_id nya sama dengan RT official ini
            // First find the RT official record for this user
            $rtOfficial = \App\Models\RtRwOfficial::where('user_id', $user->id)
                ->where('type', 'rt')
                ->first();
            
            if (!$rtOfficial) {
                abort(403, 'RT official record not found');
            }
            
            $requests = LetterRequest::with(['user.biodata', 'letterType', 'subject'])
                ->where('status', 'pending_rt')
                ->whereHas('user.biodata', function($query) use ($rtOfficial) {
                    $query->where('rt_id', $rtOfficial->id);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } elseif ($user->isRW()) {
            // RW hanya lihat surat dari warga yang rw_id nya sama dengan RW official ini
            // First find the RW official record for this user
            $rwOfficial = \App\Models\RtRwOfficial::where('user_id', $user->id)
                ->where('type', 'rw')
                ->first();
            
            if (!$rwOfficial) {
                abort(403, 'RW official record not found');
            }
            
            $requests = LetterRequest::with(['user.biodata', 'letterType', 'subject'])
                ->where('status', 'pending_rw')
                ->whereHas('user.biodata', function($query) use ($rwOfficial) {
                    $query->where('rw_id', $rwOfficial->id);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } elseif ($user->isKades()) {
            // Kepala Desa melihat surat yang menunggu persetujuan kades (global)
            $requests = LetterRequest::with(['user.biodata', 'letterType', 'subject'])
                ->where('status', 'pending_kades')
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
                ->whereHas('approvals', function($query) use ($user) {
                    $query->where('approved_by', $user->id)
                          ->where('approval_level', 'rt');
                })
                ->whereIn('status', ['pending_rw', 'pending_kades', 'approved_final', 'rejected_rt'])
                ->orderBy('rt_processed_at', 'desc')
                ->paginate(10);
        } elseif ($user->isRW()) {
            // Get letters that have been processed by this RW
            $requests = LetterRequest::with(['user', 'letterType', 'approvals.approver'])
                ->whereHas('approvals', function($query) use ($user) {
                    $query->where('approved_by', $user->id)
                          ->where('approval_level', 'rw');
                })
                ->whereIn('status', ['pending_kades', 'approved_final', 'rejected_rw'])
                ->orderBy('rw_processed_at', 'desc')
                ->paginate(10);
        } elseif ($user->isKades()) {
            $requests = LetterRequest::with(['user', 'letterType', 'approvals.approver'])
                ->whereHas('approvals', function($query) use ($user) {
                    $query->where('approved_by', $user->id)
                          ->where('approval_level', 'kades');
                })
                ->whereIn('status', ['approved_final', 'rejected_kades'])
                ->orderBy('final_processed_at', 'desc')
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
            $canView = in_array($letterRequest->status, ['pending_rt', 'pending_rw', 'pending_kades', 'approved_final', 'rejected_rt']) ||
                      $letterRequest->approvals()->where('approved_by', $user->id)
                                                 ->where('approval_level', 'rt')
                                                 ->exists();
        }

        if ($user->isRW()) {
            // RW can view pending_rw requests or requests they have processed
            $canView = in_array($letterRequest->status, ['pending_rw', 'pending_kades', 'approved_final', 'rejected_rw']) ||
                      $letterRequest->approvals()->where('approved_by', $user->id)
                                                 ->where('approval_level', 'rw')
                                                 ->exists();
        }

        if ($user->isKades()) {
            $canView = in_array($letterRequest->status, ['pending_kades', 'approved_final', 'rejected_kades']) ||
                $letterRequest->approvals()->where('approved_by', $user->id)
                    ->where('approval_level', 'kades')
                    ->exists();
        }

        if (!$canView) {
            abort(403);
        }

        $letterRequest->load(['user.biodata', 'letterType', 'approvals.approver', 'subject']);

        return view('approvals.show', compact('letterRequest'));
    }

    public function approve(Request $request, LetterRequest $letterRequest)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500'
        ]);

        $user = auth()->user();
        $approvalLevel = $user->isRT() ? 'rt' : ($user->isRW() ? 'rw' : ($user->isKades() ? 'kades' : null));

        if (!$approvalLevel) {
            abort(403);
        }

        $expectedStatus = match ($approvalLevel) {
            'rt' => 'pending_rt',
            'rw' => 'pending_rw',
            'kades' => 'pending_kades',
            default => null,
        };
        if ($expectedStatus && $letterRequest->status !== $expectedStatus) {
            return redirect()->back()->with('error', 'Status surat tidak sesuai untuk diproses pada level ini.');
        }

        // Check if already approved at this level
        $existingApproval = LetterApproval::where('letter_request_id', $letterRequest->id)
            ->where('approval_level', $approvalLevel)
            ->first();

        if ($existingApproval) {
            return redirect()->back()->with('error', 'Surat sudah diproses sebelumnya.');
        }

        // Create approval record
        LetterApproval::create([
            'letter_request_id' => $letterRequest->id,
            'approved_by' => $user->id,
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
                if ($requester->biodata && $requester->biodata->rw_id) {
                    $rwOfficial = \App\Models\RtRwOfficial::find($requester->biodata->rw_id);
                    if ($rwOfficial && $rwOfficial->user_id) {
                        $rwUser = User::find($rwOfficial->user_id);
                        if ($rwUser && $rwUser->role === 'rw') {
                            $rwUser->notify(new \App\Notifications\NewLetterRequestNotification($letterRequest));
                            \Log::info('RW notified after RT approval', ['rw_user_id' => $rwUser->id, 'letter_request_id' => $letterRequest->id]);
                        }
                    }
                }
            } catch (\Throwable $e) {
                \Log::warning('Failed to notify RW after RT approval', [
                    'letter_request_id' => $letterRequest->id,
                    'error' => $e->getMessage(),
                ]);
            }
            
            $message = 'Surat berhasil disetujui. Menunggu persetujuan RW.';
        } elseif ($approvalLevel === 'rw') {
            $letterRequest->update([
                'status' => 'pending_kades',
                'rw_processed_at' => now(),
            ]);

            // Notify kades that a letter needs approval
            try {
                $kadesUsers = User::where('role', 'kades')->get();
                foreach ($kadesUsers as $kadesUser) {
                    $kadesUser->notify(new \App\Notifications\NewLetterRequestNotification($letterRequest));
                }
            } catch (\Throwable $e) {
                \Log::warning('Failed to notify kades for pending_kades letter', [
                    'letter_request_id' => $letterRequest->id,
                    'error' => $e->getMessage(),
                ]);
            }

            $message = 'Surat berhasil disetujui. Menunggu persetujuan Kepala Desa.';
        } elseif ($approvalLevel === 'kades') {
            $letterRequest->update([
                'status' => 'approved_final',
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
                    'letter_request_id' => $letterRequest->id,
                    'user_id' => $letterRequest->user_id,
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
        $approvalLevel = $user->isRT() ? 'rt' : ($user->isRW() ? 'rw' : ($user->isKades() ? 'kades' : null));

        if (!$approvalLevel) {
            abort(403);
        }

        $expectedStatus = match ($approvalLevel) {
            'rt' => 'pending_rt',
            'rw' => 'pending_rw',
            'kades' => 'pending_kades',
            default => null,
        };
        if ($expectedStatus && $letterRequest->status !== $expectedStatus) {
            return redirect()->back()->with('error', 'Status surat tidak sesuai untuk diproses pada level ini.');
        }

        // Check if already processed at this level
        $existingApproval = LetterApproval::where('letter_request_id', $letterRequest->id)
            ->where('approval_level', $approvalLevel)
            ->first();

        if ($existingApproval) {
            return redirect()->back()->with('error', 'Surat sudah diproses sebelumnya.');
        }

        // Create rejection record
        LetterApproval::create([
            'letter_request_id' => $letterRequest->id,
            'approved_by' => $user->id,
            'approval_level' => $approvalLevel,
            'status' => 'rejected',
            'notes' => $request->notes,
        ]);

        // Update letter request status
        $letterRequest->update([
            'status' => $approvalLevel === 'rt' ? 'rejected_rt' : ($approvalLevel === 'rw' ? 'rejected_rw' : 'rejected_kades'),
            'rejection_reason' => $request->notes,
            ($approvalLevel === 'kades' ? 'final_processed_at' : ($approvalLevel . '_processed_at')) => now(),
        ]);

        return redirect()->route('approvals.index')
            ->with('success', 'Surat berhasil ditolak.');
    }
}
