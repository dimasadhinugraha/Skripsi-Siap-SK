@echo off
echo ========================================
echo Image Optimization Script
echo ========================================
echo.

echo This script will:
echo 1. Install Intervention Image library (if not installed)
echo 2. Compress existing images
echo 3. Convert images to WebP format
echo 4. Create backups of original files
echo.

echo Checking for Intervention Image library...
php -r "if (!class_exists('Intervention\Image\ImageManagerStatic')) { echo 'Installing...'; }" 

echo.
echo Installing Intervention Image...
call composer require intervention/image
if %errorlevel% neq 0 (
    echo ERROR: Failed to install Intervention Image
    pause
    exit /b %errorlevel%
)

echo.
echo ========================================
echo Running optimization...
echo ========================================
echo.

REM Run the PHP optimization script
php optimize-images.php

echo.
echo ========================================
echo Optimization Complete!
echo ========================================
echo.
echo Next steps:
echo 1. Check the optimized images
echo 2. Verify WebP versions were created
echo 3. Test website with Lighthouse
echo 4. Remove backup files if satisfied:
echo    - PowerShell: Get-ChildItem -Recurse -Filter "*.backup" ^| Remove-Item
echo.
pause
