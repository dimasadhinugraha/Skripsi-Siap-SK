@extends('layouts.app-tailwind')

@section('title', 'Ajukan Pindah - ' . $familyMember->name)

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Header Back & Title -->
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 px-4 md:px-0">
            <div>
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol
                        class="inline-flex items-center space-x-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                        <li><a href="{{ route('family-members.index') }}"
                                class="hover:text-indigo-600 transition-colors">Keluarga</a></li>
                        <i class="fa-solid fa-chevron-right text-[8px] opacity-30"></i>
                        <li><a href="{{ route('family-members.show', $familyMember) }}"
                                class="hover:text-indigo-600 transition-colors">{{ $familyMember->name }}</a></li>
                        <i class="fa-solid fa-chevron-right text-[8px] opacity-30"></i>
                        <li class="text-indigo-500">Form Pindah</li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-outfit font-black text-slate-900 tracking-tight">Pendaftaran <span
                        class="text-indigo-600">Pindah Alamat</span></h1>
            </div>
            <a href="{{ route('family-members.show', $familyMember) }}"
                class="group inline-flex items-center text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-colors">
                <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Batal & Kembali
            </a>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <!-- User Info Strip -->
            <div class="bg-slate-50 border-b border-slate-100 px-10 py-8 flex items-center">
                <div
                    class="h-16 w-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 flex flex-shrink-0 items-center justify-center text-white text-2xl font-black shadow-lg shadow-indigo-100">
                    {{ strtoupper(substr($familyMember->name, 0, 1)) }}
                </div>
                <div class="ml-6">
                    <h2 class="text-lg font-bold text-slate-900 leading-tight">Mendaftarkan: {{ $familyMember->name }}</h2>
                    <div class="flex items-center mt-1 space-x-3">
                        <span
                            class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">{{ $familyMember->relationship_label }}</span>
                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                        <span
                            class="text-[11px] font-bold text-indigo-500 uppercase font-mono tracking-wider">{{ $familyMember->nik }}</span>
                    </div>
                </div>
            </div>

            <div class="p-10 md:p-14">
                <!-- Alert Notice -->
                <div class="mb-12 p-6 rounded-[2rem] bg-indigo-50 border border-indigo-100 flex items-start">
                    <div
                        class="h-12 w-12 rounded-2xl bg-indigo-600 flex flex-shrink-0 items-center justify-center text-white mr-6 shadow-xl shadow-indigo-100">
                        <i class="fa-solid fa-circle-info text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-black text-indigo-900 uppercase tracking-widest mb-2">Informasi Perpindahan
                        </h4>
                        <p class="text-xs font-bold text-indigo-800/70 leading-relaxed">
                            Pengajuan perpindahan ini akan diverifikasi oleh Admin Desa. Pastikan alamat tujuan ditulis
                            dengan lengkap termasuk RT/RW dan kode pos jika ada untuk mempercepat proses administrasi.
                        </p>
                    </div>
                </div>

                <form action="{{ route('transfer-requests.store', $familyMember) }}" method="POST"
                    enctype="multipart/form-data" class="space-y-10">
                    @csrf

                    <div class="grid grid-cols-1 gap-10">
                        <!-- Target Address -->
                        <div class="space-y-3">
                            <label for="to_address"
                                class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Alamat
                                Lengkap Tujuan <span class="text-rose-500">*</span></label>
                            <textarea id="to_address" name="to_address" rows="4" required
                                class="w-full px-8 py-6 rounded-3xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold placeholder:font-medium @error('to_address') border-rose-500 @enderror"
                                placeholder="Contoh: Jl. Merdeka No. 123, RT 01/RW 02, Desa Sukatani, Kec. Padalarang, Kab. Bandung Barat.">{{ old('to_address') }}</textarea>
                            @error('to_address') <p class="text-[10px] font-bold text-rose-500 ml-3 mt-1 uppercase">
                            {{ $message }}</p> @enderror
                        </div>

                        <!-- Target KK Number -->
                        <div class="space-y-3">
                            <label for="to_kk_number"
                                class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Nomor
                                Kartu Keluarga (KK) Tujuan</label>
                            <div class="relative">
                                <input type="text" id="to_kk_number" name="to_kk_number" maxlength="16"
                                    value="{{ old('to_kk_number') }}"
                                    class="w-full pl-8 pr-16 py-6 rounded-[2rem] bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-mono font-bold tracking-widest"
                                    placeholder="16 Digit Nomor KK (Opsional)">
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 text-slate-300">
                                    <i class="fa-solid fa-users-rectangle text-xl"></i>
                                </div>
                            </div>
                            <p class="text-[9px] font-bold text-slate-400 uppercase ml-3 tracking-widest italic opacity-70">
                                *Kosongkan jika pindah ke alamat baru tanpa nomor KK yang sudah ada.</p>
                        </div>

                        <!-- Reason -->
                        <div class="space-y-3">
                            <label for="reason"
                                class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Alasan
                                Perpindahan</label>
                            <textarea id="reason" name="reason" rows="3"
                                class="w-full px-8 py-6 rounded-[2.5rem] bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold placeholder:font-medium"
                                placeholder="Berikan alasan singkat (Contoh: Menikah, Ikut Orang Tua, dll)">{{ old('reason') }}</textarea>
                        </div>

                        <!-- Supporting Document -->
                        <div class="space-y-4">
                            <label
                                class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Lampiran
                                Pendukung (Opsional)</label>
                            <div x-data="{ fileName: '' }" class="relative">
                                <label for="supporting_document"
                                    class="flex items-center justify-between w-full p-2 pl-6 bg-slate-50 border-2 border-dashed border-slate-200 rounded-3xl cursor-pointer hover:border-indigo-400 hover:bg-white transition-all group">
                                    <div class="flex items-center">
                                        <div
                                            class="h-12 w-12 rounded-2xl bg-white shadow-sm flex items-center justify-center text-slate-400 group-hover:text-indigo-600 transition-colors">
                                            <i class="fa-solid fa-file-arrow-up text-lg"></i>
                                        </div>
                                        <div class="ml-5">
                                            <p class="text-xs font-black text-slate-600 uppercase tracking-widest"
                                                x-text="fileName ? 'Berkas Terpilih:' : 'Pilih Scan Surat Pindah / KK'"></p>
                                            <p class="text-[10px] font-bold text-slate-400"
                                                x-text="fileName ? fileName : 'Format JPG/PNG/PDF (Maks 2MB)'"></p>
                                        </div>
                                    </div>
                                    <span
                                        class="px-6 py-3 bg-white border border-slate-200 rounded-2xl text-[10px] font-black uppercase tracking-widest text-slate-600 group-hover:bg-slate-900 group-hover:text-white transition-all shadow-sm">Pilih
                                        File</span>
                                    <input id="supporting_document" name="supporting_document" type="file" class="hidden"
                                        accept=".jpg,.jpeg,.png,.pdf" @change="fileName = $event.target.files[0].name" />
                                </label>
                            </div>
                            @error('supporting_document') <p class="text-[10px] font-bold text-rose-500 ml-4 uppercase ">
                            {{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Footer Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-end gap-4 pt-10 border-t border-slate-50">
                        <a href="{{ route('family-members.show', $familyMember) }}"
                            class="w-full sm:w-auto px-10 py-5 rounded-[2rem] bg-slate-50 text-slate-500 font-bold hover:bg-slate-100 transition-all text-center">
                            Batalkan
                        </a>
                        <button type="submit"
                            class="w-full sm:w-auto px-12 py-5 rounded-[2rem] bg-slate-900 text-white font-black shadow-2xl shadow-slate-900/20 hover:bg-indigo-600 hover:scale-[1.02] active:scale-[0.98] transition-all">
                            <i class="fa-solid fa-paper-plane mr-3 text-indigo-400"></i> Kirim Pengajuan Pindah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Numbers only for KK
        document.getElementById('to_kk_number').addEventListener('input', function (e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    </script>
@endpush