@extends('layouts.app-tailwind')

@section('title', 'Pusat Notifikasi - SIAP SK')

@section('content')
    <div class="max-w-4xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div
            class="mb-10 pt-8 pb-8 flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-slate-100">
            <div>
                <h1 class="text-3xl font-outfit font-bold text-slate-800 tracking-tight">
                    Pusat <span class="text-indigo-600">Notifikasi</span>
                </h1>
                <p class="text-slate-500 text-sm mt-1">
                    Arsip seluruh informasi dan aktivitas sistem Anda.
                </p>
            </div>

            @if(Auth::user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-xs font-bold rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>

        <!-- Notifications List -->
        <div class="space-y-4">
            @forelse($notifications as $notification)
                <div class="group relative rounded-2xl border transition-all duration-200 
                    {{ $notification->read_at 
                        ? 'bg-white border-slate-100 opacity-75' 
                        : 'bg-indigo-50/40 border-indigo-100 shadow-sm ring-1 ring-indigo-50' }}">
                    
                    <div class="p-5 flex items-start gap-4">
                        <!-- Simplified Icon -->
                        <div class="shrink-0 h-10 w-10 rounded-xl flex items-center justify-center transition-colors
                            {{ $notification->read_at ? 'bg-slate-50' : 'bg-white shadow-sm border border-indigo-50' }}">
                            @php
                                $icon = 'fa-bell text-slate-400';
                                if (str_contains($notification->type, 'Letter')) $icon = 'fa-file-invoice text-indigo-500';
                                if (str_contains($notification->type, 'Family')) $icon = 'fa-users text-emerald-500';
                                if (str_contains($notification->type, 'Verify')) $icon = 'fa-user-shield text-amber-500';
                                if (str_contains($notification->type, 'News')) $icon = 'fa-newspaper text-indigo-400';
                            @endphp
                            <i class="fa-solid {{ $icon }} text-base"></i>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] font-bold {{ $notification->read_at ? 'text-slate-400' : 'text-indigo-600' }} uppercase tracking-widest">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                                @unless($notification->read_at)
                                    <span class="px-1.5 py-0.5 rounded-md bg-indigo-600 text-[8px] font-black text-white uppercase tracking-tighter shadow-sm shadow-indigo-100">NEW</span>
                                @endunless
                            </div>
                            
                            <p class="text-sm font-bold {{ $notification->read_at ? 'text-slate-600' : 'text-slate-800' }} leading-relaxed mb-3">
                                {{ $notification->data['message'] ?? 'Aktivitas baru terdeteksi.' }}
                            </p>

                            @if(isset($notification->data['action_url']))
                                <a href="{{ $notification->data['action_url'] }}"
                                    class="inline-flex items-center gap-2 text-[10px] font-black text-indigo-600 uppercase tracking-widest hover:gap-3 transition-all">
                                    Lihat Detail <i class="fa-solid fa-arrow-right text-[8px]"></i>
                                </a>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="shrink-0">
                            <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="h-8 w-8 flex items-center justify-center text-slate-300 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition-all"
                                    title="Hapus Notifikasi">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    @unless($notification->read_at)
                        <!-- Edge Highlight -->
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 h-8 w-1 bg-indigo-600 rounded-r-full"></div>
                    @endunless
                </div>
            @empty
                <div class="py-24 text-center">
                    <div
                        class="h-16 w-16 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-slate-300 text-2xl mx-auto mb-4">
                        <i class="fa-solid fa-bell-slash"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-widest mb-1">Kosong</h3>
                    <p class="text-slate-400 text-xs font-medium">Belum ada notifikasi untuk Anda saat ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($notifications->hasPages())
            <div class="mt-12">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
@endsection