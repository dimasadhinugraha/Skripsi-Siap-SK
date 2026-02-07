@extends('layouts.app-tailwind')

@section('title', 'Persetujuan Surat - SIAP SK')

@section('content')
<div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
    <!-- Clean Minimalist Header -->
    <div class="mb-10 pt-8 pb-8 flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-slate-100">
        <div>
            <h1 class="text-3xl font-outfit font-bold text-slate-800 tracking-tight">
                Persetujuan <span class="text-indigo-600">Surat</span>
            </h1>
            <p class="text-slate-500 text-sm mt-1">
                Validasi permohonan surat dari warga {{ auth()->user()->isRT() ? 'RT ' . auth()->user()->rt : 'RW ' . auth()->user()->rw }}.
            </p>
        </div>
        
        <div class="flex items-center gap-6">
            <div class="text-right">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest">Menunggu</span>
                <span class="text-2xl font-bold text-slate-800 leading-none">{{ $requests->total() }}</span>
            </div>
            <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 ring-1 ring-indigo-100">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
        </div>
    </div>

    <!-- Simple Alerts -->
    @if (session('success'))
        <div class="mb-8 p-4 bg-emerald-50 text-emerald-700 text-sm font-medium rounded-xl flex items-center border border-emerald-100">
            <i class="fa-solid fa-check-circle mr-3"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Minimalist Data List -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if($requests->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-5 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nomor & Tanggal</th>
                            <th class="px-8 py-5 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pemohon</th>
                            <th class="px-8 py-5 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tipe Surat</th>
                            <th class="px-8 py-5 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($requests as $request)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-8 py-6">
                                    <span class="block text-sm font-bold text-slate-800">{{ $request->request_number }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium">{{ $request->created_at->format('d M Y, H:i') }}</span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center font-bold text-slate-400 text-xs text uppercase">
                                            {{ substr($request->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            @if($request->subject_type === 'family_member' && $request->subject)
                                                <span class="block text-sm font-bold text-slate-700">{{ $request->subject->name }}</span>
                                                <span class="text-[10px] text-slate-400 font-medium uppercase tracking-wide">Via: {{ $request->user->name }}</span>
                                            @else
                                                <span class="block text-sm font-bold text-slate-700">{{ $request->user->name }}</span>
                                                <span class="text-[10px] text-slate-400 font-medium uppercase tracking-wide">NIK: {{ $request->user->nik ?? '-' }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold uppercase tracking-wide border border-slate-200">
                                        {{ $request->letterType->name }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <a href="{{ route('approvals.show', $request) }}" 
                                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg transition-all shadow-sm shadow-indigo-100">
                                        Periksa <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="px-8 py-6 bg-slate-50/30 border-t border-slate-50">
                    {{ $requests->links() }}
                </div>
            @endif
        @else
            <div class="py-24 text-center">
                <div class="h-16 w-16 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-slate-300 text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-check-double"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-widest mb-1">Semua Beres</h3>
                <p class="text-slate-400 text-xs font-medium">Tidak ada pengajuan yang menunggu saat ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection