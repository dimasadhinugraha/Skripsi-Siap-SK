@extends('layouts.public-tailwind')

@section('title', 'Daftar - SIAP SK Desa Ciasmara')

@section('content')
    <div class="min-h-[calc(100vh-80px)] bg-slate-50/50 flex flex-col items-center justify-center p-6 py-12">
        <div class="w-full max-w-4xl">
            <!-- Header Section -->
            <div class="text-center mb-10">
                <a href="{{ url('/') }}" class="inline-block mb-6">
                    <img src="{{ asset('images/ciasmara.png') }}" alt="Logo Desa Ciasmara" class="h-16 w-auto">
                </a>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight italic">Daftar Akun Warga</h1>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2 italic">Lengkapi Data Diri untuk Akses Digital</p>
            </div>

            <!-- Register Card -->
            <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
                <div class="p-8 md:p-12">
                    @if($errors->any())
                        <div class="bg-rose-50 border border-rose-100 rounded-2xl p-6 mb-8">
                            <div class="flex items-start gap-3 mb-3">
                                <div class="h-8 w-8 rounded-full bg-rose-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-exclamation text-rose-600 text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-rose-900 mb-2 italic">Terdapat Kesalahan</h4>
                                    <ul class="space-y-2">
                                        @foreach($errors->all() as $error)
                                            <li class="text-[10px] font-bold text-rose-700 uppercase tracking-widest italic">• {{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" id="registerForm" class="space-y-8">
                        @csrf
                        <input type="hidden" name="submission_token" value="{{ session('register_submission_token', Str::random(40)) }}">
                        <input type="hidden" name="username" value="{{ old('username', strtolower(str_replace(' ', '', old('name', Str::random(8))))) }}">

                        <!-- Identitas Diri -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                                <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                                    <i class="fa-solid fa-user-circle"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest italic">Identitas Diri</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="nik" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">NIK <span class="text-rose-500">*</span></label>
                                    <input type="text" name="nik" id="nik" maxlength="16" pattern="[0-9]{16}" value="{{ old('nik') }}"
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                        placeholder="16 digit NIK" required>
                                </div>

                                <div class="space-y-2">
                                    <label for="name" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Nama Lengkap <span class="text-rose-500">*</span></label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                        placeholder="Sesuai KTP" required>
                                </div>

                                <div class="space-y-2">
                                    <label for="birth_date" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Tanggal Lahir <span class="text-rose-500">*</span></label>
                                    <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date') }}" max="{{ date('Y-m-d', strtotime('-18 years')) }}"
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                        required>
                                </div>

                                <div class="space-y-2">
                                    <label for="gender" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Jenis Kelamin <span class="text-rose-500">*</span></label>
                                    <select name="gender" id="gender" required
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 outline-none">
                                        <option value="">Pilih...</option>
                                        <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div class="space-y-2">
                                    <label for="agama" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Agama <span class="text-rose-500">*</span></label>
                                    <select name="agama" id="agama" required
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 outline-none">
                                        <option value="">Pilih Agama...</option>
                                        <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                    </select>
                                </div>

                                <div class="space-y-2">
                                    <label for="phone" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Nomor HP <span class="text-rose-500">*</span></label>
                                    <input type="tel" name="phone" id="phone" pattern="[0-9]{10,15}" value="{{ old('phone') }}"
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                        placeholder="08123456789" required>
                                </div>

                                <div class="space-y-2 md:col-span-2">
                                    <label for="address" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Alamat <span class="text-rose-500">*</span></label>
                                    <textarea name="address" id="address" rows="3" required
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none resize-none"
                                        placeholder="Alamat lengkap sesuai KTP">{{ old('address') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Data Keluarga -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                                <div class="h-10 w-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest italic">Data Keluarga</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="kk_number" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Nomor KK <span class="text-rose-500">*</span></label>
                                    <input type="text" name="kk_number" id="kk_number" maxlength="16" pattern="[0-9]{16}" value="{{ old('kk_number') }}"
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                        placeholder="16 digit nomor KK" required>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <label for="rt" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">RT <span class="text-rose-500">*</span></label>
                                        <select name="rt" id="rt" required
                                            class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 outline-none">
                                            <option value="">RT...</option>
                                            @if(isset($rtUsers) && $rtUsers->count() > 0)
                                                @foreach($rtUsers as $rt)
                                                    <option value="{{ $rt['number'] }}" {{ old('rt') == $rt['number'] ? 'selected' : '' }}>
                                                        RT {{ str_pad($rt['number'], 2, '0', STR_PAD_LEFT) }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>

                                    <div class="space-y-2">
                                        <label for="rw" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">RW <span class="text-rose-500">*</span></label>
                                        <select name="rw" id="rw" required
                                            class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 outline-none">
                                            <option value="">RW...</option>
                                            @if(isset($rwUsers) && $rwUsers->count() > 0)
                                                @foreach($rwUsers as $rw)
                                                    <option value="{{ $rw['number'] }}" {{ old('rw') == $rw['number'] ? 'selected' : '' }}>
                                                        RW {{ str_pad($rw['number'], 2, '0', STR_PAD_LEFT) }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Akun -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                                <div class="h-10 w-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600">
                                    <i class="fa-solid fa-key"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest italic">Informasi Akun</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2 md:col-span-2">
                                    <label for="email" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Email <span class="text-rose-500">*</span></label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                                        class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                        placeholder="nama@email.com" required>
                                </div>

                                <div class="space-y-2">
                                    <label for="password" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Password <span class="text-rose-500">*</span></label>
                                    <div class="relative" x-data="{ show: false }">
                                        <input :type="show ? 'text' : 'password'" name="password" id="password" minlength="8"
                                            class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                            placeholder="Min. 8 karakter" required>
                                        <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 transition-colors">
                                            <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label for="password_confirmation" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Konfirmasi Password <span class="text-rose-500">*</span></label>
                                    <div class="relative" x-data="{ show: false }">
                                        <input :type="show ? 'text' : 'password'" name="password_confirmation" id="password_confirmation"
                                            class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                            placeholder="Ulangi password" required>
                                        <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 transition-colors">
                                            <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dokumen Pendukung -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                                <div class="h-10 w-10 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600">
                                    <i class="fa-solid fa-file-image"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest italic">Dokumen Pendukung</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-3">
                                    <label for="ktp_photo" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Foto KTP <span class="text-rose-500">*</span></label>
                                    <label for="ktp_photo" class="block cursor-pointer">
                                        <div class="relative h-48 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl hover:border-indigo-300 transition-all overflow-hidden group">
                                            <img id="ktpPreview" class="hidden w-full h-full object-cover">
                                            <div id="ktpPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 group-hover:text-indigo-500 transition-colors">
                                                <i class="fa-solid fa-cloud-arrow-up text-3xl mb-3"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-widest italic">Upload KTP</span>
                                            </div>
                                        </div>
                                        <input type="file" name="ktp_photo" id="ktp_photo" class="hidden" accept="image/*" required onchange="previewImage(this, 'ktpPreview', 'ktpPlaceholder')">
                                    </label>
                                </div>

                                <div class="space-y-3">
                                    <label for="kk_photo" class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Foto KK <span class="text-rose-500">*</span></label>
                                    <label for="kk_photo" class="block cursor-pointer">
                                        <div class="relative h-48 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl hover:border-indigo-300 transition-all overflow-hidden group">
                                            <img id="kkPreview" class="hidden w-full h-full object-cover">
                                            <div id="kkPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 group-hover:text-indigo-500 transition-colors">
                                                <i class="fa-solid fa-cloud-arrow-up text-3xl mb-3"></i>
                                                <span class="text-[10px] font-bold uppercase tracking-widest italic">Upload KK</span>
                                            </div>
                                        </div>
                                        <input type="file" name="kk_photo" id="kk_photo" class="hidden" accept="image/*" required onchange="previewImage(this, 'kkPreview', 'kkPlaceholder')">
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submitBtn"
                            class="w-full py-5 bg-slate-900 text-white font-bold rounded-2xl hover:bg-indigo-600 transition-all shadow-lg hover:shadow-indigo-100 flex items-center justify-center gap-3 group">
                            <span id="submitText">Daftar Akun</span>
                            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="mt-8 text-center">
                <p class="text-sm font-semibold text-slate-400">
                    Sudah memiliki akun? 
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-slate-900 transition-colors ml-1">Masuk Disini</a>
                </p>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let isSubmitting = false;
        const form = document.getElementById('registerForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');

        form.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }

            const password = document.getElementById('password').value;
            const confirmation = document.getElementById('password_confirmation').value;

            if (password !== confirmation) {
                e.preventDefault();
                alert('Password tidak cocok!');
                return false;
            }

            isSubmitting = true;
            submitBtn.disabled = true;
            submitText.textContent = 'Mendaftar...';
            
            setTimeout(() => {
                isSubmitting = false;
                submitBtn.disabled = false;
                submitText.textContent = 'Daftar Akun';
            }, 15000);
        });

        function previewImage(input, previewId, placeholderId) {
            const preview = document.getElementById(previewId);
            const placeholder = document.getElementById(placeholderId);
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @endpush
@endsection
