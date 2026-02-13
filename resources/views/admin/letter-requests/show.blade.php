@extends('layouts.app-tailwind')

@section('title', 'Detail Monitoring Surat - SIAP SK')

@section('content')
    <div class="max-w-6xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Breadcrumb -->
        <div class="py-4 md:py-6 flex items-center justify-between mb-6 md:mb-8 border-b border-slate-200">
            <nav class="flex text-[10px] md:text-xs font-semibold text-slate-400 uppercase tracking-widest">
                <a href="{{ route('admin.letter-requests.index') }}"
                    class="hover:text-blue-600 transition-colors">Monitoring</a>
                <span class="mx-2 md:mx-3 text-slate-300">/</span>
                <span class="text-slate-900">Detail Pengajuan</span>
            </nav>
            <a href="{{ route('admin.letter-requests.index') }}"
                class="text-[10px] md:text-xs font-bold text-slate-600 hover:text-blue-600 flex items-center gap-2 transition-colors uppercase tracking-widest">
                <i class="fa-solid fa-arrow-left text-[9px] md:text-[10px]"></i> Kembali
            </a>
        </div>

        <!-- Main Content Card -->
        <div class="bg-white border border-slate-200 rounded-xl md:rounded-2xl shadow-sm overflow-hidden mb-10">
            <!-- Header Section -->
            <div class="px-5 py-6 md:px-8 md:py-10 bg-slate-900 text-white">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 md:gap-8">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 md:gap-3 mb-3 md:mb-4">
                            <span
                                class="px-2 md:px-2.5 py-0.5 md:py-1 bg-white/10 text-white/80 text-[9px] md:text-[10px] font-bold uppercase tracking-widest rounded border border-white/10">
                                #{{ $letterRequest->request_number }}
                            </span>
                            @php
                                $statusMap = [
                                    'pending_rt' => ['label' => 'Menunggu RT', 'class' => 'bg-amber-500 text-white'],
                                    'pending_rw' => ['label' => 'Menunggu RW', 'class' => 'bg-blue-500 text-white'],
                                    'approved_final' => ['label' => 'Selesai', 'class' => 'bg-emerald-500 text-white'],
                                    'rejected_rt' => ['label' => 'Ditolak RT', 'class' => 'bg-rose-500 text-white'],
                                    'rejected_rw' => ['label' => 'Ditolak RW', 'class' => 'bg-rose-500 text-white'],
                                ];
                                $status = $statusMap[$letterRequest->status] ?? ['label' => $letterRequest->status_label, 'class' => 'bg-slate-500 text-white'];
                            @endphp
                            <span
                                class="px-2 md:px-2.5 py-0.5 md:py-1 {{ $status['class'] }} text-[9px] md:text-[10px] font-bold uppercase tracking-widest rounded">
                                {{ $status['label'] }}
                            </span>
                        </div>
                        <h2 class="text-xl md:text-3xl font-bold tracking-tight">
                            {{ $letterRequest->letterType?->name ?? 'Jenis Surat Tidak Diketahui' }}</h2>
                        <p class="text-slate-400 mt-2 text-xs md:text-sm font-medium">Diajukan pada
                            {{ $letterRequest->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                    </div>

                    @if($letterRequest->status === 'approved_final')
                        <a href="{{ route('letter-requests.download', $letterRequest) }}"
                            class="inline-flex items-center gap-2 md:gap-3 px-5 py-2.5 md:px-8 md:py-4 bg-emerald-500 hover:bg-emerald-600 text-white text-[10px] md:text-xs font-bold uppercase tracking-widest rounded-lg md:rounded-xl transition-all shadow-lg shadow-emerald-900/20">
                            <i class="fa-solid fa-cloud-arrow-down text-sm md:text-lg"></i> Unduh Hasil Surat
                        </a>
                    @endif
                </div>
            </div>

            <div class="p-5 md:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">
                    <!-- Left: Requester Info -->
                    <div class="space-y-6 md:space-y-8">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-3 md:pb-4">
                            <div class="h-8 w-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                                <i class="fa-solid fa-user-circle"></i>
                            </div>
                            <h3 class="text-xs md:text-sm font-bold text-slate-900 uppercase tracking-widest">Informasi Pemohon</h3>
                        </div>

                        <div class="space-y-4 md:space-y-5">
                            <div class="grid grid-cols-3 gap-3 md:gap-4">
                                <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nama
                                    Lengkap</span>
                                <span
                                    class="col-span-2 text-xs md:text-sm font-bold text-slate-700">{{ $letterRequest->user?->name ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-3 md:gap-4">
                                <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">NIK
                                    Pemohon</span>
                                <span
                                    class="col-span-2 text-xs md:text-sm font-mono font-bold text-slate-600 tracking-tight">{{ $letterRequest->user?->nik ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-3 md:gap-4">
                                <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">Wilayah
                                    RT/RW</span>
                                <span
                                    class="col-span-2 text-xs md:text-sm font-bold text-blue-600">{{ $letterRequest->user?->biodata?->rt_rw ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-3 md:gap-4">
                                <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">Alamat
                                    Domisili</span>
                                <span
                                    class="col-span-2 text-[10px] md:text-xs font-medium text-slate-600 leading-relaxed">{{ $letterRequest->user?->biodata?->address ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-3 gap-3 md:gap-4">
                                <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">No.
                                    Telepon</span>
                                <span
                                    class="col-span-2 text-xs md:text-sm font-bold text-slate-700">{{ $letterRequest->user?->biodata?->phone ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Subject Info -->
                    <div class="space-y-6 md:space-y-8">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-3 md:pb-4">
                            <div class="h-8 w-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                                <i class="fa-solid fa-id-card"></i>
                            </div>
                            <h3 class="text-xs md:text-sm font-bold text-slate-900 uppercase tracking-widest">Subjek Surat</h3>
                        </div>

                        @if($letterRequest->subject && $letterRequest->subject->id !== $letterRequest->user->id)
                            <div class="space-y-4 md:space-y-5">
                                <div class="grid grid-cols-3 gap-3 md:gap-4">
                                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">Nama
                                        Subjek</span>
                                    <span
                                        class="col-span-2 text-xs md:text-sm font-bold text-slate-700">{{ $letterRequest->subject?->name ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-3 gap-3 md:gap-4">
                                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">NIK
                                        Subjek</span>
                                    <span
                                        class="col-span-2 text-xs md:text-sm font-mono font-bold text-slate-600 tracking-tight">{{ $letterRequest->subject?->nik ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-3 gap-3 md:gap-4">
                                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">Hubungan</span>
                                    <span class="col-span-2 inline-flex">
                                        <span
                                            class="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[9px] md:text-[10px] font-bold uppercase rounded border border-emerald-100 italic">
                                            {{ $letterRequest->subject?->relationship_label ?? '-' }}
                                        </span>
                                    </span>
                                </div>
                                <div class="grid grid-cols-3 gap-3 md:gap-4">
                                    <span class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">Data Bio</span>
                                    <span class="col-span-2 text-[10px] md:text-xs font-medium text-slate-600">
                                        {{ $letterRequest->subject?->gender === 'L' ? 'Laki-laki' : 'Perempuan' }},
                                        {{ $letterRequest->subject?->birth_date ? $letterRequest->subject->birth_date->format('d/m/Y') : '-' }}
                                        ({{ $letterRequest->subject?->birth_date ? $letterRequest->subject->birth_date->age : '0' }}
                                        Tahun)
                                    </span>
                                </div>
                            </div>
                        @else
                            <div
                                class="flex flex-col items-center justify-center h-full py-10 bg-slate-50 border border-dashed border-slate-200 rounded-xl md:rounded-2xl text-slate-400">
                                <i class="fa-solid fa-user-check text-3xl mb-3 opacity-30"></i>
                                <span class="text-[10px] md:text-[11px] font-bold uppercase tracking-widest italic">Subjek Adalah Pemohon
                                    Sendiri</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Approval Roadmap Section -->
                <div class="mt-10 md:mt-16 space-y-6 md:space-y-8">
                    <div class="flex items-center gap-3 border-b border-slate-100 pb-3 md:pb-4">
                        <div class="h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                            <i class="fa-solid fa-route"></i>
                        </div>
                        <h3 class="text-xs md:text-sm font-bold text-slate-900 uppercase tracking-widest">Alur Persetujuan (Log
                            Monitoring)</h3>
                    </div>

                    <div class="space-y-4 md:space-y-6">
                        @forelse($letterRequest->approvals as $approval)
                            <div class="relative pl-8 md:pl-10 border-l-2 border-slate-100 pb-6 md:pb-8 last:pb-0 group">
                                <!-- Dot -->
                                <div
                                    class="absolute -left-1.5 top-0 h-3 w-3 rounded-full bg-white border-2 {{ $approval->status === 'approved' ? 'border-emerald-500' : 'border-rose-500' }} shadow-sm">
                                </div>

                                <div class="flex flex-col md:flex-row md:items-start justify-between gap-2 md:gap-4">
                                    <div class="space-y-1">
                                        <span
                                            class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest block">{{ $approval->approver?->role_name ?? 'Sistem' }}
                                            Approval</span>
                                        <h4 class="text-xs md:text-sm font-bold text-slate-900">
                                            {{ $approval->approver?->name ?? 'SISTEM DIGITAL' }}</h4>
                                        <div class="text-[9px] md:text-[10px] font-medium text-slate-400">
                                            {{ $approval->processed_at?->translatedFormat('d M Y, H:i') ?? '-' }}</div>
                                    </div>

                                    <div class="flex flex-col md:items-end gap-2">
                                        <span
                                            class="inline-flex px-2 md:px-2.5 py-0.5 md:py-1 w-fit {{ $approval->status === 'approved' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100' }} text-[8px] md:text-[9px] font-bold uppercase tracking-widest rounded border">
                                            {{ $approval->status === 'approved' ? 'Terverifikasi' : 'Ditolak' }}
                                        </span>
                                    </div>
                                </div>

                                @if($approval->notes)
                                    <div
                                        class="mt-3 md:mt-4 p-3 md:p-4 bg-slate-50 rounded-lg md:rounded-xl border border-slate-100 text-[10px] md:text-xs text-slate-600 italic font-medium relative italic">
                                        <i
                                            class="fa-solid fa-quote-left absolute -top-2 -left-2 h-5 w-5 md:h-6 md:w-6 bg-white rounded-full border border-slate-100 flex items-center justify-center text-[8px] md:text-[10px] text-slate-300"></i>
                                        "{{ $approval->notes }}"
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="py-10 md:py-12 text-center bg-slate-50 border border-dashed border-slate-200 rounded-xl md:rounded-2xl">
                                <i class="fa-solid fa-hourglass-start text-2xl md:text-3xl text-slate-300 mb-3 md:mb-4 animate-pulse"></i>
                                <p class="text-[10px] md:text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] italic">
                                    Menunggu proses verifikasi pertama oleh RT setempat...
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Footer Meta -->
            <div
                class="px-5 py-4 md:px-8 md:py-5 bg-slate-50 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-3 md:gap-4">
                <div class="text-[9px] md:text-[10px] font-mono text-slate-400">
                    LOG_TRACE: {{ $letterRequest->id }}-{{ $letterRequest->created_at->format('Ymd') }}-ADMIN
                </div>
                <div class="flex items-center gap-2 text-slate-400 text-[9px] md:text-[10px] font-bold uppercase tracking-widest">
                    <i class="fa-solid fa-shield-check"></i> Monitoring Mode Active
                </div>
            </div>
        </div>
    </div>
@endsection