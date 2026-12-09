<x-app-layout>
    <div class="py-0">
        <div class="w-full space-y-3">

            {{-- BARIS 1: 6 KARTU STATISTIK UTAMA (1 BARIS PADAT DI DESKTOP) --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3">

                {{-- Card 1: Total Atlet (Aktif) --}}
                <div class="bg-white rounded-xl p-3.5 border border-gray-100 shadow-sm flex items-center justify-between gap-2 transition hover:shadow-md">
                    <div class="min-w-0">
                        <div class="text-[11px] font-semibold text-gray-400 tracking-wide uppercase truncate">Total Atlet Aktif</div>
                        <div class="text-lg sm:text-xl font-bold text-gray-900 tabular-nums mt-0.5">{{ $totalAtlet }} <span class="text-xs font-medium text-gray-500">Orang</span></div>
</div>
                    <div class="p-2.5 bg-blue-50 rounded-lg text-blue-500 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
</div>
</div>

                {{-- Card 2: Atlet Kurang Aktif --}}
                <div class="bg-white rounded-xl p-3.5 border border-gray-100 shadow-sm flex items-center justify-between gap-2 transition hover:shadow-md" title="Jumlah atlet dengan status selain Aktif (Non-Aktif / Cuti)">
                    <div class="min-w-0">
                        <div class="text-[11px] font-semibold text-gray-400 tracking-wide uppercase truncate">Atlet Non-Aktif</div>
                        <div class="text-lg sm:text-xl font-bold text-gray-900 tabular-nums mt-0.5">{{ $atletKurangAktif }} <span class="text-xs font-medium text-gray-500">Orang</span></div>
</div>
                    <div class="p-2.5 bg-orange-50 rounded-lg text-orange-500 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"></path></svg>
</div>
</div>

                {{-- Card 3: Atlet Telat Materi --}}
                <div class="bg-white rounded-xl p-3.5 border border-gray-100 shadow-sm flex items-center justify-between gap-2 transition hover:shadow-md" title="Atlet aktif yang bergabung setelah jadwal latihan di kategorinya sudah berjalan">
                    <div class="min-w-0">
                        <div class="text-[11px] font-semibold text-gray-400 tracking-wide uppercase truncate">Telat Materi</div>
                        <div class="text-lg sm:text-xl font-bold text-gray-900 tabular-nums mt-0.5">{{ $atletTelatMateri }} <span class="text-xs font-medium text-gray-500">Orang</span></div>
</div>
                    <div class="p-2.5 bg-red-50 rounded-lg text-red-500 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
</div>
</div>

                {{-- Card 4: Total Pelatih --}}
                <div class="bg-white rounded-xl p-3.5 border border-gray-100 shadow-sm flex items-center justify-between gap-2 transition hover:shadow-md">
                    <div class="min-w-0">
                        <div class="text-[11px] font-semibold text-gray-400 tracking-wide uppercase truncate">Total Pelatih</div>
                        <div class="text-lg sm:text-xl font-bold text-gray-900 tabular-nums mt-0.5">{{ $totalPelatih }} <span class="text-xs font-medium text-gray-500">Orang</span></div>
</div>
                    <div class="p-2.5 bg-green-50 rounded-lg text-green-500 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
</div>
</div>

                {{-- Card 5: Jadwal Mendatang --}}
                <div class="bg-white rounded-xl p-3.5 border border-gray-100 shadow-sm flex items-center justify-between gap-2 transition hover:shadow-md">
                    <div class="min-w-0">
                        <div class="text-[11px] font-semibold text-gray-400 tracking-wide uppercase truncate">Jadwal Mendatang</div>
                        <div class="text-lg sm:text-xl font-bold text-gray-900 tabular-nums mt-0.5">{{ $jadwalMendatang }} <span class="text-xs font-medium text-gray-500">Sesi</span></div>
</div>
                    <div class="p-2.5 bg-indigo-50 rounded-lg text-indigo-500 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
</div>
</div>

                {{-- Card 6: Pendapatan (BISA DIKLIK) --}}
                <a href="{{ route('tagihan.index') }}" class="bg-white rounded-xl p-3.5 border border-gray-100 shadow-sm flex items-center justify-between gap-2 transition duration-200 hover:shadow-md hover:border-emerald-200 cursor-pointer group">
                    <div class="min-w-0">
                        <div class="text-[11px] font-semibold text-gray-400 tracking-wide uppercase truncate">Pendapatan Bln Ini</div>
                        <div class="text-base sm:text-lg font-bold text-gray-900 group-hover:text-emerald-600 transition tabular-nums truncate mt-0.5">{{ 'Rp ' . number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
</div>
                    <div class="p-2.5 bg-emerald-50 rounded-lg text-emerald-500 transition group-hover:bg-emerald-500 group-hover:text-white shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
</div>
</a>
</div>

            {{-- BARIS 2: 3 GRAFIK UTAMA SEJAJAR (GENDER, KU, PENDAPATAN) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">

                {{-- KARTU GRAFIK: GENDER --}}
                <div class="lg:col-span-3 bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex flex-col">
                    <div class="mb-2 flex items-center justify-between">
                        <h6 class="font-bold text-sm text-gray-900">Statistik Gender Atlet</h6>
</div>
                    <div class="flex flex-col items-center flex-1 justify-center">
                        <div class="relative h-44 w-full flex justify-center">
                            <canvas id="genderChart"></canvas>
</div>
                        <div class="mt-3 text-center text-xs font-medium text-gray-500 flex justify-center items-center gap-3">
                            <span class="flex items-center whitespace-nowrap"><i class="inline-block w-2.5 h-2.5 bg-blue-500 rounded-full mr-1"></i> L: <strong class="ml-1 text-gray-800 tabular-nums">{{ $cowok }}</strong></span>
                            <span class="flex items-center whitespace-nowrap"><i class="inline-block w-2.5 h-2.5 bg-pink-500 rounded-full mr-1"></i> P: <strong class="ml-1 text-gray-800 tabular-nums">{{ $cewek }}</strong></span>
</div>
</div>
</div>

                {{-- KARTU GRAFIK: KELOMPOK UMUR --}}
                <div class="lg:col-span-4 bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex flex-col">
                    <div class="mb-2">
                        <h6 class="font-bold text-sm text-gray-900">Sebaran Kelompok Umur (KU)</h6>
</div>
                    <div class="relative h-52 w-full flex-1">
                        <canvas id="kuChart"></canvas>
</div>
</div>

                {{-- KARTU GRAFIK: PENDAPATAN --}}
                <div class="lg:col-span-5 bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex flex-col">
                    <div class="mb-2">
                        <h6 class="font-bold text-sm text-gray-900">Tren Pendapatan (6 Bulan Terakhir)</h6>
</div>
                    <div class="relative h-52 w-full flex-1">
                        <canvas id="incomeChart"></canvas>
</div>
</div>
</div>

            {{-- BARIS 3: GRAFIK KEAKTIFAN & BREAKDOWN PELATIH (SEJAJAR 2 KOLOM) --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
                {{-- Header + Multi Filter Form --}}
                <div class="border-b border-gray-100 pb-3 mb-3 flex flex-wrap lg:flex-nowrap justify-between items-center gap-2">
                    <div>
                        <h6 class="font-bold text-sm text-gray-900">Tren Keaktifan Mengajar Pelatih</h6>
                        <p class="text-[11px] text-gray-400 font-medium">Berdasarkan akumulasi presensi sesi latihan yang telah terlaksana</p>
</div>
                    
                    {{-- Form Multi-Filter Dinamis --}}
                    <form action="{{ url()->current() }}" method="GET" class="flex flex-wrap sm:flex-nowrap gap-1.5 items-center">
                        <input type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()"
                               class="h-8 text-xs border border-gray-300 rounded-lg px-2.5 focus:ring-emerald-500 focus:border-emerald-500 text-gray-600 bg-white cursor-pointer font-semibold shadow-sm tabular-nums">
                        
                        <select name="pelatih_id" onchange="this.form.submit()" 
                                class="h-8 text-xs border border-gray-300 rounded-lg pl-2.5 pr-7 focus:ring-emerald-500 focus:border-emerald-500 text-gray-600 bg-white cursor-pointer font-semibold shadow-sm">
                            <option value="">Semua Pelatih &amp; Takeover</option>
                            @foreach($list_pelatih as $p)
                                <option value="{{ $p->id }}" {{ request('pelatih_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_lengkap }}
</option>
                            @endforeach
</select>

                        @if(request()->has('periode') || request()->has('pelatih_id'))
                            <a href="{{ url()->current() }}" class="h-8 px-3 bg-red-50 text-red-600 border border-red-200 rounded-lg text-xs font-semibold hover:bg-red-100 transition inline-flex items-center whitespace-nowrap">
                                Reset
</a>
                        @endif
</form>
</div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                    {{-- Canvas Chart Batang --}}
                    <div class="lg:col-span-8 relative h-52 w-full">
                        <canvas id="coachAttendanceChart"></canvas>
</div>

                    {{-- Tabel Rincian Kontribusi Sejajar di Kanan --}}
                    <div class="lg:col-span-4 overflow-x-auto rounded-lg border border-gray-100">
                        <table class="w-full text-xs sm:text-sm text-left text-gray-600">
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
                                        <td class="px-3 py-2 text-center font-bold text-emerald-600 tabular-nums whitespace-nowrap">{{ $cb->total_mengajar }} Sesi</td>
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

            {{-- BARIS 4: TABEL JADWAL TERDEKAT (1 BARIS SEJAJAR) --}}
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-4 py-2.5 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                    <h6 class="font-bold text-sm text-gray-900">Jadwal Latihan Terdekat</h6>
                    <a href="{{ route('jadwal.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 transition whitespace-nowrap">Lihat Semua &raquo;</a>
</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-green-600 text-white">
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Tanggal</th>
                                <th class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Jam</th>
                                <th class="px-2.5 py-2.5 text-center font-semibold whitespace-nowrap">Kategori</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Materi</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Pelatih</th>
                                <th class="px-3 py-2.5 font-semibold whitespace-nowrap">Lokasi</th>
</tr>
</thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($upcomingSchedules as $jadwal)
                                <tr class="hover:bg-green-50 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                                    <td class="px-3 py-2 font-semibold text-gray-900 whitespace-nowrap tabular-nums">
                                        {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('D, d M Y') }}
</td>
                                    <td class="px-2.5 py-2 text-center whitespace-nowrap">
                                        <span class="inline-block text-xs text-blue-700 font-semibold bg-blue-50 px-2 py-0.5 rounded border border-blue-100 tabular-nums">
                                            {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
</span>
</td>
                                    <td class="px-2.5 py-2 text-center whitespace-nowrap">
                                        <span class="bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded text-xs font-semibold border border-emerald-200 whitespace-nowrap">{{ $jadwal->kategori }}</span>
</td>
                                    <td class="px-3 py-2 text-gray-600 whitespace-nowrap max-w-[200px] truncate" title="{{ $jadwal->materi ?? '-' }}">{{ $jadwal->materi ?? '-' }}</td>
                                    <td class="px-3 py-2 font-semibold text-gray-800 whitespace-nowrap">{{ $jadwal->pelatih->nama_lengkap ?? 'Admin' }}</td>
                                    <td class="px-3 py-2 text-gray-500 whitespace-nowrap max-w-[200px] truncate" title="{{ $jadwal->lokasi }}">{{ $jadwal->lokasi }}</td>
</tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-400 italic bg-white">
                                        Tidak ada jadwal latihan dalam waktu dekat.
</td>
</tr>
                            @endforelse
</tbody>
</table>
</div>
</div>

</div>
</div>

    {{-- SCRIPT KHUSUS CHART (Sinkronisasi Palet Warna Premium) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 1. DATA GENDER (Doughnut - Warna Lebih Lembut Modern)
        new Chart(document.getElementById('genderChart'), {
            type: 'doughnut',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [{{ $cowok }}, {{ $cewek }}],
                    backgroundColor: ['#0ea5e9', '#f43f5e'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '75%'
            }
        });

        // 2. DATA KELOMPOK UMUR (Bar Multi-Warna Sesuai Badge KU)
        new Chart(document.getElementById('kuChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($kuLabels) !!},
                datasets: [{
                    label: "Jumlah Atlet",
                    backgroundColor: ['#0ea5e9', '#10b981', '#6366f1', '#f59e0b', '#a855f7'],
                    hoverBackgroundColor: ['#0284c7', '#059669', '#4f46e5', '#d97706', '#9333ea'],
                    data: {!! json_encode($kuValues) !!},
                    borderRadius: 8,
                    borderSkipped: false,
                    barPercentage: 0.58,
                    categoryPercentage: 0.72
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => ` ${ctx.parsed.y} Atlet`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#475569', font: { weight: '600', size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax: 5,
                        ticks: { precision: 0, color: '#94a3b8', font: { size: 11 } },
                        grid: { color: '#f1f5f9' }
                    }
                }
            }
        });

        // 3. DATA PENDAPATAN (Area Line Chart dengan Gradasi Halus)
        const incomeCanvas = document.getElementById('incomeChart');
        const incomeCtx = incomeCanvas.getContext('2d');
        const incomeGradient = incomeCtx.createLinearGradient(0, 0, 0, 200);
        incomeGradient.addColorStop(0, 'rgba(16, 185, 129, 0.28)');
        incomeGradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        new Chart(incomeCanvas, {
            type: 'line',
            data: {
                labels: {!! json_encode($incomeLabels) !!},
                datasets: [{
                    label: 'Pendapatan',
                    data: {!! json_encode($incomeValues) !!},
                    borderColor: '#10b981',
                    backgroundColor: incomeGradient,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#10b981',
                    pointBorderWidth: 2.5,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.38
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => ' Rp ' + Number(ctx.parsed.y || 0).toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b', font: { size: 10, weight: '600' } }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#94a3b8',
                            font: { size: 10 },
                            maxTicksLimit: 5,
                            callback: function(value) {
                                if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1).replace('.0', '') + ' jt';
                                if (value >= 1000) return 'Rp ' + Math.round(value / 1000) + ' rb';
                                return 'Rp ' + value;
                            }
                        },
                        grid: { color: '#f1f5f9' }
                    }
                }
            }
        });

        // 4. CHART KEAKTIFAN COACH (Gradasi Amber Modern & Proporsional)
        const coachCanvas = document.getElementById('coachAttendanceChart');
        const coachCtx = coachCanvas.getContext('2d');
        const coachGradient = coachCtx.createLinearGradient(0, 0, 0, 220);
        coachGradient.addColorStop(0, '#f59e0b');
        coachGradient.addColorStop(1, '#fbbf24');

        new Chart(coachCanvas, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Total Kehadiran Sesi',
                    backgroundColor: coachGradient,
                    hoverBackgroundColor: '#d97706',
                    data: {!! json_encode($coach_attendance_data) !!},
                    borderRadius: 8,
                    borderSkipped: false,
                    barPercentage: 0.55,
                    categoryPercentage: 0.75
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => ` ${ctx.parsed.y} Sesi`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#475569', font: { weight: '600', size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax: 5,
                        ticks: { precision: 0, color: '#94a3b8', font: { size: 11 } },
                        grid: { color: '#f1f5f9' }
                    }
                }
            }
        });
</script>
</x-app-layout>