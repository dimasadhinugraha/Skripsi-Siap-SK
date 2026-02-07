<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role;
        
        $faqs = $this->getFaqsByRole($role);
        
        return view('faq.index', compact('faqs', 'role'));
    }
    
    private function getFaqsByRole($role)
    {
        $commonFaqs = [
            [
                'category' => 'Profile',
                'items' => [
                    [
                        'question' => 'Bagaimana cara mengubah profil saya?',
                        'answer' => '1. Klik menu "Profile" di sidebar<br>2. Klik tombol "Edit Profile"<br>3. Ubah data yang diperlukan<br>4. Klik tombol "Simpan"'
                    ],
                    [
                        'question' => 'Bagaimana cara mengubah password?',
                        'answer' => '1. Klik menu "Profile" di sidebar<br>2. Scroll ke bagian "Update Password"<br>3. Masukkan password lama<br>4. Masukkan password baru<br>5. Konfirmasi password baru<br>6. Klik tombol "Simpan"'
                    ]
                ]
            ],
            [
                'category' => 'Chat',
                'items' => [
                    [
                        'question' => 'Bagaimana cara menggunakan fitur chat?',
                        'answer' => '1. Klik menu "Chat" di sidebar<br>2. Pilih user yang ingin diajak chat dari daftar di sebelah kiri<br>3. Ketik pesan di kolom input bagian bawah<br>4. Tekan Enter atau klik tombol kirim'
                    ],
                    [
                        'question' => 'Bagaimana cara melihat status online/offline user?',
                        'answer' => 'Status online ditandai dengan titik hijau di samping nama user. Jika tidak ada titik hijau, berarti user sedang offline.'
                    ]
                ]
            ]
        ];
        
        switch ($role) {
            case 'admin':
                return array_merge($commonFaqs, [
                    [
                        'category' => 'Verifikasi Warga',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara memverifikasi warga baru?',
                                'answer' => '1. Klik menu "Verifikasi & Persetujuan" di sidebar<br>2. Pilih "Verifikasi Warga"<br>3. Lihat daftar warga yang menunggu verifikasi<br>4. Klik tombol "Verifikasi" pada warga yang akan diverifikasi<br>5. Periksa data warga<br>6. Klik "Setujui" untuk menerima atau "Tolak" untuk menolak'
                            ],
                            [
                                'question' => 'Apa yang harus diperiksa saat verifikasi warga?',
                                'answer' => 'Pastikan data-data berikut sudah benar:<br>- NIK (16 digit)<br>- Nama lengkap sesuai KTP<br>- Alamat lengkap<br>- RT/RW yang sesuai<br>- Nomor telepon yang valid'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Persetujuan Anggota Keluarga',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara menyetujui penambahan anggota keluarga?',
                                'answer' => '1. Klik menu "Verifikasi & Persetujuan" di sidebar<br>2. Pilih "Persetujuan Anggota Keluarga"<br>3. Lihat daftar pengajuan penambahan anggota keluarga<br>4. Klik tombol "Detail" untuk melihat data lengkap<br>5. Klik "Setujui" untuk menerima atau "Tolak" untuk menolak'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Persetujuan Perpindahan Anggota',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara menyetujui perpindahan anggota keluarga?',
                                'answer' => '1. Klik menu "Verifikasi & Persetujuan" di sidebar<br>2. Pilih "Persetujuan Perpindahan"<br>3. Lihat daftar pengajuan perpindahan<br>4. Klik tombol "Detail" untuk melihat data lengkap<br>5. Klik "Setujui" untuk menerima atau "Tolak" untuk menolak'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Persetujuan Surat',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara melihat dan menyetujui surat?',
                                'answer' => '1. Klik menu "Persetujuan Surat" di sidebar<br>2. Lihat daftar surat yang menunggu persetujuan<br>3. Klik tombol "Detail" pada surat yang akan diproses<br>4. Periksa data surat<br>5. Klik "Setujui" untuk menyetujui atau "Tolak" untuk menolak'
                            ],
                            [
                                'question' => 'Bagaimana cara melihat riwayat surat?',
                                'answer' => '1. Klik menu "Riwayat Surat" di sidebar<br>2. Gunakan filter untuk mencari surat tertentu<br>3. Klik tombol "Detail" untuk melihat detail surat'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Kelola RT/RW',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara menambah RT/RW baru?',
                                'answer' => '1. Klik menu "Kelola RT/RW" di sidebar<br>2. Klik tombol "Tambah RT/RW"<br>3. Pilih tipe (RT atau RW)<br>4. Masukkan nomor RT/RW<br>5. Pilih user yang akan menjadi pengurus<br>6. Klik "Simpan"'
                            ],
                            [
                                'question' => 'Bagaimana cara mengubah pengurus RT/RW?',
                                'answer' => '1. Klik menu "Kelola RT/RW" di sidebar<br>2. Cari RT/RW yang akan diubah<br>3. Klik tombol "Edit"<br>4. Pilih user baru sebagai pengurus<br>5. Klik "Simpan"'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Kelola Berita',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara menambah berita?',
                                'answer' => '1. Klik menu "Kelola Berita" di sidebar<br>2. Klik tombol "Tambah Berita"<br>3. Masukkan judul berita<br>4. Tulis isi berita<br>5. Upload gambar (opsional)<br>6. Klik "Publikasikan"'
                            ],
                            [
                                'question' => 'Bagaimana cara mengedit atau menghapus berita?',
                                'answer' => '1. Klik menu "Kelola Berita" di sidebar<br>2. Cari berita yang akan diedit/dihapus<br>3. Klik tombol "Edit" untuk mengedit atau "Hapus" untuk menghapus<br>4. Jika edit, ubah data yang diperlukan dan klik "Simpan"'
                            ]
                        ]
                    ]
                ]);
                
            case 'kades':
                return array_merge($commonFaqs, [
                    [
                        'category' => 'Persetujuan Surat',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara menyetujui surat sebagai Kepala Desa?',
                                'answer' => '1. Klik menu "Persetujuan Surat" di sidebar<br>2. Lihat daftar surat yang sudah disetujui RT dan RW<br>3. Klik tombol "Detail" pada surat yang akan diproses<br>4. Periksa data surat<br>5. Klik "Setujui" untuk persetujuan final atau "Tolak" untuk menolak'
                            ],
                            [
                                'question' => 'Bagaimana cara melihat riwayat surat?',
                                'answer' => '1. Klik menu "Riwayat Surat" di sidebar<br>2. Gunakan filter untuk mencari surat tertentu<br>3. Klik tombol "Detail" untuk melihat detail surat'
                            ]
                        ]
                    ]
                ]);
                
            case 'rt':
                return array_merge($commonFaqs, [
                    [
                        'category' => 'Persetujuan Surat',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara menyetujui surat dari warga RT saya?',
                                'answer' => '1. Klik menu "Persetujuan Surat" di sidebar<br>2. Lihat daftar surat dari warga RT Anda yang menunggu persetujuan<br>3. Klik tombol "Detail" pada surat yang akan diproses<br>4. Periksa data surat<br>5. Klik "Setujui" untuk menyetujui atau "Tolak" untuk menolak'
                            ],
                            [
                                'question' => 'Bagaimana cara melihat riwayat surat?',
                                'answer' => '1. Klik menu "Riwayat Surat" di sidebar<br>2. Anda akan melihat riwayat surat dari warga RT Anda<br>3. Gunakan filter untuk mencari surat tertentu<br>4. Klik tombol "Detail" untuk melihat detail surat'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Chat dengan Warga',
                        'items' => [
                            [
                                'question' => 'Siapa saja yang bisa saya hubungi melalui chat?',
                                'answer' => 'Sebagai RT, Anda dapat chat dengan:<br>- Semua warga yang terdaftar di RT Anda<br>- Admin desa<br>Anda tidak dapat chat dengan warga RT lain atau RT/RW lain.'
                            ]
                        ]
                    ]
                ]);
                
            case 'rw':
                return array_merge($commonFaqs, [
                    [
                        'category' => 'Persetujuan Surat',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara menyetujui surat dari warga RW saya?',
                                'answer' => '1. Klik menu "Persetujuan Surat" di sidebar<br>2. Lihat daftar surat dari warga RW Anda yang sudah disetujui RT<br>3. Klik tombol "Detail" pada surat yang akan diproses<br>4. Periksa data surat<br>5. Klik "Setujui" untuk menyetujui atau "Tolak" untuk menolak'
                            ],
                            [
                                'question' => 'Bagaimana cara melihat riwayat surat?',
                                'answer' => '1. Klik menu "Riwayat Surat" di sidebar<br>2. Anda akan melihat riwayat surat dari warga RW Anda<br>3. Gunakan filter untuk mencari surat tertentu<br>4. Klik tombol "Detail" untuk melihat detail surat'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Chat dengan Warga',
                        'items' => [
                            [
                                'question' => 'Siapa saja yang bisa saya hubungi melalui chat?',
                                'answer' => 'Sebagai RW, Anda dapat chat dengan:<br>- Semua warga yang terdaftar di RW Anda<br>- Admin desa<br>Anda tidak dapat chat dengan warga RW lain atau RT/RW lain.'
                            ]
                        ]
                    ]
                ]);
                
            default: // user
                return array_merge($commonFaqs, [
                    [
                        'category' => 'Mengajukan Surat',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara mengajukan surat?',
                                'answer' => '1. Klik menu "Pengajuan Surat" di sidebar<br>2. Klik tombol "Ajukan Surat Baru"<br>3. Pilih jenis surat yang akan diajukan<br>4. Isi formulir dengan lengkap dan benar<br>5. Upload dokumen pendukung jika diperlukan<br>6. Klik "Ajukan"'
                            ],
                            [
                                'question' => 'Jenis surat apa saja yang bisa diajukan?',
                                'answer' => 'Anda dapat mengajukan berbagai jenis surat seperti:<br>- Surat Keterangan Domisili<br>- Surat Keterangan Tidak Mampu<br>- Surat Keterangan Usaha<br>- Surat Keterangan Kelahiran<br>- Surat Keterangan Kematian<br>- Dan lain-lain'
                            ],
                            [
                                'question' => 'Berapa lama proses persetujuan surat?',
                                'answer' => 'Proses persetujuan surat melalui beberapa tahap:<br>1. Persetujuan RT (1-2 hari kerja)<br>2. Persetujuan RW (1-2 hari kerja)<br>3. Persetujuan Kepala Desa (1-2 hari kerja)<br>Total estimasi: 3-6 hari kerja'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Riwayat Surat',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara melihat status pengajuan surat saya?',
                                'answer' => '1. Klik menu "Riwayat Surat" di sidebar<br>2. Anda akan melihat semua surat yang pernah Anda ajukan<br>3. Status surat akan ditampilkan (Pending, Disetujui, Ditolak)<br>4. Klik "Detail" untuk melihat informasi lengkap'
                            ],
                            [
                                'question' => 'Bagaimana cara mendownload surat yang sudah disetujui?',
                                'answer' => '1. Klik menu "Riwayat Surat" di sidebar<br>2. Cari surat yang sudah disetujui (status: Disetujui)<br>3. Klik tombol "Detail"<br>4. Klik tombol "Download PDF" untuk mendownload surat'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Anggota Keluarga',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara menambah anggota keluarga?',
                                'answer' => '1. Klik menu "Keluarga" di sidebar<br>2. Klik tombol "Tambah Anggota Keluarga"<br>3. Isi data anggota keluarga dengan lengkap<br>4. Upload dokumen pendukung (KTP/Akta Kelahiran)<br>5. Klik "Simpan"<br>6. Tunggu persetujuan dari admin'
                            ],
                            [
                                'question' => 'Bagaimana cara mengajukan perpindahan anggota keluarga?',
                                'answer' => '1. Klik menu "Keluarga" di sidebar<br>2. Pilih anggota keluarga yang akan dipindahkan<br>3. Klik tombol "Pindahkan"<br>4. Pilih keluarga tujuan perpindahan<br>5. Masukkan alasan perpindahan<br>6. Klik "Ajukan Perpindahan"<br>7. Tunggu persetujuan dari admin'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Chat',
                        'items' => [
                            [
                                'question' => 'Siapa saja yang bisa saya hubungi melalui chat?',
                                'answer' => 'Sebagai warga, Anda dapat chat dengan:<br>- RT Anda<br>- RW Anda<br>- Admin desa<br>Anda tidak dapat chat dengan warga lain.'
                            ]
                        ]
                    ],
                    [
                        'category' => 'Berita',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara melihat berita desa?',
                                'answer' => '1. Klik menu "Berita" di sidebar<br>2. Anda akan melihat daftar berita terbaru<br>3. Klik pada berita untuk membaca selengkapnya'
                            ]
                        ]
                    ]
                ]);
        }
    }
}
