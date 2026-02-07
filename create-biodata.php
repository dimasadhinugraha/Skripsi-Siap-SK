<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Biodata;

$username = 'dimasadhin';
$user = User::where('username', $username)->first();

if (!$user) {
    echo "User '{$username}' not found!\n";
    exit(1);
}

// Check if biodata already exists
if ($user->biodata) {
    echo "Biodata already exists for this user!\n";
    exit(0);
}

// Create biodata for the user
$biodata = Biodata::create([
    'user_email' => $user->email,
    'name' => 'Dimas Adhin',
    'nik' => '3201234567890123',
    'kk_number' => '3201234567890001',
    'gender' => 'L',
    'agama' => 'Islam',
    'birth_date' => '1995-01-01',
    'address' => 'Jl. Contoh No. 123, Desa Ciasmara',
    'phone' => '081234567890',
    'rt_code' => 'RT01',
    'rw_code' => 'RW01',
]);

echo "Biodata created successfully!\n";
echo "Biodata ID: {$biodata->id}\n";
echo "Name: {$biodata->name}\n";
echo "Phone (decrypted): {$biodata->phone}\n";
