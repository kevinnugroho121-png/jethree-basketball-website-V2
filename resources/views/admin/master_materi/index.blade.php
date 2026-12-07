<x-app-layout>
    <div class="py-0">
        <div class="w-full">

            {{-- Notifikasi Sukses --}}
            @if(session('success'))
                <div class="mb-3 bg-green-100 border-l-4 border-green-500 text-green-700 p-3 text-sm rounded shadow-sm flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-green-700 font-bold px-2 hover:text-green-900">×</button>
</div>
            @endif

            <div class="bg-white shadow-md rounded-xl overflow-hidden" data-bulk-table data-bulk-confirm="Yakin ingin menghapus {count} data silabus terpilih?">
                <div class="px-3 py-2.5 border-b border-gray-100 bg-gray-50 flex flex-wrap lg:flex-nowrap items-center justify-between gap-1.5">
                    <form method="GET" action="{{ route('master-materi.index') }}" class="flex flex-wrap items-center gap-1.5 flex-1 min-w-0">
                        @if(request('kategori'))
                            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                        @endif
                        @if(request('gender'))
                            <input type="hidden" name="gender" value="{{ request('gender') }}">
                        @endif
                        <div class="flex items-center flex-1 min-w-[200px] max-w-md h-9 rounded-lg border border-gray-300 bg-white shadow-sm overflow-hidden focus-within:border-green-500 focus-within:ring-1 focus-within:ring-green-500">
                            <input type="text" name="search" value="{{ request('search') }}"
                                class="flex-1 min-w-[100px] h-full border-0 focus:ring-0 text-xs sm:text-sm px-2.5 placeholder-gray-400"
                                placeholder="Cari Judul Materi...">
                            <button type="submit" title="Cari" aria-label="Cari"
                                class="h-full px-2.5 bg-gray-800 hover:bg-gray-900 text-white transition inline-flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                            <a href="{{ route('master-materi.index') }}" title="Reset Filter"
                                class="h-full px-2.5 bg-red-50 hover:bg-red-100 text-red-600 border-l border-gray-200 text-xs font-semibold tracking-wide transition inline-flex items-center justify-center shrink-0 whitespace-nowrap">
                                RESET
                            </a>
                        </div>
                    </form>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <a href="{{ route('master-materi.create') }}" class="h-9 px-3.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center gap-1 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            TAMBAH SILABUS
                        </a>

                        <form data-bulk-form action="{{ route('master-materi.bulk-destroy') }}" method="POST" class="hidden">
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
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-green-600 text-white">
                                <th class="px-2.5 py-2.5 text-center font-semibold w-10">No</th>
                                <th class="px-3 py-2.5 text-center font-semibold w-28 whitespace-nowrap">
                                    <x-col-filter label="Kategori" param="kategori" route="master-materi.index" allLabel="Semua Kategori" width="w-36"
                                        :options="['KU-10' => 'KU-10', 'KU-12' => 'KU-12', 'KU-14' => 'KU-14', 'KU-16' => 'KU-16', 'KU-18' => 'KU-18']" />
                                </th>
                                <th class="px-3 py-2.5 text-center font-semibold w-24 whitespace-nowrap">
                                    <x-col-filter label="Gender" param="gender" route="master-materi.index" allLabel="Semua Gender" width="w-36"
                                        :options="['Putra' => 'Putra', 'Putri' => 'Putri', 'Umum' => 'Umum']" />
                                </th>
                                <th class="px-3 py-2.5 text-center font-semibold w-40 whitespace-nowrap">Bulan / Pertemuan</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Judul Materi Latihan</th>
                                <th class="px-3 py-2.5 text-center font-semibold w-36 whitespace-nowrap">Aksi</th>
                                <th data-bulk-col class="hidden px-2 py-2.5 text-center w-9">
                                    <input type="checkbox" data-bulk-select-all title="Pilih Semua"
                                        class="w-4 h-4 rounded border-white/60 text-green-700 focus:ring-0 focus:ring-offset-0 cursor-pointer">
                                </th>
</tr>
</thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($materis as $materi)
                                <tr class="hover:bg-green-50 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                                    <td class="px-3 py-2.5 text-center text-sm text-gray-500 font-medium tabular-nums">{{ $materis->firstItem() + $loop->index }}</td>
                                    
                                    
                                    
                                    <td class="px-3 py-2 text-center">
                                        @php
                                            $warna = match($materi->kategori) {
                                                'KU-10' => ['bg' => 'bg-sky-100 border border-sky-200', 'text' => 'text-sky-800'],
                                                'KU-12' => ['bg' => 'bg-emerald-100 border border-emerald-200', 'text' => 'text-emerald-800'],
                                                'KU-14' => ['bg' => 'bg-indigo-100 border border-indigo-200', 'text' => 'text-indigo-800'],
                                                'KU-16' => ['bg' => 'bg-amber-100 border border-amber-200', 'text' => 'text-amber-800'],
                                                'KU-18' => ['bg' => 'bg-purple-100 border border-purple-200', 'text' => 'text-purple-800'],
                                                default  => ['bg' => 'bg-gray-100 border border-gray-200', 'text' => 'text-gray-700'],
                                            };
                                        @endphp
                                        <span class="inline-block {{ $warna['bg'] }} {{ $warna['text'] }} text-xs font-semibold px-2 py-0.5 rounded whitespace-nowrap">
                                            {{ $materi->kategori }}
