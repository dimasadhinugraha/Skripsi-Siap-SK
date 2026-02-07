@extends('layouts.app-tailwind')

@section('title', 'Review Pengajuan - SIAP SK')

@section('content')
<div class="max-w-4xl mx-auto pb-20 px-4 md:px-0">
    <!-- Simple Header -->
    <div class="mb-8 pt-8 flex items-center justify-between border-b border-slate-100 pb-8">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('approvals.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fa-solid fa-arrow-left text-sm"></i>
                </a>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Review Pengajuan</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">{{ $letterRequest->letterType->name }}</h1>
            <p class="text-xs text-slate-400 mt-1 font-medium">No: {{ $letterRequest->request_number }} • Diajukan: {{ $letterRequest->created_at->format('d/m/Y H:i') }}</p>
        </div>

        @php
            $statusColor = match($letterRequest->status) {
                'pending_rt', 'pending_rw' => 'bg-amber-50 text-amber-600 border-amber-100',
                'approved_final' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                'rejected_rt', 'rejected_rw' => 'bg-rose-50 text-rose-600 border-rose-100',
                default => 'bg-slate-50 text-slate-600 border-slate-100',
            };
        @endphp
        <span class="px-3 py-1.5 rounded-full border {{ $statusColor }} text-[10px] font-bold uppercase tracking-wider">
            {{ $letterRequest->status_label }}
        </span>
    </div>

    @if (session('error'))
        <div class="mb-8 p-4 bg-rose-50 text-rose-700 text-sm font-medium rounded-xl border border-rose-100">
            {{ session('error') }}
        </div>
    @endif

    <div class="space-y-6">
        <!-- Main Data -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Applicant Info -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6 flex items-center">
                    <i class="fa-solid fa-user-circle mr-2 text-indigo-400"></i> Identitas Pemohon
                </h3>
                
                <div class="space-y-5">
                    @if($letterRequest->subject_type === 'family_member' && $letterRequest->subject)
                        <div>
                            <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wide mb-1">Nama Lengkap</span>
                            <p class="text-sm font-bold text-slate-700">{{ $letterRequest->subject->name }}</p>
                        </div>
                        <div>
                            <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wide mb-1">NIK</span>
                            <p class="text-sm font-mono text-slate-600 leading-none">{{ $letterRequest->subject->nik }}</p>
                        </div>
                        <div class="flex gap-8">
                            <div>
                                <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wide mb-1">Hubungan</span>
                                <span class="text-xs font-bold text-indigo-600">{{ $letterRequest->subject->relationship_label }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wide mb-1">Diajukan Oleh</span>
                                <span class="text-xs font-bold text-slate-500">{{ $letterRequest->user->name }}</span>
                            </div>
                        </div>
                    @else
                        <div>
                            <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wide mb-1">Nama Lengkap</span>
                            <p class="text-sm font-bold text-slate-700">{{ $letterRequest->user->name }}</p>
                        </div>
                        <div>
                            <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wide mb-1">NIK</span>
                            <p class="text-sm font-mono text-slate-600 leading-none">{{ $letterRequest->user->nik }}</p>
                        </div>
                        <div>
                            <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wide mb-1">Alamat RT/RW</span>
                            <p class="text-sm font-bold text-slate-600">
                                @php
                                    $rtVal = $letterRequest->user->biodata->rt;
                                    $rwVal = $letterRequest->user->biodata->rw;
                                    $rtDisplay = is_object($rtVal) ? sprintf("%02d", $rtVal->number ?? 0) : ($rtVal ?? '-');
                                    $rwDisplay = is_object($rwVal) ? sprintf("%02d", $rwVal->number ?? 0) : ($rwVal ?? '-');
                                @endphp
                                {{ $rtDisplay }} / {{ $rwDisplay }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Additional Detail -->
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6 flex items-center">
                    <i class="fa-solid fa-file-invoice mr-2 text-indigo-400"></i> Detail Permohonan
                </h3>
                
                <div class="space-y-5 max-h-[250px] overflow-y-auto pr-2 custom-scrollbar">
                    @if($letterRequest->form_data && count($letterRequest->form_data) > 0)
                        @foreach($letterRequest->form_data as $key => $value)
                            @if(!is_array($value))
                                <div>
                                    <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wide mb-1">{{ str_replace('_', ' ', $key) }}</span>
                                    <p class="text-sm font-bold text-slate-700 leading-relaxed">{{ $value ?: '-' }}</p>
                                </div>
                            @endif
                        @endforeach
                    @else
                        <p class="text-xs text-slate-400 italic">Tidak ada data tambahan.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <button onclick="togglePreview()" class="w-full px-6 py-4 flex items-center justify-between hover:bg-slate-50 transition-colors">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-eye text-slate-300"></i>
                    <span class="text-xs font-bold text-slate-600 uppercase tracking-widest">Pratinjau Draft Surat</span>
                </div>
                <i id="previewIcon" class="fa-solid fa-chevron-down text-slate-300 text-[10px]"></i>
            </button>
            <div id="letterPreviewContainer" class="hidden border-t border-slate-50 bg-slate-50/50 p-6 md:p-10 flex justify-center">
                <div class="bg-white shadow-lg p-10 md:p-16 w-full max-w-[700px] min-h-[800px] origin-top transform scale-90 md:scale-100">
                    @if($letterRequest->letterType?->template)
                        @include('surat.' . $letterRequest->letterType->template, [
                            'formData' => $letterRequest->form_data,
                            'user' => $letterRequest->user,
                            'subject' => $letterRequest->subject,
                            'letterRequest' => $letterRequest,
                            'isPreview' => true,
                            'showQrCode' => false
                        ])
                    @endif
                </div>
            </div>
        </div>

        <!-- History -->
        @if($letterRequest->approvals->count() > 0)
            <div class="bg-slate-50/50 rounded-2xl border border-slate-100 p-6">
                <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6">Jejak Persetujuan</h3>
                <div class="space-y-6">
                    @foreach($letterRequest->approvals as $approval)
                        <div class="flex gap-4">
                            <div class="mt-1 h-2 w-2 rounded-full {{ $approval->status === 'approved' ? 'bg-emerald-400' : 'bg-rose-400' }}"></div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-slate-700">{{ $approval->approver->name }}</span>
                                    <span class="text-[9px] font-black bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded uppercase leading-none">{{ $approval->approval_level }}</span>
                                </div>
                                <p class="text-[10px] text-slate-400 font-medium mt-0.5">{{ $approval->processed_at->format('d/m/Y H:i') }}</p>
                                @if($approval->notes)
                                    <p class="text-xs text-slate-500 mt-2 italic leading-relaxed">"{{ $approval->notes }}"</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Action Panel -->
        @php
            $canApprove = (auth()->user()->isRT() && $letterRequest->status === 'pending_rt') || 
                          (auth()->user()->isRW() && $letterRequest->status === 'pending_rw');
        @endphp

        <div class="pt-6 border-t border-slate-100">
            @if($canApprove)
                <div class="flex flex-col md:flex-row gap-4">
                    <button onclick="openModal('approveModal')" class="flex-1 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl transition-all shadow-sm shadow-indigo-100">
                        Setujui Permohonan
                    </button>
                    <button onclick="openModal('rejectModal')" class="px-8 py-4 bg-white border border-slate-200 text-rose-500 font-bold text-sm rounded-xl hover:bg-rose-50 hover:border-rose-100 transition-all">
                        Tolak
                    </button>
                </div>
            @else
                <div class="bg-slate-50 rounded-xl p-4 text-center">
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Pemeriksaan Selesai</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Simple Modals -->
<div id="approveModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden border border-slate-100">
        <div class="p-8">
            <h3 class="text-xl font-bold text-slate-800 mb-2">Konfirmasi</h3>
            <p class="text-sm text-slate-500 leading-relaxed mb-6">Pastikan seluruh data pemohon telah valid sebelum memberikan persetujuan resmi.</p>
            
            <form method="POST" action="{{ route('approvals.approve', $letterRequest) }}">
                @csrf
                @method('PATCH')
                <div class="mb-6">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Catatan (Opsional)</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl focus:ring-0 text-sm font-medium" placeholder="Tulis catatan jika ada..."></textarea>
                </div>
                
                <div class="flex items-center gap-3">
                    <button type="submit" class="flex-1 py-3.5 bg-indigo-600 text-white font-bold text-xs rounded-xl hover:bg-indigo-700 transition-all">
                        Setujui Sekarang
                    </button>
                    <button type="button" onclick="closeModal('approveModal')" class="px-6 py-3.5 text-slate-400 font-bold text-xs hover:text-slate-600 transition-all">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="rejectModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden border border-slate-100">
        <div class="p-8">
            <h3 class="text-xl font-bold text-slate-800 mb-2">Penolakan</h3>
            <p class="text-sm text-slate-500 leading-relaxed mb-6">Berikan alasan mengapa permohonan ini tidak dapat disetujui.</p>
            
            <form method="POST" action="{{ route('approvals.reject', $letterRequest) }}">
                @csrf
                @method('PATCH')
                <div class="mb-6">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Alasan Penolakan</label>
                    <textarea name="notes" rows="3" required class="w-full px-4 py-3 bg-rose-50/50 border border-rose-100 rounded-xl focus:ring-0 text-sm font-medium text-rose-700" placeholder="Contoh: Data NIK salah..."></textarea>
                </div>
                
                <div class="flex items-center gap-3">
                    <button type="submit" class="flex-1 py-3.5 bg-rose-600 text-white font-bold text-xs rounded-xl hover:bg-rose-700 transition-all">
                        Tolak Pengajuan
                    </button>
                    <button type="button" onclick="closeModal('rejectModal')" class="px-6 py-3.5 text-slate-400 font-bold text-xs hover:text-slate-600 transition-all">
                        Kembali
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>
<script>
    function togglePreview() {
        const container = document.getElementById('letterPreviewContainer');
        const icon = document.getElementById('previewIcon');
        const isHidden = container.classList.contains('hidden');
        
        if(isHidden) {
            container.classList.remove('hidden');
            icon.classList.add('rotate-180');
        } else {
            container.classList.add('hidden');
            icon.classList.remove('rotate-180');
        }
    }

    function openModal(id) {
        const modal = document.getElementById(id);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('backdrop-blur-sm')) {
            event.target.classList.add('hidden');
            event.target.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }
    }
</script>
@endpush