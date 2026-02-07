<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$rtList = App\Models\RtRwOfficial::where('type', 'rt')->orderBy('number')->get();
$rwList = App\Models\RtRwOfficial::where('type', 'rw')->orderBy('number')->get();

echo "=== RT Officials ===\n";
echo "Total RT: " . $rtList->count() . "\n\n";

foreach ($rtList as $rt) {
    echo "RT " . str_pad($rt->number, 3, '0', STR_PAD_LEFT) . "\n";
    echo "Name: " . $rt->name . "\n";
    echo "Phone: " . ($rt->phone ?? '-') . "\n";
    if ($rt->user_id) {
        $user = App\Models\User::find($rt->user_id);
        echo "User: " . ($user ? $user->name : 'Not found') . "\n";
    }
    echo "\n";
}

echo "=== RW Officials ===\n";
echo "Total RW: " . $rwList->count() . "\n\n";

foreach ($rwList as $rw) {
    echo "RW " . str_pad($rw->number, 3, '0', STR_PAD_LEFT) . "\n";
    echo "Name: " . $rw->name . "\n";
    echo "Phone: " . ($rw->phone ?? '-') . "\n";
    if ($rw->user_id) {
        $user = App\Models\User::find($rw->user_id);
        echo "User: " . ($user ? $user->name : 'Not found') . "\n";
    }
    echo "\n";
}
