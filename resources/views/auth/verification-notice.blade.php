@extends('layouts.public-tailwind')

@section('title', 'Menunggu Verifikasi')

@section('content')
    <div class="min-h-screen pt-24 pb-20 px-4 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
        <div class="max-w-3xl mx-auto">
            <!-- Alert Status -->
            <div class="mb-8 bg-amber-50 border-l-4 border-amber-400 rounded-lg p-6 shadow-sm">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-clock text-3xl text-amber-500"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-amber-900 mb-2">Akun Menunggu Verifikasi</h3>
                        <p class="text-sm text-amber-800 mb-2">
                            Terima kasih telah mendaftar di Portal Desa Ciasmara. Akun Anda saat ini sedang menunggu verifikasi dari admin desa.
                        </p>
                        <p class="text-sm text-amber-800">
                            Proses verifikasi biasanya memakan waktu 1-2 hari kerja. Anda akan menerima notifikasi melalui email setelah akun diverifikasi.
                        </p>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-8 bg-green-50 border-l-4 border-green-400 rounded-lg p-6 shadow-sm">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-xl text-green-500 mr-3"></i>
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Email Verification Notice -->
            <div class="mb-8 bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6 shadow-sm">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas fa-envelope-circle-check text-3xl text-blue-500"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-bold text-blue-900 mb-3 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Penting: Verifikasi Email Terlebih Dahulu
                        </h3>
                        <div class="space-y-2 text-sm text-blue-800">
                            <p class="flex items-start">
                                <i class="fas fa-check-circle text-blue-500 mr-2 mt-0.5"></i>
                                <span><strong>Langkah 1:</strong> Cek inbox email Anda dan klik link verifikasi yang telah kami kirimkan</span>
                            </p>
                            <p class="flex items-start">
                                <i class="fas fa-check-circle text-blue-500 mr-2 mt-0.5"></i>
                                <span><strong>Langkah 2:</strong> Setelah email terverifikasi, admin akan meninjau akun Anda</span>
                            </p>
                            <p class="flex items-start">
                                <i class="fas fa-check-circle text-blue-500 mr-2 mt-0.5"></i>
                                <span><strong>Langkah 3:</strong> Admin akan menyetujui akun Anda dalam 1-2 hari kerja</span>
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-blue-200">
                            <p class="text-sm text-blue-900 flex items-start">
                                <i class="fas fa-lightbulb text-amber-500 mr-2 mt-0.5"></i>
                                <span><strong>Tips:</strong> Jika tidak menemukan email, periksa folder spam/junk Anda</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-8 py-12 text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-full mb-4 shadow-xl">
                        <i class="fas fa-user-clock text-4xl text-indigo-600"></i>
                    </div>
                    <h1 class="text-3xl font-bold text-slate-900 mb-2 drop-shadow-md">Menunggu Verifikasi</h1>
                    <p class="text-slate-800 font-medium mb-4 drop-shadow-sm">Akun Anda sedang dalam proses verifikasi</p>
                    
                    <!-- User Info -->
                    <div class="mt-6 pt-6 border-t border-white/40">
                        <div class="inline-flex items-center justify-center bg-white rounded-full px-6 py-3 mb-3 shadow-lg">
                            <i class="fas fa-user text-indigo-600 mr-2"></i>
                            <span class="text-slate-800 font-bold">{{ Auth::user()->biodata->name ?? Auth::user()->username }}</span>
                        </div>
                        <div class="flex items-center justify-center gap-4 text-sm">
                            <div class="flex items-center bg-white/90 backdrop-blur-sm rounded-full px-4 py-2 shadow">
                                <i class="fas fa-envelope text-indigo-600 mr-2"></i>
                                <span class="text-slate-700 font-medium">{{ Auth::user()->email }}</span>
                            </div>
                            <div class="flex items-center bg-white/90 backdrop-blur-sm rounded-full px-4 py-2 shadow">
                                <i class="fas fa-calendar text-indigo-600 mr-2"></i>
                                <span class="text-slate-700 font-medium">Terdaftar {{ Auth::user()->created_at->locale('id')->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="px-8 py-10">
                    <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                        <span class="w-1 h-6 bg-indigo-600 rounded-full mr-3"></span>
                        Langkah Selanjutnya
                    </h2>
                    
                    <!-- Steps -->
                    <div class="space-y-6 mb-8">
                        <!-- Step 1 -->
                        <div class="flex items-start group">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl font-bold text-lg group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                                    1
                                </div>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-lg font-semibold text-slate-900 mb-1">Verifikasi Data</h3>
                                <p class="text-slate-600">Admin akan memverifikasi data dan dokumen yang Anda upload.</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="flex items-start group">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl font-bold text-lg group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                                    2
                                </div>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-lg font-semibold text-slate-900 mb-1">Aktivasi Akun</h3>
                                <p class="text-slate-600">Setelah diverifikasi, akun Anda akan diaktivasi dan dapat digunakan.</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="flex items-start group">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl font-bold text-lg group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                                    3
                                </div>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-lg font-semibold text-slate-900 mb-1">Mulai Menggunakan</h3>
                                <p class="text-slate-600">Anda dapat login dan mulai mengajukan surat administrasi.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Info Notice -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-8">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-900">
                                    <strong class="font-semibold">Catatan:</strong> Jika akun Anda belum diverifikasi setelah 2 hari kerja, silakan hubungi admin desa.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <div class="text-center">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition-all duration-300 group">
                                <i class="fas fa-sign-out-alt mr-2 group-hover:-translate-x-1 transition-transform"></i>
                                Logout & Kembali ke Halaman Login
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Additional Help -->
            <div class="mt-8 text-center">
                <p class="text-sm text-slate-600">
                    Butuh bantuan? 
                    <a href="mailto:admin@ciasmara.desa.id" class="text-indigo-600 hover:text-indigo-700 font-semibold hover:underline">
                        Hubungi Admin
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
