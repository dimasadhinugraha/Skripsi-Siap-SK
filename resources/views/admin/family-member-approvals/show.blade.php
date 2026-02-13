@extends('layouts.app-tailwind')

@section('title', 'Detail Review Anggota Keluarga - SIAP SK')

@section('content')
    <div class="max-w-6xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-6 md:mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div>
                <nav aria-label="Breadcrumb" class="mb-2">
                    <ol class="inline-flex items-center space-x-2 text-[10px] md:text-xs text-slate-500">
                        <li><a href="{{ route('admin.family-member-approvals.index') }}" class="hover:text-indigo-600 transition-colors">Manajemen Domisili</a></li>
                        <li class="flex items-center">
                            <i class="fa-solid fa-chevron-right text-[8px] md:text-[10px] mx-2 text-slate-400"></i>
                            <span class="text-indigo-600 font-medium">Review Anggota</span>
                        </li>
                    </ol>
                </nav>
                <div class="flex items-center gap-2 md:gap-4 flex-wrap">
                    <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">{{ $familyMember->name }}</h1>
                    @if($familyMember->approval_status === 'pending')
                        <span class="px-2 md:px-3 py-0.5 md:py-1 rounded-full text-[10px] md:text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                            Menunggu Review
                        </span>
                    @elseif($familyMember->approval_status === 'approved')
                        <span class="px-2 md:px-3 py-0.5 md:py-1 rounded-full text-[10px] md:text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                            Disetujui
                        </span>
                    @else
                        <span class="px-2 md:px-3 py-0.5 md:py-1 rounded-full text-[10px] md:text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200">
                            Ditolak
                        </span>
                    @endif
                </div>
                <div class="flex items-center gap-2 md:gap-3 mt-1 md:mt-2 text-xs md:text-sm text-slate-500 font-medium">
                     <span>NIK: {{ $familyMember->nik }}</span>
                     <span class="text-slate-300">•</span>
                     <span>Diajukan: {{ $familyMember->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                </div>
            </div>

            <a href="{{ route('admin.family-member-approvals.index') }}"
                class="inline-flex items-center justify-center px-4 py-2 md:px-5 md:py-2.5 bg-white border border-slate-200 text-slate-700 font-semibold rounded-lg text-xs md:text-sm hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 md:mb-10 p-3 md:p-4 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 mr-2 md:mr-3 text-base md:text-lg"></i>
                <p class="text-xs md:text-sm font-medium text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 md:gap-8">
            <!-- Left Column: Data -->
            <div class="lg:col-span-8 space-y-4 md:space-y-8">
                
                <!-- Quick Stats -->
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-y md:divide-y-0 divide-slate-100">
                        <div class="p-4 md:p-5 text-center">
                            <span class="block text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Hubungan</span>
                            <span class="text-xs md:text-sm font-bold text-slate-900">{{ $familyMember->relationship_label }}</span>
                        </div>
                        <div class="p-4 md:p-5 text-center">
                            <span class="block text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Gender</span>
                            <span class="text-xs md:text-sm font-bold text-slate-900">{{ $familyMember->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        </div>
                        <div class="p-4 md:p-5 text-center">
                            <span class="block text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Tanggal Lahir</span>
                            <span class="text-xs md:text-sm font-bold text-slate-900">{{ $familyMember->date_of_birth->format('d/m/Y') }}</span>
                        </div>
                         <div class="p-4 md:p-5 text-center">
                            <span class="block text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Agama</span>
                            <span class="text-xs md:text-sm font-bold text-slate-900">{{ $familyMember->religion }}</span>
                        </div>
                    </div>
                </div>

                <!-- Info Table -->
                <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                     <div class="px-4 py-3 md:px-6 md:py-4 bg-slate-50/50 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-id-card text-indigo-500 text-sm md:text-base"></i>
                        <h3 class="text-xs md:text-sm font-bold text-slate-800">Detail Biometrik & Sipil</h3>
                    </div>
                    <div class="divide-y divide-slate-50">
                        <div class="px-4 py-3 md:px-6 md:py-4 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-4 hover:bg-slate-50/30 transition-colors">
                            <span class="text-[10px] md:text-xs font-semibold text-slate-500">Tempat Lahir</span>
                            <span class="md:col-span-2 text-xs md:text-sm font-medium text-slate-900">{{ $familyMember->place_of_birth }}</span>
                        </div>
                        <div class="px-4 py-3 md:px-6 md:py-4 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-4 hover:bg-slate-50/30 transition-colors">
                            <span class="text-[10px] md:text-xs font-semibold text-slate-500">Status Perkawinan</span>
                            <span class="md:col-span-2 text-xs md:text-sm font-medium text-slate-900">{{ $familyMember->marital_status }}</span>
                        </div>
                        <div class="px-4 py-3 md:px-6 md:py-4 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-4 hover:bg-slate-50/30 transition-colors">
                            <span class="text-[10px] md:text-xs font-semibold text-slate-500">Pekerjaan</span>
                            <span class="md:col-span-2 text-xs md:text-sm font-medium text-slate-900">{{ $familyMember->occupation ?? 'BELUM/TIDAK BEKERJA' }}</span>
                        </div>
                        <div class="px-4 py-3 md:px-6 md:py-4 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-4 hover:bg-slate-50/30 transition-colors">
                            <span class="text-[10px] md:text-xs font-semibold text-slate-500">Pendidikan Terakhir</span>
                            <span class="md:col-span-2 text-xs md:text-sm font-medium text-slate-900">{{ $familyMember->education ?? '-' }}</span>
                        </div>
                         <div class="px-4 py-3 md:px-6 md:py-4 grid grid-cols-1 md:grid-cols-3 gap-1 md:gap-4 hover:bg-slate-50/30 transition-colors">
                            <span class="text-[10px] md:text-xs font-semibold text-slate-500">Kewarganegaraan</span>
                            <span class="md:col-span-2 text-xs md:text-sm font-medium text-slate-900">{{ $familyMember->nationality }}</span>
                        </div>
                    </div>
                </div>

                @if($familyMember->notes)
                    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 md:p-6">
                        <h4 class="text-[10px] md:text-xs font-bold text-indigo-700 uppercase tracking-wide mb-1 md:mb-2">Catatan Tambahan</h4>
                        <p class="text-xs md:text-sm text-indigo-800 leading-relaxed italic">"{{ $familyMember->notes }}"</p>
                    </div>
                @endif
            </div>

            <!-- Right Column -->
            <div class="lg:col-span-4 space-y-4 md:space-y-8">
                <!-- Action Panel -->
                @if($familyMember->approval_status === 'pending')
                    <div class="bg-white border border-slate-200 rounded-xl shadow-lg overflow-hidden sticky top-8">
                        <div class="p-4 md:p-6 bg-indigo-600">
                             <h3 class="text-xs md:text-sm font-bold text-white uppercase tracking-wider">Aksi Admin</h3>
                        </div>
                        <div class="p-4 md:p-6 space-y-4 md:space-y-6">
                            <form action="{{ route('admin.family-member-approvals.approve', $familyMember) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    onclick="return confirm('Konfirmasi: Anggota keluarga sudah sesuai dengan data kependudukan fisik?')"
                                    class="w-full py-2.5 md:py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-xs md:text-sm shadow-sm transition-all flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-check-circle"></i>
                                    Setujui Pengajuan
                                </button>
                                <p class="text-[10px] text-slate-500 mt-2 text-center">Data akan diverifikasi dan masuk database resmi.</p>
                            </form>

                            <div class="pt-4 md:pt-6 border-t border-slate-100">
                                <form action="{{ route('admin.family-member-approvals.reject', $familyMember) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <label class="block text-[10px] md:text-xs font-semibold text-slate-700 mb-1.5 md:mb-2">Alasan Penolakan <span class="text-rose-500">*</span></label>
                                    <textarea name="rejection_reason" rows="3" required
                                        class="w-full rounded-lg border-slate-300 text-xs md:text-sm focus:ring-indigo-500 focus:border-indigo-500 mb-3"
                                        placeholder="Berikan alasan yang jelas..."></textarea>
                                    <button type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin MENOLAK pengajuan ini?')"
                                        class="w-full py-2.5 md:py-3 bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 rounded-lg font-bold text-xs md:text-sm transition-all flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-ban"></i>
                                        Tolak Pengajuan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Requester Info -->
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-4 py-3 md:px-6 md:py-4 border-b border-slate-100 bg-slate-50/50">
                        <h4 class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider">Info Kepala Keluarga</h4>
                    </div>
                    <div class="p-4 md:p-6">
                        @if($familyMember->user)
                            <div class="flex items-center gap-3 md:gap-4 mb-3 md:mb-4">
                                <div class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold border border-slate-200 text-xs md:text-sm">
                                    {{ strtoupper(substr($familyMember->user->name, 0, 1)) }}
                                </div>
                                <div class="overflow-hidden">
                                    <h5 class="text-xs md:text-sm font-bold text-slate-900 truncate">{{ $familyMember->user->name }}</h5>
                                    <p class="text-[10px] md:text-xs text-slate-500">NIK: {{ $familyMember->user->nik }}</p>
                                </div>
                            </div>
                            @if($familyMember->user->hasVerifiedEmail())
                                <div class="inline-flex items-center px-1.5 md:px-2 py-0.5 md:py-1 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded">
                                    <i class="fa-solid fa-check-circle mr-1"></i> Email Terverifikasi
                                </div>
                            @else
                                <div class="inline-flex items-center px-1.5 md:px-2 py-0.5 md:py-1 bg-rose-50 text-rose-700 text-[10px] font-bold rounded">
                                    <i class="fa-solid fa-times-circle mr-1"></i> Email Belum Verifikasi
                                </div>
                            @endif
                        @else
                             <p class="text-xs md:text-sm text-slate-500 italic">Data user tidak ditemukan.</p>
                        @endif
                    </div>
                </div>

                <!-- Document -->
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-4 py-3 md:px-6 md:py-4 border-b border-slate-100 bg-slate-50/50">
                         <h4 class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider">Dokumen Pendukung</h4>
                    </div>
                    <div class="p-4 md:p-6">
                        @if($familyMember->supporting_document)
                            <div class="flex items-center gap-2 md:gap-3 p-2 md:p-3 bg-slate-50 rounded-lg border border-slate-200 mb-3 md:mb-4">
                                <div class="h-8 w-8 md:h-10 md:w-10 bg-white rounded flex items-center justify-center text-rose-500 shadow-sm border border-slate-100">
                                    <i class="fa-solid fa-file-pdf text-lg md:text-xl"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-[10px] md:text-xs font-medium text-slate-900 truncate">Verification_Document.pdf</p>
                                    <p class="text-[9px] md:text-[10px] text-slate-500">Tersimpan Aman</p>
                                </div>
                            </div>
                            <a href="{{ secure_file_url($familyMember->supporting_document, 'family-document') }}" target="_blank"
                                class="w-full py-2 md:py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-download"></i> Download Berkas
                            </a>
                        @else
                            <div class="text-center py-4 md:py-6">
                                <i class="fa-solid fa-file-circle-xmark text-slate-300 text-xl md:text-2xl mb-2"></i>
                                <p class="text-[10px] md:text-xs text-slate-500">Tidak ada dokumen dilampirkan</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
