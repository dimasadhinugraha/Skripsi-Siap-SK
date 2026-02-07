<?php

// Test Account Activated notification
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Notifications\AccountActivated;

echo "========================================\n";
echo "TEST ACCOUNT ACTIVATED NOTIFICATION\n";
echo "========================================\n\n";

$testEmail = $argv[1] ?? 'test@example.com';

echo "Sending to: {$testEmail}\n\n";

try {
    $testUser = new User([
        'name' => 'Dimas Adhi Nugraha',
        'email' => $testEmail,
        'nik' => '1234567890123456',
    ]);
    
    $testUser->notify(new AccountActivated());
    
    echo "✓ SUCCESS! Account Activated email sent.\n\n";
    echo "Check your email:\n";
    echo "- Subject: Akun Anda Telah Diaktifkan - SIAP SK Desa Ciasmara\n";
    echo "- From: SIAP SK Desa Ciasmara <administrasi@siapsk-ciasmara.com>\n";
    echo "- URL: https://siapsk-ciasmara.com/login (NOT localhost!)\n";
    echo "- Template: Custom professional (no Laravel branding)\n\n";
    
} catch (\Exception $e) {
    echo "✗ FAILED!\n\n";
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "========================================\n";
