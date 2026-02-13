@extends('layouts.app-tailwind')

@section('title', 'Persetujuan Anggota Keluarga - SIAP SK')

@section('content')
    <div class="max-w-7xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-6 md:mb-12 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div>
                <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">Manajemen Domisili Keluarga</h1>
                <p class="text-xs md:text-base text-slate-500 mt-1">Validasi hubungan keluarga dan administrasi kependudukan desa.</p>
            </div>
            
            <div class="flex items-center gap-2 md:gap-4 overflow-x-auto pb-2 md:pb-0 scrollbar-hide">
                <div class="bg-white px-4 py-2 md:px-5 md:py-3 border border-slate-200 rounded-xl shadow-sm whitespace-nowrap">
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Total Pengajuan</span>
                    <span class="text-lg md:text-xl font-bold text-slate-900">{{ number_format($stats['total']) }}</span>
                </div>
                <div class="bg-amber-50 px-4 py-2 md:px-5 md:py-3 border border-amber-100 rounded-xl shadow-sm whitespace-nowrap">
                    <span class="block text-[10px] font-bold text-amber-500 uppercase tracking-widest mb-0.5">Perlu Review</span>
                    <span class="text-lg md:text-xl font-bold text-amber-600">{{ number_format($stats['pending']) }}</span>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 md:mb-8 p-3 md:p-4 bg-emerald-50 border border-emerald-100 rounded-lg flex items-center shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 mr-2 md:mr-3 text-base md:text-lg"></i>
                <p class="text-xs md:text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Filter Section -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 md:p-6 mb-6 md:mb-10">
            <form method="GET" action="{{ route('admin.family-member-approvals.index') }}">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <!-- Status filter -->
                    <div class="md:col-span-3 space-y-2">
                        <label for="status" class="text-[10px] md:text-xs font-bold text-slate-600 uppercase tracking-wider block">Filter Status</label>
                        <select name="status" id="status"
                            class="w-full px-4 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs md:text-sm font-medium focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all outline-none cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Review</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <!-- Search box grows to fill space -->
                    <div class="md:col-span-7 space-y-2">
                        <label for="search" class="text-[10px] md:text-xs font-bold text-slate-600 uppercase tracking-wider block">Pencarian</label>
                        <div class="relative">
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                class="w-full pl-4 pr-11 py-2.5 md:py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs md:text-sm font-medium focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all outline-none"
                                placeholder="Cari nama anggota atau NIK...">
                            <i class="fa-solid fa-magnifying-glass absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Button -->
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-[10px] md:text-xs font-bold text-transparent uppercase tracking-wider block select-none">&nbsp;</label>
                        <button type="submit"
                            class="w-full px-6 py-2.5 md:py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs md:text-sm font-bold rounded-xl transition-all shadow-sm shadow-indigo-600/20">
                            <i class="fa-solid fa-filter mr-2 text-[10px]"></i>
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Main Table Card -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Anggota Keluarga</th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kepala Keluarga</th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-center">Hubungan</th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                            <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($familyMembers as $member)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    <div class="flex items-center gap-2 md:gap-4">
                                        <div class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 font-bold text-xs md:text-sm uppercase">
                                            {{ substr($member->name, 0, 1) }}
                                        </div>
                                        <div class="truncate max-w-[100px] md:max-w-[180px]">
                                            <div class="text-xs md:text-sm font-bold text-slate-900 truncate">{{ $member->name }}</div>
                                            <div class="text-[10px] font-mono text-slate-400 mt-0.5 tracking-tight">NIK: {{ $member->nik }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    @if($member->user)
                                        <div class="text-xs md:text-sm font-bold text-slate-700">{{ $member->user->name }}</div>
                                        <div class="text-[10px] font-mono text-slate-400 mt-0.5 tracking-tight">NIK: {{ $member->user->nik }}</div>
                                    @else
                                        <span class="px-2 py-0.5 bg-rose-50 text-rose-600 text-[10px] font-bold rounded border border-rose-100">Akun Terputus</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                                    <span class="inline-flex px-2 md:px-2.5 py-0.5 md:py-1 bg-blue-50 text-blue-700 text-[9px] md:text-[10px] font-bold uppercase tracking-wider rounded border border-blue-100">
                                        {{ ucwords(str_replace('_', ' ', $member->relationship)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4">
                                    @if($member->approval_status === 'pending')
                                        <div class="flex items-center gap-1.5 md:gap-2 text-[9px] md:text-[10px] font-bold text-amber-500 uppercase tracking-widest">
                                            <span class="h-1.5 w-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                            Menunggu Review
                                        </div>
                                    @elseif($member->approval_status === 'approved')
                                        <div class="flex items-center gap-1.5 md:gap-2 text-[9px] md:text-[10px] font-bold text-emerald-600 uppercase tracking-widest">
                                            <i class="fa-solid fa-check-circle"></i>
                                            Terverifikasi
                                        </div>
                                    @elseif($member->approval_status === 'rejected')
                                        <div class="flex items-center gap-1.5 md:gap-2 text-[9px] md:text-[10px] font-bold text-rose-500 uppercase tracking-widest">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            Ditolak
                                        </div>
                                    @endif
                                    <div class="text-[9px] md:text-[10px] font-medium text-slate-400 mt-1 uppercase tracking-tight">
                                        {{ $member->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 text-right">
                                    <a href="{{ route('admin.family-member-approvals.show', $member) }}"
                                        class="inline-flex items-center gap-1.5 md:gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-white border border-slate-200 rounded-lg text-[10px] md:text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm">
                                        Rincian <i class="fa-solid fa-chevron-right text-[9px] md:text-[10px]"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 md:px-8 md:py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-12 w-12 md:h-16 md:w-16 rounded-2xl bg-slate-50 border border-dashed border-slate-200 flex items-center justify-center text-slate-300 text-xl md:text-2xl mb-3 md:mb-4">
                                            <i class="fa-solid fa-users-slash"></i>
                                        </div>
                                        <h4 class="text-xs md:text-sm font-bold text-slate-400 uppercase tracking-widest">Tidak Ada Data</h4>
                                        <p class="text-[10px] md:text-[11px] text-slate-400 mt-2 font-medium italic text-center max-w-xs">
                                            Tidak ditemukan pengajuan anggota keluarga yang sesuai.
                                        </p>
                                        @if(request('search') || request('status'))
                                            <a href="{{ route('admin.family-member-approvals.index') }}"
                                                class="mt-4 md:mt-6 text-[10px] md:text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors uppercase tracking-widest border-b border-blue-100">Reset Filter</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($familyMembers->hasPages())
            <div class="mt-8 md:mt-12 flex justify-center">
                {{ $familyMembers->links() }}
            </div>
        @endif
    </div>
@endsection