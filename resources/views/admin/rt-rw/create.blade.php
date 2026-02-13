@extends('layouts.app-tailwind')

@section('title', 'Tambah Pejabat Baru - SIAP SK')

@section('content')
    <div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-8 md:mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div>
                 <nav class="flex text-[10px] md:text-xs font-semibold text-slate-500 mb-2 uppercase tracking-widest">
                    <a href="{{ route('admin.rt-rw.index') }}" class="hover:text-indigo-600 transition-colors">Otoritas Wilayah</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-indigo-600">Registrasi Pejabat</span>
                </nav>
                <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">Tambah Pejabat RT/RW</h1>
                <p class="text-[10px] md:text-sm text-slate-500 mt-1">Mendaftarkan data ketua RT atau RW baru.</p>
            </div>

            <a href="{{ route('admin.rt-rw.index') }}"
                class="inline-flex items-center px-4 py-2 md:px-5 md:py-2.5 bg-white border border-slate-200 text-slate-700 font-semibold rounded-lg text-xs md:text-sm hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
        </div>

        <!-- Main Form -->
        <form action="{{ route('admin.rt-rw.store') }}" method="POST" class="space-y-6 md:space-y-8">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8">
                <!-- Left Column: Core Data -->
                <div class="lg:col-span-8 space-y-6 md:space-y-8">
                    
                    <!-- Authority Type -->
                    <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-8 shadow-sm">
                        <div class="flex items-center gap-3 mb-4 md:mb-6 pb-3 md:pb-4 border-b border-slate-100">
                             <div class="h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <i class="fa-solid fa-sitemap"></i>
                            </div>
                            <h3 class="text-xs md:text-base font-bold text-slate-900 uppercase tracking-widest">Klasifikasi Otoritas</h3>
                        </div>

                         <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="role" value="rt" class="peer hidden" onchange="checkNumber()" {{ old('role', 'rt') == 'rt' ? 'checked' : '' }}>
                                <div class="p-4 md:p-6 border border-slate-200 rounded-xl peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition-all flex items-center gap-4 hover:border-indigo-300">
                                    <div class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-slate-100 peer-checked:bg-white peer-checked:text-indigo-600 flex items-center justify-center text-slate-500 transition-colors shadow-sm">
                                        <i class="fa-solid fa-house-user text-base md:text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] md:text-xs font-semibold text-slate-500 peer-checked:text-indigo-600 uppercase tracking-widest">Level Otoritas</span>
                                        <span class="block text-xs md:text-base font-bold text-slate-900 uppercase tracking-tight">Ketua RT</span>
                                    </div>
                                    <div class="absolute top-3 md:top-4 right-3 md:right-4 text-indigo-600 opacity-0 peer-checked:opacity-100 transition-opacity">
                                        <i class="fa-solid fa-circle-check text-sm md:text-base"></i>
                                    </div>
                                </div>
                            </label>

                            <label class="relative cursor-pointer group">
                                <input type="radio" name="role" value="rw" class="peer hidden" onchange="checkNumber()" {{ old('role') == 'rw' ? 'checked' : '' }}>
                                <div class="p-4 md:p-6 border border-slate-200 rounded-xl peer-checked:border-emerald-600 peer-checked:bg-emerald-50 transition-all flex items-center gap-4 hover:border-emerald-300">
                                    <div class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-slate-100 peer-checked:bg-white peer-checked:text-emerald-600 flex items-center justify-center text-slate-500 transition-colors shadow-sm">
                                        <i class="fa-solid fa-building-user text-base md:text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] md:text-xs font-semibold text-slate-500 peer-checked:text-emerald-600 uppercase tracking-widest">Level Otoritas</span>
                                        <span class="block text-xs md:text-base font-bold text-slate-900 uppercase tracking-tight">Ketua RW</span>
                                    </div>
                                    <div class="absolute top-3 md:top-4 right-3 md:right-4 text-emerald-600 opacity-0 peer-checked:opacity-100 transition-opacity">
                                        <i class="fa-solid fa-circle-check text-sm md:text-base"></i>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Personal Info -->
                    <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-8 shadow-sm">
                        <div class="flex items-center gap-3 mb-4 md:mb-6 pb-3 md:pb-4 border-b border-slate-100">
                             <div class="h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <i class="fa-regular fa-id-card"></i>
                            </div>
                            <h3 class="text-xs md:text-base font-bold text-slate-900 uppercase tracking-widest">Identitas Pejabat</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:gap-6">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6">
                                <div class="md:col-span-1 space-y-2">
                                    <label for="number" class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider">Nomor <span class="id-label">RT</span> <span class="text-rose-500">*</span></label>
                                    <div class="flex rounded-lg shadow-sm">
                                        <span class="inline-flex items-center px-3 md:px-4 rounded-l-lg border border-r-0 border-slate-300 bg-slate-100 text-slate-500 text-xs md:text-sm font-bold id-prefix">RT</span>
                                        <input type="number" name="number" id="number" value="{{ old('number') }}" min="1" max="999" placeholder="001"
                                            class="flex-1 min-w-0 block w-full px-3 py-2 md:px-4 md:py-2.5 rounded-none rounded-r-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-xs md:text-sm transition-all" required>
                                    </div>
                                    @error('number') <p class="text-[10px] md:text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="md:col-span-3 space-y-2">
                                    <label for="name" class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Lengkap <span class="text-rose-500">*</span></label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso"
                                        class="w-full px-3 py-2 md:px-4 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                     @error('name') <p class="text-[10px] md:text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                                <div class="space-y-2">
                                    <label for="phone" class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider">No. Telepon / WhatsApp</label>
                                    <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                                        class="w-full px-3 py-2 md:px-4 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                                    @error('phone') <p class="text-[10px] md:text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-2">
                                     <label for="email" class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider">Email Login <span class="text-rose-500">*</span></label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="email@contoh.com"
                                        class="w-full px-3 py-2 md:px-4 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all" required>
                                    @error('email') <p class="text-[10px] md:text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Account Security -->
                <div class="lg:col-span-4 space-y-6 md:space-y-8">
                     <!-- Info Box -->
                     <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 md:p-6 text-blue-800">
                        <h4 class="font-bold text-xs md:text-sm mb-2 uppercase tracking-wide"><i class="fa-solid fa-circle-info mr-2"></i>Informasi Akun</h4>
                        <p class="text-[10px] md:text-xs leading-relaxed opacity-80">
                            Akun pejabat akan otomatis dibuat berdasarkan informasi ini. Email dan Password digunakan untuk login ke dashboard Admin/RT/RW.
                        </p>
                    </div>

                    <!-- Security -->
                    <div class="bg-white border border-slate-200 rounded-xl p-5 md:p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-4 md:mb-6 pb-3 md:pb-4 border-b border-slate-100">
                            <div class="h-8 w-8 rounded-lg bg-rose-50 flex items-center justify-center text-rose-600">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                             <h3 class="text-xs md:text-base font-bold text-slate-900 uppercase tracking-widest">Keamanan</h3>
                        </div>

                         <div class="space-y-4 md:space-y-6">
                            <div class="space-y-2">
                                <label for="password" class="text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider">Password <span class="text-rose-500">*</span></label>
                                <input type="password" name="password" id="password"
                                    class="w-full px-3 py-2 md:px-4 md:py-2.5 bg-white border border-slate-300 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all shadow-sm"
                                    placeholder="••••••••" required>
                                 @error('password') <p class="text-[10px] md:text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                             <!-- Note: No confirmation needed for admin creation usually, but can add if requested. Keeping it simple. -->
                         </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 md:py-3 bg-indigo-600 text-white text-xs md:text-sm font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 uppercase tracking-widest">
                        Simpan Data Pejabat <i class="fa-solid fa-check ml-2"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        function checkNumber() {
            const role = document.querySelector('input[name="role"]:checked').value;
            const labels = document.querySelectorAll('.id-label');
            const prefixes = document.querySelectorAll('.id-prefix');
            
            labels.forEach(el => el.textContent = role.toUpperCase());
            prefixes.forEach(el => el.textContent = role.toUpperCase());
        }
        
        // Init
        document.addEventListener('DOMContentLoaded', checkNumber);
    </script>
    @endpush
@endsection
