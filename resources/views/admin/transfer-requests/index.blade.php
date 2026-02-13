@extends('layouts.app-tailwind')

@section('title', 'Persetujuan Perpindahan Anggota Keluarga - SIAP SK')

@section('content')
<div class="max-w-7xl mx-auto pb-20 px-4 md:px-0">
    <!-- Header -->
    <div class="mb-8 md:mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6 md:gap-8 pt-6 md:pt-10">
        <div>
            <div class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 text-[9px] md:text-[10px] font-bold uppercase tracking-widest mb-3 md:mb-4 rounded-lg border border-blue-100">
                Relocation Management
            </div>
            <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">Perpindahan Domisili</h1>
            <p class="text-[10px] md:text-sm text-slate-500 font-medium mt-1 md:mt-2">Kelola pengajuan perpindahan anggota keluarga antar basis data KK.</p>
        </div>
        
        <div class="flex gap-3 md:gap-4">
            <div class="bg-white border border-slate-200 px-4 py-3 md:px-6 md:py-4 rounded-xl shadow-sm">
                <span class="block text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Mutasi</span>
                <span class="text-xl md:text-2xl font-bold text-slate-900">{{ $stats['total'] }}</span>
            </div>
            <div class="bg-blue-600 border border-blue-700 px-4 py-3 md:px-6 md:py-4 rounded-xl shadow-lg shadow-blue-900/10">
                <span class="block text-[9px] md:text-[10px] font-bold text-blue-100 uppercase tracking-widest mb-1">Antrian</span>
                <span class="text-xl md:text-2xl font-bold text-white">{{ $stats['pending'] }}</span>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 md:mb-10 p-4 md:p-6 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-600 mr-3 md:mr-4 text-lg md:text-xl"></i>
            <p class="text-xs md:text-sm font-bold text-emerald-800 uppercase tracking-widest">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mb-8 md:mb-12">
        <div class="bg-white border border-slate-200 p-4 md:p-6 rounded-xl shadow-sm">
            <span class="block text-[8px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 md:mb-2">Processed</span>
            <span class="text-lg md:text-xl font-bold text-slate-900">{{ $stats['total'] }}</span>
        </div>
        <div class="bg-white border border-slate-200 p-4 md:p-6 rounded-xl shadow-sm">
            <span class="block text-[8px] md:text-[10px] font-bold text-amber-500 uppercase tracking-widest mb-1 md:mb-2">Waiting</span>
            <span class="text-lg md:text-xl font-bold text-slate-900">{{ $stats['pending'] }}</span>
        </div>
        <div class="bg-white border border-slate-200 p-4 md:p-6 rounded-xl shadow-sm">
            <span class="block text-[8px] md:text-[10px] font-bold text-emerald-500 uppercase tracking-widest mb-1 md:mb-2">Accomplished</span>
            <span class="text-lg md:text-xl font-bold text-slate-900">{{ $stats['approved'] }}</span>
        </div>
        <div class="bg-white border border-slate-200 p-4 md:p-6 rounded-xl shadow-sm">
            <span class="block text-[8px] md:text-[10px] font-bold text-rose-500 uppercase tracking-widest mb-1 md:mb-2">Terminated</span>
            <span class="text-lg md:text-xl font-bold text-slate-900">{{ $stats['rejected'] }}</span>
        </div>
    </div>

    <!-- Search & Filter Area -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 md:p-6 mb-8 md:mb-12">
        <form method="GET" action="{{ route('admin.transfer-requests.index') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-4 md:gap-6 items-end">
            <!-- Search -->
            <div class="lg:col-span-6 space-y-2">
                <label for="search" class="text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Pencarian Mutasi</label>
                <div class="relative">
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           class="w-full pl-9 md:pl-10 pr-4 py-2 md:py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none placeholder:text-slate-400"
                           placeholder="Cari nama anggota atau NIK...">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 md:left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[10px] md:text-xs"></i>
                </div>
            </div>

            <!-- Status -->
            <div class="lg:col-span-4 space-y-2">
                <label for="status" class="text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Urutkan Status</label>
                <div class="relative">
                    <select name="status" id="status" class="w-full px-3 py-2 md:px-4 md:py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none cursor-pointer appearance-none">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Review</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-3 md:right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] pointer-events-none"></i>
                </div>
            </div>

            <!-- Buttons -->
            <div class="lg:col-span-2 flex gap-3">
                <button type="submit" class="flex-1 py-2 md:py-2.5 bg-slate-900 text-white text-[10px] md:text-[11px] font-bold uppercase tracking-widest rounded-lg hover:bg-slate-800 transition-colors shadow-sm">
                    Filter
                </button>
                <a href="{{ route('admin.transfer-requests.index') }}" class="p-2 md:p-2.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 transition-colors" title="Reset">
                    <i class="fa-solid fa-rotate-right text-sm"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Anggota Keluarga</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kepala Keluarga (Pengaju)</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Alamat Tujuan</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse($requests as $request)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                <div class="text-xs md:text-sm font-bold text-slate-900 uppercase tracking-tight">{{ $request->familyMember->name }}</div>
                                <div class="text-[9px] md:text-[10px] font-mono text-slate-400 mt-0.5">NIK: {{ $request->familyMember->nik }}</div>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                <div class="text-[10px] md:text-xs font-bold text-slate-900">{{ $request->requester->name }}</div>
                                <div class="text-[9px] md:text-[10px] font-medium text-slate-400 mt-0.5">{{ $request->requester->email }}</div>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                <div class="text-[10px] md:text-xs font-medium italic truncate max-w-[150px]" title="{{ $request->to_address }}">
                                    {{Str::limit($request->to_address, 20)}}
                                </div>
                                @if($request->to_kk_number)
                                    <div class="text-[9px] font-bold text-blue-500 uppercase tracking-widest mt-1">NEW KK: {{ $request->to_kk_number }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                        'approved' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        'rejected' => 'bg-rose-50 text-rose-600 border-rose-100',
                                    ];
                                @endphp
                                <span class="inline-flex px-2 md:px-2.5 py-0.5 md:py-1 text-[9px] md:text-[10px] font-bold uppercase tracking-widest border rounded {{ $statusColors[$request->status] ?? 'bg-slate-50 text-slate-600 border-slate-100' }}">
                                    {{ $request->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5 text-right">
                                <a href="{{ route('admin.transfer-requests.show', $request) }}" 
                                   class="inline-flex items-center gap-1.5 md:gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-white border border-slate-200 rounded-lg text-[10px] md:text-xs font-bold text-slate-700 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm">
                                    Detail <i class="fa-solid fa-arrow-right-long text-[9px] md:text-[10px]"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 md:px-8 md:py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-12 w-12 md:h-16 md:w-16 border-2 border-dashed border-slate-200 rounded-full flex items-center justify-center text-slate-300 text-xl md:text-2xl mb-3 md:mb-4">
                                        <i class="fa-solid fa-exchange-alt"></i>
                                    </div>
                                    <h4 class="text-xs md:text-sm font-bold text-slate-400 uppercase tracking-widest">Tidak Ada Data</h4>
                                    <p class="text-[10px] font-medium text-slate-400 mt-1 italic">Belum ada catatan perpindahan anggota keluarga.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection