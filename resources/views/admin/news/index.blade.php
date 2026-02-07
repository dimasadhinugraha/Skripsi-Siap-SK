@extends('layouts.app-tailwind')

@section('title', 'Manajemen Berita - SIAP SK')

@section('content')
<div class="max-w-7xl mx-auto pb-20 px-4 md:px-0">
    <!-- Minimalist Header -->
    <div class="py-10 border-b border-slate-200 mb-12 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Dashboard Warta Desa</h1>
            <p class="text-slate-500 mt-1">Kelola narasi informasi dan transparansi publik Desa Ciasmara.</p>
        </div>
        
        <a href="{{ route('admin.news.create') }}" 
           class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition-colors text-sm">
            <i class="fa-solid fa-plus mr-2"></i>
            Rilis Warta Baru
        </a>
    </div>

    @if (session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-lg flex items-center shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-lg"></i>
            <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Mini Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
        @php
            $newsStats = [
                ['label' => 'Total Produksi', 'val' => $stats['total'], 'icon' => 'fa-layer-group', 'color' => 'blue'],
                ['label' => 'Draf Internal', 'val' => $stats['draft'], 'icon' => 'fa-file-pen', 'color' => 'slate'],
                ['label' => 'Publikasi Aktif', 'val' => $stats['published'], 'icon' => 'fa-globe', 'color' => 'indigo'],
                ['label' => 'Rilis Hari Ini', 'val' => $stats['today'], 'icon' => 'fa-calendar-check', 'color' => 'emerald'],
            ];
        @endphp
        @foreach($newsStats as $s)
            <div class="bg-white p-6 border border-slate-200 rounded-xl shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $s['label'] }}</span>
                    <i class="fa-solid {{ $s['icon'] }} text-{{ $s['color'] }}-500/20 text-lg"></i>
                </div>
                <div class="text-2xl font-bold text-slate-900 leading-none">{{ number_format($s['val']) }}</div>
            </div>
        @endforeach
    </div>

    <!-- Main Table Container -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Warta & Judul</th>
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest text-center">Kategoi</th>
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest">Penulis & Tgl</th>
                        <th class="px-8 py-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($news as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-6 max-w-md">
                                <div class="flex items-center gap-5">
                                    <div class="h-14 w-14 shrink-0 bg-slate-100 rounded-lg overflow-hidden border border-slate-100">
                                        @if($item->featured_image)
                                            <img src="{{ Storage::url($item->featured_image) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                <i class="fa-solid fa-camera"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900 line-clamp-2 leading-snug group-hover:text-blue-600 transition-colors">{{ $item->title }}</h3>
                                        <p class="text-[10px] font-mono text-slate-400 mt-1 tracking-tight">#{{ strtoupper(substr(md5($item->slug), 0, 8)) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                @php
                                    $categoryLabels = [
                                        'news' => 'Berita Utama',
                                        'announcement' => 'Pengumuman',
                                        'event' => 'Agenda Desa',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-[10px] font-bold uppercase tracking-wider rounded border border-blue-100">
                                    {{ $categoryLabels[$item->category] ?? ucfirst($item->category) }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                @if($item->status === 'published')
                                    <div class="flex items-center gap-2 text-[10px] font-bold text-emerald-600 uppercase tracking-widest">
                                        <span class="h-1.5 w-1.5 bg-emerald-500 rounded-full"></span>
                                        Published
                                    </div>
                                @else
                                    <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                        <span class="h-1.5 w-1.5 bg-slate-300 rounded-full"></span>
                                        Draft
                                    </div>
                                @endif
                            </td>
                            <td class="px-8 py-6">
                                <div class="text-[11px] font-bold text-slate-700 uppercase tracking-tight">{{ $item->author->name }}</div>
                                <div class="text-[10px] font-medium text-slate-400 mt-0.5">{{ ($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end items-center gap-2">
                                    @if($item->status === 'published')
                                        <a href="{{ route('news.show', $item) }}" target="_blank" 
                                           class="p-2 bg-white border border-slate-200 rounded-lg text-slate-400 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm" title="Lihat">
                                            <i class="fa-solid fa-up-right-from-square text-[10px]"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.news.edit', $item) }}" 
                                       class="p-2 bg-white border border-slate-200 rounded-lg text-slate-400 hover:text-amber-600 hover:border-amber-200 transition-all shadow-sm" title="Ubah">
                                        <i class="fa-solid fa-pen text-[10px]"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 bg-white border border-slate-200 rounded-lg text-slate-400 hover:text-rose-600 hover:border-rose-200 transition-all shadow-sm" title="Hapus">
                                            <i class="fa-solid fa-trash-can text-[10px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-16 w-16 rounded-2xl bg-slate-50 border border-dashed border-slate-200 flex items-center justify-center text-slate-300 text-2xl mb-4">
                                        <i class="fa-solid fa-newspaper"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-400 uppercase tracking-widest">Tidak Ada Berita</h4>
                                    <p class="text-[11px] text-slate-400 mt-2 font-medium italic text-center max-w-xs">Belum ada rilis informasi resmi yang tersimpan di dalam arsip digital desa.</p>
                                    <a href="{{ route('admin.news.create') }}" class="mt-6 text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors uppercase tracking-widest border-b border-blue-100">Buat Berita Pertama</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($news->hasPages())
        <div class="mt-12 flex justify-center">
            {{ $news->links() }}
        </div>
    @endif
</div>
@endsection