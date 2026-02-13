@extends('layouts.app-tailwind')

@section('title', 'Detail Pengajuan - ' . $letterRequest->request_number)

@section('content')
    <div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-10 border-b border-slate-200 mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Detail Pengajuan Surat</h1>
                <p class="text-slate-500 mt-1 uppercase tracking-widest text-xs font-bold">Nomor:
                    #{{ $letterRequest->request_number }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('letter-requests.index') }}"
                    class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-700 font-semibold rounded-lg text-sm hover:bg-slate-50 transition-all shadow-sm">
                    <i class="fa-solid fa-arrow-left mr-2 text-slate-400"></i> Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Main Content -->
            <div class="lg:col-span-8 space-y-8">

                <!-- Simple Status Card -->
                <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Status Saat Ini</h3>
                        @php
                            $st = [
                                'approved_final' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-100'],
                                'pending_rt' => ['label' => 'Menunggu Verifikasi RT', 'class' => 'bg-amber-50 text-amber-700 border-amber-100'],
                                'pending_rw' => ['label' => 'Menunggu Verifikasi RW', 'class' => 'bg-blue-50 text-blue-700 border-blue-100'],
                                'rejected' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-100'],
                            ][$letterRequest->status] ?? ['label' => $letterRequest->status, 'class' => 'bg-slate-50 text-slate-700'];
                        @endphp
                        <span class="px-3 py-1 rounded-full border text-xs font-bold {{ $st['class'] }}">
                            {{ $st['label'] }}
                        </span>
                    </div>

                    @if($letterRequest->isRejected())
                        <div class="p-4 bg-rose-50 border border-rose-100 rounded-lg flex items-start gap-3">
                            <i class="fa-solid fa-circle-exclamation text-rose-500 mt-1"></i>
                            <div>
                                <p class="text-[11px] font-bold text-rose-900 uppercase tracking-wider mb-1">Alasan Penolakan
                                </p>
                                <p class="text-sm text-rose-800 font-medium">
                                    "{{ $letterRequest->rejection_reason ?? 'Mohon perbaiki data yang diajukan.' }}"</p>
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-slate-500 leading-relaxed">
                            Pengajuan Anda sedang dalam tahap koordinasi dengan perangkat desa terkait untuk proses verifikasi
                            data.
                        </p>
                    @endif
                </div>

                <!-- Info Block: Berkas Fisik -->
                @if(!$letterRequest->isRejected())
                <div class="bg-white rounded-xl border border-slate-200 p-6 md:p-8 flex flex-col md:flex-row items-start gap-6 shadow-sm mb-8">
                    <div class="h-12 w-12 rounded-full bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-800 flex-shrink-0">
                        <i class="fa-solid fa-building-user text-lg"></i>
                    </div>
                    
                    <div class="flex-1">
                        <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-2">Proses Verifikasi Fisik</h4>
                        <p class="text-sm text-slate-500 leading-relaxed mb-6 max-w-2xl">
                            Untuk keamanan data, mohon kunjungi kantor desa untuk memvalidasi permohonan ini sebelum surat diterbitkan.
                        </p>
                        
                        <div class="flex flex-wrap gap-3">
                            <div class="inline-flex items-center px-4 py-2 bg-slate-50 rounded-lg border border-slate-100 text-xs font-bold text-slate-600">
                                <i class="fa-solid fa-check text-indigo-500 mr-2"></i> Bawa KTP & KK Asli
                            </div>
                            <div class="inline-flex items-center px-4 py-2 bg-slate-50 rounded-lg border border-slate-100 text-xs font-bold text-slate-600">
                                <i class="fa-solid fa-check text-indigo-500 mr-2"></i> Dokumen Pendukung
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Info Table -->
                <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <div class="px-8 py-4 bg-slate-50 border-b border-slate-200">
                        <h3 class="text-xs font-bold text-slate-700 uppercase tracking-widest">Informasi Dokumen</h3>
                    </div>
                    <div class="divide-y divide-slate-100">
                        <div class="px-8 py-4 grid grid-cols-3 gap-4">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Jenis Surat</span>
                            <span
                                class="col-span-2 text-sm font-bold text-slate-900">{{ $letterRequest->letterType->name }}</span>
                        </div>
                        <div class="px-8 py-4 grid grid-cols-3 gap-4">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pemohon</span>
                            <span
                                class="col-span-2 text-sm font-bold text-slate-900">{{ $letterRequest->subject_name }}</span>
                        </div>
                        <div class="px-8 py-4 grid grid-cols-3 gap-4">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tgl Pengajuan</span>
                            <span
                                class="col-span-2 text-sm font-bold text-slate-900">{{ $letterRequest->created_at->translatedFormat('d F Y') }}</span>
                        </div>

                        @if($letterRequest->form_data)
                            @foreach($letterRequest->form_data as $key => $value)
                                <div class="px-8 py-4 grid grid-cols-3 gap-4">
                                    <span
                                        class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                                    <span class="col-span-2 text-sm font-bold text-slate-900">{{ $value }}</span>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Simple Logs -->
                @if($letterRequest->approvals->count() > 0)
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-widest px-2">Catatan Verifikasi</h4>
                        @foreach($letterRequest->approvals as $approval)
                            <div class="p-5 bg-white border border-slate-200 rounded-xl shadow-sm flex items-start gap-4">
                                <div class="h-8 w-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-300">
                                    <i class="fa-solid fa-check-circle"></i>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <p class="text-xs font-bold text-slate-900">{{ $approval->approver->name }} <span
                                                class="text-slate-400 font-medium">({{ strtoupper($approval->approval_level) }})</span>
                                        </p>
                                        <p class="text-[10px] text-slate-400 font-medium">
                                            {{ $approval->processed_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <p class="text-sm text-slate-600 font-medium italic">"{{ $approval->notes ?? 'Data sesuai.' }}"
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Sidebar Actions -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Action Card -->
                <div class="bg-slate-900 rounded-xl p-8 text-white shadow-lg">
                    <h3 class="text-lg font-bold mb-6">Berkas Digital</h3>

                    @if($letterRequest->isApproved())
                        <div class="mb-8 p-4 bg-emerald-600/20 border border-emerald-500/30 rounded-lg">
                            <p class="text-xs font-bold text-emerald-400 uppercase tracking-widest mb-1">Dokumen Siap</p>
                            <p class="text-sm opacity-80 leading-relaxed">Surat Anda telah disahkan secara resmi oleh Desa.</p>
                        </div>
                        
                        @php
                            // Generate temporary signed URL valid for 2 minutes for mobile app
                            $signedUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
                                'letter-requests.download-signed', now()->addMinutes(2), ['letterRequest' => $letterRequest]
                            );
                        @endphp
                        
                        <button onclick="handleDownload(event, '{{ route('letter-requests.download', $letterRequest) }}', '{{ $signedUrl }}')"
                            class="w-full py-4 bg-white text-slate-900 rounded-lg font-bold text-sm uppercase tracking-wider flex items-center justify-center gap-2 hover:bg-slate-100 transition-all cursor-pointer">
                            <i class="fa-solid fa-file-pdf text-rose-600"></i> Unduh Surat (PDF)
                        </button>

                        <script>
                            function handleDownload(e, normalUrl, signedUrl) {
                                e.preventDefault();
                                
                                // Detect if running in Android WebView/Capacitor
                                // We check userAgent or window.Capacitor
                                const isAndroidApp = window.Capacitor !== undefined;
                                
                                if (isAndroidApp) {
                                    // Open in system browser using the public signed URL
                                    // This bypasses cookie issues since the external browser doesn't share the WebView session
                                    // '_system' target forces external application (Browser/PDF Viewer)
                                    window.open(signedUrl, '_system');
                                } else {
                                    // Normal web behavior (Desktop/Mobile Web)
                                    window.location.href = normalUrl;
                                }
                            }
                        </script>
                    @elseif($letterRequest->isRejected())
                        <div class="mb-8 p-4 bg-rose-600/20 border border-rose-500/30 rounded-lg">
                            <p class="text-xs font-bold text-rose-400 uppercase tracking-widest mb-1">Status: Ditolak</p>
                            <p class="text-sm opacity-80 leading-relaxed">Pengajuan Anda tidak dapat diproses lebih lanjut.</p>
                        </div>
                        <a href="{{ route('letter-requests.create') }}"
                            class="w-full py-4 bg-white/10 text-white rounded-lg font-bold text-sm uppercase tracking-wider flex items-center justify-center transition-all border border-white/10 hover:bg-white/20">
                            Ajukan Baru
                        </a>
                    @else
                        <div class="mb-8 border-l-2 border-amber-500 pl-4">
                            <p class="text-xs font-bold text-amber-500 uppercase tracking-widest mb-1">Dalam Proses</p>
                            <p class="text-sm text-slate-300 leading-relaxed font-medium">Petugas sedang melakukan pemeriksaan
                                berkas. Mohon tunggu 1-2 hari kerja.</p>
                        </div>
                        <a href="{{ route('chat.index') }}"
                            class="w-full py-3 bg-white/5 text-white text-xs font-bold uppercase tracking-widest text-center block rounded-lg border border-white/10 hover:bg-white/15 transition-all">
                            Hubungi Admin
                        </a>
                    @endif
                </div>

                <!-- Support Card -->
                <div class="p-6 bg-slate-50 rounded-xl border border-slate-200">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-4">Informasi Tambahan</p>
                    <div class="space-y-4 text-sm">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-question text-slate-300 mt-1"></i>
                            <a href="/faq"
                                class="font-semibold text-slate-600 hover:text-blue-600 transition-colors">Panduan Pengajuan
                                Surat</a>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-shield-halved text-slate-300 mt-1"></i>
                            <span class="font-semibold text-slate-600 text-xs">Dokumen ini dilengkapi tanda tangan
                                elektronik resmi Desa Ciasmara.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection