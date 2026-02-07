@extends('layouts.app-tailwind')

@section('title', 'Tambah Berita Baru - SIAP SK')

@section('content')
    <div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
        <!-- Breadcrumb & Back Action -->
        <div class="flex items-center justify-between mb-12">
            <nav aria-label="Breadcrumb">
                <ol
                    class="inline-flex items-center space-x-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                    <li><a href="{{ route('admin.news.index') }}" class="hover:text-indigo-600 transition-colors">Arsip
                            Warta</a></li>
                    <li class="flex items-center gap-4">
                        <span class="h-1 w-1 bg-slate-300"></span>
                        <span class="text-indigo-600 font-black italic">Rilis Warta Baru</span>
                    </li>
                </ol>
            </nav>

            <a href="{{ route('admin.news.index') }}"
                class="inline-flex items-center gap-3 px-6 py-3 bg-white border-2 border-slate-900 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-slate-50 transition-all shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] active:translate-x-1 active:translate-y-1 active:shadow-none">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Main Formulation Card -->
        <div class="bg-white border-2 border-slate-900 shadow-[12px_12px_0px_0px_rgba(15,23,42,0.05)] overflow-hidden">
            <div class="bg-slate-900 px-10 py-6 text-white flex items-center justify-between">
                <h2 class="text-[10px] font-black uppercase tracking-[0.4em] italic">Electronic Press Release Form</h2>
                <i class="fa-solid fa-pen-nib opacity-30 text-xl"></i>
            </div>

            <div class="p-10">
                <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data"
                    class="space-y-10">
                    @csrf

                    <!-- Basic Identification -->
                    <div class="space-y-8">
                        <div class="group">
                            <label for="title"
                                class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3">Judul
                                Utama Warta <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required autofocus
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-outfit font-black text-xl placeholder:text-slate-300 uppercase tracking-tight"
                                placeholder="MASUKKAN JUDUL BERITA YANG KUAT DAN JELAS...">
                            @error('title') <p
                                class="mt-2 text-[10px] font-black text-rose-500 uppercase tracking-widest italic">
                                {{ $message }}
                            </p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="group">
                                <label for="category"
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3">Kategori
                                    Rilis <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select id="category" name="category" required
                                        class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-black text-xs uppercase appearance-none">
                                        <option value="">-- PILIH KLASIFIKASI --</option>
                                        <option value="news" {{ old('category') == 'news' ? 'selected' : '' }}>WARTA UTAMA
                                            (NEWS)</option>
                                        <option value="announcement" {{ old('category') == 'announcement' ? 'selected' : '' }}>PENGUMUMAN RESMI</option>
                                        <option value="event" {{ old('category') == 'event' ? 'selected' : '' }}>AGENDA /
                                            KEGIATAN DESA</option>
                                    </select>
                                    <i
                                        class="fa-solid fa-chevron-down absolute right-6 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                                </div>
                                @error('category') <p
                                    class="mt-2 text-[10px] font-black text-rose-500 uppercase tracking-widest italic">
                                    {{ $message }}
                                </p> @enderror
                            </div>

                            <div class="group">
                                <label for="status"
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3">Status
                                    Publikasi <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <select id="status" name="status" required
                                        class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-black text-xs uppercase appearance-none">
                                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Simpan
                                            Internal)</option>
                                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                                            Published (Langsung Tayang)</option>
                                    </select>
                                    <i
                                        class="fa-solid fa-chevron-down absolute right-6 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="border-dashed border-slate-200">

                    <!-- Narration Content -->
                    <div class="space-y-8">
                        <div class="group">
                            <label for="excerpt"
                                class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3">Lead /
                                Ringkasan Singkat (Lead Paragraph)</label>
                            <textarea id="excerpt" name="excerpt" rows="3"
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-bold text-sm italic"
                                placeholder="Tuliskan 1-2 kalimat ringkasan yang menarik minat pembaca...">{{ old('excerpt') }}</textarea>
                        </div>

                        <div class="group">
                            <label for="content"
                                class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3">Naskah
                                Lengkap Berita <span class="text-rose-500">*</span></label>
                            <textarea id="content" name="content" rows="12" required
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-medium text-lg leading-relaxed"
                                placeholder="Tuangkan detail narasi warta di sini secara lengkap... (Gunakan Bahasa Indonesia yang baik dan benar)">{{ old('content') }}</textarea>
                        </div>
                    </div>

                    <!-- Visual & Logistics -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 pt-6">
                        <div class="group">
                            <label for="featured_image"
                                class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 text-indigo-600">Unggah
                                Dokumentasi Visual</label>
                            <div id="preview-container"
                                class="hidden mb-6 p-2 border-2 border-slate-900 bg-white shadow-[6px_6px_0px_0px_rgba(0,0,0,0.05)] inline-block">
                                <img id="image-preview" src="#" class="h-40 w-auto">
                                <div
                                    class="mt-2 text-[8px] font-black text-indigo-600 uppercase tracking-widest text-center">
                                    New Image Selected</div>
                            </div>
                            <div class="relative border-4 border-dashed border-slate-100 p-8 text-center hover:border-indigo-400 transition-all cursor-pointer bg-slate-50/50"
                                onclick="document.getElementById('featured_image').click()">
                                <i
                                    class="fa-solid fa-cloud-arrow-up text-4xl text-slate-200 mb-4 group-hover:text-indigo-500"></i>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-relaxed">
                                    Klik untuk mengunggah master foto<br>
                                    <span class="text-[8px] italic">(JPG, PNG | MAX 2MB)</span>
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
                                        }
                                        reader.readAsDataURL(input.files[0]);
                                    }
                                }
                            </script> @error('featured_image') <p
                                class="mt-2 text-[10px] font-black text-rose-500 uppercase tracking-widest italic">
                                {{ $message }}
                            </p> @enderror
                        </div>

                        <div class="group">
                            <label for="published_at"
                                class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3">Penjadwalan
                                Rilis (Optional)</label>
                            <input id="published_at" type="datetime-local" name="published_at"
                                value="{{ old('published_at') }}"
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-black text-xs">
                            <p
                                class="mt-4 text-[9px] font-bold text-slate-300 uppercase italic tracking-widest leading-relaxed">
                                Akan otomatis menggunakan waktu server jika dikosongkan pada status 'Published'.
                            </p>
                        </div>
                    </div>

                    <!-- Submission Actions -->
                    <div class="pt-12 border-t-2 border-slate-900 flex justify-end gap-6">
                        <button type="reset"
                            class="px-10 py-4 bg-white border-2 border-slate-200 text-slate-400 text-[10px] font-black uppercase tracking-widest hover:border-rose-600 hover:text-rose-600 transition-all">
                            Reset Form
                        </button>
                        <button type="submit"
                            class="px-12 py-5 bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.4em] hover:bg-indigo-600 transition-all shadow-[10px_10px_0px_0px_rgba(79,70,229,0.1)] active:shadow-none active:translate-x-1 active:translate-y-1">
                            Simpan & Finalisasi Warta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection