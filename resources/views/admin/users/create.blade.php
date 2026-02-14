@extends('layouts.app-tailwind')

@section('title', 'Admin Registrasi Warga - SIAP SK')

@section('content')
    <div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-6 md:mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div>
                 <nav class="flex text-[10px] md:text-xs font-semibold text-slate-500 mb-1 md:mb-2">
                    <a href="{{ route('admin.users.index') }}" class="hover:text-indigo-600 transition-colors">Manajemen Pengguna</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-indigo-600">Registrasi Baru</span>
                </nav>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Tambah Warga Baru</h1>
                <p class="text-xs md:text-base text-slate-500 mt-1">Mendaftarkan data penduduk baru ke dalam sistem.</p>
            </div>

            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center px-4 py-2 md:px-5 md:py-2.5 bg-white border border-slate-200 text-slate-700 font-semibold rounded-lg text-xs md:text-sm hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
        </div>

        <!-- Main Form -->
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <!-- Force Role to User -->
            <input type="hidden" name="role" value="user">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">
                <!-- Left Column: Core Data -->
                <div class="lg:col-span-8 space-y-6 md:space-y-8">
                    
                    <!-- Account Settings -->
                    <div class="bg-white border border-slate-200 rounded-xl p-4 md:p-8 shadow-sm">
                        <div class="flex items-center gap-3 mb-4 md:mb-6 pb-4 border-b border-slate-100">
                             <div class="h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <i class="fa-solid fa-user-shield text-sm md:text-base"></i>
                            </div>
                            <h3 class="text-sm md:text-base font-bold text-slate-900">Kredensial Akun</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div class="space-y-2">
                                <label for="name" class="text-xs md:text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Sesuai KTP"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    required>
                                @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="email" class="text-sm font-semibold text-slate-700">Email <span class="text-rose-500">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="email@contoh.com"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    required>
                                @error('email') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="username" class="text-sm font-semibold text-slate-700">Username</label>
                                <input type="text" name="username" id="username" value="{{ old('username') }}" placeholder="Opsional"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                <p class="text-[10px] text-slate-400">Jika kosong, akan dibuat dari email.</p>
                                @error('username') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                             <div class="space-y-2 hidden"> <!-- Role Hidden Input Display just in case -->
                                <label class="text-sm font-semibold text-slate-700">Peran Akun</label>
                                <input type="text" value="Warga / Citizen" disabled class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-500">
                            </div>
                        </div>

                         <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="password" class="text-sm font-semibold text-slate-700">Password <span class="text-rose-500">*</span></label>
                                <input type="password" name="password" id="password"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    placeholder="••••••••" required>
                                @error('password') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="password_confirmation" class="text-sm font-semibold text-slate-700">Konfirmasi Password <span class="text-rose-500">*</span></label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    placeholder="••••••••" required>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Info -->
                    <div class="bg-white border border-slate-200 rounded-xl p-4 md:p-8 shadow-sm">
                        <div class="flex items-center gap-3 mb-4 md:mb-6 pb-4 border-b border-slate-100">
                             <div class="h-8 w-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                                <i class="fa-regular fa-address-card text-sm md:text-base"></i>
                            </div>
                            <h3 class="text-sm md:text-base font-bold text-slate-900">Data Pribadi</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div class="space-y-2">
                                <label for="nik" class="text-xs md:text-sm font-semibold text-slate-700">NIK <span class="text-rose-500">*</span></label>
                                <input type="text" name="nik" id="nik" value="{{ old('nik') }}" maxlength="16" placeholder="16 digit angka"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                @error('nik') <p class="text-[10px] md:text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                             <div class="space-y-2">
                                <label for="kk_number" class="text-sm font-semibold text-slate-700">No. KK <span class="text-rose-500">*</span></label>
                                <input type="text" name="kk_number" id="kk_number" value="{{ old('kk_number') }}" maxlength="16" placeholder="16 digit angka"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                @error('kk_number') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="gender" class="text-sm font-semibold text-slate-700">Jenis Kelamin <span class="text-rose-500">*</span></label>
                                <select name="gender" id="gender"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="birth_date" class="text-sm font-semibold text-slate-700">Tanggal Lahir <span class="text-rose-500">*</span></label>
                                <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date') }}"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                            </div>

                             <div class="space-y-2">
                                <label for="agama" class="text-sm font-semibold text-slate-700">Agama <span class="text-rose-500">*</span></label>
                                <select name="agama" id="agama"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                    <option value="">Pilih Agama</option>
                                    <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                    <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                    <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                    <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                    <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                    <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                </select>
                            </div>

                             <div class="space-y-2">
                                <label for="phone" class="text-sm font-semibold text-slate-700">No. Telepon <span class="text-rose-500">*</span></label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                            </div>

                            <div class="md:col-span-1 space-y-2">
                                <label for="rt" class="text-sm font-semibold text-slate-700">RT (Opsional)</label>
                                <select name="rt" id="rt" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    <option value="">Pilih RT</option>
                                    @foreach($rtUsers as $rt)
                                        <option value="{{ $rt['number'] }}" {{ old('rt') == $rt['number'] ? 'selected' : '' }}>
                                            RT {{ str_pad($rt['number'], 2, '0', STR_PAD_LEFT) }} - {{ $rt['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-1 space-y-2">
                                <label for="rw" class="text-sm font-semibold text-slate-700">RW (Opsional)</label>
                                <select name="rw" id="rw" class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    <option value="">Pilih RW</option>
                                    @foreach($rwUsers as $rw)
                                        <option value="{{ $rw['number'] }}" {{ old('rw') == $rw['number'] ? 'selected' : '' }}>
                                            RW {{ str_pad($rw['number'], 2, '0', STR_PAD_LEFT) }} - {{ $rw['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-2 space-y-2">
                                <label for="address" class="text-sm font-semibold text-slate-700">Alamat Lengkap <span class="text-rose-500">*</span></label>
                                <textarea name="address" id="address" rows="3"
                                    class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    required>{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Documents & Status -->
                <div class="lg:col-span-4 space-y-6 md:space-y-8">
                     <!-- Info Box -->
                     <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 md:p-6 text-blue-800">
                        <h4 class="font-bold text-sm mb-2"><i class="fa-solid fa-circle-info mr-2"></i>Informasi</h4>
                        <p class="text-xs leading-relaxed opacity-80">
                            Akun yang dibuat akan otomatis <strong>aktif</strong> dan <strong>terverifikasi</strong>. Pengguna dapat langsung login menggunakan email dan password yang didaftarkan.
                        </p>
                    </div>

                    <!-- Documents -->
                    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                            <i class="fa-solid fa-folder-open text-slate-400"></i>
                             <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest">Upload Dokumen</h3>
                        </div>

                         <div class="space-y-6">
                            <div class="space-y-2">
                                <label for="ktp_photo" class="text-xs font-bold text-slate-500 uppercase tracking-wider">Foto KTP (Opsional)</label>
                                <input type="file" name="ktp_photo" id="ktp_photo" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                <p class="text-[10px] text-slate-400">Max: 2MB (JPG/PNG)</p>
                            </div>

                            <div class="space-y-2">
                                <label for="kk_photo" class="text-xs font-bold text-slate-500 uppercase tracking-wider">Foto KK (Opsional)</label>
                                <input type="file" name="kk_photo" id="kk_photo" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                <p class="text-[10px] text-slate-400">Max: 2MB (JPG/PNG)</p>
                            </div>
                         </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200">
                        Simpan Data Warga <i class="fa-solid fa-check ml-2"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
