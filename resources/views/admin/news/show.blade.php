@extends('layouts.app-tailwind')

@section('title', 'Detail Berita - Admin')

@section('content')
    <div class="max-w-4xl mx-auto pb-20 px-4 md:px-0">
        <!-- Breadcrumb & Back Action -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 md:mb-10">
            <nav aria-label="Breadcrumb">
                <ol
                    class="inline-flex items-center space-x-2 md:space-x-3 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                    <li><a href="{{ route('admin.news.index') }}" class="hover:text-blue-600 transition-colors">Arsip
                            Warta</a></li>
                    <li class="flex items-center gap-2 md:gap-3">
                        <span class="h-1 w-1 bg-slate-300 rounded-full"></span>
                        <span class="text-slate-900">Detail Berita</span>
                    </li>
                </ol>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.news.edit', $news) }}"
                    class="inline-flex px-4 py-2.5 bg-blue-600 text-white rounded-xl text-[10px] md:text-xs font-bold uppercase tracking-widest hover:bg-blue-700 transition-all shadow-sm">
                    <i class="fa-solid fa-pen-to-square mr-2"></i> Edit
                </a>
                <a href="{{ route('admin.news.index') }}"
                    class="inline-flex px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-[10px] md:text-xs font-bold text-slate-600 uppercase tracking-widest hover:bg-slate-50 transition-all shadow-sm">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
                </a>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
            <!-- Article Banner -->
            @if($news->featured_image)
                <div class="aspect-video w-full overflow-hidden bg-slate-100">
                    <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}"
                        class="w-full h-full object-cover">
                </div>
            @endif

            <div class="p-6 md:p-10">
                <!-- Meta -->
                <div class="flex flex-wrap items-center gap-3 md:gap-4 mb-6 md:mb-8">
                    <span
                        class="px-2.5 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-widest rounded-lg border border-blue-100">
                        {{ ucfirst($news->category) }}
                    </span>
                    <span class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-1.5">
                        <i class="fa-regular fa-calendar"></i>
                        {{ ($news->published_at ?? $news->created_at)->translatedFormat('d F Y, H:i') }}
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest {{ $news->status === 'published' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-slate-50 text-slate-500 border border-slate-200' }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ $news->status === 'published' ? 'Published' : 'Draft' }}
                    </span>
                </div>

                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 leading-tight mb-6 tracking-tight">{{ $news->title }}</h1>

                @if($news->excerpt)
                    <div class="p-5 bg-slate-50/50 border-l-4 border-blue-500 rounded-r-xl mb-8">
                        <p class="text-slate-600 italic leading-relaxed text-sm md:text-base font-medium">{{ $news->excerpt }}</p>
                    </div>
                @endif

                <div class="prose prose-slate prose-sm md:prose-base max-w-none text-slate-700 leading-relaxed space-y-4">
                    {!! nl2br(e($news->content)) !!}
                </div>

                <div
                    class="mt-12 pt-8 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <div
                            class="h-10 w-10 md:h-12 md:w-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 text-lg overflow-hidden border border-slate-200">
                            @isset($news->author->profile_photo)
                                <img src="{{ secure_file_url($news->author->profile_photo, 'profile-photo') }}" alt=""
                                    class="h-full w-full object-cover">
                            @else
                                <i class="fa-solid fa-user"></i>
                            @endisset
                        </div>
                        <div>
                            <p class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">Penulis</p>
                            <p class="text-xs md:text-sm font-bold text-slate-900">{{ $news->author ? $news->author->name : 'Unknown' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        @if($news->status === 'published')
                            <a href="{{ route('news.show', $news) }}" target="_blank"
                                class="px-4 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl text-[10px] uppercase tracking-widest hover:bg-slate-200 transition-all flex items-center gap-2 border border-slate-200">
                                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i> <span class="hidden md:inline">Lihat di Website</span><span class="md:hidden">Web</span>
                            </a>
                        @endif
                        <form method="POST" action="{{ route('admin.news.destroy', $news) }}"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-4 py-2.5 bg-white text-rose-600 font-bold rounded-xl text-[10px] uppercase tracking-widest hover:bg-rose-50 hover:border-rose-200 transition-all flex items-center gap-2 border border-slate-200 shadow-sm">
                                <i class="fa-solid fa-trash-can text-xs"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection