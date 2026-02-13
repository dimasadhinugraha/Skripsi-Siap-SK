@extends('layouts.app-tailwind')

@section('title', 'Detail : ' . $familyMember->name)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-16">
    <!-- Breadcrumb & Back -->
    <div class="flex items-center justify-between mb-4 md:mb-12">
        <a href="{{ route('family-members.index') }}" class="text-slate-500 hover:text-slate-800 text-xs md:text-sm font-medium transition-colors flex items-center group">
            <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform text-[10px] md:text-xs"></i> Kembali
        </a>
        <div class="text-[10px] md:text-xs font-mono text-slate-400">#{{ str_pad($familyMember->id, 6, '0', STR_PAD_LEFT) }}</div>
    </div>

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start gap-4 md:gap-10 mb-6 md:mb-12 border-b border-slate-200 pb-6 md:pb-12">
        <!-- Avatar -->
        <div class="h-16 w-16 md:h-24 md:w-24 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 text-xl md:text-3xl font-bold shrink-0">
            {{ strtoupper(substr($familyMember->name, 0, 1)) }}
        </div>
        
        <!-- Main Info -->
        <div class="flex-1 min-w-0 w-full">
            <div class="flex flex-wrap items-center gap-2 mb-2 md:mb-3">
                @php
                    $statusColors = [
                        'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                        'approved' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        'rejected' => 'bg-rose-100 text-rose-700 border-rose-200',
                    ];
                    $statusClass = $statusColors[$familyMember->approval_status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                    $statusLabel = [
                        'pending' => 'Menunggu Verifikasi',
                        'approved' => 'Terverifikasi',
                        'rejected' => 'Ditolak'
                    ][$familyMember->approval_status] ?? 'Unknown';
                @endphp
                <span class="px-2 py-0.5 md:px-2.5 rounded-full border text-[9px] md:text-[10px] uppercase font-bold tracking-wide {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
                <span class="px-2 py-0.5 md:px-2.5 rounded-full border border-slate-200 bg-white text-slate-600 text-[9px] md:text-[10px] uppercase font-bold tracking-wide">
                    {{ $familyMember->relationship_label }}
                </span>
                <span class="px-2 py-0.5 md:px-2.5 rounded-full border border-slate-200 bg-white text-slate-600 text-[9px] md:text-[10px] uppercase font-bold tracking-wide">
                    {{ $familyMember->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                </span>
            </div>
            
            <h1 class="text-xl md:text-4xl font-bold text-slate-900 tracking-tight leading-tight mb-2">
                {{ $familyMember->name }}
            </h1>
            
            <div class="flex items-center gap-4 text-slate-500 text-xs md:text-base">
                <div class="flex items-center">
                    <i class="fa-regular fa-id-card mr-2 opacity-75"></i>
                    <span class="font-mono text-slate-700">{{ $familyMember->nik }}</span>
                </div>
            </div>
            
            @if($familyMember->approval_status === 'rejected' && $familyMember->rejection_reason)
                <div class="mt-2 md:mt-4 p-3 md:p-4 rounded-lg bg-rose-50 border border-rose-100 text-xs md:text-sm text-rose-700">
                    <span class="font-bold block mb-1">Alasan Penolakan:</span>
                    {{ $familyMember->rejection_reason }}
                </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="flex gap-3 w-full md:w-auto mt-4 md:mt-0 flex-shrink-0">
             <a href="{{ route('transfer-requests.create', $familyMember) }}" class="w-full md:w-auto px-4 py-2 md:px-6 md:py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs md:text-sm font-bold rounded-lg transition-colors text-center inline-flex items-center justify-center">
                Ajukan Pindah
            </a>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-12">
        <!-- Left Column: Details (8 cols) -->
        <div class="md:col-span-8">
            <div class="bg-white border border-slate-200 rounded-2xl p-4 md:p-10 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 md:w-32 md:h-32 bg-slate-50 rounded-bl-[80px] md:rounded-bl-[100px] -mr-16 -mt-16 z-0"></div>
                
                <div class="relative z-10">
                    <!-- Biodata Section -->
                    <div class="mb-6 md:mb-10">
                        <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8">
                            <div class="h-8 w-8 md:h-10 md:w-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 shadow-sm">
                                <i class="fa-regular fa-user text-xs md:text-base"></i>
                            </div>
                            <div>
                                <h3 class="text-xs md:text-sm font-bold text-slate-800 uppercase tracking-wide">Biodata Lengkap</h3>
                                <p class="text-[10px] md:text-xs text-slate-400">Informasi pribadi terdaftar</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-x-8 md:gap-y-8">
                        @php
                                $details = [
                                ['Label' => 'Tempat & Tanggal Lahir', 'Val' => $familyMember->place_of_birth . ', ' . \Carbon\Carbon::parse($familyMember->date_of_birth)->translatedFormat('d F Y')],
                                ['Label' => 'Agama', 'Val' => $familyMember->religion_label],
                                ['Label' => 'Status Perkawinan', 'Val' => $familyMember->marital_status_label],
                                ['Label' => 'Pekerjaan', 'Val' => $familyMember->occupation ?? '-'],
                                ['Label' => 'Pendidikan Terakhir', 'Val' => $familyMember->education_label ?? '-'],
                                ['Label' => 'Kewarganegaraan', 'Val' => $familyMember->nationality],
                                ];
                        @endphp
                        
                        @foreach($details as $dt)
                        <div class="group pb-3 md:pb-4 border-b border-slate-50 sm:border-none sm:pb-0">
                            <dt class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 md:mb-2">{{ $dt['Label'] }}</dt>
                            <dd class="text-xs md:text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $dt['Val'] }}</dd>
                        </div>
                        @endforeach
                        </div>
                    </div>
                    

                    @if($familyMember->notes)
                    <div class="mt-6 md:mt-10 pt-6 md:pt-10 border-t border-slate-100">
                        <div class="flex items-start gap-3 md:gap-4 p-4 md:p-5 bg-amber-50 rounded-2xl border border-amber-100">
                            <i class="fa-solid fa-circle-info text-amber-500 mt-1 text-xs md:text-sm"></i>
                            <div>
                                <h3 class="text-xs font-bold text-amber-800 uppercase tracking-wide mb-1 md:mb-2">Catatan Tambahan</h3>
                                <p class="text-xs md:text-sm text-amber-900/80 leading-relaxed italic">
                                    "{{ $familyMember->notes }}"
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Sidebar (4 cols) -->
        <div class="md:col-span-4 space-y-6 md:space-y-8">
            <!-- Documents Card -->
            <div class="bg-white rounded-xl p-4 md:p-6 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-3 md:mb-4">
                    <h3 class="text-[10px] md:text-xs font-bold text-slate-800 uppercase tracking-wide">Dokumen</h3>
                    <i class="fa-regular fa-folder text-slate-300 text-xs md:text-base"></i>
                </div>
                
                @if($familyMember->supporting_document)
                    <div class="p-3 md:p-4 bg-slate-50 rounded-lg border border-slate-100 mb-3 md:mb-4">
                        <div class="flex items-center mb-1 md:mb-2">
                             <i class="fa-solid fa-file-pdf text-rose-500 mr-2 text-xs md:text-base"></i>
                             <span class="text-[10px] md:text-xs font-bold text-slate-700 truncate">Dokumen Pendukung</span>
                        </div>
                        <a href="{{ secure_file_url($familyMember->supporting_document, 'family-document') }}" target="_blank" class="text-[10px] md:text-[11px] font-bold text-blue-600 hover:underline flex items-center">
                            Lihat File <i class="fa-solid fa-arrow-up-right-from-square ml-1 text-[9px] md:text-[9px]"></i>
                        </a>
                    </div>
                @else
                    <div class="text-center py-4 md:py-6 bg-slate-50 rounded-lg border border-dashed border-slate-200">
                        <span class="text-[10px] md:text-xs text-slate-400 italic">Tidak ada dokumen</span>
                    </div>
                @endif
                
                <div class="mt-3 md:mt-4 pt-3 md:pt-4 border-t border-slate-100 flex flex-col gap-1 md:gap-2">
                     <div class="flex justify-between text-[10px] md:text-[11px]">
                        <span class="text-slate-400">Dibuat</span>
                        <span class="font-medium text-slate-600">{{ $familyMember->created_at->format('d/m/Y') }}</span>
                     </div>
                     <div class="flex justify-between text-[10px] md:text-[11px]">
                        <span class="text-slate-400">Diupdate</span>
                        <span class="font-medium text-slate-600">{{ $familyMember->updated_at->format('d/m/Y') }}</span>
                     </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="pt-4 md:pt-6">
                <form action="{{ route('family-members.destroy', $familyMember) }}" method="POST" onsubmit="return confirm('Hapus permanen data anggota keluarga ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-2.5 md:py-3 px-4 border border-rose-200 text-rose-600 rounded-lg text-[10px] md:text-xs font-bold uppercase tracking-wider hover:bg-rose-50 transition-colors flex items-center justify-center">
                        <i class="fa-regular fa-trash-can mr-2"></i> Hapus Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection