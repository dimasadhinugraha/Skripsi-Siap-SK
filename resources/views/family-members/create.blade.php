@extends('layouts.app-tailwind')

@section('title', 'Tambah Anggota Keluarga - SIAP SK')

@section('content')
    <div class="max-w-5xl mx-auto">
        <!-- Breadcrumb & Back -->
        <div class="mb-8 flex items-center justify-between">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('family-members.index') }}"
                            class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-indigo-600 transition-colors">
                            <i class="fa-solid fa-users mr-2"></i> Keluarga
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fa-solid fa-chevron-right text-[10px] text-slate-300 mx-2"></i>
                            <span class="text-sm font-bold text-slate-600">Tambah Anggota</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <a href="{{ route('family-members.index') }}"
                class="group flex items-center text-xs font-black text-slate-400 hover:text-slate-900 uppercase tracking-widest transition-colors">
                <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Kembali
            </a>
        </div>

        <!-- Main Card -->
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/50 overflow-hidden border border-slate-100">
            <!-- Header Section -->
            <div class="relative bg-slate-900 px-8 py-12 sm:px-12">
                <div class="absolute top-0 right-0 p-8 opacity-10">
                    <i class="fa-solid fa-id-card text-white text-8xl"></i>
                </div>
                <div class="relative z-10">
                    <span
                        class="inline-block px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 text-[10px] font-black uppercase tracking-widest mb-4">Formulir
                        Pendaftaran</span>
                    <h2 class="text-3xl font-outfit font-extrabold text-white mb-2 tracking-tight">Tambah Anggota Keluarga
                        Baru</h2>
                    <p class="text-slate-400 font-medium max-w-xl">Lengkapi informasi biodata anggota keluarga Anda sesuai
                        dengan dokumen identitas resmi (KTP/KK).</p>
                </div>
            </div>

            <div class="p-8 sm:p-12">
                <!-- Error Alert (if any general error) -->
                @if($errors->has('error'))
                    <div class="mb-8 p-6 rounded-[2rem] bg-rose-50 border border-rose-100 flex items-start">
                        <div class="h-12 w-12 rounded-2xl bg-rose-500 shadow-lg shadow-rose-200 flex flex-shrink-0 items-center justify-center text-white mr-6">
                            <i class="fa-solid fa-exclamation-circle text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-extrabold text-rose-900 uppercase tracking-wider mb-2">Terjadi Kesalahan</h4>
                            <p class="text-xs font-bold text-rose-800/80">{{ $errors->first('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Alert Notice -->
                <div class="mb-12 p-6 rounded-[2rem] bg-amber-50 border border-amber-100 flex items-start">
                    <div
                        class="h-12 w-12 rounded-2xl bg-amber-500 shadow-lg shadow-amber-200 flex flex-shrink-0 items-center justify-center text-white mr-6">
                        <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-extrabold text-amber-900 uppercase tracking-wider mb-2">Informasi Penting
                        </h4>
                        <ul class="text-xs font-bold text-amber-800/80 space-y-1.5 list-disc pl-4">
                            <li>Data yang didaftarkan harus valid dan dapat dipertanggungjawabkan.</li>
                            <li>Pastikan mengunggah scan KTP atau Akta Kelahiran yang terbaca jelas.</li>
                            <li>Admin akan memverifikasi data Anda dalam waktu 1x24 jam kerja.</li>
                        </ul>
                    </div>
                </div>

                <form action="{{ route('family-members.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-12">
                    @csrf

                    <!-- Section 1: Identitas Dasar -->
                    <div>
                        <div class="flex items-center space-x-4 mb-8">
                            <div
                                class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-black">
                                01</div>
                            <h3 class="text-xl font-outfit font-black text-slate-900 tracking-tight text-indigo-600">
                                Identitas Pribadi</h3>
                            <div class="flex-1 h-px bg-slate-100"></div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 px-2 md:px-6">
                            <div class="space-y-2">
                                <label for="nik"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Nomor
                                    Induk Kependudukan (NIK)</label>
                                <input type="text" name="nik" id="nik" value="{{ old('nik') }}" maxlength="16"
                                    pattern="[0-9]{16}" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-mono font-bold tracking-widest @error('nik') border-rose-500 @enderror"
                                    placeholder="16 Digit NIK Sesuai KTP">
                                @error('nik') <p class="text-[10px] font-bold text-rose-500 ml-2 mt-1 uppercase">
                                {{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="name"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Nama
                                    Lengkap Sesuai KTP</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold @error('name') border-rose-500 @enderror"
                                    placeholder="Contoh: Ahmad Subagja">
                                @error('name') <p class="text-[10px] font-bold text-rose-500 ml-2 mt-1 uppercase">
                                {{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="gender"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Jenis
                                    Kelamin</label>
                                <select name="gender" id="gender" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold appearance-none cursor-pointer">
                                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="relationship"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Hubungan
                                    Keluarga</label>
                                <select name="relationship" id="relationship" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold appearance-none cursor-pointer">
                                    <option value="" disabled selected>Pilih Hubungan</option>
                                    @foreach(App\Models\FamilyMember::getRelationshipOptions() as $key => $label)
                                        <option value="{{ $key }}" {{ old('relationship') === $key ? 'selected' : '' }}>
                                            {{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="place_of_birth"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Tempat
                                    Lahir</label>
                                <input type="text" name="place_of_birth" id="place_of_birth"
                                    value="{{ old('place_of_birth') }}" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold"
                                    placeholder="Kota atau Kabupaten">
                            </div>

                            <div class="space-y-2">
                                <label for="date_of_birth"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Tanggal
                                    Lahir</label>
                                <input type="date" name="date_of_birth" id="date_of_birth"
                                    value="{{ old('date_of_birth') }}" max="{{ date('Y-m-d') }}" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold">
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Informasi Tambahan -->
                    <div>
                        <div class="flex items-center space-x-4 mb-8">
                            <div
                                class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 font-black">
                                02</div>
                            <h3 class="text-xl font-outfit font-black text-slate-900 tracking-tight text-blue-600">Detail &
                                Pekerjaan</h3>
                            <div class="flex-1 h-px bg-slate-100"></div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 px-2 md:px-6">
                            <div class="space-y-2">
                                <label for="religion"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Agama</label>
                                <select name="religion" id="religion" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold appearance-none cursor-pointer">
                                    @foreach(App\Models\FamilyMember::getReligionOptions() as $key => $label)
                                        <option value="{{ $key }}" {{ old('religion') === $key ? 'selected' : '' }}>{{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="marital_status"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Status
                                    Perkawinan</label>
                                <select name="marital_status" id="marital_status" required
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold appearance-none cursor-pointer">
                                    @foreach(App\Models\FamilyMember::getMaritalStatusOptions() as $key => $label)
                                        <option value="{{ $key }}" {{ old('marital_status') === $key ? 'selected' : '' }}>
                                            {{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="education"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Pendidikan
                                    Terakhir</label>
                                <select name="education" id="education"
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold appearance-none cursor-pointer">
                                    <option value="" disabled selected>Pilih Pendidikan</option>
                                    @foreach(App\Models\FamilyMember::getEducationOptions() as $key => $label)
                                        <option value="{{ $key }}" {{ old('education') === $key ? 'selected' : '' }}>{{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="occupation"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Jenis
                                    Pekerjaan</label>
                                <input type="text" name="occupation" id="occupation" value="{{ old('occupation') }}"
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold"
                                    placeholder="Contoh: Wiraswasta">
                            </div>

                            <div class="space-y-2">
                                <label for="nationality"
                                    class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Kewarganegaraan</label>
                                <input type="text" name="nationality" id="nationality"
                                    value="{{ old('nationality', 'WNI') }}"
                                    class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-slate-50 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-100 transition-all font-bold uppercase tracking-widest">
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Unggah Berkas -->
                    <div>
                        <div class="flex items-center space-x-4 mb-8">
                            <div
                                class="h-10 w-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 font-black">
                                03</div>
                            <h3 class="text-xl font-outfit font-black text-slate-900 tracking-tight text-emerald-600">Berkas
                                Verifikasi</h3>
                            <div class="flex-1 h-px bg-slate-100"></div>
                        </div>

                        <div class="px-2 md:px-6">
                            <div x-data="{ fileName: '', filePreview: null }" class="space-y-4">
                                <label class="text-[11px] font-black text-slate-400 uppercase tracking-[0.1em] ml-1">Unggah
                                    KTP / Akta Kelahiran</label>
                                <div class="relative group">
                                    <label for="supporting_document"
                                        class="flex flex-col items-center justify-center w-full min-h-[250px] border-2 border-dashed border-slate-200 bg-slate-50 rounded-[2.5rem] cursor-pointer hover:bg-white hover:border-indigo-400 hover:ring-4 hover:ring-indigo-50 transition-all overflow-hidden relative">

                                        <template x-if="!fileName">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <div
                                                    class="h-20 w-20 rounded-[2rem] bg-white shadow-xl flex items-center justify-center text-indigo-500 mb-6 group-hover:scale-110 transition-transform">
                                                    <i class="fa-solid fa-cloud-arrow-up text-3xl"></i>
                                                </div>
                                                <p class="text-sm font-bold text-slate-600 mb-1">Klik atau seret file ke
                                                    sini</p>
                                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                                    Format: JPG, PNG, PDF (Maks 2MB)</p>
                                            </div>
                                        </template>

                                        <template x-if="fileName">
                                            <div
                                                class="flex flex-col items-center justify-center py-10 w-full animate-in zoom-in-95 duration-300">
                                                <div
                                                    class="h-24 w-24 rounded-[2rem] bg-emerald-500 shadow-xl shadow-emerald-200 flex items-center justify-center text-white mb-6">
                                                    <i class="fa-solid fa-file-circle-check text-4xl"></i>
                                                </div>
                                                <p class="text-sm font-black text-emerald-600 text-center px-8"
                                                    x-text="fileName"></p>
                                                <p
                                                    class="mt-2 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                                    Klik untuk mengganti file</p>
                                            </div>
                                        </template>

                                        <input id="supporting_document" name="supporting_document" type="file"
                                            class="hidden" accept=".jpg,.jpeg,.png,.pdf"
                                            @change="fileName = $event.target.files[0].name" required />
                                    </label>
                                </div>
                                @error('supporting_document') <p class="text-[10px] font-bold text-rose-500 ml-4 uppercase">
                                {{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Footer Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-end gap-4 pt-8 border-t border-slate-100">
                        <a href="{{ route('family-members.index') }}"
                            class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-slate-50 text-slate-600 font-bold hover:bg-slate-100 transition-all text-center">
                            Batal
                        </a>
                        <button type="submit" name="add_another" value="1"
                            class="w-full sm:w-auto px-8 py-4 rounded-2xl bg-indigo-50 text-indigo-700 font-extrabold hover:bg-indigo-100 transition-all">
                            <i class="fa-solid fa-user-plus mr-2"></i> Simpan & Tambah Lain
                        </button>
                        <button type="submit"
                            class="w-full sm:w-auto px-12 py-4 rounded-2xl bg-indigo-600 text-white font-black shadow-xl shadow-indigo-600/30 hover:bg-indigo-500 hover:scale-[1.02] active:scale-[0.98] transition-all">
                            <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Data Keluarga
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Numbers only for NIK
        document.getElementById('nik').addEventListener('input', function (e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    </script>
@endpush