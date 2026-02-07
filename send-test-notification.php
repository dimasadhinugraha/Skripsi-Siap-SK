<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Creating test notification for letter request #3...\n\n";

$letterRequest = \App\Models\LetterRequest::find(3);
if ($letterRequest) {
    $rtUser = \App\Models\User::find(45); // RT Dimas
    
    if ($rtUser) {
        $rtUser->notify(new \App\Notifications\NewLetterRequestNotification($letterRequest));
        echo "✅ Notification sent to RT: {$rtUser->name}\n";
        echo "Unread count: {$rtUser->unreadNotifications->count()}\n";
    } else {
        echo "❌ RT user not found\n";
    }
} else {
    echo "❌ Letter request #3 not found\n";
}
