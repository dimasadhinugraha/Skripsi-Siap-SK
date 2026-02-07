@echo off
echo ========================================
echo Migrasi File dari Public ke Private Storage
echo ========================================
echo.

REM Buat folder tujuan jika belum ada
if not exist "storage\app\documents\ktp" mkdir "storage\app\documents\ktp"
if not exist "storage\app\documents\kk" mkdir "storage\app\documents\kk"
if not exist "storage\app\family-member-documents" mkdir "storage\app\family-member-documents"
if not exist "storage\app\transfer-documents" mkdir "storage\app\transfer-documents"
if not exist "storage\app\profile-photos" mkdir "storage\app\profile-photos"

echo Memindahkan dokumen KTP...
if exist "storage\app\public\documents\ktp\*" (
    xcopy "storage\app\public\documents\ktp\*" "storage\app\documents\ktp\" /E /I /Y /Q
    echo [OK] KTP documents migrated
) else (
    echo [SKIP] No KTP documents found
)

echo.
echo Memindahkan dokumen KK...
if exist "storage\app\public\documents\kk\*" (
    xcopy "storage\app\public\documents\kk\*" "storage\app\documents\kk\" /E /I /Y /Q
    echo [OK] KK documents migrated
) else (
    echo [SKIP] No KK documents found
)

echo.
echo Memindahkan dokumen anggota keluarga...
if exist "storage\app\public\family-member-documents\*" (
    xcopy "storage\app\public\family-member-documents\*" "storage\app\family-member-documents\" /E /I /Y /Q
    echo [OK] Family member documents migrated
) else (
    echo [SKIP] No family member documents found
)

echo.
echo Memindahkan dokumen transfer...
if exist "storage\app\public\transfer-documents\*" (
    xcopy "storage\app\public\transfer-documents\*" "storage\app\transfer-documents\" /E /I /Y /Q
    echo [OK] Transfer documents migrated
) else (
    echo [SKIP] No transfer documents found
)

echo.
echo Memindahkan foto profil...
if exist "storage\app\public\profile-photos\*" (
    xcopy "storage\app\public\profile-photos\*" "storage\app\profile-photos\" /E /I /Y /Q
    echo [OK] Profile photos migrated
) else (
    echo [SKIP] No profile photos found
)

echo.
echo ========================================
echo Migrasi selesai!
echo ========================================
echo.
echo PENTING: Setelah memastikan sistem berjalan normal,
echo hapus file lama dengan menjalankan: delete-old-public-files.bat
echo.
pause
