@extends('layouts.app-tailwind')

@section('title', 'Detail Berita - Admin')

@section('content')
    <div class="max-w-4xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-10 border-b border-slate-200 mb-12 flex items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <a href="{{ route('admin.news.index') }}"
                        class="text-xs font-black text-slate-400 uppercase tracking-widest hover:text-blue-600 transition-colors">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Detail Berita</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.news.edit', $news) }}"
                    class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-sm transition-all text-xs uppercase tracking-widest">
                    <i class="fa-solid fa-pen-to-square mr-2"></i>
                    Edit
                </a>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <!-- Article Banner -->
            @if($news->featured_image)
                <div class="aspect-video w-full overflow-hidden">
                    <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}"
                        class="w-full h-full object-cover">
                </div>
            @endif

            <div class="p-8 md:p-12">
                <!-- Meta -->
                <div class="flex items-center gap-4 mb-8">
                    <span
                        class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-widest rounded-lg border border-blue-100">
                        {{ ucfirst($news->category) }}
                    </span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                        {{ ($news->published_at ?? $news->created_at)->translatedFormat('d F Y, H:i') }}
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-widest {{ $news->status === 'published' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-slate-50 text-slate-500 border border-slate-200' }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ $news->status === 'published' ? 'Published' : 'Draft' }}
                    </span>
                </div>

                <h2 class="text-4xl font-extrabold text-slate-900 leading-tight mb-8 tracking-tight">{{ $news->title }}</h2>

                @if($news->excerpt)
                    <div class="p-6 bg-slate-50 border-l-4 border-blue-500 rounded-r-2xl mb-10">
                        <p class="text-slate-600 italic leading-relaxed text-lg font-medium">{{ $news->excerpt }}</p>
                    </div>
                @endif

                <div class="prose prose-slate max-w-none text-slate-700 leading-loose text-lg space-y-6">
                    {!! nl2br(e($news->content)) !!}
                </div>

                <div
                    class="mt-16 pt-10 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <div
                            class="h-12 w-12 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 text-xl overflow-hidden">
                            @if($news->author->profile_photo)
                                <img src="{{ secure_file_url($news->author->profile_photo, 'profile-photo') }}" alt=""
                                    class="h-full w-full object-cover">
                            @else
                                <i class="fa-solid fa-user"></i>
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Penulis</p>
                            <p class="text-sm font-bold text-slate-900">{{ $news->author->name }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        @if($news->status === 'published')
                            <a href="{{ route('news.show', $news) }}" target="_blank"
                                class="px-4 py-2 bg-slate-100 text-slate-700 font-bold rounded-lg text-[10px] uppercase tracking-widest hover:bg-slate-200 transition-all flex items-center gap-2">
                                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i> Website
                            </a>
                        @endif
                        <form method="POST" action="{{ route('admin.news.destroy', $news) }}"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-4 py-2 bg-rose-50 text-rose-600 font-bold rounded-lg text-[10px] uppercase tracking-widest hover:bg-rose-600 hover:text-white transition-all flex items-center gap-2 border border-rose-100">
                                <i class="fa-solid fa-trash-can text-xs"></i> Hapus Artikel
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection