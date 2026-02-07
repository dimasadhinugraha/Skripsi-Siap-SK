@extends('layouts.app-tailwind')

@section('content')
    <div class="max-w-7xl mx-auto space-y-10">
        @if(isset($header))
            <div class="relative overflow-hidden rounded-[3rem] bg-slate-900 px-8 py-10 sm:px-12 sm:py-12 shadow-2xl">
                <div class="absolute top-0 right-0 -mt-20 -mr-20 h-64 w-64 rounded-full bg-indigo-500/10 blur-3xl"></div>
                <div class="relative text-white">
                    {{ $header }}
                </div>
            </div>
        @endif

        @if (session('success'))
            <div
                class="p-6 rounded-[2rem] bg-emerald-50 border border-emerald-100 flex items-center shadow-lg shadow-emerald-200/10 animate-in fade-in duration-500">
                <div
                    class="h-12 w-12 rounded-2xl bg-emerald-500 flex items-center justify-center text-white mr-6 shadow-xl shadow-emerald-200">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-emerald-900 uppercase tracking-widest mb-1">Berhasil</p>
                    <p class="text-xs font-bold text-emerald-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div
                class="p-6 rounded-[2rem] bg-rose-50 border border-rose-100 flex items-center shadow-lg shadow-rose-200/10 animate-in fade-in duration-500">
                <div
                    class="h-12 w-12 rounded-2xl bg-rose-500 flex items-center justify-center text-white mr-6 shadow-xl shadow-rose-200">
                    <i class="fa-solid fa-circle-exclamation text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-rose-900 uppercase tracking-widest mb-1">Terjadi Kesalahan</p>
                    <p class="text-xs font-bold text-rose-800">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @if (session('warning'))
            <div
                class="p-6 rounded-[2rem] bg-amber-50 border border-amber-100 flex items-center shadow-lg shadow-amber-200/10 animate-in fade-in duration-500">
                <div
                    class="h-12 w-12 rounded-2xl bg-amber-500 flex items-center justify-center text-white mr-6 shadow-xl shadow-amber-200">
                    <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-amber-900 uppercase tracking-widest mb-1">Peringatan</p>
                    <p class="text-xs font-bold text-amber-800">{{ session('warning') }}</p>
                </div>
            </div>
        @endif

        <div class="px-2 md:px-0">
            {{ $slot }}
        </div>
    </div>
@endsection