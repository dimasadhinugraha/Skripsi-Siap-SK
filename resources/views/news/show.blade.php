@extends(Auth::check() ? 'layouts.app-tailwind' : 'layouts.public-tailwind')

@section('title', $news->title)

@section('content')
    <!-- Official Hero Section for News -->
    <header class="relative bg-slate-900 pt-32 pb-24 overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0 text-center">
            @if($news->featured_image)
                <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}"
                    class="w-full h-full object-cover opacity-20 blur-[2px]">
            @else
                <img src="{{ asset('images/desaciasmara.jpg') }}" alt="Desa Ciasmara"
                    class="w-full h-full object-cover opacity-20">
            @endif
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/80 to-slate-900/95"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6">
            <div class="max-w-3xl">
                <!-- Official Brand Header (Mirrored from Welcome) -->
                <nav class="flex items-center gap-3 mb-10">
                    <img src="{{ asset('images/ciasmara.png') }}" alt="Logo Kabupaten" class="h-10 md:h-12 w-auto">
                    <div class="h-8 w-px bg-white/20"></div>
                    <div class="text-left">
                        <p class="text-[8px] md:text-[9px] font-black uppercase tracking-[0.3em] text-indigo-400 leading-none mb-1">
                            Pemerintah Kabupaten Bogor</p>
                        <p class="text-[10px] md:text-[11px] font-bold text-white uppercase tracking-widest leading-none">Desa Ciasmara
                        </p>
                    </div>
                </nav>

                <div class="flex items-center gap-2 mb-6">
                    <span class="px-2 py-0.5 bg-indigo-600/20 text-indigo-400 text-[8px] md:text-[10px] font-black uppercase tracking-widest rounded border border-indigo-400/20">
                        {{ $news->category_label ?? ucfirst($news->category) }}
                    </span>
                    <span class="h-1 w-1 rounded-full bg-slate-500"></span>
                    <time class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest font-outfit">
                        {{ $news->published_at->locale('id')->isoFormat('D MMMM YYYY') }}
                    </time>
                </div>

                <h1 class="text-xl md:text-5xl font-outfit font-black text-white leading-[1.2] mb-8 tracking-tight">
                    {{ $news->title }}
                </h1>

                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-full bg-indigo-600/20 border border-indigo-400/20 flex items-center justify-center text-indigo-400 font-black text-xs">
                        {{ strtoupper(substr($news->author->name, 0, 1)) }}
                    </div>
                    <div class="text-left">
                        <p class="text-[8px] md:text-[9px] font-black text-slate-400 uppercase tracking-widest">Penulis Redaksi</p>
                        <p class="text-[10px] md:text-sm font-bold text-white">{{ $news->author->name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="bg-white min-h-screen relative z-10 -mt-8 rounded-t-[2rem] md:rounded-t-[3rem] shadow-2xl border-t border-slate-100">
        <div class="max-w-3xl mx-auto px-6 pt-10 pb-24">
            <!-- Breadcrumb Navigation -->
            <nav class="mb-10 flex items-center justify-between">
                <a href="{{ route('news.index') }}"
                    class="inline-flex items-center text-[10px] md:text-xs font-black text-indigo-600 uppercase tracking-widest hover:text-slate-900 transition-all group gap-2">
                    <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                    Arsip Berita
                </a>
            </nav>

            <article>
                <!-- Featured Image Highlight -->
                @if($news->featured_image)
                    <figure class="rounded-2xl md:rounded-3xl overflow-hidden shadow-2xl shadow-indigo-100 border border-slate-100 mb-10 md:mb-16">
                        <img src="{{ Storage::url($news->featured_image) }}" alt="{{ $news->title }}"
                             class="w-full h-auto object-cover">
                    </figure>
                @endif

                <!-- Content Area -->
                <div class="prose prose-slate max-w-none">
                    <div class="text-slate-600 leading-[1.8] text-sm md:text-lg font-medium space-y-6 text-justify">
                        {!! nl2br(e($news->content)) !!}
                    </div>
                </div>

                <!-- Footer Tools -->
                <div class="mt-16 pt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <span class="text-[9px] md:text-[10px] font-black text-slate-400 uppercase tracking-widest">Bagikan Warta:</span>
                        <div class="flex gap-2">
                            <button class="h-10 w-10 rounded-xl border border-slate-200 text-slate-400 hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-all flex items-center justify-center">
                                <i class="fa-brands fa-facebook-f text-sm"></i>
                            </button>
                            <button class="h-10 w-10 rounded-xl border border-slate-200 text-slate-400 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all flex items-center justify-center">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <a href="{{ url('/') }}" class="inline-flex px-6 py-3 bg-slate-50 text-slate-900 rounded-xl font-black text-[9px] md:text-[10px] uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all border border-slate-200">
                        Kembali ke Beranda
                    </a>
                </div>
            </article>

            <!-- Related Posts (Premium Style) -->
            @if($relatedNews->count() > 0)
                <section class="mt-24">
                    <div class="flex items-center gap-4 mb-10">
                        <h3 class="text-[10px] md:text-xs font-black text-slate-900 uppercase tracking-[0.2em] whitespace-nowrap italic">Warta Terpopuler Lainnya</h3>
                        <div class="h-px w-full bg-slate-100"></div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($relatedNews as $related)
                            <a href="{{ route('news.show', $related) }}"
                                class="group flex flex-col gap-4">
                                @if($related->featured_image)
                                    <div class="aspect-video rounded-2xl overflow-hidden border border-slate-100 shadow-sm relative">
                                        <img src="{{ Storage::url($related->featured_image) }}" 
                                             alt="{{ $related->title }}" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                        <div class="absolute inset-0 bg-indigo-600/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    </div>
                                @endif

                                <div class="px-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="text-[8px] font-black text-indigo-600 uppercase tracking-widest">{{ $related->category }}</span>
                                        <span class="h-px w-4 bg-slate-300"></span>
                                        <time class="text-[8px] text-slate-400 font-bold uppercase">{{ $related->published_at->locale('id')->isoFormat('D MMM YYYY') }}</time>
                                    </div>
                                    <h4 class="text-xs md:text-sm font-black text-slate-900 leading-tight group-hover:text-indigo-600 transition-colors uppercase tracking-tight">
                                        {{ $related->title }}
                                    </h4>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection