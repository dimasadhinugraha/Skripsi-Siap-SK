@extends('layouts.app-tailwind')

@section('title', 'Persetujuan Perpindahan Anggota Keluarga - SIAP SK')

@section('content')
<div class="max-w-6xl mx-auto pb-20 px-4 md:px-0">
    <!-- Header -->
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-8">
        <div>
            <div class="inline-flex items-center px-4 py-1.5 bg-blue-900 text-white text-[10px] font-black uppercase tracking-[0.2em] mb-4 shadow-[4px_4px_0px_0px_rgba(37,99,235,1)]">
                Relocation Management
            </div>
            <h1 class="text-4xl font-outfit font-black text-blue-900 tracking-tight uppercase">Perpindahan Domisili</h1>
            <p class="text-blue-500 font-bold mt-2">"Kelola pengajuan perpindahan anggota keluarga antar basis data KK."</p>
        </div>
        
        <div class="flex gap-4">
            <div class="bg-white border-2 border-blue-900 px-6 py-4 shadow-[6px_6px_0px_0px_rgba(30,58,138,0.1)]">
                <span class="block text-[9px] font-black text-blue-400 uppercase tracking-widest mb-1">Total Mutasi</span>
                <span class="text-2xl font-black text-blue-900">{{ $stats['total'] }}</span>
            </div>
            <div class="bg-blue-600 border-2 border-blue-900 px-6 py-4 shadow-[6px_6px_0px_0px_rgba(30,58,138,0.1)]">
                <span class="block text-[9px] font-black text-blue-100 uppercase tracking-widest mb-1">Antrian</span>
                <span class="text-2xl font-black text-white">{{ $stats['pending'] }}</span>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-10 p-6 bg-emerald-50 border-l-4 border-emerald-600 flex items-center shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-600 mr-4 text-xl"></i>
            <p class="text-xs font-black text-emerald-800 uppercase tracking-widest">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="bg-white border-2 border-blue-900 p-6 shadow-[6px_6px_0px_0px_rgba(30,58,138,0.05)]">
            <span class="block text-[8px] font-black text-blue-400 uppercase tracking-widest mb-2 italic">Processed</span>
            <span class="text-xl font-black text-blue-900">{{ $stats['total'] }}</span>
        </div>
        <div class="bg-amber-50 border-2 border-amber-900 p-6 shadow-[6px_6px_0px_0px_rgba(0,0,0,0.05)]">
            <span class="block text-[8px] font-black text-amber-600 uppercase tracking-widest mb-2 italic">Waiting</span>
            <span class="text-xl font-black text-amber-900">{{ $stats['pending'] }}</span>
        </div>
        <div class="bg-emerald-50 border-2 border-emerald-900 p-6 shadow-[6px_6px_0px_0px_rgba(0,0,0,0.05)] text-emerald-900">
            <span class="block text-[8px] font-black text-emerald-600 uppercase tracking-widest mb-2 italic">Accomplished</span>
            <span class="text-xl font-black">{{ $stats['approved'] }}</span>
        </div>
        <div class="bg-rose-50 border-2 border-rose-900 p-6 shadow-[6px_6px_0px_0px_rgba(0,0,0,0.05)] text-rose-900">
            <span class="block text-[8px] font-black text-rose-600 uppercase tracking-widest mb-2 italic">Terminated</span>
            <span class="text-xl font-black">{{ $stats['rejected'] }}</span>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white border-2 border-blue-900 shadow-[12px_12px_0px_0px_rgba(30,58,138,0.05)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-blue-900 text-white">
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-[0.2em] border-r border-blue-800">Anggota Keluarga</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-[0.2em] border-r border-blue-800">Kepala Keluarga (Pengaju)</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-[0.2em] border-r border-blue-800">Alamat Tujuan</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-[0.2em] border-r border-blue-800">Status</th>
                        <th class="px-8 py-5 text-[10px] font-black uppercase tracking-[0.2em] text-right">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-blue-50 text-blue-900">
                    @forelse($requests as $request)
                        <tr class="hover:bg-blue-50 transition-colors group">
                            <td class="px-8 py-6 border-r border-blue-50">
                                <div class="text-sm font-black uppercase tracking-tight">{{ $request->familyMember->name }}</div>
                                <div class="text-[9px] font-bold text-blue-400 uppercase tracking-widest mt-1">NIK: {{ $request->familyMember->nik }}</div>
                            </td>
                            <td class="px-8 py-6 border-r border-blue-50">
                                <div class="text-xs font-bold">{{ $request->requester->name }}</div>
                                <div class="text-[9px] font-black text-blue-400 uppercase tracking-widest">{{ $request->requester->email }}</div>
                            </td>
                            <td class="px-8 py-6 border-r border-blue-50">
                                <div class="text-xs font-bold line-clamp-1 italic" title="{{ $request->to_address }}">
                                    {{ $request->to_address }}
                                </div>
                                @if($request->to_kk_number)
                                    <div class="text-[8px] font-black text-blue-400 uppercase tracking-widest mt-1">NEW KK: {{ $request->to_kk_number }}</div>
                                @endif
                            </td>
                            <td class="px-8 py-6 border-r border-blue-50">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-50 text-amber-600 border-amber-200',
                                        'approved' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                                        'rejected' => 'bg-rose-50 text-rose-600 border-rose-200',
                                    ];
                                @endphp
                                <span class="px-3 py-1 text-[9px] font-black uppercase tracking-widest border {{ $statusColors[$request->status] ?? 'bg-blue-50 text-blue-600' }}">
                                    {{ $request->status_label }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <a href="{{ route('admin.transfer-requests.show', $request) }}" 
                                   class="inline-flex items-center gap-3 px-5 py-2.5 bg-blue-900 text-white text-[10px] font-black uppercase tracking-[0.2em] shadow-[4px_4px_0px_0px_rgba(0,0,0,0.1)] hover:bg-blue-600 transition-all active:translate-x-0.5 active:translate-y-0.5 active:shadow-none">
                                    Detail <i class="fa-solid fa-arrow-right-long"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-16 w-16 border-2 border-dashed border-blue-100 flex items-center justify-center text-blue-100 text-3xl mb-4">
                                        <i class="fa-solid fa-exchange-alt"></i>
                                    </div>
                                    <h4 class="text-sm font-black text-blue-300 uppercase tracking-[0.3em]">Query Zero</h4>
                                    <p class="text-[10px] font-bold text-blue-300 mt-2 uppercase tracking-widest italic">Belum ada catatan perpindahan anggota keluarga.</p>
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