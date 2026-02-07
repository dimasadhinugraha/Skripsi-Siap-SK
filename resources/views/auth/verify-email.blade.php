@extends('layouts.public-tailwind')

@section('title', 'Minta Verifikasi Email - SIAP SK')

@section('content')
    <div class="min-h-[calc(100vh-80px)] flex items-center justify-center py-20 px-4">
        <div class="w-full max-w-lg">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center p-3 bg-white border border-slate-200 mb-6 group transition-all">
                    <img src="{{ asset('images/ciasmara.png') }}" alt="Logo" class="h-16 w-auto grayscale-[0.2] group-hover:grayscale-0 transition-all">
                </div>
                <h1 class="text-3xl font-outfit font-black text-slate-900 tracking-tight uppercase">Verifikasi Email</h1>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em] mt-2">Simpan Akses Akun Anda Tetap Aman</p>
            </div>

            <div class="bg-white border border-slate-200 shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-blue-600"></div>

                <div class="p-10 md:p-14">
                    @if(session('success'))
                        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 mb-8">
                            <p class="text-[10px] font-bold text-emerald-800 uppercase tracking-widest leading-relaxed">{{ session('success') }}</p>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-rose-50 border-l-4 border-rose-500 p-4 mb-8">
                            <p class="text-[10px] font-bold text-rose-800 uppercase tracking-widest leading-relaxed">{{ session('error') }}</p>
                        </div>
                    @endif

                    <p class="text-xs text-slate-500 font-medium mb-10 leading-relaxed italic">
                        "Jika Anda belum menerima email verifikasi, masukkan kembali email Anda di bawah untuk mendapatkan link baru."
                    </p>

                    <form action="{{ route('verify.email.send') }}" method="POST" class="space-y-8">
                        @csrf
                        <div class="space-y-2">
                            <label for="email" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Alamat Email Terdaftar</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-envelope text-slate-300 text-xs"></i>
                                </div>
                                <input type="email" name="email" id="email" 
                                    class="block w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 placeholder-slate-300 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                    placeholder="nama@email.com" required>
                            </div>
                        </div>

                        <div class="flex flex-col gap-4">
                            <button type="submit" 
                                class="w-full py-5 bg-slate-900 text-white font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-slate-200 hover:bg-blue-600 transition-all flex items-center justify-center group">
                                <span>Kirim Link Verifikasi</span>
                                <i class="fa-solid fa-paper-plane ml-4 group-hover:translate-x-1 transition-transform"></i>
                            </button>
                            
                            <a href="{{ route('login') }}" class="text-center py-2 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-slate-900 transition-colors">
                                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Login
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-12 p-6 bg-slate-100/50 border border-slate-200 rounded-xl text-center">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest leading-relaxed">
                    Butuh Bantuan? Hubungi Admin Desa Jika Anda Mengalami Kesulitan Teknis.
                </p>
            </div>
        </div>
    </div>
@endsection
