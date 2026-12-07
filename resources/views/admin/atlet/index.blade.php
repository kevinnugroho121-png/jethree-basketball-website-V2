<x-app-layout>
    <div class="py-0">
        <div class="w-full">

            {{-- Notifikasi Sukses --}}
            @if (session('success'))
                <div class="mb-3 bg-green-100 border-l-4 border-green-500 text-green-700 p-3 text-sm shadow-sm rounded flex justify-between items-center">
                    <span><strong>Berhasil!</strong> {{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-green-700 font-bold px-2 hover:text-green-900">×</button>
</div>
            @endif
            @if (session('error'))
                <div class="mb-3 bg-red-100 border-l-4 border-red-500 text-red-700 p-3 text-sm shadow-sm rounded flex justify-between items-center">
                    <span><strong>Gagal!</strong> {{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-red-700 font-bold px-2 hover:text-red-900">×</button>
</div>
            @endif

            <div class="bg-white shadow-md rounded-xl overflow-hidden">

                {{-- TOOLBAR FILTER & AKSI TAMBAH --}}
                <div class="px-3 py-2.5 border-b border-gray-100 bg-gray-50 flex flex-wrap lg:flex-nowrap items-center justify-between gap-1.5">
                    <form method="GET" action="{{ route('atlet.index') }}" class="flex flex-wrap xl:flex-nowrap items-center gap-1.5 flex-1 min-w-0">
                        @if(request('umur') !== null && request('umur') !== '')
                            <input type="hidden" name="umur" value="{{ request('umur') }}">
                        @endif
                        @if(request('kategori'))
                            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                        @endif
                        @if(request('jenjang'))
                            <input type="hidden" name="jenjang" value="{{ request('jenjang') }}">
                        @endif
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif

                        {{-- Kotak Pencarian + Kaca Lup + Reset --}}
                        <div class="flex items-center flex-1 min-w-[200px] max-w-md h-9 rounded-lg border border-gray-300 bg-white shadow-sm overflow-hidden focus-within:border-green-500 focus-within:ring-1 focus-within:ring-green-500">
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="flex-1 min-w-[100px] h-full border-0 focus:ring-0 text-xs sm:text-sm px-2.5 placeholder-gray-400"
                                placeholder="Cari Nama Atlet...">
                            <button type="submit" title="Cari" aria-label="Cari"
                                class="h-full px-2.5 bg-gray-800 hover:bg-gray-900 text-white transition inline-flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                            <a href="{{ route('atlet.index') }}" title="Reset Filter"
                                class="h-full px-2.5 bg-red-50 hover:bg-red-100 text-red-600 border-l border-gray-200 text-xs font-semibold tracking-wide transition inline-flex items-center justify-center shrink-0 whitespace-nowrap">
                                RESET
                            </a>
                        </div>
</form>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" id="atlet-bulk-toggle-btn"
                            class="h-9 px-3 bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center justify-center gap-1 whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            <span id="atlet-bulk-toggle-label">PILIH</span>
                        </button>

                        <form id="atlet-bulk-delete-form" action="{{ route('atlet.bulk-destroy') }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                            <div id="atlet-bulk-ids"></div>
                            <button type="submit" id="atlet-bulk-delete-btn"
                                class="h-9 px-3 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                <span id="atlet-bulk-delete-label">HAPUS (0)</span>
                            </button>
                        </form>

                        <a href="{{ route('atlet.create') }}" class="h-9 px-3.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center justify-center gap-1 shrink-0 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            TAMBAH ATLET
                        </a>
                    </div>
</div>

                {{-- TABEL --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-green-600 text-white">
                                <th class="px-2.5 py-2.5 text-center font-semibold w-9">No</th>
                                <th class="px-2 py-2.5 text-center font-semibold w-12">Foto</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Nama Lengkap</th>
                                <th class="px-2 py-2.5 text-center font-semibold whitespace-nowrap">
                                    <div x-data="{ open: false, top: 0, left: 0 }" @click.outside="open = false" class="inline-flex items-center justify-center">
                                        <button type="button"
                                            @click="const r = $el.getBoundingClientRect(); top = r.bottom + 6; left = Math.min(r.left, window.innerWidth - 150); open = !open"
                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded hover:bg-green-700/70 transition {{ request('umur') !== null && request('umur') !== '' ? 'bg-green-800/80 text-yellow-200' : '' }}"
                                            title="Filter Umur">
                                            <span>Umur</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                        </button>
                                        <div x-show="open" x-cloak :style="`top:${top}px; left:${left}px`"
                                            class="fixed z-50 w-36 max-h-64 overflow-y-auto bg-white rounded-lg shadow-xl border border-gray-200 py-1 text-left text-xs font-medium text-gray-700">
                                            <a href="{{ route('atlet.index', request()->except('page', 'umur')) }}"
                                               class="block px-3 py-1.5 hover:bg-green-50 {{ request('umur') === null || request('umur') === '' ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
                                                Semua Umur
                                            </a>
                                            @foreach($daftarUmur as $u)
                                                <a href="{{ route('atlet.index', array_merge(request()->except('page'), ['umur' => $u])) }}"
                                                   class="block px-3 py-1.5 hover:bg-green-50 tabular-nums {{ (string) request('umur') === (string) $u ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
                                                    {{ $u }} Tahun
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </th>
                                <th class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">
                                    <div x-data="{ open: false, top: 0, left: 0 }" @click.outside="open = false" class="inline-flex items-center justify-center">
                                        <button type="button"
                                            @click="const r = $el.getBoundingClientRect(); top = r.bottom + 6; left = Math.min(r.left, window.innerWidth - 180); open = !open"
                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded hover:bg-green-700/70 transition {{ request('kategori') ? 'bg-green-800/80 text-yellow-200' : '' }}"
                                            title="Filter Kategori">
                                            <span>Kategori</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                        </button>
                                        <div x-show="open" x-cloak :style="`top:${top}px; left:${left}px`"
                                            class="fixed z-50 w-44 max-h-64 overflow-y-auto bg-white rounded-lg shadow-xl border border-gray-200 py-1 text-left text-xs font-medium text-gray-700">
                                            <a href="{{ route('atlet.index', request()->except('page', 'kategori')) }}"
                                               class="block px-3 py-1.5 hover:bg-green-50 {{ !request('kategori') ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
                                                Semua Kategori
                                            </a>
                                            @foreach(['KU-10 Putra','KU-12 Putra','KU-14 Putra','KU-16 Putra','KU-18 Putra','KU-10 Putri','KU-12 Putri','KU-14 Putri','KU-16 Putri','KU-18 Putri'] as $kat)
                                                <a href="{{ route('atlet.index', array_merge(request()->except('page'), ['kategori' => $kat])) }}"
                                                   class="block px-3 py-1.5 hover:bg-green-50 {{ request('kategori') == $kat ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
                                                    {{ $kat }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">
                                    <div x-data="{ open: false, top: 0, left: 0 }" @click.outside="open = false" class="inline-flex items-center">
                                        <button type="button"
                                            @click="const r = $el.getBoundingClientRect(); top = r.bottom + 6; left = Math.min(r.left, window.innerWidth - 160); open = !open"
                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded hover:bg-green-700/70 transition {{ request('jenjang') ? 'bg-green-800/80 text-yellow-200' : '' }}"
                                            title="Filter Jenjang Sekolah">
                                            <span>Sekolah</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                        </button>
                                        <div x-show="open" x-cloak :style="`top:${top}px; left:${left}px`"
                                            class="fixed z-50 w-36 bg-white rounded-lg shadow-xl border border-gray-200 py-1 text-left text-xs font-medium text-gray-700">
                                            <a href="{{ route('atlet.index', request()->except('page', 'jenjang')) }}"
                                               class="block px-3 py-1.5 hover:bg-green-50 {{ !request('jenjang') ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
                                                Semua Jenjang
                                            </a>
                                            @foreach(['SD', 'SMP', 'SMA'] as $jjg)
                                                <a href="{{ route('atlet.index', array_merge(request()->except('page'), ['jenjang' => $jjg])) }}"
                                                   class="block px-3 py-1.5 hover:bg-green-50 {{ request('jenjang') == $jjg ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
                                                    {{ $jjg }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">No. HP (WA)</th>
                                <th class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">
                                    <div x-data="{ open: false, top: 0, left: 0 }" @click.outside="open = false" class="inline-flex items-center justify-center">
                                        <button type="button"
                                            @click="const r = $el.getBoundingClientRect(); top = r.bottom + 6; left = Math.min(r.left, window.innerWidth - 150); open = !open"
                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded hover:bg-green-700/70 transition {{ request('status') ? 'bg-green-800/80 text-yellow-200' : '' }}"
                                            title="Filter Status">
                                            <span>Status</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                        </button>
                                        <div x-show="open" x-cloak :style="`top:${top}px; left:${left}px`"
                                            class="fixed z-50 w-36 bg-white rounded-lg shadow-xl border border-gray-200 py-1 text-left text-xs font-medium text-gray-700">
                                            <a href="{{ route('atlet.index', request()->except('page', 'status')) }}"
                                               class="block px-3 py-1.5 hover:bg-green-50 {{ !request('status') ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
                                                Semua Status
                                            </a>
                                            @foreach(['Aktif', 'Non-Aktif', 'Keluar'] as $st)
                                                <a href="{{ route('atlet.index', array_merge(request()->except('page'), ['status' => $st])) }}"
                                                   class="block px-3 py-1.5 hover:bg-green-50 {{ request('status') == $st ? 'font-bold text-green-700 bg-green-50/70' : '' }}">
                                                    {{ $st }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </th>
                                <th class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Aksi</th>
                                <th class="atlet-bulk-col hidden px-2.5 py-2.5 text-center w-9">
                                    <input type="checkbox" id="atlet-select-all" title="Pilih Semua"
                                        class="w-4 h-4 rounded border-white/60 text-green-700 focus:ring-0 focus:ring-offset-0 cursor-pointer">
                                </th>
                            </tr>
</thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($atlets as $index => $atlet)
                                @php
                                    $warnaKU = match (true) {
                                        str_contains($atlet->kategori, 'KU-10') && str_contains($atlet->kategori, 'Putra') => ['bg' => 'bg-sky-100 border border-sky-200', 'text' => 'text-sky-800'],
                                        str_contains($atlet->kategori, 'KU-10') && str_contains($atlet->kategori, 'Putri') => ['bg' => 'bg-pink-100 border border-pink-200', 'text' => 'text-pink-800'],
                                        str_contains($atlet->kategori, 'KU-12') && str_contains($atlet->kategori, 'Putra') => ['bg' => 'bg-emerald-100 border border-emerald-200', 'text' => 'text-emerald-800'],
                                        str_contains($atlet->kategori, 'KU-12') && str_contains($atlet->kategori, 'Putri') => ['bg' => 'bg-rose-100 border border-rose-200', 'text' => 'text-rose-800'],
                                        str_contains($atlet->kategori, 'KU-14') && str_contains($atlet->kategori, 'Putra') => ['bg' => 'bg-indigo-100 border border-indigo-200', 'text' => 'text-indigo-800'],
                                        str_contains($atlet->kategori, 'KU-14') && str_contains($atlet->kategori, 'Putri') => ['bg' => 'bg-purple-100 border border-purple-200', 'text' => 'text-purple-800'],
                                        str_contains($atlet->kategori, 'KU-16') && str_contains($atlet->kategori, 'Putra') => ['bg' => 'bg-amber-100 border border-amber-200', 'text' => 'text-amber-800'],
                                        str_contains($atlet->kategori, 'KU-16') && str_contains($atlet->kategori, 'Putri') => ['bg' => 'bg-fuchsia-100 border border-fuchsia-200', 'text' => 'text-fuchsia-800'],
                                        str_contains($atlet->kategori, 'KU-18') && str_contains($atlet->kategori, 'Putra') => ['bg' => 'bg-slate-200 border border-slate-300', 'text' => 'text-slate-800'],
                                        str_contains($atlet->kategori, 'KU-18') && str_contains($atlet->kategori, 'Putri') => ['bg' => 'bg-teal-100 border border-teal-200', 'text' => 'text-teal-800'],
                                        default => ['bg' => 'bg-gray-100 border border-gray-200', 'text' => 'text-gray-700'],
                                    };
                                    $warnaJenjang = match (strtoupper($atlet->jenjang_sekolah ?? '')) {
                                        'SD'  => 'bg-orange-50 text-orange-700 border border-orange-200',
                                        'SMP' => 'bg-cyan-50 text-cyan-700 border border-cyan-200',
                                        'SMA' => 'bg-violet-50 text-violet-700 border border-violet-200',
                                        default => 'bg-gray-100 text-gray-700 border border-gray-200',
                                    };
                                @endphp
                                <tr class="hover:bg-green-50 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                                    <td class="px-2.5 py-2.5 text-center text-sm text-gray-500 font-medium tabular-nums">
                                        {{ $atlets->firstItem() + $index }}
</td>

                                    <td class="px-2 py-2.5 text-center">
                                        @if ($atlet->foto_profil)
                                            <img src="{{ asset('storage/' . $atlet->foto_profil) }}" alt="Foto" class="h-10 w-10 object-cover rounded-lg mx-auto border border-gray-200 shadow-sm">
                                        @else
                                            <div class="h-10 w-10 bg-gray-100 rounded-lg mx-auto border border-gray-200 flex items-center justify-center text-gray-400 text-[10px]">N/A</div>
                                        @endif
</td>

                                    <td class="px-3 py-2.5 text-sm font-semibold text-gray-900 whitespace-nowrap max-w-[190px] truncate" title="{{ $atlet->nama_lengkap }}{{ $atlet->nama_panggilan ? ' (' . $atlet->nama_panggilan . ')' : '' }}">
                                        {{ $atlet->nama_lengkap }}
                                        @if($atlet->nama_panggilan)
                                            <span class="text-gray-400 font-normal text-xs ml-1">({{ $atlet->nama_panggilan }})</span>
                                        @endif
</td>

                                    <td class="px-2 py-2.5 text-center text-sm whitespace-nowrap">
                                        @php $umur = \Carbon\Carbon::parse($atlet->tanggal_lahir)->age; @endphp
                                        <span class="font-semibold text-blue-700 tabular-nums whitespace-nowrap">{{ $umur }} Thn</span>
</td>

                                    <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                        <span class="inline-block {{ $warnaKU['bg'] }} {{ $warnaKU['text'] }} text-xs font-semibold px-2 py-1 rounded whitespace-nowrap">
                                            {{ $atlet->kategori ?? '-' }}
</span>
</td>

                                    <td class="px-3 py-2.5 text-gray-700 text-sm whitespace-nowrap max-w-[175px] truncate" title="{{ $atlet->jenjang_sekolah }} {{ $atlet->nama_sekolah ?? '-' }}">
                                        <span class="{{ $warnaJenjang }} px-1.5 py-0.5 rounded font-semibold text-[11px] mr-1 uppercase">
                                            {{ $atlet->jenjang_sekolah }}
</span>
                                        <span class="text-gray-700 font-medium">{{ $atlet->nama_sekolah ?? '-' }}</span>
</td>

                                    <td class="px-3 py-2.5 text-sm font-medium text-gray-700 tabular-nums whitespace-nowrap">
                                        {{ $atlet->no_hp_atlet ?? '-' }}
</td>

                                    <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                        @if($atlet->status == 'Aktif')
                                            <span class="text-green-700 font-semibold bg-green-50 px-2 py-1 rounded border border-green-200 text-[11px] tracking-wide">AKTIF</span>
                                        @else
                                            <span class="text-red-700 font-semibold bg-red-50 px-2 py-1 rounded border border-red-200 text-[11px] tracking-wide uppercase">{{ $atlet->status }}</span>
                                        @endif
</td>

                                    <td class="px-2.5 py-2 text-center whitespace-nowrap">
                                        <div class="flex justify-center items-center gap-1">
                                            {{-- Detail --}}
                                            <a href="{{ route('atlet.show', $atlet->id) }}" class="p-1.5 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-lg border border-blue-200 transition shadow-sm" title="Lihat Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
</a>
                                            {{-- Edit --}}
                                            <a href="{{ route('atlet.edit', $atlet->id) }}" class="p-1.5 bg-yellow-50 text-yellow-600 hover:bg-yellow-500 hover:text-white rounded-lg border border-yellow-200 transition shadow-sm" title="Edit Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
</a>
                                            {{-- Preview PDF Modal --}}
                                            <button type="button"
                                                onclick="openPdfPreview('{{ route('atlet.pdf', $atlet->id) }}', '{{ addslashes($atlet->nama_lengkap) }}')"
                                                class="p-1.5 bg-gray-50 text-gray-600 hover:bg-gray-600 hover:text-white rounded-lg border border-gray-200 transition shadow-sm"
                                                title="Preview & Cetak PDF">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
</button>
                                            
                                            {{-- Kirim Rapor WA (Fonnte) --}}
                                            <form action="{{ route('atlet.kirim-rapor', $atlet->id) }}" method="POST" onsubmit="return confirm('Kirim Rapor PDF ini ke WhatsApp Orang Tua?');" class="inline-block">
                                                @csrf
                                                <button type="submit" class="p-1.5 bg-green-50 text-green-600 hover:bg-green-600 hover:text-white rounded-lg border border-green-200 transition shadow-sm" title="Kirim Rapor ke WA">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
</button>
</form>

                                            {{-- Hapus --}}
                                            <form action="{{ route('atlet.destroy', $atlet->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus atlet ini?');" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white rounded-lg border border-red-200 transition shadow-sm" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
</button>
</form>
</div>
</td>
                                    <td class="atlet-bulk-col hidden px-2.5 py-2 text-center">
                                        <input type="checkbox" value="{{ $atlet->id }}" aria-label="Pilih {{ $atlet->nama_lengkap }}"
                                            class="atlet-row-checkbox w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500 cursor-pointer">
                                    </td>
</tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-10 text-center text-gray-400">
                                        <div class="flex flex-col items-center gap-2">
<p class="font-medium">Data atlet tidak ditemukan.</p>
</div>
</td>
</tr>
                            @endforelse
</tbody>
</table>
</div>

                {{-- FOOTER PAGINATION (Sistem Sliding Window) --}}
                <div class="px-5 py-3 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-gray-500">
                        Menampilkan <span class="font-semibold text-gray-700">{{ $atlets->firstItem() ?? 0 }}</span> -
                        <span class="font-semibold text-gray-700">{{ $atlets->lastItem() ?? 0 }}</span>
                        dari <span class="font-semibold text-gray-700">{{ $atlets->total() }}</span> data
</p>

                    <div class="flex items-center gap-1">
                        {{-- Prev --}}
                        @if ($atlets->onFirstPage())
                            <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&laquo;</span>
                        @else
                            <a href="{{ $atlets->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&laquo;</a>
                        @endif

                        {{-- Logika Pembatasan Angka Halaman (Sliding Window) --}}
                        @php
                            $currentPage = $atlets->currentPage();
                            $lastPage = $atlets->lastPage();
                            $startPage = max($currentPage - 2, 1);
                            $endPage = min($currentPage + 2, $lastPage);
                        @endphp

                        @if ($startPage > 1)
                            <a href="{{ $atlets->appends(request()->query())->url(1) }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-green-50 hover:text-green-700 hover:border-green-300 transition">1</a>
                            @if ($startPage > 2)
                                <span class="px-3 py-1.5 text-xs text-gray-400">...</span>
                            @endif
                        @endif

                        @foreach ($atlets->appends(request()->query())->getUrlRange($startPage, $endPage) as $page => $url)
                            @if ($page == $currentPage)
                                <span class="px-3 py-1.5 text-xs text-white bg-green-600 border border-green-600 rounded-lg font-bold shadow-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-green-50 hover:text-green-700 hover:border-green-300 transition">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($endPage < $lastPage)
                            @if ($endPage < $lastPage - 1)
                                <span class="px-3 py-1.5 text-xs text-gray-400">...</span>
                            @endif
                            <a href="{{ $atlets->appends(request()->query())->url($lastPage) }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-green-50 hover:text-green-700 hover:border-green-300 transition">{{ $lastPage }}</a>
                        @endif

                        {{-- Next --}}
                        @if ($atlets->hasMorePages())
                            <a href="{{ $atlets->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&raquo;</a>
                        @else
                            <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&raquo;</span>
                        @endif
</div>
</div>

</div>
</div>
</div>

    <script>
        (function () {
            const toggleBtn = document.getElementById('atlet-bulk-toggle-btn');
            const toggleLabel = document.getElementById('atlet-bulk-toggle-label');
            const selectAll = document.getElementById('atlet-select-all');
            const bulkForm = document.getElementById('atlet-bulk-delete-form');
            const bulkIds = document.getElementById('atlet-bulk-ids');
            const bulkLabel = document.getElementById('atlet-bulk-delete-label');
            const bulkCols = Array.from(document.querySelectorAll('.atlet-bulk-col'));
            const rowCheckboxes = Array.from(document.querySelectorAll('.atlet-row-checkbox'));

            if (!toggleBtn || !selectAll || !bulkForm || rowCheckboxes.length === 0) return;

            let selectionMode = false;

            function syncBulkUI() {
                const checked = rowCheckboxes.filter(cb => cb.checked);
                const count = checked.length;

                bulkLabel.textContent = `HAPUS (${count})`;
                bulkForm.classList.toggle('hidden', !selectionMode || count === 0);

                selectAll.checked = count > 0 && count === rowCheckboxes.length;
                selectAll.indeterminate = count > 0 && count < rowCheckboxes.length;

                rowCheckboxes.forEach(cb => {
                    const tr = cb.closest('tr');
                    if (tr) tr.classList.toggle('bg-red-50/70', cb.checked);
                });
            }

            toggleBtn.addEventListener('click', function () {
                selectionMode = !selectionMode;
                bulkCols.forEach(col => col.classList.toggle('hidden', !selectionMode));

                if (selectionMode) {
                    toggleLabel.textContent = 'BATAL';
                    toggleBtn.classList.remove('bg-white', 'text-gray-700', 'border-gray-300', 'hover:bg-gray-100');
                    toggleBtn.classList.add('bg-gray-200', 'text-gray-800', 'border-gray-400', 'hover:bg-gray-300');
                } else {
                    toggleLabel.textContent = 'PILIH';
                    toggleBtn.classList.add('bg-white', 'text-gray-700', 'border-gray-300', 'hover:bg-gray-100');
                    toggleBtn.classList.remove('bg-gray-200', 'text-gray-800', 'border-gray-400', 'hover:bg-gray-300');
                    selectAll.checked = false;
                    selectAll.indeterminate = false;
                    rowCheckboxes.forEach(cb => { cb.checked = false; });
                }
                syncBulkUI();
            });

            selectAll.addEventListener('change', function () {
                rowCheckboxes.forEach(cb => { cb.checked = selectAll.checked; });
                syncBulkUI();
            });

            rowCheckboxes.forEach(cb => cb.addEventListener('change', syncBulkUI));

            bulkForm.addEventListener('submit', function (e) {
                const checked = rowCheckboxes.filter(cb => cb.checked);
                if (checked.length === 0) {
                    e.preventDefault();
                    return;
                }
                if (!confirm(`Yakin ingin menghapus ${checked.length} data atlet terpilih beserta akun loginnya?`)) {
                    e.preventDefault();
                    return;
                }
                bulkIds.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    bulkIds.appendChild(input);
                });
            });
        })();
    </script>
</x-app-layout>