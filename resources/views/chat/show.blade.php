@extends('layouts.app-tailwind')

@section('title', $chat->getTitleForUser(auth()->id()) . ' - SIAP SK')

@section('content')
    <!-- Mobile Device Warning Modal -->
    <div id="mobile-warning-modal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[9999] flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden transform scale-95 opacity-0 transition-all duration-300">
            <div class="bg-gradient-to-br from-amber-500 to-orange-600 px-8 py-10 text-center">
                <div class="h-20 w-20 mx-auto rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mb-4">
                    <i class="fa-solid fa-desktop text-white text-4xl"></i>
                </div>
                <h3 class="text-2xl font-black text-white mb-2">Akses Desktop Diperlukan</h3>
                <p class="text-amber-50 text-sm font-medium">Fitur chat memerlukan layar yang lebih besar</p>
            </div>
            <div class="px-8 py-8">
                <div class="space-y-4 mb-8">
                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 flex-shrink-0">
                            <i class="fa-solid fa-exclamation-triangle text-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900 mb-1">Pengalaman Terbaik</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">Fitur chat dirancang untuk memberikan pengalaman terbaik pada komputer atau laptop.</p>
                        </div>
                    </div>
                </div>
                <button onclick="window.location.href='{{ route('dashboard') }}'" 
                    class="w-full px-6 py-4 rounded-2xl bg-slate-900 text-white font-bold text-sm hover:bg-slate-800 transition-all shadow-lg">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Dashboard
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto">
        <!-- Back Link -->
        <div class="mb-4 md:mb-6 mt-4 md:mt-0">
            <a href="{{ route('chat.index') }}" class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-widest hover:text-indigo-600 transition-all flex items-center">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar Obrolan
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col h-[calc(100vh-220px)] min-h-[500px]">
            
            <!-- Chat Header -->
            <div class="px-4 py-4 md:px-8 md:py-6 border-b border-slate-100 flex items-center justify-between bg-white">
                <div class="flex items-center gap-3 md:gap-4">
                    <div class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-xs md:text-sm uppercase">
                        {{ strtoupper(substr($chat->getTitleForUser(auth()->id()), 0, 2)) }}
                    </div>
                    <div>
                        <h4 class="text-sm md:text-base font-bold text-slate-900 leading-none">
                            {{ $chat->getTitleForUser(auth()->id()) }}
                        </h4>
                        <p class="text-[9px] md:text-[10px] font-bold uppercase tracking-wider text-slate-400 mt-1 md:mt-2">
                             @if($chat->type === 'private') 
                                Percakapan Pribadi 
                             @elseif($chat->type === 'group') 
                                Grup &bull; {{ $participants->count() }} Anggota 
                             @else 
                                Siaran / Pengumuman 
                             @endif
                        </p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button id="info-btn" class="h-8 w-8 md:h-10 md:w-10 rounded-xl text-slate-400 flex items-center justify-center hover:bg-slate-50 transition-all border border-slate-100">
                        <i class="fa-solid fa-circle-info text-sm md:text-base"></i>
                    </button>
                </div>
            </div>

            <!-- Messages Stream -->
            <div id="messages-container" class="flex-1 overflow-y-auto p-4 md:p-8 space-y-4 md:space-y-6 bg-slate-50/30 custom-scrollbar">
                @forelse($messages as $message)
                    @php
                        $isMe = ($message->user_email === auth()->user()->email);
                    @endphp
                    <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}" data-message-id="{{ $message->id }}">
                        <div class="max-w-[75%] flex flex-col {{ $isMe ? 'items-end' : 'items-start' }}">
                            @if(!$isMe && $chat->type !== 'private')
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 px-1">{{ $message->user->name }}</p>
                            @endif
                            <div class="px-4 py-2.5 md:px-5 md:py-3 rounded-2xl {{ $isMe ? 'rounded-tr-none bg-indigo-600 text-white shadow-md shadow-indigo-100' : 'rounded-tl-none bg-white border border-slate-200 text-slate-700 shadow-sm' }} text-xs md:text-sm font-medium">
                                @if($message->type === 'image')
                                    <img src="{{ $message->getFileUrl() }}" class="rounded-lg mb-2 max-w-full h-auto">
                                @elseif($message->type === 'file')
                                    <a href="{{ route('chat.download-file', $message) }}" class="flex items-center gap-2 underline mb-2 opacity-80 decoration-1 underline-offset-4">
                                        <i class="fa-solid fa-file-arrow-down"></i> {{ $message->file_name }}
                                    </a>
                                @endif
                                <p>{{ $message->message }}</p>
                            </div>
                            <div class="mt-1.5 flex items-center gap-1.5 px-1">
                                <span class="text-[9px] font-bold text-slate-400 uppercase">{{ $message->created_at->format('H:i') }}</span>
                                @if($isMe)
                                    <span class="message-read-status" data-message-id="{{ $message->id }}">
                                        <i class="fa-solid {{ $message->is_read ? 'fa-check-double text-indigo-400' : 'fa-check text-slate-300' }} text-[9px]"></i>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="h-full flex flex-col items-center justify-center opacity-30">
                        <i class="fa-regular fa-comments text-5xl mb-4"></i>
                        <p class="text-xs font-black uppercase tracking-widest">Belum ada pesan</p>
                    </div>
                @endforelse
            </div>

            <!-- Message Input (Static in show view) -->
            <div class="p-4 md:p-6 bg-white border-t border-slate-100">
                <form id="message-form" class="flex items-center gap-2 md:gap-4">
                    @csrf
                    <input type="hidden" name="chat_id" value="{{ $chat->uuid }}">
                    <div class="flex-1">
                        <input type="text" name="message" id="message-input" placeholder="Tulis pesan..."
                            class="w-full px-4 py-3 md:px-6 md:py-3.5 rounded-xl bg-slate-50 border-slate-200 focus:border-indigo-600 focus:ring-0 focus:bg-white transition-all text-xs md:text-sm font-medium">
                    </div>
                    <button type="submit" class="h-10 md:h-12 px-4 md:px-6 rounded-xl bg-indigo-600 text-white flex items-center justify-center gap-2 hover:bg-indigo-700 transition-all font-bold text-xs md:text-sm shadow-md shadow-indigo-100">
                        <span>Kirim</span>
                        <i class="fa-solid fa-paper-plane text-[10px] md:text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Sidebar (Modal hidden by default) -->
    <div id="info-modal" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm flex justify-end transition-opacity opacity-0 pointer-events-none">
        <div class="w-full max-w-sm bg-white h-full shadow-2xl translate-x-full transition-transform duration-300 p-10 flex flex-col">
            <div class="flex items-center justify-between mb-10">
                <h3 class="text-xl font-bold text-slate-900">Detail Obrolan</h3>
                <button id="close-info" class="text-slate-400 hover:text-rose-500 transition-colors">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="space-y-8 flex-1 overflow-y-auto custom-scrollbar">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Judul</p>
                    <p class="text-sm font-bold text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-100">{{ $chat->title }}</p>
                </div>

                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Peserta ({{ $participants->count() }})</p>
                    <div class="space-y-4">
                        @foreach($participants as $p)
                            <div class="flex items-center gap-3">
                                <div class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-[10px]">
                                    {{ strtoupper(substr($p->name, 0, 2)) }}
                                </div>
                                <span class="text-xs font-bold text-slate-700">{{ $p->name }}</span>
                                @if($p->email == $chat->created_by_email)
                                    <span class="text-[8px] font-black uppercase bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded border border-indigo-100">Ketua</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            @if($chat->type !== 'announcement')
                <div class="pt-8 border-t border-slate-100">
                    <form method="POST" action="{{ route('chat.leave', $chat) }}">
                        @csrf
                        <button type="submit" class="w-full py-4 rounded-xl border-2 border-slate-50 text-rose-500 font-bold text-xs uppercase tracking-widest hover:bg-rose-50 hover:border-rose-100 transition-all">
                            Keluar dari Obrolan
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            // Mobile Detection
            function isMobileDevice() {
                const userAgent = navigator.userAgent || navigator.vendor || window.opera;
                const mobileRegex = /android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/i;
                const isSmallScreen = window.innerWidth < 768;
                return mobileRegex.test(userAgent) || isSmallScreen;
            }

            // Show Mobile Warning
            if (isMobileDevice()) {
                const modal = document.getElementById('mobile-warning-modal');
                const modalContent = modal.querySelector('.bg-white');
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            } else {
                // Only initialize chat if not mobile
                document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('messages-container');
                container.scrollTop = container.scrollHeight;

                const infoBtn = document.getElementById('info-btn');
                const infoModal = document.getElementById('info-modal');
                const closeInfo = document.getElementById('close-info');
                const sideContent = infoModal.querySelector('div');

                infoBtn.onclick = () => {
                    infoModal.classList.remove('opacity-0', 'pointer-events-none');
                    sideContent.classList.remove('translate-x-full');
                };

                closeInfo.onclick = () => {
                    infoModal.classList.add('opacity-0', 'pointer-events-none');
                    sideContent.classList.add('translate-x-full');
                };

                // Messaging implementation
                const messageForm = document.getElementById('message-form');
                messageForm.onsubmit = (e) => {
                    e.preventDefault();
                    const input = document.getElementById('message-input');
                    const text = input.value.trim();
                    if(!text) return;
                    
                    fetch('{{ route("chat.send-message", $chat) }}', {
                        method: 'POST',
                        body: new FormData(messageForm),
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if(data.success) {
                            input.value = '';
                            location.reload(); // Simple approach for show view
                        }
                    });
                };
            });
            }
        </script>
        <style>
            .custom-scrollbar::-webkit-scrollbar { width: 4px; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        </style>
    @endpush
@endsection