@extends('layouts.app-tailwind')

@section('title', 'Detail : ' . $transferRequest->familyMember->name)

@section('content')
    <div class="max-w-6xl mx-auto pb-20 px-4 md:px-0">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                <li><a href="{{ route('transfer-requests.index') }}" class="hover:text-indigo-600 transition-colors">Semua
                        Pengajuan</a></li>
                <i class="fa-solid fa-chevron-right text-[8px] opacity-30"></i>
                <li class="text-indigo-500">Detail Pindah</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Left: Status & Timeline -->
            <div class="lg:col-span-1 space-y-8">
                <!-- Status Card -->
                @php
                    $statusColors = [
                        'pending' => ['color' => 'amber', 'label' => 'Antrian Verifikasi', 'icon' => 'fa-clock'],
                        'approved' => ['color' => 'emerald', 'label' => 'Selesai / Disetujui', 'icon' => 'fa-circle-check'],
                        'rejected' => ['color' => 'rose', 'label' => 'Pengajuan Ditolak', 'icon' => 'fa-circle-xmark'],
                    ];
                    $sc = $statusColors[$transferRequest->status] ?? ['color' => 'slate', 'label' => 'Unknown', 'icon' => 'fa-circle-question'];
                @endphp
                <div
                    class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-10 overflow-hidden relative">
                    <div
                        class="absolute top-0 right-0 h-32 w-32 bg-{{ $sc['color'] }}-500/5 blur-3xl -mr-16 -mt-16 rounded-full">
                    </div>

                    <div class="relative z-10 text-center">
                        <div
                            class="h-20 w-20 rounded-[2rem] bg-{{ $sc['color'] }}-50 border-4 border-white shadow-xl mx-auto flex items-center justify-center text-{{ $sc['color'] }}-500 mb-6">
                            <i class="fa-solid {{ $sc['icon'] }} text-3xl"></i>
                        </div>
                        <span class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Status
                            Saat Ini</span>
                        <h2 class="text-2xl font-outfit font-black text-slate-900 tracking-tight mb-2">{{ $sc['label'] }}
                        </h2>
                        <p class="text-xs font-bold text-slate-500 leading-relaxed px-4">
                            Permohonan ini diajukan pada {{ $transferRequest->created_at->format('d M Y') }}.
                        </p>
                    </div>

                    <div class="mt-12 space-y-6 relative">
                        <!-- Vertical Line -->
                        <div class="absolute left-[11px] top-2 bottom-2 w-0.5 bg-slate-100"></div>

                        <!-- Step 1 -->
                        <div class="relative flex items-center group">
                            <div class="h-6 w-6 rounded-full bg-indigo-500 border-4 border-white shadow-sm z-10"></div>
                            <div class="ml-6">
                                <h4 class="text-[10px] font-black text-slate-900 uppercase tracking-widest leading-none">
                                    Pengajuan Masuk</h4>
                                <p class="text-[10px] font-bold text-slate-400 mt-1">
                                    {{ $transferRequest->created_at->format('H:i') }} WIB</p>
                            </div>
                        </div>

                        <!-- Step 2 (Flexible) -->
                        @if($transferRequest->status === 'pending')
                            <div class="relative flex items-center group">
                                <div
                                    class="h-6 w-6 rounded-full bg-slate-100 border-4 border-white shadow-sm z-10 animate-pulse">
                                </div>
                                <div class="ml-6">
                                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">
                                        Verifikasi Berkas</h4>
                                    <p class="text-[10px] font-bold text-slate-300 mt-1">Dalam proses antrian...</p>
                                </div>
                            </div>
                        @else
                            <div class="relative flex items-center group">
                                <div
                                    class="h-6 w-6 rounded-full bg-{{ $sc['color'] }}-500 border-4 border-white shadow-sm z-10">
                                </div>
                                <div class="ml-6">
                                    <h4 class="text-[10px] font-black text-slate-900 uppercase tracking-widest leading-none">
                                        Keputusan Admin</h4>
                                    <p class="text-[10px] font-bold text-{{ $sc['color'] }}-500 mt-1">Telah diputuskan</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Action Info -->
                <div
                    class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden group shadow-2xl shadow-indigo-200/20">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/20 to-transparent"></div>
                    <div class="relative z-10">
                        <h3
                            class="text-[10px] font-black uppercase tracking-[0.2em] mb-4 text-indigo-400 flex items-center">
                            <i class="fa-solid fa-circle-info mr-2"></i> Perlu Bantuan?
                        </h3>
                        <p class="text-xs font-bold text-slate-300 leading-relaxed mb-8">
                            Jika Anda merasa ada kesalahan dalam pengajuan atau verifikasi terlalu lama, silakan hubungi
                            admin via chat.
                        </p>
                        <a href="{{ route('chat.index') }}"
                            class="w-full py-3.5 bg-white text-slate-900 rounded-2xl text-[10px] font-black uppercase tracking-widest text-center block hover:bg-indigo-50 transition-colors">
                            Hubungi Petugas Desa
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right: Content Details -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                    <!-- Header Strip -->
                    <div class="px-12 py-10 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center">
                            <div
                                class="h-16 w-16 rounded-[1.5rem] bg-indigo-600 flex flex-shrink-0 items-center justify-center text-white text-2xl font-black shadow-lg shadow-indigo-100">
                                {{ strtoupper(substr($transferRequest->familyMember->name, 0, 1)) }}
                            </div>
                            <div class="ml-8">
                                <h3 class="text-xl font-outfit font-black text-slate-900 tracking-tight">
                                    {{ $transferRequest->familyMember->name }}</h3>
                                <div class="flex items-center mt-1 space-x-3">
                                    <span
                                        class="text-[11px] font-black px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-500 uppercase tracking-widest">{{ $transferRequest->familyMember->relationship_label }}</span>
                                    <span
                                        class="text-[11px] font-black text-indigo-500 font-mono tracking-wider">{{ $transferRequest->familyMember->nik }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-12 md:p-14 space-y-12">
                        <!-- Section: Tujuan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                            <div class="space-y-4">
                                <h4
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                                    <i class="fa-solid fa-map-location-dot mr-2 text-rose-500"></i> Alamat Tujuan
                                </h4>
                                <div class="p-6 rounded-[2rem] bg-slate-50 border border-slate-100">
                                    <p class="text-sm font-bold text-slate-700 leading-relaxed">
                                        {{ $transferRequest->to_address }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-8">
                                <div class="space-y-4">
                                    <h4
                                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                                        <i class="fa-solid fa-users-rectangle mr-2 text-blue-500"></i> KK Tujuan
                                    </h4>
                                    <div
                                        class="p-6 rounded-[2rem] bg-slate-50 border border-slate-100 font-mono text-sm font-black text-slate-700 tracking-widest">
                                        {{ $transferRequest->to_kk_number ?? 'Membentuk KK Baru / Tidak Ada' }}
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <h4
                                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                                        <i class="fa-solid fa-quote-left mr-2 text-indigo-500"></i> Alasan
                                    </h4>
                                    <p class="text-xs font-bold text-slate-500 italic leading-relaxed">
                                        "{{ $transferRequest->reason ?? 'Tidak mencantumkan alasan khusus.' }}"
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Notification Area if Rejected -->
                        @if($transferRequest->status === 'rejected' && $transferRequest->rejection_reason)
                            <div class="p-8 rounded-[2.5rem] bg-rose-50 border-2 border-rose-100 relative overflow-hidden">
                                <div class="absolute top-0 right-0 h-32 w-32 bg-rose-500/5 blur-3xl -mr-16 -mt-16 rounded-full">
                                </div>
                                <div class="relative z-10 flex items-start">
                                    <div
                                        class="h-10 w-10 rounded-xl bg-rose-600 flex flex-shrink-0 items-center justify-center text-white mr-6 shadow-xl shadow-rose-200">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-black text-rose-900 uppercase tracking-widest mb-2">Penolakan
                                            dari Admin</h4>
                                        <p class="text-sm font-bold text-rose-800 leading-relaxed">
                                            {{ $transferRequest->rejection_reason }}
                                        </p>
                                        <hr class="my-4 border-rose-200">
                                        <p class="text-[10px] font-bold text-rose-700/60 uppercase tracking-widest group">
                                            Silakan ajukan permohonan baru dengan memperbaiki catatan di atas.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Documents -->
                        <div class="space-y-6">
                            <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                                <i class="fa-solid fa-file-shield mr-2 text-emerald-500"></i> Berkas Lampiran Pendukung
                            </h4>

                            @if($transferRequest->supporting_document)
                                <div
                                    class="group flex items-center justify-between p-4 pl-8 bg-slate-50 border-2 border-slate-50 rounded-3xl hover:border-indigo-100 hover:bg-white transition-all shadow-sm">
                                    <div class="flex items-center">
                                        <div
                                            class="h-12 w-12 rounded-2xl bg-white flex items-center justify-center text-rose-500 shadow-sm group-hover:bg-rose-500 group-hover:text-white transition-all duration-300">
                                            <i class="fa-solid fa-file-pdf text-xl"></i>
                                        </div>
                                        <div class="ml-6">
                                            <p class="text-xs font-black text-slate-800 uppercase tracking-widest">Surat
                                                Pendukung Pindah</p>
                                            <p class="text-[10px] font-bold text-slate-400 mt-0.5">Berkas telah terunggah dalam
                                                sistem desa</p>
                                        </div>
                                    </div>
                                    <a href="{{ secure_file_url($transferRequest->supporting_document, 'transfer-document') }}"
                                        target="_blank"
                                        class="px-8 py-3.5 bg-slate-900 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 shadow-xl transition-all">
                                        Buka File PDF
                                    </a>
                                </div>
                            @else
                                <div
                                    class="py-12 border-2 border-dashed border-slate-100 rounded-[2.5rem] flex flex-col items-center justify-center text-slate-300">
                                    <i class="fa-solid fa-file-circle-xmark text-5xl mb-4 opacity-10"></i>
                                    <p class="text-[10px] font-black uppercase tracking-widest">Tidak Ada Dokumen Pendukung</p>
                                    <p class="text-[9px] font-bold text-slate-400 mt-1 max-w-[200px] text-center">Permohonan
                                        diajukan tanpa melampirkan berkas scan.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer Stats -->
                    @if($transferRequest->approved_at)
                        <div class="px-12 py-8 bg-slate-50/50 border-t border-slate-100 rounded-b-[3rem] flex flex-wrap gap-8">
                            <div>
                                <span
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Diproses
                                    Oleh</span>
                                <div class="flex items-center space-x-2">
                                    <div
                                        class="h-6 w-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-black text-slate-500">
                                        {{ strtoupper(substr($transferRequest->approver->name ?? 'A', 0, 1)) }}
                                    </div>
                                    <span
                                        class="text-xs font-black text-slate-700">{{ $transferRequest->approver->name ?? 'Administrator' }}</span>
                                </div>
                            </div>
                            <div>
                                <span class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Waktu
                                    Verifikasi</span>
                                <span
                                    class="text-xs font-black text-slate-700">{{ $transferRequest->approved_at->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Profile Link -->
                <a href="{{ route('family-members.show', $transferRequest->familyMember) }}"
                    class="group flex items-center justify-center p-8 bg-blue-50 border border-blue-100 rounded-[2.5rem] hover:bg-blue-100 transition-all">
                    <div class="flex flex-col items-center">
                        <div
                            class="h-10 w-10 bg-white rounded-full flex items-center justify-center text-blue-500 mb-2 shadow-sm group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>
                        <span class="text-xs font-black text-blue-800 uppercase tracking-widest">Kelola Profil Anggota
                            Keluarga Ini</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
@endsection