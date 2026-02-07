@extends('layouts.app-tailwind')

@section('title', 'Admin Edit Profile - SIAP SK')

@section('content')
    <div class="max-w-5xl mx-auto pb-20 px-4 md:px-0">
        <!-- Header & Back Action -->
        <div class="flex items-center justify-between mb-12 border-b-2 border-slate-900 pb-8">
            <div>
                <div
                    class="inline-flex items-center px-4 py-1.5 bg-amber-50 border-l-4 border-amber-500 text-amber-600 text-[10px] font-black uppercase tracking-[0.2em] mb-4">
                    Citizen Modification Terminal
                </div>
                <h1 class="text-4xl font-outfit font-black text-slate-900 tracking-tight uppercase italic">Edit Citizen File
                </h1>
                <p class="text-slate-500 font-bold italic mt-2">Updating data for: <span
                        class="text-slate-900 border-b-2 border-amber-400">{{ $user->name }}</span></p>
            </div>

            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-3 px-8 py-4 bg-white border-2 border-slate-900 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-slate-50 transition-all shadow-[6px_6px_0px_0px_rgba(15,23,42,1)] active:translate-x-1 active:translate-y-1 active:shadow-none">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Main Entry Form -->
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data"
            class="space-y-10">
            @csrf
            @method('PUT')

            <!-- Block 1: Account Core -->
            <div class="bg-white border-2 border-slate-900 p-10 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.05)]">
                <div class="flex items-center gap-4 mb-10 pb-6 border-b border-slate-100">
                    <i class="fa-solid fa-shield-halved text-indigo-600 text-xl"></i>
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-[0.4em] italic leading-none">
                        Authentication & Access Core</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <label for="name"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            Full Identity Name <span class="text-rose-500 text-base">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all"
                            required>
                        @error('name') <p class="text-[9px] font-black text-rose-600 uppercase italic mt-1">{{ $message }}
                        </p> @enderror
                    </div>

                    <div class="space-y-4">
                        <label for="email"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            Primary Email Access <span class="text-rose-500 text-base">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all"
                            required>
                        @error('email') <p class="text-[9px] font-black text-rose-600 uppercase italic mt-1">{{ $message }}
                        </p> @enderror
                    </div>

                    <div class="space-y-4">
                        <label for="username"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            System Unique Username <span class="text-rose-500 text-base">*</span>
                        </label>
                        <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all"
                            required>
                        @error('username') <p class="text-[9px] font-black text-rose-600 uppercase italic mt-1">{{ $message }}
                        </p> @enderror
                    </div>

                    <div class="space-y-4">
                        <label for="password"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">New Security Key
                            (Optional)</label>
                        <input type="password" name="password" id="password"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all"
                            placeholder="••••••••">
                        <p class="text-[9px] font-bold text-slate-400 italic">"Sistem akan mempertahankan kunci lama jika
                            dikosongkan."</p>
                        @error('password') <p class="text-[9px] font-black text-rose-600 uppercase italic mt-1">
                        {{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-4">
                        <label for="password_confirmation"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Confirm New
                            Key</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all"
                            placeholder="••••••••">
                    </div>

                    <div class="space-y-4">
                        <label for="role"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            System Authority Role <span class="text-rose-500 text-base">*</span>
                        </label>
                        <select name="role" id="role"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black uppercase transition-all"
                            required>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator
                            </option>
                            <option value="rt" {{ old('role', $user->role) == 'rt' ? 'selected' : '' }}>Ketua RT</option>
                            <option value="rw" {{ old('role', $user->role) == 'rw' ? 'selected' : '' }}>Ketua RW</option>
                            <option value="kades" {{ old('role', $user->role) == 'kades' ? 'selected' : '' }}>Kepala Desa
                            </option>
                            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Citizen / Warga
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Block 2: Personal Identification -->
            <div class="bg-white border-2 border-slate-900 p-10 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.05)]">
                <div class="flex items-center gap-4 mb-10 pb-6 border-b border-slate-100">
                    <i class="fa-regular fa-address-card text-emerald-600 text-xl"></i>
                    <h3 class="text-xs font-black text-slate-900 uppercase tracking-[0.4em] italic leading-none">Personal
                        Identification Vault</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <label for="nik"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            National ID Number (NIK) <span class="text-rose-500 text-base">*</span>
                        </label>
                        <input type="text" name="nik" id="nik" value="{{ old('nik', $user->nik) }}" maxlength="16"
                            placeholder="32xxxxxxxxxxxxxx"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold tracking-[0.2em] transition-all"
                            required>
                        @error('nik') <p class="text-[9px] font-black text-rose-600 uppercase italic mt-1">{{ $message }}
                        </p> @enderror
                    </div>

                    <div class="space-y-4">
                        <label for="gender"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            Biological Sex <span class="text-rose-500 text-base">*</span>
                        </label>
                        @php $gender = old('gender', $user->biodata?->gender ?? $user->gender); @endphp
                        <select name="gender" id="gender"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black uppercase transition-all"
                            required>
                            <option value="L" {{ $gender == 'L' ? 'selected' : '' }}>Laki-laki (Male)</option>
                            <option value="P" {{ $gender == 'P' ? 'selected' : '' }}>Perempuan (Female)</option>
                        </select>
                    </div>

                    <div class="space-y-4">
                        <label for="birth_place"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Place of
                            Origin</label>
                        <input type="text" name="birth_place" id="birth_place"
                            value="{{ old('birth_place', $user->birth_place) }}" placeholder="Contoh: Bogor"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all">
                    </div>

                    <div class="space-y-4">
                        <label for="birth_date"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            Birth Date Matrix <span class="text-rose-500 text-base">*</span>
                        </label>
                        @php
                            $birthDate = $user->biodata?->birth_date ?? $user->birth_date;
                            $birthDateFormatted = $birthDate ? \Carbon\Carbon::parse($birthDate)->format('Y-m-d') : '';
                        @endphp
                        <input type="date" name="birth_date" id="birth_date"
                            value="{{ old('birth_date', $birthDateFormatted) }}"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all"
                            required>
                    </div>

                    <div class="space-y-4">
                        <label for="agama"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            Faith/Religion <span class="text-rose-500 text-base">*</span>
                        </label>
                        @php $agama = old('agama', $user->biodata?->agama ?? ''); @endphp
                        <select name="agama" id="agama"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black uppercase transition-all"
                            required>
                            <option value="Islam" {{ $agama == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ $agama == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="Katolik" {{ $agama == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ $agama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ $agama == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                            <option value="Konghucu" {{ $agama == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                    </div>

                    <div class="space-y-4">
                        <label for="no_phone"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            Contact Line <span class="text-rose-500 text-base">*</span>
                        </label>
                        <input type="text" name="no_phone" id="no_phone"
                            value="{{ old('no_phone', $user->biodata?->phone) }}" placeholder="08xxxxxxxxxx"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all"
                            required>
                    </div>

                    <div class="md:col-span-1 space-y-4">
                        <label for="rt" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            RT Area Code
                        </label>
                        <select name="rt" id="rt" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black uppercase transition-all">
                            <option value="">RT_??</option>
                            @foreach($rtUsers as $rt)
                                @php 
                                    $currentRt = $user->biodata?->rt_code ? (int)str_replace('RT-', '', $user->biodata->rt_code) : null;
                                @endphp
                                <option value="{{ $rt->number }}" {{ old('rt', $currentRt) == $rt->number ? 'selected' : '' }}>
                                    RT {{ str_pad($rt->number, 2, '0', STR_PAD_LEFT) }} - {{ $rt->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-1 space-y-4">
                        <label for="rw" class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            RW Area Code
                        </label>
                        <select name="rw" id="rw" class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-black uppercase transition-all">
                            <option value="">RW_??</option>
                            @foreach($rwUsers as $rw)
                                @php 
                                    $currentRw = $user->biodata?->rw_code ? (int)str_replace('RW-', '', $user->biodata->rw_code) : null;
                                @endphp
                                <option value="{{ $rw->number }}" {{ old('rw', $currentRw) == $rw->number ? 'selected' : '' }}>
                                    RW {{ str_pad($rw->number, 2, '0', STR_PAD_LEFT) }} - {{ $rw->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2 space-y-4">
                        <label for="address"
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic flex items-center gap-2">
                            Detailed Residential Static Address <span class="text-rose-500 text-base">*</span>
                        </label>
                        <textarea name="address" id="address" rows="3"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-200 focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all italic leading-relaxed"
                            required>{{ old('address', $user->biodata?->address) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Block 3: Documents & Status -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Sub-Block: Visual Evidence -->
                <div class="bg-white border-2 border-slate-900 p-10 shadow-[10px_10px_0px_0px_rgba(15,23,42,0.05)]">
                    <div class="flex items-center gap-4 mb-10 pb-6 border-b border-slate-100">
                        <i class="fa-solid fa-camera text-rose-600 text-xl"></i>
                        <h3 class="text-xs font-black text-slate-900 uppercase tracking-[0.4em] italic leading-none">Visual
                            Evidence Evidence</h3>
                    </div>

                    <div class="space-y-8">
                        @php $ktpPhoto = $user->biodata?->ktp_photo; @endphp
                        <div class="space-y-4">
                            <label for="foto_ktp"
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">— Update
                                Citizen ID (KTP)</label>
                            @if($ktpPhoto)
                                <div class="relative bg-slate-50 border-2 border-slate-100 p-2">
                                    <img src="{{ secure_file_url($ktpPhoto, 'ktp') }}"
                                        class="w-full h-32 object-cover grayscale opacity-50 shadow-inner" alt="KTP Current">
                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                        <span
                                            class="text-[9px] font-black bg-white/90 px-3 py-1 border border-slate-400 uppercase tracking-widest italic">Current
                                            Disk File</span>
                                    </div>
                                </div>
                            @endif
                            <input type="file" name="foto_ktp" id="foto_ktp"
                                class="w-full px-6 py-4 bg-slate-100 text-[10px] font-black uppercase tracking-widest cursor-pointer file:hidden">
                        </div>

                        @php $kkPhoto = $user->biodata?->kk_photo; @endphp
                        <div class="space-y-4">
                            <label for="foto_kk"
                                class="text-[10px] font-black text-slate-400 uppercase tracking-widest italic">— Update
                                Family Card (KK)</label>
                            @if($kkPhoto)
                                <div class="relative bg-slate-50 border-2 border-slate-100 p-2">
                                    <img src="{{ secure_file_url($kkPhoto, 'kk') }}"
                                        class="w-full h-32 object-cover grayscale opacity-50 shadow-inner" alt="KK Current">
                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                        <span
                                            class="text-[9px] font-black bg-white/90 px-3 py-1 border border-slate-400 uppercase tracking-widest italic">Current
                                            Disk File</span>
                                    </div>
                                </div>
                            @endif
                            <input type="file" name="foto_kk" id="foto_kk"
                                class="w-full px-6 py-4 bg-slate-100 text-[10px] font-black uppercase tracking-widest cursor-pointer file:hidden">
                        </div>
                    </div>
                </div>

                <!-- Sub-Block: Final Credentials -->
                <div class="bg-indigo-600 text-white p-10 shadow-[10px_10px_0px_0px_rgba(79,70,229,0.1)]">
                    <div class="flex items-center gap-4 mb-10 pb-6 border-b border-white/20">
                        <i class="fa-solid fa-toggle-on text-white text-xl"></i>
                        <h3 class="text-xs font-black uppercase tracking-[0.4em] italic leading-none">Security Override
                            Status</h3>
                    </div>

                    <div class="space-y-10">
                        <div
                            class="group relative flex items-center justify-between p-6 border-2 border-white/20 bg-white/5 transition-all hover:bg-white/10">
                            <div class="flex-1">
                                <h4 class="text-xs font-black uppercase tracking-widest italic">Identity Verification</h4>
                                <p class="text-[8px] font-bold text-indigo-200 uppercase tracking-widest mt-1">Manual email
                                    verification override.</p>
                            </div>
                            <input type="checkbox" name="email_verified" value="1" {{ old('email_verified', $user->hasVerifiedEmail()) ? 'checked' : '' }}
                                class="w-6 h-6 bg-transparent border-2 border-white/50 checked:bg-white focus:ring-0 cursor-pointer">
                        </div>

                        <div
                            class="group relative flex items-center justify-between p-6 border-2 border-white/20 bg-white/5 transition-all hover:bg-white/10">
                            <div class="flex-1">
                                <h4 class="text-xs font-black uppercase tracking-widest italic">Citizenship Approval</h4>
                                <p class="text-[8px] font-bold text-indigo-200 uppercase tracking-widest mt-1">Sytem account
                                    whitelist approval.</p>
                            </div>
                            <input type="checkbox" name="is_approved" value="1" {{ old('is_approved', $user->is_approved) ? 'checked' : '' }}
                                class="w-6 h-6 bg-transparent border-2 border-white/50 checked:bg-white focus:ring-0 cursor-pointer">
                        </div>

                        <div class="pt-10 border-t border-white/10">
                            <button type="submit"
                                class="w-full py-5 bg-white text-indigo-600 text-[11px] font-black uppercase tracking-[0.4em] shadow-[6px_6px_0px_0px_rgba(0,0,0,0.1)] hover:-translate-y-1 transition-all active:translate-y-0 active:shadow-none">
                                Save Configuration Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection