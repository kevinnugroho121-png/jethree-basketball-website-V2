<x-app-layout>
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white shadow-md rounded-xl overflow-hidden">

                {{-- Info Bar Ringkas --}}
                <div class="bg-blue-50/80 border-b border-blue-100 px-3 py-2 flex items-center justify-between gap-2">
                    <p class="text-xs sm:text-sm text-blue-800">
                        📋 Silakan pilih jadwal latihan di bawah ini untuk mulai mengisi <strong>Absensi &amp; Nilai</strong> atlet.
                    </p>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-green-600 text-white">
                                <th class="px-2.5 py-2.5 text-center font-semibold w-10">No</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Tanggal</th>
                                <th class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Jam</th>
                                <th class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Kategori</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Materi</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Lokasi</th>
                                <th class="px-2.5 py-2.5 text-center font-semibold w-28 whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($jadwals as $index => $jadwal)
                                    @php
                                        $warnaKU = match($jadwal->kategori) {
                                            'KU-10' => ['bg' => 'bg-red-100', 'text' => 'text-red-700'],
                                            'KU-12' => ['bg' => 'bg-green-100', 'text' => 'text-green-700'],
                                            'KU-14' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
                                            'KU-16' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'],
                                            'KU-18' => ['bg' => 'bg-sky-100', 'text' => 'text-sky-700'],
                                            default  => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700'],
                                        };
                                        $route = (Auth::user()->role == 'pelatih')
                                            ? route('pelatih.absensi.create', $jadwal->id)
                                            : route('absensi.create', $jadwal->id);
                                    @endphp
                                    <tr class="hover:bg-green-50 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">

                                        <td class="px-2.5 py-2.5 text-center text-sm text-gray-500 font-medium tabular-nums">
                                            {{ ($jadwals->firstItem() ?? 1) + $index }}
                                        </td>

                                        <td class="px-3 py-2.5 text-sm font-semibold text-gray-900 whitespace-nowrap tabular-nums">
                                            {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('D, d M Y') }}
                                        </td>

                                        <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                            <span class="inline-block text-xs text-blue-700 font-semibold bg-blue-50 px-2 py-0.5 rounded border border-blue-100 tabular-nums">
                                                {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                                            </span>
                                        </td>

                                        <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                            <span class="inline-block {{ $warnaKU['bg'] }} {{ $warnaKU['text'] }} text-xs font-semibold px-2 py-1 rounded whitespace-nowrap">
                                                {{ $jadwal->kategori }}
                                            </span>
                                        </td>

                                        <td class="px-3 py-2.5 text-sm text-gray-700 whitespace-nowrap max-w-[220px] truncate" title="{{ $jadwal->materi ?? '-' }}">
                                            {{ $jadwal->materi ?? '-' }}
                                        </td>

                                        <td class="px-3 py-2.5 text-sm text-gray-600 whitespace-nowrap max-w-[220px] truncate" title="{{ $jadwal->lokasi }}">
                                            {{ $jadwal->lokasi }}
                                        </td>

                                        <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                            <a href="{{ $route }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-bold rounded-lg transition shadow-sm whitespace-nowrap">
                                                INPUT ABSEN
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                            <div class="flex flex-col items-center gap-2">
                                                <span class="text-4xl">📭</span>
                                                <p class="font-medium">Belum ada jadwal latihan.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="px-4 py-3 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <p class="text-xs text-gray-500">
                            Menampilkan <span class="font-semibold text-gray-700">{{ $jadwals->firstItem() ?? 0 }}</span> -
                            <span class="font-semibold text-gray-700">{{ $jadwals->lastItem() ?? 0 }}</span>
                            dari <span class="font-semibold text-gray-700">{{ $jadwals->total() }}</span> data
                        </p>

                        <div class="flex items-center gap-1">
                            @if ($jadwals->onFirstPage())
                                <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&laquo;</span>
                            @else
                                <a href="{{ $jadwals->previousPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&laquo;</a>
                            @endif

                            {{-- Nomor Halaman (Otomatis Titik-Titik) --}}
                            @php
                                $currentPage = $jadwals->currentPage();
                                $lastPage = $jadwals->lastPage();
                            @endphp

                            @for ($page = 1; $page <= $lastPage; $page++)
                                @if ($page == 1 || $page == $lastPage || abs($page - $currentPage) <= 1)
                                    @if ($page == $currentPage)
                                        <span class="px-3 py-1.5 text-xs text-white bg-green-600 border border-green-600 rounded-lg font-bold shadow-sm">{{ $page }}</span>
                                    @else
                                        <a href="{{ $jadwals->url($page) }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-green-50 hover:text-green-700 hover:border-green-300 transition">{{ $page }}</a>
                                    @endif
                                @elseif ($page == 2 && $currentPage > 3)
                                    <span class="px-3 py-1.5 text-xs text-gray-400 bg-white border border-gray-200 rounded-lg">...</span>
                                @elseif ($page == $lastPage - 1 && $currentPage < $lastPage - 2)
                                    <span class="px-3 py-1.5 text-xs text-gray-400 bg-white border border-gray-200 rounded-lg">...</span>
                                @endif
                            @endfor

                            @if ($jadwals->hasMorePages())
                                <a href="{{ $jadwals->nextPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&raquo;</a>
                            @else
                                <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&raquo;</span>
                            @endif
                        </div>
                    </div>
            </div>
        </div>
    </div>
</x-app-layout>