@extends('layouts.app-tailwind')

@section('title', 'Detail Review Anggota Keluarga - SIAP SK')

@section('content')
    <div class="max-w-6xl mx-auto pb-20 px-4 md:px-0">
        <!-- Breadcrumb & Back Action -->
        <div class="flex items-center justify-between mb-12">
            <nav aria-label="Breadcrumb">
                <ol
                    class="inline-flex items-center space-x-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                    <li><a href="{{ route('admin.family-member-approvals.index') }}"
                            class="hover:text-indigo-600 transition-colors">Manajemen Domisili</a></li>
                    <li class="flex items-center gap-4">
                        <span class="h-1 w-1 bg-slate-300"></span>
                        <span class="text-indigo-600 font-black italic">Review Anggota</span>
                    </li>
                </ol>
            </nav>

            <a href="{{ route('admin.family-member-approvals.index') }}"
                class="inline-flex items-center gap-3 px-6 py-3 bg-white border-2 border-slate-900 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-slate-50 transition-all shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] active:translate-x-1 active:translate-y-1 active:shadow-none">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="mb-10 p-6 bg-emerald-50 border-l-4 border-emerald-600 flex items-center shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-600 mr-4 text-xl"></i>
                <p class="text-xs font-black text-emerald-800 uppercase tracking-widest">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <!-- Left Column: Data & Documents -->
            <div class="lg:col-span-8 space-y-10">
                <!-- Header Status Card -->
                <div
                    class="bg-white border-2 border-slate-900 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.05)] overflow-hidden">
                    <div class="p-10 flex flex-col md:flex-row items-center md:items-start gap-10">
                        <div
                            class="h-32 w-32 bg-slate-900 border-4 border-white shadow-xl flex items-center justify-center text-white text-5xl font-black shrink-0 italic">
                            {{ strtoupper(substr($familyMember->name, 0, 1)) }}
                        </div>

                        <div class="flex-grow text-center md:text-left">
                            <div class="flex flex-wrap justify-center md:justify-start gap-3 mb-6">
                                <span
                                    class="px-4 py-1.5 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest border border-indigo-100 italic">
                                    Hubungan: {{ $familyMember->relationship_label }}
                                </span>

                                @if($familyMember->approval_status === 'pending')
                                    <span
                                        class="px-4 py-1.5 bg-amber-50 text-amber-600 text-[10px] font-black uppercase tracking-widest border border-amber-200 animate-pulse">
                                        Status: Menunggu Review
                                    </span>
                                @elseif($familyMember->approval_status === 'approved')
                                    <span
                                        class="px-4 py-1.5 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest border border-emerald-200">
                                        Status: Disetujui Admin
                                    </span>
                                @else
                                    <span
                                        class="px-4 py-1.5 bg-rose-50 text-rose-600 text-[10px] font-black uppercase tracking-widest border border-rose-200">
                                        Status: Pengajuan Ditolak
                                    </span>
                                @endif
                            </div>

                            <h2 class="text-4xl font-outfit font-black text-slate-900 uppercase tracking-tight mb-2">
                                {{ $familyMember->name }}</h2>
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] italic">
                                NIK: {{ $familyMember->nik }} <span class="mx-3 text-slate-200">|</span>
                                Diajukan: {{ $familyMember->created_at->format('d M Y, H:i') }} WIB
                            </div>
                        </div>
                    </div>

                    <!-- Quick Info Ribbon -->
                    <div
                        class="bg-slate-50 border-t border-slate-100 grid grid-cols-2 md:grid-cols-4 divide-x divide-slate-200">
                        <div class="p-6 text-center">
                            <span
                                class="block text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Gender</span>
                            <span
                                class="text-xs font-black text-slate-900 uppercase italic">{{ $familyMember->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        </div>
                        <div class="p-6 text-center">
                            <span class="block text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Tanggal
                                Lahir</span>
                            <span
                                class="text-xs font-black text-slate-900 uppercase italic">{{ $familyMember->date_of_birth->format('d/m/Y') }}</span>
                        </div>
                        <div class="p-6 text-center">
                            <span
                                class="block text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Usia</span>
                            <span
                                class="text-xs font-black text-slate-900 uppercase italic">{{ $familyMember->date_of_birth->age }}
                                Tahun</span>
                        </div>
                        <div class="p-6 text-center">
                            <span
                                class="block text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1">Agama</span>
                            <span
                                class="text-xs font-black text-slate-900 uppercase italic">{{ $familyMember->religion }}</span>
                        </div>
                    </div>
                </div>

                <!-- Detailed Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Profile Data -->
                    <div class="bg-white border-2 border-slate-900 p-8 shadow-[8px_8px_0px_0px_rgba(0,0,0,0.03)]">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="h-8 w-1.5 bg-indigo-600"></div>
                            <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest italic">Detail Biometrik
                                & Sipil</h3>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Tempat
                                    Lahir</label>
                                <p class="text-sm font-bold text-slate-700 uppercase italic tracking-wider">
                                    {{ $familyMember->place_of_birth }}</p>
                            </div>
                            <div>
                                <label
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Status
                                    Perkawinan</label>
                                <p class="text-sm font-bold text-slate-700 uppercase italic tracking-wider">
                                    {{ $familyMember->marital_status }}</p>
                            </div>
                            <div>
                                <label
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Pekerjaan</label>
                                <p class="text-sm font-bold text-slate-700 uppercase italic tracking-wider">
                                    {{ $familyMember->occupation ?? 'BELUM/TIDAK BEKERJA' }}</p>
                            </div>
                            <div>
                                <label
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Pendidikan
                                    Terakhir</label>
                                <p class="text-sm font-bold text-slate-700 uppercase italic tracking-wider">
                                    {{ $familyMember->education ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Family Lineage -->
                    <div class="bg-white border-2 border-slate-900 p-8 shadow-[8px_8px_0px_0px_rgba(0,0,0,0.03)]">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="h-8 w-1.5 bg-indigo-600"></div>
                            <h3 class="text-xs font-black text-slate-900 uppercase tracking-widest italic">Garis Keturunan
                                (DNA)</h3>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama
                                    Ayah Kandung</label>
                                <p class="text-sm font-bold text-slate-700 uppercase italic tracking-wider">
                                    {{ $familyMember->father_name ?? '-' }}</p>
                            </div>
                            <div>
                                <label
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama
                                    Ibu Kandung</label>
                                <p class="text-sm font-bold text-slate-700 uppercase italic tracking-wider">
                                    {{ $familyMember->mother_name ?? '-' }}</p>
                            </div>
                            <div>
                                <label
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Kewarganegaraan</label>
                                <p class="text-sm font-bold text-slate-700 uppercase italic tracking-wider">
                                    {{ $familyMember->nationality }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes Section -->
                @if($familyMember->notes)
                    <div class="bg-indigo-50 border-2 border-indigo-200 p-8">
                        <h4 class="text-[10px] font-black text-indigo-900 uppercase tracking-[0.2em] mb-3 italic">Catatan
                            Tambahan Warga:</h4>
                        <p class="text-xs font-medium text-indigo-800 leading-relaxed italic">"{{ $familyMember->notes }}"</p>
                    </div>
                @endif
            </div>

            <!-- Right Column: Verification & Attachments -->
            <div class="lg:col-span-4 space-y-10">
                <!-- Requester Card -->
                <div
                    class="bg-white border-2 border-slate-900 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.05)] overflow-hidden">
                    <div class="bg-slate-900 px-8 py-5 text-white">
                        <h4 class="text-[10px] font-black uppercase tracking-[0.2em] italic">Profil Pengaju (Head)</h4>
                    </div>
                    <div class="p-8">
                        @if($familyMember->user)
                            <div class="flex items-center gap-5 mb-8">
                                <div
                                    class="h-14 w-14 bg-indigo-600 text-white flex items-center justify-center text-xl font-black italic border-2 border-slate-900 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.1)]">
                                    {{ strtoupper(substr($familyMember->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h5 class="text-sm font-black text-slate-900 uppercase italic">
                                        {{ $familyMember->user->name }}</h5>
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Kepala Keluarga</p>
                                </div>
                            </div>
                            <div class="space-y-4 pt-6 border-t border-slate-100">
                                <div>
                                    <label class="block text-[8px] font-black text-slate-400 uppercase tracking-widest">Head
                                        NIK</label>
                                    <span class="text-[10px] font-bold text-slate-700">{{ $familyMember->user->nik }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Security
                                        Status</span>
                                    @if($familyMember->user->hasVerifiedEmail())
                                        <span class="text-[8px] font-black text-emerald-600 uppercase tracking-widest">Email
                                            Verified</span>
                                    @else
                                        <span
                                            class="text-[8px] font-black text-rose-500 uppercase tracking-widest underline decoration-2">Unverified</span>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="p-4 bg-rose-50 border border-rose-100 text-center">
                                <p class="text-[10px] font-black text-rose-500 uppercase italic">Data Pengaju Terputus dari
                                    Sistem</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Documents -->
                <div class="bg-white border-2 border-slate-900 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.05)]">
                    <div class="bg-slate-50 px-8 py-5 border-b-2 border-slate-900">
                        <h4 class="text-[10px] font-black text-slate-900 uppercase tracking-[0.2em] italic">Dokumen
                            Autentikasi</h4>
                    </div>
                    <div class="p-8">
                        @if($familyMember->supporting_document)
                            <div class="flex flex-col gap-4">
                                <div
                                    class="h-32 bg-slate-100 border-2 border-dashed border-slate-300 flex flex-col items-center justify-center text-slate-400 p-4">
                                    <i class="fa-solid fa-file-pdf text-4xl mb-3"></i>
                                    <span
                                        class="text-[8px] font-black uppercase tracking-widest opacity-60">Verification_Document.pdf</span>
                                </div>
                                <a href="{{ secure_file_url($familyMember->supporting_document, 'family-document') }}"
                                    target="_blank"
                                    class="w-full py-4 bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.3em] flex items-center justify-center gap-4 hover:bg-indigo-600 transition-all shadow-[6px_6px_0px_0px_rgba(0,0,0,0.1)] active:shadow-none active:translate-x-1 active:translate-y-1">
                                    <i class="fa-solid fa-cloud-arrow-down"></i>
                                    Download Arsip
                                </a>
                            </div>
                        @else
                            <div class="py-10 text-center border-2 border-dashed border-slate-200">
                                <i class="fa-solid fa-folder-open text-slate-200 text-3xl mb-4"></i>
                                <p class="text-[9px] font-black text-slate-300 uppercase italic">Berkas Fisik Tidak Terlampir
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Action Center -->
                @if($familyMember->approval_status === 'pending')
                    <div class="bg-indigo-600 border-2 border-slate-900 p-8 shadow-[10px_10px_0px_0px_rgba(79,70,229,0.2)]">
                        <h4 class="text-sm font-black text-white uppercase tracking-widest mb-6 italic">Panel Persetujuan</h4>

                        <div class="space-y-4">
                            <!-- Approve -->
                            <form action="{{ route('admin.family-member-approvals.approve', $familyMember) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    onclick="return confirm('Konfirmasi: Anggota keluarga sudah sesuai dengan data kependudukan fisik?')"
                                    class="w-full py-4 bg-emerald-500 text-white text-[10px] font-black uppercase tracking-[0.3em] shadow-xl shadow-emerald-900/40 hover:bg-emerald-400 transition-all flex items-center justify-center gap-4">
                                    <i class="fa-solid fa-check-double"></i>
                                    Approve Full Access
                                </button>
                            </form>

                            <!-- Reject Section -->
                            <div class="pt-6 border-t border-indigo-500/50 mt-6">
                                <form action="{{ route('admin.family-member-approvals.reject', $familyMember) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <label
                                        class="block text-[9px] font-black text-indigo-100 uppercase tracking-widest mb-3 italic">Alasan
                                        Penolakan (WAJIB):</label>
                                    <textarea name="rejection_reason" rows="3" required
                                        class="w-full bg-indigo-700/50 border-2 border-indigo-400/30 text-white text-xs font-bold p-4 focus:ring-0 focus:border-indigo-300 transition-all mb-4"
                                        placeholder="Contoh: Lampiran tidak jelas / NIK tidak terdaftar..."></textarea>
                                    <button type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin MENOLAK pengajuan ini?')"
                                        class="w-full py-4 bg-white text-rose-600 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-rose-50 transition-all flex items-center justify-center gap-4">
                                        <i class="fa-solid fa-ban"></i>
                                        Reject Member
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection