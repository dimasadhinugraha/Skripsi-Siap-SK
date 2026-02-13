@extends('layouts.app-tailwind')

@section('title', 'Pengaturan Profil - SIAP SK')

@section('content')
    <div class="max-w-4xl mx-auto py-6 md:py-12 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="mb-6 md:mb-12 border-b border-slate-100 pb-4 md:pb-8 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Profil</h1>
                <p class="text-slate-500 text-xs md:text-sm mt-1">Kelola informasi akun dan keamanan Anda.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                    <i class="fa-solid fa-user-gear text-base md:text-lg"></i>
                </div>
            </div>
        </div>

        @if (session('status'))
            <div
                class="mb-4 md:mb-8 p-3 md:p-4 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-300">
                <i class="fa-solid fa-circle-check text-emerald-500"></i>
                <p class="text-xs md:text-sm font-semibold text-emerald-800">{{ session('status') }}</p>
            </div>
        @endif

        <div class="space-y-8 md:space-y-16">
            <!-- Section: Profile Photo -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-10">
                <div class="md:col-span-1">
                    <h3 class="text-xs md:text-sm font-bold text-slate-900 uppercase tracking-wider">Foto Profil</h3>
                    <p class="text-[10px] md:text-xs text-slate-500 mt-2 leading-relaxed">Perbarui foto profil Anda. Gunakan foto yang
                        jelas untuk memudahkan verifikasi.</p>
                </div>
                <div class="md:col-span-2">
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 md:p-8 shadow-sm">
                        <form action="{{ route('profile.upload-photo') }}" method="POST" enctype="multipart/form-data"
                            class="flex items-center gap-4 md:gap-8">
                            @csrf
                            <div class="relative group" x-data="{ photoPreview: null }">
                                <div class="h-16 w-16 md:h-24 md:w-24 rounded-2xl bg-slate-50 border border-slate-200 overflow-hidden">
                                    <template x-if="!photoPreview">
                                        @if(auth()->user()->profile_photo)
                                            <img src="{{ secure_file_url(auth()->user()->profile_photo, 'profile-photo') }}"
                                                class="h-full w-full object-cover">
                                        @else
                                            <div
                                                class="h-full w-full flex items-center justify-center text-slate-300 text-xl md:text-3xl font-bold bg-slate-100">
                                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </template>
                                    <template x-if="photoPreview">
                                        <img :src="photoPreview" class="h-full w-full object-cover">
                                    </template>
                                </div>
                                <label for="profile_photo"
                                    class="absolute -bottom-2 -right-2 h-6 w-6 md:h-8 md:w-8 rounded-lg bg-white border border-slate-200 shadow-sm flex items-center justify-center text-slate-500 cursor-pointer hover:bg-slate-50 transition-all">
                                    <i class="fa-solid fa-camera text-[10px] md:text-xs"></i>
                                    <input type="file" name="profile_photo" id="profile_photo" class="hidden"
                                        accept="image/*"
                                        @change="const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL($event.target.files[0]);">
                                </label>
                            </div>
                            <div class="flex-1">
                                <button type="submit"
                                    class="px-4 py-2 md:px-5 md:py-2.5 bg-slate-900 text-white rounded-lg text-[10px] md:text-xs font-bold uppercase tracking-wide hover:bg-slate-800 transition-all active:scale-95">
                                    Unggah Foto
                                </button>
                                <p class="text-[10px] text-slate-400 mt-2 md:mt-3 font-medium italic">JPG, PNG atau JPEG. Maks 2MB.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Section: Personal Info -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-10">
                <div class="md:col-span-1">
                    <h3 class="text-xs md:text-sm font-bold text-slate-900 uppercase tracking-wider">Informasi Personal</h3>
                    <p class="text-[10px] md:text-xs text-slate-500 mt-2 leading-relaxed">Update nama dan email Anda. NIK tetap terkunci
                        demi keamanan.</p>
                </div>
                <div class="md:col-span-2">
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 md:p-8 shadow-sm">
                        <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PATCH')

                            @if(auth()->user()->biodata)
                                @if(auth()->user()->biodata->is_verified)
                                    <div class="mb-6 p-3 md:p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3">
                                        <div class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-emerald-100 flex items-center justify-center">
                                            <i class="fa-solid fa-badge-check text-emerald-600 text-base md:text-lg"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-[10px] md:text-xs font-bold text-emerald-900 uppercase tracking-widest">Biodata Terverifikasi</p>
                                            <p class="text-[10px] md:text-xs text-emerald-700 mt-0.5">
                                                Diverifikasi pada {{ auth()->user()->biodata->verified_at?->format('d M Y H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-6 p-3 md:p-4 bg-amber-50 border border-amber-200 rounded-xl flex items-center gap-3">
                                        <div class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-amber-100 flex items-center justify-center">
                                            <i class="fa-solid fa-clock text-amber-600 text-base md:text-lg"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-[10px] md:text-xs font-bold text-amber-900 uppercase tracking-widest">Menunggu Verifikasi</p>
                                            <p class="text-[10px] md:text-xs text-amber-700 mt-0.5">
                                                Biodata Anda sedang dalam proses verifikasi admin
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <div class="mb-6 p-3 md:p-4 bg-rose-50 border border-rose-200 rounded-xl flex items-center gap-3">
                                    <div class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-rose-100 flex items-center justify-center">
                                        <i class="fa-solid fa-exclamation-triangle text-rose-600 text-base md:text-lg"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-[10px] md:text-xs font-bold text-rose-900 uppercase tracking-widest">Biodata Belum Lengkap</p>
                                        <p class="text-[10px] md:text-xs text-rose-700 mt-0.5">
                                            Silakan lengkapi biodata Anda untuk dapat mengajukan surat
                                        </p>
                                    </div>
                                </div>
                            @endif

                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                     <div>
                                        <label for="name"
                                            class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Nama Lengkap</label>
                                        <div class="relative">
                                            <input type="text" value="{{ auth()->user()->name }}" readonly
                                                class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-semibold text-slate-500 cursor-not-allowed text-xs md:text-sm">
                                            <i class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] md:text-xs"></i>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="username"
                                            class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Username</label>
                                        <input type="text" name="username" id="username" value="{{ old('username', auth()->user()->username) }}" required
                                            class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-xs md:text-sm">
                                    </div>
                                </div>

                                <div>
                                    <label for="email"
                                        class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Alamat
                                        Email</label>
                                    <input type="email" name="email" id="email"
                                        value="{{ old('email', auth()->user()->email) }}" required
                                        class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-xs md:text-sm">
                                </div>

                                <div>
                                    <label for="nik"
                                        class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">NIK
                                        (Sesuai KTP)</label>
                                    <div class="relative">
                                        <input type="text" id="nik" value="{{ auth()->user()->nik }}" readonly
                                            class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-mono font-bold text-slate-500 cursor-not-allowed text-xs md:text-sm">
                                        <i
                                            class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] md:text-xs"></i>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                     <div>
                                        <label for="gender"
                                            class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Jenis Kelamin</label>
                                        <div class="relative">
                                            <input type="text" value="{{ auth()->user()->biodata?->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}" readonly
                                                class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-semibold text-slate-500 cursor-not-allowed text-xs md:text-sm">
                                            <i class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] md:text-xs"></i>
                                        </div>
                                    </div>
                                    
                                     <div>
                                        <label for="agama"
                                            class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Agama</label>
                                        <div class="relative">
                                            <input type="text" value="{{ auth()->user()->biodata?->agama }}" readonly
                                                class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-semibold text-slate-500 cursor-not-allowed text-xs md:text-sm">
                                            <i class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] md:text-xs"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                     <div>
                                        <label for="birth_date"
                                            class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Tanggal Lahir</label>
                                        <div class="relative">
                                            <input type="text" value="{{ auth()->user()->biodata?->birth_date?->format('d F Y') }}" readonly
                                                class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-semibold text-slate-500 cursor-not-allowed text-xs md:text-sm">
                                            <i class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] md:text-xs"></i>
                                        </div>
                                    </div>

                                     <div>
                                        <label for="phone"
                                            class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">No. Telepon / WhatsApp</label>
                                        <div class="relative">
                                            <input type="text" value="{{ auth()->user()->biodata?->phone }}" readonly
                                                class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-semibold text-slate-500 cursor-not-allowed text-xs md:text-sm">
                                            <i class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] md:text-xs"></i>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="address"
                                        class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Alamat Lengkap</label>
                                    <div class="relative">
                                        <textarea readonly rows="3"
                                            class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-semibold text-slate-500 cursor-not-allowed text-xs md:text-sm resize-none">{{ auth()->user()->biodata?->address }}</textarea>
                                        <i class="fa-solid fa-lock absolute right-4 top-4 text-slate-300 text-[10px] md:text-xs"></i>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">RT</label>
                                        <div class="relative">
                                            <input type="text" value="{{ auth()->user()->biodata?->rt_code ?? '-' }}" readonly
                                                class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-mono font-bold text-slate-500 cursor-not-allowed text-xs md:text-sm">
                                            <i class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] md:text-xs"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">RW</label>
                                        <div class="relative">
                                            <input type="text" value="{{ auth()->user()->biodata?->rw_code ?? '-' }}" readonly
                                                class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-mono font-bold text-slate-500 cursor-not-allowed text-xs md:text-sm">
                                            <i class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] md:text-xs"></i>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="kk_number"
                                        class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Nomor Kartu Keluarga (KK)</label>
                                    <div class="relative">
                                        <input type="text" id="kk_number" value="{{ auth()->user()->biodata?->kk_number ?? '-' }}" readonly
                                            class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-100 border border-slate-200 font-mono font-bold text-slate-500 cursor-not-allowed text-xs md:text-sm">
                                        <i class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] md:text-xs"></i>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Foto KTP</label>
                                        @if(auth()->user()->biodata?->ktp_photo)
                                            <div class="relative group">
                                                <img src="{{ secure_file_url(auth()->user()->biodata->ktp_photo, 'ktp') }}" 
                                                    alt="Foto KTP" 
                                                    class="w-full h-32 md:h-40 object-cover rounded-xl border-2 border-slate-200">
                                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all rounded-xl flex items-center justify-center">
                                                    <a href="{{ secure_file_url(auth()->user()->biodata->ktp_photo, 'ktp') }}" 
                                                        target="_blank"
                                                        class="opacity-0 group-hover:opacity-100 transition-opacity px-3 py-1.5 md:px-4 md:py-2 bg-white text-slate-900 rounded-lg text-[10px] md:text-xs font-bold">
                                                        <i class="fa-solid fa-eye mr-2"></i>Lihat
                                                    </a>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-full h-32 md:h-40 rounded-xl bg-slate-100 border-2 border-dashed border-slate-300 flex items-center justify-center">
                                                <div class="text-center">
                                                    <i class="fa-solid fa-id-card text-2xl md:text-3xl text-slate-300 mb-2"></i>
                                                    <p class="text-[10px] md:text-xs text-slate-400 font-semibold">Foto KTP belum diunggah</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div>
                                        <label class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Foto Kartu Keluarga</label>
                                        @if(auth()->user()->biodata?->kk_photo)
                                            <div class="relative group">
                                                <img src="{{ secure_file_url(auth()->user()->biodata->kk_photo, 'kk') }}" 
                                                    alt="Foto KK" 
                                                    class="w-full h-32 md:h-40 object-cover rounded-xl border-2 border-slate-200">
                                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all rounded-xl flex items-center justify-center">
                                                    <a href="{{ secure_file_url(auth()->user()->biodata->kk_photo, 'kk') }}" 
                                                        target="_blank"
                                                        class="opacity-0 group-hover:opacity-100 transition-opacity px-3 py-1.5 md:px-4 md:py-2 bg-white text-slate-900 rounded-lg text-[10px] md:text-xs font-bold">
                                                        <i class="fa-solid fa-eye mr-2"></i>Lihat
                                                    </a>
                                                </div>
                                            </div>
                                        @else
                                            <div class="w-full h-32 md:h-40 rounded-xl bg-slate-100 border-2 border-dashed border-slate-300 flex items-center justify-center">
                                                <div class="text-center">
                                                    <i class="fa-solid fa-id-card-clip text-2xl md:text-3xl text-slate-300 mb-2"></i>
                                                    <p class="text-[10px] md:text-xs text-slate-400 font-semibold">Foto KK belum diunggah</p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 flex justify-end">
                                <button type="submit"
                                    class="px-5 py-2 md:px-6 md:py-2.5 bg-slate-900 text-white rounded-lg text-[10px] md:text-xs font-bold uppercase tracking-wide hover:bg-slate-800 transition-all active:scale-95">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Section: Password -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-10">
                <div class="md:col-span-1">
                    <h3 class="text-xs md:text-sm font-bold text-slate-900 uppercase tracking-wider">Keamanan Akun</h3>
                    <p class="text-[10px] md:text-xs text-slate-500 mt-2 leading-relaxed">Ubah kata sandi Anda secara berkala untuk menjaga
                        keamanan akun.</p>
                </div>
                <div class="md:col-span-2">
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 md:p-8 shadow-sm">
                        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PATCH')

                            <div class="space-y-4">
                                <div>
                                    <label for="current_password"
                                        class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Kata
                                        Sandi Saat Ini</label>
                                    <input type="password" name="current_password" id="current_password" required
                                        class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-xs md:text-sm">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="password"
                                            class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Sandi
                                            Baru</label>
                                        <input type="password" name="password" id="password" required
                                            class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-xs md:text-sm">
                                    </div>
                                    <div>
                                        <label for="password_confirmation"
                                            class="block text-[10px] md:text-xs font-bold text-slate-600 mb-1.5 md:mb-2 uppercase tracking-wide">Konfirmasi
                                            Sandi</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            required
                                            class="w-full px-3 py-2 md:px-4 md:py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-xs md:text-sm">
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 flex justify-end">
                                <button type="submit"
                                    class="px-5 py-2 md:px-6 md:py-2.5 bg-rose-600 text-white rounded-lg text-[10px] md:text-xs font-bold uppercase tracking-wide hover:bg-rose-700 transition-all active:scale-95">
                                    Ganti Kata Sandi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection