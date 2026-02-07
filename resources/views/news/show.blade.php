@extends(Auth::check() ? 'layouts.app-tailwind' : 'layouts.public-tailwind')

@section('title', $news->title)

@section('content')
    <div class="min-h-screen {{ Auth::check() ? 'pt-8' : 'pt-24' }} pb-20 px-4">
        <div class="max-w-3xl mx-auto">
            <!-- Minimalist Navigation -->
            <nav class="mb-12 border-b border-slate-100 pb-6">
                <a href="{{ route('news.index') }}"
                    class="inline-flex items-center text-xs font-bold text-slate-400 hover:text-slate-900 transition-colors group">
                    <i class="fa-solid fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i>
                    Kembali ke Arsip
                </a>
            </nav>

            <article class="space-y-12">
                <!-- Simple Header -->
                <header class="space-y-6">
                    <div class="flex items-center gap-3">
                        <span
                            class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold uppercase tracking-wider">
                            {{ $news->category_label ?? ucfirst($news->category) }}
                        </span>
                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                        <time class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            {{ $news->published_at->locale('id')->isoFormat('D MMMM YYYY') }}
                        </time>
                    </div>

                    <h1 class="text-3xl md:text-5xl font-bold text-slate-900 tracking-tight leading-tight">
                        {{ $news->title }}
                    </h1>

                    <div class="flex items-center gap-4 pt-2">
                        <div
                            class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-sm">
                            {{ strtoupper(substr($news->author->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Penulis</p>
                            <p class="text-sm font-bold text-slate-700">{{ $news->author->name }}</p>
                        </div>
                    </div>
                </header>

                <!-- Minimalist Image -->
                @if($news->featured_image)
                    <figure class="rounded-2xl overflow-hidden shadow-sm border border-slate-100">
                        <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}"
                            class="w-full h-auto object-cover">
                    </figure>
                @endif

                <!-- Content Area: Clean Typography -->
                <div class="prose prose-slate prose-lg max-w-none">
                    <div class="text-slate-600 leading-relaxed text-lg space-y-6">
                        {!! nl2br(e($news->content)) !!}
                    </div>
                </div>

                <!-- Footer & Sharing -->
                <div class="pt-12 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-8">
                    <div class="flex items-center gap-4">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Bagikan:</span>
                        <div class="flex gap-2">
                            <button
                                class="h-9 w-9 rounded-lg border border-slate-200 text-slate-400 hover:bg-slate-50 transition-all flex items-center justify-center"><i
                                    class="fa-brands fa-facebook-f text-sm"></i></button>
                            <button
                                class="h-9 w-9 rounded-lg border border-slate-200 text-slate-400 hover:bg-slate-50 transition-all flex items-center justify-center"><i
                                    class="fa-brands fa-whatsapp text-sm"></i></button>
                        </div>
                    </div>

                    <a href="{{ route('news.index') }}" class="text-xs font-bold text-slate-900 hover:underline">
                        Lihat Berita Lainnya
                    </a>
                </div>

                <!-- Related Posts -->
                @if($relatedNews->count() > 0)
                    <section class="pt-20 border-t border-slate-100">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest mb-10">Berita Lainnya</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach($relatedNews as $related)
                                <a href="{{ route('news.show', $related) }}"
                                    class="group block p-6 rounded-2xl border border-slate-100 bg-white hover:border-slate-200 hover:shadow-md transition-all duration-300">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">{{ $related->category }}</span>
                                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                        <time class="text-[9px] text-slate-400">{{ $related->published_at->locale('id')->isoFormat('D MMM') }}</time>
                                    </div>
                                    <h4 class="text-base font-bold text-slate-800 line-clamp-2 group-hover:text-indigo-600 transition-colors mb-2">
                                        {{ $related->title }}
                                    </h4>
                                    @if($related->excerpt)
                                        <p class="text-sm text-slate-500 line-clamp-2">{{ $related->excerpt }}</p>
                                    @endif
                                    <div class="mt-4 flex items-center text-xs font-bold text-indigo-600 group-hover:gap-2 transition-all">
                                        <span>Baca Selengkapnya</span>
                                        <i class="fa-solid fa-arrow-right ml-1 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </article>
        </div>
    </div>
@endsection