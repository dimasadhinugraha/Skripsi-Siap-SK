<?php

namespace App\Helpers;

class FileHelper
{
    /**
     * Generate secure URL for KTP photo
     */
    public static function ktpUrl(?string $path): string
    {
        if (!$path) {
            return '';
        }
        return route('files.ktp', ['path' => $path]);
    }

    /**
     * Generate secure URL for KK photo
     */
    public static function kkUrl(?string $path): string
    {
        if (!$path) {
            return '';
        }
        return route('files.kk', ['path' => $path]);
    }

    /**
     * Generate secure URL for family member document
     */
    public static function familyDocumentUrl(?string $path): string
    {
        if (!$path) {
            return '';
        }
        return route('files.family-document', ['path' => $path]);
    }

    /**
     * Generate secure URL for transfer document
     */
    public static function transferDocumentUrl(?string $path): string
    {
        if (!$path) {
            return '';
        }
        return route('files.transfer-document', ['path' => $path]);
    }

    /**
     * Generate secure URL for profile photo
     */
    public static function profilePhotoUrl(?string $path): string
    {
        if (!$path) {
            return '';
        }
        return route('files.profile-photo', ['path' => $path]);
    }
}
