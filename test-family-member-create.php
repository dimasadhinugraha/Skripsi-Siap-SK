<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\FamilyMember;
use App\Models\User;

// Test enkripsi
echo "Testing encryption...\n";
$testNik = "1234567890123456";
$encrypted = encrypt($testNik);
echo "Original: $testNik\n";
echo "Encrypted: $encrypted\n";
$decrypted = decrypt($encrypted);
echo "Decrypted: $decrypted\n";
echo "Match: " . ($testNik === $decrypted ? "YES" : "NO") . "\n\n";

// Test find user
echo "Testing user lookup...\n";
$user = User::first();
if ($user) {
    echo "Found user: {$user->email}\n\n";
    
    // Test create family member
    echo "Testing family member creation...\n";
    try {
        $familyMember = FamilyMember::create([
            'user_email' => $user->email,
            'nik' => $testNik,
            'name' => 'Test Member',
            'gender' => 'L',
            'place_of_birth' => 'Jakarta',
            'date_of_birth' => '1990-01-01',
            'relationship' => 'anak',
            'religion' => 'islam',
            'marital_status' => 'belum_kawin',
            'nationality' => 'WNI',
            'is_active' => true,
            'approval_status' => 'pending',
            'supporting_document' => 'test.pdf'
        ]);
        
        echo "Family member created with ID: {$familyMember->id}\n";
        echo "NIK stored (encrypted): {$familyMember->getAttributes()['nik']}\n";
        echo "NIK retrieved (decrypted): {$familyMember->nik}\n\n";
        
        // Test findByNik
        echo "Testing findByNik method...\n";
        $found = FamilyMember::findByNik($testNik);
        if ($found) {
            echo "Found family member: {$found->name} (ID: {$found->id})\n";
        } else {
            echo "Not found\n";
        }
        
        // Cleanup
        $familyMember->delete();
        echo "\nTest family member deleted.\n";
        
    } catch (\Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
        echo "Trace: " . $e->getTraceAsString() . "\n";
    }
} else {
    echo "No users found in database\n";
}
