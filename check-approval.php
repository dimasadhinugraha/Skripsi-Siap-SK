<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Checking User Dimas ===\n\n";

$user = App\Models\User::where('name', 'like', '%Dimas%')->first();

if ($user) {
    echo "Name: " . $user->name . "\n";
    echo "ID: " . $user->id . "\n";
    echo "Role: " . $user->role . "\n";
    
    if ($user->biodata) {
        echo "RT/RW from biodata: " . $user->biodata->rt_rw . "\n";
    } else {
        echo "No biodata found\n";
    }
    
    echo "\n=== Checking Letter Requests ===\n\n";
    
    $letters = App\Models\LetterRequest::where('user_id', $user->id)->get();
    
    echo "Total letters: " . $letters->count() . "\n\n";
    
    foreach ($letters as $letter) {
        echo "Letter ID: " . $letter->id . "\n";
        echo "Type: " . ($letter->letterType ? $letter->letterType->name : 'N/A') . "\n";
        echo "Status: " . $letter->status . "\n";
        echo "Created: " . $letter->created_at . "\n";
        echo "---\n";
    }
    
    echo "\n=== Checking RT Assignment ===\n\n";
    
    if ($user->biodata && $user->biodata->rt_rw) {
        $rtRwFormat = $user->biodata->rt_rw;
        echo "Looking for RT/RW: " . $rtRwFormat . "\n";
        
        // Parse RT/RW
        $parts = explode('/', $rtRwFormat);
        if (count($parts) == 2) {
            $rt = (int)$parts[0];
            $rw = (int)$parts[1];
            
            echo "Parsed - RT: " . $rt . ", RW: " . $rw . "\n";
            
            $rtOfficial = App\Models\RtRwOfficial::where('type', 'rt')->where('number', $rt)->first();
            $rwOfficial = App\Models\RtRwOfficial::where('type', 'rw')->where('number', $rw)->first();
            
            if ($rtOfficial) {
                echo "RT Official found: " . $rtOfficial->name . "\n";
                if ($rtOfficial->user_id) {
                    $rtUser = App\Models\User::find($rtOfficial->user_id);
                    if ($rtUser) {
                        echo "RT assigned to: " . $rtUser->name . " (Role: " . $rtUser->role . ")\n";
                    }
                }
            } else {
                echo "RT Official NOT found\n";
            }
            
            if ($rwOfficial) {
                echo "RW Official found: " . $rwOfficial->name . "\n";
                if ($rwOfficial->user_id) {
                    $rwUser = App\Models\User::find($rwOfficial->user_id);
                    if ($rwUser) {
                        echo "RW assigned to: " . $rwUser->name . " (Role: " . $rwUser->role . ")\n";
                    }
                }
            } else {
                echo "RW Official NOT found\n";
            }
        }
    }
    
} else {
    echo "User not found\n";
}
