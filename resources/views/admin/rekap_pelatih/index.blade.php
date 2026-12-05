<x-app-layout>
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">

                {{-- TOOLBAR FILTER & AKSI PREVIEW --}}
                <div class="px-3 py-2.5 bg-gray-50 border-b border-gray-100 flex flex-wrap lg:flex-nowrap items-center justify-between gap-2">
                    <form action="{{ route('admin.rekap-pelatih') }}" method="GET" class="flex flex-wrap sm:flex-nowrap items-center gap-1.5">
                        <span class="text-xs font-bold text-gray-600 uppercase tracking-wide whitespace-nowrap">Periode:</span>

                        <select name="bulan" class="h-9 text-xs sm:text-sm border border-gray-300 rounded-lg pl-2.5 pr-7 bg-white shadow-sm focus:border-green-500 focus:ring-green-500 cursor-pointer shrink-0">
                            @foreach($namaBulan as $key => $nama)
                                <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>

                        <select name="tahun" class="h-9 text-xs sm:text-sm border border-gray-300 rounded-lg pl-2.5 pr-7 bg-white shadow-sm focus:border-green-500 focus:ring-green-500 cursor-pointer shrink-0">
                            @for($i = date('Y'); $i >= 2024; $i--)
                                <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>

                        <button type="submit" class="h-9 px-3.5 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center whitespace-nowrap shrink-0">
                            TAMPILKAN
                        </button>
                    </form>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <span class="hidden md:inline text-xs font-semibold text-gray-600 whitespace-nowrap">
                            Kinerja: <span class="text-green-700 font-bold">{{ $namaBulan[$bulan] }} {{ $tahun }}</span>
                        </span>

                        <button type="button"
                            onclick="openPdfPreview('{{ route('admin.rekap-pelatih.cetak-semua', ['bulan' => $bulan, 'tahun' => $tahun]) }}', 'Preview Rekap Kehadiran Pelatih — {{ $namaBulan[$bulan] }} {{ $tahun }}', 'Rekap-Kehadiran-Pelatih-{{ $namaBulan[$bulan] }}-{{ $tahun }}.pdf')"
                            class="h-9 px-3.5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold tracking-wide rounded-lg shadow-sm transition inline-flex items-center gap-1.5 whitespace-nowrap shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            PREVIEW PDF SEMUA
                        </button>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-green-600 text-white">
                                <th scope="col" class="px-2.5 py-2.5 text-center font-semibold w-10">No</th>
                                <th scope="col" class="px-3 py-2.5 font-semibold whitespace-nowrap">Nama Pelatih</th>
                                <th scope="col" class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Total Jadwal</th>
                                <th scope="col" class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Hadir (Ngabsen)</th>
                                <th scope="col" class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Hangus (Alpa)</th>
                                <th scope="col" class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Belum Mulai</th>
                                <th scope="col" class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Tingkat Kinerja</th>
                                <th scope="col" class="px-2.5 py-2.5 text-center font-semibold w-28 whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($rekapData as $index => $data)
                                <tr class="hover:bg-green-50 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                                    <td class="px-2.5 py-2.5 whitespace-nowrap text-center text-sm text-gray-500 font-medium tabular-nums">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-3 py-2.5 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900">{{ $data['nama'] }}</div>
                                    </td>
                                    <td class="px-2.5 py-2.5 whitespace-nowrap text-center text-sm font-semibold text-gray-900 tabular-nums">
                                        {{ $data['total_jadwal'] }}
                                    </td>
                                    <td class="px-2.5 py-2.5 whitespace-nowrap text-center">
                                        <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 tabular-nums">
                                            {{ $data['hadir'] }}
                                        </span>
                                    </td>
                                    <td class="px-2.5 py-2.5 whitespace-nowrap text-center">
                                        <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 tabular-nums">
                                            {{ $data['hangus'] }}
                                        </span>
                                    </td>
                                    <td class="px-2.5 py-2.5 whitespace-nowrap text-center">
                                        <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800 tabular-nums">
                                            {{ $data['belum_mulai'] }}
                                        </span>
                                    </td>
                                    <td class="px-2.5 py-2.5 whitespace-nowrap text-center tabular-nums">
                                        @if($data['persentase'] >= 80)
                                            <span class="text-sm sm:text-base font-bold text-green-600">{{ $data['persentase'] }}%</span>
                                        @elseif($data['persentase'] >= 50)
                                            <span class="text-sm sm:text-base font-bold text-yellow-500">{{ $data['persentase'] }}%</span>
                                        @else
                                            <span class="text-sm sm:text-base font-bold text-red-600">{{ $data['persentase'] }}%</span>
                                        @endif
                                    </td>
                                    
                                    {{-- Tombol Preview PDF per Pelatih (Tanpa tab baru) --}}
                                    <td class="px-2.5 py-2.5 whitespace-nowrap text-center">
                                        <button type="button"
                                            onclick="openPdfPreview('{{ route('admin.rekap-pelatih.cetak-pelatih', ['id' => $data['id'], 'bulan' => $bulan, 'tahun' => $tahun]) }}', 'Preview Rekap Kinerja — {{ addslashes($data['nama']) }}', 'Rekap-Kinerja-{{ addslashes($data['nama']) }}-{{ $namaBulan[$bulan] }}-{{ $tahun }}.pdf')"
                                            class="inline-flex items-center px-2.5 py-1 bg-blue-50 border border-blue-200 text-blue-700 hover:bg-blue-600 hover:text-white rounded-lg text-xs font-semibold transition-colors duration-150 whitespace-nowrap">
                                            Preview PDF
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-gray-500 font-medium">
                                        Belum ada data pelatih untuk bulan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>