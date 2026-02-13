@extends('layouts.app-tailwind')

@section('title', 'Buat Chat Baru - SIAP SK')

@section('content')
    <!-- Mobile Device Warning Modal -->
    <div id="mobile-warning-modal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[9999] flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden transform scale-95 opacity-0 transition-all duration-300">
            <div class="bg-gradient-to-br from-amber-500 to-orange-600 px-6 py-8 md:px-8 md:py-10 text-center">
                <div class="h-16 w-16 md:h-20 md:w-20 mx-auto rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mb-4">
                    <i class="fa-solid fa-desktop text-white text-3xl md:text-4xl"></i>
                </div>
                <h3 class="text-xl md:text-2xl font-black text-white mb-2">Akses Desktop Diperlukan</h3>
                <p class="text-amber-50 text-xs md:text-sm font-medium">Fitur chat memerlukan layar yang lebih besar</p>
            </div>
            <div class="px-6 py-6 md:px-8 md:py-8">
                <button onclick="window.location.href='{{ route('chat.index') }}'" 
                    class="w-full px-4 py-3 md:px-6 md:py-4 rounded-2xl bg-slate-900 text-white font-bold text-xs md:text-sm hover:bg-slate-800 transition-all shadow-lg">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Chat
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="mb-6 md:mb-10 mt-4 md:mt-0">
            <a href="{{ route('chat.index') }}"
                class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-widest hover:text-indigo-600 transition-all flex items-center mb-2 md:mb-4">
                <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Chat
            </a>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Mulai Obrolan Baru</h1>
            <p class="text-slate-500 text-xs md:text-sm mt-2">Pilih jenis percakapan dan kontak yang ingin Anda hubungi.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden p-6 md:p-12">
            <form method="POST" action="{{ route('chat.store') }}" id="chatForm" class="space-y-6 md:space-y-10">
                @csrf

                <!-- Chat Type Selection -->
                <div>
                    <label class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-3 md:mb-6 block">Pilih Jenis
                        Percakapan</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-4">
                        <label for="private" class="relative block cursor-pointer group">
                            <input type="radio" name="type" value="private" id="private" class="sr-only peer" checked>
                            <div
                                class="p-4 md:p-6 border-2 border-slate-100 rounded-2xl transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50/30 group-hover:border-slate-200">
                                <div
                                    class="h-8 w-8 md:h-10 md:w-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mb-3 md:mb-4">
                                    <i class="fa-solid fa-user text-xs md:text-base"></i>
                                </div>
                                <p class="text-xs md:text-sm font-bold text-slate-900 mb-1">Pribadi</p>
                                <p class="text-[9px] md:text-[10px] text-slate-500 leading-relaxed font-medium">Obrolan satu lawan satu
                                </p>
                            </div>
                        </label>

                        <label for="group" class="relative block cursor-pointer group">
                            <input type="radio" name="type" value="group" id="group" class="sr-only peer">
                            <div
                                class="p-4 md:p-6 border-2 border-slate-100 rounded-2xl transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50/30 group-hover:border-slate-200">
                                <div
                                    class="h-8 w-8 md:h-10 md:w-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-3 md:mb-4">
                                    <i class="fa-solid fa-user-group text-xs md:text-base"></i>
                                </div>
                                <p class="text-xs md:text-sm font-bold text-slate-900 mb-1">Grup</p>
                                <p class="text-[9px] md:text-[10px] text-slate-500 leading-relaxed font-medium">Obrolan banyak orang</p>
                            </div>
                        </label>

                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'rt' || auth()->user()->role === 'rw')
                            <label for="announcement" class="relative block cursor-pointer group">
                                <input type="radio" name="type" value="announcement" id="announcement" class="sr-only peer">
                                <div
                                    class="p-4 md:p-6 border-2 border-slate-100 rounded-2xl transition-all peer-checked:border-indigo-600 peer-checked:bg-indigo-50/30 group-hover:border-slate-200">
                                    <div
                                        class="h-8 w-8 md:h-10 md:w-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center mb-3 md:mb-4">
                                        <i class="fa-solid fa-bullhorn text-xs md:text-base"></i>
                                    </div>
                                    <p class="text-xs md:text-sm font-bold text-slate-900 mb-1">Siaran</p>
                                    <p class="text-[9px] md:text-[10px] text-slate-500 leading-relaxed font-medium">Kirim ke semua warga</p>
                                </div>
                            </label>
                        @endif
                    </div>
                </div>

                <!-- Chat Title -->
                <div>
                    <label for="title"
                        class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2 md:mb-4 block">Subjek
                        Obrolan</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                        class="w-full px-4 py-3 md:px-5 md:py-4 rounded-xl bg-slate-50 border-slate-200 focus:border-indigo-600 focus:ring-0 text-xs md:text-sm font-bold transition-all"
                        placeholder="Contoh: Diskusi Kerja Bakti" required>
                    @error('title')
                        <p class="mt-2 text-[10px] md:text-xs text-rose-500 font-bold px-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Participants Selection -->
                <div id="participantsSection">
                    <label class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2 md:mb-4 block">Pilih
                        Anggota</label>
                    <div
                        class="border border-slate-200 rounded-2xl overflow-hidden divide-y divide-slate-100 max-h-[300px] md:max-h-[400px] overflow-y-auto custom-scrollbar">
                        @foreach($users as $user)
                            <label for="user_{{ $user->id }}"
                                class="flex items-center p-3 md:p-5 hover:bg-slate-50 cursor-pointer transition-all">
                                <input type="checkbox" name="participants[]" value="{{ $user->email }}"
                                    id="user_{{ $user->id }}"
                                    class="h-4 w-4 md:h-5 md:w-5 rounded border-slate-300 text-indigo-600 focus:ring-0 participant-checkbox">
                                <div class="ml-3 md:ml-5 flex items-center gap-3 md:gap-4">
                                    <div
                                        class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold text-[10px] md:text-xs border border-slate-200">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="text-xs md:text-sm font-bold text-slate-900">{{ $user->name }}</p>
                                        <p class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">
                                            {{ ucwords($user->role) }} &bull; {{ $user->rt_rw }}
                                        </p>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('participants')
                        <p class="mt-2 text-xs text-rose-500 font-bold px-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Area -->
                <div class="pt-4 md:pt-6 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('chat.index') }}"
                        class="text-[10px] md:text-xs font-bold text-slate-400 uppercase tracking-widest hover:text-slate-900 transition-all">Batal</a>
                    <button type="submit"
                        class="px-6 py-3 md:px-8 md:py-4 rounded-xl bg-indigo-600 text-white text-[10px] md:text-xs font-black uppercase tracking-widest hover:bg-indigo-700 shadow-xl shadow-indigo-100 transition-all">
                        Buat Percakapan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Mobile Detection
        function isMobileDevice() {
            const userAgent = navigator.userAgent || navigator.vendor || window.opera;
            const mobileRegex = /android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini|mobile|tablet/i;
            const isSmallScreen = window.innerWidth <= 1024;
            const isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
            return mobileRegex.test(userAgent) || (isSmallScreen && isTouchDevice);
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
            // Only initialize form if not mobile
            document.addEventListener('DOMContentLoaded', function () {
            const chatTypeInputs = document.querySelectorAll('input[name="type"]');
            const participantsSection = document.getElementById('participantsSection');
            const participantCheckboxes = document.querySelectorAll('.participant-checkbox');
            const titleInput = document.getElementById('title');

            function updateFormBasedOnType() {
                const selectedType = document.querySelector('input[name="type"]:checked').value;

                if (selectedType === 'announcement') {
                    participantsSection.style.display = 'none';
                    participantCheckboxes.forEach(checkbox => { checkbox.checked = false; });
                } else {
                    participantsSection.style.display = 'block';

                    if (selectedType === 'private') {
                        participantCheckboxes.forEach(checkbox => {
                            checkbox.type = 'radio'; // Visually behave like radio
                            checkbox.addEventListener('change', function () {
                                if (this.checked) {
                                    participantCheckboxes.forEach(other => { if (other !== this) other.checked = false; });
                                }
                            });
                        });
                    } else {
                        participantCheckboxes.forEach(checkbox => { checkbox.type = 'checkbox'; });
                    }
                }

                const placeholders = {
                    'private': 'Tujuan obrolan...',
                    'group': 'Nama grup chat...',
                    'announcement': 'Judul pengumuman...'
                };
                titleInput.placeholder = placeholders[selectedType];
            }

            updateFormBasedOnType();
            chatTypeInputs.forEach(input => { input.addEventListener('change', updateFormBasedOnType); });

            document.getElementById('chatForm').addEventListener('submit', function (e) {
                const selectedType = document.querySelector('input[name="type"]:checked').value;
                const checkedParticipants = document.querySelectorAll('.participant-checkbox:checked');

                if (selectedType !== 'announcement' && checkedParticipants.length === 0) {
                    e.preventDefault();
                    alert('Silakan pilih minimal satu anggota.');
                    return false;
                }
            });
        });
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
    </style>
@endpush