@extends('layouts.app-tailwind')

@section('title', 'Verifikasi Warga - SIAP SK')@section('content')<div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
        <!-- Header & Breadcrumb -->
        <div class="py-8 flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 border-b border-slate-200">
            <div>
                <nav class="flex text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">
                    <a href="{{ route('admin.user-verification.index') }}" class="hover:text-blue-600 transition-colors">Daftar Verifikasi</a>
                    <span class="mx-3 text-slate-300">/</span>
                    <span class="text-slate-900">Detail Validasi Warga</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight italic">Validasi Identitas Digital</h1>
            </div>

            <a href="{{ route('admin.user-verification.index') }}" 
               class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl text-[10px] uppercase tracking-widest hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left-long mr-2"></i> Kembali
            </a>
        </div>

        @if(!$user->hasVerifiedEmail())
            <div class="mb-10 p-5 bg-amber-50 border border-amber-100 rounded-2xl flex items-start gap-4">
                <div class="h-10 w-10 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600 shrink-0">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-amber-900 uppercase tracking-widest mb-1">Email Belum Aktif</h4>
                    <p class="text-[11px] text-amber-800 font-medium leading-relaxed italic">Warga ini belum menekan link verifikasi email. Disarankan untuk menunggu hingga email terverifikasi otomatis sebelum Anda menyetujui akun ini.</p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Left Info -->
            <div class="lg:col-span-12 space-y-10">

                <!-- Identity Insight Card -->
                <div class="bg-white border border-slate-200 rounded-[2.5rem] p-10 shadow-sm relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-slate-50 rounded-full -mr-32 -mt-32 scale-0 group-hover:scale-100 transition-transform duration-700"></div>

                    <div class="relative flex flex-col md:flex-row items-center md:items-start gap-10">
                        <div class="shrink-0">
                            @if($user->profile_photo)
                                <img src="{{ secure_file_url($user->profile_photo, 'profile-photo') }}" class="h-32 w-32 rounded-3xl object-cover shadow-2xl shadow-slate-200">
                            @else
                                <div class="h-32 w-32 rounded-3xl bg-slate-900 flex items-center justify-center text-white text-4xl font-bold italic shadow-2xl shadow-slate-200">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 text-center md:text-left pt-2">
                            <div class="flex flex-wrap justify-center md:justify-start items-center gap-3 mb-4">
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest rounded-lg border border-blue-100">Warga Baru</span>
                                <span class="px-3 py-1 bg-slate-50 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-lg">#{{ $user->username }}</span>
                            </div>
                            <h2 class="text-4xl font-bold text-slate-900 tracking-tight mb-4 italic">{{ $user->name }}</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <div class="space-y-1">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">E-Mail Address</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $user->email }}</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Phone Number</p>
                                    <p class="text-sm font-bold text-slate-700">{{ $user->biodata?->phone ?? '-' }}</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Placement Area</p>
                                    <p class="text-sm font-bold text-blue-600">{{ $user->rt_rw }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Data Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="bg-white border border-slate-200 rounded-[2rem] p-10 shadow-sm">
                        <h3 class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.3em] mb-10 italic">Informasi Biodata</h3>
                        <div class="space-y-7">
                            <div class="flex justify-between items-end border-b border-slate-50 pb-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">NIK (Identitas)</span>
                                <span class="text-sm font-bold text-slate-900 tracking-wider">{{ $user->nik ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-end border-b border-slate-50 pb-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Nomor KK</span>
                                <span class="text-sm font-bold text-slate-900 tracking-wider">{{ $user->biodata?->kk_number ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-end border-b border-slate-50 pb-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Gender</span>
                                <span class="text-sm font-bold text-slate-900">{{ ($user->biodata?->gender ?? '') == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </div>
                            <div class="flex justify-between items-end border-b border-slate-50 pb-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Agama</span>
                                <span class="text-sm font-bold text-slate-900">{{ $user->biodata?->agama ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between items-end border-b border-slate-50 pb-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Tanggal Lahir</span>
                                <span class="text-sm font-bold text-slate-900">{{ $user->biodata?->birth_date ? $user->biodata->birth_date->translatedFormat('d F Y') : '-' }}</span>
                            </div>
                            <div class="space-y-3">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Alamat Domisili</span>
                                <p class="text-xs font-semibold text-slate-600 leading-relaxed italic">{{ $user->biodata?->address ?? 'Alamat tidak tersedia' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-900 rounded-[2rem] p-10 text-white shadow-2xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-10">
                            <i class="fa-solid fa-user-check text-8xl"></i>
                        </div>
                        <h3 class="text-[11px] font-bold text-indigo-300 uppercase tracking-[0.3em] mb-10 italic">Aksi Verifikasi</h3>
                        <p class="text-xs font-medium text-slate-400 leading-relaxed mb-12">Silakan validasi dokumen di bawah. Pastikan semua data fisik yang dilampirkan warga sesuai dengan input sistem sebelum menyetujui akses.</p>

                        <div class="space-y-4 relative z-10">
                            <form action="{{ route('admin.user-verification.verify', $user) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" @if(!$user->hasVerifiedEmail()) disabled @endif
                                        class="w-full py-5 bg-blue-600 text-white text-[11px] font-bold uppercase tracking-[0.2em] rounded-2xl hover:bg-blue-700 transition-all shadow-xl shadow-blue-500/20 disabled:opacity-30 disabled:cursor-not-allowed group">
                                    <span>Aktifkan Akun Warga</span>
                                    <i class="fa-solid fa-arrow-right-long ml-3 group-hover:translate-x-1 transition-transform"></i>
                                </button>
                            </form>

                            <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                                    class="w-full py-5 bg-white/5 border border-white/10 text-white text-[11px] font-bold uppercase tracking-[0.2em] rounded-2xl hover:bg-white/10 transition-all">
                                Tolak & Hapus Member
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Document Evidence Section -->
                <div class="space-y-8">
                    <h3 class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.3em] italic">Lampiran Dokumen Fisik</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <!-- KTP CARD -->
                        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm group hover:shadow-xl transition-all duration-500">
                             <div class="flex items-center justify-between mb-6">
                                 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Electronic ID (KTP)</span>
                                 @if($user->biodata?->ktp_photo)
                                     <div class="h-6 w-6 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center text-[10px]">
                                         <i class="fa-solid fa-check"></i>
                                     </div>
                                 @endif
                             </div>

                             @if($user->biodata?->ktp_photo)
                                 <div class="relative h-64 bg-slate-50 rounded-2xl overflow-hidden cursor-pointer"
                                      onclick="openPreviewModal('{{ secure_file_url($user->biodata->ktp_photo, 'ktp') }}', 'Preview KTP: {{ $user->name }}')">
                                     <img src="{{ secure_file_url($user->biodata->ktp_photo, 'ktp') }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105">
                                     <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                         <i class="fa-solid fa-magnifying-glass-plus text-white text-2xl"></i>
                                     </div>
                                 </div>
                             @else
                                 <div class="h-64 bg-slate-50 border border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center text-slate-300">
                                     <i class="fa-solid fa-camera-rotate text-3xl mb-3"></i>
                                     <span class="text-[9px] font-bold uppercase tracking-widest italic">No File Uploaded</span>
                                 </div>
                             @endif
                        </div>

                        <!-- KK CARD -->
                        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm group hover:shadow-xl transition-all duration-500">
                             <div class="flex items-center justify-between mb-6">
                                 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Family Card (KK)</span>
                                 @if($user->biodata?->kk_photo)
                                     <div class="h-6 w-6 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center text-[10px]">
                                         <i class="fa-solid fa-check"></i>
                                     </div>
                                 @endif
                             </div>

                             @if($user->biodata?->kk_photo)
                                 <div class="relative h-64 bg-slate-50 rounded-2xl overflow-hidden cursor-pointer"
                                      onclick="openPreviewModal('{{ secure_file_url($user->biodata->kk_photo, 'kk') }}', 'Preview KK: {{ $user->name }}')">
                                     <img src="{{ secure_file_url($user->biodata->kk_photo, 'kk') }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105">
                                     <div class="absolute inset-0 bg-slate-900/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                         <i class="fa-solid fa-magnifying-glass-plus text-white text-2xl"></i>
                                     </div>
                                 </div>
                             @else
                                 <div class="h-64 bg-slate-50 border border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center text-slate-300">
                                     <i class="fa-solid fa-camera-rotate text-3xl mb-3"></i>
                                     <span class="text-[9px] font-bold uppercase tracking-widest italic">No File Uploaded</span>
                                 </div>
                             @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Minimalist Rejection Modal -->
    <div id="rejectModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-6">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="document.getElementById('rejectModal').classList.add('hidden')"></div>

            <div class="relative w-full max-w-lg bg-white rounded-[2rem] shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
                <form method="POST" action="{{ route('admin.user-verification.reject', $user) }}">
                    @csrf
                    @method('DELETE')
                    <div class="p-10">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="h-12 w-12 rounded-2xl bg-rose-50 flex items-center justify-center text-rose-500 text-xl border border-rose-100">
                                <i class="fa-solid fa-user-xmark"></i>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 italic">Batalkan Pendaftaran</h3>
                        </div>

                        <p class="text-xs text-slate-500 mb-8 leading-relaxed italic">User akan dihapus dari database secara permanen. Silakan berikan alasan mengapa pendaftaran ini ditolak.</p>

                        <div class="space-y-3">
                            <label for="reason" class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Alasan Penolakan</label>
                            <textarea id="reason" name="reason" rows="4" required
                                      class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all text-xs font-semibold italic placeholder-slate-300 outline-none"
                                      placeholder="Tulis alasan di sini..."></textarea>
                        </div>
                    </div>
                    <div class="px-10 py-8 bg-slate-50 flex flex-col sm:flex-row-reverse gap-3">
                        <button type="submit" class="w-full sm:w-auto px-10 py-4 bg-rose-600 text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-rose-700 transition-colors">
                            Ya, Hapuskan Akun
                        </button>
                        <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')"
                                class="w-full sm:w-auto px-10 py-4 bg-white border border-slate-200 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-slate-100 transition-colors">
                            Batalkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Visual Preview Modal -->
    <div id="previewModal" class="fixed inset-0 z-[100] hidden" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-950/95 backdrop-blur-xl flex flex-col items-center justify-center p-6 md:p-12">
            <button onclick="closePreviewModal()" class="absolute top-10 right-10 h-14 w-14 bg-white/10 rounded-full flex items-center justify-center text-white text-2xl hover:bg-rose-600 transition-all z-[110]">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="max-w-4xl w-full text-center">
                <h4 id="previewTitle" class="text-white text-[11px] font-bold uppercase tracking-[0.4em] mb-10 italic">Document Verification</h4>
                <div class="bg-white p-2 rounded-3xl shadow-2xl inline-block overflow-hidden relative">
                    <img id="previewImage" src="" class="max-h-[70vh] w-auto h-auto object-contain rounded-2xl">
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function openPreviewModal(src, title) {
                const modal = document.getElementById('previewModal');
                const img = document.getElementById('previewImage');
                const titleEl = document.getElementById('previewTitle');

                img.src = src;
                titleEl.textContent = title;
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closePreviewModal() {
                document.getElementById('previewModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        </script>
    @endpush
@endsection