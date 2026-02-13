@extends('layouts.public-tailwind')

@section('title', 'Website Resmi Desa Ciasmara - Kabupaten Bogor')

@section('content')
    <!-- Official Hero Section -->
    <header class="relative bg-slate-900 pt-32 pb-40 overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/desaciasmara.jpg') }}" alt="Desa Ciasmara"
                class="w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/80 to-slate-900/90"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <nav class="flex items-center gap-4 mb-8">
                    <img src="{{ asset('images/ciasmara.png') }}" alt="Logo Kabupaten" class="h-12 w-auto">
                    <div class="h-10 w-px bg-white/20"></div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 leading-none mb-1.5">
                            Pemerintah Kabupaten Bogor</p>
                        <p class="text-xs font-bold text-white uppercase tracking-widest leading-none">Kecamatan Pamijahan
                        </p>
                    </div>
                </nav>

                <h1 class="text-2xl md:text-3xl lg:text-5xl font-outfit font-black text-white leading-[1.15] mb-6 md:mb-8 tracking-tight">
                    Website Resmi <br>
                    <span class="text-indigo-400">Desa Ciasmara.</span>
                </h1>

                <p class="text-sm md:text-lg text-slate-300 font-medium leading-relaxed mb-8 md:mb-12 max-w-2xl">
                    Pusat layanan informasi kependudukan dan administrasi desa berbasis digital. Mewujudkan tata kelola
                    pemerintahan yang transparan dan melayani.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}"
                        class="px-8 py-4 bg-indigo-600 text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-indigo-500 transition-all shadow-xl shadow-indigo-900/20">
                        Buat Akun Warga
                    </a>
                    <a href="#layanan"
                        class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-white/20 transition-all">
                        Layanan Mandiri
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Essential Stats (Floating) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20">
        <div
            class="grid grid-cols-2 md:grid-cols-4 gap-px bg-slate-200 border border-slate-200 rounded-2xl overflow-hidden shadow-2xl">
            <div class="bg-white p-6 text-center">
                <p class="text-xl md:text-2xl font-black text-indigo-600 font-outfit">8,542</p>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Penduduk</p>
            </div>
            <div class="bg-white p-6 text-center">
                <p class="text-xl md:text-2xl font-black text-indigo-600 font-outfit">2,156</p>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Kepala Keluarga</p>
            </div>
            <div class="bg-white p-6 text-center">
                <p class="text-xl md:text-2xl font-black text-indigo-600 font-outfit">12.5</p>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Luas (Km²)</p>
            </div>
            <div class="bg-white p-6 text-center">
                <p class="text-xl md:text-2xl font-black text-indigo-600 font-outfit">10+</p>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Jenis Surat</p>
            </div>
        </div>
    </div>

    <!-- Official Services Section -->
    <section id="layanan" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-16 border-b border-slate-100 pb-10">
                <div class="max-w-xl">
                    <h2 class="text-xl md:text-3xl font-outfit font-black text-slate-900 tracking-tight mb-2">Layanan Administrasi
                        Publik</h2>
                    <p class="text-sm md:text-base text-slate-500 font-medium">Urus dokumen kependudukan secara mandiri dengan cepat tanpa perlu
                        datang ke kantor desa.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @php
                    $services = [
                        ['icon' => 'fa-id-card', 'title' => 'Biodata Penduduk', 'desc' => 'Pembaruan data identitas warga dan anggota keluarga.'],
                        ['icon' => 'fa-file-signature', 'title' => 'Surat Keterangan', 'desc' => 'Pengajuan berbagai jenis surat pengantar dan keterangan desa.'],
                        ['icon' => 'fa-comments', 'title' => 'Aduan Warga', 'desc' => 'Sampaikan keluhan atau saran langsung ke perangkat desa.']
                    ];
                @endphp

                @foreach($services as $svc)
                    <div
                        class="p-8 rounded-3xl border border-slate-100 bg-slate-50/50 hover:bg-white hover:border-indigo-100 hover:shadow-xl hover:shadow-indigo-50 transition-all group">
                        <div
                            class="h-14 w-14 bg-white border border-slate-100 rounded-2xl flex items-center justify-center text-indigo-600 shadow-sm mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                            <i class="fa-solid {{ $svc['icon'] }} text-xl"></i>
                        </div>
                        <h3 class="text-base md:text-lg font-bold text-slate-900 mb-3">{{ $svc['title'] }}</h3>
                        <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-6">{{ $svc['desc'] }}</p>
                        <a href="{{ route('login') }}"
                            class="text-[10px] font-black uppercase tracking-widest text-indigo-600 flex items-center gap-2 group-hover:gap-4 transition-all">
                            Mulai Layanan <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Village News -->
    <section class="py-24 bg-slate-50 border-y border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 px-4">
                <h2 class="text-xl md:text-3xl font-outfit font-black text-slate-900 tracking-tight">Berita & Informasi Desa</h2>
                <p class="text-sm md:text-base text-slate-500 font-medium mt-2">Dapatkan kabar terkini seputar kegiatan dan perkembangan
                    pembangunan di Desa Ciasmara.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($latestNews as $item)
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden hover:shadow-lg transition-all">
                        @if($item->featured_image)
                            <div class="aspect-video">
                                <img src="{{ Storage::url($item->featured_image) }}" class="w-full h-full object-cover"
                                    alt="{{ $item->title }}">
                            </div>
                        @endif
                        <div class="p-8">
                            <div class="flex items-center gap-3 mb-4">
                                <span
                                    class="px-2 py-0.5 bg-slate-100 text-[9px] font-black text-slate-500 uppercase tracking-widest rounded">{{ $item->category_label ?? $item->category }}</span>
                                <span
                                    class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ ($item->published_at ?? $item->created_at)->format('d M Y') }}</span>
                            </div>
                            <h3
                                class="text-base md:text-lg font-bold text-slate-900 mb-4 leading-tight hover:text-indigo-600 transition-colors">
                                <a href="{{ route('news.show', $item) }}">{{ $item->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed line-clamp-2 mb-6 text-justify">
                                {{ Str::limit(strip_tags($item->content), 120) }}
                            </p>
                            <a href="{{ route('news.show', $item) }}"
                                class="text-[10px] font-black uppercase tracking-widest text-slate-900 flex items-center gap-2">
                                Selengkapnya <i class="fa-solid fa-chevron-right text-[8px]"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Informasi belum tersedia</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-16 text-center">
                <a href="{{ route('news.index') }}"
                    class="inline-flex px-8 py-3 bg-white border border-slate-200 text-slate-900 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-slate-50 transition-all shadow-sm">
                    Lihat Seluruh Berita
                </a>
            </div>
        </div>
    </section>

    <!-- Footer-like CTA -->
    <section class="py-24 bg-white">
        <div class="max-w-5xl mx-auto px-4">
            <div
                class="bg-indigo-600 rounded-[2.5rem] p-12 md:p-16 text-center relative overflow-hidden shadow-2xl shadow-indigo-200">
                <!-- Simple Pattern -->
                <div class="absolute inset-0 opacity-10"
                    style="background-image: radial-gradient(#fff 2px, transparent 2px); background-size: 32px 32px;"></div>

                <div class="relative z-10">
                    <h2 class="text-3xl md:text-4xl font-outfit font-black text-white mb-6">Mulai Pelayanan Digital Anda
                        Sekarang</h2>
                    <p class="text-indigo-100 font-medium mb-12 max-w-2xl mx-auto opacity-80">
                        Bergabunglah dengan ratusan warga lainnya yang telah menggunakan kemudahan layanan surat menyurat
                        digital. Aman, Cepat, dan Gratis.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('register') }}"
                            class="px-10 py-4 bg-white text-indigo-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-50 transition-all shadow-lg">
                            Daftar Sekarang
                        </a>
                        <a href="{{ route('login') }}"
                            class="px-10 py-4 bg-indigo-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-800 transition-all border border-indigo-500/50">
                            Masuk Sistem
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection