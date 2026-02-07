<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LetterRequest;
use App\Models\News;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $stats = [];

        if ($user->isAdmin()) {
            $stats = [
                'pending_users' => User::whereNull('email_verified_at')->count(),
                'total_users' => User::where('role', 'user')->count(),
                'total_letters' => LetterRequest::count(),
                'pending_letters' => LetterRequest::whereIn('status', ['pending_rt', 'pending_rw'])->count(),
                'approved_letters' => LetterRequest::where('status', 'approved_final')->count(),
                'total_news' => News::count(),
                'published_news' => News::where('status', 'published')->count(),
            ];
        } elseif ($user->isRT()) {
            $rt_code = $user->official?->code;
            $stats = [
                'pending_letters' => LetterRequest::where('status', 'pending_rt')
                    ->where('rt_code', $rt_code)
                    ->count(),
                'approved_letters' => LetterRequest::where('status', '!=', 'pending_rt')
                    ->where('rt_code', $rt_code)
                    ->count(),
            ];
        } elseif ($user->isRW()) {
            $rw_code = $user->official?->code;
            $stats = [
                'pending_letters' => LetterRequest::where('status', 'pending_rw')
                    ->where('rw_code', $rw_code)
                    ->count(),
                'approved_letters' => LetterRequest::where('status', 'approved_final')
                    ->where('rw_code', $rw_code)
                    ->count(),
            ];
        } else {
            $stats = [
                'total_requests' => $user->letterRequests()->count(),
                'pending_requests' => $user->letterRequests()->whereIn('status', ['pending_rt', 'pending_rw'])->count(),
                'approved_requests' => $user->letterRequests()->where('status', 'approved_final')->count(),
                'rejected_requests' => $user->letterRequests()->whereIn('status', ['rejected_rt', 'rejected_rw'])->count(),
            ];
        }

        // Get recent news for all users
        $recentNews = News::published()->latest()->take(3)->get();

        $recentRequests = [];
        if ($user->isUser()) {
            $recentRequests = $user->letterRequests()->latest()->take(5)->get();
        }

        return view('dashboard', compact('stats', 'recentNews', 'recentRequests'));
    }

    public function finishOnboarding(Request $request)
    {
        auth()->user()->update(['has_onboarded' => true]);
        return response()->json(['success' => true]);
    }
}
