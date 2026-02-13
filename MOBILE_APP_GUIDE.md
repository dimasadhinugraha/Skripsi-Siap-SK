# Panduan Menjalankan Aplikasi Mobile (Android)

Proyek ini telah dikonfigurasi menggunakan **Capacitor** untuk mengubah website Laravel menjadi aplikasi Android Native (WebView).

## Prasyarat
Untuk mem-build menjadi APK, Anda harus memiliki:
1.  **Android Studio** (Terinstall di komputer).
2.  **Java JDK** 17 atau terbaru.

## Cara Menjalankan di Emulator Android

### 1. Jalankan Server Laravel
Agar aplikasi di HP/Emulator bisa mengakses data, jalankan server Laravel dengan host `0.0.0.0`:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
_Biarkan terminal ini tetap berjalan._

### 2. Buka Project Android
Jalankan perintah berikut di terminal baru untuk membuka Android Studio:
```bash
npx cap open android
```
Tunggu hingga Android Studio selesai melakukan "Gradle Sync".

### 3. Jalankan Aplikasi
Tekan tombol **Run (▶)** di Android Studio. Pilih Emulator yang tersedia.

## Konfigurasi Alamat Server
Secara default, aplikasi diatur untuk mengakses `http://10.0.2.2:8000` (Localhost Emulator Android).

Jika Anda ingin menjalankan di **HP Asli** (bukan emulator):
1.  Pastikan HP dan Laptop terhubung ke WiFi yang sama.
2.  Cek IP Laptop Anda (misal: `192.168.1.5`).
3.  Buka file `capacitor.config.json` di VS Code.
4.  Ubah bagian `url`:
    ```json
    "server": {
        "url": "http://192.168.1.5:8000",
        "cleartext": true
    }
    ```
5.  Jalankan perintah ini untuk menyimpan pengaturan:
    ```bash
    npx cap sync
    ```
6.  Build ulang / Run lagi dari Android Studio.

## Masalah Umum
*   **Halaman Putih / Error Connection**: Pastikan server `php artisan serve` menyala dan IP address benar.
*   **Asset Gambar Tidak Muncul**: Pastikan Anda menjalankan `php artisan storage:link`.
