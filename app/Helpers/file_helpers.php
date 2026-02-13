<?php

use App\Helpers\FileHelper;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;

if (!function_exists('secure_file_url')) {
    /**
     * Generate secure URL for protected files
     */
    function secure_file_url(?string $path, string $type = 'profile-photo'): string
    {
        if (!$path) {
            return '';
        }

        return match($type) {
            'ktp' => FileHelper::ktpUrl($path),
            'kk' => FileHelper::kkUrl($path),
            'family-document' => FileHelper::familyDocumentUrl($path),
            'transfer-document' => FileHelper::transferDocumentUrl($path),
            'profile-photo' => FileHelper::profilePhotoUrl($path),
            default => FileHelper::profilePhotoUrl($path),
        };
    }
}

if (!function_exists('convert_to_webp')) {
    /**
     * Convert uploaded image to WebP format
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $directory Directory to store the file (e.g., 'profile-photos')
     * @param string $disk Storage disk ('public' or 'local')
     * @param int $quality WebP quality (0-100)
     * @return string The stored file path
     */
    function convert_to_webp($file, string $directory, string $disk = 'local', int $quality = 90): string
    {
        // Generate unique filename with webp extension
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $filename = preg_replace('/[^a-zA-Z0-9_-]/', '', $filename);
        $filename = $filename . '_' . time() . '_' . uniqid() . '.webp';
        
        // Initialize ImageManager with GD driver
        $manager = new ImageManager(new Driver());
        
        // Read and convert image to WebP
        $image = $manager->read($file->getRealPath());
        
        // Encode to WebP format
        $encoded = $image->toWebp($quality);
        
        // Store the WebP file
        $path = $directory . '/' . $filename;
        Storage::disk($disk)->put($path, (string) $encoded);
        
        return $path;
    }
}

if (!function_exists('convert_to_webp_with_resize')) {
    /**
     * Convert uploaded image to WebP format with optional resize
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $directory Directory to store the file
     * @param string $disk Storage disk ('public' or 'local')
     * @param int $quality WebP quality (0-100)
     * @param int|null $maxWidth Maximum width (maintains aspect ratio if set)
     * @param int|null $maxHeight Maximum height (maintains aspect ratio if set)
     * @return string The stored file path
     */
    function convert_to_webp_with_resize($file, string $directory, string $disk = 'local', int $quality = 90, ?int $maxWidth = null, ?int $maxHeight = null): string
    {
        // Generate unique filename with webp extension
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $filename = preg_replace('/[^a-zA-Z0-9_-]/', '', $filename);
        $filename = $filename . '_' . time() . '_' . uniqid() . '.webp';
        
        // Initialize ImageManager with GD driver
        $manager = new ImageManager(new Driver());
        
        // Read image
        $image = $manager->read($file->getRealPath());
        
        // Resize if dimensions specified
        if ($maxWidth || $maxHeight) {
            $image = $image->scale($maxWidth, $maxHeight);
        }
        
        // Encode to WebP format
        $encoded = $image->toWebp($quality);
        
        // Store the WebP file
        $path = $directory . '/' . $filename;
        Storage::disk($disk)->put($path, (string) $encoded);
        
        return $path;
    }
}
