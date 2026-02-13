@extends('layouts.app-tailwind')

@section('title', 'Ajukan Surat Digital - SIAP SK')

@push('styles')
    <style>
        /* Radio Option Styling Override */
        input[type="radio"]:checked+div {
            border-color: #2563eb !important;
            background-color: #eff6ff !important;
        }

        input[type="radio"]:checked+div i {
            color: #2563eb !important;
        }

        /* Clean layout fixes */
        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        /* Clean Form Styles Override to match script injection */
        #dynamicFields {
            display: block !important;
        }

        /* Letter Preview Styles */
        .letter-paper {
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
            aspect-ratio: 1 / 1.4142;
            /* A4 Ratio */
            padding: 20px;
            /* Mobile Padding */
            position: relative;
            font-family: 'Times New Roman', Times, serif;
            color: black;
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            .letter-paper {
                padding: 40px;
                /* Desktop Padding */
            }
        }

        .letter-kop {
            border-bottom: 3px double black;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .letter-content {
            font-size: 10px;
            line-height: 1.6;
        }

        .preview-placeholder {
            color: #cbd5e1;
            border-bottom: 1px dashed #e2e8f0;
            display: inline-block;
            min-width: 50px;
        }

        .preview-value {
            color: #1e293b;
            font-weight: bold;
            border-bottom: 1px solid transparent;
        }
    </style>
@endpush

@section('content')
    <div class="max-w-6xl mx-auto pb-20 px-4 md:px-0">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-8 md:mb-10 text-center">
            <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">Ajukan Surat Baru</h1>
            <p class="text-xs md:text-base text-slate-500 mt-1">Lengkapi formulir berikut untuk memproses dokumen administrasi Anda.</p>
        </div>

        <!-- Clean Stepper -->
        <div class="flex items-center justify-center mb-10 md:mb-12">
            <div class="flex items-center w-full max-w-xl px-2 md:px-0">
                <div class="flex flex-col items-center flex-1">
                    <div id="node-circle-1"
                        class="stepper-node h-8 w-8 md:h-10 md:w-10 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs md:text-sm font-bold transition-colors">
                        1</div>
                    <span
                        class="stepper-label text-[10px] md:text-[11px] font-semibold text-slate-900 mt-2 uppercase tracking-wide">Pemohon</span>
                </div>
                <div class="h-px bg-slate-200 flex-1 -mt-5 md:-mt-6"></div>
                <div class="flex flex-col items-center flex-1">
                    <div id="node-circle-2"
                        class="stepper-node h-8 w-8 md:h-10 md:w-10 rounded-full bg-white border-2 border-slate-200 text-slate-400 flex items-center justify-center text-xs md:text-sm font-bold transition-colors">
                        2</div>
                    <span
                        class="stepper-label text-[10px] md:text-[11px] font-semibold text-slate-400 mt-2 uppercase tracking-wide">Jenis</span>
                </div>
                <div class="h-px bg-slate-200 flex-1 -mt-5 md:-mt-6"></div>
                <div class="flex flex-col items-center flex-1">
                    <div id="node-circle-3"
                        class="stepper-node h-8 w-8 md:h-10 md:w-10 rounded-full bg-white border-2 border-slate-200 text-slate-400 flex items-center justify-center text-xs md:text-sm font-bold transition-colors">
                        3</div>
                    <span
                        class="stepper-label text-[10px] md:text-[11px] font-semibold text-slate-400 mt-2 uppercase tracking-wide">Detail</span>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm flex flex-col min-h-[500px]">
            <form method="POST" action="{{ route('letter-requests.store') }}" id="letterForm" class="flex-1 flex flex-col">
                @csrf
                <input type="hidden" name="submission_token"
                    value="{{ session('letter_submission_token', Str::random(40)) }}">

                <div class="p-5 md:p-12 flex-1">
                    {{-- Alerts --}}
                    @if (session('error'))
                        <div class="mb-6 md:mb-8 p-4 bg-rose-50 border border-rose-200 rounded-lg flex items-center">
                            <i class="fa-solid fa-triangle-exclamation text-rose-500 mr-3"></i>
                            <p class="text-sm font-medium text-rose-800">{{ session('error') }}</p>
                        </div>
                    @endif

                    <!-- Step 1: Subjek -->
                    <div class="form-step active" data-step="1">
                        <div class="max-w-4xl mx-auto">
                            <h3 class="text-base md:text-lg font-bold text-slate-900 mb-6 md:mb-8 border-b border-slate-100 pb-4">1. Pilih
                                Pemohon Surat</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mb-6 md:mb-8">
                                <!-- Option: Self -->
                                <label class="cursor-pointer group relative">
                                    <input type="radio" name="subject_type" id="subject_self" value="self"
                                        class="peer sr-only" {{ old('subject_type', 'self') == 'self' ? 'checked' : '' }}>
                                    <div
                                        class="h-full p-5 md:p-6 border-2 border-slate-100 bg-white rounded-xl flex flex-col items-center text-center transition-all group-hover:border-slate-200">
                                        <div
                                            class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 text-lg md:text-xl mb-3 md:mb-4 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <p class="text-xs md:text-sm font-bold text-slate-900">Diri Sendiri</p>
                                        <p class="text-[10px] md:text-xs text-slate-500 mt-1">{{ auth()->user()->name }}</p>
                                    </div>
                                </label>

                                <!-- Option: Family -->
                                @if(isset($familyMembers) && $familyMembers instanceof \Illuminate\Database\Eloquent\Collection && $familyMembers->isNotEmpty())
                                    <label class="cursor-pointer group relative">
                                        <input type="radio" name="subject_type" id="subject_family" value="family_member"
                                            class="peer sr-only" {{ old('subject_type') == 'family_member' ? 'checked' : '' }}>
                                        <div
                                            class="h-full p-5 md:p-6 border-2 border-slate-100 bg-white rounded-xl flex flex-col items-center text-center transition-all group-hover:border-slate-200">
                                            <div
                                                class="h-10 w-10 md:h-12 md:w-12 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 text-lg md:text-xl mb-3 md:mb-4 group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">
                                                <i class="fa-solid fa-users"></i>
                                            </div>
                                            <p class="text-xs md:text-sm font-bold text-slate-900">Anggota Keluarga</p>
                                            <p class="text-[10px] md:text-xs text-slate-500 mt-1">{{ $familyMembers->count() }} Orang
                                                Terdaftar</p>
                                        </div>
                                    </label>
                                @endif
                            </div>

                            @if(isset($familyMembers) && $familyMembers instanceof \Illuminate\Database\Eloquent\Collection && $familyMembers->isNotEmpty())
                                <div id="family_member_selection" class="animate-in fade-in slide-in-from-top-2 duration-200"
                                    style="display: {{ old('subject_type') == 'family_member' ? 'block' : 'none' }};">
                                    <div class="max-w-md mx-auto p-4 md:p-6 bg-slate-50 rounded-xl border border-slate-100">
                                        <label for="subject_id"
                                            class="block text-[10px] md:text-xs font-bold text-slate-600 mb-2 md:mb-3 uppercase tracking-wider">Pilih
                                            Anggota Keluarga</label>
                                        <div class="relative">
                                            <select id="subject_id" name="subject_id"
                                                class="w-full px-3 py-2.5 md:px-4 md:py-3 bg-white border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-xs md:text-sm appearance-none cursor-pointer">
                                                <option value="">-- Pilih Nama --</option>
                                                @foreach($familyMembers as $member)
                                                    <option value="{{ $member->id }}" data-nik="{{ $member->nik }}"
                                                        data-gender="{{ $member->gender }}"
                                                        data-birth="{{ \Carbon\Carbon::parse($member->birth_date)->format('d F Y') }}"
                                                        {{ old('subject_id') == $member->id ? 'selected' : '' }}>
                                                        {{ $member->name }} ({{ $member->relationship_label }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <i
                                                class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-[10px] pointer-events-none"></i>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Step 2: Jenis Surat -->
                    <div class="form-step" data-step="2" style="display: none;">
                        <div class="max-w-4xl mx-auto">
                            <h3 class="text-lg font-bold text-slate-900 mb-8 border-b border-slate-100 pb-4">2. Pilih
                                Jenis
                                Surat</h3>

                            <div class="max-w-xl mx-auto space-y-8">
                                <div class="relative">
                                    <label for="letter_type_id"
                                        class="block text-xs font-bold text-slate-600 mb-3 uppercase tracking-wider">Kategori
                                        Surat</label>
                                    <div class="relative group">
                                        <select id="letter_type_id" name="letter_type_name" required
                                            class="w-full pl-12 pr-10 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-bold text-slate-900 appearance-none cursor-pointer">
                                            <option value="">-- Pilih Layanan --</option>
                                            @foreach($letterTypes as $type)
                                                <option value="{{ $type->name }}"
                                                    data-fields="{{ json_encode($type->required_fields) }}" {{ old('letter_type_name') == $type->name ? 'selected' : '' }}>
                                                    {{ $type->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i
                                            class="fa-solid fa-file-invoice absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                                        <i
                                            class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs pointer-events-none"></i>
                                    </div>
                                </div>

                                <div class="p-5 bg-blue-50 rounded-xl border border-blue-100 flex items-start gap-4">
                                    <i class="fa-solid fa-circle-info text-blue-500 mt-1"></i>
                                    <div class="text-xs text-blue-800 leading-relaxed font-medium">
                                        <p class="font-bold uppercase tracking-wider mb-1">Informasi</p>
                                        <p>Setiap dokumen memerlukan data tambahan yang berbeda sesuai dengan syarat
                                            administrasi desa yang berlaku.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Detail Informasi & Preview -->
                    <div class="form-step" data-step="3" style="display: none;">
                        <div class="flex flex-col lg:flex-row gap-12">
                            <!-- Left: Form Fields -->
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-slate-900 mb-8 border-b border-slate-100 pb-4">3. Isi
                                    Data
                                    Pendukung</h3>
                                <div id="dynamicFields" class="space-y-6">
                                    <!-- Injection Area for Dynamic Fields -->
                                    <div class="py-12 text-center text-slate-300">
                                        <i class="fa-solid fa-spinner fa-spin text-3xl mb-3"></i>
                                        <p class="text-xs font-bold uppercase tracking-widest">Memuat formulir...</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Live Preview -->
                            <div class="w-full lg:w-[420px] shrink-0 mt-8 lg:mt-0">
                                <div class="lg:sticky lg:top-24">
                                    <div class="mb-4 flex items-center justify-between">
                                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Live
                                            Preview
                                            Draft</h3>
                                        <div class="flex gap-2">
                                            <button type="button" onclick="document.getElementById('letterForm').submit()" class="lg:hidden px-3 py-1 bg-indigo-600 text-white text-[10px] font-bold rounded shadow-sm">
                                                Ajukan Sekarang
                                            </button>
                                            <span
                                                class="px-2 py-0.5 bg-indigo-50 text-indigo-600 text-[10px] font-bold rounded">Digital
                                                Format</span>
                                        </div>
                                    </div>
                                    <div class="letter-paper border border-slate-200 mx-auto lg:mx-0 max-w-[400px] lg:max-w-none">
                                        <div class="letter-kop">
                                            <p class="font-bold text-[11px] mb-0.5 uppercase">Pemerintah Kabupaten Bogor
                                            </p>
                                            <p class="font-bold text-[11px] mb-0.5 uppercase">Kecamatan Pamijahan</p>
                                            <p class="font-bold text-[14px] mb-0.5 uppercase">Kantor Kepala Desa
                                                Ciasmara
                                            </p>
                                            <p class="text-[9px] italic">Jl. Ciasmara No. 01 Kode Pos 16640</p>
                                        </div>

                                        <div class="letter-content">
                                            <div class="text-center mb-6">
                                                <p class="font-bold uppercase underline text-[11px]"
                                                    id="preview_letter_name">SURAT KETERANGAN</p>
                                                <p class="text-[10px]">Nomor: 400.12.2.1/<span
                                                        class="preview-placeholder">AUTO</span>/{{ \Carbon\Carbon::now()->format('m') }}/{{ \Carbon\Carbon::now()->format('Y') }}</p>
                                            </div>

                                            <p class="mb-4 text-justify">Yang bertanda tangan dibawah ini Kepala Desa Ciasmara Kecamatan Pamijahan Kabupaten Bogor, menerangkan bahwa:</p>

                                            <div class="ml-6 mb-6">
                                                <table style="width: 100%; font-size: 10px;">
                                                    <tr>
                                                        <td style="width: 120px; padding: 2px 0; vertical-align: top;">Nama</td>
                                                        <td style="width: 10px; padding: 2px 0; vertical-align: top;">:</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">
                                                            <strong class="preview-value" id="preview_name">{{ auth()->user()->name }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 2px 0; vertical-align: top;">NIK</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">:</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">
                                                            <strong class="preview-value" id="preview_nik">{{ auth()->user()->nik }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 2px 0; vertical-align: top;">Tempat / Tgl. Lahir</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">:</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">
                                                            <strong class="preview-value" id="preview_birth">{{ (auth()->user()->biodata?->birth_place ?? 'Bogor') . ', ' . (auth()->user()->biodata?->birth_date ? auth()->user()->biodata->birth_date->format('d-m-Y') : '-') }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 2px 0; vertical-align: top;">Jenis Kelamin</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">:</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">
                                                            <strong class="preview-value" id="preview_gender">{{ auth()->user()->biodata?->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 2px 0; vertical-align: top;">Agama</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">:</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">
                                                            <strong class="preview-value" id="preview_religion">{{ auth()->user()->biodata?->agama ?? 'Islam' }}</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 2px 0; vertical-align: top;">Pekerjaan</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">:</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">
                                                            <strong class="preview-value" id="preview_job">Wiraswasta</strong>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="padding: 2px 0; vertical-align: top;">Alamat</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">:</td>
                                                        <td style="padding: 2px 0; vertical-align: top;">
                                                            <strong class="preview-value" id="preview_address">{{ auth()->user()->biodata?->address ?? 'Ds. Ciasmara, Pamijahan' }}</strong>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>

                                            <div id="preview_dynamic_content" class="mb-6" style="margin-left: 24px;">
                                                <!-- Dynamic fields preview will appear here -->
                                            </div>

                                            <p class="mb-8 text-justify">Demikian surat keterangan ini dibuat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.</p>

                                            <div class="flex justify-end pr-10">
                                                <div class="text-center">
                                                    <p class="mb-0.5">Ciasmara, {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</p>
                                                    <p class="mb-16">Kepala Desa,</p>
                                                    <p class="font-bold"><u>JUNAEDI, S.AP</u></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden select options for JS -->
                    <div id="field-options" class="hidden">
                        <div data-field="jeniskelamin">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </div>
                        <div data-field="status_usaha">
                            <option value="">Pilih Status Usaha</option>
                            <option value="Pemilik">Pemilik</option>
                            <option value="Karyawan">Karyawan</option>
                            <option value="Mitra">Mitra</option>
                        </div>
                    </div>
                </div>

                <!-- Simple Form Actions -->
                <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                    <button type="button" id="backBtn" style="display: none;" onclick="backToPreviousStep()"
                        class="px-5 py-2.5 bg-white border border-slate-300 text-slate-700 font-bold rounded-lg text-xs uppercase tracking-wide hover:bg-slate-50 transition-all">
                        Kembali
                    </button>
                    <div class="ml-auto flex items-center gap-3">
                        <button type="button" id="nextBtn" onclick="proceedToNextStep()"
                            class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-lg text-xs uppercase tracking-wide shadow-sm hover:bg-blue-700 transition-all">
                            Lanjut
                        </button>
                        <button type="submit" id="submitBtn" style="display: none;"
                            class="px-6 py-2.5 bg-emerald-600 text-white font-bold rounded-lg text-xs uppercase tracking-wide shadow-sm hover:bg-emerald-700 transition-all">
                            Ajukan Sekarang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Global State for Form
        window.currentStep = 1;

        function proceedToNextStep() {
            if (validateCurrentStep(window.currentStep)) {
                const formSteps = document.querySelectorAll('.form-step');
                if (window.currentStep < formSteps.length) {
                    window.currentStep++;
                    renderStep(window.currentStep);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    updateInitialPreview();
                }
            }
        }

        function backToPreviousStep() {
            if (window.currentStep > 1) {
                window.currentStep--;
                renderStep(window.currentStep);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function renderStep(step) {
            const formSteps = document.querySelectorAll('.form-step');
            const stepperNodes = document.querySelectorAll('.stepper-node');
            const labels = document.querySelectorAll('.stepper-label');
            const nextBtn = document.getElementById('nextBtn');
            const backBtn = document.getElementById('backBtn');
            const submitBtn = document.getElementById('submitBtn');

            formSteps.forEach(s => {
                s.style.display = parseInt(s.dataset.step) === step ? 'block' : 'none';
            });

            stepperNodes.forEach((node, index) => {
                const s = index + 1;
                node.className = 'stepper-node h-8 w-8 rounded-full border-2 flex items-center justify-center text-xs font-bold transition-all';
                if (s < step) {
                    node.classList.add('bg-blue-600', 'text-white', 'border-transparent');
                    node.innerHTML = '<i class="fa-solid fa-check"></i>';
                } else if (s === step) {
                    node.classList.add('bg-blue-600', 'text-white', 'border-transparent');
                    node.innerHTML = s;
                } else {
                    node.classList.add('bg-white', 'border-slate-200', 'text-slate-400');
                    node.innerHTML = s;
                }
            });

            labels.forEach((label, index) => {
                label.className = 'stepper-label text-[10px] font-black uppercase tracking-widest transition-colors ' +
                    (index + 1 <= step ? 'text-slate-900' : 'text-slate-400');
            });

            backBtn.style.display = step === 1 ? 'none' : 'inline-flex';
            nextBtn.style.display = step === formSteps.length ? 'none' : 'inline-flex';
            submitBtn.style.display = step === formSteps.length ? 'inline-flex' : 'none';
        }

        function validateCurrentStep(step) {
            if (step === 1) {
                const subject = document.querySelector('input[name="subject_type"]:checked');
                if (!subject) {
                    alert('Pilih pemohon terlebih dahulu.');
                    return false;
                }
                if (subject.value === 'family_member') {
                    const subjectSelect = document.getElementById('subject_id');
                    if (!subjectSelect || subjectSelect.selectedIndex <= 0) {
                        alert('Pilih anggota keluarga.');
                        return false;
                    }
                }
            } else if (step === 2) {
                const letterTypeSelect = document.getElementById('letter_type_id');
                if (!letterTypeSelect || letterTypeSelect.selectedIndex <= 0) {
                    alert('Pilih jenis surat.');
                    return false;
                }
            }
            return true;
        }

        function updateInitialPreview() {
            // Update basic info
            const subject = document.querySelector('input[name="subject_type"]:checked');
            const nameEl = document.getElementById('preview_name');
            const nikEl = document.getElementById('preview_nik');
            const letterTypeSelect = document.getElementById('letter_type_id');
            const letterPreviewName = document.getElementById('preview_letter_name');

            if (subject && subject.value === 'family_member') {
                const familySelect = document.getElementById('subject_id');
                const opt = familySelect.options[familySelect.selectedIndex];

                nameEl.innerText = opt ? opt.text.split('(')[0].trim() : '...';
                nikEl.innerText = opt ? (opt.dataset.nik || '----------------') : '----------------';
                document.getElementById('preview_gender').innerText = opt ? (opt.dataset.gender === 'L' ? 'Laki-laki' : 'Perempuan') : '...';
                document.getElementById('preview_birth').innerText = opt ? opt.dataset.birth : '...';
            } else {
                nameEl.innerText = "{{ auth()->user()->name }}";
                nikEl.innerText = "{{ auth()->user()->nik }}";
                document.getElementById('preview_gender').innerText = "{{ auth()->user()->biodata?->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}";
                document.getElementById('preview_birth').innerText = "{{ (auth()->user()->biodata?->birth_place ?? 'Bogor') . ', ' . (auth()->user()->biodata?->birth_date ? \Carbon\Carbon::parse(auth()->user()->biodata->birth_date)->format('d F Y') : '-') }}";
            }

            if (letterTypeSelect.selectedIndex > 0) {
                letterPreviewName.innerText = letterTypeSelect.options[letterTypeSelect.selectedIndex].text.toUpperCase();
            }
        }

        function initDynamicFields() {
            const select = document.getElementById('letter_type_id');
            const container = document.getElementById('dynamicFields');
            const previewContainer = document.getElementById('preview_dynamic_content');
            if (!select || !container) return;

            select.onchange = function () {
                container.innerHTML = '';
                previewContainer.innerHTML = '';
                const opt = select.options[select.selectedIndex];
                
                // Update letter name di preview
                const letterPreviewName = document.getElementById('preview_letter_name');
                if (letterPreviewName && opt.value) {
                    letterPreviewName.innerText = opt.text.toUpperCase();
                }
                
                if (!opt.value) return;

                const fields = JSON.parse(opt.dataset.fields || '{}');
                Object.entries(fields).forEach(([name, type]) => {
                    const label = name.replace(/_/g, ' ');
                    const fieldId = `field_${name}`;

                    // Create Input
                    const div = document.createElement('div');
                    div.className = 'animate-in fade-in slide-in-from-left-4 duration-300';
                    
                    let helpText = '';
                    if (name === 'kampung') {
                        helpText = `<p class="text-[11px] text-blue-600 mb-2 font-medium bg-blue-50 p-2.5 rounded-lg border border-blue-100 flex items-start gap-2"><i class="fa-solid fa-circle-info mt-0.5"></i> <span>Wajib masukan nama kampung saja tanpa awalan "Kp.". <br><span class="text-blue-400 font-normal">Contoh benar: <strong>Sawah</strong>, <strong>Pasar</strong></span></span></p>`;
                    } else if (name === 'keperluan') {
                        helpText = `<p class="text-[11px] text-slate-500 mb-2 italic"><i class="fa-regular fa-lightbulb mr-1"></i> Contoh: Pembuatan Rekening Bank, Melamar Pekerjaan, dll.</p>`;
                    }

                    div.innerHTML = `<label class="block text-xs font-bold text-slate-600 mb-2 uppercase tracking-wider">${label}</label>${helpText}`;

                    let input;
                    if (type === 'textarea') {
                        input = document.createElement('textarea');
                        input.rows = 3;
                    } else if (type === 'select') {
                        input = document.createElement('select');
                        const opts = document.querySelector(`#field-options [data-field="${name}"]`);
                        input.innerHTML = opts ? opts.innerHTML : '<option value="">-- Pilih --</option>';
                    } else {
                        input = document.createElement('input');
                        input.type = type;
                    }

                    input.id = fieldId;
                    input.name = `form_data[${name}]`;
                    input.required = true;
                    input.placeholder = `Masukkan ${label.toLowerCase()}...`;
                    input.className = 'w-full px-4 py-3 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-medium text-sm';
                    div.appendChild(input);
                    container.appendChild(div);

                    // Create Preview Row - menggunakan format table seperti template asli
                    const previewRow = document.createElement('table');
                    previewRow.style.width = '100%';
                    previewRow.style.fontSize = '10px';
                    previewRow.style.marginBottom = '2px';
                    previewRow.innerHTML = `
                        <tr>
                            <td style="width: 120px; padding: 2px 0; vertical-align: top; text-transform: capitalize;">${label}</td>
                            <td style="width: 10px; padding: 2px 0; vertical-align: top;">:</td>
                            <td style="padding: 2px 0; vertical-align: top;">
                                <strong class="preview-value" id="preview_val_${name}">...</strong>
                            </td>
                        </tr>
                    `;
                    previewContainer.appendChild(previewRow);

                    // Bind Event - untuk semua type input (text, select, textarea, date, dll)
                    input.addEventListener('input', function () {
                        const previewVal = document.getElementById(`preview_val_${name}`);
                        if (previewVal) {
                            previewVal.innerText = this.value || '...';
                        }
                    });
                    
                    // Khusus untuk select, tambahkan event change juga
                    if (type === 'select') {
                        input.addEventListener('change', function () {
                            const previewVal = document.getElementById(`preview_val_${name}`);
                            if (previewVal) {
                                previewVal.innerText = this.value || '...';
                            }
                        });
                    }
                });
            };
        }

        function initSubjectToggles() {
            const sFamily = document.getElementById('subject_family');
            const fSelection = document.getElementById('family_member_selection');
            const radios = document.querySelectorAll('input[name="subject_type"]');
            const familySelect = document.getElementById('subject_id');

            // Update preview saat subject type berubah
            radios.forEach(r => {
                r.addEventListener('change', () => {
                    if (fSelection) fSelection.style.display = sFamily.checked ? 'block' : 'none';
                    updateInitialPreview(); // Live update preview
                });
            });

            // Update preview saat family member berubah
            if (familySelect) {
                familySelect.addEventListener('change', () => {
                    updateInitialPreview(); // Live update preview
                });
            }
        }

        // Initialize Page
        function initCreateLetterPage() {
            window.currentStep = 1;
            renderStep(1);
            initDynamicFields();
            initSubjectToggles();
        }

        document.addEventListener('DOMContentLoaded', initCreateLetterPage);
        document.addEventListener('turbo:load', initCreateLetterPage);

        window.userData = {
            name: "{{ auth()->user()->name }}",
            nik: "{{ auth()->user()->nik }}",
            biodata: {
                religion: "{{ auth()->user()->biodata?->religion ?? '' }}",
                job: "{{ auth()->user()->biodata?->job ?? '' }}",
                gender: "{{ auth()->user()->biodata?->gender ?? '' }}",
                address: "{{ auth()->user()->biodata?->address ?? '' }}",
                rt: "{{ auth()->user()->biodata?->rt_rel?->name ?? '' }}",
                rw: "{{ auth()->user()->biodata?->rw_rel?->name ?? '' }}"
            }
        };
    </script>
@endpush