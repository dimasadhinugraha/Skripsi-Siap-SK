<?php

// Simple test script for email verification
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Notification;

echo "========================================\n";
echo "EMAIL VERIFICATION TEST\n";
echo "========================================\n\n";

$testEmail = $argv[1] ?? 'test@example.com';

echo "Sending test verification email to: {$testEmail}\n";
echo "Please wait...\n\n";

try {
    // Create test user
    $testUser = new User([
        'name' => 'Test User',
        'email' => $testEmail,
        'nik' => '1234567890123456',
    ]);
    
    // Send verification email
    $testUser->sendEmailVerificationNotification();
    
    echo "✓ SUCCESS! Email sent.\n\n";
    echo "Next Steps:\n";
    echo "1. Check inbox: {$testEmail}\n";
    echo "2. Check spam folder if not in inbox\n";
    echo "3. View email source (Show Original)\n";
    echo "4. Verify these headers exist:\n";
    echo "   - From: SIAP SK Desa Ciasmara <administrasi@siapsk-ciasmara.com>\n";
    echo "   - X-Priority: 3\n";
    echo "   - Organization: Pemerintah Desa Ciasmara\n";
    echo "   - X-Mailer: SIAP SK Desa Ciasmara\n";
    echo "   - List-Unsubscribe: present\n";
    echo "   - Content-Type: multipart/alternative\n\n";
    echo "5. Test spam score: https://www.mail-tester.com\n";
    echo "   (Send to test-{random}@mail-tester.com)\n\n";
    
    echo "========================================\n";
    echo "Email Configuration:\n";
    echo "========================================\n";
    echo "SMTP Host: " . config('mail.mailers.smtp.host') . "\n";
    echo "SMTP Port: " . config('mail.mailers.smtp.port') . "\n";
    echo "Encryption: " . config('mail.mailers.smtp.encryption') . "\n";
    echo "From Name: " . config('mail.from.name') . "\n";
    echo "From Email: " . config('mail.from.address') . "\n";
    echo "========================================\n";
    
} catch (\Exception $e) {
    echo "✗ FAILED!\n\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
