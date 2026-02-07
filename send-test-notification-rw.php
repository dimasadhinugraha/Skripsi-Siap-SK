<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Creating test notification for RW...\n\n";

$letterRequest = \App\Models\LetterRequest::find(3);
if ($letterRequest) {
    // Update status to pending_rw first
    $letterRequest->update(['status' => 'pending_rw']);
    echo "✅ Updated letter request #3 status to pending_rw\n\n";
    
    $rwUser = \App\Models\User::where('email', 'rw001@siappsk.local')->first();
    
    if ($rwUser) {
        $rwUser->notify(new \App\Notifications\NewLetterRequestNotification($letterRequest));
        echo "✅ Notification sent to RW: {$rwUser->name}\n";
        echo "Email: {$rwUser->email}\n";
        echo "User ID: {$rwUser->id}\n";
        echo "Unread count: {$rwUser->unreadNotifications->count()}\n\n";
        
        // Show notification details
        $latestNotif = $rwUser->unreadNotifications->first();
        if ($latestNotif) {
            echo "Latest Notification:\n";
            echo "Type: " . class_basename($latestNotif->type) . "\n";
            echo "Message: {$latestNotif->data['message']}\n";
            echo "URL: {$latestNotif->data['url']}\n";
        }
    } else {
        echo "❌ RW user not found\n";
    }
} else {
    echo "❌ Letter request #3 not found\n";
}
