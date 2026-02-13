@extends(Auth::check() ? 'layouts.app-tailwind' : 'layouts.public-tailwind')

@section('title', 'Berita & Informasi - SIAP SK Desa Ciasmara')

@section('content')
    <!-- Official Hero Section for News Index -->
    <header class="relative bg-slate-900 pt-32 pb-24 overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0 text-center">
            <img src="{{ asset('images/desaciasmara.jpg') }}" alt="Desa Ciasmara"
                class="w-full h-full object-cover opacity-20">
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

                <h1 class="text-3xl md:text-5xl font-outfit font-black text-white leading-tight mb-4 tracking-tight uppercase">
                    Warta <span class="text-indigo-400 font-outfit">Terupdate.</span>
                </h1>
                <p class="text-slate-400 text-[10px] md:text-xs font-bold uppercase tracking-[0.2em] max-w-2xl italic leading-relaxed">
                    Informasi resmi, perkembangan pembangunan, dan kabar terkini Terminal Pelayanan Digital Desa Ciasmara.
                </p>
            </div>
        </div>
    </header>

    <div class="bg-white min-h-screen relative z-10 -mt-10 rounded-t-[2.5rem] md:rounded-t-[3.5rem] shadow-2xl border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 pt-12 pb-24">
            @if($news->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-10">
                    @foreach($news as $item)
                        <article
                            class="group flex flex-col bg-white rounded-3xl border border-slate-100 overflow-hidden hover:border-indigo-100 hover:shadow-2xl hover:shadow-indigo-900/5 transition-all duration-500">
                            <!-- Premium Image Cover -->
                            <a href="{{ route('news.show', $item) }}" class="relative h-48 md:h-64 overflow-hidden block">
                                @if($item->featured_image)
                                    <img src="{{ Storage::url($item->featured_image) }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000"
                                        alt="{{ $item->title }}">
                                @else
                                    <div class="w-full h-full bg-slate-50 flex items-center justify-center text-slate-200">
                                        <i class="fa-solid fa-newspaper text-5xl"></i>
                                    </div>
                                @endif

                                <div class="absolute top-4 left-4">
                                    <span
                                        class="px-3 py-1 bg-white/95 backdrop-blur-md border border-slate-100 text-slate-800 text-[8px] md:text-[9px] font-black uppercase tracking-widest rounded-lg shadow-sm">
                                        {{ $item->category_label ?? ucfirst($item->category) }}
                                    </span>
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            </a>

                            <!-- Card Contents -->
                            <div class="p-6 md:p-8 flex-grow flex flex-col">
                                <div class="flex items-center gap-3 text-[9px] font-black text-slate-400 uppercase tracking-widest mb-4">
                                    <time class="font-outfit">{{ $item->published_at->locale('id')->isoFormat('D MMM YYYY') }}</time>
                                    <span class="h-1 w-1 rounded-full bg-indigo-200"></span>
                                    <span class="text-indigo-600">{{ $item->author->name }}</span>
                                </div>

                                <h2 class="text-sm md:text-xl font-black text-slate-900 leading-tight mb-4 group-hover:text-indigo-600 transition-colors tracking-tight uppercase">
                                    <a href="{{ route('news.show', $item) }}">{{ $item->title }}</a>
                                </h2>

                                <p class="text-slate-500 text-[11px] md:text-sm leading-relaxed mb-6 line-clamp-3 font-medium">
                                    {{ $item->excerpt ?? Str::limit(strip_tags($item->content), 120) }}
                                </p>

                                <div class="mt-auto pt-6 border-t border-slate-50">
                                    <a href="{{ route('news.show', $item) }}"
                                        class="inline-flex items-center text-[10px] md:text-[11px] font-black text-slate-900 uppercase tracking-widest group/link gap-2 hover:text-indigo-600 transition-all">
                                        Selengkapnya
                                        <div class="h-8 w-8 rounded-full bg-slate-50 flex items-center justify-center group-hover/link:bg-indigo-600 group-hover/link:text-white transition-all">
                                            <i class="fa-solid fa-arrow-right text-[8px] group-hover/link:translate-x-0.5 transition-transform"></i>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Custom Pagination -->
                @if($news->hasPages())
                    <div class="mt-16 flex justify-center">
                        <div class="bg-slate-50 p-2 rounded-2xl border border-slate-100 shadow-inner">
                            {{ $news->links() }}
                        </div>
                    </div>
                @endif
            @else
                <!-- Premium Empty State -->
                <div class="py-24 md:py-40 rounded-[3rem] border-2 border-dashed border-slate-100 flex flex-col items-center text-center">
                    <div class="h-20 w-20 rounded-3xl bg-slate-50 flex items-center justify-center text-slate-300 mb-8 border border-slate-100 shadow-sm">
                        <i class="fa-solid fa-newspaper text-3xl"></i>
                    </div>
                    <h3 class="text-lg md:text-xl font-black text-slate-900 uppercase tracking-widest italic">Belum Ada Warta</h3>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.2em] mt-3">Nantikan informasi terbaru dari kami segera.</p>
                </div>
            @endif
        </div>
    </div>
@endsection