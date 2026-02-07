<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$lr = \App\Models\LetterRequest::find(1);

if ($lr) {
    $biodata = $lr->user->biodata;
    
    if ($biodata) {
        echo "Current biodata:\n";
        echo "User: " . $lr->user->name . "\n";
        echo "Old RT ID: " . $biodata->rt_id . "\n";
        echo "Old RW ID: " . $biodata->rw_id . "\n\n";
        
        $biodata->rt_id = 1; // RT 001
        $biodata->rw_id = 2; // RW 001
        $biodata->save();
        
        echo "Updated biodata:\n";
        echo "New RT ID: " . $biodata->rt_id . " (RT 001 - Dimas)\n";
        echo "New RW ID: " . $biodata->rw_id . " (RW 001 - Budi Hartono)\n";
    }
}
