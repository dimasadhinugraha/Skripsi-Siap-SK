<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js - Load before Turbo -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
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



    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Poppins', sans-serif;
            /* Safe Area for Mobile Notch */
            padding-top: env(safe-area-inset-top);
            padding-left: env(safe-area-inset-left);
            padding-right: env(safe-area-inset-right);
            padding-bottom: env(safe-area-inset-bottom);
        }

        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .nav-item-active {
            border-left: 4px solid white;
        }
    </style>

    @stack('styles')
</head>

<body class="h-full font-sans antialiased text-slate-900 text-sm md:text-base" x-data="{ sidebarOpen: false }">
    <div class="min-h-full">
        <!-- Sidebar for Mobile -->
        <div x-show="sidebarOpen" class="relative z-50 lg:hidden" role="dialog" aria-modal="true" x-cloak>
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm"
                @click="sidebarOpen = false"></div>

            <div class="fixed inset-0 flex">
                <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform"
                    x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in-out duration-300 transform"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                    class="relative mr-16 flex w-full max-w-xs flex-1 flex-col bg-slate-900 pb-4"
                    style="padding-top: calc(env(safe-area-inset-top) + 1.25rem);">

                    <div class="absolute top-0 right-0 -mr-12 pt-2" style="top: env(safe-area-inset-top);">
                        <button type="button"
                            class="ml-1 flex h-10 w-10 items-center justify-center focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white border border-white"
                            @click="sidebarOpen = false">
                            <span class="sr-only">Close sidebar</span>
                            <i class="fa-solid fa-xmark text-white text-xl"></i>
                        </button>
                    </div>

                    <div class="flex flex-shrink-0 items-center px-6 border-b border-slate-800 pb-6">
                        <div class="bg-white rounded-lg p-1.5 mr-3 shadow-sm flex items-center justify-center"
                            style="width: 38px; height: 38px;">
                            <img class="h-6 w-auto" src="{{ asset('images/ciasmara.png') }}" alt="Logo">
                        </div>
                        <div class="flex flex-col">
                            <h1 class="text-white font-outfit font-black text-xl leading-none tracking-tighter">
                                SIAP<span class="text-indigo-500">SK</span></h1>
                            <p class="text-slate-400 text-[11px] tracking-[0.2em] font-bold uppercase mt-1">Desa Ciasmara
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 h-0 flex-1 overflow-y-auto">
                        <nav class="space-y-1 px-3">
                            @include('layouts.partials.tailwind-nav-items')
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar for Desktop -->
        <div
            class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-72 lg:flex-col lg:border-r lg:border-slate-800 lg:bg-slate-900 lg:pb-4"
            style="padding-top: calc(env(safe-area-inset-top) + 1.25rem);">
            <div class="flex flex-shrink-0 items-center px-8 mb-8 border-b border-slate-800 pb-8">
                <div class="bg-white rounded-xl p-2 mr-4 shadow-lg flex items-center justify-center"
                    style="width: 48px; height: 48px;">
                    <img class="h-8 w-auto" src="{{ asset('images/ciasmara.png') }}" alt="Logo">
                </div>
                <div class="flex flex-col">
                    <h1 class="text-white font-outfit font-black text-2xl leading-none tracking-tighter">SIAP<span
                            class="text-indigo-500">SK</span></h1>
                    <p class="text-indigo-400 text-xs tracking-[0.25em] font-black uppercase mt-1.5">Desa Ciasmara
                    </p>
                </div>
            </div>

            <div class="mt-2 flex h-0 flex-1 flex-col overflow-y-auto">
                <nav class="flex-1 space-y-1 px-4">
                    @include('layouts.partials.tailwind-nav-items')
                </nav>
            </div>

            <div class="flex flex-shrink-0 border-t border-slate-800 p-4 bg-slate-950">
                <div class="group block w-full flex-shrink-0">
                    <div class="flex items-center">
                        <div class="relative">
                            @if(Auth::user()->profile_photo)
                                <img class="inline-block h-10 w-10 border border-slate-700"
                                    src="{{ secure_file_url(Auth::user()->profile_photo, 'profile-photo') }}" alt="">
                            @else
                                <div
                                    class="inline-flex h-10 w-10 items-center justify-center bg-indigo-600 font-bold text-white">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="absolute -bottom-1 -right-1 h-3 w-3 border-2 border-slate-900 bg-green-500">
                            </div>
                        </div>
                        <div class="ml-3 truncate">
                            <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] font-black text-slate-500 uppercase tracking-widest mt-1">
                                {{ Auth::user()->role }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Wrapper -->
        <div class="flex flex-col lg:pl-72">
            <!-- Navbar -->
            <div class="sticky top-0 z-40 flex h-16 flex-shrink-0 bg-white border-b border-slate-200 lg:border-none">
                <button type="button"
                    class="border-r border-slate-200 px-4 text-slate-500 focus:outline-none focus:ring-0 lg:hidden"
                    @click="sidebarOpen = true">
                    <i class="fa-solid fa-bars-staggered text-xl"></i>
                </button>
                <div class="flex flex-1 justify-between px-4 sm:px-6 lg:px-8 bg-white border-b border-slate-100">
                    <div class="flex flex-1 items-center">
                        <!-- Breadcrumbs or Search -->
                        <div class="hidden sm:block">
                            <div
                                class="flex items-center space-x-2 text-xs font-black uppercase tracking-widest text-slate-400">
                                <i class="fa-solid fa-home text-xs"></i>
                                <i class="fa-solid fa-chevron-right text-[8px] opacity-40"></i>
                                <span>Dashboard</span>
                            </div>
                        </div>
                    </div>
                    <div class="ml-4 flex items-center md:ml-6 space-x-6">
                        <!-- Date Display -->
                        <div class="hidden md:flex flex-col items-end border-r border-slate-100 pr-6">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em]">HARI
                                INI</span>
                            <span
                                class="text-xs font-black text-slate-700 uppercase">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span>
                        </div>

                        <!-- Notifications -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" type="button"
                                class="relative p-2 text-slate-500 hover:text-indigo-600 hover:bg-slate-50 focus:outline-none transition-all cursor-pointer rounded-lg">
                                <i class="fa-solid fa-bell text-lg pointer-events-none"></i>
                                @if(Auth::user()->unreadNotifications->count() > 0)
                                    <div
                                        class="absolute -top-1 -right-1 flex items-center justify-center min-w-[1.25rem] h-5 px-1.25 bg-rose-600 text-white text-[11px] font-black shadow-[2px_2px_0px_0px_rgba(0,0,0,0.1)] border-2 border-white pointer-events-none">
                                        {{ Auth::user()->unreadNotifications->count() }}
                                    </div>
                                @endif
                            </button>
                            <!-- Notification Dropdown -->
                            <div x-show="open" @click.away="open = false" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="fixed inset-x-4 top-20 md:absolute md:inset-x-auto md:right-0 md:top-full z-50 mt-2 md:w-80 origin-top md:origin-top-right bg-white py-0 border border-slate-200 shadow-2xl focus:outline-none">
                                <div
                                    class="px-4 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-widest">Notifikasi
                                    </h3>
                                    <span
                                        class="text-[11px] bg-rose-600 text-white px-2 py-0.5 font-black uppercase tracking-widest">{{ Auth::user()->unreadNotifications->count() }}
                                        BARU</span>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    @forelse(Auth::user()->notifications()->latest()->take(5)->get() as $notification)
                                        @php
                                            $notificationUrl = $notification->data['url'] ?? route('notifications.index');
                                        @endphp
                                        <a href="{{ $notificationUrl }}?notification_id={{ $notification->id }}"
                                            class="block px-4 py-4 hover:bg-slate-50 transition-colors border-b border-slate-100 last:border-0 cursor-pointer {{ $notification->read_at ? 'opacity-75' : '' }}">
                                            <div class="flex items-start">
                                                <div class="flex-shrink-0">
                                                    @php
                                                        $notifIcon = 'fa-circle-info text-blue-500';
                                                        if (str_contains($notification->type, 'Letter'))
                                                            $notifIcon = 'fa-file-invoice text-indigo-500';
                                                        if (str_contains($notification->type, 'Family'))
                                                            $notifIcon = 'fa-users text-emerald-500';
                                                        if (str_contains($notification->type, 'Transfer'))
                                                            $notifIcon = 'fa-exchange-alt text-orange-500';
                                                        if (str_contains($notification->type, 'Account'))
                                                            $notifIcon = 'fa-user-check text-green-500';
                                                    @endphp
                                                    <div
                                                        class="h-8 w-8 bg-slate-100 border border-slate-200 flex items-center justify-center">
                                                        <i class="fa-solid {{ $notifIcon }} text-sm"></i>
                                                    </div>
                                                </div>
                                                <div class="ml-4 flex-1">
                                                    <p class="text-xs font-bold text-slate-800 leading-snug">
                                                        {{ $notification->data['message'] ?? 'Notifikasi Baru' }}
                                                    </p>
                                                    <p
                                                        class="text-[11px] font-black text-slate-400 uppercase tracking-widest mt-1">
                                                        {{ $notification->created_at->diffForHumans() }}
                                                    </p>
                                                </div>
                                                @unless($notification->read_at)
                                                    <div class="ml-2 h-2 w-2 bg-rose-600 flex-shrink-0 mt-2 rounded-full animate-pulse">
                                                    </div>
                                                @endunless
                                            </div>
                                        </a>
                                    @empty
                                        <div class="px-4 py-12 text-center">
                                            <i class="fa-solid fa-bell-slash text-slate-200 text-3xl mb-4"></i>
                                            <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest">
                                                Kosong</p>
                                        </div>
                                    @endforelse
                                </div>
                                <a href="{{ route('notifications.index') }}"
                                    class="block py-3 text-center text-xs font-black text-indigo-600 uppercase tracking-widest border-t border-slate-100 hover:bg-slate-50 transition-colors">LIHAT
                                    SEMUA</a>
                            </div>
                        </div>

                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" type="button"
                                class="flex items-center space-x-3 p-1 hover:bg-slate-50 transition-all border border-transparent">
                                @if(Auth::user()->profile_photo)
                                    <img class="h-9 w-9 object-cover border border-slate-200 shadow-sm"
                                        src="{{ secure_file_url(Auth::user()->profile_photo, 'profile-photo') }}" alt="">
                                @else
                                    <div
                                        class="h-9 w-9 bg-indigo-600 flex items-center justify-center font-bold text-white text-sm shadow-sm">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="hidden lg:block text-left pr-2">
                                    <p class="text-xs font-extrabold text-slate-800 leading-none">
                                        {{ Auth::user()->name }}
                                    </p>
                                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mt-1.5">
                                        {{ Auth::user()->role }}
                                    </p>
                                </div>
                                <i class="fa-solid fa-chevron-down text-[8px] text-slate-600"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="absolute right-0 z-50 mt-2 w-56 origin-top-right bg-white py-0 border border-slate-200 shadow-2xl focus:outline-none">
                                <div class="px-4 py-4 bg-slate-50 border-b border-slate-100">
                                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">
                                        Akses Akun</p>
                                    <p class="text-xs font-bold text-slate-800 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}"
                                    class="group flex items-center px-4 py-3 text-xs font-bold text-slate-700 hover:bg-indigo-600 hover:text-white border-b border-slate-50 transition-colors">
                                    <i
                                        class="fa-solid fa-user-gear mr-4 text-slate-400 group-hover:text-white/70 transition-colors"></i>
                                    Pengaturan Profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="group flex w-full items-center px-4 py-3 text-xs font-bold text-rose-600 hover:bg-rose-600 hover:text-white transition-colors">
                                        <i
                                            class="fa-solid fa-power-off mr-4 text-rose-400 group-hover:text-white/70 transition-colors"></i>
                                        Keluar Sistem
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <main class="flex-1 py-10 px-4 sm:px-6 lg:px-12">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
    
    <!-- Fix Alpine.js with Turbo -->
    <script>
        document.addEventListener('turbo:load', () => {
            // Re-initialize Alpine.js components after Turbo navigation
            if (window.Alpine) {
                window.Alpine.start();
            }
        });
        
        // Ensure Alpine works on first load
        document.addEventListener('alpine:init', () => {
            console.log('Alpine.js initialized');
        });
    </script>
</body>

</html>