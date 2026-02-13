<?php
include 'vendor/autoload.php';
$app = include 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$notifs = Illuminate\Support\Facades\DB::table('notifications')->latest()->get();
echo "Total notifications: " . $notifs->count() . PHP_EOL;
foreach($notifs->take(5) as $n) {
    echo "Type: {$n->type}, Payload: " . substr($n->data, 0, 100) . "..." . PHP_EOL;
}
