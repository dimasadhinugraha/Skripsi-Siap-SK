<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Setting letter to expired (31 days ago)...\n\n";

$letterRequest = \App\Models\LetterRequest::where('status', 'approved_final')
    ->whereNotNull('final_processed_at')
    ->first();

if (!$letterRequest) {
    echo "❌ No approved letter found\n";
    exit;
}

echo "Letter: {$letterRequest->request_number}\n";
echo "Original date: {$letterRequest->final_processed_at}\n\n";

// Set to 31 days ago
$letterRequest->final_processed_at = now()->subDays(31);
$letterRequest->save();

$expiryDate = $letterRequest->final_processed_at->copy()->addDays(30);
echo "✅ Updated to: {$letterRequest->final_processed_at}\n";
echo "✅ Expiry date: {$expiryDate->format('d F Y')}\n";
echo "✅ Today: " . now()->format('d F Y') . "\n\n";

echo "Status: EXPIRED (more than 30 days)\n\n";
echo "View in browser:\n";
echo "http://127.0.0.1:8000/verify-letter/{$letterRequest->request_number}\n";
