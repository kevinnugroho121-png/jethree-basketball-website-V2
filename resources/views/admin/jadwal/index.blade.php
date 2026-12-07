<x-app-layout>
    <div class="py-0">
        <div class="w-full">

            {{-- Notifikasi Sukses --}}
            @if(session('success'))
                <div class="mb-3 bg-green-100 border-l-4 border-green-500 text-green-700 p-3 text-sm shadow-sm rounded flex justify-between items-center">
                    <span><strong>Berhasil!</strong> {{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-green-700 font-bold px-2 hover:text-green-900">×</button>
</div>
            @endif

            {{-- Alert Mode Absensi --}}
            @if(request('fokus') == 'absensi')
                <div class="bg-indigo-50 border-l-4 border-indigo-500 p-3 mb-3 rounded flex items-center justify-between shadow-sm animate-pulse">
                    <div class="flex items-center gap-3">
<div>
                            <h3 class="font-bold text-indigo-900 text-sm">Mode Penilaian & Absensi</h3>
                            <p class="text-xs text-indigo-700">
                                Silakan klik tombol <span class="font-bold bg-white border border-indigo-200 px-1 rounded text-indigo-800">Absen</span> pada jadwal di bawah.
</p>
</div>
</div>
</div>
            @endif

            <div class="bg-white shadow-md rounded-xl overflow-hidden" data-bulk-table data-bulk-confirm="Yakin ingin menghapus {count} data jadwal terpilih?">

                {{-- TOOLBAR FILTER TANGGAL & AKSI --}}
                <div class="px-3 py-2.5 border-b border-gray-100 bg-gray-50 flex flex-wrap lg:flex-nowrap items-center justify-between gap-1.5">
                    <form method="GET" action="{{ route('jadwal.index') }}" class="flex flex-wrap xl:flex-nowrap items-center gap-1.5 flex-1 min-w-0">
                        @if(request('kategori'))
                            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                        @endif
                        @if(request('pelatih_id'))
                            <input type="hidden" name="pelatih_id" value="{{ request('pelatih_id') }}">
                        @endif
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif

                        <div class="flex items-center gap-1 bg-white border border-gray-300 rounded-lg px-2 h-9 shadow-sm shrink-0">
                            <input type="date" name="mulai_tanggal" value="{{ request('mulai_tanggal') }}" class="border-none text-xs focus:ring-0 p-0 w-[112px] text-gray-600 tabular-nums">
                            <span class="text-gray-400 font-bold text-xs">-</span>
                            <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" class="border-none text-xs focus:ring-0 p-0 w-[112px] text-gray-600 tabular-nums">
                        </div>

                        <button type="submit" class="h-9 px-3 bg-gray-800 text-white text-xs font-semibold tracking-wide rounded-lg hover:bg-gray-900 transition shadow-sm inline-flex items-center gap-1 shrink-0 whitespace-nowrap" title="Terapkan Rentang Tanggal">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                            FILTER
                        </button>

                        <a href="{{ route('jadwal.index') }}" class="h-9 px-3 bg-white border border-red-300 text-red-600 text-xs font-semibold tracking-wide rounded-lg hover:bg-red-50 transition shadow-sm inline-flex items-center shrink-0 whitespace-nowrap">
                            RESET
                        </a>
                    </form>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <a href="{{ route('jadwal.create') }}" class="h-9 px-3.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center gap-1.5 shrink-0 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            TAMBAH JADWAL
                        </a>

                        <form data-bulk-form action="{{ route('jadwal.bulk-destroy') }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                            <div data-bulk-ids></div>
                            <button type="submit"
                                class="h-9 px-3 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                <span data-bulk-label>HAPUS (0)</span>
                            </button>
                        </form>

                        <button type="button" data-bulk-toggle
                            class="h-9 px-3 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center justify-center whitespace-nowrap">
                            <span data-bulk-toggle-label>HAPUS BANYAK</span>
                        </button>
                    </div>
</div>

                {{-- TABEL --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            @php
                                $pelatihFilterOpts = \App\Models\Pelatih::where('status', 'Aktif')->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id')->map(fn ($n) => 'Coach ' . $n)->toArray();
                            @endphp
                            <tr class="bg-green-600 text-white">
                                <th class="px-2.5 py-2.5 text-center font-semibold w-10">No</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Tanggal</th>
                                <th class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Jam</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Materi</th>
                                <th class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">
                                    <x-col-filter label="Kategori" param="kategori" route="jadwal.index" allLabel="Semua Kategori"
                                        :options="array_combine(['KU-10 Putra','KU-10 Putri','KU-12 Putra','KU-12 Putri','KU-14 Putra','KU-14 Putri','KU-16 Putra','KU-16 Putri','KU-18 Putra','KU-18 Putri'], ['KU-10 Putra','KU-10 Putri','KU-12 Putra','KU-12 Putri','KU-14 Putra','KU-14 Putri','KU-16 Putra','KU-16 Putri','KU-18 Putra','KU-18 Putri'])" />
                                </th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">
                                    <x-col-filter label="Pelatih" param="pelatih_id" route="jadwal.index" allLabel="Semua Pelatih" align="left" width="w-48"
                                        :options="$pelatihFilterOpts" />
                                </th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Lokasi</th>
                                <th class="px-2.5 py-2.5 text-center font-semibold w-20 whitespace-nowrap">
                                    <x-col-filter label="Status" param="status" route="jadwal.index" allLabel="Semua Status" width="w-36"
                                        :options="['Aktif' => 'Aktif', 'Dibatalkan' => 'Dibatalkan']" />
                                </th>
                                <th class="px-2.5 py-2.5 text-center font-semibold w-36">Aksi</th>
                                <th data-bulk-col class="hidden px-2 py-2.5 text-center w-9">
                                    <input type="checkbox" data-bulk-select-all title="Pilih Semua"
                                        class="w-4 h-4 rounded border-white/60 text-green-700 focus:ring-0 focus:ring-offset-0 cursor-pointer">
                                </th>
</tr>
</thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($jadwals as $index => $jadwal)
                                @php
                                    // PERBAIKAN: Amankan deteksi umur polos sekaligus siapkan pencetakan gender jika tersedia di model jadwal
                                    $warnaKU = match (true) {
                                        str_contains($jadwal->kategori, 'KU-10') && (str_contains($jadwal->gender ?? '', 'Putri') || str_contains($jadwal->kategori, 'Putri')) => ['bg' => 'bg-pink-100 border border-pink-200', 'text' => 'text-pink-800'],
                                        str_contains($jadwal->kategori, 'KU-10') => ['bg' => 'bg-sky-100 border border-sky-200', 'text' => 'text-sky-800'],
                                        
                                        str_contains($jadwal->kategori, 'KU-12') && (str_contains($jadwal->gender ?? '', 'Putri') || str_contains($jadwal->kategori, 'Putri')) => ['bg' => 'bg-rose-100 border border-rose-200', 'text' => 'text-rose-800'],
                                        str_contains($jadwal->kategori, 'KU-12') => ['bg' => 'bg-blue-100 border border-blue-200', 'text' => 'text-blue-800'],
                                        
                                        str_contains($jadwal->kategori, 'KU-14') && (str_contains($jadwal->gender ?? '', 'Putri') || str_contains($jadwal->kategori, 'Putri')) => ['bg' => 'bg-fuchsia-100 border border-fuchsia-200', 'text' => 'text-fuchsia-800'],
                                        str_contains($jadwal->kategori, 'KU-14') => ['bg' => 'bg-indigo-100 border border-indigo-200', 'text' => 'text-indigo-800'],
                                        
                                        str_contains($jadwal->kategori, 'KU-16') && (str_contains($jadwal->gender ?? '', 'Putri') || str_contains($jadwal->kategori, 'Putri')) => ['bg' => 'bg-purple-100 border border-purple-200', 'text' => 'text-purple-800'],
                                        str_contains($jadwal->kategori, 'KU-16') => ['bg' => 'bg-teal-100 border border-teal-200', 'text' => 'text-teal-800'],
                                        
                                        str_contains($jadwal->kategori, 'KU-18') && (str_contains($jadwal->gender ?? '', 'Putri') || str_contains($jadwal->kategori, 'Putri')) => ['bg' => 'bg-violet-100 border border-violet-200', 'text' => 'text-violet-800'],
                                        str_contains($jadwal->kategori, 'KU-18') => ['bg' => 'bg-slate-200 border border-slate-300', 'text' => 'text-slate-800'],
                                        
                                        default => ['bg' => 'bg-gray-100 border border-gray-200', 'text' => 'text-gray-700'],
                                    };
                                @endphp
                                <tr class="hover:bg-green-50 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">

                                    <td class="px-2.5 py-2.5 text-center text-sm text-gray-500 font-medium tabular-nums">
                                        {{ $jadwals->firstItem() + $index }}
</td>

                                    <td class="px-3 py-2.5 text-sm font-semibold text-gray-900 whitespace-nowrap tabular-nums">
                                        {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('D, d M Y') }}
</td>

                                    <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                        <span class="inline-block text-xs text-blue-700 font-semibold bg-blue-50 px-2 py-0.5 rounded border border-blue-100 tabular-nums">
                                            {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
</span>
</td>

                                    <td class="px-3 py-2.5 text-gray-700 text-sm whitespace-nowrap max-w-[160px] truncate" title="{{ $jadwal->materi ?? '-' }}">
                                        {{ $jadwal->materi ?? '-' }}
</td>

                                    <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                        <span class="inline-block {{ $warnaKU['bg'] }} {{ $warnaKU['text'] }} text-xs font-semibold px-2 py-1 rounded whitespace-nowrap">
                                            {{ trim($jadwal->kategori . ' ' . ($jadwal->gender ?? '')) }}
</span>
</td>

                                    <td class="px-3 py-2.5 whitespace-nowrap text-sm max-w-[190px] truncate" title="{{ $jadwal->pelatihHadirs->isNotEmpty() ? $jadwal->pelatihHadirs->pluck('nama_lengkap')->implode(', ') : ($jadwal->pelatih->nama_lengkap ?? 'Terbuka (Freelance)') }}">
                                        @if($jadwal->pelatihHadirs->isNotEmpty())
                                            <span class="font-semibold text-gray-900">{{ $jadwal->pelatihHadirs->map(fn ($p) => 'Coach ' . $p->nama_lengkap)->implode(', ') }}</span>
                                        @elseif($jadwal->pelatih)
                                            <span class="font-semibold text-gray-900">Coach {{ $jadwal->pelatih->nama_lengkap }}</span>
                                        @else
                                            <span class="inline-block text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 text-xs">Terbuka (Freelance)</span>
                                        @endif
</td>

                                    <td class="px-3 py-2.5 text-sm text-gray-600 whitespace-nowrap max-w-[170px] truncate" title="{{ $jadwal->lokasi }}">
                                        {{ $jadwal->lokasi }}
</td>

                                    <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                        @if($jadwal->status == 'Aktif')
                                            <span class="text-green-700 font-semibold bg-green-50 px-2 py-1 rounded border border-green-200 text-[11px] tracking-wide">AKTIF</span>
                                        @else
                                            <span class="text-red-700 font-semibold bg-red-50 px-2 py-1 rounded border border-red-200 text-[11px] tracking-wide uppercase">{{ $jadwal->status }}</span>
                                        @endif
</td>

                                    <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                        <div class="flex justify-center items-center gap-1">
                                            {{-- Tombol Absen --}}
                                            <a href="{{ route('absensi.create', $jadwal->id) }}" 
                                               class="inline-flex items-center gap-1 bg-indigo-600 text-white px-2.5 py-1.5 rounded-lg hover:bg-indigo-700 transition text-[11px] font-bold shadow-sm">
                                               ABSEN
</a>
                                            {{-- Edit --}}
                                            <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="p-1.5 bg-yellow-50 text-yellow-600 border border-yellow-200 rounded-lg hover:bg-yellow-500 hover:text-white transition shadow-sm" title="Edit Jadwal">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
</a>
                                            {{-- Hapus --}}
                                            <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-600 hover:text-white transition shadow-sm" title="Hapus Jadwal">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
</button>
</form>
</div>
</td>
                                    <td data-bulk-col class="hidden px-2 py-2 text-center">
                                        <input type="checkbox" data-bulk-row value="{{ $jadwal->id }}" aria-label="Pilih jadwal"
                                            class="w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500 cursor-pointer">
                                    </td>
</tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-10 text-center text-gray-400">
                                        <div class="flex flex-col items-center gap-2">
<p class="font-medium">Belum ada jadwal latihan yang dibuat.</p>
</div>
</td>
</tr>
                            @endforelse
</tbody>
</table>
</div>

                {{-- FOOTER PAGINATION --}}
                <div class="px-5 py-3 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-gray-500">
                        Menampilkan <span class="font-semibold text-gray-700">{{ $jadwals->firstItem() }}</span> -
                        <span class="font-semibold text-gray-700">{{ $jadwals->lastItem() }}</span>
                        dari <span class="font-semibold text-gray-700">{{ $jadwals->total() }}</span> data
</p>

                    <div class="flex items-center gap-1">
                        @if ($jadwals->onFirstPage())
                            <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&laquo;</span>
                        @else
                            <a href="{{ $jadwals->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&laquo;</a>
                        @endif

                        {{-- Nomor Halaman (Otomatis Titik-Titik & Aman untuk Filter) --}}
                        @php
                            $currentPage = $jadwals->currentPage();
                            $lastPage = $jadwals->lastPage();
                        @endphp

                        @for ($page = 1; $page <= $lastPage; $page++)
                            @if ($page == 1 || $page == $lastPage || abs($page - $currentPage) <= 1)
                                @if ($page == $currentPage)
                                    <span class="px-3 py-1.5 text-xs text-white bg-green-600 border border-green-600 rounded-lg font-bold shadow-sm">{{ $page }}</span>
                                @else
                                    <a href="{{ $jadwals->appends(request()->query())->url($page) }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-green-50 hover:text-green-700 hover:border-green-300 transition">{{ $page }}</a>
                                @endif
                            @elseif ($page == 2 && $currentPage > 3)
                                <span class="px-3 py-1.5 text-xs text-gray-400 bg-white border border-gray-200 rounded-lg">...</span>
                            @elseif ($page == $lastPage - 1 && $currentPage < $lastPage - 2)
                                <span class="px-3 py-1.5 text-xs text-gray-400 bg-white border border-gray-200 rounded-lg">...</span>
                            @endif
                        @endfor

                        @if ($jadwals->hasMorePages())
                            <a href="{{ $jadwals->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&raquo;</a>
                        @else
                            <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&raquo;</span>
                        @endif
</div>
</div>

</div>
</div>
</div>
</x-app-layout>