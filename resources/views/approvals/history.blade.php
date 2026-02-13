@extends('layouts.app-tailwind')

@section('title', 'Riwayat Persetujuan - SIAP SK')

@section('content')
<div class="max-w-6xl mx-auto pb-20 px-4 md:px-0">
    <!-- Clean Professional Header -->
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-slate-200 pb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-800 tracking-tight">
                Riwayat Persetujuan
            </h1>
            <p class="text-slate-500 mt-1 text-xs md:text-sm leading-relaxed">
                Arsip digital dokumen kependudukan yang telah diproses oleh {{ auth()->user()->isRT() ? 'RT ' . auth()->user()->rt : 'RW ' . auth()->user()->rw }}.
            </p>
        </div>
        
        <div class="flex items-center gap-3 bg-white px-4 py-2 border border-slate-200 rounded-lg shadow-sm">
            <div class="h-8 w-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-sm">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div class="text-right">
                <span class="block text-[10px] font-semibold text-slate-500 uppercase">Total Arsip</span>
                <span class="text-base md:text-lg font-bold text-slate-800 leading-none">{{ $requests->count() }}</span>
            </div>
        </div>
    </div>

    @php
        if (auth()->user()->isRT()) {
            $approved = $requests->whereIn('status', ['pending_rw', 'approved_final'])->count();
            $rejected = $requests->whereIn('status', ['rejected_rt'])->count();
        } else {
            $approved = $requests->whereIn('status', ['approved_final'])->count();
            $rejected = $requests->whereIn('status', ['rejected_rw'])->count();
        }
    @endphp

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white border border-emerald-200 rounded-xl p-5 shadow-sm flex items-center gap-4">
            <div class="h-12 w-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-xl">
                <i class="fa-solid fa-check"></i>
            </div>
            <div>
                <p class="text-[10px] md:text-xs font-bold text-emerald-600 uppercase tracking-wide">Disetujui</p>
                <p class="text-xl md:text-2xl font-bold text-slate-800 mt-1">{{ $approved }}</p>
            </div>
        </div>

        <div class="bg-white border border-rose-200 rounded-xl p-5 shadow-sm flex items-center gap-4">
            <div class="h-12 w-12 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center text-xl">
                <i class="fa-solid fa-xmark"></i>
            </div>
            <div>
                <p class="text-[10px] md:text-xs font-bold text-rose-600 uppercase tracking-wide">Ditolak</p>
                <p class="text-xl md:text-2xl font-bold text-slate-800 mt-1">{{ $rejected }}</p>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex items-center gap-4">
            <div class="h-12 w-12 bg-slate-100 text-slate-600 rounded-full flex items-center justify-center text-xl">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
            <div>
                <p class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wide">Total Diproses</p>
                <p class="text-xl md:text-2xl font-bold text-slate-800 mt-1">{{ $requests->count() }}</p>
            </div>
        </div>
    </div>

    <!-- History Table Container -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
            <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wide">Log Aktivitas Terbaru</h3>
        </div>

        @if($requests->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-white border-b border-slate-200">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Referensi & Waktu</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Pemohon</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Dokumen</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status Akhir</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($requests as $request)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="block text-sm font-semibold text-slate-800">{{ $request->request_number }}</span>
                                    <span class="text-xs text-slate-400 mt-1">
                                        @if(auth()->user()->isRT() && $request->rt_processed_at)
                                            {{ $request->rt_processed_at->format('d M Y, H:i') }}
                                        @elseif(auth()->user()->isRW() && $request->rw_processed_at)
                                            {{ $request->rw_processed_at->format('d M Y, H:i') }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 bg-slate-100 rounded-full overflow-hidden flex items-center justify-center text-slate-400 border border-slate-200">
                                            @if($request->user->profile_photo)
                                                <img src="{{ secure_file_url($request->user->profile_photo) }}" class="h-full w-full object-cover">
                                            @else
                                                <i class="fa-solid fa-user text-xs"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="block text-sm font-semibold text-slate-800">{{ $request->user->name }}</span>
                                            <span class="text-xs text-slate-400">NIK: {{ $request->user->nik ?? '-' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-medium text-slate-600">{{ $request->letterType->name }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusConfig = [
                                            'pending_rw' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'label' => 'Approved (Ke RW)'],
                                            'approved_final' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'label' => 'Final Approved'],
                                            'rejected_rt' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'label' => 'Ditolak (RT)'],
                                            'rejected_rw' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'label' => 'Ditolak (RW)'],
                                        ];
                                        $config = $statusConfig[$request->status] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-600', 'label' => $request->status];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $config['bg'] }} {{ $config['text'] }}">
                                        {{ $config['label'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('approvals.show', $request) }}" 
                                       class="inline-flex items-center justify-center h-8 w-8 rounded-full border border-slate-200 text-slate-400 hover:text-indigo-600 hover:border-indigo-600 transition-colors">
                                        <i class="fa-solid fa-arrow-right text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                    {{ $requests->links() }}
                </div>
            @endif
        @else
            <div class="py-16 text-center">
                <div class="inline-flex h-16 w-16 bg-slate-50 rounded-full items-center justify-center text-slate-300 mb-4">
                    <i class="fa-solid fa-clock-rotate-left text-3xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-slate-800 mb-1">Riwayat Kosong</h3>
                <p class="text-slate-500 text-sm max-w-sm mx-auto">Anda belum melakukan proses persetujuan dokumen apapun sejauh ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection