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

            <div class="bg-white shadow-md rounded-xl overflow-hidden" data-bulk-table data-bulk-confirm="Yakin ingin menghapus {count} riwayat pengumuman terpilih?">
                <div class="px-3 py-2.5 border-b border-gray-100 bg-gray-50 flex flex-wrap lg:flex-nowrap items-center justify-between gap-1.5">
                    <form method="GET" action="{{ route('notifikasi.index') }}" class="flex flex-wrap items-center gap-1.5 flex-1 min-w-0">
                        @if(request('is_read') !== null && request('is_read') !== '')
                            <input type="hidden" name="is_read" value="{{ request('is_read') }}">
                        @endif
                        <div class="flex items-center flex-1 min-w-[200px] max-w-md h-9 rounded-lg border border-gray-300 bg-white shadow-sm overflow-hidden focus-within:border-green-500 focus-within:ring-1 focus-within:ring-green-500">
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="flex-1 min-w-[100px] h-full border-0 focus:ring-0 text-xs sm:text-sm px-2.5 placeholder-gray-400"
                                placeholder="Cari judul atau isi pesan...">
                            <button type="submit" title="Cari" aria-label="Cari"
                                class="h-full px-2.5 bg-gray-800 hover:bg-gray-900 text-white transition inline-flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                            <a href="{{ route('notifikasi.index') }}" title="Reset Filter"
                                class="h-full px-2.5 bg-red-50 hover:bg-red-100 text-red-600 border-l border-gray-200 text-xs font-semibold tracking-wide transition inline-flex items-center justify-center shrink-0 whitespace-nowrap">
                                RESET
                            </a>
                        </div>
                    </form>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" data-bulk-toggle
                            class="h-9 px-3 bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center justify-center gap-1 whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            <span data-bulk-toggle-label>PILIH</span>
                        </button>

                        <form data-bulk-form action="{{ route('notifikasi.bulk-destroy') }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                            <div data-bulk-ids></div>
                            <button type="submit"
                                class="h-9 px-3 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                <span data-bulk-label>HAPUS (0)</span>
                            </button>
                        </form>

                        <a href="{{ route('notifikasi.create') }}" class="h-9 px-3.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center gap-1.5 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            BUAT PENGUMUMAN BARU
                        </a>
                    </div>
