<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // Generate unique submission token for this form
        session(['login_submission_token' => \Illuminate\Support\Str::random(40)]);
        
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Prevent double submission using session token
        $submissionToken = $request->input('submission_token');
        $sessionToken = session('login_submission_token');
        
        if ($submissionToken && $sessionToken && $submissionToken === $sessionToken) {
            // Check if the same token was used recently (within last 5 seconds)
            $lastSubmissionTime = session('last_login_submission_time');
            if ($lastSubmissionTime && (time() - $lastSubmissionTime) < 5) {
                return back()
                    ->withInput($request->only('email', 'remember'))
                    ->with('error', 'Permintaan login sedang diproses. Mohon tunggu beberapa saat.');
            }
            
            // Mark this token as used
            session(['last_login_submission_time' => time()]);
        }
        
        $request->authenticate();

        $request->session()->regenerate();

        // Clear submission tracking after successful login
        session()->forget(['login_submission_token', 'last_login_submission_time']);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Forget the intended URL so user goes to dashboard on next login
        $request->session()->forget('url.intended');

        return redirect()->route('login');
    }
}
