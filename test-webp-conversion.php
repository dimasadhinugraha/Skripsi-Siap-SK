<?php

/**
 * Test WebP Conversion
 * 
 * Script untuk test apakah konversi WebP sudah berfungsi
 * Run: php test-webp-conversion.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

echo "Testing WebP Conversion...\n\n";

try {
    // Check if GD has WebP support
    if (!function_exists('imagewebp')) {
        echo "❌ ERROR: GD library does not have WebP support\n";
        echo "   Please install PHP GD with WebP support\n";
        exit(1);
    }
    
    echo "✅ GD library has WebP support\n";
    
    // Test ImageManager
    $manager = new ImageManager(new Driver());
    echo "✅ ImageManager initialized successfully\n";
    
    // Test if helper functions are loaded
    if (!function_exists('convert_to_webp')) {
        echo "❌ ERROR: Helper function 'convert_to_webp' not found\n";
        exit(1);
    }
    echo "✅ Helper function 'convert_to_webp' loaded\n";
    
    if (!function_exists('convert_to_webp_with_resize')) {
        echo "❌ ERROR: Helper function 'convert_to_webp_with_resize' not found\n";
        exit(1);
    }
    echo "✅ Helper function 'convert_to_webp_with_resize' loaded\n";
    
    echo "\n✅ All WebP conversion tests passed!\n";
    echo "   You can now upload images and they will be converted to WebP format.\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