</div>

                {{-- TABEL --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-green-600 text-white">
                                <th class="px-2.5 py-2.5 text-center font-semibold w-10">No</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Tanggal &amp; Waktu</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Pengirim</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Penerima</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Judul &amp; Isi Pesan</th>
                                <th class="px-2.5 py-2.5 font-semibold text-center whitespace-nowrap">
                                    <x-col-filter label="Status" param="is_read" route="notifikasi.index" allLabel="Semua Status" width="w-40"
                                        :options="['1' => 'Sudah Dibaca', '0' => 'Belum Dibaca']" />
                                </th>
                                <th class="px-2.5 py-2.5 font-semibold text-center w-20 whitespace-nowrap">Aksi</th>
                                <th data-bulk-col class="hidden px-2 py-2.5 text-center w-9">
                                    <input type="checkbox" data-bulk-select-all title="Pilih Semua"
                                        class="w-4 h-4 rounded border-white/60 text-green-700 focus:ring-0 focus:ring-offset-0 cursor-pointer">
                                </th>
</tr>
</thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($notifikasis as $index => $notif)
                                <tr class="hover:bg-green-50 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">

                                    <td class="px-2.5 py-2 text-center text-gray-500 font-medium tabular-nums whitespace-nowrap">
                                        {{ $notifikasis->firstItem() + $index }}
</td>

                                    <td class="px-3 py-2 text-xs font-medium text-gray-600 tabular-nums whitespace-nowrap">
                                        {{ $notif->created_at->format('d/m/Y H:i') }}
</td>

                                    {{-- Pengirim + Role Sejajar --}}
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @if($notif->sender)
                                            <div class="inline-flex items-center gap-1.5">
                                                <span class="font-semibold text-gray-900 text-xs sm:text-sm">{{ $notif->sender->name }}</span>
                                                <span class="text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $notif->sender->role }}</span>
</div>
                                        @else
                                            <div class="inline-flex items-center gap-1.5">
                                                <span class="font-semibold text-gray-400 italic text-xs sm:text-sm">Sistem Auto</span>
                                                <span class="text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-gray-100 text-gray-500 border border-gray-200">SYSTEM</span>
</div>
                                        @endif
</td>

                                    {{-- Penerima + Role Sejajar --}}
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @if(is_null($notif->user_id))
                                            <span class="font-bold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded text-xs inline-block whitespace-nowrap">
                                                Semua User
</span>
                                        @else
                                            <div class="inline-flex items-center gap-1.5">
                                                <span class="font-semibold text-gray-900 text-xs sm:text-sm">{{ $notif->user->name ?? 'User Terhapus' }}</span>
                                                <span class="text-[10px] font-bold uppercase px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200">{{ $notif->user->role ?? '-' }}</span>
</div>
                                        @endif
</td>

                                    {{-- Judul & Isi Pesan 1 Baris --}}
                                    <td class="px-3 py-2 whitespace-nowrap max-w-[300px] truncate" title="{{ $notif->judul }} — {{ $notif->pesan }}">
                                        <span class="font-bold text-blue-800 text-xs sm:text-sm">{{ $notif->judul }}</span>
                                        <span class="text-gray-400 mx-1">·</span>
                                        <span class="text-xs text-gray-500 italic">{{ $notif->pesan }}</span>
</td>

                                    <td class="px-2.5 py-2 text-center whitespace-nowrap">
                                        @if($notif->is_read)
                                            <span class="inline-block text-green-700 font-bold bg-green-100 px-2 py-0.5 rounded border border-green-200 text-[10px] uppercase whitespace-nowrap">Sudah Dibaca</span>
                                        @else
                                            <span class="inline-block text-amber-700 font-bold bg-amber-100 px-2 py-0.5 rounded border border-amber-200 text-[10px] uppercase whitespace-nowrap">Belum Dibaca</span>
                                        @endif
</td>

                                    <td class="px-2.5 py-2 text-center whitespace-nowrap">
                                        <form action="{{ route('notifikasi.destroy', $notif->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus riwayat pengumuman ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 bg-red-50 text-red-600 px-2 py-1 rounded-lg border border-red-200 hover:bg-red-600 hover:text-white transition text-[10px] font-bold shadow-sm whitespace-nowrap">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                HAPUS
</button>
</form>
</td>
                                    <td data-bulk-col class="hidden px-2 py-2 text-center">
                                        <input type="checkbox" data-bulk-row value="{{ $notif->id }}" aria-label="Pilih pengumuman"
                                            class="w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500 cursor-pointer">
                                    </td>
</tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-gray-400">
                                        <div class="flex flex-col items-center gap-2">
<p class="font-medium">Belum ada riwayat pengumuman terkirim.</p>
</div>
</td>
</tr>
                            @endforelse
</tbody>
</table>
</div>

                {{-- FOOTER PAGINATION (Sistem Sliding Window) --}}
                <div class="px-4 py-2.5 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-2">
                    <p class="text-xs text-gray-500">
                        Menampilkan <span class="font-semibold text-gray-700">{{ $notifikasis->firstItem() ?? 0 }}</span> -
                        <span class="font-semibold text-gray-700">{{ $notifikasis->lastItem() ?? 0 }}</span>
                        dari <span class="font-semibold text-gray-700">{{ $notifikasis->total() }}</span> data
</p>

                    <div class="flex items-center gap-1">
                        {{-- Prev --}}
                        @if ($notifikasis->onFirstPage())
                            <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&laquo;</span>
                        @else
                            <a href="{{ $notifikasis->appends(request()->query())->previousPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&laquo;</a>
                        @endif

                        {{-- Logika Pembatasan Angka Halaman (Sliding Window) --}}
                        @php
                            $currentPage = $notifikasis->currentPage();
                            $lastPage = $notifikasis->lastPage();
                            $startPage = max($currentPage - 2, 1);
                            $endPage = min($currentPage + 2, $lastPage);
                        @endphp

                        @if ($startPage > 1)
                            <a href="{{ $notifikasis->appends(request()->query())->url(1) }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-green-50 hover:text-green-700 hover:border-green-300 transition">1</a>
                            @if ($startPage > 2)
                                <span class="px-3 py-1.5 text-xs text-gray-400">...</span>
                            @endif
                        @endif

                        @foreach ($notifikasis->appends(request()->query())->getUrlRange($startPage, $endPage) as $page => $url)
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
                            <a href="{{ $notifikasis->appends(request()->query())->url($lastPage) }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-green-50 hover:text-green-700 hover:border-green-300 transition">{{ $lastPage }}</a>
                        @endif

                        {{-- Next --}}
                        @if ($notifikasis->hasMorePages())
                            <a href="{{ $notifikasis->appends(request()->query())->nextPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&raquo;</a>
                        @else
                            <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&raquo;</span>
                        @endif
</div>
</div>

</div>
</div>
</div>
</x-app-layout>