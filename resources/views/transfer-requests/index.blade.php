@extends('layouts.app-tailwind')

@section('title', 'Riwayat Perpindahan - SIAP SK')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Premium Header -->
        <div class="relative overflow-hidden rounded-[2.5rem] bg-slate-900 px-8 py-10 sm:px-12 sm:py-14 shadow-2xl mb-12">
            <div class="absolute top-0 right-0 -mt-20 -mr-20 h-64 w-64 rounded-full bg-blue-500/10 blur-3xl"></div>
            <div class="relative flex flex-col md:flex-row items-center justify-between gap-8 text-center md:text-left">
                <div>
                    <nav class="flex justify-center md:justify-start mb-6" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-3 text-[10px] font-black uppercase tracking-widest">
                            <li><a href="{{ route('family-members.index') }}"
                                    class="text-slate-500 hover:text-white transition-colors">Keluarga</a></li>
                            <i class="fa-solid fa-chevron-right text-slate-700"></i>
                            <li class="text-indigo-400">Riwayat Perpindahan</li>
                        </ol>
                    </nav>
                    <h1 class="text-3xl sm:text-4xl font-outfit font-extrabold text-white tracking-tight mb-2">
                        Riwayat <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">Perpindahan</span>
                    </h1>
                    <p class="text-slate-400 font-medium max-w-lg">
                        Daftar permohonan perpindahan domisili atau Kartu Keluarga yang telah diajukan kepada admin desa.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('family-members.index') }}"
                        class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/10 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-white/20 transition-all">
                        <i class="fa-solid fa-users mr-2"></i> Daftar Keluarga
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div
                class="mb-10 p-6 rounded-[2rem] bg-emerald-50 border border-emerald-100 flex items-center shadow-lg shadow-emerald-200/20 animate-in fade-in slide-in-from-top-4 duration-500">
                <div
                    class="h-12 w-12 flex-shrink-0 rounded-2xl bg-emerald-500 flex items-center justify-center text-white mr-6 shadow-xl shadow-emerald-200">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-black text-emerald-900 uppercase tracking-widest mb-1">Berhasil Terkirim</p>
                    <p class="text-xs font-bold text-emerald-800/80">{{ session('success') }}</p>
                </div>
                <button type="button" class="ml-auto text-emerald-400 hover:text-emerald-600"
                    onclick="this.parentElement.remove()">
                    <i class="fa-solid fa-circle-xmark text-xl"></i>
                </button>
            </div>
        @endif

        @if($requests->count() > 0)
            <!-- Requests Timeline/List -->
            <div class="space-y-6">
                @foreach($requests as $r)
                    @php
                        $statusConfig = [
                            'pending' => ['color' => 'amber', 'label' => 'Sedang Diverifikasi', 'icon' => 'fa-clock'],
                            'approved' => ['color' => 'emerald', 'label' => 'Telah Disetujui', 'icon' => 'fa-circle-check'],
                            'rejected' => ['color' => 'rose', 'label' => 'Pengajuan Ditolak', 'icon' => 'fa-circle-xmark'],
                        ];
                        $cfg = $statusConfig[$r->status] ?? ['color' => 'slate', 'label' => $r->status_label, 'icon' => 'fa-circle-question'];
                    @endphp
                    <div
                        class="group relative bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute inset-y-0 left-0 w-2 bg-{{ $cfg['color'] }}-500 rounded-l-[2.5rem]"></div>

                        <div class="flex flex-col lg:flex-row lg:items-center p-8 lg:px-12 gap-8">
                            <!-- User Initial / Avatar -->
                            <div class="flex-shrink-0 flex items-center">
                                <div
                                    class="h-16 w-16 md:h-20 md:w-20 rounded-[2rem] bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">
                                    <span class="text-2xl font-black">{{ strtoupper(substr($r->familyMember->name, 0, 1)) }}</span>
                                </div>
                                <div class="ml-6 flex-1 min-w-0">
                                    <h3 class="text-xl font-outfit font-black text-slate-800 truncate mb-1">
                                        {{ $r->familyMember->name }}</h3>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                            <i class="fa-solid fa-fingerprint mr-1.5 opacity-40"></i> {{ $r->familyMember->nik }}
                                        </span>
                                        <span class="h-1 w-1 rounded-full bg-slate-200"></span>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                            <i class="fa-solid fa-calendar-day mr-1.5 opacity-40"></i>
                                            {{ $r->created_at->locale('id')->isoFormat('D MMM YYYY') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Target Info -->
                            <div class="flex-1 lg:border-x lg:border-slate-50 lg:px-10 lg:mx-2">
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="h-6 w-6 rounded-lg bg-rose-50 flex items-center justify-center text-rose-500">
                                        <i class="fa-solid fa-location-dot text-[10px]"></i>
                                    </div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Alamat
                                        Tujuan</span>
                                </div>
                                <p class="text-sm font-bold text-slate-700 leading-relaxed line-clamp-2"
                                    title="{{ $r->to_address }}">
                                    {{ $r->to_address }}
                                </p>
                            </div>

                            <!-- Status & Action -->
                            <div
                                class="flex-shrink-0 flex flex-row lg:flex-col items-center lg:items-end justify-between lg:justify-center gap-4 min-w-[180px]">
                                <div
                                    class="flex items-center space-x-2.5 px-4 py-2 rounded-2xl bg-{{ $cfg['color'] }}-50 text-{{ $cfg['color'] }}-700 border border-{{ $cfg['color'] }}-100 shadow-sm">
                                    <i class="fa-solid {{ $cfg['icon'] }} text-sm"></i>
                                    <span class="text-[11px] font-black uppercase tracking-widest">{{ $cfg['label'] }}</span>
                                </div>
                                <a href="{{ route('transfer-requests.show', $r) }}"
                                    class="inline-flex items-center px-6 py-2.5 bg-slate-900 hover:bg-indigo-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg hover:shadow-indigo-500/30 transition-all">
                                    Lihat Detail <i
                                        class="fa-solid fa-chevron-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-[3rem] p-24 text-center border border-slate-100 shadow-sm">
                <div
                    class="inline-flex items-center justify-center h-48 w-48 rounded-full bg-slate-50 border border-slate-100 mb-10 relative">
                    <div class="absolute inset-0 bg-blue-500/5 blur-3xl"></div>
                    <i
                        class="fa-solid fa-route text-slate-200 text-6xl relative z-10 transition-transform hover:scale-110 duration-500"></i>
                </div>
                <h2 class="text-3xl font-outfit font-extrabold text-slate-900 mb-4 tracking-tight">Belum Ada Pengajuan Pindah
                </h2>
                <p class="text-slate-500 font-medium max-w-sm mx-auto mb-10 leading-relaxed">
                    Anda belum mengajukan perpindahan anggota keluarga. Fitur ini digunakan untuk mengubah domisili atau nomor
                    KK anggota keluarga secara resmi.
                </p>
                <a href="{{ route('family-members.index') }}"
                    class="inline-flex items-center px-10 py-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-2xl text-[12px] font-black uppercase tracking-[0.1em] shadow-xl shadow-indigo-600/20 transition-all hover:scale-105 active:scale-95">
                    Pilih Anggota Keluarga <i class="fa-solid fa-arrow-right ml-3"></i>
                </a>
            </div>
        @endif
    </div>
@endsection