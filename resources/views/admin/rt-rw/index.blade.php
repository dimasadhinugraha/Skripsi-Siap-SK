@extends('layouts.app-tailwind')

@section('title', 'Manajemen RT/RW - SIAP SK')

@section('content')
    <div class="max-w-7xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-8 md:mb-12 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div>
                <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">Pejabat RT & RW</h1>
                <p class="text-[10px] md:text-sm text-slate-500 mt-1">Registrasi dan sinkronisasi otoritas kewilayahan Desa Ciasmara.</p>
            </div>

            <a href="{{ route('admin.rt-rw.create') }}"
                class="inline-flex items-center px-4 py-2 md:px-6 md:py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition-colors text-[10px] md:text-sm">
                <i class="fa-solid fa-plus mr-2"></i>
                Tambah Pejabat
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 md:mb-8 p-3 md:p-4 bg-emerald-50 border border-emerald-100 rounded-lg flex items-center shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 mr-2 md:mr-3 text-sm md:text-lg"></i>
                <p class="text-[10px] md:text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 md:mb-8 p-3 md:p-4 bg-rose-50 border border-rose-100 rounded-lg flex items-center shadow-sm">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 mr-2 md:mr-3 text-sm md:text-lg"></i>
                <p class="text-[10px] md:text-sm font-semibold text-rose-800">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-8 md:mb-12">
            <div class="bg-white p-4 md:p-6 border border-slate-200 rounded-xl shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Entitas</span>
                    <i class="fa-solid fa-map-location-dot text-blue-500/20 text-sm md:text-lg"></i>
                </div>
                <div class="text-xl md:text-2xl font-bold text-slate-900 leading-none">{{ number_format($stats['total']) }}</div>
            </div>
            
            <div class="bg-blue-600 p-4 md:p-6 rounded-xl shadow-lg shadow-blue-900/10 text-white">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[9px] md:text-[10px] font-bold text-blue-200 uppercase tracking-widest">Total Ketua RW</span>
                    <i class="fa-solid fa-building-circle-check text-white/20 text-sm md:text-lg"></i>
                </div>
                <div class="text-xl md:text-2xl font-bold leading-none">{{ number_format($stats['total_rw']) }}</div>
            </div>

            <div class="bg-white p-4 md:p-6 border border-slate-200 rounded-xl shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Ketua RT</span>
                    <i class="fa-solid fa-house-chimney-window text-blue-500/20 text-sm md:text-lg"></i>
                </div>
                <div class="text-xl md:text-2xl font-bold text-slate-900 leading-none">{{ number_format($stats['total_rt']) }}</div>
            </div>
        </div>

        <!-- RW Section -->
        <div class="mb-10 md:mb-16 space-y-4 md:space-y-6">
            <h2 class="text-xs md:text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center gap-2 md:gap-3">
                <span class="h-1.5 w-1.5 bg-emerald-500 rounded-full"></span> Struktur Otoritas RW
            </h2>

            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">RW</th>
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nama Pejabat</th>
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kontak</th>
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-center">Status Akun</th>
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($rwList as $rw)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-4 py-3 md:px-6 md:py-5">
                                        <span class="px-2 md:px-3 py-0.5 md:py-1 bg-blue-50 text-blue-700 text-[10px] md:text-[11px] font-bold uppercase tracking-wider rounded border border-blue-100">
                                            RW {{ str_pad($rw->number, 3, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 md:px-6 md:py-5">
                                        <div class="text-xs md:text-sm font-bold text-slate-900">{{ $rw->name }}</div>
                                        <div class="text-[10px] font-mono text-slate-400 mt-0.5 tracking-tight">ID: #{{ $rw->code }}</div>
                                    </td>
                                    <td class="px-4 py-3 md:px-6 md:py-5">
                                        <div class="text-[10px] md:text-xs font-semibold text-slate-600">{{ $rw->user->email ?? '-' }}</div>
                                        <div class="text-[10px] font-medium text-slate-400 mt-1 uppercase tracking-tight">{{ $rw->phone ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3 md:px-6 md:py-5">
                                        <div class="flex items-center justify-center">
                                            @if($rw->user && $rw->user->hasVerifiedEmail() && $rw->user->is_approved)
                                                <span class="inline-flex items-center gap-1.5 px-2 md:px-2.5 py-0.5 md:py-1 rounded bg-emerald-50 text-emerald-700 text-[9px] md:text-[10px] font-bold uppercase tracking-wider border border-emerald-100">
                                                    <i class="fa-solid fa-check-circle"></i> Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2 md:px-2.5 py-0.5 md:py-1 rounded bg-amber-50 text-amber-600 text-[9px] md:text-[10px] font-bold uppercase tracking-wider border border-amber-100 italic">
                                                    <i class="fa-solid fa-hourglass-start animate-pulse"></i> Pending
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 md:px-6 md:py-5 text-right">
                                        <a href="{{ route('admin.rt-rw.edit', $rw->code) }}"
                                            class="inline-flex items-center justify-center p-1.5 md:p-2 bg-white border border-slate-200 rounded-lg text-slate-400 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm" title="Ubah">
                                            <i class="fa-solid fa-pen text-[10px]"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center">
                                        <p class="text-xs font-bold text-slate-300 uppercase tracking-widest italic">Database RW belum terisi</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- RT Section -->
        <div class="space-y-4 md:space-y-6">
            <h2 class="text-xs md:text-sm font-bold text-slate-900 uppercase tracking-widest flex items-center gap-2 md:gap-3">
                <span class="h-1.5 w-1.5 bg-blue-500 rounded-full"></span> Struktur Otoritas RT
            </h2>

            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">RT</th>
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Nama Pejabat</th>
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kontak</th>
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-center">Status Akun</th>
                                <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($rtList as $rt)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="px-4 py-3 md:px-6 md:py-5">
                                        <span class="px-2 md:px-3 py-0.5 md:py-1 bg-blue-50 text-blue-700 text-[10px] md:text-[11px] font-bold uppercase tracking-wider rounded border border-blue-100">
                                            RT {{ str_pad($rt->number, 3, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 md:px-6 md:py-5">
                                        <div class="text-xs md:text-sm font-bold text-slate-900">{{ $rt->name }}</div>
                                        <div class="text-[10px] font-mono text-slate-400 mt-0.5 tracking-tight">ID: #{{ $rt->code }}</div>
                                    </td>
                                    <td class="px-4 py-3 md:px-6 md:py-5">
                                        <div class="text-[10px] md:text-xs font-semibold text-slate-600">{{ $rt->user->email ?? '-' }}</div>
                                        <div class="text-[10px] font-medium text-slate-400 mt-1 uppercase tracking-tight">{{ $rt->phone ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3 md:px-6 md:py-5">
                                        <div class="flex items-center justify-center">
                                            @if($rt->user && $rt->user->hasVerifiedEmail() && $rt->user->is_approved)
                                                <span class="inline-flex items-center gap-1.5 px-2 md:px-2.5 py-0.5 md:py-1 rounded bg-emerald-50 text-emerald-700 text-[9px] md:text-[10px] font-bold uppercase tracking-wider border border-emerald-100">
                                                    <i class="fa-solid fa-check-circle"></i> Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2 md:px-2.5 py-0.5 md:py-1 rounded bg-amber-50 text-amber-600 text-[9px] md:text-[10px] font-bold uppercase tracking-wider border border-amber-100 italic">
                                                    <i class="fa-solid fa-hourglass-start animate-pulse"></i> Pending
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 md:px-6 md:py-5 text-right">
                                        <a href="{{ route('admin.rt-rw.edit', $rt->code) }}"
                                            class="inline-flex items-center justify-center p-1.5 md:p-2 bg-white border border-slate-200 rounded-lg text-slate-400 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm" title="Ubah">
                                            <i class="fa-solid fa-pen text-[10px]"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center">
                                        <p class="text-xs font-bold text-slate-300 uppercase tracking-widest italic">Database RT belum terisi</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection