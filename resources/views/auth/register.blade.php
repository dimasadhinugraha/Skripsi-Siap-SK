@extends('layouts.public-tailwind')

@section('title', 'Daftar - SIAP SK Desa Ciasmara')

@section('content')
    <div class="min-h-screen relative bg-slate-900 flex flex-col items-center justify-center p-4 py-8 md:p-6 overflow-hidden">
        <!-- Background Image with Overlay (Mirrored from Welcome) -->
        <div class="absolute inset-0 z-0 text-center">
            <img src="{{ asset('images/desaciasmara.jpg') }}" alt="Desa Ciasmara"
                class="w-full h-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/80 to-slate-900/90"></div>
        </div>

        <div class="relative z-10 w-full max-w-4xl">
            <!-- Header Section (Mirrored from Welcome) -->
            <div class="flex flex-col items-center mb-8 text-center">
                <nav class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('images/ciasmara.png') }}" alt="Logo Kabupaten" class="h-10 md:h-14 w-auto">
                    <div class="h-8 w-px bg-white/20"></div>
                    <div class="text-left">
                        <p class="text-[8px] md:text-[9px] font-black uppercase tracking-[0.3em] text-indigo-400 leading-none mb-1">
                            Pemerintah Kabupaten Bogor</p>
                        <p class="text-[10px] md:text-[11px] font-bold text-white uppercase tracking-widest leading-none">Desa Ciasmara
                        </p>
                    </div>
                </nav>
                <h1 class="text-xl md:text-3xl font-outfit font-black text-white tracking-tight uppercase">
                    Registrasi <span class="text-indigo-400">Warga.</span>
                </h1>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1.5 italic">Lengkapi Data Diri Pelayanan Digital</p>
            </div>

            <!-- Register Card -->
            <div class="bg-white rounded-[1.5rem] md:rounded-[2rem] shadow-2xl overflow-hidden border border-white/10">
                <div class="p-6 md:p-10">
                    @if($errors->any())
                        <div class="bg-rose-50 border border-rose-100 rounded-xl p-4 mb-6">
                            <ul class="space-y-1">
                                @foreach($errors->all() as $error)
                                    <li class="text-[8px] md:text-[10px] font-black text-rose-800 uppercase tracking-widest italic">! {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" id="registerForm" class="space-y-6 md:space-y-8">
                        @csrf
                        <input type="hidden" name="submission_token" value="{{ session('register_submission_token', Str::random(40)) }}">

                        <!-- Identitas Diri -->
                        <div class="space-y-4 md:space-y-6">
                            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                                <h3 class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-[0.2em] italic">01. Identitas Diri</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                                <div class="space-y-1.5">
                                    <label for="nik" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">NIK</label>
                                    <input type="text" name="nik" id="nik" maxlength="16" pattern="[0-9]{16}" value="{{ old('nik') }}"
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                        placeholder="16 digit NIK" required>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="name" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Nama Lengkap</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                        placeholder="Sesuai KTP" required>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="birth_date" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Tanggal Lahir</label>
                                    <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date') }}" max="{{ date('Y-m-d', strtotime('-18 years')) }}"
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                        required>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="gender" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Jenis Kelamin</label>
                                    <select name="gender" id="gender" required
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 outline-none text-xs md:text-sm">
                                        <option value="">Pilih...</option>
                                        <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="agama" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Agama</label>
                                    <select name="agama" id="agama" required
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 outline-none text-xs md:text-sm">
                                        <option value="">Pilih Agama...</option>
                                        <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                    </select>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="phone" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Nomor HP</label>
                                    <input type="tel" name="phone" id="phone" pattern="[0-9]{10,15}" value="{{ old('phone') }}"
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                        placeholder="0812345xxx" required>
                                </div>

                                <div class="space-y-1.5 md:col-span-2">
                                    <label for="address" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Alamat Domisili</label>
                                    <textarea name="address" id="address" rows="2" required
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none resize-none text-xs md:text-sm"
                                        placeholder="Alamat lengkap sesuai KTP">{{ old('address') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Data Keluarga -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                                <h3 class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-[0.2em] italic">02. Data Keluarga</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                                <div class="space-y-1.5">
                                    <label for="kk_number" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Nomor KK</label>
                                    <input type="text" name="kk_number" id="kk_number" maxlength="16" pattern="[0-9]{16}" value="{{ old('kk_number') }}"
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                        placeholder="16 digit nomor KK" required>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-1.5">
                                        <label for="rt" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">RT</label>
                                        <select name="rt" id="rt" required
                                            class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 outline-none text-xs md:text-sm">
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

                                    <div class="space-y-1.5">
                                        <label for="rw" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">RW</label>
                                        <select name="rw" id="rw" required
                                            class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 outline-none text-xs md:text-sm">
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
                            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                                <h3 class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-[0.2em] italic">03. Informasi Akun</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                                <div class="space-y-1.5 md:col-span-2">
                                    <label for="username" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Username</label>
                                    <input type="text" name="username" id="username" value="{{ old('username') }}" 
                                        pattern="[a-z0-9_]{3,20}" minlength="3" maxlength="20"
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                        placeholder="username (huruf kecil, angka, underscore)" required>
                                    <p class="text-[8px] md:text-[9px] text-slate-400 font-semibold ml-1 mt-1">Hanya huruf kecil, angka, dan underscore. Min 3, max 20 karakter.</p>
                                </div>

                                <div class="space-y-1.5 md:col-span-2">
                                    <label for="email" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                        placeholder="nama@email.com" required>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="password" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Password</label>
                                    <div class="relative" x-data="{ show: false }">
                                        <input :type="show ? 'text' : 'password'" name="password" id="password" minlength="8"
                                            class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                            placeholder="Min. 8 karakter" required>
                                        <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 transition-colors">
                                            <i class="fa-solid text-[10px]" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="password_confirmation" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Konfirmasi</label>
                                    <div class="relative" x-data="{ show: false }">
                                        <input :type="show ? 'text' : 'password'" name="password_confirmation" id="password_confirmation"
                                            class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                            placeholder="Ulangi password" required>
                                        <button type="button" @click="show = !show" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 transition-colors">
                                            <i class="fa-solid text-[10px]" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dokumen Pendukung -->
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                                <h3 class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-[0.2em] italic">04. Dokumen Pendukung</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                                <div class="space-y-2">
                                    <label for="ktp_photo" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Foto KTP</label>
                                    <label for="ktp_photo" class="block cursor-pointer">
                                        <div class="relative h-32 md:h-40 bg-slate-50 border border-dashed border-slate-200 rounded-xl hover:border-indigo-300 transition-all overflow-hidden group">
                                            <img id="ktpPreview" class="hidden w-full h-full object-cover">
                                            <div id="ktpPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 group-hover:text-indigo-500 transition-colors">
                                                <i class="fa-solid fa-cloud-arrow-up text-xl mb-2"></i>
                                                <span class="text-[8px] font-black uppercase tracking-widest italic">Pilih File</span>
                                            </div>
                                        </div>
                                        <input type="file" name="ktp_photo" id="ktp_photo" class="hidden" accept="image/*" required onchange="previewImage(this, 'ktpPreview', 'ktpPlaceholder')">
                                    </label>
                                </div>

                                <div class="space-y-2">
                                    <label for="kk_photo" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Foto KK</label>
                                    <label for="kk_photo" class="block cursor-pointer">
                                        <div class="relative h-32 md:h-40 bg-slate-50 border border-dashed border-slate-200 rounded-xl hover:border-indigo-300 transition-all overflow-hidden group">
                                            <img id="kkPreview" class="hidden w-full h-full object-cover">
                                            <div id="kkPlaceholder" class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 group-hover:text-indigo-500 transition-colors">
                                                <i class="fa-solid fa-cloud-arrow-up text-xl mb-2"></i>
                                                <span class="text-[8px] font-black uppercase tracking-widest italic">Pilih File</span>
                                            </div>
                                        </div>
                                        <input type="file" name="kk_photo" id="kk_photo" class="hidden" accept="image/*" required onchange="previewImage(this, 'kkPreview', 'kkPlaceholder')">
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="flex items-start ml-1 py-1">
                            <label class="relative flex items-start cursor-pointer group">
                                <div class="relative flex items-center justify-center mt-1">
                                    <input id="terms" name="terms" type="checkbox" class="sr-only peer" required>
                                    <div class="w-4 h-4 bg-slate-50 border-2 border-slate-200 rounded-md peer-checked:bg-indigo-600 peer-checked:border-indigo-600 transition-all duration-200 group-hover:border-indigo-400"></div>
                                    <div class="absolute flex items-center justify-center text-white opacity-0 peer-checked:opacity-100 transition-all duration-200 scale-50 peer-checked:scale-100">
                                        <i class="fa-solid fa-check text-[8px]"></i>
                                    </div>
                                </div>
                                <span class="ml-3 text-[9px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest leading-relaxed group-hover:text-slate-700 transition-colors">
                                    Saya menyatakan data di atas benar & setuju dengan <a href="#" class="text-indigo-600 hover:text-indigo-800 underline decoration-indigo-200">Syarat & Ketentuan</a>.
                                </span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submitBtn"
                            class="w-full py-4 bg-indigo-600 text-white font-black rounded-xl hover:bg-indigo-500 transition-all shadow-xl shadow-indigo-900/20 flex items-center justify-center gap-3 group uppercase text-[10px] md:text-[11px] tracking-widest">
                            <span id="submitText">Daftar Akun Sekarang</span>
                            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="mt-8 text-center space-y-3">
                <p class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    Sudah memiliki akun warga?
                    <a href="{{ route('login') }}"
                        class="text-indigo-400 hover:text-white transition-colors ml-1 border-b border-indigo-400/30">Masuk Disini</a>
                </p>
                <a href="{{ url('/') }}" class="inline-flex text-[9px] font-black text-slate-500 uppercase tracking-widest hover:text-white transition-all gap-2 items-center justify-center">
                    <i class="fa-solid fa-arrow-left text-[8px]"></i> Kembali ke Beranda
                </a>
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
                submitText.textContent = 'Daftar Akun Sekarang';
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
