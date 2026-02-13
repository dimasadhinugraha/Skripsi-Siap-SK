@extends('layouts.app-tailwind')

@section('title', 'Detail Pengajuan Perpindahan - Admin')

@section('content')
    <div class="max-w-4xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-8 md:mb-12 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <a href="{{ route('admin.transfer-requests.index') }}"
                        class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-widest hover:text-blue-600 transition-all">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Detail Perpindahan</h1>
            </div>
            <div class="flex items-center gap-3">
                @php
                    $statusConfig = [
                        'approved' => ['bg' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'label' => 'Selesai', 'icon' => 'fa-circle-check'],
                        'pending' => ['bg' => 'bg-amber-50 text-amber-600 border-amber-100', 'label' => 'Pending', 'icon' => 'fa-clock'],
                        'rejected' => ['bg' => 'bg-rose-50 text-rose-600 border-rose-100', 'label' => 'Ditolak', 'icon' => 'fa-circle-xmark'],
                    ];
                    $s = $statusConfig[$transferRequest->status] ?? ['bg' => 'bg-slate-50', 'label' => $transferRequest->status, 'icon' => 'fa-circle'];
                @endphp
                <div
                    class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 border rounded-xl {{ $s['bg'] }} text-[10px] md:text-xs font-bold uppercase tracking-widest shadow-sm">
                    <i class="fa-solid {{ $s['icon'] }}"></i>
                    {{ $s['label'] }}
                </div>
            </div>
        </div>

        @if (session('success'))
            <div
                class="mb-8 md:mb-10 p-4 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-3 text-emerald-800 text-xs md:text-sm font-bold shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-10">
            <!-- Main Content -->
            <div class="md:col-span-2 space-y-6 md:space-y-8">
                <!-- Member Card -->
                <section>
                    <h3 class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-4">Informasi Anggota</h3>
                    <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-6 shadow-sm overflow-hidden">
                        <div class="flex items-center gap-4 md:gap-5 mb-6">
                            <div
                                class="h-12 w-12 md:h-14 md:w-14 rounded-xl bg-slate-50 flex items-center justify-center text-slate-300 text-xl md:text-2xl font-bold overflow-hidden border border-slate-100">
                                {{ strtoupper(substr($transferRequest->familyMember->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="text-lg md:text-xl font-bold text-slate-900 leading-none mb-1">
                                    {{ $transferRequest->familyMember->name }}</h4>
                                <p class="text-[10px] md:text-xs font-mono text-slate-400 tracking-tight">NIK:
                                    {{ $transferRequest->familyMember->nik }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4 md:gap-6 pt-4 md:pt-6 border-t border-slate-50">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Hubungan</p>
                                <p class="text-xs md:text-sm font-bold text-slate-800">
                                    {{ $transferRequest->familyMember->relationship_label }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Umur /
                                    Gender</p>
                                <p class="text-xs md:text-sm font-bold text-slate-800">{{ $transferRequest->familyMember->age }} Th
                                    &bull; {{ $transferRequest->familyMember->gender }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Destination Card -->
                <section>
                    <h3 class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-4">Detail Tujuan
                        Perpindahan</h3>
                    <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-8 shadow-sm relative overflow-hidden group">
                        
                        <div class="relative space-y-6 md:space-y-8">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 md:mb-3">Alamat
                                    Lengkap Tujuan</p>
                                <p class="text-base md:text-lg font-medium text-slate-900 leading-relaxed">{{ $transferRequest->to_address }}</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                                @if($transferRequest->to_kk_number)
                                    <div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Nomor
                                            KK Baru</p>
                                        <p class="text-sm md:text-base font-bold font-mono text-slate-700">{{ $transferRequest->to_kk_number }}</p>
                                    </div>
                                @endif
                                @if($transferRequest->reason)
                                    <div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Alasan
                                        </p>
                                        <p class="text-xs md:text-sm font-bold text-slate-700">{{ $transferRequest->reason }}</p>
                                    </div>
                                @endif
                            </div>

                            @if($transferRequest->supporting_document)
                                <div class="pt-6 border-t border-slate-100">
                                    <a href="{{ secure_file_url($transferRequest->supporting_document, 'transfer-document') }}"
                                        target="_blank"
                                        class="inline-flex items-center gap-3 px-4 py-2.5 md:px-5 md:py-2.5 bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-xl text-[10px] md:text-xs font-bold uppercase tracking-widest transition-all">
                                        <i class="fa-solid fa-file-invoice text-sm md:text-base"></i> Lihat Dokumen Pendukung
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                @if($transferRequest->status === 'rejected' && $transferRequest->rejection_reason)
                    <section>
                        <div class="p-6 bg-rose-50 border border-rose-100 rounded-xl">
                            <h4 class="text-[10px] font-bold text-rose-600 uppercase tracking-widest mb-3">Catatan Penolakan</h4>
                            <p class="text-xs md:text-sm font-medium text-rose-800 leading-relaxed">
                                {{ $transferRequest->rejection_reason }}</p>
                        </div>
                    </section>
                @endif
            </div>

            <!-- Right Column / Actions -->
            <div class="space-y-6">
                <!-- Requester -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-6 shadow-sm">
                    <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Diajukan Oleh</h4>
                    <div class="flex items-center gap-4 mb-4">
                        <div
                            class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 text-sm overflow-hidden border border-slate-100">
                            @if($transferRequest->requester->profile_photo)
                                <img src="{{ secure_file_url($transferRequest->requester->profile_photo, 'profile-photo') }}"
                                    class="h-full w-full object-cover">
                            @else
                                <i class="fa-solid fa-user"></i>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs md:text-sm font-bold text-slate-900 truncate">{{ $transferRequest->requester->name }}</p>
                            <p class="text-[10px] font-medium text-slate-500 truncate">
                                {{ $transferRequest->requester->email }}</p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-slate-50 flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tgl Masuk</span>
                        <span
                            class="text-[10px] md:text-xs font-bold text-slate-800">{{ $transferRequest->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <!-- Actions -->
                @if($transferRequest->status === 'pending')
                    <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-6 shadow-sm space-y-4"
                        x-data="{ rejecting: false }">
                        <h4 class="text-[10px] font-bold text-slate-900 uppercase tracking-widest text-center">Panel Otoritas
                        </h4>

                        <div x-show="!rejecting" class="space-y-3">
                            <form action="{{ route('admin.transfer-requests.approve', $transferRequest) }}" method="POST"
                                onsubmit="return confirm('Konfirmasi persetujuan perpindahan?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10px] md:text-xs uppercase tracking-widest rounded-xl transition-all shadow-sm active:scale-95">
                                    Setujui Perpindahan
                                </button>
                            </form>
                            <button @click="rejecting = true"
                                class="w-full py-3 bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-[10px] md:text-xs uppercase tracking-widest rounded-xl transition-all active:scale-95">
                                Tolak Pengajuan
                            </button>
                        </div>

                        <div x-show="rejecting" class="space-y-4 pt-2">
                            <form action="{{ route('admin.transfer-requests.reject', $transferRequest) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <textarea name="rejection_reason"
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition-all outline-none min-h-[100px]"
                                    placeholder="Alasan penolakan..."></textarea>
                                <div class="flex gap-2">
                                    <button type="submit"
                                        class="flex-1 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-[10px] uppercase tracking-widest rounded-lg transition-colors">Konfirmasi
                                        Tolak</button>
                                    <button type="button" @click="rejecting = false"
                                        class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold text-[10px] uppercase tracking-widest rounded-lg transition-colors">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection