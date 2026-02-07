<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing expired letter verification...\n\n";

// Find an approved letter
$letterRequest = \App\Models\LetterRequest::where('status', 'approved_final')
    ->whereNotNull('final_processed_at')
    ->first();

if (!$letterRequest) {
    echo "❌ No approved letter found\n";
    exit;
}

echo "Letter Request: {$letterRequest->request_number}\n";
echo "Current final_processed_at: {$letterRequest->final_processed_at}\n\n";

// Store original date
$originalDate = $letterRequest->final_processed_at;

// Test 1: Set date to 31 days ago (expired)
$expiredDate = now()->subDays(31);
$letterRequest->final_processed_at = $expiredDate;
$letterRequest->save();

echo "=== TEST 1: Expired (31 days ago) ===\n";
echo "Setting final_processed_at to: {$expiredDate}\n";
echo "Expiry date would be: " . $expiredDate->copy()->addDays(30)->format('d F Y') . "\n";
echo "Access URL: http://127.0.0.1:8000/verify-letter/{$letterRequest->request_number}\n";
echo "Expected: Should show INVALID with expired message\n\n";

echo "Press Enter to continue to next test...";
readline();

// Test 2: Set date to 29 days ago (still valid)
$validDate = now()->subDays(29);
$letterRequest->final_processed_at = $validDate;
$letterRequest->save();

echo "\n=== TEST 2: Still Valid (29 days ago) ===\n";
echo "Setting final_processed_at to: {$validDate}\n";
echo "Expiry date would be: " . $validDate->copy()->addDays(30)->format('d F Y') . "\n";
echo "Days remaining: 1 day\n";
echo "Access URL: http://127.0.0.1:8000/verify-letter/{$letterRequest->request_number}\n";
echo "Expected: Should show VALID with '1 hari lagi'\n\n";

echo "Press Enter to restore original date...";
readline();

// Restore original date
$letterRequest->final_processed_at = $originalDate;
$letterRequest->save();

echo "\n✅ Original date restored: {$letterRequest->final_processed_at}\n";
