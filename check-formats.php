<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== All RT Officials ===\n\n";

$rtOfficials = App\Models\RtRwOfficial::where('type', 'rt')->orderBy('number')->get();

foreach ($rtOfficials as $official) {
    echo "RT " . str_pad($official->number, 3, '0', STR_PAD_LEFT) . "\n";
    echo "Name: " . $official->name . "\n";
    
    if ($official->user_id) {
        $user = App\Models\User::find($official->user_id);
        if ($user) {
            echo "Assigned to: " . $user->name . " (" . $user->role . ")\n";
        }
    } else {
        echo "No assignment\n";
    }
    echo "---\n";
}

echo "\n=== All RW Officials ===\n\n";

$rwOfficials = App\Models\RtRwOfficial::where('type', 'rw')->orderBy('number')->get();

foreach ($rwOfficials as $official) {
    echo "RW " . str_pad($official->number, 3, '0', STR_PAD_LEFT) . "\n";
    echo "Name: " . $official->name . "\n";
    
    if ($official->user_id) {
        $user = App\Models\User::find($official->user_id);
        if ($user) {
            echo "Assigned to: " . $user->name . " (" . $user->role . ")\n";
        }
    } else {
        echo "No assignment\n";
    }
    echo "---\n";
}

echo "\n=== All Users with RT/RW in Biodata ===\n\n";

$users = App\Models\User::with('biodata')->whereHas('biodata', function($q) {
    $q->whereNotNull('rt_rw');
})->get();

foreach ($users as $user) {
    echo "User: " . $user->name . "\n";
    echo "RT/RW in biodata: " . $user->biodata->rt_rw . "\n";
    echo "---\n";
}
