# Panduan Enkripsi Data Sensitif

## 📋 Ringkasan

Sistem enkripsi telah diterapkan untuk melindungi data sensitif pengguna. Data berikut ini telah dienkripsi di database:

### Data yang Dienkripsi

1. **Tabel `biodatas`**:
   - `nik` - Nomor Induk Kependudukan
   - `kk_number` - Nomor Kartu Keluarga
   - `address` - Alamat lengkap

2. **Tabel `family_members`**:
   - `nik` - Nomor Induk Kependudukan anggota keluarga

3. **Tabel `transfer_requests`**:
   - `to_address` - Alamat tujuan perpindahan
   - `to_kk_number` - Nomor KK tujuan perpindahan

## 🔒 Cara Kerja

### Enkripsi Otomatis
Data akan dienkripsi **otomatis** saat disimpan ke database menggunakan Laravel Eloquent:

```php
// Saat menyimpan data
$biodata = new Biodata();
$biodata->nik = '1234567890123456'; // Akan otomatis dienkripsi
$biodata->save();
```

### Dekripsi Otomatis
Data akan didekripsi **otomatis** saat dibaca dari database:

```php
// Saat membaca data
$biodata = Biodata::find(1);
echo $biodata->nik; // Akan otomatis didekripsi dan menampilkan: 1234567890123456
```

## 💻 Implementasi di Kode

### Model dengan Enkripsi

Semua model berikut sudah dilengkapi dengan accessor/mutator untuk enkripsi otomatis:

- `App\Models\Biodata`
- `App\Models\FamilyMember`
- `App\Models\TransferRequest`

### Contoh Implementasi

```php
// Di Model Biodata
public function setNikAttribute($value)
{
    $this->attributes['nik'] = $value ? encrypt($value) : null;
}

public function getNikAttribute($value)
{
    if (!$value) return null;
    
    try {
        return decrypt($value);
    } catch (\Exception $e) {
        return $value; // Backward compatibility
    }
}
```

## 🎯 Penggunaan di UI

### Menampilkan Data Terenkripsi

Data akan ditampilkan normal di UI karena dekripsi otomatis:

```blade
<!-- Di Blade Template -->
<p>NIK: {{ $user->biodata->nik }}</p>
<p>Nomor KK: {{ $user->biodata->kk_number }}</p>
<p>Alamat: {{ $user->biodata->address }}</p>
```

### Form Input

Tidak ada perubahan pada form input. Data akan dienkripsi otomatis saat disimpan:

```blade
<input type="text" name="nik" value="{{ old('nik', $biodata->nik ?? '') }}">
```

## 🔐 Keamanan

### APP_KEY Penting!
- Enkripsi Laravel menggunakan `APP_KEY` dari file `.env`
- **JANGAN PERNAH** mengubah `APP_KEY` setelah data terenkripsi disimpan
- Backup `APP_KEY` Anda dengan aman
- Jika `APP_KEY` hilang, data terenkripsi tidak bisa didekripsi lagi

### Di Database
Data di database akan terlihat seperti ini:
```
eyJpdiI6ImlUTURuZ0NGOUxIRSt5eUcycm...
```

Ini adalah format encrypted Laravel yang aman.

## 🚀 Migration

Migration sudah dijalankan dan mencakup:
- ✅ Mengubah tipe kolom dari VARCHAR ke TEXT
- ✅ Menghapus unique constraint (karena encrypted data tidak bisa di-unique)
- ✅ Mengenkripsi data existing (jika ada)
- ✅ Backward compatibility dengan data lama

## ⚠️ Catatan Penting

1. **Unique Constraint Dihapus**: Kolom NIK di tabel `biodatas` dan `family_members` tidak lagi memiliki unique constraint karena data terenkripsi tidak bisa dibandingkan langsung.

2. **Validasi Duplikasi**: Validasi untuk mencegah duplikasi NIK harus dilakukan di aplikasi level, bukan database level.

3. **Backup**: Selalu backup `APP_KEY` Anda sebelum deploy ke production.

4. **Performance**: Enkripsi/dekripsi memiliki overhead minimal, tetapi untuk query besar pertimbangkan caching.

## 🔄 Rollback (Jika Diperlukan)

Untuk men-decrypt semua data dan kembali ke state sebelumnya:

```bash
php artisan migrate:rollback --step=1
```

**PERINGATAN**: Hanya lakukan rollback jika benar-benar diperlukan dan pastikan Anda memiliki backup!

## 📞 Testing

Untuk memastikan enkripsi bekerja dengan baik:

1. Buat user baru dengan registrasi
2. Cek database langsung - NIK, KK, dan alamat harus terenkripsi (format: eyJpdiI6...)
3. Login dan lihat profil - Data harus terlihat normal (terdekripsi)
4. Edit profil - Data harus bisa diupdate tanpa masalah

---

**Tanggal Implementasi**: 25 Januari 2026
**Laravel Version**: 11.x
**Encryption Method**: AES-256-CBC (Laravel Default)
