<?php

/**
 * Image Compression & WebP Conversion Script
 * 
 * This script compresses existing images and creates WebP versions
 * Run: php optimize-images.php
 */

require __DIR__.'/vendor/autoload.php';

use Intervention\Image\ImageManagerStatic as Image;

// Configure Intervention Image
Image::configure(['driver' => 'gd']);

// Directories to process
$directories = [
    __DIR__.'/public/images',
    __DIR__.'/storage/app/public/news',
];

// Supported formats
$supportedExtensions = ['jpg', 'jpeg', 'png'];

// Settings
$jpegQuality = 85; // 0-100, lower = smaller file
$pngQuality = 8;   // 0-9, lower = better compression
$webpQuality = 85; // 0-100, lower = smaller file

$stats = [
    'processed' => 0,
    'skipped' => 0,
    'errors' => 0,
    'original_size' => 0,
    'compressed_size' => 0,
    'webp_created' => 0,
];

echo "===========================================\n";
echo "Image Optimization Script\n";
echo "===========================================\n\n";

foreach ($directories as $directory) {
    if (!is_dir($directory)) {
        echo "Skipping {$directory} (not found)\n\n";
        continue;
    }

    echo "Processing directory: {$directory}\n";
    echo "-------------------------------------------\n";

    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $file) {
        if (!$file->isFile()) {
            continue;
        }

        $extension = strtolower($file->getExtension());
        
        if (!in_array($extension, $supportedExtensions)) {
            continue;
        }

        $filePath = $file->getRealPath();
        $fileSize = $file->getSize();
        $fileName = $file->getFilename();
        
        echo "\nProcessing: {$fileName}\n";
        echo "  Original size: " . formatBytes($fileSize) . "\n";

        try {
            // Load image
            $img = Image::make($filePath);
            
            // Get original dimensions
            $width = $img->width();
            $height = $img->height();
            echo "  Dimensions: {$width}x{$height}\n";

            // Resize if too large (max width 1920px)
            if ($width > 1920) {
                $img->resize(1920, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
                echo "  Resized to: {$img->width()}x{$img->height()}\n";
            }

            // Create backup of original
            $backupPath = $filePath . '.backup';
            if (!file_exists($backupPath)) {
                copy($filePath, $backupPath);
                echo "  Backup created\n";
            }

            // Save compressed version
            if (in_array($extension, ['jpg', 'jpeg'])) {
                $img->save($filePath, $jpegQuality);
            } elseif ($extension === 'png') {
                $img->save($filePath, $pngQuality);
            }

            $newSize = filesize($filePath);
            $savings = $fileSize - $newSize;
            $savingsPercent = ($savings / $fileSize) * 100;

            echo "  Compressed size: " . formatBytes($newSize) . "\n";
            echo "  Savings: " . formatBytes($savings) . " (" . number_format($savingsPercent, 1) . "%)\n";

            // Create WebP version
            $webpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $filePath);
            
            if (!file_exists($webpPath) || filemtime($filePath) > filemtime($webpPath)) {
                $img->encode('webp', $webpQuality)->save($webpPath);
                $webpSize = filesize($webpPath);
                $webpSavings = $fileSize - $webpSize;
                $webpSavingsPercent = ($webpSavings / $fileSize) * 100;
                
                echo "  WebP created: " . formatBytes($webpSize) . "\n";
                echo "  WebP savings: " . formatBytes($webpSavings) . " (" . number_format($webpSavingsPercent, 1) . "%)\n";
                
                $stats['webp_created']++;
            } else {
                echo "  WebP exists (skipped)\n";
            }

            $stats['processed']++;
            $stats['original_size'] += $fileSize;
            $stats['compressed_size'] += $newSize;

        } catch (Exception $e) {
            echo "  ERROR: " . $e->getMessage() . "\n";
            $stats['errors']++;
            
            // Restore backup if compression failed
            if (file_exists($backupPath)) {
                copy($backupPath, $filePath);
                unlink($backupPath);
            }
        }
    }

    echo "\n";
}

// Print summary
echo "===========================================\n";
echo "Optimization Summary\n";
echo "===========================================\n";
echo "Files processed: {$stats['processed']}\n";
echo "WebP versions created: {$stats['webp_created']}\n";
echo "Errors: {$stats['errors']}\n";
echo "Total original size: " . formatBytes($stats['original_size']) . "\n";
echo "Total compressed size: " . formatBytes($stats['compressed_size']) . "\n";

if ($stats['original_size'] > 0) {
    $totalSavings = $stats['original_size'] - $stats['compressed_size'];
    $totalSavingsPercent = ($totalSavings / $stats['original_size']) * 100;
    echo "Total savings: " . formatBytes($totalSavings) . " (" . number_format($totalSavingsPercent, 1) . "%)\n";
}

echo "\nDone!\n";
echo "Note: Backups saved with .backup extension\n";
echo "Remove backups when satisfied: find . -name '*.backup' -delete\n";

/**
 * Format bytes to human readable format
 */
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}
