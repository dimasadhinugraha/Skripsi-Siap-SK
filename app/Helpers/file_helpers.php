<?php

use App\Helpers\FileHelper;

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
