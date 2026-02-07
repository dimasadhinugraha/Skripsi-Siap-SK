@extends(Auth::check() ? 'layouts.app-tailwind' : 'layouts.public-tailwind')

@section('title', 'Berita & Informasi - SIAP SK Desa Ciasmara')

@section('content')
    <div class="min-h-screen {{ Auth::check() ? 'pt-8' : 'pt-24' }} pb-20 px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Minimalist Header -->
            <div class="mb-16 border-b border-slate-100 pb-10">
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Warta Desa Ciasmara</h1>
                <p class="text-slate-500 text-sm mt-2 max-w-2xl">
                    Informasi resmi, perkembangan pembangunan, dan kabar terkini dari Desa Ciasmara.
                </p>
            </div>

            @if($news->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($news as $item)
                        <article
                            class="group flex flex-col bg-white rounded-2xl border border-slate-100 overflow-hidden hover:border-slate-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                            <!-- Simple Image -->
                            <a href="{{ route('news.show', $item) }}" class="relative h-56 overflow-hidden block">
                                @if($item->featured_image)
                                    <img src="{{ Storage::url($item->featured_image) }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        alt="{{ $item->title }}">
                                @else
                                    <div class="w-full h-full bg-slate-50 flex items-center justify-center text-slate-200">
                                        <i class="fa-solid fa-image text-4xl"></i>
                                    </div>
                                @endif

                                <div class="absolute top-4 left-4">
                                    <span
                                        class="px-2.5 py-1 rounded-md bg-white/90 backdrop-blur-sm border border-slate-100 text-slate-700 text-[10px] font-bold uppercase tracking-wider shadow-sm">
                                        {{ $item->category_label ?? ucfirst($item->category) }}
                                    </span>
                                </div>
                            </a>

                            <!-- Card Body -->
                            <div class="p-6 flex-grow flex flex-col">
                                <div
                                    class="flex items-center gap-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">
                                    <span>{{ $item->published_at->format('d M Y') }}</span>
                                    <span class="h-1 w-1 rounded-full bg-slate-200"></span>
                                    <span>{{ $item->author->name }}</span>
                                </div>

                                <h2
                                    class="text-lg font-bold text-slate-900 leading-snug mb-3 group-hover:text-indigo-600 transition-colors">
                                    <a href="{{ route('news.show', $item) }}">{{ $item->title }}</a>
                                </h2>

                                <p class="text-slate-500 text-xs leading-relaxed mb-6 line-clamp-3">
                                    {{ $item->excerpt ?? Str::limit(strip_tags($item->content), 120) }}
                                </p>

                                <div class="mt-auto pt-6 border-t border-slate-50">
                                    <a href="{{ route('news.show', $item) }}"
                                        class="inline-flex items-center text-xs font-bold text-slate-900 group/link">
                                        Baca Selengkapnya
                                        <i
                                            class="fa-solid fa-chevron-right ml-2 text-[10px] group-hover/link:translate-x-1 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Simple Pagination -->
                @if($news->hasPages())
                    <div class="mt-16 flex justify-center">
                        {{ $news->links() }}
                    </div>
                @endif
            @else
                <!-- Minimalist Empty State -->
                <div class="py-24 rounded-3xl border-2 border-dashed border-slate-100 flex flex-col items-center text-center">
                    <div class="h-16 w-16 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 mb-6">
                        <i class="fa-solid fa-newspaper text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">Belum Ada Berita</h3>
                    <p class="text-slate-400 text-xs mt-2">Nantikan informasi terbaru dari kami segera.</p>
                </div>
            @endif
        </div>
    </div>
@endsection