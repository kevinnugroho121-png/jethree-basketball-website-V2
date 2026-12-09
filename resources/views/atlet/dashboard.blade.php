<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Atlet') }}
</h2>
</x-slot>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- WRAPPER --}}
    <div class="py-0 w-full">
        
        {{-- JIKA ERROR (BELUM TERHUBUNG DATA ATLET) --}}
        @if(isset($error))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p class="font-bold">Perhatian!</p>
                <p>{{ $error }}</p>
</div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">

            {{-- === BAGIAN KIRI (8 Kolom) === --}}
            <div class="lg:col-span-8 flex flex-col gap-4">
                
                {{-- 1. HEADER CARD (RINGKAS & PADAT) --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-bold text-gray-800">Halo, {{ Auth::user()->name }}!</h3>
                            <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 text-[11px] font-bold rounded-full border border-blue-100">
                                {{ $atlet->kategori_hitung ?? '-' }}
                            </span>
                            <span class="px-2.5 py-0.5 bg-purple-50 text-purple-700 text-[11px] font-bold rounded-full border border-purple-100">
                                {{ $atlet->posisi ?? '-' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $atlet->nama_lengkap ?? 'Profil atlet belum terhubung' }} · Selamat datang di dashboard.</p>
                        @if(isset($portalAtlets) && $portalAtlets->count() > 1)
                            <form method="POST" action="{{ route('atlet.pilih-anak') }}" class="mt-2">
                                @csrf
                                <label for="dashboard-atlet" class="sr-only">Pilih anak</label>
                                <select id="dashboard-atlet" name="atlet_id" onchange="this.form.submit()" class="h-8 rounded-lg border-gray-200 text-xs focus:border-green-500 focus:ring-green-500">
                                    @foreach($portalAtlets as $anak)<option value="{{ $anak->id }}" @selected(($atlet->id ?? null) == $anak->id)>{{ $anak->nama_lengkap }}</option>@endforeach
                                </select>
                            </form>
                        @endif
                    </div>
                    
                    {{-- TOMBOL CETAK LAPORAN (HANYA TAMPIL JIKA AKTIF) --}}
                    @if(!($portalLocked ?? true) && $atlet)
                        <div class="shrink-0">
                            <button type="button"
                                onclick="openPdfPreview('{{ route('atlet.cetak_rapor') }}', 'Preview Rapor & Portfolio Atlet', 'Rapor-{{ addslashes(Auth::user()->name) }}.pdf')"
                                class="inline-flex items-center px-3.5 py-2 bg-gray-800 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:bg-gray-700 transition shadow-sm gap-1.5 whitespace-nowrap">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                CETAK LAPORAN
                            </button>
                        </div>
                    @endif
                </div>

                {{-- ========================================================= --}}
                {{-- LOGIKA GEMBOK: JIKA PENDING TAMPILKAN ALERT, JIKA AKTIF TAMPILKAN FITUR --}}
                {{-- ========================================================= --}}
                @if(($portalLocked ?? true) || !$atlet)
                    
                    {{-- TAMPILAN TERKUNCI --}}
                    <div class="bg-red-50 border-2 border-red-200 rounded-xl p-8 text-center shadow-sm">
                        <div class="text-6xl mb-4"></div>
                        <h2 class="text-2xl font-extrabold text-red-800 mb-2">Akses Terkunci!</h2>
                        <p class="text-red-600 mb-6 font-medium">
                            Maaf, fitur Jadwal Latihan, Grafik Performa, dan Evaluasi Coach belum bisa diakses.<br>
                            Silakan selesaikan <b class="underline">Tagihan Pendaftaran & SPP</b> Anda terlebih dahulu.
</p>
</div>

                @else

                    {{-- 2. STATISTIK ABSENSI --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="bg-white py-2.5 px-3 rounded-xl shadow-sm border border-gray-100 text-center">
                            <div class="text-xl font-bold text-green-600 tabular-nums">{{ $hadir ?? 0 }}</div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Hadir</div>
                        </div>
                        <div class="bg-white py-2.5 px-3 rounded-xl shadow-sm border border-gray-100 text-center">
                            <div class="text-xl font-bold text-blue-600 tabular-nums">{{ $izin ?? 0 }}</div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Izin</div>
                        </div>
                        <div class="bg-white py-2.5 px-3 rounded-xl shadow-sm border border-gray-100 text-center">
                            <div class="text-xl font-bold text-yellow-600 tabular-nums">{{ $sakit ?? 0 }}</div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Sakit</div>
                        </div>
                        <div class="bg-white py-2.5 px-3 rounded-xl shadow-sm border border-gray-100 text-center">
                            <div class="text-xl font-bold text-red-600 tabular-nums">{{ $alpha ?? 0 }}</div>
                            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Alpha</div>
                        </div>
                    </div>

                    {{-- 3. GRAFIK PERKEMBANGAN (DESAIN TETAP) --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-bold text-sm text-gray-800">Tren Performa Latihan</h4>
                            <div class="flex gap-3 text-xs">
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span> Avg Skill</span>
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-yellow-500"></span> IQ & Mental</span>
                            </div>
                        </div>
                        <div class="relative h-60 w-full">
                            @if(isset($chart_labels) && count($chart_labels) > 0)
                                <canvas id="raporChart"></canvas>
                            @else
                                <div class="h-full flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-100 rounded-lg bg-gray-50">
                                    <span class="text-sm">Belum ada data latihan untuk ditampilkan grafik.</span>
</div>
                            @endif
</div>
</div>

                    {{-- 4. RIWAYAT LATIHAN & EVALUASI HARIAN --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-bold text-sm text-gray-800">Riwayat Latihan &amp; Evaluasi Coach</h4>
                        </div>
                        
                        <div class="overflow-x-auto border rounded-lg">
                            <table class="w-full text-sm text-left text-gray-600">
                                <thead class="text-xs text-white uppercase bg-gray-800">
                                    <tr>
                                        <th class="px-3 py-2.5">Tanggal</th>
                                        <th class="px-3 py-2.5 text-center">Absen</th>
                                        <th class="px-2 py-2.5 text-center bg-indigo-900 w-14 text-[10px] text-white">Dribble</th>
                                        <th class="px-2 py-2.5 text-center bg-indigo-800 w-14 text-[10px] text-white">Pass</th>
                                        <th class="px-2 py-2.5 text-center bg-indigo-900 w-14 text-[10px] text-white">Shoot</th>
                                        <th class="px-2 py-2.5 text-center bg-yellow-600 text-black w-14 font-bold text-[10px]">IQ</th>
                                        <th class="px-3 py-2.5 min-w-[180px]">Catatan Coach</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($riwayat_latihan) && count($riwayat_latihan) > 0)
                                        @foreach($riwayat_latihan as $row)
                                            <tr class="bg-white border-b hover:bg-gray-50 transition">
                                                <td class="px-3 py-2.5 font-medium text-gray-900 whitespace-nowrap text-xs">
                                                    {{ $row->jadwal ? \Carbon\Carbon::parse($row->jadwal->tanggal)->translatedFormat('d M Y') : $row->created_at->format('d M Y') }}
                                                    <div class="text-[10px] text-gray-500">
                                                        {{ $row->jadwal ? substr($row->jadwal->jam_mulai, 0, 5) : '-' }} WIB
                                                    </div>
                                                </td>
                                                <td class="px-3 py-2.5 text-center">
                                                    @if($row->status == 'H') <span class="bg-green-100 text-green-800 text-[10px] font-bold px-2 py-0.5 rounded">H</span>
                                                    @elseif($row->status == 'S') <span class="bg-yellow-100 text-yellow-800 text-[10px] font-bold px-2 py-0.5 rounded">S</span>
                                                    @elseif($row->status == 'I') <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded">I</span>
                                                    @else <span class="bg-red-100 text-red-800 text-[10px] font-bold px-2 py-0.5 rounded">A</span>
                                                    @endif
                                                </td>
                                                <td class="px-2 py-2.5 text-center font-bold text-gray-700 bg-indigo-50 border-r border-white text-xs">{{ $row->nilai_dribble ?? '-' }}</td>
                                                <td class="px-2 py-2.5 text-center font-bold text-gray-700 bg-indigo-50 border-r border-white text-xs">{{ $row->nilai_pass ?? '-' }}</td>
                                                <td class="px-2 py-2.5 text-center font-bold text-gray-700 bg-indigo-50 border-r border-white text-xs">{{ $row->nilai_shoot ?? '-' }}</td>
                                                <td class="px-2 py-2.5 text-center font-bold text-gray-900 bg-yellow-50 text-xs">{{ $row->nilai_iq ?? '-' }}</td>
                                                <td class="px-3 py-2.5 italic text-gray-600 text-xs">{{ $row->catatan ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" class="px-6 py-8 text-center text-gray-500 text-sm">
                                                Belum ada riwayat latihan yang tercatat.
</td>
</tr>
                                    @endif
</tbody>
</table>
</div>
</div>
                
                @endif
                {{-- END LOGIKA GEMBOK --}}

</div> 


            {{-- === BAGIAN KANAN (4 Kolom - RINGKAS & HEMAT RUANG) === --}}
            <div class="lg:col-span-4 flex flex-col gap-4">
                
                {{-- 1. STATUS TAGIHAN SPP --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                    <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2.5">Status Keuangan</h4>
                    
                    @if(isset($tagihan_pending) && $tagihan_pending > 0)
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 shrink-0 bg-red-100 text-red-600 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-800 leading-tight">Tunggakan</h2>
                                <p class="text-xs text-red-600 font-medium">{{ $tagihan_pending }} bulan belum lunas</p>
                            </div>
                        </div>
                        <a href="{{ route('atlet.tagihan.index') }}" class="block w-full text-center bg-red-600 text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-red-700 transition">
                            Bayar Sekarang
                        </a>
                    @else
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 shrink-0 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-800 leading-tight">Lunas</h2>
                                <p class="text-xs text-green-600 font-medium">Administrasi aman!</p>
                            </div>
                        </div>
                        <button type="button" class="w-full bg-gray-100 text-gray-400 text-xs font-bold px-4 py-2 rounded-lg cursor-not-allowed">
                            Tidak Ada Tagihan
                        </button>
                    @endif
                </div>

                {{-- 2. STATUS MATERI LATIHAN --}}
                @if(Auth::user()->atlet && Auth::user()->atlet->status != 'Pending')
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                        <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2.5">Status Silabus Materi</h4>
                        
                        @if(isset($materiTertinggal) && $materiTertinggal > 0)
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 shrink-0 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-800 leading-tight">Tertinggal</h2>
                                    <p class="text-xs text-orange-600 font-medium">Melewatkan <strong>{{ $materiTertinggal }} materi</strong></p>
                                </div>
                            </div>
                            <div class="text-[11px] text-gray-500 bg-gray-50 px-2.5 py-1.5 rounded-lg border border-gray-100">
                                Fokus kejar ketertinggalan saat sesi latihan ya!
                            </div>
                        @else
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 shrink-0 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-800 leading-tight">Sejajar</h2>
                                    <p class="text-xs text-green-600 font-medium">Materi kamu sejajar dengan tim.</p>
                                </div>
                            </div>
                            <div class="text-[11px] text-gray-500 bg-gray-50 px-2.5 py-1.5 rounded-lg border border-gray-100">
                                Pertahankan semangat latihanmu!
                            </div>
                        @endif
                    </div>
                @endif

                {{-- 3. PENGUMUMAN --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">
                    <div class="px-4 py-2.5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 rounded-t-xl">
                        <h5 class="font-bold text-xs uppercase tracking-wider text-gray-700">Pengumuman</h5>
                        <a href="{{ route('notifikasi.index.user') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    <div class="p-3.5 space-y-2.5">
                        @if(isset($notifikasis) && $notifikasis->count() > 0)
                            @foreach($notifikasis as $info)
                                <div class="pb-2.5 border-b border-gray-100 last:border-0 last:pb-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-bold text-gray-800 line-clamp-1">{{ $info->judul }}</p>
                                        <span class="text-[10px] text-gray-400 shrink-0">{{ $info->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-[11px] text-gray-500 mt-0.5 line-clamp-2">{{ Str::limit($info->pesan ?? $info->isi ?? '', 70) }}</p>
                                </div>
                            @endforeach
                        @else
                            <div class="py-6 text-center text-gray-400 text-xs">
                                Tidak ada info baru.
                            </div>
                        @endif
                    </div>
                </div>

</div>
</div> 
</div>

    {{-- SCRIPT CHART JS (HANYA DIRENDER JIKA BUKAN PENDING) --}}
    @if(Auth::user()->atlet && Auth::user()->atlet->status != 'Pending')
        @if(isset($chart_labels) && count($chart_labels) > 0)
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const ctx = document.getElementById('raporChart');
                    if(ctx) {
                        new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: @json($chart_labels),
                                datasets: [
                                    {
                                        label: 'Rata-rata Skill',
                                        data: @json($data_teknik),
                                        borderColor: '#3b82f6', // Biru
                                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                        borderWidth: 3,
                                        tension: 0.4,
                                        pointRadius: 4,
                                        pointBackgroundColor: '#fff',
                                        pointBorderColor: '#3b82f6',
                                        pointBorderWidth: 2
                                    },
                                    {
                                        label: 'IQ & Mental',
                                        data: @json($data_iq), // Menggunakan Data IQ (bukan fisik lagi)
                                        borderColor: '#eab308', // Kuning Emas
                                        backgroundColor: 'rgba(234, 179, 8, 0.1)',
                                        borderWidth: 3,
                                        tension: 0.4,
                                        pointRadius: 4,
                                        pointBackgroundColor: '#fff',
                                        pointBorderColor: '#eab308',
                                        pointBorderWidth: 2
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false }, // Legend custom di HTML
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                return context.dataset.label + ': ' + context.parsed.y;
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    y: { beginAtZero: true, max: 100, grid: { color: '#f3f4f6' }, ticks: { stepSize: 20 } },
                                    x: { grid: { display: false } }
                                }
                            }
                        });
                    }
                });
</script>
        @endif
    @endif
</x-app-layout>
