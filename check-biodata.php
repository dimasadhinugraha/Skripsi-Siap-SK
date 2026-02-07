<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$user = User::where('username', 'dimasadhin')->first();

if ($user) {
    echo "User Found: {$user->email}\n";
    echo "Has Biodata: " . ($user->biodata ? 'YES' : 'NO') . "\n";
    
    if ($user->biodata) {
        echo "\n=== BIODATA INFO ===\n";
        echo "ID: {$user->biodata->id}\n";
        echo "User Email: {$user->biodata->user_email}\n";
        echo "Name: " . ($user->biodata->name ?? 'NULL') . "\n";
        echo "Phone: " . ($user->biodata->phone ?? 'NULL') . "\n";
        echo "NIK: " . ($user->biodata->nik ?? 'NULL') . "\n";
        echo "KK Number: " . ($user->biodata->kk_number ?? 'NULL') . "\n";
        echo "Gender: " . ($user->biodata->gender ?? 'NULL') . "\n";
        echo "Agama: " . ($user->biodata->agama ?? 'NULL') . "\n";
        echo "Address: " . ($user->biodata->address ?? 'NULL') . "\n";
    } else {
        echo "\nBiodata not found for this user!\n";
        
        // Check if there's any biodata record
        $allBiodata = \App\Models\Biodata::all();
        echo "\nTotal Biodata records in database: " . $allBiodata->count() . "\n";
        
        if ($allBiodata->count() > 0) {
            echo "\nSample Biodata records:\n";
            foreach ($allBiodata->take(3) as $bio) {
                echo "- ID: {$bio->id}, User Email: {$bio->user_email}\n";
            }
        }
    }
} else {
    echo "User 'dimasadhin' not found!\n";
}
