@extends('layouts.app-tailwind')

@section('title', 'Ubah Pejabat - SIAP SK')

@section('content')
    <div class="max-w-4xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header & Breadcrumb -->
        <div class="py-6 md:py-8 border-b border-slate-200 mb-8 md:mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <nav class="flex text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">
                    <a href="{{ route('admin.rt-rw.index') }}" class="hover:text-blue-600 transition-colors">Otoritas
                        Wilayah</a>
                    <span class="mx-2 md:mx-3 text-slate-300">/</span>
                    <span class="text-slate-900">Ubah Data Pejabat</span>
                </nav>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 tracking-tight">Edit Profil Pejabat
                    {{ strtoupper($rtRw->type) }}
                </h1>
            </div>

            <a href="{{ route('admin.rt-rw.index') }}"
                class="inline-flex items-center px-4 py-2 md:px-5 md:py-2.5 bg-white border border-slate-200 text-slate-600 font-semibold rounded-lg text-xs uppercase tracking-wider hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <!-- Main Form Container -->
        <div class="bg-white border border-slate-200 rounded-xl md:rounded-2xl shadow-sm overflow-hidden">
            <!-- Top Status Indicator -->
            <div class="bg-slate-50 border-b border-slate-100 px-5 py-3 md:px-10 md:py-4 flex flex-wrap gap-6 md:gap-10">
                <div class="space-y-0.5">
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] block">ID Pejabat</span>
                    <span
                        class="text-[10px] md:text-xs font-mono font-bold text-slate-700">{{ strtoupper($rtRw->type) }}-{{ str_pad($rtRw->number, 3, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="space-y-0.5">
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.2em] block">Status Akun</span>
                    @if($rtRw->user && $rtRw->user->hasVerifiedEmail() && $rtRw->user->is_approved)
                        <span
                            class="inline-flex items-center gap-1.5 text-[9px] md:text-[10px] font-bold text-emerald-600 uppercase tracking-wider">
                            <span class="h-1.5 w-1.5 bg-emerald-500 rounded-full"></span> Aktif & Terverifikasi
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-1.5 text-[9px] md:text-[10px] font-bold text-amber-500 uppercase tracking-wider italic">
                            <span class="h-1.5 w-1.5 bg-amber-500 rounded-full animate-pulse"></span> Tertunda / Non-aktif
                        </span>
                    @endif
                </div>
            </div>

            <div class="p-5 md:p-10">
                @if($errors->any())
                    <div class="mb-6 md:mb-8 p-3 md:p-4 bg-rose-50 border border-rose-100 rounded-xl flex gap-3">
                        <i class="fa-solid fa-circle-exclamation text-rose-500 mt-1"></i>
                        <div>
                            <h4 class="text-xs font-bold text-rose-800 uppercase tracking-wider mb-1">Terjadi Kesalahan</h4>
                            <ul class="text-[10px] md:text-[11px] text-rose-700 font-medium">
                                @foreach($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.rt-rw.update', $rtRw->code) }}" method="POST" class="space-y-6 md:space-y-10">
                    @csrf
                    @method('PUT')

                    <!-- Personal Info -->
                    <div class="space-y-5 md:space-y-6">
                        <div class="space-y-2">
                            <label for="name"
                                class="block text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Nama
                                Lengkap Pejabat <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $rtRw->name) }}" required
                                class="w-full px-4 py-3 md:px-5 md:py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-bold text-sm md:text-lg text-slate-900"
                                placeholder="Masukkan nama pejabat...">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div class="space-y-2">
                                <label for="email"
                                    class="block text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Email
                                    Sistem <span class="text-rose-500">*</span></label>
                                <input type="email" name="email" id="email"
                                    value="{{ old('email', $rtRw->user->email ?? '') }}" required
                                    class="w-full px-4 py-3 md:px-5 md:py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-semibold text-xs md:text-sm text-slate-700"
                                    placeholder="email@example.com">
                            </div>

                            <div class="space-y-2">
                                <label for="phone"
                                    class="block text-[10px] md:text-xs font-bold text-slate-500 uppercase tracking-wider ml-1">Nomor
                                    Telepon / WA</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $rtRw->phone) }}"
                                    class="w-full px-4 py-3 md:px-5 md:py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-semibold text-xs md:text-sm text-slate-700"
                                    placeholder="Contoh: 08123456789">
                            </div>
                        </div>
                    </div>

                    <div class="h-px bg-slate-100"></div>

                    <!-- Security Section -->
                    <div class="bg-blue-50/50 border border-blue-100 rounded-xl md:rounded-2xl p-5 md:p-8 space-y-4 md:space-y-6">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
                                <i class="fa-solid fa-lock text-sm"></i>
                            </div>
                            <h3 class="text-xs md:text-sm font-bold text-blue-900 tracking-tight">Keamanan & Akses Login</h3>
                        </div>

                        <div class="space-y-2">
                            <label for="password"
                                class="block text-[10px] md:text-xs font-bold text-blue-700/60 uppercase tracking-wider ml-1">Password
                                Baru (Opsional)</label>
                            <input type="password" name="password" id="password"
                                class="w-full px-4 py-3 md:px-5 md:py-4 bg-white border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-semibold text-xs md:text-sm text-slate-900"
                                placeholder="Biarkan kosong jika tetap menggunakan password lama">
                            <p class="text-[10px] text-blue-400 font-medium italic mt-2 ml-1">
                                * Mengubah password akan mengeluarkan user dari aplikasi di semua perangkat.
                            </p>
                        </div>
                    </div>

                    <!-- Final Action Container -->
                    <div
                        class="pt-6 md:pt-10 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                        <p
                            class="text-[10px] text-slate-400 font-medium italic max-w-sm text-center md:text-left leading-relaxed">
                            Pastikan data sudah diperiksa kembali sebelum melakukan sinkronisasi dengan database pusat.
                        </p>
                        <button type="submit"
                            class="w-full md:w-auto px-6 py-3 md:px-8 md:py-4 bg-slate-900 text-white text-[10px] md:text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-blue-600 transition-all shadow-lg hover:shadow-blue-900/20">
                            Simpan Perubahan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection