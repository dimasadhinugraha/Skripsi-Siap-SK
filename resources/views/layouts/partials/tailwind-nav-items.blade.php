@php
    $currentRoute = request()->route() ? request()->route()->getName() : null;
    $user = Auth::user();

    // Counts Logic
    // Counts now handled by SidebarComposer for performance (Cached 60s)
    $counts = $sidebarCounts ?? [
        'user_verification' => 0,
        'family_verification' => 0,
        'letter_monitoring' => 0,
        'approvals' => 0,
        'unread_chat' => 0
    ];

    $navItems = [
        [
            'name' => 'Dashboard',
            'icon' => 'fa-gauge-high',
            'route' => 'dashboard',
            'roles' => ['all'],
            'activePattern' => 'dashboard*'
        ],
        [
            'name' => 'Pengajuan Surat',
            'icon' => 'fa-file-circle-plus',
            'route' => 'letter-requests.create',
            'roles' => ['user'],
            'activePattern' => 'letter-requests.create'
        ],
        [
            'name' => 'Riwayat Pengajuan',
            'icon' => 'fa-file-invoice',
            'route' => 'letter-requests.index',
            'roles' => ['user'],
            'activePattern' => 'letter-requests.index'
        ],
        [
            'name' => 'Persetujuan Surat',
            'icon' => 'fa-file-signature',
            'route' => 'approvals.index', // Mengarah ke approval index
            'roles' => ['rt', 'rw', 'kades'], // Untuk pejabat
            'activePattern' => 'approvals.index',
            'count' => $counts['approvals']
        ],
        [
            'name' => 'Riwayat Surat',
            'icon' => 'fa-clock-rotate-left',
            'route' => 'approvals.history', // Menu baru
            'roles' => ['rt', 'rw', 'kades'],
            'activePattern' => 'approvals.history'
        ],
        [
            'name' => 'Anggota Keluarga',
            'icon' => 'fa-users',
            'route' => 'family-members.index',
            'roles' => ['user', 'rt', 'rw'],
            'activePattern' => 'family-members*'
        ],

        [
            'name' => 'Pesan & Diskusi',
            'icon' => 'fa-comments',
            'route' => 'chat.index',
            'roles' => ['all'],
            'activePattern' => 'chat*'
        ],
        [
            'name' => 'Berita Desa',
            'icon' => 'fa-newspaper',
            'route' => 'news.index',
            'roles' => ['all'],
            'activePattern' => 'news*'
        ],
        [
            'name' => 'Bantuan',
            'icon' => 'fa-circle-question',
            'route' => 'faq.index',
            'roles' => ['all'],
            'activePattern' => 'faq*'
        ],
    ];

    // Menu Khusus Admin (Management)
    if ($user->isAdmin()) {
        $navItems[] = [
            'type' => 'divider',
            'name' => 'ADMIN PANEL',
            'roles' => ['admin']
        ];
        $navItems[] = [
            'name' => 'User Management',
            'icon' => 'fa-users-gear',
            'route' => 'admin.users.index',
            'roles' => ['admin'],
            'activePattern' => 'admin.users*'
        ];
        $navItems[] = [
            'name' => 'Verifikasi Akun',
            'icon' => 'fa-user-check',
            'route' => 'admin.user-verification.index',
            'roles' => ['admin'],
            'activePattern' => 'admin.user-verification*',
            'count' => $counts['user_verification']
        ];
        $navItems[] = [
            'name' => 'Verifikasi Keluarga',
            'icon' => 'fa-users-viewfinder',
            'route' => 'admin.family-member-approvals.index',
            'roles' => ['admin'],
            'activePattern' => 'admin.family-member-approvals*',
            'count' => $counts['family_verification']
        ];
        $navItems[] = [
            'name' => 'Kelola Berita',
            'icon' => 'fa-pen-to-square',
            'route' => 'admin.news.index',
            'roles' => ['admin'],
            'activePattern' => 'admin.news*'
        ];
        $navItems[] = [
            'name' => 'Pejabat RT/RW',
            'icon' => 'fa-building-shield',
            'route' => 'admin.rt-rw.index',
            'roles' => ['admin'],
            'activePattern' => 'admin.rt-rw*'
        ];
        $navItems[] = [
            'name' => 'Monitoring Surat',
            'icon' => 'fa-list-check',
            'route' => 'admin.letter-requests.index',
            'roles' => ['admin'],
            'activePattern' => 'admin.letter-requests*',
            'count' => $counts['letter_monitoring']
        ];
    }
@endphp

<div class="space-y-1">
    @foreach($navItems as $item)
        @if(isset($item['type']) && $item['type'] === 'divider')
            <div class="px-4 pt-8 pb-2">
                <span class="text-[11px] font-black text-slate-500 uppercase tracking-[0.4em]">{{ $item['name'] }}</span>
            </div>
            @continue
        @endif

        @php
            $hasRole = in_array('all', $item['roles']) || in_array($user->role, $item['roles']);
            $isActive = request()->routeIs($item['activePattern']);
        @endphp

        @if($hasRole)
            <a href="{{ route($item['route']) }}"
                class="group flex items-center px-4 py-3.5 text-[11px] font-black uppercase tracking-[0.2em] transition-all duration-300 border-l-4 {{ $isActive ? 'bg-indigo-600 text-white border-white shadow-lg' : 'text-slate-500 hover:bg-slate-800 hover:text-white border-transparent' }}">
                <div class="flex items-center justify-center w-8 mr-4">
                    <i
                        class="fa-solid {{ $item['icon'] }} {{ $isActive ? 'text-white' : 'text-slate-600 group-hover:text-indigo-400' }} text-base transition-colors duration-300"></i>
                </div>
                <span class="flex-1">{{ $item['name'] }}</span>

                @if(isset($item['count']) && $item['count'] > 0)
                    <div class="flex items-center justify-center min-w-[20px] h-5 px-1.5 bg-rose-500 text-white text-[10px] font-black rounded-full shadow-lg shadow-rose-500/20 mr-2 ring-2 {{ $isActive ? 'ring-indigo-600' : 'ring-slate-900' }}">
                        {{ $item['count'] }}
                    </div>
                @endif

                @if($isActive)
                    <i class="fa-solid fa-chevron-right text-[8px] opacity-100"></i>
                @endif
            </a>
        @endif
    @endforeach
</div>