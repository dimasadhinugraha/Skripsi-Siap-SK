@extends('layouts.app-tailwind')

@section('title', 'Dashboard - SIAP SK')

@section('content')
    <div class="max-w-7xl mx-auto pb-20 px-4 md:px-0">
        <!-- Waiting for Approval Warning -->
        @if(Auth::user()->role === 'user' && !Auth::user()->is_approved)
            <div class="mb-8 relative overflow-hidden bg-white border border-amber-200 rounded-2xl shadow-sm">
                <!-- Decorative background pattern -->
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-amber-50 opacity-50 blur-3xl pointer-events-none"></div>
                
                <div class="relative p-6 sm:p-8">
                    <div class="flex flex-col sm:flex-row items-start gap-6">
                        <!-- Left Icon Section -->
                        <div class="flex-shrink-0">
                            <div class="relative">
                                <div class="absolute inset-0 bg-amber-200 rounded-full blur-md opacity-40 animate-pulse"></div>
                                <div class="relative h-14 w-14 bg-amber-100 rounded-2xl flex items-center justify-center border border-amber-200 shadow-inner">
                                    <i class="fas fa-hourglass-half text-amber-600 text-2xl"></i>
                                </div>
                                <!-- Status Badge -->
                                <div class="absolute -bottom-2 -right-2 bg-white rounded-full p-1 shadow-sm border border-amber-100">
                                    <i class="fas fa-lock text-xs text-amber-500 bg-amber-50 rounded-full w-5 h-5 flex items-center justify-center"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                                <h3 class="text-xl font-bold text-gray-900 tracking-tight">
                                    Akun Sedang Ditinjau
                                </h3>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800 border border-amber-200">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 mr-2 animate-pulse"></span>
                                    Menunggu Persetujuan
                                </span>
                            </div>
                            
                            <p class="text-gray-600 leading-relaxed mb-6 text-sm">
                                Terima kasih telah memverifikasi email Anda. Saat ini, admin desa sedang meninjau data pendaftaran Anda. 
                                Selama proses ini, akses ke beberapa fitur layanan publik dibatasi sementara untuk keamanan data.
                            </p>

                            <!-- Restricted Features Grid -->
                            <div class="bg-amber-50/50 rounded-xl p-4 border border-amber-100 mb-4">
                                <p class="text-xs font-semibold text-amber-800 uppercase tracking-wider mb-3 flex items-center">
                                    <i class="fas fa-shield-alt mr-2 text-amber-600"></i>
                                    Akses Dibatasi Sementara:
                                </p>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="flex items-center p-2 bg-white rounded-lg border border-amber-100 shadow-sm text-sm text-gray-600 group hover:border-amber-200 transition-colors">
                                        <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-3 group-hover:bg-amber-50 transition-colors">
                                            <i class="fas fa-envelope-open-text text-gray-400 group-hover:text-amber-500"></i>
                                        </div>
                                        <span>Pengajuan Surat</span>
                                        <i class="fas fa-lock text-[10px] text-gray-300 ml-auto"></i>
                                    </div>
                                    <div class="flex items-center p-2 bg-white rounded-lg border border-amber-100 shadow-sm text-sm text-gray-600 group hover:border-amber-200 transition-colors">
                                        <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-3 group-hover:bg-amber-50 transition-colors">
                                            <i class="fas fa-users text-gray-400 group-hover:text-amber-500"></i>
                                        </div>
                                        <span>Data Keluarga</span>
                                        <i class="fas fa-lock text-[10px] text-gray-300 ml-auto"></i>
                                    </div>
                                    <div class="flex items-center p-2 bg-white rounded-lg border border-amber-100 shadow-sm text-sm text-gray-600 group hover:border-amber-200 transition-colors">
                                        <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center mr-3 group-hover:bg-amber-50 transition-colors">
                                            <i class="fas fa-comments text-gray-400 group-hover:text-amber-500"></i>
                                        </div>
                                        <span>Layanan Chat</span>
                                        <i class="fas fa-lock text-[10px] text-gray-300 ml-auto"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center text-xs text-gray-500 bg-gray-50 rounded-lg p-3 border border-gray-100 w-fit">
                                <i class="far fa-clock text-amber-600 text-sm mr-2.5"></i>
                                <span>Estimasi waktu verifikasi: <strong class="text-gray-700">1-2 hari kerja</strong> (Notifikasi akan dikirim via Email)</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Bottom aesthetic bar -->
                <div class="h-1 w-full bg-gradient-to-r from-amber-300 via-orange-300 to-amber-300 opacity-50"></div>
            </div>
        @endif

        <!-- Minimalist Welcome Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-8 md:mb-12 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div class="flex items-center gap-4 md:gap-6">
                <div class="relative group">
                    <div
                        class="h-16 w-16 md:h-20 md:w-20 rounded-2xl bg-white border-2 border-slate-100 shadow-sm overflow-hidden flex-shrink-0">
                        <img src="{{ Auth::user()->profile_photo ? secure_file_url(Auth::user()->profile_photo, 'profile-photo') : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=0f172a&color=fff' }}"
                            alt="Profile" class="h-full w-full object-cover">
                    </div>
                    <div class="absolute -bottom-1 -right-1 h-3 w-3 md:h-4 md:w-4 bg-emerald-500 border-2 border-white rounded-full">
                    </div>
                </div>
                <div>
                    <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">Halo, <span
                            class="text-blue-600">{{ explode(' ', Auth::user()->name)[0] }}</span>!</h1>
                    <p class="text-xs md:text-sm text-slate-500 mt-1 flex items-center gap-2">
                        <span class="inline-block w-1.5 h-1.5 md:w-2 md:h-2 bg-blue-500 rounded-full"></span>
                        Akun {{ ucwords(Auth::user()->role) }} Aktif &bull; {{ now()->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center px-4 py-2 md:px-5 md:py-2.5 bg-white border border-slate-200 text-slate-700 font-bold rounded-xl shadow-sm hover:bg-slate-50 transition-all text-[10px] md:text-xs uppercase tracking-widest">
                    <i class="fa-solid fa-user-pen mr-2 text-slate-400"></i>
                    Edit Profil
                </a>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="mb-10 animate-fade-in-up">
            @if(Auth::user()->isAdmin())
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    <!-- Pending Users -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <i class="fas fa-user-clock text-4xl text-amber-500"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Verifikasi Warga</p>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-800">{{ $stats['pending_users'] ?? 0 }}</h3>
                        @if(($stats['pending_users'] ?? 0) > 0)
                            <a href="{{ route('admin.user-verification.index') }}" class="text-xs font-bold text-amber-600 mt-2 inline-flex items-center hover:underline">
                                Tinjau Sekarang <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @endif
                    </div>
                    
                    <!-- Pending Letters -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <i class="fas fa-envelope-open-text text-4xl text-blue-500"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Surat Masuk</p>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-800">{{ $stats['pending_letters'] ?? 0 }}</h3>
                        @if(($stats['pending_letters'] ?? 0) > 0)
                            <a href="{{ route('admin.letter-requests.index') }}" class="text-xs font-bold text-blue-600 mt-2 inline-flex items-center hover:underline">
                                Proses Surat <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @endif
                    </div>

                    <!-- Total Citizens -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <i class="fas fa-users text-4xl text-emerald-500"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Warga</p>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-800">{{ $stats['total_users'] ?? 0 }}</h3>
                    </div>

                    <!-- Published News -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <i class="fas fa-newspaper text-4xl text-indigo-500"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Berita Aktif</p>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-800">{{ $stats['published_news'] ?? 0 }}</h3>
                    </div>
                </div>
            @elseif(Auth::user()->isRT() || Auth::user()->isRW())
                 <div class="grid grid-cols-2 gap-4 md:gap-6">
                    <!-- Pending Letters -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <i class="fas fa-file-signature text-4xl text-amber-500"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Perlu Persetujuan</p>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-800">{{ $stats['pending_letters'] ?? 0 }}</h3>
                        @if(($stats['pending_letters'] ?? 0) > 0)
                            <a href="{{ route('approvals.index') }}" class="text-xs font-bold text-amber-600 mt-2 inline-flex items-center hover:underline">
                                Tinjau Sekarang <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @else
                            <a href="{{ route('approvals.index') }}" class="text-xs font-bold text-slate-400 mt-2 inline-flex items-center hover:underline">
                                Lihat Daftar <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        @endif
                    </div>
                    
                    <!-- Approved Letters -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <i class="fas fa-check-circle text-4xl text-emerald-500"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Surat Disetujui</p>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-800">{{ $stats['approved_letters'] ?? 0 }}</h3>
                        <a href="{{ route('approvals.history') }}" class="text-xs font-bold text-emerald-600 mt-2 inline-flex items-center hover:underline">
                            Riwayat <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            @elseif(Auth::user()->isUser())
                <!-- User Stats -->
                 <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    <!-- Pending -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <i class="fas fa-clock text-4xl text-amber-500"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Sedang Diproses</p>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-800">{{ $stats['pending_requests'] ?? 0 }}</h3>
                    </div>

                    <!-- Approved -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <i class="fas fa-check-double text-4xl text-emerald-500"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Selesai</p>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-800">{{ $stats['approved_requests'] ?? 0 }}</h3>
                    </div>
                    
                    <!-- Rejected -->
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <i class="fas fa-times-circle text-4xl text-rose-500"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Ditolak</p>
                        <h3 class="text-2xl md:text-3xl font-bold text-slate-800">{{ $stats['rejected_requests'] ?? 0 }}</h3>
                    </div>

                     <!-- Create New -->
                    <a href="{{ route('letter-requests.create') }}" class="bg-blue-600 hover:bg-blue-700 p-5 rounded-2xl shadow-sm relative overflow-hidden group flex flex-col justify-center items-center text-center transition-colors cursor-pointer">
                        <i class="fas fa-plus-circle text-3xl text-white mb-2 group-hover:scale-110 transition-transform"></i>
                        <p class="text-xs font-bold text-blue-100 uppercase tracking-wider">Ajukan Surat</p>
                    </a>
                </div>
            @endif
        </div>

        <!-- Featured News Section -->
        <div class="mb-10 md:mb-16">
            <div class="flex items-center justify-between mb-6 md:mb-8">
                <h2 class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-[0.2em] md:tracking-[0.3em]">Kabar Desa Terkini</h2>
                <div class="h-px flex-1 bg-slate-100 ml-4 md:ml-6"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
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
                            <div class="absolute top-3 left-3 md:top-4 md:left-4">
                                <span
                                    class="px-2 py-1 md:px-3 md:py-1 bg-white/90 backdrop-blur shadow-sm text-[9px] md:text-[10px] font-black uppercase tracking-widest text-blue-600 rounded-lg">
                                    {{ $item->category }}
                                </span>
                            </div>
                        </div>
                        <div class="p-5 md:p-6">
                            <div
                                class="flex items-center gap-2 text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 md:mb-3">
                                <i class="fa-regular fa-calendar-check"></i>
                                {{ $item->published_at->translatedFormat('d M Y') }}
                            </div>
                            <h3
                                class="text-base md:text-lg font-bold text-slate-900 leading-snug mb-2 md:mb-3 group-hover:text-blue-600 transition-colors">
                                {{ Str::limit($item->title, 60) }}
                            </h3>
                            <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4 md:mb-6 line-clamp-2">
                                {{ $item->excerpt ?? Str::limit(strip_tags($item->content), 100) }}
                            </p>
                            <a href="{{ route('news.show', $item) }}"
                                class="inline-flex items-center text-[10px] md:text-[11px] font-black text-blue-600 uppercase tracking-widest group/link">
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
            <div class="flex items-center justify-between mb-6 md:mb-8">
                <h2 class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-[0.2em] md:tracking-[0.3em]">Arsip Informasi</h2>
                <a href="{{ route('news.index') }}"
                    class="text-[9px] md:text-[10px] font-black text-blue-600 uppercase tracking-widest hover:underline ml-4 md:ml-6">Lihat
                    Semua</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($recentNews->skip(3) as $item)
                    <div
                        class="bg-white p-3 md:p-4 border border-slate-200 rounded-2xl flex items-center gap-4 md:gap-5 hover:border-slate-300 transition-all shadow-sm group">
                        <div class="h-14 w-14 md:h-16 md:w-16 rounded-xl overflow-hidden shrink-0">
                            <img src="{{ $item->featured_image ? Storage::url($item->featured_image) : asset('images/ciasmara.png') }}"
                                alt=""
                                class="h-full w-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4
                                class="text-xs md:text-sm font-bold text-slate-800 truncate mb-1 group-hover:text-blue-600 transition-colors">
                                {{ $item->title }}</h4>
                            <div class="flex items-center gap-2 md:gap-3">
                                <span
                                    class="text-[9px] md:text-[10px] font-bold text-blue-500 bg-blue-50 px-2 rounded">{{ strtoupper($item->category) }}</span>
                                <span
                                    class="text-[9px] md:text-[10px] font-bold text-slate-400">{{ $item->published_at->format('d M, Y') }}</span>
                            </div>
                        </div>
                        <a href="{{ route('news.show', $item) }}"
                            class="h-8 w-8 md:h-10 md:w-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <i class="fa-solid fa-chevron-right text-[9px] md:text-[10px]"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection