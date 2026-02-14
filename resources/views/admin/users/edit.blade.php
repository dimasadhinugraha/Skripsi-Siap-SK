@extends('layouts.app-tailwind')

@section('title', 'Admin Edit Profile - SIAP SK')

@section('content')
    <div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-6 md:mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div>
                 <nav class="flex text-[10px] md:text-xs font-semibold text-slate-500 mb-1 md:mb-2">
                    <a href="{{ route('admin.users.index') }}" class="hover:text-indigo-600 transition-colors">Manajemen Pengguna</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-indigo-600">Edit Profil</span>
                </nav>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Edit Detail Warga</h1>
                <p class="text-xs md:text-base text-slate-500 mt-1">Memperbarui data untuk: <span class="font-semibold text-slate-900">{{ $user->name }}</span></p>
            </div>

            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center px-4 py-2 md:px-5 md:py-2.5 bg-white border border-slate-200 text-slate-700 font-semibold rounded-lg text-xs md:text-sm hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
        </div>

        <!-- Error/Success Messages -->
        @if($errors->any())
            <div class="mb-6 bg-rose-50 border border-rose-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg mt-0.5"></i>
                    <div class="flex-1">
                        <h3 class="font-bold text-rose-900 mb-2">Terdapat kesalahan:</h3>
                        <ul class="list-disc list-inside space-y-1 text-sm text-rose-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-lg mt-0.5"></i>
                    <div class="flex-1">
                        <p class="font-bold text-emerald-900">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-rose-50 border border-rose-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg mt-0.5"></i>
                    <div class="flex-1">
                        <p class="font-bold text-rose-900">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Data Incomplete Warning -->
        @php
            $missingData = [];
            $kkNumber = $user->biodata?->kk_number;
            
            // Check if KK number needs to be filled
            if (!$kkNumber || $kkNumber === '0000000000000000' || strlen($kkNumber) < 16) {
                $missingData[] = 'Nomor KK';
            }
            
            if (!$user->biodata?->phone) {
                $missingData[] = 'Nomor Telepon';
            }
            
            if (!$user->biodata?->address) {
                $missingData[] = 'Alamat Lengkap';
            }
            
            if (!$user->biodata?->rt_code || !$user->biodata?->rw_code) {
                $missingData[] = 'RT/RW';
            }
        @endphp

        @if(count($missingData) > 0)
            <div class="mb-6 bg-amber-50 border border-amber-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg mt-0.5"></i>
                    <div class="flex-1">
                        <h3 class="font-bold text-amber-900 mb-2">Perhatian: Data Belum Lengkap</h3>
                        <p class="text-sm text-amber-800 mb-2">Data berikut perlu dilengkapi:</p>
                        <ul class="list-disc list-inside space-y-1 text-sm text-amber-700">
                            @foreach($missingData as $data)
                                <li>{{ $data }}</li>
                            @endforeach
                        </ul>
                        <p class="text-xs text-amber-700 mt-3"><strong>Penting:</strong> Pastikan semua data wajib (bertanda <span class="text-rose-500">*</span>) sudah diisi dengan benar.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Main Form -->
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">
                <!-- Left Column: Core Data -->
                <div class="lg:col-span-8 space-y-6 md:space-y-8">
                    
                    <!-- Account Settings -->
                    <div class="bg-white border border-slate-200 rounded-xl p-4 md:p-8 shadow-sm">
                        <div class="flex items-center gap-3 mb-4 md:mb-6 pb-4 border-b border-slate-100">
                             <div class="h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <i class="fa-solid fa-shield-halved text-sm md:text-base"></i>
                            </div>
                            <h3 class="text-sm md:text-base font-bold text-slate-900">Informasi Akun</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div class="space-y-2">
                                <label for="name" class="text-xs md:text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    required>
                                @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="email" class="text-xs md:text-sm font-semibold text-slate-700">Email <span class="text-rose-500">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    required>
                                @error('email') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="username" class="text-xs md:text-sm font-semibold text-slate-700">Username <span class="text-rose-500">*</span></label>
                                <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    required>
                                @error('username') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="role" class="text-xs md:text-sm font-semibold text-slate-700">Peran Akun <span class="text-rose-500">*</span></label>
                                <select name="role" id="role"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                                    <option value="rt" {{ old('role', $user->role) == 'rt' ? 'selected' : '' }}>Ketua RT</option>
                                    <option value="rw" {{ old('role', $user->role) == 'rw' ? 'selected' : '' }}>Ketua RW</option>
                                    <option value="kades" {{ old('role', $user->role) == 'kades' ? 'selected' : '' }}>Kepala Desa</option>
                                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Warga</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div class="space-y-2">
                                <label for="password" class="text-xs md:text-sm font-semibold text-slate-700">Password Baru</label>
                                <input type="password" name="password" id="password"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    placeholder="••••••••">
                                <p class="text-[10px] md:text-xs text-slate-500">Biarkan kosong jika tidak ingin mengubah password.</p>
                                @error('password') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="password_confirmation" class="text-xs md:text-sm font-semibold text-slate-700">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <!-- Personal Info -->
                    <div class="bg-white border border-slate-200 rounded-xl p-4 md:p-8 shadow-sm">
                        <div class="flex items-center gap-3 mb-4 md:mb-6 pb-4 border-b border-slate-100">
                             <div class="h-8 w-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                                <i class="fa-regular fa-address-card"></i>
                            </div>
                            <h3 class="text-xs md:text-base font-bold text-slate-900">Data Pribadi</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div class="space-y-2">
                                <label for="nik" class="text-xs md:text-sm font-semibold text-slate-700">NIK <span class="text-rose-500">*</span></label>
                                <input type="text" name="nik" id="nik" value="{{ old('nik', $user->nik) }}" maxlength="16" placeholder="16 digit angka"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                @error('nik') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="kk_number" class="text-xs md:text-sm font-semibold text-slate-700">No. KK <span class="text-rose-500">*</span></label>
                                @php
                                    $kkNumber = old('kk_number', $user->biodata?->kk_number);
                                    // Check if KK number is encrypted
                                    if ($kkNumber && strlen($kkNumber) > 16) {
                                        try {
                                            $kkNumber = decrypt($kkNumber);
                                        } catch (\Exception $e) {
                                            // If decryption fails, keep the original value
                                        }
                                    }
                                @endphp
                                <input type="text" name="kk_number" id="kk_number" value="{{ $kkNumber }}" maxlength="16" placeholder="16 digit angka"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                @error('kk_number') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="gender" class="text-xs md:text-sm font-semibold text-slate-700">Jenis Kelamin <span class="text-rose-500">*</span></label>
                                @php $gender = old('gender', $user->biodata?->gender ?? $user->gender); @endphp
                                <select name="gender" id="gender"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                    <option value="L" {{ $gender == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ $gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="birth_place" class="text-xs md:text-sm font-semibold text-slate-700">Tempat Lahir</label>
                                <input type="text" name="birth_place" id="birth_place" value="{{ old('birth_place', $user->birth_place) }}" placeholder="Kota Kelahiran"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                            </div>

                            <div class="space-y-2">
                                <label for="birth_date" class="text-xs md:text-sm font-semibold text-slate-700">Tanggal Lahir <span class="text-rose-500">*</span></label>
                                @php
                                    $birthDate = $user->biodata?->birth_date ?? $user->birth_date;
                                    $birthDateFormatted = $birthDate ? \Carbon\Carbon::parse($birthDate)->format('Y-m-d') : '';
                                @endphp
                                <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date', $birthDateFormatted) }}"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                            </div>

                             <div class="space-y-2">
                                <label for="agama" class="text-xs md:text-sm font-semibold text-slate-700">Agama <span class="text-rose-500">*</span></label>
                                @php $agama = old('agama', $user->biodata?->agama ?? ''); @endphp
                                <select name="agama" id="agama"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                    <option value="Islam" {{ $agama == 'Islam' ? 'selected' : '' }}>Islam</option>
                                    <option value="Kristen" {{ $agama == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                    <option value="Katolik" {{ $agama == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                    <option value="Hindu" {{ $agama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                    <option value="Buddha" {{ $agama == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                    <option value="Konghucu" {{ $agama == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                </select>
                            </div>

                             <div class="space-y-2">
                                <label for="phone" class="text-xs md:text-sm font-semibold text-slate-700">No. Telepon <span class="text-rose-500">*</span></label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->biodata?->phone) }}" placeholder="08xxxxxxxxxx"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                            </div>

                            <div class="md:col-span-1 space-y-2">
                                <label for="rt" class="text-xs md:text-sm font-semibold text-slate-700">RT</label>
                                <select name="rt" id="rt" class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    <option value="">Pilih RT</option>
                                    @foreach($rtUsers as $rt)
                                        @php 
                                            $currentRt = $user->biodata?->rt_code ? (int)str_replace('RT-', '', $user->biodata->rt_code) : null;
                                        @endphp
                                        <option value="{{ $rt->number }}" {{ old('rt', $currentRt) == $rt->number ? 'selected' : '' }}>
                                            RT {{ str_pad($rt->number, 2, '0', STR_PAD_LEFT) }} - {{ $rt->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-1 space-y-2">
                                <label for="rw" class="text-xs md:text-sm font-semibold text-slate-700">RW</label>
                                <select name="rw" id="rw" class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    <option value="">Pilih RW</option>
                                    @foreach($rwUsers as $rw)
                                        @php 
                                            $currentRw = $user->biodata?->rw_code ? (int)str_replace('RW-', '', $user->biodata->rw_code) : null;
                                        @endphp
                                        <option value="{{ $rw->number }}" {{ old('rw', $currentRw) == $rw->number ? 'selected' : '' }}>
                                            RW {{ str_pad($rw->number, 2, '0', STR_PAD_LEFT) }} - {{ $rw->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-2 space-y-2">
                                <label for="address" class="text-xs md:text-sm font-semibold text-slate-700">Alamat Lengkap <span class="text-rose-500">*</span></label>
                                <textarea name="address" id="address" rows="3"
                                    class="w-full px-4 py-2 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all"
                                    required>{{ old('address', $user->biodata?->address) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Documents & Status -->
                <div class="lg:col-span-4 space-y-6 md:space-y-8">
                    <!-- Status Card -->
                    <div class="bg-indigo-600 rounded-xl p-4 md:p-6 text-white shadow-lg">
                        <h3 class="text-sm md:text-base font-bold mb-4 md:mb-6">Pengaturan Status</h3>
                        
                        <div class="space-y-3 md:space-y-4">
                            <label class="flex items-center justify-between p-3 md:p-4 bg-white/10 rounded-lg cursor-pointer hover:bg-white/20 transition-all">
                                <div class="flex-1">
                                    <span class="block text-sm font-bold">Verifikasi Email</span>
                                    <span class="text-xs text-indigo-200">Bypass verifikasi manual</span>
                                </div>
                                <input type="checkbox" name="email_verified" value="1" {{ old('email_verified', $user->hasVerifiedEmail()) ? 'checked' : '' }}
                                    class="w-5 h-5 bg-white/20 border-white/50 text-indigo-600 rounded focus:ring-white">
                            </label>

                            <label class="flex items-center justify-between p-3 md:p-4 bg-white/10 rounded-lg cursor-pointer hover:bg-white/20 transition-all">
                                <div class="flex-1">
                                    <span class="block text-xs md:text-sm font-bold">Persetujuan Akun</span>
                                    <span class="text-[10px] md:text-xs text-indigo-200">Setujui masuk sistem</span>
                                </div>
                                <input type="checkbox" name="is_approved" value="1" {{ old('is_approved', $user->is_approved) ? 'checked' : '' }}
                                    class="w-5 h-5 bg-white/20 border-white/50 text-indigo-600 rounded focus:ring-white">
                            </label>
                        </div>
                        
                        <button type="submit" class="w-full mt-6 md:mt-8 py-2.5 md:py-3 bg-white text-indigo-600 font-bold text-xs md:text-sm rounded-lg hover:bg-indigo-50 transition-all shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>

                    <!-- Documents -->
                    <div class="bg-white border border-slate-200 rounded-xl p-4 md:p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-4 md:mb-6 pb-4 border-b border-slate-100">
                            <i class="fa-solid fa-folder-open text-slate-400 text-sm md:text-base"></i>
                             <h3 class="text-[10px] md:text-sm font-bold text-slate-900 uppercase tracking-widest">Dokumen</h3>
                        </div>

                         <div class="space-y-4 md:space-y-6">
                            @php $ktpPhoto = $user->biodata?->ktp_photo; @endphp
                            <div class="space-y-2">
                                <label for="foto_ktp" class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider">Foto KTP</label>
                                @if($ktpPhoto)
                                    <div class="p-2 border border-slate-200 rounded-lg bg-slate-50">
                                        <img src="{{ secure_file_url($ktpPhoto, 'ktp') }}" class="w-full h-24 md:h-32 object-cover rounded shadow-sm opacity-75" alt="KTP Current">
                                        <p class="text-[10px] text-center text-slate-500 mt-1">File saat ini tersimpan</p>
                                    </div>
                                @endif
                                <input type="file" name="ktp_photo" id="ktp_photo"class="block w-full text-[10px] md:text-xs text-slate-500 file:mr-2 md:file:mr-4 file:py-1.5 md:file:py-2 file:px-3 md:file:px-4 file:rounded-full file:border-0 file:text-[10px] md:file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>

                             @php $kkPhoto = $user->biodata?->kk_photo; @endphp
                            <div class="space-y-2">
                                <label for="foto_kk" class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider">Foto KK</label>
                                @if($kkPhoto)
                                    <div class="p-2 border border-slate-200 rounded-lg bg-slate-50">
                                        <img src="{{ secure_file_url($kkPhoto, 'kk') }}" class="w-full h-24 md:h-32 object-cover rounded shadow-sm opacity-75" alt="KK Current">
                                        <p class="text-[10px] text-center text-slate-500 mt-1">File saat ini tersimpan</p>
                                    </div>
                                @endif
                                <input type="file" name="kk_photo" id="kk_photo" class="block w-full text-[10px] md:text-xs text-slate-500 file:mr-2 md:file:mr-4 file:py-1.5 md:file:py-2 file:px-3 md:file:px-4 file:rounded-full file:border-0 file:text-[10px] md:file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                         </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
