<?php

// Test Reset Password notification
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Notifications\ResetPasswordNotification;

echo "========================================\n";
echo "TEST RESET PASSWORD NOTIFICATION\n";
echo "========================================\n\n";

$testEmail = $argv[1] ?? 'test@example.com';

echo "Sending to: {$testEmail}\n\n";

try {
    $testUser = new User([
        'name' => 'Dimas Adhi Nugraha',
        'email' => $testEmail,
        'nik' => '1234567890123456',
    ]);
    
    // Generate fake token for testing
    $token = \Illuminate\Support\Str::random(60);
    
    $testUser->notify(new ResetPasswordNotification($token));
    
    echo "✓ SUCCESS! Reset Password email sent.\n\n";
    echo "Check your email:\n";
    echo "- Subject: Reset Password - SIAP SK Desa Ciasmara\n";
    echo "- From: SIAP SK Desa Ciasmara <administrasi@siapsk-ciasmara.com>\n";
    echo "- URL: https://siapsk-ciasmara.com/password/reset/... (NOT localhost!)\n";
    echo "- Template: Custom professional (no Laravel branding)\n";
    echo "- Kabupaten: Bogor (bukan Garut)\n";
    echo "- Kecamatan: Pamijahan (bukan Pameungpeuk)\n\n";
    
} catch (\Exception $e) {
    echo "✗ FAILED!\n\n";
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "========================================\n";
