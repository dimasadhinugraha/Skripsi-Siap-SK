<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UpdateLastSeen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Skip updating last_seen for polling/background requests
            if ($request->header('X-Polling-Request') === 'true') {
                return $next($request);
            }
            
            // Update last_seen only once every 2 minutes to reduce DB writes
            $user = Auth::user();
            $now = now();
            
            if (!$user->last_seen || $user->last_seen->diffInMinutes($now) >= 2) {
                $user->update(['last_seen' => $now]);
            }
        }

        return $next($request);
    }
}
