<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Skip check for admin, RT, RW, and kades
        if (in_array($user->role, ['admin', 'rt', 'rw', 'kades'])) {
            return $next($request);
        }

        // Check if user is approved
        if (!$user->is_approved) {
            return redirect()->route('dashboard')
                ->with('error', 'Akun Anda masih menunggu persetujuan admin. Anda tidak dapat mengakses fitur ini.');
        }

        return $next($request);
    }
}
