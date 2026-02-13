<?php

/**
 * Test Family Member Notification
 * Script untuk cek apakah notification family member masuk ke admin
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\FamilyMember;

echo "=== TESTING FAMILY MEMBER NOTIFICATION ===\n\n";

// Get admin user
$admin = User::where('role', 'admin')->first();
if (!$admin) {
    echo "❌ No admin user found!\n";
    exit(1);
}

echo "✅ Admin found: {$admin->name} ({$admin->email})\n";

// Count pending family members
$pendingCount = FamilyMember::where('approval_status', 'pending')->count();
echo "📋 Pending family member approvals: {$pendingCount}\n";

// Count admin notifications
$totalNotifications = $admin->notifications()->count();
$unreadNotifications = $admin->unreadNotifications()->count();

echo "🔔 Admin notifications:\n";
echo "   - Total: {$totalNotifications}\n";
echo "   - Unread: {$unreadNotifications}\n\n";

// Show recent unread notifications
if ($unreadNotifications > 0) {
    echo "📬 Recent UNREAD notifications:\n";
    foreach ($admin->unreadNotifications()->latest()->limit(5)->get() as $notification) {
        $data = $notification->data;
        echo "   - [{$notification->type}] " . ($data['message'] ?? 'No message') . "\n";
        echo "     Created: {$notification->created_at->diffForHumans()}\n";
    }
} else {
    echo "⚠️  No unread notifications found!\n";
    echo "   Badge won't appear because all notifications are already read.\n\n";
    
    // Show last 3 read notifications
    echo "📭 Last 3 READ notifications:\n";
    foreach ($admin->readNotifications()->latest()->limit(3)->get() as $notification) {
        $data = $notification->data;
        echo "   - [{$notification->type}] " . ($data['message'] ?? 'No message') . "\n";
        echo "     Read at: {$notification->read_at->diffForHumans()}\n";
    }
}

echo "\n=== BADGE DISPLAY STATUS ===\n";
if ($unreadNotifications > 0) {
    echo "✅ Badge WILL appear with count: {$unreadNotifications}\n";
} else {
    echo "❌ Badge will NOT appear (no unread notifications)\n";
}

echo "\n💡 Tips:\n";
echo "   - Notification badge appears only when unreadNotifications > 0\n";
echo "   - To test: Submit a new family member from user account\n";
echo "   - Then check admin dashboard before clicking the notification\n";
