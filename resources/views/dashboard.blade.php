@extends('layouts.app-tailwind')

@section('title', 'Dashboard - SIAP SK')

@section('content')
    <div class="max-w-7xl mx-auto pb-20 px-4 md:px-0">
        <!-- Waiting for Approval Warning -->
        @if(Auth::user()->role === 'user' && !Auth::user()->is_approved)
            <div class="mb-8 bg-gradient-to-r from-amber-50 to-orange-50 border-l-4 border-amber-500 rounded-xl p-6 shadow-md">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <div class="h-12 w-12 bg-amber-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-hourglass-half text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-amber-900 mb-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Akun Menunggu Persetujuan Admin
                        </h3>
                        <p class="text-sm text-amber-800 mb-3">
                            Email Anda sudah terverifikasi! Namun akun Anda masih dalam proses persetujuan oleh admin desa. 
                            Saat ini Anda hanya dapat melihat dashboard dan informasi umum.
                        </p>
                        <div class="bg-white/80 backdrop-blur-sm rounded-lg p-4 mb-3">
                            <p class="text-xs font-semibold text-amber-900 mb-2">Fitur yang Tidak Dapat Diakses:</p>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                                <div class="flex items-center text-xs text-amber-800">
                                    <i class="fas fa-lock text-amber-500 mr-2"></i>
                                    Pengajuan Surat
                                </div>
                                <div class="flex items-center text-xs text-amber-800">
                                    <i class="fas fa-lock text-amber-500 mr-2"></i>
                                    Anggota Keluarga
                                </div>
                                <div class="flex items-center text-xs text-amber-800">
                                    <i class="fas fa-lock text-amber-500 mr-2"></i>
                                    Chat/Obrolan
                                </div>
                            </div>
                        </div>
                        <p class="text-xs text-amber-700 flex items-center">
                            <i class="fas fa-clock mr-2"></i>
                            <span>Proses persetujuan biasanya memakan waktu 1-2 hari kerja. Anda akan menerima notifikasi via email setelah akun diaktifkan.</span>
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Minimalist Welcome Header -->
        <div class="py-10 border-b border-slate-200 mb-12 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="relative group">
                    <div
                        class="h-20 w-20 rounded-2xl bg-white border-2 border-slate-100 shadow-sm overflow-hidden flex-shrink-0">
                        <img src="{{ Auth::user()->profile_photo ? secure_file_url(Auth::user()->profile_photo, 'profile-photo') : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=0f172a&color=fff' }}"
                            alt="Profile" class="h-full w-full object-cover">
                    </div>
                    <div class="absolute -bottom-1 -right-1 h-4 w-4 bg-emerald-500 border-2 border-white rounded-full">
                    </div>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Halo, <span
                            class="text-blue-600">{{ explode(' ', Auth::user()->name)[0] }}</span>!</h1>
                    <p class="text-slate-500 mt-1 flex items-center gap-2">
                        <span class="inline-block w-2 h-2 bg-blue-500 rounded-full"></span>
                        Akun {{ ucwords(Auth::user()->role) }} Aktif &bull; {{ now()->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-700 font-bold rounded-xl shadow-sm hover:bg-slate-50 transition-all text-xs uppercase tracking-widest">
                    <i class="fa-solid fa-user-pen mr-2 text-slate-400"></i>
                    Edit Profil
                </a>
            </div>
        </div>

        <!-- Featured News Section -->
        <div class="mb-16">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xs font-black text-slate-400 uppercase tracking-[0.3em]">Kabar Desa Terkini</h2>
                <div class="h-px flex-1 bg-slate-100 ml-6"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($recentNews->take(3) as $item)
                    <div
                        class="group bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="aspect-video relative overflow-hidden">
                            @if($item->featured_image)
                                <img src="{{ Storage::url($item->featured_image) }}"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div class="h-full w-full bg-slate-50 flex items-center justify-center">
                                    <i class="fa-solid fa-image text-slate-200 text-3xl"></i>
                                </div>
                            @endif
                            <div class="absolute top-4 left-4">
                                <span
                                    class="px-3 py-1 bg-white/90 backdrop-blur shadow-sm text-[10px] font-black uppercase tracking-widest text-blue-600 rounded-lg">
                                    {{ $item->category }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div
                                class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">
                                <i class="fa-regular fa-calendar-check"></i>
                                {{ $item->published_at->translatedFormat('d M Y') }}
                            </div>
                            <h3
                                class="text-lg font-bold text-slate-900 leading-snug mb-3 group-hover:text-blue-600 transition-colors">
                                {{ Str::limit($item->title, 60) }}
                            </h3>
                            <p class="text-sm text-slate-500 leading-relaxed mb-6 line-clamp-2">
                                {{ $item->excerpt ?? Str::limit(strip_tags($item->content), 100) }}
                            </p>
                            <a href="{{ route('news.show', $item) }}"
                                class="inline-flex items-center text-[11px] font-black text-blue-600 uppercase tracking-widest group/link">
                                Selengkapnya
                                <i
                                    class="fa-solid fa-arrow-right-long ml-2 transition-transform group-hover/link:translate-x-2"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 py-20 bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl text-center">
                        <i class="fa-solid fa-newspaper text-slate-300 text-4xl mb-4"></i>
                        <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Belum Ada Informasi Tersedia</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Information Feed Grid -->
        <div>
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xs font-black text-slate-400 uppercase tracking-[0.3em]">Arsip Informasi</h2>
                <a href="{{ route('news.index') }}"
                    class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline ml-6">Lihat
                    Semua</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($recentNews->skip(3) as $item)
                    <div
                        class="bg-white p-4 border border-slate-200 rounded-2xl flex items-center gap-5 hover:border-slate-300 transition-all shadow-sm group">
                        <div class="h-16 w-16 rounded-xl overflow-hidden shrink-0">
                            <img src="{{ $item->featured_image ? Storage::url($item->featured_image) : asset('images/ciasmara.png') }}"
                                alt=""
                                class="h-full w-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4
                                class="text-sm font-bold text-slate-800 truncate mb-1 group-hover:text-blue-600 transition-colors">
                                {{ $item->title }}</h4>
                            <div class="flex items-center gap-3">
                                <span
                                    class="text-[10px] font-bold text-blue-500 bg-blue-50 px-2 rounded">{{ strtoupper($item->category) }}</span>
                                <span
                                    class="text-[10px] font-bold text-slate-400">{{ $item->published_at->format('d M, Y') }}</span>
                            </div>
                        </div>
                        <a href="{{ route('news.show', $item) }}"
                            class="h-10 w-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection