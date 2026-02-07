<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Biodata;

$user = User::where('username', 'dimasadhin')->first();

if ($user) {
    echo "User Found:\n";
    echo "  Email: {$user->email}\n";
    echo "  Username: {$user->username}\n";
    echo "  Primary Key: {$user->getKey()}\n\n";
    
    // Check biodata by user_email
    $biodataByEmail = Biodata::where('user_email', $user->email)->first();
    echo "Biodata by user_email: " . ($biodataByEmail ? 'FOUND' : 'NOT FOUND') . "\n";
    
    // Check biodata by user_id (if exists)
    $biodataByUserId = Biodata::where('user_id', $user->email)->first();
    echo "Biodata by user_id: " . ($biodataByUserId ? 'FOUND' : 'NOT FOUND') . "\n\n";
    
    // Check all users that don't have biodata
    $usersWithoutBiodata = User::whereDoesntHave('biodata')->get();
    echo "Users without biodata: " . $usersWithoutBiodata->count() . "\n";
    
    if ($usersWithoutBiodata->count() > 0) {
        echo "\nSample users without biodata:\n";
        foreach ($usersWithoutBiodata->take(5) as $u) {
            echo "  - {$u->username} ({$u->email})\n";
        }
    }
}
