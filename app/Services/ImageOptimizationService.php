<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ImageOptimizationService
{
    /**
     * Generate responsive image URLs with WebP support
     * 
     * @param string $path
     * @param array $sizes Example: [640, 768, 1024, 1366]
     * @return array
     */
    public static function getResponsiveImageUrls($path, $sizes = [640, 768, 1024, 1366])
    {
        if (empty($path)) {
            return ['src' => asset('images/desaciasmara.jpg'), 'srcset' => '', 'srcset_webp' => ''];
        }

        $isStoragePath = str_starts_with($path, 'news/') || str_starts_with($path, 'public/');
        $baseUrl = $isStoragePath ? Storage::url($path) : $path;
        
        // For now, return the original image with placeholder for future WebP support
        return [
            'src' => $baseUrl,
            'srcset' => $baseUrl,
            'srcset_webp' => '',
            'has_webp' => false
        ];
    }

    /**
     * Get picture element attributes for modern image formats
     * 
     * @param string $path
     * @param string $alt
     * @param array $classes
     * @param array $attributes
     * @return string
     */
    public static function getPictureElement($path, $alt = '', $classes = [], $attributes = [])
    {
        $imageData = self::getResponsiveImageUrls($path);
        $classString = !empty($classes) ? ' class="' . implode(' ', $classes) . '"' : '';
        $attrString = '';
        
        foreach ($attributes as $key => $value) {
            $attrString .= " {$key}=\"{$value}\"";
        }

        return [
            'src' => $imageData['src'],
            'classes' => $classString,
            'attributes' => $attrString,
            'alt' => $alt
        ];
    }

    /**
     * Check if WebP version exists
     * 
     * @param string $path
     * @return bool
     */
    public static function hasWebPVersion($path)
    {
        if (empty($path)) {
            return false;
        }

        $webpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $path);
        
        if (str_starts_with($path, 'news/') || str_starts_with($path, 'public/')) {
            return Storage::exists($webpPath);
        }

        return file_exists(public_path($webpPath));
    }

    /**
     * Get WebP path if available
     * 
     * @param string $path
     * @return string|null
     */
    public static function getWebPPath($path)
    {
        if (empty($path)) {
            return null;
        }

        $webpPath = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $path);
        
        if (self::hasWebPVersion($path)) {
            if (str_starts_with($path, 'news/') || str_starts_with($path, 'public/')) {
                return Storage::url($webpPath);
            }
            return asset($webpPath);
        }

        return null;
    }
}
