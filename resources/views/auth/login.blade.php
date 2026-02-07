@extends('layouts.public-tailwind')

@section('title', 'Masuk - SIAP SK Desa Ciasmara')

@section('content')
    <div class="min-h-[calc(100vh-80px)] bg-slate-50/50 flex flex-col items-center justify-center p-6">
        <div class="w-full max-w-md">
            <!-- Header Section -->
            <div class="text-center mb-10">
                <a href="{{ url('/') }}" class="inline-block mb-6">
                    <img src="{{ asset('images/ciasmara.png') }}" alt="Logo Desa Ciasmara" class="h-16 w-auto">
                </a>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight italic">Selamat Datang Kembali</h1>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2 italic">Akses Terminal
                    Pelayanan Digital</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
                <div class="p-10 md:p-12">
                    @if(session('success'))
                        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 mb-8">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-emerald-600 text-xl mt-0.5"></i>
                                <div>
                                    <p class="text-sm font-bold text-emerald-900 mb-1">Berhasil!</p>
                                    <p class="text-xs text-emerald-800">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 mb-8">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-info-circle text-blue-600 text-xl mt-0.5"></i>
                                <div>
                                    <p class="text-sm font-bold text-blue-900 mb-1">Informasi</p>
                                    <p class="text-xs text-blue-800">{{ session('info') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(session('status'))
                        <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 mb-8">
                            <p class="text-xs font-bold text-emerald-800 italic uppercase">● {{ session('status') }}</p>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-rose-50 border border-rose-100 rounded-2xl p-4 mb-8">
                            <ul class="space-y-3">
                                @foreach($errors->all() as $error)
                                    <li class="flex flex-col gap-2">
                                        <span class="text-[10px] font-bold text-rose-800 uppercase tracking-widest italic">!
                                            {{ $error }}</span>
                                        @if(str_contains($error, 'verifikasi email'))
                                            @if(old('login'))
                                                <form action="{{ route('verify.email.send') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="email" value="{{ old('login') }}">
                                                    <button type="submit"
                                                        class="text-[9px] font-black text-rose-600 underline uppercase tracking-widest italic hover:text-rose-800">
                                                        Kirim Ulang Link ({{ old('login') }})
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" id="loginForm" class="space-y-6">
                        @csrf
                        <input type="hidden" name="submission_token" value="{{ session('login_submission_token') }}">

                        <div class="space-y-2">
                            <label for="login"
                                class="text-[11px] font-bold text-slate-500 uppercase tracking-widest ml-1 italic">Email/Username</label>
                            <input type="text" name="login" id="login"
                                class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                placeholder="nama@email.com atau @username" value="{{ old('login') }}"
                                autocomplete="username" autofocus required>
                        </div>

                        <div class="space-y-2">
                            <div class="flex justify-between items-center px-1">
                                <label for="password"
                                    class="text-[11px] font-bold text-slate-500 uppercase tracking-widest italic">Kata
                                    Sandi</label>
                                <a href="{{ route('password.request') }}"
                                    class="text-[9px] font-bold text-indigo-600 hover:text-slate-900 uppercase tracking-widest transition-colors italic">Lupa
                                    Sandi?</a>
                            </div>
                            <div class="relative group" x-data="{ show: false }">
                                <input :type="show ? 'text' : 'password'" name="password" id="password"
                                    class="w-full px-6 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all font-bold text-slate-900 placeholder-slate-300 outline-none"
                                    placeholder="••••••••" required>
                                <button type="button" @click="show = !show"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-indigo-600 transition-colors">
                                    <i class="fa-solid" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center ml-1">
                            <label class="relative flex items-center cursor-pointer">
                                <input id="remember" name="remember" type="checkbox" class="sr-only peer">
                                <div
                                    class="w-4 h-4 bg-slate-100 border border-slate-300 rounded peer-checked:bg-indigo-600 peer-checked:border-indigo-600 transition-all">
                                </div>
                                <div
                                    class="absolute inset-0 flex items-center justify-center text-white opacity-0 peer-checked:opacity-100">
                                    <i class="fa-solid fa-check text-[10px]"></i>
                                </div>
                                <span
                                    class="ml-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest italic">Ingat
                                    Saya</span>
                            </label>
                        </div>

                        <button type="submit" id="loginButton"
                            class="w-full py-5 bg-slate-900 text-white font-bold rounded-2xl hover:bg-indigo-600 transition-all shadow-lg hover:shadow-indigo-100 flex items-center justify-center gap-3 group">
                            <span id="loginButtonText">Masukan Akses</span>
                            <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="mt-8 text-center space-y-6">
                <p class="text-sm font-semibold text-slate-400">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}"
                        class="text-indigo-600 hover:text-slate-900 transition-colors ml-1">Daftar Warga</a>
                </p>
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