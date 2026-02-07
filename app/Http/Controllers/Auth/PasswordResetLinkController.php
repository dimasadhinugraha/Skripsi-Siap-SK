<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        // Generate unique submission token for this form
        session(['forgot_password_submission_token' => \Illuminate\Support\Str::random(40)]);
        
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Prevent double submission using session token
        $submissionToken = $request->input('submission_token');
        $sessionToken = session('forgot_password_submission_token');
        
        if ($submissionToken && $sessionToken && $submissionToken === $sessionToken) {
            // Check if the same token was used recently (within last 10 seconds)
            $lastSubmissionTime = session('last_forgot_password_submission_time');
            if ($lastSubmissionTime && (time() - $lastSubmissionTime) < 10) {
                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Permintaan reset password sedang diproses. Mohon tunggu beberapa saat.');
            }
            
            // Mark this token as used
            session(['last_forgot_password_submission_time' => time()]);
        }
        
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }
}
