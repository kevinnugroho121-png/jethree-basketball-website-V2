<nav x-data="{ open: false }" class="j3-topbar bg-white border-b border-gray-100 h-16 flex-shrink-0 z-20 shadow-sm">
    <div class="w-full px-3 sm:px-4 h-full">
        <div class="flex justify-between h-full">
            
            {{-- 1. BAGIAN KIRI (JUDUL APLIKASI - KHUSUS MOBILE) --}}
            <div class="flex items-center md:hidden">
                <span class="font-bold text-lg text-gray-800">Jethree App</span>
</div>
            
            <div class="hidden md:flex items-center">
</div>

            {{-- 2. BAGIAN KANAN (PROFIL USER + LONCENG NOTIF) --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
                
                {{-- A. MENU DROPDOWN PROFIL --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-600 bg-white hover:text-green-700 focus:outline-none transition ease-in-out duration-150">
                            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-700 font-bold mr-2 shadow-sm">
                                {{ substr(Auth::user()->name, 0, 1) }}
</div>
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
</svg>
</div>
</button>
</x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profil Saya') }}
</x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();" class="text-red-600 hover:text-red-800">
                                {{ __('Keluar Aplikasi') }}
</x-dropdown-link>
</form>
</x-slot>
</x-dropdown>

                {{-- B. PEMBATAS --}}
                <div class="h-6 w-px bg-gray-200"></div>

                {{-- C. LONCENG NOTIFIKASI (TERSINKRON KE SEMUA ROLE) --}}
                @php
                    $authUser = Auth::user();
                    $notifScope = function ($query) use ($authUser) {
                        $query->where('user_id', $authUser->id)
                              ->orWhere(function ($sub) use ($authUser) {
                                  $sub->whereNull('user_id')
                                      ->where(function ($roleQ) use ($authUser) {
                                          $roleQ->whereNull('target_role')
                                                ->orWhere('target_role', 'semua')
                                                ->orWhere('target_role', $authUser->role);
                                      });
                              });
                    };

                    $notifCount = \App\Models\Notifikasi::where($notifScope)
                        ->where('is_read', false)
                        ->count();

                    $listNotifs = \App\Models\Notifikasi::where($notifScope)
                        ->orderBy('is_read', 'asc')
                        ->orderBy('created_at', 'desc')
                        ->take(10)
                        ->get();

                    $j3UnreadNotifPopup = $listNotifs
                        ->where('user_id', $authUser->id)
                        ->where('is_read', false)
                        ->first();

                    $notifRoute = in_array($authUser->role, ['admin', 'owner'])
                        ? route('notifikasi.index')
                        : route('notifikasi.index.user');

                    $resolveNotifUrl = function ($notif) use ($authUser, $notifRoute) {
                        $kat = strtolower((string) ($notif->kategori ?? ''));
                        if (in_array($authUser->role, ['admin', 'owner'])) {
                            if (in_array($kat, ['pembayaran', 'tagihan'])) return route('tagihan.index', [], false);
                            if ($kat === 'jadwal') return route('jadwal.index', [], false);
                            if ($kat === 'atlet') return route('atlet.index', [], false);
                            return route('notifikasi.index', [], false);
                        }
                        if ($authUser->role === 'pelatih') {
                            if ($kat === 'jadwal') return route('pelatih.absensi.index', [], false);
                            return route('notifikasi.index.user', [], false);
                        }
                        if ($authUser->role === 'atlet') {
                            if (in_array($kat, ['tagihan', 'pembayaran'])) return route('atlet.tagihan.index', [], false);
                            if ($kat === 'jadwal') return route('atlet.dashboard', [], false);
                            return route('notifikasi.index.user', [], false);
                        }
                        return parse_url($notifRoute, PHP_URL_PATH) ?: '/';
                    };
                @endphp

                <x-dropdown align="right" width="96">
                    <x-slot name="trigger">
                        <button type="button" aria-label="Notifikasi" class="relative p-2 text-gray-500 hover:text-green-600 focus:outline-none transition rounded-full hover:bg-gray-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>

                            @if($notifCount > 0)
                                <span id="notifBellBadge" class="absolute top-0.5 right-0.5 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold leading-none text-white bg-red-600 rounded-full ring-2 ring-white">
                                    {{ $notifCount > 99 ? '99+' : $notifCount }}
                                </span>
                            @endif
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="w-80 sm:w-96 max-w-[calc(100vw-1.5rem)] overflow-hidden rounded-lg bg-white">
                            {{-- Header --}}
                            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between gap-2 bg-gray-50/90">
                                <div class="flex items-center gap-2 min-w-0">
                                    <h3 class="font-bold text-sm text-gray-800 truncate">Notifikasi</h3>
                                    @if($notifCount > 0)
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-red-100 text-red-700 shrink-0">{{ $notifCount }} baru</span>
                                    @endif
                                </div>
                                @if($notifCount > 0)
                                    <form action="{{ route('notifikasi.markAllRead') }}" method="POST" class="shrink-0">
                                        @csrf
                                        <button type="submit" class="text-[11px] font-semibold text-green-600 hover:text-green-800 hover:underline whitespace-nowrap">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-gray-400 font-medium shrink-0">Terbaru</span>
                                @endif
                            </div>

                            {{-- List Notifikasi --}}
                            <div class="max-h-80 overflow-y-auto custom-scroll divide-y divide-gray-100">
                                @forelse($listNotifs as $notif)
                                    @php
                                        $kat = strtolower((string) ($notif->kategori ?? ''));
                                        $iconTheme = match($kat) {
                                            'pembayaran' => ['bg' => 'bg-green-100', 'text' => 'text-green-600'],
                                            'tagihan'    => ['bg' => 'bg-amber-100', 'text' => 'text-amber-600'],
                                            'jadwal'     => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600'],
                                            default      => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600'],
                                        };
                                        $targetUrl = $resolveNotifUrl($notif);
                                    @endphp
                                    <a href="{{ route('notifikasi.markRead', ['id' => $notif->id, 'redirect' => $targetUrl]) }}"
                                       class="flex items-start gap-3 px-4 py-3 transition hover:bg-gray-50 {{ !$notif->is_read ? 'bg-green-50/40' : 'opacity-75' }}">
                                        <div class="shrink-0 w-8 h-8 rounded-full {{ $iconTheme['bg'] }} {{ $iconTheme['text'] }} flex items-center justify-center mt-0.5">
                                            @if(in_array($kat, ['pembayaran', 'tagihan']))
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            @elseif($kat === 'jadwal')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start justify-between gap-2">
                                                <p class="text-xs font-bold text-gray-800 truncate">{{ $notif->judul }}</p>
                                                @if(!$notif->is_read)
                                                    <span class="w-2 h-2 rounded-full bg-red-500 mt-1 shrink-0"></span>
                                                @endif
                                            </div>
                                            <p class="text-[11px] text-gray-600 mt-0.5 line-clamp-2 leading-snug">{{ $notif->pesan }}</p>
                                            <span class="text-[10px] text-green-600 mt-1 block font-medium">{{ $notif->created_at->diffForHumans() }}</span>
                                        </div>
                                    </a>
                                @empty
                                    <div class="px-4 py-8 text-center">
                                        <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                        </div>
                                        <p class="text-xs text-gray-500 font-medium">Belum ada notifikasi saat ini.</p>
                                    </div>
                                @endforelse
                            </div>

                            {{-- Footer --}}
                            <div class="border-t border-gray-100 bg-gray-50/60 text-center">
                                <a href="{{ $notifRoute }}" class="block px-4 py-2.5 text-xs font-bold text-green-600 hover:text-green-800 hover:bg-green-50 transition">
                                    Lihat Semua Pengumuman →
                                </a>
                            </div>
                        </div>
                    </x-slot>
                </x-dropdown>

</div>

            {{-- 3. LONCENG + TOMBOL HAMBURGER (KHUSUS MOBILE) --}}
            <div class="-me-2 flex items-center gap-1 sm:hidden">
                <a href="{{ $notifRoute }}" aria-label="Notifikasi" class="relative p-2 text-gray-500 hover:text-green-600 rounded-full hover:bg-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    @if($notifCount > 0)
                        <span class="absolute top-0.5 right-0.5 inline-flex items-center justify-center min-w-[16px] h-[16px] px-1 text-[9px] font-bold leading-none text-white bg-red-600 rounded-full ring-2 ring-white">
                            {{ $notifCount > 99 ? '99+' : $notifCount }}
                        </span>
                    @endif
                </a>
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
</svg>
</button>
</div>
</div>
</div>

    {{-- 4. MENU MOBILE (RESPONSIVE) --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-b border-gray-200">
        <div class="pt-2 pb-3 space-y-1">
            
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
</x-responsive-nav-link>

            {{-- MENU KALENDER (Bisa diakses Admin, Pelatih, Owner, dan Atlet yang tidak terkunci) --}}
            @if(in_array(Auth::user()->role, ['admin', 'pelatih', 'owner']) || (Auth::user()->role == 'atlet' && !($portalLocked ?? true)))
                <x-responsive-nav-link :href="route('kalender.index')" :active="request()->routeIs('kalender.*')">
                    Kalender Latihan
</x-responsive-nav-link>
            @endif

            {{-- MENU ADMIN (MOBILE) --}}
            @if(Auth::user()->role == 'admin')
                <div class="px-4 pt-2 pb-1 text-xs font-bold text-gray-400 uppercase border-t border-gray-100 mt-2">Menu Admin</div>
                <x-responsive-nav-link :href="route('atlet.index')" :active="request()->routeIs('atlet.*')">Data Atlet</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pelatih.index')" :active="request()->routeIs('pelatih.*')">Data Pelatih</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('master-materi.index')" :active="request()->routeIs('master-materi.*')">Master Materi</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('jadwal.index')" :active="request()->routeIs('jadwal.*')">Manajemen Jadwal</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('absensi.index')" :active="request()->routeIs('absensi.*')">Absensi Kehadiran</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.rekap-pelatih')" :active="request()->routeIs('admin.rekap-pelatih*')">Rekap Pelatih</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('tagihan.index')" :active="request()->routeIs('tagihan.*')">Keuangan (SPP)</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('notifikasi.index')" :active="request()->routeIs('notifikasi.*')">Broadcast Info</x-responsive-nav-link>
            @endif
            
            {{-- MENU PELATIH (MOBILE) --}}
            @if(Auth::user()->role == 'pelatih')
                <div class="px-4 pt-2 pb-1 text-xs font-bold text-gray-400 uppercase border-t border-gray-100 mt-2">Menu Pelatih</div>
                <x-responsive-nav-link :href="route('pelatih.dashboard')" :active="request()->routeIs('pelatih.dashboard')">Dashboard Pelatih</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pelatih.absensi.index')" :active="request()->routeIs('pelatih.absensi.*')">Absensi Kehadiran</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pelatih.progres.index')" :active="request()->routeIs('pelatih.progres.*')">Input Progres</x-responsive-nav-link>
            @endif
            
            {{-- MENU OWNER (MOBILE) --}}
            @if(Auth::user()->role == 'owner')
                <x-responsive-nav-link :href="route('owner.dashboard')" :active="request()->routeIs('owner.dashboard')">Owner Dashboard</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('notifikasi.index.user')" :active="request()->routeIs('notifikasi.index.user')">Pengumuman</x-responsive-nav-link>
            @endif

            {{-- MENU ATLET (MOBILE) --}}
            @if(Auth::user()->role == 'atlet')
                <div class="px-4 pt-2 pb-1 text-xs font-bold text-gray-400 uppercase border-t border-gray-100 mt-2">Menu Atlet</div>
                <x-responsive-nav-link :href="route('atlet.dashboard')" :active="request()->routeIs('atlet.dashboard')">Dashboard Atlet</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('atlet.tagihan.index')" :active="request()->routeIs('atlet.tagihan.index')">Tagihan &amp; SPP</x-responsive-nav-link>
                
                {{-- Hanya tampilkan pengumuman mobile jika tidak terkunci --}}
                @if(!($portalLocked ?? true))
                    <x-responsive-nav-link :href="route('notifikasi.index.user')" :active="request()->routeIs('notifikasi.index.user')">Pengumuman</x-responsive-nav-link>
                @endif
            @endif
</div>

        {{-- USER INFO (MOBILE) --}}
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
</div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
</x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
</x-responsive-nav-link>
</form>
</div>
</div>
</div>
</nav>