</span>
</td>
                                    <td class="px-3 py-2 text-center whitespace-nowrap">
                                        @if($materi->gender === 'Putra')
                                            <span class="inline-block bg-blue-100 border border-blue-200 text-blue-800 text-xs font-semibold px-2 py-0.5 rounded">Putra</span>
                                        @elseif($materi->gender === 'Putri')
                                            <span class="inline-block bg-pink-100 border border-pink-200 text-pink-800 text-xs font-semibold px-2 py-0.5 rounded">Putri</span>
                                        @else
                                            <span class="inline-block bg-gray-100 border border-gray-200 text-gray-600 text-xs font-medium px-2 py-0.5 rounded">Umum</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-center font-semibold tabular-nums {{ $warna['text'] }} whitespace-nowrap">
                                        @if($materi->bulan)
                                            <span class="text-xs text-gray-500 font-medium mr-1">{{ \Carbon\Carbon::createFromFormat('Y-m', $materi->bulan)->translatedFormat('M Y') }}</span>
                                        @endif
                                        Ke-{{ $materi->pertemuan_ke }}
                                    </td>
                                                                        
                                    
                                    <td class="px-3 py-2 text-gray-800 whitespace-nowrap max-w-[360px] truncate" title="{{ $materi->judul_materi }}">{{ $materi->judul_materi }}</td>
                                    <td class="px-3 py-2 text-center whitespace-nowrap">
                                        <div class="flex justify-center gap-1.5">
                                            <a href="{{ route('master-materi.edit', $materi->id) }}" 
                                            style="background-color: #EAB308; color: white;"
                                            class="font-medium rounded-lg text-xs px-3 py-1 transition shadow-sm">
                                            Edit
</a>
                                            <form action="{{ route('master-materi.destroy', $materi->id) }}" method="POST" 
                                                  onsubmit="return confirm('Yakin ingin menghapus materi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center gap-1 text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-xs px-3 py-1 transition shadow-sm">
                                                        Hapus
</button>
</form>
</div>
</td>
                                    <td data-bulk-col class="hidden px-2 py-2 text-center">
                                        <input type="checkbox" data-bulk-row value="{{ $materi->id }}" aria-label="Pilih {{ $materi->judul_materi }}"
                                            class="w-4 h-4 rounded border-gray-300 text-green-600 focus:ring-green-500 cursor-pointer">
                                    </td>
</tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                        <div class="flex flex-col items-center gap-2">
<span>Belum ada data silabus materi.</span>
                                            <a href="{{ route('master-materi.create') }}" class="text-blue-500 hover:underline text-sm">+ Tambah Silabus sekarang</a>
</div>
</td>
</tr>
                            @endforelse
</tbody>
</table>
</div>

                {{-- Footer Pagination --}}
                <div class="px-5 py-3 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs text-gray-500">
                        Menampilkan <span class="font-semibold text-gray-700">{{ $materis->firstItem() }}</span> - 
                        <span class="font-semibold text-gray-700">{{ $materis->lastItem() }}</span> 
                        dari <span class="font-semibold text-gray-700">{{ $materis->total() }}</span> data
</p>

                    {{-- Custom Pagination --}}
                    <div class="flex items-center gap-1">
                        {{-- Tombol Prev --}}
                        @if ($materis->onFirstPage())
                            <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&laquo;</span>
                        @else
                            <a href="{{ $materis->previousPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&laquo;</a>
                        @endif

                        {{-- Nomor Halaman (Otomatis Titik-Titik) --}}
                        @php
                            $currentPage = $materis->currentPage();
                            $lastPage = $materis->lastPage();
                        @endphp

                        @for ($page = 1; $page <= $lastPage; $page++)
                            {{-- Tampilkan angka halaman awal, akhir, dan 1 angka di kiri-kanan halaman aktif --}}
                            @if ($page == 1 || $page == $lastPage || abs($page - $currentPage) <= 1)
                                @if ($page == $currentPage)
                                    <span class="px-3 py-1.5 text-xs text-white bg-green-600 border border-green-600 rounded-lg font-bold shadow-sm">{{ $page }}</span>
                                @else
                                    <a href="{{ $materis->url($page) }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-green-50 hover:text-green-700 hover:border-green-300 transition">{{ $page }}</a>
                                @endif
                            
                            {{-- Tampilkan titik-titik di awal --}}
                            @elseif ($page == 2 && $currentPage > 3)
                                <span class="px-3 py-1.5 text-xs text-gray-400 bg-white border border-gray-200 rounded-lg">...</span>
                            
                            {{-- Tampilkan titik-titik di akhir --}}
                            @elseif ($page == $lastPage - 1 && $currentPage < $lastPage - 2)
                                <span class="px-3 py-1.5 text-xs text-gray-400 bg-white border border-gray-200 rounded-lg">...</span>
                            @endif
                        @endfor

                        {{-- Tombol Next --}}
                        @if ($materis->hasMorePages())
                            <a href="{{ $materis->nextPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&raquo;</a>
                        @else
                            <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&raquo;</span>
                        @endif
</div>
</div>

</div>
</div>
</div>
</x-app-layout>