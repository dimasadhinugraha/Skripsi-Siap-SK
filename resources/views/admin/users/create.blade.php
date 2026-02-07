@extends('layouts.app-tailwind')

@section('title', 'Admin Registrasi Warga - SIAP SK')

@section('content')
<div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
    <!-- Header & Back Action -->
    <div class="flex items-center justify-between mb-12 border-b-2 border-slate-900 pb-8">
        <div>
            <div class="inline-flex items-center px-4 py-1.5 bg-indigo-50 border-l-4 border-indigo-600 text-indigo-600 text-[10px] font-black uppercase tracking-[0.2em] mb-4">
                Citizen Enrollment Terminal
            </div>
            <h1 class="text-4xl font-outfit font-black text-slate-900 tracking-tight uppercase italic">New Citizen Entry</h1>
            <p class="text-slate-500 font-bold italic mt-2">"Menambahkan entitas warga baru ke dalam basis data kependudukan."</p>
        </div>
        
        <a href="{{ route('admin.users.index') }}" 
           class="inline-flex items-center gap-3 px-8 py-4 bg-white border-2 border-slate-900 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-slate-50 transition-all shadow-[6px_6px_0px_0px_rgba(15,23,42,1)] active:translate-x-1 active:translate-y-1 active:shadow-none">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Error Summary (If Any) -->
    @if($errors->any())
        <div class="mb-10 p-6 bg-rose-600 text-white border-2 border-slate-900 shadow-[8px_8px_0px_0px_rgba(225,29,72,0.2)]">
            <div class="flex items-center gap-4 mb-4">
                <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
                <h3 class="text-xs font-black uppercase tracking-widest italic">Enrollment Failure: Missing Protocols</h3>
            </div>
            <ul class="text-[10px] font-bold uppercase tracking-widest space-y-1 opacity-90 italic">
                @foreach($errors->all() as $error)
                    <li>— {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Main Entry Form -->
    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
        @csrf

        <!-- Block 1: Security Credentials -->
        <div class="bg-white border-2 border-slate-900 p-10 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.05)]">
            <div class="flex items-center gap-4 mb-10 pb-6 border-b border-slate-100">
                <i class="fa-solid fa-key text-indigo-600 text-xl"></i>
                <h3 class="text-xs font-black text-slate-900 uppercase tracking-[0.4em] italic leading-none">Security Access Credentials</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <label for="name" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        Full Identity Name <span class="text-rose-500 text-base">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Nama sesuai KTP"
                           class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all" required>
                </div>

                <div class="space-y-4">
                    <label for="email" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        Email System ID <span class="text-rose-500 text-base">*</span>
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="email@warga.com"
                           class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all" required>
                </div>

                <div class="space-y-4">
                    <label for="username" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        Common System Username
                    </label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}" placeholder="johndoe (Opsional)"
                           class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all">
                    <p class="text-[8px] font-bold text-slate-400 italic">"Gunakan prefix email jika dikosongkan."</p>
                </div>

                <div class="space-y-4">
                    <label for="password" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        Security Access Key <span class="text-rose-500 text-base">*</span>
                    </label>
                    <input type="password" name="password" id="password" 
                           class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all"
                           placeholder="••••••••" required>
                </div>

                <div class="space-y-4">
                    <label for="password_confirmation" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        Repeat Access Key <span class="text-rose-500 text-base">*</span>
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" 
                           class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all"
                           placeholder="••••••••" required>
                </div>

                <div class="space-y-4">
                    <label for="role" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        System Authority Role <span class="text-rose-500 text-base">*</span>
                    </label>
                    <select name="role" id="role" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black uppercase transition-all" required>
                        <option value="">PILIH_OTORITAS</option>
                        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Citizen / Warga</option>
                        <option value="rt" {{ old('role') == 'rt' ? 'selected' : '' }}>Ketua RT</option>
                        <option value="rw" {{ old('role') == 'rw' ? 'selected' : '' }}>Ketua RW</option>
                        <option value="kades" {{ old('role') == 'kades' ? 'selected' : '' }}>Kepala Desa</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Block 2: Biological & Legal Identity -->
        <div class="bg-white border-2 border-slate-900 p-10 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.05)]">
            <div class="flex items-center gap-4 mb-10 pb-6 border-b border-slate-100">
                <i class="fa-solid fa-fingerprint text-emerald-600 text-xl"></i>
                <h3 class="text-xs font-black text-slate-900 uppercase tracking-[0.4em] italic leading-none">Biological & Legal Identity Matrix</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <label for="nik" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        National ID (NIK) <span class="text-rose-500 text-base">*</span>
                    </label>
                    <input type="text" name="nik" id="nik" value="{{ old('nik') }}" maxlength="16" placeholder="32xxxxxxxxxxxxxx"
                           class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold tracking-[0.2em] transition-all" required>
                </div>

                <div class="space-y-4">
                    <label for="gender" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        Biological Sex <span class="text-rose-500 text-base">*</span>
                    </label>
                    <select name="gender" id="gender" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black uppercase transition-all" required>
                        <option value="">PILIH_GENDER</option>
                        <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki (Male)</option>
                        <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan (Female)</option>
                    </select>
                </div>

                <div class="space-y-4">
                    <label for="agama" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        Faith Protocol <span class="text-rose-500 text-base">*</span>
                    </label>
                    <select name="agama" id="agama" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black uppercase transition-all" required>
                        <option value="">PILIH_FAITH</option>
                        <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                        <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                        <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                        <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                        <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                        <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                    </select>
                </div>

                <div class="space-y-4">
                    <label for="birth_date" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        Birth Timeline <span class="text-rose-500 text-base">*</span>
                    </label>
                    <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date') }}" 
                           class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all" required>
                </div>

                <div class="md:col-span-2 space-y-4">
                    <label for="address" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                        Static Residential Address <span class="text-rose-500 text-base">*</span>
                    </label>
                    <textarea name="address" id="address" rows="3" placeholder="Alamat lengkap domisili..."
                              class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all italic leading-relaxed" required>{{ old('address') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Block 3: Secondary Info and Credentials -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white border-2 border-slate-900 p-10 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.05)]">
                 <div class="flex items-center gap-4 mb-10 pb-6 border-b border-slate-100">
                    <i class="fa-solid fa-map-location-dot text-indigo-600 text-xl"></i>
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-[0.4em] italic leading-none">Administrative Map</h3>
                </div>

                <div class="space-y-8">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <label for="rt" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">RT Code</label>
                            <select name="rt" id="rt" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black transition-all">
                                <option value="">RT_??</option>
                                @foreach($rtUsers as $rt)
                                    <option value="{{ $rt['number'] }}" {{ old('rt') == $rt['number'] ? 'selected' : '' }}>{{ str_pad($rt['number'], 3, '0', STR_PAD_LEFT) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-4">
                            <label for="rw" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">RW Code</label>
                            <select name="rw" id="rw" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black transition-all">
                                <option value="">RW_??</option>
                                @foreach($rwUsers as $rw)
                                    <option value="{{ $rw['number'] }}" {{ old('rw') == $rw['number'] ? 'selected' : '' }}>{{ str_pad($rw['number'], 3, '0', STR_PAD_LEFT) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <label for="phone" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            Contact Terminal <span class="text-rose-500 text-base">*</span>
                        </label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                               class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all" required>
                    </div>

                    <div class="space-y-4">
                        <label for="kk_number" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Family Card ID (KK)</label>
                        <input type="text" name="kk_number" id="kk_number" value="{{ old('kk_number') }}" maxlength="16" placeholder="32xxxxxxxxxxxxxx"
                               class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold tracking-[0.2em] transition-all">
                    </div>
                </div>
            </div>

            <!-- Pre-Verification States -->
            <div class="bg-slate-900 text-white p-10 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.1)]">
                 <div class="flex items-center gap-4 mb-10 pb-6 border-b border-white/10">
                    <i class="fa-solid fa-user-shield text-indigo-400 text-xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-[0.4em] italic leading-none">Enrollment Protocols</h3>
                </div>

                <div class="space-y-8">
                    <div class="flex items-center justify-between p-6 border-2 border-white/10 bg-white/5">
                        <div class="flex-1">
                            <h4 class="text-[10px] font-black uppercase tracking-widest italic">Instant Verification</h4>
                            <p class="text-[8px] font-bold text-slate-500 uppercase tracking-widest mt-1 italic">Bypass email verification process.</p>
                        </div>
                        <input type="checkbox" name="email_verified" value="1" {{ old('email_verified', '1') ? 'checked' : '' }} 
                               class="h-6 w-6 border-2 border-white/30 bg-transparent checked:bg-indigo-500 focus:ring-0">
                    </div>

                    <div class="flex items-center justify-between p-6 border-2 border-white/10 bg-white/5">
                        <div class="flex-1">
                            <h4 class="text-[10px] font-black uppercase tracking-widest italic">System Whitelist</h4>
                            <p class="text-[8px] font-bold text-slate-500 uppercase tracking-widest mt-1 italic">Immediate account approval status.</p>
                        </div>
                        <input type="checkbox" name="is_approved" value="1" {{ old('is_approved', '1') ? 'checked' : '' }} 
                               class="h-6 w-6 border-2 border-white/30 bg-transparent checked:bg-emerald-500 focus:ring-0">
                    </div>

                    <div class="pt-10">
                        <button type="submit" class="w-full py-6 bg-indigo-600 text-white text-[11px] font-black uppercase tracking-[0.5em] shadow-[4px_4px_0px_0px_rgba(255,255,255,0.1)] hover:bg-indigo-500 hover:-translate-y-1 transition-all active:translate-y-0 active:shadow-none italic">
                            Initialize Citizen Enrollment
                        </button>
                        <p class="text-[8px] font-bold text-slate-500 uppercase tracking-widest text-center mt-6">"Data akan difinalisasi dan diinput ke sistem permanen."</p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
