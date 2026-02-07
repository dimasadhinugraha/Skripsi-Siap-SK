@extends('layouts.app-tailwind')

@section('title', 'Pengaturan Profil - SIAP SK')

@section('content')
    <div class="max-w-4xl mx-auto py-12 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="mb-12 border-b border-slate-100 pb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Profil</h1>
                <p class="text-slate-500 text-sm mt-1">Kelola informasi akun dan keamanan Anda.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="h-12 w-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                    <i class="fa-solid fa-user-gear text-lg"></i>
                </div>
            </div>
        </div>

        @if (session('status'))
            <div
                class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-300">
                <i class="fa-solid fa-circle-check text-emerald-500"></i>
                <p class="text-sm font-semibold text-emerald-800">{{ session('status') }}</p>
            </div>
        @endif

        <div class="space-y-16">
            <!-- Section: Profile Photo -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="md:col-span-1">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Foto Profil</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">Perbarui foto profil Anda. Gunakan foto yang
                        jelas untuk memudahkan verifikasi.</p>
                </div>
                <div class="md:col-span-2">
                    <div class="bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
                        <form action="{{ route('profile.upload-photo') }}" method="POST" enctype="multipart/form-data"
                            class="flex items-center gap-8">
                            @csrf
                            <div class="relative group" x-data="{ photoPreview: null }">
                                <div class="h-24 w-24 rounded-2xl bg-slate-50 border border-slate-200 overflow-hidden">
                                    <template x-if="!photoPreview">
                                        @if(auth()->user()->profile_photo)
                                            <img src="{{ secure_file_url(auth()->user()->profile_photo, 'profile-photo') }}"
                                                class="h-full w-full object-cover">
                                        @else
                                            <div
                                                class="h-full w-full flex items-center justify-center text-slate-300 text-3xl font-bold bg-slate-100">
                                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </template>
                                    <template x-if="photoPreview">
                                        <img :src="photoPreview" class="h-full w-full object-cover">
                                    </template>
                                </div>
                                <label for="profile_photo"
                                    class="absolute -bottom-2 -right-2 h-8 w-8 rounded-lg bg-white border border-slate-200 shadow-sm flex items-center justify-center text-slate-500 cursor-pointer hover:bg-slate-50 transition-all">
                                    <i class="fa-solid fa-camera text-xs"></i>
                                    <input type="file" name="profile_photo" id="profile_photo" class="hidden"
                                        accept="image/*"
                                        @change="const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL($event.target.files[0]);">
                                </label>
                            </div>
                            <div class="flex-1">
                                <button type="submit"
                                    class="px-5 py-2.5 bg-slate-900 text-white rounded-lg text-xs font-bold uppercase tracking-wide hover:bg-slate-800 transition-all active:scale-95">
                                    Unggah Foto
                                </button>
                                <p class="text-[10px] text-slate-400 mt-3 font-medium italic">JPG, PNG atau JPEG. Maks 2MB.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Section: Personal Info -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="md:col-span-1">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Informasi Personal</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">Update nama dan email Anda. NIK tetap terkunci
                        demi keamanan.</p>
                </div>
                <div class="md:col-span-2">
                    <div class="bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
                        <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PATCH')

                            <div class="space-y-4">
                                <div>
                                    <label for="name"
                                        class="block text-xs font-bold text-slate-600 mb-2 uppercase tracking-wide">Nama
                                        Lengkap</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}"
                                        required
                                        class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-sm">
                                </div>

                                <div>
                                    <label for="email"
                                        class="block text-xs font-bold text-slate-600 mb-2 uppercase tracking-wide">Alamat
                                        Email</label>
                                    <input type="email" name="email" id="email"
                                        value="{{ old('email', auth()->user()->email) }}" required
                                        class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-sm">
                                </div>

                                <div>
                                    <label for="nik"
                                        class="block text-xs font-bold text-slate-600 mb-2 uppercase tracking-wide">NIK
                                        (Sesuai KTP)</label>
                                    <div class="relative">
                                        <input type="text" id="nik" value="{{ auth()->user()->nik }}" readonly
                                            class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 font-mono font-bold text-slate-500 cursor-not-allowed text-sm">
                                        <i
                                            class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 flex justify-end">
                                <button type="submit"
                                    class="px-6 py-2.5 bg-slate-900 text-white rounded-lg text-xs font-bold uppercase tracking-wide hover:bg-slate-800 transition-all active:scale-95">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Section: Password -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="md:col-span-1">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Keamanan Akun</h3>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">Ubah kata sandi Anda secara berkala untuk menjaga
                        keamanan akun.</p>
                </div>
                <div class="md:col-span-2">
                    <div class="bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
                        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PATCH')

                            <div class="space-y-4">
                                <div>
                                    <label for="current_password"
                                        class="block text-xs font-bold text-slate-600 mb-2 uppercase tracking-wide">Kata
                                        Sandi Saat Ini</label>
                                    <input type="password" name="current_password" id="current_password" required
                                        class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-sm">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="password"
                                            class="block text-xs font-bold text-slate-600 mb-2 uppercase tracking-wide">Sandi
                                            Baru</label>
                                        <input type="password" name="password" id="password" required
                                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-sm">
                                    </div>
                                    <div>
                                        <label for="password_confirmation"
                                            class="block text-xs font-bold text-slate-600 mb-2 uppercase tracking-wide">Konfirmasi
                                            Sandi</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            required
                                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-50/50 transition-all font-semibold text-sm">
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 flex justify-end">
                                <button type="submit"
                                    class="px-6 py-2.5 bg-rose-600 text-white rounded-lg text-xs font-bold uppercase tracking-wide hover:bg-rose-700 transition-all active:scale-95">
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