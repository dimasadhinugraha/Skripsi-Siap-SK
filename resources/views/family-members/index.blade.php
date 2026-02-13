@extends('layouts.app-tailwind')

@section('title', 'Anggota Keluarga - SIAP SK')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <!-- Minimalist Header -->
            <div class="py-6 md:py-10 border-b border-slate-200 mb-6 md:mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
                <div>
                    <h1 class="text-xl md:text-3xl font-bold text-slate-900 tracking-tight">Anggota Keluarga</h1>
                    <p class="text-xs md:text-lg text-slate-500 mt-1">Daftar anggota keluarga yang terdaftar dalam sistem kependudukan Anda.</p>
                </div>
                <div>
                    <a href="{{ route('family-members.create') }}"
                        class="inline-flex items-center px-4 py-2 md:px-6 md:py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition-colors text-xs md:text-sm">
                        <i class="fa-solid fa-user-plus mr-2"></i>
                        Tambah Anggota
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div class="mb-4 md:mb-8 p-3 md:p-4 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center">
                    <i class="fa-solid fa-circle-check text-emerald-500 mr-2 md:mr-3"></i>
                    <p class="text-xs md:text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif

            @if($familyMembers->count() > 0)
                <!-- Simple Stats -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-10">
                    @php
                        $statsConfig = [
                            ['label' => 'Total Anggota', 'value' => $stats['total'], 'icon' => 'fa-users', 'color' => 'blue'],
                            ['label' => 'Terverifikasi', 'value' => $stats['approved'], 'icon' => 'fa-check-circle', 'color' => 'emerald'],
                            ['label' => 'Menunggu', 'value' => $stats['pending'], 'icon' => 'fa-clock', 'color' => 'amber'],
                            ['label' => 'Ditolak', 'value' => $stats['rejected'], 'icon' => 'fa-times-circle', 'color' => 'rose'],
                        ];
                    @endphp
                    @foreach($statsConfig as $stat)
                        <div class="bg-white p-3 md:p-5 border border-slate-200 rounded-xl shadow-sm">
                            <div class="flex items-center gap-3 md:gap-4">
                                <div class="h-8 w-8 md:h-10 md:w-10 flex items-center justify-center rounded-lg bg-{{ $stat['color'] }}-50 text-{{ $stat['color'] }}-600">
                                    <i class="fa-solid {{ $stat['icon'] }} text-xs md:text-base"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] md:text-sm font-medium text-slate-500 uppercase">{{ $stat['label'] }}</p>
                                    <p class="text-lg md:text-3xl font-bold text-slate-900">{{ $stat['value'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Clean Table Representation -->
                <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 border-b border-slate-200 font-semibold text-slate-700 text-xs md:text-base">
                                <tr>
                                    <th class="px-4 py-3 md:px-6 md:py-4">Nama Lengkap & NIK</th>
                                    <th class="px-4 py-3 md:px-6 md:py-4">Hubungan</th>
                                    <th class="px-4 py-3 md:px-6 md:py-4">Detail</th>
                                    <th class="px-4 py-3 md:px-6 md:py-4">Status</th>
                                    <th class="px-4 py-3 md:px-6 md:py-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs md:text-base">
                                @foreach($familyMembers as $member)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-4 py-3 md:px-6 md:py-5">
                                            <div class="flex items-center gap-3 md:gap-4">
                                                <div class="h-8 w-8 md:h-10 md:w-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold shrink-0 text-xs md:text-base">
                                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-900 text-sm md:text-lg leading-tight">{{ $member->name }}</p>
                                                    <p class="text-slate-500 text-[10px] md:text-sm tracking-wide mt-0.5">{{ $member->nik }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 md:px-6 md:py-5">
                                            <span class="px-2 py-0.5 md:px-3 md:py-1.5 bg-slate-100 text-slate-600 rounded-md text-[10px] md:text-sm font-medium">
                                                {{ $member->relationship_label }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 md:px-6 md:py-5">
                                            <div class="text-[10px] md:text-sm text-slate-600">
                                                <span>{{ $member->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                                <span class="mx-1 text-slate-300">•</span>
                                                <span>{{ $member->age }} Thn</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 md:px-6 md:py-5">
                                            @php
                                                $st = [
                                                    'approved' => ['label' => 'Disetujui', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-100'],
                                                    'pending' => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-700 border-amber-100'],
                                                    'rejected' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 border-rose-100'],
                                                ][$member->approval_status] ?? ['label' => $member->approval_status, 'class' => 'bg-slate-50 text-slate-700'];
                                            @endphp
                                            <div class="inline-flex items-center px-2 py-0.5 md:px-3 md:py-1 rounded-full border text-[10px] md:text-sm font-semibold {{ $st['class'] }}">
                                                {{ $st['label'] }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 md:px-6 md:py-5 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('family-members.show', $member) }}" 
                                                   class="p-1.5 md:p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" 
                                                   title="Lihat Detail">
                                                    <i class="fa-solid fa-eye text-xs md:text-base"></i>
                                                </a>
                                                <form action="{{ route('family-members.destroy', $member) }}" method="POST" class="delete-form inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" 
                                                            class="p-1.5 md:p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all delete-btn-confirm"
                                                            title="Hapus">
                                                        <i class="fa-solid fa-trash-can text-xs md:text-base"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <!-- Minimalist Empty State -->
                <div class="py-12 md:py-24 bg-white border border-slate-200 rounded-xl text-center shadow-sm">
                    <div class="h-16 w-16 md:h-20 md:w-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 md:mb-6">
                        <i class="fa-solid fa-user-group text-slate-200 text-2xl md:text-3xl"></i>
                    </div>
                    <h2 class="text-lg md:text-xl font-bold text-slate-900 mb-2">Belum ada data keluarga</h2>
                    <p class="text-slate-500 text-xs md:text-sm max-w-xs mx-auto mb-6 md:mb-8">Anda belum menambahkan anggota keluarga di akun ini.</p>
                    <a href="{{ route('family-members.create') }}" 
                       class="inline-flex items-center px-4 py-2 md:px-6 md:py-3 bg-blue-600 text-white font-semibold rounded-lg shadow-sm hover:bg-blue-700 transition-colors text-xs md:text-sm">
                        <i class="fa-solid fa-plus mr-2"></i>
                        Tambah Anggota Pertama
                    </a>
                </div>
            @endif
        </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-btn-confirm').forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('.delete-form');
                Swal.fire({
                    title: 'Hapus Data?',
                    text: "Data anggota keluarga akan dihapus permanen.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#2563eb', // blue-600
                    cancelButtonColor: '#e11d48', // rose-600
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'rounded-xl',
                        confirmButton: 'rounded-lg px-6 py-2.5 font-semibold',
                        cancelButton: 'rounded-lg px-6 py-2.5 font-semibold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush