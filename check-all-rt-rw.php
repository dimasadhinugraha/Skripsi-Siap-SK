<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "All RT/RW Officials:\n";
echo "===================\n\n";

$officials = \App\Models\RtRwOfficial::all();

foreach ($officials as $official) {
    echo "ID: " . $official->id . "\n";
    echo "Type: " . $official->type . "\n";
    echo "Number: " . $official->number . "\n";
    echo "Label: " . $official->label . "\n";
    echo "Name: " . $official->name . "\n";
    echo "Phone: " . ($official->phone ?? 'N/A') . "\n";
    echo "User ID: " . ($official->user_id ?? 'N/A') . "\n";
    
    if ($official->user_id) {
        $user = \App\Models\User::find($official->user_id);
        if ($user) {
            echo "Account: " . $user->name . " (" . $user->email . ") - Role: " . $user->role . "\n";
        }
    }
    
    echo "\n";
}

echo "\nTotal officials: " . $officials->count() . "\n";
