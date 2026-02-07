<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Checking Notifications...\n\n";

// Check RT user
$rtUser = \App\Models\User::where('email', 'rt001@siappsk.local')->first();
if ($rtUser) {
    echo "RT User: {$rtUser->name} (ID: {$rtUser->id})\n";
    echo "Unread Notifications: {$rtUser->unreadNotifications->count()}\n";
    echo "All Notifications: {$rtUser->notifications->count()}\n\n";
    
    if ($rtUser->notifications->count() > 0) {
        echo "Recent Notifications:\n";
        foreach ($rtUser->notifications->take(5) as $notif) {
            echo "- [{$notif->created_at}] " . class_basename($notif->type) . "\n";
            echo "  Data: " . json_encode($notif->data) . "\n";
            echo "  Read: " . ($notif->read_at ? 'Yes' : 'No') . "\n\n";
        }
    }
} else {
    echo "RT User not found!\n";
}

// Check recent letter requests
echo "\n\nRecent Letter Requests:\n";
$requests = \App\Models\LetterRequest::with('user')->latest()->take(3)->get();
foreach ($requests as $req) {
    echo "- ID: {$req->id}, Number: {$req->request_number}\n";
    echo "  User: {$req->user->name}\n";
    echo "  Status: {$req->status}\n";
    echo "  Created: {$req->created_at}\n\n";
}
