<?php

// Test SMTP Connection with detailed debug
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

echo "========================================\n";
echo "SMTP CONNECTION TEST\n";
echo "========================================\n\n";

// Get config
echo "Configuration:\n";
echo "- Host: " . config('mail.mailers.smtp.host') . "\n";
echo "- Port: " . config('mail.mailers.smtp.port') . "\n";
echo "- Encryption: " . config('mail.mailers.smtp.encryption') . "\n";
echo "- Username: " . config('mail.mailers.smtp.username') . "\n";
echo "- From: " . config('mail.from.address') . "\n";
echo "\n";

$testEmail = $argv[1] ?? 'test@example.com';

echo "Sending test email to: {$testEmail}\n";
echo "Please wait...\n\n";

try {
    $startTime = microtime(true);
    
    // Enable mail debugging
    Mail::raw('This is a test email from SIAP SK Desa Ciasmara.

Email ini dikirim untuk testing konfigurasi SMTP.

Jika Anda menerima email ini, berarti konfigurasi SMTP sudah bekerja dengan baik.

---
SIAP SK Desa Ciasmara
https://siapsk-ciasmara.com', function ($message) use ($testEmail) {
        $message->to($testEmail)
                ->subject('Test Email - SIAP SK Desa Ciasmara')
                ->from(config('mail.from.address'), config('mail.from.name'));
    });
    
    $endTime = microtime(true);
    $duration = round($endTime - $startTime, 2);
    
    echo "✓ SUCCESS!\n\n";
    echo "Email sent in {$duration} seconds\n\n";
    echo "Details:\n";
    echo "- To: {$testEmail}\n";
    echo "- From: " . config('mail.from.name') . " <" . config('mail.from.address') . ">\n";
    echo "- Subject: Test Email - SIAP SK Desa Ciasmara\n\n";
    
    echo "Next Steps:\n";
    echo "1. Wait 1-2 minutes for email to arrive\n";
    echo "2. Check inbox and spam folder\n";
    echo "3. If testing with mail-tester.com, refresh the page\n\n";
    
} catch (\Exception $e) {
    echo "✗ FAILED!\n\n";
    echo "Error Type: " . get_class($e) . "\n";
    echo "Error Message: " . $e->getMessage() . "\n\n";
    
    if (method_exists($e, 'getTrace')) {
        echo "Error Location: " . $e->getFile() . " (Line " . $e->getLine() . ")\n\n";
    }
    
    // Common issues
    echo "Common Issues:\n";
    echo "1. Wrong SMTP credentials\n";
    echo "2. Port blocked by firewall\n";
    echo "3. SSL/TLS misconfiguration\n";
    echo "4. SMTP server down\n";
    echo "5. Email rate limit reached\n\n";
    
    exit(1);
}

echo "========================================\n";
