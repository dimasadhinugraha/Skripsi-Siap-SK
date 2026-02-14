@extends('layouts.app-tailwind')

@section('title', 'Manajemen Pengguna - SIAP SK')

@section('content')
<div class="max-w-7xl mx-auto pb-20 px-4 md:px-0">
    <!-- Minimalist Header -->
    <div class="py-6 md:py-10 border-b border-slate-200 mb-6 md:mb-12 flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Manajemen Pengguna</h1>
            <p class="text-xs md:text-base text-slate-500 mt-1">Kelola data warga, perangkat desa, dan otoritas sistem dengan mudah.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" 
           class="inline-flex items-center px-4 py-2 md:px-6 md:py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-sm transition-colors text-xs md:text-sm">
            <i class="fa-solid fa-user-plus mr-2"></i>
            Tambah Pengguna
        </a>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div id="alert-success" class="mb-6 bg-emerald-50 border border-emerald-200 rounded-xl p-4" style="transition: opacity 0.5s ease-out, transform 0.5s ease-out;">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                <div class="flex-1">
                    <p class="font-bold text-emerald-900 text-sm md:text-base">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-emerald-400 hover:text-emerald-600 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
        <script>
            setTimeout(function() {
                var alert = document.getElementById('alert-success');
                if (alert) {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(function() { alert.remove(); }, 500);
                }
            }, 5000);
        </script>
    @endif

    @if(session('error'))
        <div id="alert-error" class="mb-6 bg-rose-50 border border-rose-200 rounded-xl p-4" style="transition: opacity 0.5s ease-out, transform 0.5s ease-out;">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg"></i>
                <div class="flex-1">
                    <p class="font-bold text-rose-900 text-sm md:text-base">{{ session('error') }}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-rose-400 hover:text-rose-600 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
        <script>
            setTimeout(function() {
                var alert = document.getElementById('alert-error');
                if (alert) {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(function() { alert.remove(); }, 500);
                }
            }, 5000);
        </script>
    @endif

    @if($errors->any())
        <div id="alert-validation" class="mb-6 bg-rose-50 border border-rose-200 rounded-xl p-4" style="transition: opacity 0.5s ease-out, transform 0.5s ease-out;">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg mt-0.5"></i>
                <div class="flex-1">
                    <h3 class="font-bold text-rose-900 mb-2 text-sm md:text-base">Terdapat kesalahan:</h3>
                    <ul class="list-disc list-inside space-y-1 text-xs md:text-sm text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="text-rose-400 hover:text-rose-600 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
        <script>
            setTimeout(function() {
                var alert = document.getElementById('alert-validation');
                if (alert) {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(function() { alert.remove(); }, 500);
                }
            }, 5000);
        </script>
    @endif

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-12">
        @php
            $statsItems = [
                ['val' => $statistics['total'], 'label' => 'Total Warga', 'icon' => 'fa-users', 'color' => 'blue'],
                ['val' => $statistics['admin'], 'label' => 'Administrator', 'icon' => 'fa-user-shield', 'color' => 'rose'],
                ['val' => $statistics['rt'] + $statistics['rw'] + ($statistics['kades'] ?? 0), 'label' => 'Perangkat Desa', 'icon' => 'fa-user-tie', 'color' => 'indigo'],
                ['val' => $statistics['verified'], 'label' => 'Terverifikasi', 'icon' => 'fa-user-check', 'color' => 'emerald'],
            ];
        @endphp
        @foreach($statsItems as $s)
            <div class="bg-white p-4 md:p-6 border border-slate-200 rounded-xl shadow-sm">
                <div class="flex items-center gap-3 md:gap-4">
                    <div class="h-8 w-8 md:h-10 md:w-10 flex items-center justify-center rounded-lg bg-{{ $s['color'] }}-50 text-{{ $s['color'] }}-600">
                        <i class="fa-solid {{ $s['icon'] }} text-xs md:text-base"></i>
                    </div>
                    <div>
                        <p class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest truncate">{{ $s['label'] }}</p>
                        <p class="text-lg md:text-2xl font-bold text-slate-900 leading-none mt-1">{{ number_format($s['val']) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Filter Section -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 md:p-6 mb-6 md:mb-12">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-4 md:gap-6 items-end">
            <div class="lg:col-span-4 space-y-2">
                <label class="text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Pencarian</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="NIK, Nama, atau Email..." 
                           class="w-full pl-10 pr-4 py-2 md:py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-2">
                <label class="text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-wider ml-1">Status Verifikasi</label>
                <select name="status" class="w-full px-4 py-2 md:py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Email Aktif</option>
                    <option value="not_verified" {{ request('status') == 'not_verified' ? 'selected' : '' }}>Menunggu Email</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui Admin</option>
                    <option value="not_approved" {{ request('status') == 'not_approved' ? 'selected' : '' }}>Belum Disetujui</option>
                </select>
            </div>

            <div class="lg:col-span-2 flex gap-3">
                <button type="submit" class="flex-1 py-2.5 bg-slate-900 text-white font-bold rounded-lg text-xs uppercase tracking-wider hover:bg-slate-800 transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.users.index') }}" class="p-2.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 transition-colors" title="Reset">
                    <i class="fa-solid fa-rotate-right text-sm"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- User Table Card -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Warga</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Peran</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Kontak & Alamat</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest">Verifikasi</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 text-[10px] md:text-[11px] font-bold text-slate-500 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                <div class="flex items-center gap-2 md:gap-4">
                                    <div class="h-8 w-8 md:h-10 md:w-10 rounded-full overflow-hidden shrink-0 border border-slate-200 bg-slate-50">
                                        @if($user->profile_photo)
                                            <img src="{{ secure_file_url($user->profile_photo, 'profile-photo') }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <div class="h-full w-full flex items-center justify-center text-slate-400 font-bold bg-slate-100 uppercase text-xs md:text-sm">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="truncate max-w-[150px] md:max-w-[200px]">
                                        <h5 class="text-xs md:text-sm font-bold text-slate-900 truncate">{{ $user->username }}</h5>
                                        <p class="text-[9px] md:text-[10px] font-mono text-slate-400 mt-0.5 tracking-tight">{{ $user->nik ?? 'NIK Belum Diisi' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                @php
                                    $roleBadge = [
                                        'admin' => 'bg-rose-50 text-rose-700 border-rose-100',
                                        'rt' => 'bg-blue-50 text-blue-700 border-blue-100',
                                        'rw' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                                        'kades' => 'bg-amber-50 text-amber-700 border-amber-100',
                                        'user' => 'bg-slate-50 text-slate-600 border-slate-200',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded border {{ $roleBadge[$user->role] ?? $roleBadge['user'] }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                <div class="space-y-1">
                                    <div class="flex items-center text-[10px] md:text-xs text-slate-600">
                                        <i class="fa-solid fa-envelope mr-2 text-slate-400 w-3"></i> {{ $user->email }}
                                    </div>
                                    <div class="flex items-center text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                        <i class="fa-solid fa-map-marker-alt mr-2 text-slate-300 w-3"></i>
                                        RT {{ $user->rt ?? $user->biodata?->rt ?? '??' }} / RW {{ $user->rw ?? $user->biodata?->rw ?? '??' }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                <div class="space-y-1.5 md:space-y-2">
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-1.5 rounded-full {{ $user->hasVerifiedEmail() ? 'bg-emerald-500' : 'bg-slate-300' }}"></div>
                                        <span class="text-[9px] md:text-[10px] font-bold uppercase tracking-wider {{ $user->hasVerifiedEmail() ? 'text-emerald-700' : 'text-slate-400' }}">
                                            Email {{ $user->hasVerifiedEmail() ? 'Aktif' : 'Pending' }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="h-1.5 w-1.5 rounded-full {{ $user->is_approved ? 'bg-emerald-500' : 'bg-amber-400' }}"></div>
                                        <span class="text-[9px] md:text-[10px] font-bold uppercase tracking-wider {{ $user->is_approved ? 'text-emerald-700' : 'text-amber-600' }}">
                                            Sistem {{ $user->is_approved ? 'White-listed' : 'Dalam Review' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 md:px-6 md:py-5">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.users.show', $user->username) }}" 
                                       class="p-2 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition-all shadow-sm" title="Detail">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user->username) }}" 
                                       class="p-2 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-amber-50 hover:text-amber-600 hover:border-amber-200 transition-all shadow-sm" title="Ubah">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user->username) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-all shadow-sm"
                                                @if(auth()->id() == $user->email) disabled opacity-40 cursor-not-allowed @endif title="Hapus">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="text-slate-200 mb-2">
                                    <i class="fa-solid fa-users-slash text-5xl"></i>
                                </div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Tidak Ada Warga Terdeteksi</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-8 py-6 bg-slate-50 border-t border-slate-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection