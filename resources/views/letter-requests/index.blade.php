@extends('layouts.app-tailwind')

@section('title', 'Riwayat Pengajuan Surat - SIAP SK')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <!-- Minimalist Header -->
        <div class="py-6 md:py-10 border-b border-slate-200 mb-6 md:mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
            <div>
                <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">Riwayat Pengajuan Surat</h1>
                <p class="text-xs md:text-base text-slate-500 mt-1">Pantau status pengerjaan dokumen administrasi desa Anda.</p>
            </div>
            <div>
                <a href="{{ route('letter-requests.create') }}"
                    class="inline-flex items-center px-4 py-2 md:px-6 md:py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition-colors text-xs md:text-sm">
                    <i class="fa-solid fa-plus mr-2"></i>
                    Buat Pengajuan Baru
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 md:mb-8 p-3 md:p-4 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center">
                <i class="fa-solid fa-circle-check text-emerald-500 mr-2 md:mr-3"></i>
                <p class="text-xs md:text-sm font-medium text-emerald-800">{{ session('success') }}</p>
            </div>
        @endif

        @if($requests->count() > 0)
            <!-- Clean Table Representation -->
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 border-b border-slate-200 font-semibold text-slate-700 text-xs md:text-sm">
                            <tr>
                                <th class="px-4 py-3 md:px-6 md:py-4">Nomor & Jenis Surat</th>
                                <th class="px-4 py-3 md:px-6 md:py-4">Pemohon</th>
                                <th class="px-4 py-3 md:px-6 md:py-4">Tanggal</th>
                                <th class="px-4 py-3 md:px-6 md:py-4">Status</th>
                                <th class="px-4 py-3 md:px-6 md:py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs md:text-sm">
                            @foreach($requests as $request)
                                            <tr class="hover:bg-slate-50/50 transition-colors">
                                                <td class="px-4 py-3 md:px-6 md:py-5">
                                                    <div>
                                                        <p class="font-bold text-slate-900">{{ $request->letterType->name }}</p>
                                                        <p class="text-slate-500 text-[10px] md:text-xs tracking-wider uppercase">
                                                            #{{ $request->request_number }}</p>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 md:px-6 md:py-5">
                                                    <div class="flex items-center gap-2">
                                                        <i class="fa-solid fa-user-circle text-slate-300"></i>
                                                        <span class="font-medium text-slate-700">{{ $request->subject_name }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 md:px-6 md:py-5 text-slate-500">
                                                    {{ $request->created_at->translatedFormat('d M Y') }}
                                                </td>
                                                <td class="px-4 py-3 md:px-6 md:py-5">
                                                    @php
                                                        $st = [
                                                            'approved_final' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-100'],
                                                            'pending_rt' => ['label' => 'Menunggu RT', 'class' => 'bg-amber-50 text-amber-700 border-amber-100'],
                                                            'pending_rw' => ['label' => 'Menunggu RW', 'class' => 'bg-blue-50 text-blue-700 border-blue-100'],
                                                            'rejected' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-100'],
                                                        ][$request->status] ?? ['label' => $request->status, 'class' => 'bg-slate-50 text-slate-700'];
                                                    @endphp
                                 <div
                                                        class="inline-flex items-center px-2 md:px-2.5 py-0.5 rounded-full border text-[10px] md:text-[11px] font-semibold {{ $st['class'] }}">
                                                        {{ $st['label'] }}
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3 md:px-6 md:py-5 text-right">
                                                    <div class="flex items-center justify-end gap-2 md:gap-3">
                                                        <a href="{{ route('letter-requests.show', $request) }}"
                                                            class="text-blue-600 font-semibold hover:text-blue-800 transition-colors text-[10px] md:text-xs"
                                                            title="Lihat Detail">
                                                            Detail
                                                        </a>
                                                        @if($request->isApproved())
                                                            @if($isMobile)
                                                            <button onclick="downloadSigned('{{ route('letter-requests.download-signed', $request) }}', '{{ $request->request_number }}.pdf')"
                                                                class="inline-flex items-center px-2 py-1 md:px-3 md:py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors text-[10px] md:text-xs font-bold shadow-sm">
                                                                <i class="fa-solid fa-download mr-1 md:mr-1.5"></i> Unduh
                                                            </button>
                                                            @else
                                                            <a href="{{ route('letter-requests.download', $request) }}"
                                                                target="_blank"
                                                                class="inline-flex items-center px-2 py-1 md:px-3 md:py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition-colors text-[10px] md:text-xs font-bold shadow-sm">
                                                                <i class="fa-solid fa-download mr-1 md:mr-1.5"></i> Unduh
                                                            </a>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if($requests->hasPages())
                <div class="mt-8">
                    {{ $requests->links() }}
                </div>
            @endif
        @else
            <!-- Minimalist Empty State -->
            <div class="py-12 md:py-24 bg-white border border-slate-200 rounded-xl text-center shadow-sm">
                <div class="h-16 w-16 md:h-20 md:w-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 md:mb-6">
                    <i class="fa-solid fa-file-invoice text-slate-200 text-2xl md:text-3xl"></i>
                </div>
                <h2 class="text-lg md:text-xl font-bold text-slate-900 mb-2">Belum ada pengajuan</h2>
                <p class="text-slate-500 text-xs md:text-sm max-w-xs mx-auto mb-6 md:mb-8">Anda belum memiliki riwayat pengajuan surat
                    administrasi.</p>
                <a href="{{ route('letter-requests.create') }}"
                    class="inline-flex items-center px-4 py-2 md:px-6 md:py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-sm hover:bg-blue-700 transition-colors text-xs md:text-sm">
                    <i class="fa-solid fa-plus mr-2"></i>
                    Mulai Ajukan Surat
                </a>
            </div>
        @endif
    </div>
@endsection