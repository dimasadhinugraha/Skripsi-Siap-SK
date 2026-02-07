@extends('layouts.app-tailwind')

@section('title', 'Tambah Pejabat Baru - SIAP SK')

@section('content')
    <div class="max-w-4xl mx-auto pb-20 px-4 md:px-0">
        <!-- Breadcrumb & Back Action -->
        <div class="flex items-center justify-between mb-12">
            <nav aria-label="Breadcrumb">
                <ol
                    class="inline-flex items-center space-x-4 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                    <li><a href="{{ route('admin.rt-rw.index') }}" class="hover:text-indigo-600 transition-colors">Otoritas
                            Wilayah</a></li>
                    <li class="flex items-center gap-4">
                        <span class="h-1 w-1 bg-slate-300"></span>
                        <span class="text-indigo-600 font-black italic">Registrasi Pejabat</span>
                    </li>
                </ol>
            </nav>

            <a href="{{ route('admin.rt-rw.index') }}"
                class="inline-flex items-center gap-3 px-6 py-3 bg-white border-2 border-slate-900 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-slate-50 transition-all shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] active:translate-x-1 active:translate-y-1 active:shadow-none">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Main Formulation Card -->
        <div class="bg-white border-2 border-slate-900 shadow-[12px_12px_0px_0px_rgba(15,23,42,0.05)] overflow-hidden">
            <div class="bg-slate-900 px-10 py-6 text-white flex items-center justify-between">
                <h2 class="text-[10px] font-black uppercase tracking-[0.4em] italic">Authority Registration Protocol</h2>
                <i class="fa-solid fa-id-card-clip opacity-30 text-xl"></i>
            </div>

            <div class="p-10">
                @if($errors->any())
                    <div class="mb-10 p-6 bg-rose-50 border-l-4 border-rose-600 flex flex-col shadow-sm">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                            <span class="text-xs font-black text-rose-800 uppercase tracking-widest">Registration Denied</span>
                        </div>
                        <ul class="text-[10px] font-bold text-rose-700 list-disc list-inside uppercase tracking-tighter">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.rt-rw.store') }}" method="POST" class="space-y-10">
                    @csrf

                    <!-- Authority Type Section -->
                    <div class="space-y-6">
                        <label
                            class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] italic mb-4">Klasifikasi
                            Otoritas <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="role" value="rt" class="peer hidden" onchange="checkNumber()" {{ old('role', 'rt') == 'rt' ? 'checked' : '' }}>
                                <div
                                    class="p-6 border-2 border-slate-100 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 transition-all flex items-center gap-6 group-hover:border-slate-200">
                                    <div
                                        class="h-10 w-10 bg-slate-100 peer-checked:bg-white border-2 border-slate-900 flex items-center justify-center text-slate-900">
                                        <i class="fa-solid fa-house-user"></i>
                                    </div>
                                    <div>
                                        <span
                                            class="block text-[10px] font-black uppercase tracking-widest text-slate-400 peer-checked:text-indigo-600">Level
                                            Otoritas</span>
                                        <span class="block text-sm font-black uppercase tracking-tight text-slate-900">Ketua
                                            Rukun Tetangga (RT)</span>
                                    </div>
                                </div>
                            </label>

                            <label class="relative cursor-pointer group">
                                <input type="radio" name="role" value="rw" class="peer hidden" onchange="checkNumber()" {{ old('role') == 'rw' ? 'checked' : '' }}>
                                <div
                                    class="p-6 border-2 border-slate-100 peer-checked:border-emerald-600 peer-checked:bg-emerald-50 transition-all flex items-center gap-6 group-hover:border-slate-200">
                                    <div
                                        class="h-10 w-10 bg-slate-100 peer-checked:bg-white border-2 border-slate-900 flex items-center justify-center text-slate-900">
                                        <i class="fa-solid fa-building-user"></i>
                                    </div>
                                    <div>
                                        <span
                                            class="block text-[10px] font-black uppercase tracking-widest text-slate-400 peer-checked:text-emerald-600">Level
                                            Otoritas</span>
                                        <span class="block text-sm font-black uppercase tracking-tight text-slate-900">Ketua
                                            Rukun Warga (RW)</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <hr class="border-dashed border-slate-200">

                    <!-- Core Identity Section -->
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
                        <!-- Number -->
                        <div class="md:col-span-4 group">
                            <label for="number"
                                class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-relaxed">Kode
                                / Nomor Unit <span class="text-rose-500">*</span></label>
                            <input type="number" name="number" id="number" value="{{ old('number') }}"
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-black text-2xl placeholder:text-slate-200 uppercase"
                                min="1" max="999" required placeholder="00" oninput="checkNumber()">
                            <div id="number-status" class="mt-3"></div>

                            <!-- Existing Numbers Tracker -->
                            <div
                                class="mt-6 p-4 bg-slate-900 text-[8px] font-black text-white/50 uppercase tracking-[0.2em] italic space-y-2">
                                <div>RT Aktif: <span id="existing-rt"
                                        class="text-indigo-400">{{ $existingRtNumbers->implode(', ') ?: 'NIHIL' }}</span>
                                </div>
                                <div>RW Aktif: <span id="existing-rw"
                                        class="text-emerald-400">{{ $existingRwNumbers->implode(', ') ?: 'NIHIL' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Name & Phone -->
                        <div class="md:col-span-8 space-y-8">
                            <div>
                                <label for="name"
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-relaxed">Nama
                                    Pejabat Lengkap <span class="text-rose-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-bold text-sm uppercase tracking-tight"
                                    placeholder="MASUKKAN NAMA LENGKAP TANPA GELAR...">
                            </div>
                            <div>
                                <label for="phone"
                                    class="block text-[9px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 leading-relaxed">Saluran
                                    Komunikasi (WA/TELP)</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                                    class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-bold text-sm tracking-widest"
                                    placeholder="08XXX / 62XXX">
                            </div>
                        </div>
                    </div>

                    <!-- Security Credentials -->
                    <div class="bg-slate-50 border-2 border-slate-200 p-8 space-y-8">
                        <div class="flex items-center gap-3 mb-4">
                            <i class="fa-solid fa-shield-halved text-indigo-600 text-sm"></i>
                            <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-[0.2em] italic">System
                                Credentials Authentication</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label
                                    class="block text-[8px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 italic">Autogenerated
                                    System Email</label>
                                <div
                                    class="px-6 py-4 bg-slate-900 text-white font-black text-[10px] uppercase tracking-[0.2em] italic h-14 flex items-center shadow-[4px_4px_0px_0px_rgba(79,70,229,0.2)]">
                                    <span id="preview-email">rt001@siappsk.local</span>
                                </div>
                            </div>
                            <div>
                                <label for="password"
                                    class="block text-[8px] font-black text-slate-400 uppercase tracking-[0.3em] mb-3 italic">Set
                                    Access Password <span class="text-rose-500">*</span></label>
                                <input type="password" name="password" id="password" required
                                    class="w-full px-6 py-4 bg-white border-2 border-slate-200 focus:border-indigo-600 focus:ring-0 transition-all font-bold text-sm h-14"
                                    placeholder="MIN 8 KARAKTER">
                            </div>
                        </div>
                    </div>

                    <!-- Global State Visualizer -->
                    <div class="p-6 bg-indigo-600 text-white flex items-center justify-between shadow-xl">
                        <div class="flex items-center gap-6">
                            <i class="fa-solid fa-id-badge text-2xl opacity-50 italic"></i>
                            <div>
                                <div class="text-[8px] font-black uppercase tracking-[0.3em] text-indigo-200 italic">
                                    Pre-Deployment Verification</div>
                                <div class="text-xs font-black uppercase tracking-tight italic">
                                    Role: <span id="preview-role"
                                        class="text-white underline decoration-wavy underline-offset-4">Ketua RT</span>
                                </div>
                            </div>
                        </div>
                        <button type="submit" id="submit-btn"
                            class="px-10 py-3 bg-white text-indigo-600 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-slate-50 transition-all shadow-[6px_6px_0px_0px_rgba(0,0,0,0.1)] active:shadow-none active:translate-x-1 active:translate-y-1">
                            Deployment Protocol
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Data nomor yang sudah ada
        const existingRtNumbers = @json($existingRtNumbers);
        const existingRwNumbers = @json($existingRwNumbers);

        let checkTimeout;

        function updatePreview() {
            const roleInput = document.querySelector('input[name="role"]:checked');
            if (!roleInput) return;

            const role = roleInput.value;
            const number = document.getElementById('number').value || '1';
            const paddedNumber = number.toString().padStart(3, '0');

            document.getElementById('preview-email').textContent = `${role}${paddedNumber}@siappsk.local`;
            document.getElementById('preview-role').textContent = role === 'rt' ? 'Ketua RT' : 'Ketua RW';
        }

        function checkNumber() {
            updatePreview();

            clearTimeout(checkTimeout);

            const numberInput = document.getElementById('number');
            const numberValue = parseInt(numberInput.value);
            const statusDiv = document.getElementById('number-status');
            const submitBtn = document.getElementById('submit-btn');

            if (!numberValue || numberValue < 1) {
                statusDiv.innerHTML = '';
                numberInput.classList.remove('border-rose-600', 'border-emerald-600');
                submitBtn.disabled = false;
                return;
            }

            checkTimeout = setTimeout(() => {
                const role = document.querySelector('input[name="role"]:checked').value;
                const existingNumbers = role === 'rt' ? existingRtNumbers : existingRwNumbers;
                const isExist = existingNumbers.includes(numberValue);

                if (isExist) {
                    statusDiv.innerHTML = `
                        <div class="text-[9px] font-black text-rose-500 uppercase tracking-widest italic flex items-center gap-2">
                            <i class="fa-solid fa-circle-xmark"></i> ${role.toUpperCase()} ${numberValue} EXISTS IN DATABASE
                        </div>
                    `;
                    numberInput.classList.add('border-rose-600');
                    numberInput.classList.remove('border-emerald-600');
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    statusDiv.innerHTML = `
                        <div class="text-[9px] font-black text-emerald-500 uppercase tracking-widest italic flex items-center gap-2">
                            <i class="fa-solid fa-circle-check"></i> ${role.toUpperCase()} ${numberValue} AVAILABLE
                        </div>
                    `;
                    numberInput.classList.add('border-emerald-600');
                    numberInput.classList.remove('border-rose-600');
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }, 300);
        }

        document.addEventListener('DOMContentLoaded', updatePreview);
    </script>
@endsection