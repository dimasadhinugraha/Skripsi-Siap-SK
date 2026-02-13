@extends('layouts.app-tailwind')

@section('title', 'Verifikasi Pendaftaran - SIAP SK')

@section('content')
    <div class="max-w-6xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-8 border-b border-slate-200 mb-8 md:mb-12 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Verifikasi Pendaftaran</h1>
                <p class="text-[10px] md:text-sm text-slate-500 mt-1">Review dan validasi identitas warga untuk memberikan akses sistem.</p>
            </div>

            <div class="flex items-center gap-3 md:gap-4 overflow-x-auto pb-2 md:pb-0">
                <div class="bg-white px-4 py-2.5 md:px-5 md:py-3 border border-slate-200 rounded-xl shadow-sm whitespace-nowrap">
                    <span class="block text-[8px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Total
                        Warga</span>
                    <span class="text-lg md:text-xl font-bold text-slate-900">{{ number_format($stats['total']) }}</span>
                </div>
                <div class="bg-blue-50 px-4 py-2.5 md:px-5 md:py-3 border border-blue-100 rounded-xl shadow-sm whitespace-nowrap">
                    <span class="block text-[8px] md:text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-0.5">Menunggu
                        Review</span>
                    <span class="text-lg md:text-xl font-bold text-blue-700">{{ number_format($stats['pending']) }}</span>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 md:mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-lg"></i>
                <p class="text-xs md:text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 md:mb-8 p-4 bg-rose-50 border border-rose-100 rounded-xl flex items-center shadow-sm">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 mr-3 text-lg"></i>
                <p class="text-xs md:text-sm font-semibold text-rose-800">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Main Table Card -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Warga</th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kontak &
                                Identitas</th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Wilayah
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Pendaftaran
                            </th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        @forelse($pendingUsers as $user)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-3 md:px-6 md:py-5">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 font-bold text-xs md:text-sm uppercase flex-shrink-0">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div class="truncate max-w-[120px] md:max-w-[180px]">
                                            <div class="text-xs md:text-sm font-bold text-slate-900 truncate">{{ $user->name }}</div>
                                            <div class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">
                                                {{ $user->role_label }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-5">
                                    <div class="text-xs md:text-sm font-medium text-slate-600 truncate">{{ $user->email ?? '-' }}</div>
                                    <div class="text-[9px] md:text-[10px] font-bold text-slate-400 mt-1 tracking-tight font-mono">
                                        NIK: {{ $user->nik }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-5">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[9px] md:text-[10px] font-bold border border-blue-100">
                                        {{ $user->rt_rw ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-5">
                                    <div class="text-[10px] md:text-[11px] font-bold text-slate-700 uppercase tracking-tight">
                                        {{ $user->created_at->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="text-[9px] md:text-[10px] font-medium text-slate-400 mt-0.5">
                                        {{ $user->created_at->format('H:i') }} WIB
                                    </div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-5 text-right">
                                    <a href="{{ route('admin.user-verification.show', $user) }}"
                                        class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 bg-white border border-slate-200 rounded-lg text-[10px] md:text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm whitespace-nowrap">
                                        Review <i class="fa-solid fa-arrow-right-long ml-2"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 md:px-8 md:py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div
                                            class="h-12 w-12 md:h-16 md:w-16 rounded-full bg-slate-50 border border-dashed border-slate-200 flex items-center justify-center text-slate-300 text-xl md:text-2xl mb-3 md:mb-4">
                                            <i class="fa-solid fa-user-check"></i>
                                        </div>
                                        <h4 class="text-xs md:text-sm font-bold text-slate-400 uppercase tracking-widest">Semua
                                            Terverifikasi</h4>
                                        <p class="text-[10px] text-slate-400 mt-2 font-medium italic">
                                            Tidak ada akun baru yang memerlukan verifikasi saat ini.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($pendingUsers->hasPages())
            <div class="mt-8 md:mt-12 flex justify-center">
                {{ $pendingUsers->links() }}
            </div>
        @endif
    </div>
@endsection