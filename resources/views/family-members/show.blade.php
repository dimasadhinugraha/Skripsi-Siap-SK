@extends('layouts.app-tailwind')

@section('title', 'Detail : ' . $familyMember->name)

@section('content')
    <div class="max-w-7xl mx-auto pb-24">
        <!-- Premium Header with Overlapping Card -->
        <div
            class="relative h-64 sm:h-80 md:h-96 rounded-[3rem] bg-slate-900 shadow-2xl overflow-hidden mb-12 animate-in fade-in duration-700">
            <!-- Abstract Patterns -->
            <div class="absolute inset-0 opacity-20">
                <div
                    class="absolute top-0 right-0 w-96 h-96 bg-indigo-500 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/2">
                </div>
                <div
                    class="absolute bottom-0 left-0 w-80 h-80 bg-blue-600 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2">
                </div>
            </div>

            <div class="relative z-10 px-8 py-12 md:px-16 md:py-20 flex flex-col h-full justify-between">
                <div class="flex items-center justify-between">
                    <a href="{{ route('family-members.index') }}"
                        class="inline-flex items-center px-4 py-2 rounded-xl bg-white/10 backdrop-blur-md border border-white/10 text-white text-xs font-bold hover:bg-white/20 transition-all group">
                        <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Kembali
                        ke Daftar
                    </a>
                    <div class="flex space-x-2">
                        <span
                            class="px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/10 text-white text-[10px] font-black uppercase tracking-widest">FM-ID:
                            {{ str_pad($familyMember->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row items-end md:items-center justify-between gap-6">
                    <div class="flex items-center">
                        <div class="h-24 w-24 md:h-32 md:w-32 rounded-[2.5rem] bg-white p-1.5 shadow-2xl relative">
                            <div
                                class="h-full w-full rounded-[2.25rem] bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center text-white text-4xl md:text-5xl font-black">
                                {{ strtoupper(substr($familyMember->name, 0, 1)) }}
                            </div>
                            <div
                                class="absolute -bottom-2 -right-2 h-10 w-10 rounded-2xl bg-white shadow-xl flex items-center justify-center border-4 border-slate-900">
                                @php
                                    $statusIcons = [
                                        'pending' => 'fa-clock text-amber-500',
                                        'approved' => 'fa-circle-check text-emerald-500',
                                        'rejected' => 'fa-circle-xmark text-rose-500',
                                    ];
                                    $icon = $statusIcons[$familyMember->approval_status] ?? 'fa-circle-question';
                                @endphp
                                <i class="fa-solid {{ $icon }}"></i>
                            </div>
                        </div>
                        <div class="ml-6 md:ml-8">
                            <div class="flex items-center space-x-3 mb-2">
                                <h1 class="text-3xl md:text-5xl font-outfit font-black text-white tracking-tight">
                                    {{ $familyMember->name }}</h1>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <span
                                    class="inline-flex items-center px-4 py-1 rounded-full bg-white/10 border border-white/10 text-indigo-200 text-xs font-bold tracking-wide">
                                    <i class="fa-solid fa-users-viewfinder mr-2 opacity-50"></i>
                                    {{ $familyMember->relationship_label }}
                                </span>
                                <span
                                    class="inline-flex items-center px-4 py-1 rounded-full bg-white/10 border border-white/10 text-blue-200 text-xs font-bold tracking-wide">
                                    <i class="fa-solid fa-id-card mr-2 opacity-50"></i> NIK: {{ $familyMember->nik }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('transfer-requests.create', $familyMember) }}"
                            class="px-6 py-3 rounded-2xl bg-indigo-500 hover:bg-indigo-400 text-white text-xs font-black uppercase tracking-widest shadow-xl shadow-indigo-500/30 transition-all hover:scale-105 active:scale-95">
                            <i class="fa-solid fa-exchange-alt mr-2"></i> Ajukan Pindah
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 px-4 md:px-0">
            <!-- Main Biodata Column -->
            <div class="lg:col-span-2 space-y-8">
                <div
                    class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden divide-y divide-slate-50">
                    <div class="px-10 py-8 bg-slate-50/50">
                        <h3
                            class="text-lg font-outfit font-black text-slate-800 uppercase tracking-[0.1em] flex items-center">
                            <span
                                class="h-8 w-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white mr-4 shadow-lg shadow-indigo-100">
                                <i class="fa-solid fa-user-tag text-xs"></i>
                            </span>
                            Biodata Terintegrasi
                        </h3>
                    </div>

                    <div class="p-10">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                            @php
                                $biodataItems = [
                                    ['label' => 'Tempat, Tanggal Lahir', 'value' => $familyMember->place_of_birth . ', ' . \Carbon\Carbon::parse($familyMember->date_of_birth)->locale('id')->isoFormat('D MMMM YYYY'), 'icon' => 'fa-cake-candles'],
                                    ['label' => 'Jenis Kelamin', 'value' => $familyMember->gender === 'L' ? 'Laki-laki' : 'Perempuan', 'icon' => 'fa-venus-mars'],
                                    ['label' => 'Agama', 'value' => $familyMember->religion_label, 'icon' => 'fa-hand-holding-heart'],
                                    ['label' => 'Status Perkawinan', 'value' => $familyMember->marital_status_label, 'icon' => 'fa-ring'],
                                    ['label' => 'Pendidikan', 'value' => $familyMember->education_label ?? '-', 'icon' => 'fa-graduation-cap'],
                                    ['label' => 'Pekerjaan', 'value' => $familyMember->occupation ?? 'Tidak Bekerja', 'icon' => 'fa-briefcase'],
                                    ['label' => 'Kewarganegaraan', 'value' => $familyMember->nationality, 'icon' => 'fa-globe'],
                                    ['label' => 'NIK (Valid)', 'value' => $familyMember->nik, 'icon' => 'fa-address-card', 'font' => 'mono'],
                                ];
                            @endphp

                            @foreach($biodataItems as $item)
                                <div class="space-y-1.5 group">
                                    <label
                                        class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $item['label'] }}</label>
                                    <div class="flex items-center">
                                        <div
                                            class="h-5 w-5 rounded flex items-center justify-center text-slate-300 group-hover:text-indigo-500 transition-colors mr-3">
                                            <i class="fa-solid {{ $item['icon'] }} text-sm"></i>
                                        </div>
                                        <span
                                            class="text-sm font-bold text-slate-700 {{ isset($item['font']) && $item['font'] === 'mono' ? 'font-mono' : '' }}">{{ $item['value'] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($familyMember->father_name || $familyMember->mother_name)
                            <div class="mt-12 p-8 rounded-[2rem] bg-slate-50 border border-slate-100 group">
                                <h4
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center">
                                    <i class="fa-solid fa-users mr-2"></i> Orang Tua Kandung
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="flex items-center space-x-4">
                                        <div
                                            class="h-12 w-12 rounded-2xl bg-white flex items-center justify-center text-indigo-400 shadow-sm">
                                            <i class="fa-solid fa-mars text-xl"></i>
                                        </div>
                                        <div>
                                            <span
                                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest">Ayah</span>
                                            <span
                                                class="text-sm font-bold text-slate-700 group-hover:text-indigo-600 transition-colors">{{ $familyMember->father_name ?? '-' }}</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <div
                                            class="h-12 w-12 rounded-2xl bg-white flex items-center justify-center text-rose-400 shadow-sm">
                                            <i class="fa-solid fa-venus text-xl"></i>
                                        </div>
                                        <div>
                                            <span
                                                class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest">Ibu</span>
                                            <span
                                                class="text-sm font-bold text-slate-700 group-hover:text-rose-600 transition-colors">{{ $familyMember->mother_name ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if($familyMember->notes)
                        <div class="px-10 py-8 bg-indigo-50/20">
                            <h4 class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-3 flex items-center">
                                <i class="fa-solid fa-comment-dots mr-2"></i> Catatan Tambahan
                            </h4>
                            <p class="text-sm font-bold text-indigo-900/70 italic italic leading-relaxed">
                                "{{ $familyMember->notes }}"</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar Actions/Status Column -->
            <div class="space-y-8">
                <!-- Status Card -->
                <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-8">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8 flex items-center">
                        <i class="fa-solid fa-shield-halved mr-2 text-indigo-500"></i> Status Verifikasi
                    </h3>

                    @php
                        $statusStyles = [
                            'pending' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-100', 'label' => 'Menunggu Antrian', 'desc' => 'Admin sedang memeriksa kelengkapan data Anda.'],
                            'approved' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-100', 'label' => 'Terverifikasi', 'desc' => 'Data Anda telah disetujui dan aktif dalam sistem.'],
                            'rejected' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-100', 'label' => 'Data Ditolak', 'desc' => 'Ada ketidaksesuaian data yang perlu diperbaiki.'],
                        ];
                        $st = $statusStyles[$familyMember->approval_status] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-700', 'border' => 'border-slate-100', 'label' => 'Unknown', 'desc' => 'Status tidak dapat ditentukan.'];
                    @endphp

                    <div class="p-6 rounded-[2rem] {{ $st['bg'] }} {{ $st['border'] }} border-2 text-center mb-6">
                        <h4 class="text-sm font-black {{ $st['text'] }} uppercase tracking-widest mb-2">{{ $st['label'] }}
                        </h4>
                        <p class="text-[11px] font-bold text-slate-500 leading-relaxed">{{ $st['desc'] }}</p>
                    </div>

                    @if($familyMember->approval_status === 'rejected' && $familyMember->rejection_reason)
                        <div class="mb-6 p-5 rounded-2xl bg-rose-50 border border-rose-100">
                            <span class="block text-[9px] font-black text-rose-400 uppercase tracking-widest mb-1.5">Alasan
                                Penolakan</span>
                            <p class="text-xs font-bold text-rose-800 italic leading-relaxed">
                                "{{ $familyMember->rejection_reason }}"</p>
                        </div>
                    @endif

                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-xs">
                            <span class="font-bold text-slate-400">Terdaftar Pada</span>
                            <span class="font-black text-slate-700">{{ $familyMember->created_at->format('d M Y') }}</span>
                        </div>
                        @if($familyMember->approved_at)
                            <div class="flex justify-between items-center text-xs">
                                <span class="font-bold text-slate-400">Diproses Pada</span>
                                <span class="font-black text-slate-700">{{ $familyMember->approved_at->format('d M Y') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Documents View -->
                <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-8">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Berkas Terlampir</h3>

                    @if($familyMember->supporting_document)
                        <div
                            class="group relative rounded-3xl overflow-hidden aspect-[3/4] bg-slate-100 border-2 border-slate-50 flex items-center justify-center">
                            <i class="fa-solid fa-file-shield text-slate-300 text-5xl"></i>
                            <div
                                class="absolute inset-0 bg-indigo-900/80 backdrop-blur-sm opacity-0 group-hover:opacity-100 transition-all flex flex-col items-center justify-center p-8 text-center translate-y-4 group-hover:translate-y-0 duration-300">
                                <i class="fa-solid fa-file-pdf text-white text-3xl mb-4"></i>
                                <h5 class="text-white font-bold text-sm mb-2">Lihat Dokumen</h5>
                                <p class="text-indigo-200 text-[10px] font-bold mb-6">Pastikan data sesuai dengan yang diunggah
                                </p>
                                <a href="{{ secure_file_url($familyMember->supporting_document, 'family-document') }}"
                                    target="_blank"
                                    class="w-full py-3 bg-white text-indigo-900 rounded-xl text-xs font-black uppercase tracking-widest shadow-xl">
                                    Buka File
                                </a>
                            </div>
                        </div>
                    @else
                        <div
                            class="py-12 border-2 border-dashed border-slate-200 rounded-3xl flex flex-col items-center justify-center text-slate-300">
                            <i class="fa-solid fa-folder-open text-4xl mb-4 opacity-20"></i>
                            <p class="text-[10px] font-black uppercase tracking-widest">Tidak Ada Berkas</p>
                        </div>
                    @endif
                </div>

                <!-- Transfer Status if any -->
                @if($familyMember->hasPendingTransfer())
                    <div
                        class="bg-indigo-600 rounded-[2.5rem] shadow-xl shadow-indigo-200 p-8 text-white relative overflow-hidden group">
                        <div
                            class="absolute -right-4 -top-4 text-indigo-500 opacity-20 transform rotate-12 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-truck-ramp-box text-8xl"></i>
                        </div>
                        <div class="relative z-10">
                            <h4 class="text-xs font-black uppercase tracking-[0.2em] mb-4">Transfer Sedang Diproses</h4>
                            <p class="text-sm font-bold text-indigo-100 mb-6 leading-relaxed">Permohonan perpindahan alamat
                                sedang ditinjau oleh petugas administrasi.</p>
                            <a href="{{ route('transfer-requests.show', $familyMember->pendingTransfer) }}"
                                class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-lg hover:shadow-xl transition-all">
                                Cek Detail Transfer <i class="fa-solid fa-chevron-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Dangerous Actions -->
                <div class="bg-rose-50 rounded-[2.5rem] border border-rose-100 p-8">
                    <h3 class="text-[10px] font-black text-rose-500 uppercase tracking-[0.2em] mb-4 flex items-center">
                        <i class="fa-solid fa-bolt mr-2 text-rose-400"></i> Zone Bahaya
                    </h3>
                    <form action="{{ route('family-members.destroy', $familyMember) }}" method="POST"
                        onsubmit="return confirm('Hapus data anggota keluarga ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full py-4 text-rose-600 font-black text-xs uppercase tracking-widest rounded-2xl bg-white border border-rose-200 hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                            <i class="fa-solid fa-user-minus mr-2"></i> Hapus Data Permanen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection