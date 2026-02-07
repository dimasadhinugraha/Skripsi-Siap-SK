<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Restore letter date to current...\n\n";

$letterRequest = \App\Models\LetterRequest::where('request_number', 'REQ-20260112-0001')->first();

if (!$letterRequest) {
    echo "❌ Letter not found\n";
    exit;
}

// Set to yesterday (so still valid with 29 days remaining)
$letterRequest->final_processed_at = now()->subDay();
$letterRequest->save();

$expiryDate = $letterRequest->final_processed_at->copy()->addDays(30);
$daysLeft = (int) now()->diffInDays($expiryDate, false);

echo "✅ Updated to: {$letterRequest->final_processed_at->format('d F Y, H:i')}\n";
echo "✅ Expiry date: {$expiryDate->format('d F Y')}\n";
echo "✅ Days remaining: {$daysLeft} hari\n\n";

echo "Status: VALID\n\n";
echo "View in browser:\n";
echo "http://127.0.0.1:8000/verify-letter/{$letterRequest->request_number}\n";
