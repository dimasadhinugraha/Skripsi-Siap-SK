<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Biodata;

echo "Fixing RT/RW IDs for all biodatas...\n\n";

$biodatas = Biodata::whereNotNull('rt_rw')->get();

$fixed = 0;
$errors = 0;

foreach ($biodatas as $biodata) {
    echo "Checking biodata ID {$biodata->id} - RT/RW: {$biodata->rt_rw}\n";
    
    $rtNumber = null;
    $rwNumber = null;
    
    // Parse different formats: "005/003", "RT 01/RW 1", "RW 1", "RT 1"
    if (preg_match('/^(\d+)\/(\d+)$/', $biodata->rt_rw, $matches)) {
        // Format: "005/003"
        $rtNumber = (int) $matches[1];
        $rwNumber = (int) $matches[2];
    } elseif (preg_match('/RT\s*(\d+).*RW\s*(\d+)/i', $biodata->rt_rw, $matches)) {
        // Format: "RT 01/RW 1" or "RT 1 / RW 1"
        $rtNumber = (int) $matches[1];
        $rwNumber = (int) $matches[2];
    } elseif (preg_match('/^RW\s*(\d+)$/i', $biodata->rt_rw, $matches)) {
        // Format: "RW 1" (only RW, no RT)
        $rwNumber = (int) $matches[1];
    } elseif (preg_match('/^RT\s*(\d+)$/i', $biodata->rt_rw, $matches)) {
        // Format: "RT 1" (only RT, no RW)
        $rtNumber = (int) $matches[1];
    }
    
    if ($rtNumber || $rwNumber) {
        echo "  Parsed: RT=" . ($rtNumber ?? 'null') . ", RW=" . ($rwNumber ?? 'null') . "\n";
        
        // Find RT user
        $rtUser = null;
        if ($rtNumber) {
            $rtUser = User::where('role', 'rt')
                ->where('email', 'rt' . str_pad($rtNumber, 2, '0', STR_PAD_LEFT) . '@ciasmara.desa.id')
                ->first();
        }
            
        // Find RW user
        $rwUser = null;
        if ($rwNumber) {
            $rwUser = User::where('role', 'rw')
                ->where('email', 'rw' . str_pad($rwNumber, 1, '0', STR_PAD_LEFT) . '@ciasmara.desa.id')
                ->first();
        }
        
        $updated = false;
        if ($rtUser) {
            $biodata->rt_id = $rtUser->id;
            $updated = true;
            echo "  ✓ Set rt_id={$rtUser->id}\n";
        } else if ($rtNumber) {
            echo "  ✗ RT user not found\n";
            $errors++;
        }
        
        if ($rwUser) {
            $biodata->rw_id = $rwUser->id;
            $updated = true;
            echo "  ✓ Set rw_id={$rwUser->id}\n";
        } else if ($rwNumber) {
            echo "  ✗ RW user not found\n";
            $errors++;
        }
        
        if ($updated) {
            $biodata->save();
            $fixed++;
        }
    } else {
        echo "  - Skipped (invalid format)\n";
    }
    
    echo "\n";
}

echo "\nDone!\n";
echo "Fixed: {$fixed}\n";
echo "Errors: {$errors}\n";
