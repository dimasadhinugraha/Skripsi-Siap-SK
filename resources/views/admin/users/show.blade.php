@extends('layouts.app-tailwind')

@section('title', 'Profil Pengguna - SIAP SK')

@section('content')
<div class="max-w-6xl mx-auto pb-20 px-4 md:px-0">
    <!-- Header Navigation -->
    <div class="py-8 flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
        <div>
            <nav class="flex text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">
                <a href="{{ route('admin.users.index') }}" class="hover:text-blue-600 transition-colors">Manajemen Pengguna</a>
                <span class="mx-3 text-slate-300">/</span>
                <span class="text-slate-900">Detail Warga</span>
            </nav>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Informasi Profil</h1>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" 
               class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-semibold rounded-xl text-xs uppercase tracking-widest hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
            <a href="{{ route('admin.users.edit', $user) }}" 
               class="inline-flex items-center px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-xl text-xs uppercase tracking-widest hover:bg-blue-700 transition-all shadow-sm">
                <i class="fa-solid fa-pen-to-square mr-2"></i> Edit Profil
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-4 animate-in fade-in slide-in-from-top-4 duration-500">
            <div class="h-10 w-10 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600">
                <i class="fa-solid fa-check text-lg"></i>
            </div>
            <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Sidebar: User Info -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                <div class="h-32 bg-slate-50 border-b border-slate-100 relative">
                    <div class="absolute -bottom-12 left-8 p-1 bg-white rounded-2xl shadow-lg">
                        @if($user->profile_photo)
                            <img src="{{ secure_file_url($user->profile_photo, 'profile-photo') }}" 
                                 class="h-24 w-24 object-cover rounded-xl" alt="{{ $user->name }}">
                        @else
                            <div class="h-24 w-24 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center text-3xl font-bold text-white uppercase">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="pt-16 pb-8 px-8">
                    <h2 class="text-xl font-bold text-slate-900 leading-tight">{{ $user->name }}</h2>
                    <p class="text-sm font-medium text-slate-400 mt-1">{{ $user->email }}</p>
                    
                    <div class="mt-6 flex flex-wrap gap-2">
                        @php
                            $roleBadges = [
                                'admin' => ['label' => 'Administrator', 'class' => 'bg-slate-900 text-white'],
                                'rt' => ['label' => 'Ketua RT', 'class' => 'bg-blue-100 text-blue-700'],
                                'rw' => ['label' => 'Ketua RW', 'class' => 'bg-emerald-100 text-emerald-700'],
                                'user' => ['label' => 'Warga', 'class' => 'bg-slate-100 text-slate-600']
                            ];
                            $role = $roleBadges[$user->role] ?? ['label' => $user->role, 'class' => 'bg-slate-100'];
                        @endphp
                        <span class="px-3 py-1 {{ $role['class'] }} text-[10px] font-bold uppercase tracking-wider rounded-lg">
                            {{ $role['label'] }}
                        </span>
                        
                        @if($user->is_approved)
                            <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-bold uppercase tracking-wider rounded-lg border border-emerald-100">Disetujui</span>
                        @else
                            <span class="px-3 py-1 bg-amber-50 text-amber-600 text-[10px] font-bold uppercase tracking-wider rounded-lg border border-amber-100">Menunggu</span>
                        @endif
                    </div>

                    <div class="mt-8 pt-8 border-t border-slate-50 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Terdaftar</span>
                            <span class="text-xs font-bold text-slate-700">{{ $user->created_at->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Update Terakhir</span>
                            <span class="text-xs font-bold text-slate-700">{{ $user->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Controls -->
            <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6">Kontrol Akun</h3>
                <div class="space-y-3">
                    <form action="{{ route('admin.users.toggle-verification', $user) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-5 py-3 border border-slate-200 rounded-2xl text-[10px] font-bold uppercase tracking-widest text-slate-600 hover:bg-slate-50 transition-all text-center">
                            {{ $user->hasVerifiedEmail() ? 'Batalkan Verifikasi Email' : 'Verifikasi Paksa Email' }}
                        </button>
                    </form>
                    
                    <form action="{{ route('admin.users.toggle-approval', $user) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-5 py-3 {{ $user->is_approved ? 'bg-rose-50 text-rose-600 border-rose-100' : 'bg-blue-600 text-white' }} border rounded-2xl text-[10px] font-bold uppercase tracking-widest transition-all text-center">
                            {{ $user->is_approved ? 'Bekukan Akun' : 'Setujui Keanggotaan' }}
                        </button>
                    </form>

                    @if(auth()->user()->email != $user->email)
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun ini secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-5 py-3 text-[10px] font-bold uppercase tracking-widest text-rose-500 hover:text-rose-600 transition-colors text-center">
                                Hapus Akun Selamanya
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-8 space-y-8">
            <!-- Biodata Section -->
            <div class="bg-white border border-slate-200 rounded-3xl p-10 shadow-sm relative overflow-hidden">
                <div class="flex items-center gap-4 mb-10">
                    <div class="h-10 w-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                        <i class="fa-solid fa-address-card"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest">Biodata Lengkap</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nama Lengkap</label>
                        <p class="text-sm font-bold text-slate-900">{{ $user->name }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">NIK (Terenskripsi)</label>
                        <p class="text-sm font-bold text-slate-900 tracking-wider">
                            @if($user->nik)
                                {{ substr($user->nik, 0, 4) . str_repeat('•', 8) . substr($user->nik, -4) }}
                            @else
                                <span class="text-slate-300">Belum Terdaftar</span>
                            @endif
                        </p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nomor KK</label>
                        <p class="text-sm font-bold text-slate-900 tracking-wider">{{ $user->biodata?->kk_number ?? '-' }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nomor Telepon</label>
                        <p class="text-sm font-bold text-slate-900">{{ $user->biodata?->phone ?? '-' }}</p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Jenis Kelamin / Lahir</label>
                        <p class="text-sm font-bold text-slate-900">
                            {{ ($user->biodata->gender ?? '') == 'L' ? 'Laki-laki' : 'Perempuan' }} — 
                            {{ $user->biodata?->birth_date ? $user->biodata->birth_date->translatedFormat('d M Y') : '-' }}
                        </p>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Wilayah Administrasi</label>
                        <p class="text-sm font-bold text-blue-600">RT {{ $user->biodata?->rt_code ?? '-' }} / RW {{ $user->biodata?->rw_code ?? '-' }}</p>
                    </div>
                    <div class="col-span-1 md:col-span-2 space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Alamat Domisili</label>
                        <p class="text-sm font-medium text-slate-600 leading-relaxed">
                            {{ $user->biodata?->address ?? 'Informasi alamat belum dilengkapi.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Documents Section -->
            @php
                $ktpPhoto = $user->biodata?->ktp_photo;
                $kkPhoto = $user->biodata?->kk_photo;
            @endphp
            @if($ktpPhoto || $kkPhoto)
                <div class="bg-white border border-slate-200 rounded-3xl p-10 shadow-sm">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="h-10 w-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest">Dokumen Pendukung</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @if($ktpPhoto)
                            <div class="space-y-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Foto KTP</span>
                                <a href="{{ secure_file_url($ktpPhoto, 'ktp') }}" target="_blank" class="block bg-slate-50 border border-slate-100 rounded-2xl p-4 hover:shadow-md transition-all group">
                                    <div class="aspect-[16/10] bg-slate-200 rounded-xl overflow-hidden mb-4">
                                        <img src="{{ secure_file_url($ktpPhoto, 'ktp') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" alt="KTP">
                                    </div>
                                    <div class="flex items-center justify-between text-[10px] font-bold uppercase text-blue-600 tracking-wider">
                                        <span>Lihat Dokumen</span>
                                        <i class="fa-solid fa-up-right-from-square"></i>
                                    </div>
                                </a>
                            </div>
                        @endif

                        @if($kkPhoto)
                            <div class="space-y-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Kartu Keluarga</span>
                                <a href="{{ secure_file_url($kkPhoto, 'kk') }}" target="_blank" class="block bg-slate-50 border border-slate-100 rounded-2xl p-4 hover:shadow-md transition-all group">
                                    <div class="aspect-[16/10] bg-slate-200 rounded-xl overflow-hidden mb-4">
                                        <img src="{{ secure_file_url($kkPhoto, 'kk') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" alt="KK">
                                    </div>
                                    <div class="flex items-center justify-between text-[10px] font-bold uppercase text-blue-600 tracking-wider">
                                        <span>Lihat Dokumen</span>
                                        <i class="fa-solid fa-up-right-from-square"></i>
                                    </div>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Letter Activity -->
            @if($user->letterRequests && $user->letterRequests->count() > 0)
                <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
                    <div class="p-10 border-b border-slate-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="h-10 w-10 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest">Riwayat Layanan ({{ $user->letterRequests->count() }})</h3>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100">
                                    <th class="px-8 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nomor</th>
                                    <th class="px-8 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Jenis Surat</th>
                                    <th class="px-8 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tanggal</th>
                                    <th class="px-8 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($user->letterRequests->take(10) as $letter)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-8 py-5 text-xs font-bold text-slate-900">{{ $letter->request_number }}</td>
                                        <td class="px-8 py-5 text-xs font-semibold text-slate-700">{{ $letter->letterType?->name }}</td>
                                        <td class="px-8 py-5 text-xs font-medium text-slate-400">{{ $letter->created_at->format('d/m/Y') }}</td>
                                        <td class="px-8 py-5">
                                            @php
                                                $statusStyles = [
                                                    'pending_rt' => 'bg-amber-100/50 text-amber-700',
                                                    'pending_rw' => 'bg-blue-100/50 text-blue-700',
                                                    'approved_final' => 'bg-emerald-100/50 text-emerald-700',
                                                    'rejected_rt' => 'bg-rose-100/50 text-rose-700',
                                                    'rejected_rw' => 'bg-rose-100/50 text-rose-700',
                                                    'rejected_final' => 'bg-rose-100/50 text-rose-700',
                                                ];
                                            @endphp
                                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg {{ $statusStyles[$letter->status] ?? 'bg-slate-100 text-slate-600' }}">
                                                {{ $letter->status_label }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
