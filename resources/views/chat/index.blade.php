@extends('layouts.app-tailwind')

@section('title', 'Chat & Komunikasi - SIAP SK')

@section('content')
    <!-- Mobile Device Warning Modal -->
    <div id="mobile-warning-modal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[9999] flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden transform scale-95 opacity-0 transition-all duration-300">
            <!-- Header -->
            <div class="bg-gradient-to-br from-amber-500 to-orange-600 px-8 py-10 text-center">
                <div class="h-20 w-20 mx-auto rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mb-4">
                    <i class="fa-solid fa-desktop text-white text-4xl"></i>
                </div>
                <h3 class="text-2xl font-black text-white mb-2">Akses Desktop Diperlukan</h3>
                <p class="text-amber-50 text-sm font-medium">Fitur chat memerlukan layar yang lebih besar</p>
            </div>
            
            <!-- Content -->
            <div class="px-8 py-8">
                <div class="space-y-4 mb-8">
                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 flex-shrink-0">
                            <i class="fa-solid fa-exclamation-triangle text-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900 mb-1">Pengalaman Terbaik</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">Fitur chat dirancang untuk memberikan pengalaman terbaik pada komputer atau laptop dengan layar yang lebih luas.</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="h-10 w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 flex-shrink-0">
                            <i class="fa-solid fa-laptop text-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900 mb-1">Cara Mengakses</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">Silakan buka halaman ini menggunakan komputer atau laptop untuk menggunakan fitur chat.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Action Button -->
                <button onclick="window.history.back()" 
                    class="w-full px-6 py-4 rounded-2xl bg-slate-900 text-white font-bold text-sm hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/20">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Halaman Sebelumnya
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto">
        <!-- Minimalist Page Header -->
        <div class="mb-10 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Pesan & Obrolan</h1>
                <p class="text-slate-500 text-sm mt-2">Komunikasi langsung dengan admin dan pengurus desa.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col md:flex-row h-[calc(100vh-280px)] min-h-[600px] shadow-sm">

            <!-- Sidebar: Conversations List -->
            <div class="w-full md:w-80 lg:w-96 border-r border-slate-200 flex flex-col h-full">
                <!-- Search -->
                <div class="p-6 border-b border-slate-100">
                    <div class="relative">
                        <input type="text" placeholder="Cari kontak..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-0 text-sm font-medium transition-all">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    </div>
                </div>

                <!-- User List -->
                <div class="flex-1 overflow-y-auto" id="user-list">
                    @forelse($users as $user)
                        <div class="group px-6 py-4 border-b border-slate-50 hover:bg-slate-50 cursor-pointer transition-all chat-user-item relative"
                            data-user-id="{{ $user->username }}">
                            <div class="flex items-center gap-4">
                                <!-- Minimal Avatar -->
                                <div class="relative flex-shrink-0">
                                    <div class="h-11 w-11 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-sm border border-indigo-100">
                                        {{ $user->initials }}
                                    </div>
                                    @if($user->isOnline())
                                        <div class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-emerald-500 border-2 border-white"></div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-0.5">
                                        <h4 class="text-sm font-bold text-slate-900 truncate pr-2">
                                            {{ $user->name }}
                                        </h4>
                                        @if($user->unread_count > 0)
                                            <span class="px-1.5 py-0.5 rounded-md bg-indigo-600 text-[9px] font-bold text-white">
                                                {{ $user->unread_count }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 truncate opacity-70">
                                        {{ $user->last_message ? Str::limit($user->last_message->message, 35) : 'Belum ada percakapan' }}
                                    </p>
                                </div>
                            </div>
                            <!-- Selection Indicator -->
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-indigo-600 opacity-0 group-[.active]:opacity-100 transition-opacity"></div>
                        </div>
                    @empty
                        <div class="p-10 text-center">
                            <i class="fa-solid fa-user-group text-slate-200 text-3xl mb-3"></i>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kontak tidak ditemukan</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Chat Main Area -->
            <div class="flex-1 flex flex-col h-full bg-white relative">

                <!-- Simple Placeholder -->
                <div id="select-chat-placeholder" class="absolute inset-0 z-50 bg-white flex flex-col items-center justify-center p-12 text-center">
                    <div class="h-20 w-20 rounded-full bg-slate-50 flex items-center justify-center text-slate-200 text-3xl mb-6">
                        <i class="fa-regular fa-comment-dots"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Pilih Percakapan</h3>
                    <p class="text-slate-400 text-sm max-w-xs">Silakan pilih salah satu kontak disamping untuk memulai obrolan.</p>
                </div>

                <!-- Chat Header -->
                <div id="chat-window-header" class="px-8 py-5 border-b border-slate-100 flex items-center justify-between bg-white z-10 hidden">
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <div id="chat-user-initial" class="h-10 w-10 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-xs uppercase">
                            </div>
                            <div id="chat-user-online-indicator" class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full bg-slate-200 border-2 border-white">
                            </div>
                        </div>
                        <div>
                            <h4 id="chat-user-name" class="text-sm font-bold text-slate-900 leading-none"></h4>
                            <p id="chat-user-status" class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mt-1.5"></p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button class="h-9 w-9 rounded-lg text-slate-400 flex items-center justify-center hover:bg-slate-50 transition-all border border-slate-100">
                            <i class="fa-solid fa-ellipsis-vertical text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- Messages Stream -->
                <div id="messages-container" class="flex-1 overflow-y-auto p-8 space-y-6 bg-slate-50/30">
                    <!-- Messages will be injected here -->
                </div>

                <!-- Input Area -->
                <div id="chat-input-area" class="p-6 bg-white border-t border-slate-100 hidden">
                    <form id="message-form" class="flex items-center gap-4">
                        <input type="hidden" id="chat-id" name="chat_id">
                        <div class="flex-1 relative">
                            <input type="text" id="message-input" name="message" placeholder="Tulis pesan..."
                                class="w-full px-6 py-3.5 rounded-xl bg-slate-50 border-slate-200 focus:border-indigo-500 focus:ring-0 focus:bg-white transition-all text-sm font-medium">
                        </div>
                        <button type="submit"
                            class="h-12 px-6 rounded-xl bg-indigo-600 text-white flex items-center justify-center gap-2 hover:bg-indigo-700 transition-all font-bold text-sm shadow-md shadow-indigo-100">
                            <span>Kirim</span>
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            // Mobile Detection Function
            function isMobileDevice() {
                const userAgent = navigator.userAgent || navigator.vendor || window.opera;
                
                // Check for mobile devices
                const mobileRegex = /android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/i;
                
                // Check screen width (stricter - only very small screens)
                const isSmallScreen = window.innerWidth < 768;
                
                return mobileRegex.test(userAgent) || isSmallScreen;
            }

            // Show Mobile Warning Modal
            function showMobileWarning() {
                const modal = document.getElementById('mobile-warning-modal');
                const modalContent = modal.querySelector('.bg-white');
                
                if (modal) {
                    modal.classList.remove('hidden');
                    // Trigger animation
                    setTimeout(() => {
                        modalContent.classList.remove('scale-95', 'opacity-0');
                        modalContent.classList.add('scale-100', 'opacity-100');
                    }, 10);
                }
            }

            // Check if mobile on page load
            if (isMobileDevice()) {
                console.log('Mobile device detected. Showing warning...');
                showMobileWarning();
                // Don't initialize chat features on mobile
            } else {
                // Only initialize chat on desktop
                initializeChat();
            }

            // Declare all variables at IIFE scope
            var currentUserId = null;
            var pollInterval = null;
            var existingMessageIds = [];
            var readStatusInterval = null;
            var statusInterval = null;
            var currentChatId = null;
            var authUserEmail = '{{ auth()->user()->email }}';
            var csrfToken = '{{ csrf_token() }}';
            var isInitialized = false;

            function initializeChat() {
            function init() {
                console.log('Initializing Chat UI...');
                initChatUserClicks();
                initMessageForm();
                isInitialized = true;
            }

            // Support both standard page load and Turbo navigation
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }
            
            document.addEventListener('turbo:load', init);

            function initChatUserClicks() {
                var userList = document.getElementById('user-list');
                if (!userList || userList.dataset.chatInitialized) return;

                userList.addEventListener('click', function (e) {
                    var item = e.target.closest('.chat-user-item');
                    if (!item) return;

                    var userId = item.getAttribute('data-user-id');
                    console.log('Opening chat for user:', userId);
                    openChat(userId);
                });
                
                userList.dataset.chatInitialized = 'true';
            }

            function initMessageForm() {
                var form = document.getElementById('message-form');
                if (!form || form.dataset.chatInitialized) return;
                
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    sendMessage();
                });
                
                form.dataset.chatInitialized = 'true';
            }

            function openChat(userId) {
                // Stop all polling intervals first
                stopPolling();
                if (statusInterval) clearInterval(statusInterval);

                if (currentUserId) {
                    var prevEl = document.querySelector('.chat-user-item[data-user-id="' + currentUserId + '"]');
                    if (prevEl) prevEl.classList.remove('active');
                }

                currentUserId = userId;
                var currEl = document.querySelector('.chat-user-item[data-user-id="' + userId + '"]');
                if (currEl) currEl.classList.add('active');

                // Show loading state
                var placeholder = document.getElementById('select-chat-placeholder');
                placeholder.querySelector('h3').textContent = 'Memuat...';
                placeholder.querySelector('p').textContent = 'Sedang membuka percakapan...';

                fetch('/chat/with/' + userId)
                    .then(r => {
                        if (!r.ok) {
                            throw new Error('HTTP error! status: ' + r.status);
                        }
                        return r.json();
                    })
                    .then(data => {
                        console.log('Chat data loaded:', data);
                        // Show chat window after successful fetch
                        document.getElementById('select-chat-placeholder').classList.add('hidden');
                        document.getElementById('chat-window-header').classList.remove('hidden');
                        document.getElementById('chat-input-area').classList.remove('hidden');

                        document.getElementById('chat-user-name').textContent = data.user.name;
                        document.getElementById('chat-user-initial').textContent = data.user.initials;
                        document.getElementById('chat-id').value = data.chat_id;
                        currentChatId = data.chat_id;

                        updateStatus(data.user.is_online);
                        existingMessageIds = []; // Reset existing IDs on chat switch
                        renderMessages(data.messages);

                        if (data.messages.length) {
                            existingMessageIds = data.messages.map(m => m.id);
                        }

                        startPolling(data.chat_id);
                        startReadStatusPolling(data.chat_id);
                        startStatusPolling();
                    })
                    .catch(err => {
                        console.error('Chat load error', err);
                        // Hide chat window and show placeholder on error
                        document.getElementById('chat-window-header').classList.add('hidden');
                        document.getElementById('chat-input-area').classList.add('hidden');
                        
                        // Show error message
                        var placeholder = document.getElementById('select-chat-placeholder');
                        placeholder.classList.remove('hidden');
                        placeholder.querySelector('h3').textContent = 'Gagal Memuat Chat';
                        placeholder.querySelector('p').textContent = 'Terjadi kesalahan. Silakan coba lagi. Error: ' + err.message;
                        
                        // Remove active class from selected user
                        if (currEl) currEl.classList.remove('active');
                        currentUserId = null;
                    });
            }

            function updateStatus(isOnline) {
                var statusElement = document.getElementById('chat-user-status');
                var onlineIndicator = document.getElementById('chat-user-online-indicator');
                if (isOnline) {
                    statusElement.textContent = 'Aktif';
                    statusElement.className = 'text-[10px] font-bold uppercase tracking-wider text-emerald-500 mt-1.5';
                    onlineIndicator.className = 'absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full bg-emerald-500 border-2 border-white';
                } else {
                    statusElement.textContent = 'Offline';
                    statusElement.className = 'text-[10px] font-bold uppercase tracking-wider text-slate-400 mt-1.5';
                    onlineIndicator.className = 'absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full bg-slate-200 border-2 border-white';
                }
            }

            function renderMessages(messages) {
                var container = document.getElementById('messages-container');
                container.innerHTML = '';
                
                if (messages.length === 0) {
                    container.innerHTML = `
                        <div class="flex flex-col items-center justify-center h-full opacity-40">
                             <div class="h-16 w-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 text-xl mb-4 border border-slate-200">
                                <i class="fa-regular fa-comments"></i>
                             </div>
                             <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Belum ada pesan</p>
                        </div>
                    `;
                } else {
                    messages.forEach(m => appendMessage(m, false));
                }
                
                container.scrollTop = container.scrollHeight;
            }

            function appendMessage(message, animate) {
                var container = document.getElementById('messages-container');
                var isMe = message.user_email === authUserEmail;
                var messageEl = document.createElement('div');
                messageEl.className = 'flex ' + (isMe ? 'justify-end' : 'justify-start') + (animate ? ' animate-fade-in' : '');

                var time = new Date(message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                var readIcon = message.is_read ? 'fa-check-double text-indigo-400' : 'fa-check text-slate-300';

                if (isMe) {
                    messageEl.innerHTML = `
                        <div class="max-w-[75%] flex flex-col items-end">
                            <div class="px-5 py-3 rounded-2xl rounded-tr-none bg-indigo-600 text-white text-sm font-medium shadow-sm">
                                ${escapeHtml(message.message)}
                            </div>
                            <div class="mt-1.5 flex items-center gap-1.5">
                                 <span class="text-[9px] font-bold text-slate-400 uppercase">${time}</span>
                                 <span class="message-read-status" data-message-id="${message.id}">
                                    <i class="fa-solid ${readIcon} text-[9px]"></i>
                                 </span>
                            </div>
                        </div>
                    `;
                } else {
                    messageEl.innerHTML = `
                        <div class="max-w-[75%] flex flex-col items-start">
                            <div class="px-5 py-3 rounded-2xl rounded-tl-none bg-white border border-slate-200 text-slate-700 text-sm font-medium shadow-sm">
                                ${escapeHtml(message.message)}
                            </div>
                            <div class="mt-1.5 text-[9px] font-bold text-slate-400 uppercase px-1">
                                ${time}
                            </div>
                        </div>
                    `;
                }

                container.appendChild(messageEl);
                if (animate) container.scrollTop = container.scrollHeight;
            }

            function sendMessage() {
                const chatId = document.getElementById('chat-id').value;
                const input = document.getElementById('message-input');
                if (!input) return;

                const message = input.value.trim();
                if (!message || !chatId) return;

                // Aggressively clear input immediately
                const sentMsg = message;
                input.value = '';
                
                // Extra insurance to clear value (some browsers/toolkits might conflict)
                setTimeout(() => { 
                    if (input.value === sentMsg) input.value = ''; 
                }, 0);
                
                input.focus();

                fetch('/chat/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ chat_id: chatId, message: sentMsg })
                })
                    .then(r => {
                        if (!r.ok) throw new Error('Send failed');
                        return r.json();
                    })
                    .then(data => {
                        appendMessage(data.message, true);
                        existingMessageIds.push(data.message.id);
                        
                        // Scroll to bottom one last time after successful append
                        const container = document.getElementById('messages-container');
                        if (container) container.scrollTop = container.scrollHeight;
                    })
                    .catch(err => {
                        console.error('Send error:', err);
                        // We choose NOT to restore the value here to avoid "stuck" text issues,
                        // unless it's critical. For now, let's keep it empty as requested.
                    });
            }

            function startPolling(chatId) {
                stopPolling();
                pollInterval = setInterval(() => {
                    fetch('/chat/' + chatId + '/messages', { headers: { 'X-Polling-Request': 'true' } })
                        .then(r => r.json())
                        .then(messages => {
                            var newMsgs = messages.filter(m => !existingMessageIds.includes(m.id));
                            if (newMsgs.length) {
                                newMsgs.forEach(m => {
                                    appendMessage(m, true);
                                    existingMessageIds.push(m.id);
                                });
                            }
                        });
                }, 2000);
            }

            function stopPolling() {
                if (pollInterval) {
                    clearInterval(pollInterval);
                    pollInterval = null;
                }
                if (readStatusInterval) {
                    clearInterval(readStatusInterval);
                    readStatusInterval = null;
                }
                if (statusInterval) {
                    clearInterval(statusInterval);
                    statusInterval = null;
                }
            }

            function startReadStatusPolling(chatId) {
                readStatusInterval = setInterval(() => {
                    fetch('/chat/' + chatId + '/read-status', { headers: { 'Accept': 'application/json' } })
                        .then(r => r.json())
                        .then(status => {
                            Object.keys(status).forEach(id => {
                                var el = document.querySelector('.message-read-status[data-message-id="' + id + '"] i');
                                if (el) {
                                    el.className = status[id] ? 'fa-solid fa-check-double text-indigo-400 text-[9px]' : 'fa-solid fa-check text-slate-300 text-[9px]';
                                }
                            });
                        });
                }, 4000);
            }

            function startStatusPolling() {
                if (statusInterval) {
                    clearInterval(statusInterval);
                    statusInterval = null;
                }
                statusInterval = setInterval(() => {
                    if (!currentUserId) return;
                    fetch('/chat/with/' + currentUserId, { headers: { 'X-Polling-Request': 'true' } })
                        .then(r => r.json())
                        .then(data => updateStatus(data.user.is_online))
                        .catch(err => console.error('Status polling error', err));
                }, 15000);
            }

            function escapeHtml(text) {
                var d = document.createElement('div');
                d.textContent = text;
                return d.innerHTML;
            }
            } // End of initializeChat()
        })();
    </script>
    <style>
        .chat-user-item.active {
            background-color: #f8fafc;
            border-bottom-color: transparent;
        }

        .chat-user-item.active h4 {
            color: #4f46e5;
        }

        #messages-container::-webkit-scrollbar {
            width: 4px;
        }

        #messages-container::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease forwards;
        }
    </style>
@endpush