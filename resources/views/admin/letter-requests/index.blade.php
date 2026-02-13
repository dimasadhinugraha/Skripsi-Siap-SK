@extends('layouts.app-tailwind')

@section('title', 'Monitoring Surat - SIAP SK')

@section('content')
<div class="max-w-7xl mx-auto pb-20 px-4 md:px-0">
    <!-- Minimalist Header -->
    <div class="py-6 md:py-10 border-b border-slate-200 mb-6 md:mb-12 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
        <div>
            <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">Monitoring Pengajuan Surat</h1>
            <p class="text-xs md:text-base text-slate-500 mt-1">Pantau seluruh alur birokrasi dan penerbitan dokumen digital desa.</p>
        </div>
        
        <div class="flex items-center gap-2 md:gap-4 overflow-x-auto pb-2 md:pb-0 scrollbar-hide">
            <div class="bg-white px-4 py-2 md:px-5 md:py-3 border border-slate-200 rounded-xl shadow-sm whitespace-nowrap">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Total Arsip</span>
                <span class="text-lg md:text-xl font-bold text-slate-900">{{ number_format($stats['total']) }}</span>
            </div>
            <div class="bg-amber-50 px-4 py-2 md:px-5 md:py-3 border border-amber-100 rounded-xl shadow-sm whitespace-nowrap">
                <span class="block text-[10px] font-bold text-amber-500 uppercase tracking-widest mb-0.5">Pending RT/RW</span>
                <span class="text-lg md:text-xl font-bold text-amber-600">{{ number_format($stats['pending_rt'] + $stats['pending_rw']) }}</span>
            </div>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 md:gap-4 mb-6 md:mb-12">
        <div class="bg-white p-3 md:p-6 border border-slate-200 rounded-xl shadow-sm">
            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 md:mb-2">Total Request</span>
            <span class="text-lg md:text-2xl font-bold text-slate-900">{{ number_format($stats['total']) }}</span>
        </div>
        <div class="bg-white p-3 md:p-6 border border-slate-200 rounded-xl shadow-sm">
            <span class="block text-[10px] font-bold text-amber-500 uppercase tracking-widest mb-1 md:mb-2">Panding RT</span>
            <span class="text-lg md:text-2xl font-bold text-amber-600">{{ number_format($stats['pending_rt']) }}</span>
        </div>
        <div class="bg-white p-3 md:p-6 border border-slate-200 rounded-xl shadow-sm">
            <span class="block text-[10px] font-bold text-blue-500 uppercase tracking-widest mb-1 md:mb-2">Pending RW</span>
            <span class="text-lg md:text-2xl font-bold text-blue-600">{{ number_format($stats['pending_rw']) }}</span>
        </div>
        <div class="bg-white p-3 md:p-6 border border-slate-200 rounded-xl shadow-sm text-emerald-900">
            <span class="block text-[10px] font-bold text-emerald-500 uppercase tracking-widest mb-1 md:mb-2">Selesai</span>
            <span class="text-lg md:text-2xl font-bold">{{ number_format($stats['approved']) }}</span>
        </div>
        <div class="bg-white p-3 md:p-6 border border-slate-200 rounded-xl shadow-sm text-rose-900 col-span-2 md:col-span-1">
            <span class="block text-[10px] font-bold text-rose-500 uppercase tracking-widest mb-1 md:mb-2">Ditolak</span>
            <span class="text-lg md:text-2xl font-bold">{{ number_format($stats['rejected']) }}</span>
        </div>
    </div>

    <!-- Chart (Admin Only) -->
    @if(Auth::user()->isAdmin())
        <div class="bg-white border border-slate-200 rounded-2xl mb-6 md:mb-12 shadow-sm overflow-hidden">
            <div class="px-4 py-3 md:px-8 md:py-5 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <h2 class="text-[10px] md:text-xs font-bold text-slate-700 uppercase tracking-widest">Analisis Distribusi Pengajuan</h2>
                <span class="text-[10px] font-bold text-slate-400">@if(!request('date_from') && !request('date_to')) 7 HARI TERAKHIR @else PERIODE FILTER @endif</span>
            </div>
            <div class="p-4 md:p-8">
                <div class="relative h-[250px] md:h-[300px]">
                    <canvas id="letterRequestsChart"></canvas>
                </div>
            </div>
        </div>
    @endif

    <!-- Search & Filter Area -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 md:p-6 mb-6 md:mb-10">
        <form method="GET" action="{{ route('admin.letter-requests.index') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-4 md:gap-5 w-full">
            <!-- Search field -->
            <div class="lg:col-span-4 space-y-2">
                <label for="search" class="text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Pencarian</label>
                <div class="relative">
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           class="w-full pl-9 md:pl-10 pr-4 py-2 md:py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none placeholder:text-slate-400"
                           placeholder="NIK, Nama, atau Nomor Surat...">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 md:left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[10px] md:text-xs"></i>
                </div>
            </div>

            <!-- Status filter -->
            <div class="lg:col-span-2 space-y-2">
                <label for="status" class="text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Status</label>
                <div class="relative">
                    <select name="status" id="status" class="w-full px-3 py-2 md:px-4 md:py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none cursor-pointer appearance-none">
                        <option value="">Semua Status</option>
                        <option value="pending_rt" {{ request('status') === 'pending_rt' ? 'selected' : '' }}>Pending RT</option>
                        <option value="pending_rw" {{ request('status') === 'pending_rw' ? 'selected' : '' }}>Pending RW</option>
                        <option value="approved_final" {{ request('status') === 'approved_final' ? 'selected' : '' }}>Selesai</option>
                        <option value="rejected_rt" {{ request('status') === 'rejected_rt' ? 'selected' : '' }}>Ditolak RT</option>
                        <option value="rejected_rw" {{ request('status') === 'rejected_rw' ? 'selected' : '' }}>Ditolak RW</option>
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-3 md:right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] pointer-events-none"></i>
                </div>
            </div>

            <!-- Date range -->
            <div class="lg:col-span-4 grid grid-cols-2 gap-3">
                <div class="space-y-2">
                    <label for="date_from" class="text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Mulai</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[10px] md:text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                </div>
                <div class="space-y-2">
                    <label for="date_to" class="text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Hingga</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-[10px] md:text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                </div>
            </div>

            <div class="lg:col-span-2">
                <button type="submit" class="w-full py-2 md:py-2.5 bg-slate-900 text-white text-[10px] md:text-[11px] font-bold uppercase tracking-widest rounded-lg hover:bg-slate-800 transition-colors shadow-sm">
                    Filter Data
                </button>
            </div>
        </form>
    </div>

    <!-- Main Table Container -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Pengajuan</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Jenis Dokumen</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($requests as $request)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                <div class="text-[10px] md:text-[11px] font-bold text-blue-600 uppercase tracking-wider mb-1">#{{ $request->request_number }}</div>
                                <div class="text-xs md:text-sm font-bold text-slate-900">{{ $request->user?->name ?? 'Warga Terhapus' }}</div>
                                <div class="text-[10px] font-mono text-slate-400 mt-0.5 tracking-tight">NIK: {{ $request->user?->nik ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                <span class="inline-flex px-2 md:px-2.5 py-0.5 md:py-1 bg-slate-50 text-slate-700 text-[10px] font-bold uppercase tracking-wider rounded border border-slate-200">
                                    {{ $request->letterType?->name ?? 'Tanpa Nama' }}
                                </span>
                                <div class="text-[10px] font-medium text-slate-400 mt-1 md:mt-2">{{ $request->created_at->translatedFormat('d M Y, H:i') }} WIB</div>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                @php
                                    $statusClasses = [
                                        'pending_rt' => 'text-amber-600 border-amber-100 bg-amber-50',
                                        'pending_rw' => 'text-blue-600 border-blue-100 bg-blue-50',
                                        'approved_final' => 'text-emerald-600 border-emerald-100 bg-emerald-50',
                                        'rejected_rt' => 'text-rose-600 border-rose-100 bg-rose-50',
                                        'rejected_rw' => 'text-rose-600 border-rose-100 bg-rose-50',
                                    ];
                                @endphp
                                <div class="inline-flex items-center gap-1.5 md:gap-2 px-2.5 py-1 md:px-3 md:py-1.5 border {{ $statusClasses[$request->status] ?? 'text-slate-400 border-slate-100 bg-slate-50' }} text-[9px] md:text-[10px] font-bold uppercase tracking-wider rounded-md">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current @if(strpos($request->status, 'pending') !== false) animate-pulse @endif"></span>
                                    {{ $request->status_label }}
                                </div>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5 text-right">
                                <a href="{{ route('admin.letter-requests.show', $request) }}" 
                                   class="inline-flex items-center gap-1.5 md:gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-white border border-slate-200 rounded-lg text-[10px] md:text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm">
                                    Periksa <i class="fa-solid fa-chevron-right text-[9px] md:text-[10px]"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-16 w-16 rounded-2xl bg-slate-50 border border-dashed border-slate-200 flex items-center justify-center text-slate-300 text-2xl mb-4">
                                        <i class="fa-solid fa-inbox"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-400 uppercase tracking-widest">Tidak Ada Data</h4>
                                    <p class="text-[11px] text-slate-400 mt-2 font-medium italic text-center max-w-xs leading-relaxed">Sistem monitor tidak menemukan catatan pengajuan aktif untuk kriteria ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($requests->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $requests->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
    @if(Auth::user()->isAdmin())
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
            (function () {
                const canvas = document.getElementById('letterRequestsChart');
                if (!canvas) return;

                const labels = @json($chartLabels ?? []);
                const data = @json($chartData ?? []);

                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            label: 'Volume Pengajuan',
                            data,
                            backgroundColor: '#3b82f6',
                            borderRadius: 6,
                            maxBarThickness: 32,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { 
                                backgroundColor: '#1e293b',
                                titleFont: { size: 12, weight: 'bold' },
                                bodyFont: { size: 11 },
                                padding: 12,
                                cornerRadius: 8,
                                displayColors: false
                            },
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { 
                                    font: { size: 10, weight: 'bold' },
                                    color: '#94a3b8',
                                    padding: 10
                                },
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: { 
                                    precision: 0,
                                    font: { size: 10, weight: 'medium' },
                                    color: '#94a3b8',
                                    padding: 10
                                },
                                border: { display: false }
                            }
                        }
                    }
                });
            })();
        </script>
    @endif
@endpush
