<?php
include 'vendor/autoload.php';
$app = include 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
echo 'Admin count: ' . App\Models\User::where('role', 'admin')->count() . PHP_EOL;
foreach(App\Models\User::where('role', 'admin')->get() as $u) {
    echo "Admin: {$u->email} ({$u->name})" . PHP_EOL;
}
