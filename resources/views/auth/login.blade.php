@extends('layouts.public-tailwind')

@section('title', 'Masuk - SIAP SK Desa Ciasmara')

@section('content')
    <div class="min-h-screen relative bg-slate-900 flex flex-col items-center justify-center p-6 overflow-hidden">
        <!-- Background Image with Overlay (Mirrored from Welcome) -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/desaciasmara.jpg') }}" alt="Desa Ciasmara"
                class="w-full h-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/80 to-slate-900/90"></div>
        </div>

        <div class="relative z-10 w-full max-w-md">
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
                    Terminal <span class="text-indigo-400">Akses.</span>
                </h1>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1.5 italic">Masuk ke Sistem Pelayanan Desa</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-[1.5rem] md:rounded-[2rem] shadow-2xl overflow-hidden border border-white/10">
                <div class="p-6 md:p-10">
                    @if(session('success'))
                        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3 mb-5">
                            <div class="flex items-start gap-2">
                                <i class="fas fa-check-circle text-emerald-600 text-sm mt-0.5"></i>
                                <div>
                                    <p class="text-[10px] font-bold text-emerald-900 mb-0.5">Berhasil!</p>
                                    <p class="text-[9px] text-emerald-800 leading-snug">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(session('status'))
                        <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-3 mb-5 text-center">
                            <p class="text-[9px] font-black text-indigo-800 uppercase tracking-wider italic">● {{ session('status') }}</p>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-rose-50 border border-rose-100 rounded-xl p-3 mb-5">
                            <ul class="space-y-1.5">
                                @foreach($errors->all() as $error)
                                    <li class="flex flex-col gap-0.5">
                                        <span class="text-[8px] font-black text-rose-800 uppercase tracking-widest italic">! {{ $error }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" id="loginForm" class="space-y-4 md:space-y-6">
                        @csrf
                        <input type="hidden" name="submission_token" value="{{ session('login_submission_token') }}">

                        <div class="space-y-1.5">
                            <label for="login" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Email / Username</label>
                            <input type="text" name="login" id="login"
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                placeholder="Masukan identitas anda" value="{{ old('login') }}"
                                autocomplete="username" autofocus required>
                        </div>

                        <div class="space-y-1.5">
                            <div class="flex justify-between items-center px-1">
                                <label for="password" class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kata Sandi</label>
                                <a href="{{ route('password.request') }}"
                                    class="text-[8px] font-black text-indigo-600 hover:text-slate-900 uppercase tracking-widest transition-colors italic">Lupa Sandi?</a>
                            </div>
                            <div class="relative group" x-data="{ show: false }">
                                <input :type="show ? 'text' : 'password'" name="password" id="password"
                                    class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none text-xs md:text-sm"
                                    placeholder="••••••••" required>
                                <button type="button" @click="show = !show"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 hover:text-indigo-600 transition-colors">
                                    <i class="fa-solid text-xs" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center ml-1">
                            <label class="relative flex items-center cursor-pointer group">
                                <div class="relative flex items-center justify-center">
                                    <input id="remember" name="remember" type="checkbox" class="sr-only peer">
                                    <div class="w-4 h-4 bg-slate-50 border-2 border-slate-200 rounded-md peer-checked:bg-indigo-600 peer-checked:border-indigo-600 transition-all duration-200 group-hover:border-indigo-400"></div>
                                    <div class="absolute flex items-center justify-center text-white opacity-0 peer-checked:opacity-100 transition-all duration-200 scale-50 peer-checked:scale-100">
                                        <i class="fa-solid fa-check text-[8px]"></i>
                                    </div>
                                </div>
                                <span class="ml-2.5 text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] group-hover:text-indigo-600 transition-colors ml-1">Ingat Saya</span>
                            </label>
                        </div>

                        <button type="submit" id="loginButton"
                            class="w-full py-3.5 bg-indigo-600 text-white font-black rounded-xl hover:bg-indigo-500 transition-all shadow-xl shadow-indigo-900/20 flex items-center justify-center gap-2 group uppercase text-[10px] md:text-[11px] tracking-widest">
                            <span id="loginButtonText">Masuk Sekarang</span>
                            <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="mt-8 text-center space-y-3">
                <p class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    Belum memiliki akun warga?
                    <a href="{{ route('register') }}"
                        class="text-indigo-400 hover:text-white transition-colors ml-1 border-b border-indigo-400/30">Daftar Sekarang</a>
                </p>
                <a href="{{ url('/') }}" class="inline-flex text-[9px] font-black text-slate-500 uppercase tracking-widest hover:text-white transition-all gap-2 items-center justify-center">
                    <i class="fa-solid fa-arrow-left text-[8px]"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('loginButton');
            const text = document.getElementById('loginButtonText');
            btn.disabled = true;
            text.textContent = 'Memverifikasi...';
            btn.classList.add('opacity-70', 'cursor-not-allowed');
        });
    </script>
@endpush