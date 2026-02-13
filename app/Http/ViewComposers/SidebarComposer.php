<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\LetterRequest;
use App\Models\User;
use App\Models\FamilyMember;
use App\Models\RtRwOfficial;

class SidebarComposer
{
    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        // Cache key based on user ID and role to prevent collisions
        $cacheKey = 'sidebar_counts_' . $user->id;

        // Remember counts for 60 seconds
        $counts = Cache::remember($cacheKey, 60, function () use ($user) {
            $counts = [
                'user_verification' => 0,
                'family_verification' => 0,
                'letter_monitoring' => 0,
                'approvals' => 0,
                'unread_chat' => 0
            ];

            if ($user->isAdmin()) {
                $counts['user_verification'] = User::where('is_approved', false)->where('role', 'user')->count();
                $counts['family_verification'] = FamilyMember::where('approval_status', 'pending')->count();
                $counts['letter_monitoring'] = LetterRequest::whereIn('status', ['pending_rt', 'pending_rw'])->count();
            }

            if ($user->isRT()) {
                $rtOfficial = $user->official;

                if ($rtOfficial && $rtOfficial->type === 'rt') {
                    // RT dengan data official lengkap
                    $counts['approvals'] = LetterRequest::where('status', 'pending_rt')
                        ->whereHas('user.biodata', function ($q) use ($rtOfficial) {
                            $q->where('rt_code', $rtOfficial->code);
                        })->count();
                } else {
                    // Fallback: cek biodata user RT
                    $rtVal = $user->biodata->rt_code ?? null;
                    if ($rtVal) {
                        $counts['approvals'] = LetterRequest::where('status', 'pending_rt')
                            ->whereHas('user.biodata', function ($q) use ($rtVal) {
                                $q->where('rt_code', $rtVal);
                            })->count();
                    } else {
                        // Fallback terakhir: tampilkan semua surat pending_rt
                        // (user RT tanpa data official/biodata lengkap)
                        $counts['approvals'] = LetterRequest::where('status', 'pending_rt')->count();
                    }
                }
            } elseif ($user->isRW()) {
                $rwOfficial = $user->official;

                if ($rwOfficial && $rwOfficial->type === 'rw') {
                    // RW dengan data official lengkap
                    $counts['approvals'] = LetterRequest::where('status', 'pending_rw')
                        ->whereHas('user.biodata', function ($q) use ($rwOfficial) {
                            $q->where('rw_code', $rwOfficial->code);
                        })->count();
                } else {
                    // Fallback: cek biodata user RW
                    $rwVal = $user->biodata->rw_code ?? null;
                    if ($rwVal) {
                        $counts['approvals'] = LetterRequest::where('status', 'pending_rw')
                            ->whereHas('user.biodata', function ($q) use ($rwVal) {
                                $q->where('rw_code', $rwVal);
                            })->count();
                    } else {
                        // Fallback terakhir: tampilkan semua surat pending_rw
                        // (user RW tanpa data official/biodata lengkap)
                        $counts['approvals'] = LetterRequest::where('status', 'pending_rw')->count();
                    }
                }
            } elseif ($user->role === 'kades') {
                $counts['approvals'] = LetterRequest::where('status', 'pending_rw')->count();
            }

            return $counts;
        });

        $view->with('sidebarCounts', $counts);
    }
}
