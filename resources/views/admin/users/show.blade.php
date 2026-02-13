@extends('layouts.app-tailwind')

@section('title', $user->name . ' - Profil Administrator')

@section('content')
<div class="max-w-6xl mx-auto pb-24 px-4 md:px-0 mt-6">
    <!-- Header: Navigation & Primary Actions -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
        <div class="space-y-2">
            <nav class="flex items-center text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">
                <a href="{{ route('admin.users.index') }}" class="hover:text-indigo-600 transition-colors">Pengguna</a>
                <span class="mx-3 opacity-20"><i class="fa-solid fa-angle-right"></i></span>
                <span class="text-slate-900">Detail Profil</span>
            </nav>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Informasi Akun <span class="text-indigo-600 font-light">#{{ substr($user->id, 0, 8) }}</span></h1>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" 
               class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl text-[11px] uppercase tracking-wider hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left-long mr-2 opacity-50"></i> Kembali
            </a>
            <a href="{{ route('admin.users.edit', $user) }}" 
               class="inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white font-bold rounded-xl text-[11px] uppercase tracking-wider hover:bg-indigo-700 transition-all shadow-md shadow-indigo-100">
                <i class="fa-solid fa-user-gear mr-2"></i> Kelola Data
            </a>
        </div>
    </div>

    <!-- Identity Overview Card -->
    <div class="bg-white border border-slate-200 rounded-3xl shadow-sm mb-10 overflow-hidden">
        <div class="px-8 md:px-12 py-10 flex flex-col md:flex-row items-center gap-10">
            <!-- Avatar Section -->
            <div class="relative">
                <div class="h-32 w-32 md:h-36 md:w-36 rounded-full ring-8 ring-slate-50 border border-slate-200 overflow-hidden bg-slate-100 flex items-center justify-center">
                    @if($user->profile_photo)
                        <img src="{{ secure_file_url($user->profile_photo, 'profile-photo') }}" 
                             class="h-full w-full object-cover" alt="{{ $user->name }}">
                    @else
                        <div class="h-full w-full flex items-center justify-center text-4xl font-light text-slate-400">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                </div>

                @if($user->is_approved)
                    <div class="absolute bottom-0 right-0 h-9 w-9 bg-emerald-500 rounded-full border-4 border-white flex items-center justify-center text-white text-xs shadow-md z-10 translate-x-1/4 -translate-y-1/4">
                        <i class="fa-solid fa-check"></i>
                    </div>
                @endif
            </div>

            <!-- Identity Info -->
            <div class="flex-1 text-center md:text-left">
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 mb-4">
                    <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-[10px] font-bold uppercase tracking-wider border border-slate-200">
                        {{ strtoupper($user->role) }}
                    </span>
                    <span class="px-3 py-1 {{ $user->is_approved ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-amber-50 text-amber-600 border-amber-100' }} border rounded-full text-[10px] font-bold uppercase tracking-wider">
                        {{ $user->is_approved ? 'Data Terverifikasi' : 'Pending Approval' }}
                    </span>
                </div>
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight mb-2">{{ $user->name }}</h2>
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-y-4 gap-x-12 text-[13px] text-slate-500 font-medium mt-3">
                    <div class="flex items-center gap-6">
                        <i class="fa-regular fa-envelope text-slate-400 text-base"></i> 
                        <span>{{ $user->email }}</span>
                    </div>
                    <div class="flex items-center gap-6">
                        <i class="fa-regular fa-id-card text-slate-400 text-base"></i> 
                        <span>{{ $user->nik ?? 'NIK Belum Tersedia' }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Metadata Bar -->
        <div class="bg-slate-50/50 border-t border-slate-100 px-8 md:px-12 py-4 flex flex-wrap gap-8 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
            <div class="flex items-center gap-2">
                <i class="fa-regular fa-calendar-plus text-slate-300"></i>
                <span>TERDAFTAR:</span>
                <span class="text-slate-600 tracking-normal">{{ $user->created_at->translatedFormat('d M Y') }}</span>
            </div>
            <div class="flex items-center gap-2">
                <i class="fa-regular fa-clock text-slate-300"></i>
                <span>AKTIVITAS:</span>
                <span class="text-slate-600 tracking-normal">{{ $user->updated_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Left Column: Details -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Biodata Section -->
            <div class="bg-white border border-slate-200 rounded-3xl p-8 md:p-10 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-8 flex items-center gap-3">
                    <span class="w-1 h-5 bg-indigo-500 rounded-full"></span>
                    Profil Demografi
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nomor Kartu Keluarga</label>
                        <p class="text-base font-bold text-slate-900 tracking-tight">{{ $user->biodata?->kk_number ?? '-' }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kontak Telepon</label>
                        <p class="text-base font-bold text-slate-900 tracking-tight">{{ $user->biodata?->phone ?? '-' }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tempat & Tanggal Lahir</label>
                        <p class="text-base font-bold text-slate-900 tracking-tight">{{ $user->biodata?->birth_date ? $user->biodata->birth_date->translatedFormat('d M Y') : '-' }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</label>
                        <p class="text-base font-bold text-slate-900 tracking-tight">{{ ($user->biodata->gender ?? '') == 'L' ? 'Laki-Laki' : 'Perempuan' }}</p>
                    </div>
                    <div class="col-span-1 md:col-span-2 space-y-2">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap</label>
                        <p class="text-base font-medium text-slate-700 leading-relaxed">{{ $user->biodata?->address ?? 'Data alamat belum diperbarui oleh warga.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Documents Section -->
            @php
                $ktpPhoto = $user->biodata?->ktp_photo;
                $kkPhoto = $user->biodata?->kk_photo;
            @endphp
            @if($ktpPhoto || $kkPhoto)
                <div class="bg-white border border-slate-200 rounded-3xl p-8 md:p-10 shadow-sm">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-8 flex items-center gap-3">
                        <span class="w-1 h-5 bg-indigo-500 rounded-full"></span>
                        Lampiran Verifikasi
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @if($ktpPhoto)
                            <div class="space-y-3">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                                    <i class="fa-regular fa-image opacity-50"></i> Kartu Tanda Penduduk
                                </label>
                                <a href="{{ secure_file_url($ktpPhoto, 'ktp') }}" target="_blank" class="block border border-slate-200 rounded-2xl overflow-hidden hover:shadow-lg transition-all">
                                    <img src="{{ secure_file_url($ktpPhoto, 'ktp') }}" class="w-full h-48 object-cover opacity-90 hover:opacity-100 transition-all" alt="KTP">
                                </a>
                            </div>
                        @endif
                        @if($kkPhoto)
                            <div class="space-y-3">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                                    <i class="fa-regular fa-image opacity-50"></i> Kartu Keluarga
                                </label>
                                <a href="{{ secure_file_url($kkPhoto, 'kk') }}" target="_blank" class="block border border-slate-200 rounded-2xl overflow-hidden hover:shadow-lg transition-all">
                                    <img src="{{ secure_file_url($kkPhoto, 'kk') }}" class="w-full h-48 object-cover opacity-90 hover:opacity-100 transition-all" alt="KK">
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Status & Activity -->
        <div class="space-y-8">
            <!-- Account Management -->
            <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-8">Manajemen Akun</h3>
                
                <div class="space-y-4">
                    <form action="{{ route('admin.users.toggle-verification', $user) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-[11px] font-bold uppercase tracking-wider text-slate-600 transition-all flex items-center justify-center gap-2">
                            <i class="fa-regular fa-paper-plane opacity-50 text-xs"></i>
                            {{ $user->hasVerifiedEmail() ? 'Batalkan Status Email' : 'Verifikasi Paksa Email' }}
                        </button>
                    </form>
                    
                    <form action="{{ route('admin.users.toggle-approval', $user) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 {{ $user->is_approved ? 'bg-rose-50 text-rose-600 border-rose-100 hover:bg-rose-100' : 'bg-slate-900 text-white border-slate-900 hover:bg-black' }} border rounded-xl text-[11px] font-bold uppercase tracking-wider transition-all flex items-center justify-center gap-2">
                            <i class="fa-regular {{ $user->is_approved ? 'fa-circle-xmark' : 'fa-circle-check' }} opacity-50 text-xs"></i>
                            {{ $user->is_approved ? 'Bekukan Akses' : 'Setujui Warga' }}
                        </button>
                    </form>

                    @if(auth()->user()->email != $user->email)
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="pt-4 mt-4 border-t border-slate-50" onsubmit="return confirm('Hapus akun ini secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-3 text-rose-400 hover:text-rose-600 text-[11px] font-bold uppercase tracking-wider transition-all flex items-center justify-center gap-2">
                                <i class="fa-regular fa-trash-can text-xs"></i>
                                Hapus Akun Permanen
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Activity History Summary -->
            @if($user->letterRequests && $user->letterRequests->count() > 0)
                <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm">
                    <div class="px-8 py-6 border-b border-slate-100">
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Histori Layanan</h3>
                    </div>
                    <div class="divide-y divide-slate-50">
                        @foreach($user->letterRequests->take(5) as $letter)
                            <div class="px-8 py-4 hover:bg-slate-50 transition-all">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-[11px] font-bold text-slate-900 tracking-tight">{{ $letter->request_number }}</span>
                                    <span class="text-[10px] font-bold {{ $letter->status == 'approved_final' ? 'text-emerald-500' : 'text-slate-400' }} uppercase">{{ $letter->status_label }}</span>
                                </div>
                                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-tight">{{ $letter->letterType?->name }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
