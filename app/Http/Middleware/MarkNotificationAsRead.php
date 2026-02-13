<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MarkNotificationAsRead
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if notification_id is present in the request
        if ($request->has('notification_id') && auth()->check()) {
            $notificationId = $request->query('notification_id');
            
            // Find and mark the notification as read
            $notification = auth()->user()->notifications()->find($notificationId);
            
            if ($notification && !$notification->read_at) {
                $notification->markAsRead();
            }
        }

        return $next($request);
    }
}
