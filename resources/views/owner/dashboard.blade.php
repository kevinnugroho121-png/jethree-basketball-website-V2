<x-app-layout>
    {{-- LOAD LIBRARY CHART.JS (Via CDN) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-0">
        <div class="w-full space-y-3">

            {{-- 1. WELCOME BAR RINGKAS --}}
            <div class="rounded-xl px-4 py-2.5 shadow-sm flex flex-wrap items-center justify-between gap-2 text-white"
                 style="background: linear-gradient(135deg, #047857 0%, #064E3B 100%);">
                <h3 class="text-sm sm:text-base font-bold tracking-tight">Selamat Datang, {{ auth()->user()->name }}</h3>
                <span class="text-xs font-medium text-emerald-100 whitespace-nowrap">Ringkasan Keuangan &amp; Operasional {{ $filter_tahun }}</span>
            </div>

            {{-- 2. CARDS STATISTIK UTAMA (1 BARIS PADAT, ANGKA 1 BARIS) --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                {{-- Card 1: Atlet (Aksen Biru) --}}
                <div class="bg-white p-3.5 rounded-xl shadow-sm border border-gray-100 border-t-4 flex items-center justify-between gap-3 transition hover:shadow-md" style="border-top-color: #3B82F6;">
                    <div class="min-w-0">
                        <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider truncate">Total Atlet Aktif</p>
                        <h4 class="text-xl sm:text-2xl font-extrabold text-gray-800 tabular-nums whitespace-nowrap mt-0.5">{{ $atlet_aktif }} <span class="text-xs font-medium text-gray-500">Orang</span></h4>
                    </div>
                    <div class="p-2.5 rounded-lg bg-blue-50 text-blue-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>

                {{-- Card 2: Pemasukan (Aksen Hijau) --}}
                <div class="bg-white p-3.5 rounded-xl shadow-sm border border-gray-100 border-t-4 flex items-center justify-between gap-3 transition hover:shadow-md" style="border-top-color: #10B981;">
                    <div class="min-w-0">
                        <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider truncate">Total Pemasukan</p>
                        <h4 class="text-xl sm:text-2xl font-extrabold text-gray-800 tabular-nums whitespace-nowrap mt-0.5">Rp {{ number_format($total_pemasukan, 0, ',', '.') }}</h4>
                    </div>
                    <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                {{-- Card 3: Tunggakan (Aksen Merah) --}}
                <div class="bg-white p-3.5 rounded-xl shadow-sm border border-gray-100 border-t-4 flex items-center justify-between gap-3 transition hover:shadow-md" style="border-top-color: #EF4444;">
                    <div class="min-w-0">
                        <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider truncate">Belum Lunas</p>
                        <h4 class="text-xl sm:text-2xl font-extrabold text-gray-800 tabular-nums whitespace-nowrap mt-0.5">Rp {{ number_format($tagihan_belum_lunas, 0, ',', '.') }}</h4>
                    </div>
                    <div class="p-2.5 rounded-lg bg-red-50 text-red-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                </div>
            </div>

            {{-- 3. AREA GRAFIK UTAMA --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">

                {{-- Grafik Kiri (Line Chart Pemasukan) --}}
                <div class="lg:col-span-8 bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div class="border-b border-gray-100 pb-2.5 mb-3 flex flex-wrap justify-between items-center gap-2">
                        <h4 class="font-bold text-gray-800 text-sm">Tren Pemasukan {{ $filter_tahun }}</h4>

                        <form action="{{ url()->current() }}" method="GET" class="flex gap-1.5 items-center">
                            <input type="month" name="periode" value="{{ $periode }}" required
                                   class="h-8 text-xs border border-gray-300 rounded-lg px-2.5 focus:ring-green-500 focus:border-green-500 text-gray-600 bg-white cursor-pointer tabular-nums">

                            <button type="submit" class="h-8 bg-gray-800 text-white px-3 rounded-lg text-xs font-semibold hover:bg-gray-700 transition">
                                Filter
                            </button>

                            @if(request()->has('periode'))
                                <a href="{{ url()->current() }}" class="h-8 bg-red-50 text-red-600 border border-red-200 px-3 rounded-lg text-xs font-semibold hover:bg-red-100 transition inline-flex items-center">
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    <div class="h-48 w-full">
                        <canvas id="incomeChart"></canvas>
                    </div>

                    {{-- Rincian Bawah Grafik --}}
                    <div class="mt-3 pt-3 border-t border-gray-100 grid grid-cols-3 gap-2 text-center">
                        <div class="bg-gray-50 rounded-lg py-2 px-2 border border-gray-100">
                            <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Sudah Bayar</p>
                            <p class="text-base sm:text-lg font-extrabold text-green-600 tabular-nums">{{ $sudah_bayar }} <span class="text-[10px] text-gray-400 font-normal">Atlet</span></p>
                        </div>
                        <div class="bg-gray-50 rounded-lg py-2 px-2 border border-gray-100">
                            <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Belum Bayar</p>
                            <p class="text-base sm:text-lg font-extrabold text-red-500 tabular-nums">{{ $belum_bayar }} <span class="text-[10px] text-gray-400 font-normal">Atlet</span></p>
                        </div>
                        <div class="bg-blue-50 rounded-lg py-2 px-2 border border-blue-100">
                            <p class="text-[10px] text-blue-600 font-bold uppercase tracking-wider">Total Aktif</p>
                            <p class="text-base sm:text-lg font-extrabold text-blue-700 tabular-nums">{{ $total_tagihan_bulan }} <span class="text-[10px] text-blue-400 font-normal">Atlet</span></p>
                        </div>
                    </div>
                </div>

                {{-- Grafik Kanan (Donut Chart Distribusi Kategori) --}}
                <div class="lg:col-span-4 bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col">
                    <div class="border-b border-gray-100 pb-2.5 mb-3">
                        <h4 class="font-bold text-gray-800 text-sm">Distribusi Kategori Atlet</h4>
                    </div>

                    <div class="flex-grow flex items-center justify-center relative h-52">
                        @if(empty($donut_data))
                            <div class="absolute inset-0 flex flex-col items-center justify-center z-10">
                                <p class="text-xs text-gray-400 font-medium text-center">Data atlet kosong</p>
                            </div>
                        @endif

                        <div class="h-full w-full relative z-20 {{ empty($donut_data) ? 'opacity-20' : '' }}">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>

                    <div class="mt-2 text-center text-[11px] font-semibold text-gray-500 bg-gray-50 py-1.5 rounded-lg border border-gray-100">
                        Berdasarkan Atlet Berstatus Aktif
                    </div>
                </div>
            </div>

            {{-- 4. GRAFIK KEAKTIFAN & BREAKDOWN PELATIH (SEJAJAR 2 KOLOM) --}}
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="border-b border-gray-100 pb-2.5 mb-3 flex flex-wrap justify-between items-center gap-2">
                    <div>
                        <h4 class="font-bold text-gray-800 text-sm">Tren Keaktifan Mengajar Pelatih</h4>
                        <p class="text-[11px] text-gray-400">Akumulasi frekuensi presensi sesi latihan per bulan</p>
                    </div>

                    <form action="{{ url()->current() }}" method="GET" class="flex items-center">
                        <input type="hidden" name="periode" value="{{ $periode }}">

                        <select name="pelatih_id" onchange="this.form.submit()"
                                class="h-8 text-xs border border-gray-300 rounded-lg pl-2.5 pr-7 focus:ring-green-500 focus:border-green-500 text-gray-600 bg-white cursor-pointer font-semibold shadow-sm">
                            <option value="">Semua Pelatih &amp; Takeover</option>
                            @foreach($list_pelatih as $p)
                                <option value="{{ $p->id }}" {{ request('pelatih_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                    <div class="lg:col-span-8 h-52 w-full">
                        <canvas id="coachAttendanceChart"></canvas>
                    </div>

                    <div class="lg:col-span-4 overflow-x-auto rounded-lg border border-gray-100">
                        <table class="w-full text-left text-xs sm:text-sm text-gray-600">
                            <thead class="bg-green-600 text-white font-semibold">
                                <tr>
                                    <th class="px-3 py-2 whitespace-nowrap">Nama Pelatih ({{ $periode }})</th>
                                    <th class="px-3 py-2 text-center whitespace-nowrap">Sesi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @forelse($coach_breakdown as $cb)
                                    <tr class="hover:bg-green-50 transition {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                                        <td class="px-3 py-2 font-semibold text-gray-800 whitespace-nowrap">{{ $cb->nama_lengkap }}</td>
                                        <td class="px-3 py-2 text-center font-bold text-amber-600 tabular-nums whitespace-nowrap">{{ $cb->total_mengajar }} Sesi</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-6 text-center text-gray-400 italic text-xs">
                                            Belum ada aktivitas mengajar pada periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- 5. RIWAYAT TRANSAKSI TERAKHIR (1 BARIS SEJAJAR) --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-4 py-2.5 border-b border-gray-100 bg-gray-50">
                    <h4 class="font-bold text-gray-800 text-sm">Transaksi Pembayaran Terbaru</h4>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-600">
                        <thead>
                            <tr class="bg-green-600 text-white">
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Nama Atlet</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Keterangan</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Tanggal Pelunasan</th>
                                <th class="px-3 py-2.5 font-semibold text-right whitespace-nowrap">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($riwayat_terbaru as $item)
                                <tr class="transition hover:bg-green-50 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                                    <td class="px-3 py-2 font-semibold text-gray-800 whitespace-nowrap">
                                        {{ $item->atlet->user->name ?? $item->atlet->nama_lengkap ?? 'Atlet (Terhapus)' }}
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        <span class="bg-gray-100 text-gray-700 px-2.5 py-0.5 rounded-md text-xs font-semibold border border-gray-200">
                                            {{ $item->jenis_tagihan ?? 'SPP ' . $item->bulan . ' ' . $item->tahun }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-xs font-medium text-gray-500 whitespace-nowrap tabular-nums">
                                        {{ $item->updated_at->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="px-3 py-2 text-right font-bold text-emerald-600 whitespace-nowrap tabular-nums">
                                        + Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                                        Belum ada data transaksi masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- SCRIPT RENDERING CHART --}}
    <script>
        // 1. CHART PEMASUKAN (LINE CHART)
        const ctxIncome = document.getElementById('incomeChart').getContext('2d');
        new Chart(ctxIncome, {
            type: 'line',
            data: {
                labels: JSON.parse('{!! json_encode($bulan_label) !!}'),
                datasets: [{
                    label: 'Pemasukan',
                    data: JSON.parse('{!! json_encode($income_data) !!}'),
                    borderColor: '#10B981', 
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 3,
                    tension: 0.4, 
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#10B981',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                return ' Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        suggestedMax: 1000000, 
                        grid: { borderDash: [4, 4], color: '#f1f5f9' },
                        ticks: {
                            stepSize: 200000,
                            color: '#94a3b8',
                            font: { size: 11 },
                            callback: function(value) {
                                if (value === 0) return 'Rp 0';
                                return 'Rp ' + (value / 1000) + 'k'; 
                            }
                        }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { color: '#94a3b8', font: { size: 11 } }
                    }
                }
            }
        });

        // 2. CHART DISTRIBUSI KATEGORI ATLET (DOUGHNUT CHART)
        let donutLabels = JSON.parse('{!! json_encode($donut_labels) !!}');
        let donutDataArr = JSON.parse('{!! json_encode($donut_data) !!}');
        
        // Palet warna yang akan me-loop menyesuaikan jumlah KU
        const palette = ['#3B82F6', '#10B981', '#F59E0B', '#8B5CF6', '#EC4899', '#06B6D4', '#EF4444'];
        let donutColors = donutDataArr.map((_, index) => palette[index % palette.length]);
        
        // Logika jika data kosong agar tidak blank putih
        if (donutDataArr.length === 0) {
            donutLabels = ['Kosong'];
            donutDataArr = [1];
            donutColors = ['#E2E8F0'];
        }

        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: donutLabels,
                datasets: [{
                    data: donutDataArr,
                    backgroundColor: donutColors, 
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: (donutDataArr[0] === 1 && donutColors[0] === '#E2E8F0') ? 0 : 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%', 
                plugins: {
                    legend: { 
                        display: (donutLabels[0] !== 'Kosong'),
                        position: 'bottom', 
                        labels: { usePointStyle: true, padding: 15, color: '#64748B', font: { size: 12 } } 
                    },
                    tooltip: {
                        enabled: (donutLabels[0] !== 'Kosong'),
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + context.parsed + ' Atlet';
                            }
                        }
                    }
                }
            }
        });

        // ==================== SUNTIKAN SCRIPT BARU: BAR CHART COACH ATTENDANCE (POIN 50) ====================
        const ctxCoach = document.getElementById('coachAttendanceChart').getContext('2d');
        new Chart(ctxCoach, {
            type: 'bar', 
            data: {
                labels: JSON.parse('{!! json_encode($bulan_label) !!}'),
                datasets: [{
                    label: 'Total Kehadiran Sesi',
                    data: JSON.parse('{!! json_encode($coach_attendance_data) !!}'),


                    backgroundColor: '#F59E0B', // Aksen Jingga Premium khas bola basket Jethree
                    borderRadius: 8, // Bikin ujung batang agak tumpul/rounded modern
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [4, 4], color: '#f1f5f9' },
                        ticks: {
                            color: '#94a3b8',
                            stepSize: 5 // Lompatan angka per baris presensi
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8' }
                    }
                }
            }
        });
</script>
</x-app-layout>