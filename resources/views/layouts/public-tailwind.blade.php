<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="Sistem Informasi Administrasi Pengajuan Surat Keterangan Desa Ciasmara. Membawa layanan publik menuju era digital yang transparan dan efisien.">
    <meta name="keywords"
        content="Desa Ciasmara, Pamijahan, Bogor, SIAP SK, Administrasi Desa, Surat Keterangan Online">

    <title>@yield('title', config('app.name', 'SIAP SK'))</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/ciasmara.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/ciasmara.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ciasmara.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/ciasmara.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <!-- Custom CSS Variables -->
    <style>
        :root {
            --primary: #1e40af;
            --accent: #3b82f6;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            /* Safe Area for Mobile Notch */
            padding-top: env(safe-area-inset-top);
            padding-left: env(safe-area-inset-left);
            padding-right: env(safe-area-inset-right);
            padding-bottom: env(safe-area-inset-bottom);
        }
    </style>

    <!-- Performance & SPA-like Feel -->
    <script src="https://unpkg.com/@hotwired/turbo@8.0.0-beta.2/dist/turbo.es2017-umd.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.js"></script>

    <style>
        /* NProgress Customization */
        #nprogress .bar {
            background: #4f46e5 !important;
            height: 3px !important;
        }

        #nprogress .peg {
            box-shadow: 0 0 10px #4f46e5, 0 0 5px #4f46e5 !important;
        }
    </style>

    <script>
        // Configure NProgress
        NProgress.configure({ 
            showSpinner: false,
            trickleSpeed: 200,
            minimum: 0.1
        });

        // Initialize NProgress with Turbo
        document.addEventListener("turbo:click", function () {
            NProgress.start();
        });
        document.addEventListener("turbo:request-start", function () {
            NProgress.start();
        });
        document.addEventListener("turbo:before-render", function () {
            NProgress.done();
        });
        document.addEventListener("turbo:render", function () {
            NProgress.done();
        });
        document.addEventListener("turbo:load", function () {
            NProgress.done();
        });

        // Global safeguard for history back/forward
        window.addEventListener('popstate', function() {
            NProgress.done();
        });
    </script>


    @stack('styles')
</head>

<body class="h-full font-sans antialiased text-slate-900 overflow-x-hidden text-sm md:text-base">

    <!-- Premium Public Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/70 backdrop-blur-xl border-b border-white/20 shadow-sm"
        x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="/" class="flex items-center gap-3 group">
                        <div
                            class="h-10 w-10 bg-white border border-slate-200 flex items-center justify-center p-1.5 transition-transform group-hover:scale-105">
                            <img src="{{ asset('images/ciasmara.png') }}" alt="Logo"
                                class="h-full w-auto object-contain">
                        </div>
                        <span class="text-xl font-outfit font-black tracking-tighter text-slate-900 uppercase">SIAP<span
                                class="text-indigo-600">SK</span></span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-10">
                    <a href="/"
                        class="text-xs font-black uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition-colors">Beranda</a>
                    <a href="{{ route('news.index') }}"
                        class="text-xs font-black uppercase tracking-widest text-indigo-600">Berita & Info</a>
                    <a href="/login"
                        class="px-6 py-3 rounded-xl bg-slate-900 text-white text-xs font-black uppercase tracking-widest hover:bg-indigo-600 shadow-xl shadow-slate-200 transition-all">Masuk
                        Sistem</a>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-500 p-2">
                        <i class="fa-solid fa-bars-staggered text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-10" x-transition:enter-end="opacity-100 translate-y-0"
            class="md:hidden bg-white border-b border-slate-100 px-4 pt-2 pb-6 space-y-2">
            <a href="/" class="block px-4 py-3 text-xs font-black uppercase tracking-widest text-slate-500">Beranda</a>
            <a href="{{ route('news.index') }}"
                class="block px-4 py-3 text-xs font-black uppercase tracking-widest text-indigo-600">Berita & Info</a>
            <div class="pt-4 px-4">
                <a href="/login"
                    class="w-full py-4 rounded-xl bg-slate-900 text-white text-center text-xs font-black uppercase tracking-widest block">Masuk</a>
            </div>
        </div>
    </nav>

    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Premium Public Footer -->
    <footer class="bg-white border-t border-slate-100 pt-20 pb-10 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="h-10 w-10 bg-white border border-slate-200 flex items-center justify-center p-1.5">
                            <img src="{{ asset('images/ciasmara.png') }}" alt="Logo"
                                class="h-full w-auto object-contain">
                        </div>
                        <span class="text-xl font-outfit font-black tracking-tighter text-slate-900 uppercase">SIAP<span
                                class="text-indigo-600">SK</span></span>
                    </div>
                    <p class="text-slate-500 font-medium leading-relaxed max-w-sm mb-10">
                        Sistem Informasi Administrasi Pengajuan Surat Keterangan Desa Ciasmara. Membawa layanan
                        publik menuju era digital yang transparan dan efisien.
                    </p>
                    <div class="flex gap-4">
                        <a href="#"
                            class="h-10 w-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-all"><i
                                class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"
                            class="h-10 w-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center hover:bg-pink-500 hover:text-white transition-all"><i
                                class="fa-brands fa-instagram"></i></a>
                        <a href="#"
                            class="h-10 w-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center hover:bg-slate-900 hover:text-white transition-all"><i
                                class="fa-brands fa-x-twitter"></i></a>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-8 px-1">Tautan Cepat</h4>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-sm font-bold text-slate-600 hover:text-indigo-600">Berita
                                Terkini</a></li>
                        <li><a href="#" class="text-sm font-bold text-slate-600 hover:text-indigo-600">Profil Desa</a>
                        </li>
                        <li><a href="#" class="text-sm font-bold text-slate-600 hover:text-indigo-600">Layanan Surat</a>
                        </li>
                        <li><a href="#" class="text-sm font-bold text-slate-600 hover:text-indigo-600">FAQ</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-8 px-1">Kontak Kami</h4>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <i class="fa-solid fa-map-marked-alt text-indigo-500 text-lg mt-1"></i>
                            <p class="text-sm font-bold text-slate-600 leading-relaxed">Kantor Kepala Desa
                                Ciasmara<br>Bogor, Jawa Barat</p>
                        </div>
                        <div class="flex gap-4">
                            <i class="fa-solid fa-phone-volume text-indigo-500 text-lg mt-1"></i>
                            <p class="text-sm font-bold text-slate-600">+62 812-3456-7890</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-20 pt-10 border-t border-slate-50 text-center">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">&copy; {{ date('Y') }} SIAP
                    SK Ciasmara. Dikembangkan oleh Mahasiswa Telkom University Jakarta.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>

</html>