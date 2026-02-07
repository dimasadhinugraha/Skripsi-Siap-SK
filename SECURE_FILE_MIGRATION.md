# Migrasi File dari Public ke Private Storage

## Langkah-langkah Migrasi

### 1. Pindahkan File yang Sudah Ada

Jalankan perintah berikut untuk memindahkan file dari `storage/app/public` ke `storage/app`:

```bash
# Pindahkan dokumen KTP
xcopy "storage\app\public\documents\ktp\*" "storage\app\documents\ktp\" /E /I /Y

# Pindahkan dokumen KK
xcopy "storage\app\public\documents\kk\*" "storage\app\documents\kk\" /E /I /Y

# Pindahkan dokumen anggota keluarga
xcopy "storage\app\public\family-member-documents\*" "storage\app\family-member-documents\" /E /I /Y

# Pindahkan dokumen transfer
xcopy "storage\app\public\transfer-documents\*" "storage\app\transfer-documents\" /E /I /Y

# Pindahkan foto profil
xcopy "storage\app\public\profile-photos\*" "storage\app\profile-photos\" /E /I /Y
```

### 2. Update Database (Opsional jika path berubah)

Jika path di database masih mengandung prefix, tidak perlu diubah karena sistem sudah menangani keduanya.

### 3. Hapus File Lama (HATI-HATI!)

**HANYA LAKUKAN SETELAH MEMASTIKAN SEMUA FILE SUDAH DIPINDAH DAN SISTEM BERJALAN NORMAL!**

```bash
# Backup dulu
xcopy "storage\app\public\documents" "backup_documents\" /E /I /Y

# Lalu hapus
rmdir "storage\app\public\documents" /S /Q
rmdir "storage\app\public\family-member-documents" /S /Q
rmdir "storage\app\public\transfer-documents" /S /Q
rmdir "storage\app\public\profile-photos" /S /Q
```

## Cara Kerja Sistem Baru

### Keamanan
- **File tidak bisa diakses langsung** melalui URL publik
- **Authorization check** - hanya pemilik atau admin/rt/rw yang bisa akses
- **Path tersembunyi** - tidak ada yang tahu lokasi fisik file

### Akses File
File sekarang diakses melalui routes yang ter-proteksi:

- `/files/ktp?path=...` - Untuk KTP
- `/files/kk?path=...` - Untuk KK  
- `/files/family-document?path=...` - Untuk dokumen keluarga
- `/files/transfer-document?path=...` - Untuk dokumen transfer
- `/files/profile-photo?path=...` - Untuk foto profil

### Helper Function
Gunakan `secure_file_url()` di Blade:

```php
<!-- KTP -->
<img src="{{ secure_file_url($user->biodata->ktp_photo, 'ktp') }}" />

<!-- KK -->
<img src="{{ secure_file_url($user->biodata->kk_photo, 'kk') }}" />

<!-- Dokumen Keluarga -->
<img src="{{ secure_file_url($familyMember->supporting_document, 'family-document') }}" />

<!-- Profile Photo -->
<img src="{{ secure_file_url($user->profile_photo, 'profile-photo') }}" />
```

## Tes Keamanan

Coba akses langsung URL berikut (harus gagal):
```
http://localhost:8000/storage/documents/ktp/nama_file.jpg
```

Harus menampilkan 404 atau tidak bisa diakses.

Sedangkan akses via route (harus berhasil jika login):
```
http://localhost:8000/files/ktp?path=documents/ktp/nama_file.jpg
```

## Authorization Rules

| File Type | User Biasa | RT/RW/Kades | Admin |
|-----------|-----------|-------------|-------|
| KTP Sendiri | ✅ | ✅ | ✅ |
| KTP Orang Lain | ❌ | ✅ | ✅ |
| KK Sendiri | ✅ | ✅ | ✅ |
| KK Orang Lain | ❌ | ✅ | ✅ |
| Dokumen Keluarga Sendiri | ✅ | ✅ | ✅ |
| Dokumen Keluarga Orang Lain | ❌ | ✅ | ✅ |
| Profile Photo (semua user login) | ✅ | ✅ | ✅ |

## Troubleshooting

### File tidak muncul?
1. Pastikan file ada di `storage/app/` bukan `storage/app/public/`
2. Cek permission folder storage
3. Clear cache: `php artisan cache:clear`

### Unauthorized error?
1. Pastikan user sudah login
2. Cek apakah user punya akses ke file tersebut
3. Lihat log di `storage/logs/laravel.log`
