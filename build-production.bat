@echo off
echo ========================================
echo Building Production Assets
echo ========================================
echo.

echo [1/5] Installing dependencies...
call npm install
if %errorlevel% neq 0 exit /b %errorlevel%
echo.

echo [2/5] Building Vite assets...
call npm run build
if %errorlevel% neq 0 exit /b %errorlevel%
echo.

echo [3/5] Clearing Laravel caches...
call php artisan cache:clear
call php artisan config:clear
call php artisan view:clear
call php artisan route:clear
echo.

echo [4/5] Optimizing Laravel...
call php artisan optimize
echo.

echo [5/5] Production build complete!
echo.
echo ========================================
echo Your application is ready for deployment
echo ========================================
echo.
echo Next steps:
echo 1. Test with Lighthouse
echo 2. Upload to production server
echo 3. Verify .htaccess is working
echo 4. Check cache headers
echo.
pause
