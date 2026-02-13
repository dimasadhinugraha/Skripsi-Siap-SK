<?php
include 'vendor/autoload.php';
$app = include 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$notifs = Illuminate\Support\Facades\DB::table('notifications')->latest()->get();
foreach($notifs as $n) {
    echo "ID: {$n->id}, Notifiable: [{$n->notifiable_id}], Type: {$n->type}" . PHP_EOL;
}
