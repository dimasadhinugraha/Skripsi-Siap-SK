@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between">
        <div class="flex justify-between flex-1 sm:hidden gap-4">
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-6 py-3 text-xs font-black uppercase tracking-widest text-blue-300 bg-white border-2 border-blue-200 cursor-default leading-5">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center px-6 py-3 text-xs font-black uppercase tracking-widest text-blue-900 bg-white border-2 border-blue-900 leading-5 hover:bg-blue-50 focus:outline-none transition ease-in-out duration-150 shadow-[4px_4px_0px_0px_rgba(30,58,138,1)] active:translate-x-0.5 active:translate-y-0.5 active:shadow-none">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center px-6 py-3 text-xs font-black uppercase tracking-widest text-blue-900 bg-white border-2 border-blue-900 leading-5 hover:bg-blue-50 focus:outline-none transition ease-in-out duration-150 shadow-[4px_4px_0px_0px_rgba(30,58,138,1)] active:translate-x-0.5 active:translate-y-0.5 active:shadow-none">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span class="relative inline-flex items-center px-6 py-3 text-xs font-black uppercase tracking-widest text-blue-300 bg-white border-2 border-blue-200 cursor-default leading-5">
                    {!! __('pagination.next') !!}
                </span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-blue-800">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="text-blue-600">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="text-blue-600">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('of') !!}
                    <span class="text-blue-600">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex gap-2">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                            <span class="relative inline-flex items-center p-3 text-sm font-black text-blue-200 bg-white border-2 border-blue-100 cursor-default leading-5" aria-hidden="true">
                                <i class="fa-solid fa-chevron-left w-4 h-4 flex items-center justify-center"></i>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center p-3 text-sm font-black text-blue-900 bg-white border-2 border-blue-900 leading-5 hover:bg-blue-50 focus:z-10 focus:outline-none transition shadow-[3px_3px_0px_0px_rgba(30,58,138,1)] active:translate-x-0.5 active:translate-y-0.5 active:shadow-none" aria-label="{{ __('pagination.previous') }}">
                            <i class="fa-solid fa-chevron-left w-4 h-4 flex items-center justify-center"></i>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span class="relative inline-flex items-center px-4 py-3 -ml-px text-xs font-black text-blue-300 bg-white border-2 border-blue-100 cursor-default leading-5">{{ $element }}</span>
                            </span>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span class="relative inline-flex items-center px-4 py-3 -ml-px text-xs font-black text-white bg-blue-900 border-2 border-blue-900 cursor-default leading-5">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-3 -ml-px text-xs font-black text-blue-900 bg-white border-2 border-blue-900 leading-5 hover:bg-blue-50 focus:z-10 focus:outline-none transition shadow-[3px_3px_0px_0px_rgba(30,58,138,1)] active:translate-x-0.5 active:translate-y-0.5 active:shadow-none" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center p-3 text-sm font-black text-blue-900 bg-white border-2 border-blue-900 leading-5 hover:bg-blue-50 focus:z-10 focus:outline-none transition shadow-[3px_3px_0px_0px_rgba(30,58,138,1)] active:translate-x-0.5 active:translate-y-0.5 active:shadow-none" aria-label="{{ __('pagination.next') }}">
                            <i class="fa-solid fa-chevron-right w-4 h-4 flex items-center justify-center"></i>
                        </a>
                    @else
                        <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                            <span class="relative inline-flex items-center p-3 text-sm font-black text-blue-200 bg-white border-2 border-blue-100 cursor-default leading-5" aria-hidden="true">
                                <i class="fa-solid fa-chevron-right w-4 h-4 flex items-center justify-center"></i>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
