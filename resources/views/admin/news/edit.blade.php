@extends('layouts.app-tailwind')

@section('title', 'Ubah Warta - SIAP SK')

@section('content')
    <div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header & Breadcrumb -->
        <div class="py-8 border-b border-slate-200 mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <nav class="flex text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">
                    <a href="{{ route('admin.news.index') }}" class="hover:text-blue-600 transition-colors">Arsip Warta</a>
                    <span class="mx-3 text-slate-300">/</span>
                    <span class="text-slate-900">Ubah Berita</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Konten Berita</h1>
            </div>

            <a href="{{ route('admin.news.index') }}"
                class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-semibold rounded-lg text-xs uppercase tracking-wider hover:bg-slate-50 transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <!-- Form Container -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-8 py-5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-[11px] font-bold text-slate-500 uppercase tracking-[0.2em]">Formulir Redaksi</h2>
            </div>

            <div class="p-8 md:p-12">
                <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data"
                    class="space-y-10">
                    @csrf
                    @method('PATCH')

                    <!-- Judul Utama -->
                    <div class="space-y-6">
                        <div class="group">
                            <label for="title"
                                class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Judul
                                Berita <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" id="title" value="{{ old('title', $news->title) }}" required
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-bold text-xl text-slate-900 placeholder:text-slate-300"
                                placeholder="Masukkan judul berita yang menarik...">
                            @error('title') <p class="mt-2 text-xs font-semibold text-rose-500 italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="category"
                                    class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Kategori
                                    <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select id="category" name="category" required
                                        class="w-full px-5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-bold text-sm text-slate-700 appearance-none cursor-pointer">
                                        <option value="news" {{ old('category', $news->category) == 'news' ? 'selected' : '' }}>Berita Utama</option>
                                        <option value="announcement" {{ old('category', $news->category) == 'announcement' ? 'selected' : '' }}>Pengumuman Resmi</option>
                                        <option value="event" {{ old('category', $news->category) == 'event' ? 'selected' : '' }}>Agenda Desa</option>
                                    </select>
                                    <i
                                        class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] pointer-events-none"></i>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label for="status"
                                    class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Status
                                    Publikasi <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select id="status" name="status" required
                                        class="w-full px-5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-bold text-sm text-slate-700 appearance-none cursor-pointer">
                                        <option value="draft" {{ old('status', $news->status) == 'draft' ? 'selected' : '' }}>
                                            Simpan sebagai Draft</option>
                                        <option value="published" {{ old('status', $news->status) == 'published' ? 'selected' : '' }}>Langsung Terbitkan</option>
                                    </select>
                                    <i
                                        class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] pointer-events-none"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="h-px bg-slate-100"></div>

                    <!-- Konten Narasi -->
                    <div class="space-y-8">
                        <div class="space-y-2">
                            <label for="excerpt"
                                class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Ringkasan
                                Singkat (Excerpt)</label>
                            <textarea id="excerpt" name="excerpt" rows="3"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm text-slate-600 italic leading-relaxed"
                                placeholder="Tulis ringkasan berita dalam 2-3 kalimat...">{{ old('excerpt', $news->excerpt) }}</textarea>
                        </div>

                        <div class="space-y-2">
                            <label for="content"
                                class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Isi Lengkap
                                Berita <span class="text-rose-500">*</span></label>
                            <textarea id="content" name="content" rows="12" required
                                class="w-full px-6 py-5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm text-slate-800 leading-relaxed font-medium">{{ old('content', $news->content) }}</textarea>
                        </div>
                    </div>

                    <!-- Media & Penjadwalan -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div class="space-y-4">
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Gambar
                                Utama</label>

                            <div class="flex items-start gap-6">
                                @if($news->featured_image)
                                    <div class="shrink-0">
                                        <div class="p-1 bg-white border border-slate-200 rounded-xl shadow-sm">
                                            <img src="{{ Storage::url($news->featured_image) }}" alt="Preview"
                                                class="h-32 w-32 object-cover rounded-lg shadow-inner master-image-active">
                                        </div>
                                        <p
                                            class="text-[9px] font-bold text-slate-400 mt-2 text-center uppercase tracking-widest">
                                            Gambar Saat Ini</p>
                                    </div>
                                @endif

                                <div class="flex-1">
                                    <div class="relative border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:border-blue-400 hover:bg-blue-50/30 transition-all cursor-pointer group"
                                        onclick="document.getElementById('featured_image').click()">
                                        <i
                                            class="fa-solid fa-cloud-arrow-up text-2xl text-slate-300 mb-3 group-hover:text-blue-500 transition-colors"></i>
                                        <p
                                            class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-relaxed">
                                            Klik untuk ganti foto<br>
                                            <span class="text-[8px] font-medium normal-case">(Saran: Rasio 16:9, Max
                                                2MB)</span>
                                        </p>
                                        <input id="featured_image" type="file" name="featured_image" accept="image/*"
                                            class="hidden" onchange="previewImage(this)">
                                    </div>
                                    @error('featured_image') <p class="mt-2 text-xs font-semibold text-rose-500 italic">
                                        {{ $message }}
                                    </p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="published_at"
                                class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Jadwal
                                Publikasi</label>
                            <input id="published_at" type="datetime-local" name="published_at"
                                value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}"
                                class="w-full px-5 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-bold text-sm text-slate-700">
                            <p class="mt-3 text-[10px] text-slate-400 font-medium leading-relaxed italic">
                                * Kosongkan jika ingin diterbitkan saat ini juga.
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-10 border-t border-slate-100 flex justify-end">
                        <button type="submit"
                            class="w-full md:w-auto px-10 py-4 bg-slate-900 text-white text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-blue-600 transition-all shadow-lg hover:shadow-blue-900/20">
                            Simpan Perubahan Berita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    let activeImg = document.querySelector('.master-image-active');
                    if (activeImg) {
                        activeImg.src = e.target.result;
                    } else {
                        const container = document.createElement('div');
                        container.className = "shrink-0";
                        container.innerHTML = `
                                <div class="p-1 bg-white border border-slate-200 rounded-xl shadow-sm">
                                    <img src="${e.target.result}" class="h-32 w-32 object-cover rounded-lg master-image-active">
                                </div>
                                <p class="text-[9px] font-bold text-blue-500 mt-2 text-center uppercase tracking-widest">Foto Baru</p>
                            `;
                        input.closest('.flex').insertBefore(container, input.closest('.flex-1'));
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection