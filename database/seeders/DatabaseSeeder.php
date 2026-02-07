<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LetterType;
use App\Models\News;
use App\Models\Biodata;
use Database\Seeders\RwUserSeeder;
use Database\Seeders\RtUserSeeder;
use Database\Seeders\KadesUserSeeder;
use Database\Seeders\RtRwSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@ciasmara.desa.id'],
            [
                'email' => 'admin@ciasmara.desa.id',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'is_approved' => true,
            ]
        );

        Biodata::updateOrCreate(
            ['user_email' => $adminUser->email],
            [
                'name' => 'Admin Desa Ciasmara',
                'nik' => '1234567890123456',
                'gender' => 'L',
                'birth_date' => '1980-01-01',
                'address' => 'Kantor Desa Ciasmara',
                'phone' => '081234567890',
                'kk_number' => '1234567890123456',
            ]
        );

        // Seed master RT/RW officials first (before creating user accounts)
        $this->call(RtRwSeeder::class);

        // Create RW and RT Users from Seeders
        $this->call(RwUserSeeder::class);
        $this->call(RtUserSeeder::class);

        // Create Sample User linked to an RT and RW
        $wargaUser = User::updateOrCreate(
            ['email' => 'warga@example.com'],
            [
                'email' => 'warga@example.com',
                'username' => 'warga',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
                'is_approved' => true,
            ]
        );

        Biodata::updateOrCreate(
            ['user_email' => $wargaUser->email],
            [
                'name' => 'Warga Desa Ciasmara',
                'nik' => '1234567890123459',
                'gender' => 'P',
                'birth_date' => '1990-01-01',
                'address' => 'RT 01/RW 01 Desa Ciasmara',
                'phone' => '081234567893',
                'kk_number' => '1234567890123459',
                'rt_code' => 'RT01-RW01',
                'rw_code' => 'RW01',
            ]
        );

        // Create Letter Types
        $letterTypes = [
            [
                'name' => 'Surat Keterangan Domisili',
                'description' => 'Surat keterangan tempat tinggal/domisili',
                'required_fields' => [
                    'kampung' => 'text',
                    'keperluan' => 'text'
                ],
                'template' => 'keterangan-domisili',
                'is_active' => true,
            ],
            [
                'name' => 'Surat Pengantar SKCK',
                'description' => 'Surat pengantar untuk pembuatan SKCK',
                'required_fields' => [
                    'keperluan' => 'text',
                    'kepolisian_tujuan' => 'text'
                ],
                'template' => 'suratpengantarskck',
                'is_active' => true,
            ],
            [
                'name' => 'Surat Keterangan Usaha',
                'description' => 'Surat keterangan untuk usaha/bisnis',
                'required_fields' => [
                    'status_usaha' => 'select',
                    'jenis_usaha' => 'text',
                    'tahun_usaha' => 'number',
                    'wilayah_usaha' => 'text'
                ],
                'template' => 'suratketeranganusaha',
                'is_active' => true,
            ],
            [
                'name' => 'Surat Keterangan Kelahiran',
                'description' => 'Surat keterangan kelahiran anak',
                'required_fields' => [
                    'nama_anakbaru' => 'text',
                    'jeniskelamin' => 'select',
                    'angka' => 'number',
                    'huruf' => 'text',
                    'nama_ayah' => 'text',
                    'tempat_lahir_ayah' => 'text',
                    'tanggal_lahir_ayah' => 'date',
                    'pekerjaan_ayah' => 'text',
                    'agama_ayah' => 'text',
                    'nik_ayah' => 'text',
                    'alamat_ayah' => 'textarea',
                    'nama_ibu' => 'text',
                    'tempat_lahir_ibu' => 'text',
                    'tanggal_lahir_ibu' => 'date',
                    'pekerjaan_ibu' => 'text',
                    'agama_ibu' => 'text',
                    'nik_ibu' => 'text',
                    'alamat_ibu' => 'textarea',
                    'tempat_lahir' => 'text',
                    'hari_lahir' => 'text',
                    'tanggal_lahir' => 'date',
                    'waktu_lahir' => 'time'
                ],
                'template' => 'suratketerangankelahiran',
                'is_active' => true,
            ],
            [
                'name' => 'Surat Keterangan Kelahiran Laki-laki',
                'description' => 'Surat keterangan kelahiran khusus laki-laki',
                'required_fields' => [
                    'nama_anakbaru' => 'text',
                    'angka' => 'number',
                    'huruf' => 'text',
                    'nama_ayah' => 'text',
                    'tempat_lahir_ayah' => 'text',
                    'tanggal_lahir_ayah' => 'date',
                    'pekerjaan_ayah' => 'text',
                    'agama_ayah' => 'text',
                    'nik_ayah' => 'text',
                    'alamat_ayah' => 'textarea',
                    'nama_ibu' => 'text',
                    'tempat_lahir_ibu' => 'text',
                    'tanggal_lahir_ibu' => 'date',
                    'pekerjaan_ibu' => 'text',
                    'agama_ibu' => 'text',
                    'nik_ibu' => 'text',
                    'alamat_ibu' => 'textarea',
                    'tempat_lahir' => 'text',
                    'hari_lahir' => 'text',
                    'tanggal_lahir' => 'date',
                    'waktu_lahir' => 'time'
                ],
                'template' => 'suratkerangankelahiranlakilaki',
                'is_active' => true,
            ],
            [
                'name' => 'Surat Keterangan Kehilangan',
                'description' => 'Surat keterangan kehilangan dokumen/barang',
                'required_fields' => [
                    'barang_hilang' => 'text',
                    'tempat_hilang' => 'text',
                    'tanggal_hilang' => 'date',
                    'kronologi' => 'textarea',
                    'keperluan' => 'text'
                ],
                'template' => 'suratketerangankehilangan',
                'is_active' => true,
            ],
            [
                'name' => 'Surat Keterangan Kematian',
                'description' => 'Surat keterangan kematian',
                'required_fields' => [
                    'nama_almarhum' => 'text',
                    'tempat_lahir_almarhum' => 'text',
                    'tanggal_lahir_almarhum' => 'date',
                    'umur_almarhum' => 'number',
                    'agama_almarhum' => 'text',
                    'pekerjaan_almarhum' => 'text',
                    'alamat_almarhum' => 'textarea',
                    'tempat_meninggal' => 'text',
                    'tanggal_meninggal' => 'date',
                    'waktu_meninggal' => 'time',
                    'sebab_meninggal' => 'text',
                    'nama_pelapor' => 'text',
                    'hubungan_pelapor' => 'text'
                ],
                'template' => 'suratketerangankematian',
                'is_active' => true,
            ],
            [
                'name' => 'Surat Keterangan Tidak Mampu',
                'description' => 'Surat keterangan tidak mampu/miskin',
                'required_fields' => [
                    'keperluan' => 'text',
                    'penghasilan_perbulan' => 'number',
                    'jumlah_tanggungan' => 'number',
                    'kondisi_rumah' => 'text',
                    'pekerjaan_utama' => 'text'
                ],
                'template' => 'suratketerangantidakmampu',
                'is_active' => true,
            ],
        ];

        foreach ($letterTypes as $type) {
            LetterType::updateOrCreate(
                ['name' => $type['name']],
                $type
            );
        }

        // Create Sample News
        News::updateOrCreate(
            ['slug' => 'selamat-datang-di-portal-desa-ciasmara'],
            [
                'title' => 'Selamat Datang di Portal Desa Ciasmara',
                'excerpt' => 'Portal resmi untuk layanan administrasi desa Ciasmara telah diluncurkan',
                'content' => 'Dengan bangga kami mengumumkan peluncuran portal resmi Desa Ciasmara yang memungkinkan warga untuk mengajukan berbagai surat administrasi secara online. Portal ini dibuat untuk mempermudah pelayanan kepada masyarakat.',
                'status' => 'published',
                'category' => 'announcement',
                'author_email' => 'admin@ciasmara.desa.id',
                'published_at' => now(),
            ]
        );

        News::updateOrCreate(
            ['slug' => 'cara-menggunakan-layanan-online-desa'],
            [
                'title' => 'Cara Menggunakan Layanan Online Desa',
                'excerpt' => 'Panduan lengkap menggunakan layanan administrasi online',
                'content' => 'Berikut adalah panduan lengkap untuk menggunakan layanan administrasi online Desa Ciasmara: 1. Daftar akun, 2. Verifikasi oleh admin, 3. Login dan ajukan surat, 4. Tunggu persetujuan RT/RW, 5. Download surat yang sudah jadi.',
                'status' => 'published',
                'category' => 'news',
                'author_email' => 'admin@ciasmara.desa.id',
                'published_at' => now()->subDays(1),
            ]
        );
    }
}
