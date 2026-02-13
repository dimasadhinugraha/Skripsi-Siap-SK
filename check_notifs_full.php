<?php
include 'vendor/autoload.php';
$app = include 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$notifs = Illuminate\Support\Facades\DB::table('notifications')->orderBy('created_at', 'desc')->get();
echo "Total notifications: " . $notifs->count() . PHP_EOL;
foreach($notifs as $n) {
    echo "[{$n->created_at}] To: {$n->notifiable_id}, Type: {$n->type}" . PHP_EOL;
    echo "Data: " . $n->data . PHP_EOL . PHP_EOL;
}
