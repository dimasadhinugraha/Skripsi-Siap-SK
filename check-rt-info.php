<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$lr = \App\Models\LetterRequest::with('user.biodata')->find(1);

if ($lr && $lr->user->biodata) {
    echo "Letter Request #1 Info:\n";
    echo "User: " . $lr->user->name . "\n";
    echo "User RT ID: " . $lr->user->biodata->rt_id . "\n";
    echo "User RW ID: " . $lr->user->biodata->rw_id . "\n";
    echo "\n";
    
    if ($lr->user->biodata->rt_id) {
        $rt = \App\Models\RtRwOfficial::find($lr->user->biodata->rt_id);
        if ($rt) {
            echo "RT Official Info:\n";
            echo "Label: " . $rt->label . "\n";
            echo "Name: " . $rt->name . "\n";
            echo "Phone: " . ($rt->phone ?? 'N/A') . "\n";
            echo "User ID: " . ($rt->user_id ?? 'N/A') . "\n";
            echo "\n";
            
            if ($rt->user_id) {
                $rtUser = \App\Models\User::find($rt->user_id);
                if ($rtUser) {
                    echo "RT Account Info:\n";
                    echo "Name: " . $rtUser->name . "\n";
                    echo "Email: " . $rtUser->email . "\n";
                    echo "Role: " . $rtUser->role . "\n";
                } else {
                    echo "RT User not found!\n";
                }
            } else {
                echo "RT Official has no user account linked!\n";
            }
        } else {
            echo "RT Official not found!\n";
        }
    }
} else {
    echo "Letter request not found or user has no biodata\n";
}
