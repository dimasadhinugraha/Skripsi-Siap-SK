@extends('layouts.app-tailwind')

@section('title', 'Pusat Bantuan - SIAP SK Desa Ciasmara')

@section('content')
    <div class="max-w-4xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-12 border-b border-slate-200 mb-12">
            <nav class="flex text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-4">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                <span class="mx-3 text-slate-300">/</span>
                <span class="text-slate-900">Bantuan & FAQ</span>
            </nav>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight italic">Knowledge Base</h1>
            <p class="text-slate-500 mt-2 font-medium italic">Panduan operasional dan solusi kendala teknis sistem
                administrasi desa.</p>
        </div>

        <!-- Search Bar -->
        <div class="mb-16">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                    <i
                        class="fa-solid fa-magnifying-glass text-slate-300 group-focus-within:text-blue-600 transition-colors"></i>
                </div>
                <input type="text" id="faqSearch"
                    class="block w-full pl-14 pr-6 py-5 bg-white border border-slate-200 rounded-2xl text-slate-900 font-bold text-sm placeholder:text-slate-300 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all shadow-sm"
                    placeholder="Cari kendala atau kata kunci (contoh: surat, ktp, akun)...">
            </div>
        </div>

        <!-- FAQ Categories -->
        <div id="faqAccordion" class="space-y-16">
            @foreach($faqs as $category)
                <div class="faq-category-section">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="h-1.5 w-1.5 bg-blue-600 rounded-full"></div>
                        <h3 class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.3em] italic">
                            {{ $category['category'] }}
                        </h3>
                    </div>

                    <div class="space-y-4">
                        @foreach($category['items'] as $item)
                            <div class="faq-item group" data-searchable="{{ strtolower($item['question']) }}">
                                <button onclick="toggleFaq(this)"
                                    class="w-full text-left bg-white border border-slate-200 p-6 rounded-2xl flex items-start justify-between gap-6 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/5 transition-all group-active:scale-[0.99]">
                                    <span
                                        class="font-bold text-slate-800 text-sm italic group-hover:text-blue-700 transition-colors leading-relaxed">
                                        {{ $item['question'] }}
                                    </span>
                                    <span
                                        class="shrink-0 h-8 w-8 rounded-xl bg-slate-50 flex items-center justify-center border border-slate-200 transition-all faq-icon group-hover:bg-blue-50 group-hover:border-blue-200 group-hover:text-blue-600">
                                        <i class="fa-solid fa-plus text-[10px]"></i>
                                    </span>
                                </button>
                                <div class="faq-content hidden pt-4 px-6 pb-6">
                                    <div
                                        class="prose prose-slate max-w-none prose-p:font-medium prose-p:text-slate-500 prose-p:text-xs prose-p:leading-relaxed prose-li:font-medium prose-li:text-slate-500 prose-li:text-xs italic">
                                        {!! $item['answer'] !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- No Results -->
        <div id="noResults" class="hidden text-center py-20 bg-white border border-slate-200 rounded-[2.5rem]">
            <div class="h-16 w-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-300 mx-auto mb-6">
                <i class="fa-solid fa-search text-2xl"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-900 uppercase tracking-widest italic mb-2">Pencarian Tidak Ditemukan
            </h3>
            <p class="text-slate-400 font-medium italic text-[11px]">Silakan coba kata kunci lain atau hubungi admin desa.
            </p>
        </div>

        <!-- Footer Help -->
        <div class="mt-24 bg-slate-900 rounded-[2.5rem] p-10 md:p-14 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32"></div>

            <div class="relative flex flex-col md:flex-row items-center justify-between gap-10">
                <div class="text-center md:text-left">
                    <h3 class="text-xl font-bold italic mb-3">Butuh Bantuan Lebih Lanjut?</h3>
                    <p class="text-slate-400 font-medium text-xs max-w-sm leading-relaxed italic">
                        Staf administrasi Desa Ciasmara siap membantu Anda melalui kanal komunikasi resmi kami.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto">
                    <a href="https://wa.me/6281234567890" target="_blank"
                        class="w-full sm:w-auto px-8 py-4 bg-emerald-600 text-white font-bold text-[10px] uppercase tracking-widest rounded-2xl hover:bg-emerald-700 transition-all flex items-center justify-center gap-3">
                        <i class="fa-brands fa-whatsapp text-sm"></i> WhatsApp
                    </a>
                    <a href="{{ route('chat.index') }}"
                        class="w-full sm:w-auto px-8 py-4 bg-white/10 text-white font-bold text-[10px] uppercase tracking-widest rounded-2xl hover:bg-white/20 transition-all flex items-center justify-center gap-3 border border-white/10">
                        <i class="fa-solid fa-comments text-sm"></i> Live Chat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleFaq(button) {
            const content = button.nextElementSibling;
            const icon = button.querySelector('.faq-icon i');
            const iconContainer = button.querySelector('.faq-icon');

            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.classList.remove('fa-plus');
                icon.classList.add('fa-minus');
                iconContainer.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
                iconContainer.classList.remove('bg-slate-50', 'border-slate-200');
                button.classList.add('border-blue-500');
                button.classList.remove('border-slate-200');
            } else {
                content.classList.add('hidden');
                icon.classList.remove('fa-minus');
                icon.classList.add('fa-plus');
                iconContainer.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
                iconContainer.classList.add('bg-slate-50', 'border-slate-200');
                button.classList.remove('border-blue-500');
                button.classList.add('border-slate-200');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('faqSearch');
            const categorySections = document.querySelectorAll('.faq-category-section');
            const noResults = document.getElementById('noResults');

            if (searchInput) {
                searchInput.addEventListener('input', function (e) {
                    const term = e.target.value.toLowerCase();
                    let hasGlobalResults = false;

                    categorySections.forEach(section => {
                        const items = section.querySelectorAll('.faq-item');
                        let hasVisibleItems = false;

                        items.forEach(item => {
                            const text = item.dataset.searchable;
                            if (text.includes(term)) {
                                item.style.display = 'block';
                                hasVisibleItems = true;
                                hasGlobalResults = true;
                            } else {
                                item.style.display = 'none';
                            }
                        });

                        section.style.display = hasVisibleItems ? 'block' : 'none';
                    });

                    if (!hasGlobalResults && term !== '') {
                        noResults.classList.remove('hidden');
                    } else {
                        noResults.classList.add('hidden');
                    }
                });
            }
        });
    </script>
@endsection