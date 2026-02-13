@extends('layouts.app-tailwind')

@section('title', 'Ubah Warta - SIAP SK')

@section('content')
    <div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
        <!-- Breadcrumb & Back Action -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 md:mb-10">
            <nav aria-label="Breadcrumb">
                <ol
                    class="inline-flex items-center space-x-2 md:space-x-3 text-[10px] font-bold uppercase tracking-widest text-slate-400">
                    <li><a href="{{ route('admin.news.index') }}" class="hover:text-blue-600 transition-colors">Arsip
                            Warta</a></li>
                    <li class="flex items-center gap-2 md:gap-3">
                        <span class="h-1 w-1 bg-slate-300 rounded-full"></span>
                        <span class="text-slate-900">Ubah Berita</span>
                    </li>
                </ol>
            </nav>

            <a href="{{ route('admin.news.index') }}"
                class="inline-flex px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-[10px] md:text-xs font-bold text-slate-600 uppercase tracking-widest hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <!-- Main Formulation Card -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="bg-slate-50/50 px-6 py-5 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-xs md:text-sm font-bold text-slate-800 uppercase tracking-widest">Formulir Redaksi</h2>
                <i class="fa-solid fa-pen-to-square text-slate-300 text-lg"></i>
            </div>

            <div class="p-6 md:p-8">
                <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data"
                    class="space-y-6 md:space-y-8">
                    @csrf
                    @method('PATCH')

                    <!-- Basic Identification -->
                    <div class="space-y-6">
                        <div class="group">
                            <label for="title"
                                class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Judul
                                Utama Warta <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" id="title" value="{{ old('title', $news->title) }}" required
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all text-sm font-bold placeholder:text-slate-300 tracking-tight"
                                placeholder="Masukkan judul berita yang kuat dan jelas...">
                            @error('title') <p
                                class="mt-1.5 text-[10px] font-bold text-rose-500 uppercase tracking-widest">
                                {{ $message }}
                            </p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="group">
                                <label for="category"
                                    class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Kategori
                                    Rilis <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select id="category" name="category" required
                                        class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all text-sm appearance-none font-bold text-slate-600">
                                        <option value="news" {{ old('category', $news->category) == 'news' ? 'selected' : '' }}>Warta Utama
                                            (News)</option>
                                        <option value="announcement" {{ old('category', $news->category) == 'announcement' ? 'selected' : '' }}>Pengumuman Resmi</option>
                                        <option value="event" {{ old('category', $news->category) == 'event' ? 'selected' : '' }}>Agenda /
                                            Kegiatan Desa</option>
                                    </select>
                                    <i
                                        class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                                @error('category') <p
                                    class="mt-1.5 text-[10px] font-bold text-rose-500 uppercase tracking-widest">
                                    {{ $message }}
                                </p> @enderror
                            </div>

                            <div class="group">
                                <label for="status"
                                    class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Status
                                    Publikasi <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select id="status" name="status" required
                                        class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all text-sm appearance-none font-bold text-slate-600">
                                        <option value="draft" {{ old('status', $news->status) == 'draft' ? 'selected' : '' }}>Draft (Simpan
                                            Internal)</option>
                                        <option value="published" {{ old('status', $news->status) == 'published' ? 'selected' : '' }}>
                                            Published (Langsung Tayang)</option>
                                    </select>
                                    <i
                                        class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-100"></div>

                    <!-- Narration Content -->
                    <div class="space-y-6">
                        <div class="group">
                            <label for="excerpt"
                                class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Lead /
                                Ringkasan Singkat</label>
                            <textarea id="excerpt" name="excerpt" rows="3"
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all text-sm font-medium"
                                placeholder="Tuliskan 1-2 kalimat ringkasan yang menarik minat pembaca...">{{ old('excerpt', $news->excerpt) }}</textarea>
                        </div>

                        <div class="group">
                            <label for="content"
                                class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Naskah
                                Lengkap Berita <span class="text-rose-500">*</span></label>
                            <textarea id="content" name="content" rows="12" required
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all text-sm leading-relaxed"
                                placeholder="Tuangkan detail narasi warta di sini secara lengkap... (Gunakan Bahasa Indonesia yang baik dan benar)">{{ old('content', $news->content) }}</textarea>
                        </div>
                    </div>

                    <!-- Visual & Logistics -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                        <div class="group">
                            <label for="featured_image"
                                class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Unggah
                                Dokumentasi Visual</label>
                            
                            <div id="preview-container" class="{{ $news->featured_image ? '' : 'hidden' }} mb-4 p-2 border border-slate-200 bg-white rounded-xl shadow-sm inline-block">
                                <img id="image-preview" src="{{ $news->featured_image ? Storage::url($news->featured_image) : '#' }}" class="h-40 w-auto rounded-lg object-cover">
                                <div class="mt-2 text-[10px] font-bold text-blue-600 uppercase tracking-widest text-center">
                                    {{ $news->featured_image ? 'Current Image' : 'Preview' }}
                                </div>
                            </div>

                            <div class="relative border-2 border-dashed border-slate-200 rounded-xl p-8 text-center hover:border-blue-500 hover:bg-slate-50 transition-all cursor-pointer bg-slate-50"
                                onclick="document.getElementById('featured_image').click()">
                                <i
                                    class="fa-solid fa-cloud-arrow-up text-3xl text-slate-300 mb-3 group-hover:text-blue-500 transition-colors"></i>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-relaxed group-hover:text-blue-500 transition-colors">
                                    Klik untuk mengganti foto<br>
                                    <span class="text-[9px] font-normal lowercase">(jpg, png | max 2mb)</span>
                                </p>
                                <input id="featured_image" type="file" name="featured_image" accept="image/*" class="hidden"
                                    onchange="previewImage(this)">
                            </div>
                            <script>
                                function previewImage(input) {
                                    if (input.files && input.files[0]) {
                                        const reader = new FileReader();
                                        reader.onload = function (e) {
                                            document.getElementById('image-preview').src = e.target.result;
                                            document.getElementById('preview-container').classList.remove('hidden');
                                            
                                            // Update label text
                                            const label = document.querySelector('#preview-container div');
                                            if(label) label.textContent = 'New Image Selected';
                                        }
                                        reader.readAsDataURL(input.files[0]);
                                    }
                                }
                            </script> @error('featured_image') <p
                                class="mt-1.5 text-[10px] font-bold text-rose-500 uppercase tracking-widest">
                                {{ $message }}
                            </p> @enderror
                        </div>

                        <div class="group">
                            <label for="published_at"
                                class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Penjadwalan
                                Rilis (Optional)</label>
                            <input id="published_at" type="datetime-local" name="published_at"
                                value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}"
                                class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all text-sm font-bold text-slate-600">
                            <p
                                class="mt-2 text-[10px] font-medium text-slate-400 italic">
                                Kosongkan jika ingin tetap menggunakan jadwal sebelumnya atau terbit langsung (jika status public).
                            </p>
                        </div>
                    </div>

                    <!-- Submission Actions -->
                    <div class="pt-8 border-t border-slate-100 flex flex-col-reverse md:flex-row justify-end gap-3 md:gap-4">
                        <a href="{{ route('admin.news.index') }}"
                            class="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl text-[10px] md:text-xs font-bold uppercase tracking-widest hover:bg-slate-50 transition-all text-center">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-8 py-3 bg-blue-600 text-white rounded-xl text-[10px] md:text-xs font-bold uppercase tracking-widest hover:bg-blue-700 transition-all shadow-sm active:scale-[0.98]">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection