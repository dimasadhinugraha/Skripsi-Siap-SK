@extends('layouts.public-tailwind')

@section('title', 'Verifikasi Akun')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-xl shadow-lg border border-gray-100">
        
        <div class="text-center">
            @if(Auth::user()->hasVerifiedEmail())
                <!-- Case: Email Verified but Waiting Admin Approval -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-6">
                    <i class="fas fa-user-clock text-3xl text-blue-600"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Menunggu Persetujuan</h2>
                <div class="mt-4 text-gray-600 space-y-2">
                    <p>Akun Anda sedang dalam proses peninjauan oleh admin desa.</p>
                    <p class="text-sm">Kami akan memberitahu Anda melalui email setelah akun disetujui, biasanya dalam 1-2 hari kerja.</p>
                </div>
                
                <div class="mt-8 border-t border-gray-100 pt-6">
                     <p class="text-sm text-gray-500 mb-4">Terdaftar: <span class="font-medium text-gray-900">{{ Auth::user()->created_at->locale('id')->diffForHumans() }}</span></p>
                </div>

            @else
                <!-- Case: Email Not Verified -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-indigo-100 mb-6">
                    <i class="fas fa-envelope-open-text text-3xl text-indigo-600"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Verifikasi Email Anda</h2>
                <p class="mt-4 text-gray-600">
                    Terima kasih telah mendaftar! Mohon verifikasi alamat email Anda dengan mengklik tautan yang telah kami kirimkan ke:
                </p>
                <p class="mt-2 font-medium text-gray-900 bg-gray-50 py-2 px-4 rounded-lg inline-block">
                    {{ Auth::user()->email }}
                </p>
                
                @if (session('status') == 'verification-link-sent')
                    <div class="mt-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        Tautan verifikasi baru telah dikirim.
                    </div>
                @endif

                @if (session('success'))
                    <div class="mt-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mt-8">
                     <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200">
                            Kirim Ulang Email Verifikasi
                        </button>
                    </form>
                    <p class="mt-3 text-xs text-gray-500">
                        Tidak menerima email? Periksa folder spam/junk Anda.
                    </p>
                </div>
            @endif
        </div>

        <div class="mt-6 pt-6 border-t border-gray-100 flex flex-col items-center space-y-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm font-medium text-gray-500 hover:text-gray-800 transition-colors flex items-center">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </button>
            </form>
            
            <p class="text-xs text-gray-400">
                Portal Desa Ciasmara &copy; {{ date('Y') }}
            </p>
        </div>
    </div>
</div>
@endsection
