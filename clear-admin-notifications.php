<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$admin = User::where('role', 'admin')->first();

if ($admin) {
    $count = $admin->notifications()->count();
    echo "Clearing {$count} admin notifications...\n";
    $admin->notifications()->delete();
    echo "✅ Done! Admin notifications cleared.\n";
    echo "📝 Now test by adding a new family member from user account.\n";
    echo "   Then check if badge appears on admin dashboard.\n";
} else {
    echo "❌ No admin found!\n";
}
