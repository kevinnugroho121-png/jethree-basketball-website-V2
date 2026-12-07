<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Silabus Materi Baru') }}
        </h2>
    </x-slot>

    @php
        $kategoriList = [
            'KU-10' => 'KU-10 (SD)',
            'KU-12' => 'KU-12 (SMP Awal)',
            'KU-14' => 'KU-14 (SMP)',
            'KU-16' => 'KU-16 (SMA)',
            'KU-18' => 'KU-18 (SMA Akhir)',
        ];
        $oldTargets = old('targets', []);
        $oldDates = collect(old('pertemuan_dates', []))->map(fn($d) => (int) $d)->values()->all();
        $defaultBulan = old('bulan', now()->format('Y-m'));
    @endphp

    <div class="py-0">
        <div class="w-full">

            {{-- Error Validasi --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded shadow-sm">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-md rounded-xl overflow-hidden">
                {{-- Header Card --}}
                <div class="bg-green-600 px-6 py-3 flex items-center justify-between">
                    <h3 class="text-white font-semibold text-sm tracking-wide">Form Tambah Silabus (Multi Kategori &amp; Kalender Bulanan)</h3>
                    <span class="text-xs text-green-100">Bisa gabung beberapa KU &amp; Gender sekaligus</span>
                </div>

                {{-- Form Body --}}
                <div class="p-6">
                    <form action="{{ route('master-materi.store') }}" method="POST" id="silabusForm">
                        @csrf

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
                            {{-- KIRI: TARGET KATEGORI USIA & GENDER --}}
                            <div class="lg:col-span-5 bg-gray-50 border border-gray-200 rounded-xl p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-800">1. Target Kategori &amp; Gender</label>
                                        <p class="text-xs text-gray-500">Pilih satu atau gabungkan beberapa kelas yang materinya sama.</p>
                                    </div>
                                    <span id="targetCountBadge" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-green-100 text-green-800">
                                        0 dipilih
                                    </span>
                                </div>

                                {{-- Tombol Preset Cepat --}}
                                <div class="flex flex-wrap gap-1.5 mb-3">
                                    <button type="button" onclick="selectTargets('all')"
                                        class="px-2.5 py-1 text-xs font-semibold rounded-md bg-green-600 hover:bg-green-700 text-white transition">
                                        Semua Kelas
                                    </button>
                                    <button type="button" onclick="selectTargets('Putra')"
                                        class="px-2.5 py-1 text-xs font-semibold rounded-md bg-blue-600 hover:bg-blue-700 text-white transition">
                                        Semua Putra
                                    </button>
                                    <button type="button" onclick="selectTargets('Putri')"
                                        class="px-2.5 py-1 text-xs font-semibold rounded-md bg-pink-600 hover:bg-pink-700 text-white transition">
                                        Semua Putri
                                    </button>
                                    <button type="button" onclick="selectTargets('none')"
                                        class="px-2.5 py-1 text-xs font-semibold rounded-md bg-gray-200 hover:bg-gray-300 text-gray-700 transition">
                                        Reset
                                    </button>
                                </div>

                                {{-- Matriks Kategori x Gender --}}
                                <div class="space-y-2">
                                    @foreach ($kategoriList as $kode => $label)
                                        <div class="flex items-center justify-between bg-white border border-gray-200 rounded-lg px-3 py-2">
                                            <button type="button" onclick="toggleKategoriRow('{{ $kode }}')"
                                                title="Klik untuk pilih/batal Putra & Putri {{ $kode }}"
                                                class="text-left text-sm font-semibold text-gray-800 hover:text-green-700 transition">
                                                {{ $label }}
                                            </button>
                                            <div class="flex items-center gap-2">
                                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border border-blue-200 bg-blue-50/60 hover:bg-blue-100 cursor-pointer text-xs font-semibold text-blue-800 transition">
                                                    <input type="checkbox" name="targets[]" value="{{ $kode }}|Putra"
                                                        data-kategori="{{ $kode }}" data-gender="Putra"
                                                        class="target-checkbox rounded border-blue-300 text-blue-600 focus:ring-blue-500"
                                                        {{ in_array($kode . '|Putra', $oldTargets) ? 'checked' : '' }}>
                                                    Putra
                                                </label>
                                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border border-pink-200 bg-pink-50/60 hover:bg-pink-100 cursor-pointer text-xs font-semibold text-pink-800 transition">
                                                    <input type="checkbox" name="targets[]" value="{{ $kode }}|Putri"
                                                        data-kategori="{{ $kode }}" data-gender="Putri"
                                                        class="target-checkbox rounded border-pink-300 text-pink-600 focus:ring-pink-500"
                                                        {{ in_array($kode . '|Putri', $oldTargets) ? 'checked' : '' }}>
                                                    Putri
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- KANAN: KALENDER PERTEMUAN BULANAN --}}
                            <div class="lg:col-span-7 bg-gray-50 border border-gray-200 rounded-xl p-4">
                                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                                    <div>
                                        <label for="bulan_input" class="block text-sm font-bold text-gray-800">2. Kalender Pertemuan Bulanan</label>
                                        <p class="text-xs text-gray-500">Pilih bulan &amp; klik tanggal pertemuan (maks. 28–31 hari sesuai bulan).</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="month" name="bulan" id="bulan_input" value="{{ $defaultBulan }}" required
                                            class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-semibold text-gray-800 shadow-sm focus:border-green-500 focus:ring-green-500">
                                    </div>
                                </div>

                                {{-- Legend --}}
                                <div class="flex flex-wrap items-center gap-4 text-xs text-gray-600 mb-3">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-3 h-3 rounded bg-white border border-gray-300 inline-block"></span> Kosong
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-3 h-3 rounded bg-green-600 inline-block"></span> Dipilih
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-3 h-3 rounded bg-amber-100 border border-amber-400 inline-block"></span> Sudah Terisi (bisa ditimpa jika perlu)
                                    </span>
                                </div>

                                {{-- Header Hari --}}
                                <div class="grid grid-cols-7 gap-1.5 text-center text-xs font-bold text-gray-500 mb-1.5">
                                    <div>Sen</div>
                                    <div>Sel</div>
                                    <div>Rab</div>
                                    <div>Kam</div>
                                    <div>Jum</div>
                                    <div class="text-blue-600">Sab</div>
                                    <div class="text-red-500">Min</div>
                                </div>

                                {{-- Grid Kalender --}}
                                <div id="calendarGrid" class="grid grid-cols-7 gap-1.5"></div>

                                {{-- Hidden inputs untuk tanggal terpilih --}}
                                <div id="selectedDatesInputs"></div>

                                {{-- Ringkasan tanggal terpilih --}}
                                <div class="mt-3 pt-3 border-t border-gray-200 flex flex-wrap items-center justify-between gap-2">
                                    <div class="text-xs text-gray-700">
                                        <span class="font-semibold">Pertemuan/Tanggal dipilih:</span>
                                        <span id="selectedDatesSummary" class="text-green-700 font-semibold">Belum ada</span>
                                    </div>
                                    <button type="button" onclick="clearSelectedDates()"
                                        class="text-xs font-semibold text-red-600 hover:text-red-700 hover:underline">
                                        Bersihkan Tanggal
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Judul Materi & Catatan --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">3. Judul Materi Latihan <span class="text-red-500">*</span></label>
                                <input type="text" name="judul_materi" value="{{ old('judul_materi') }}" required
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-green-500 focus:ring-green-500 transition"
                                    placeholder="Contoh: Ball Handling Dasar & Dribbling">
                                <p class="text-xs text-gray-400 mt-1">Akan otomatis muncul sebagai pilihan silabus di Jadwal &amp; Absensi.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan / Fokus Drill (Opsional)</label>
                                <input type="text" name="deskripsi" value="{{ old('deskripsi') }}"
                                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-green-500 focus:ring-green-500 transition"
                                    placeholder="Contoh: Fokus finger control & crossover 15 menit">
                            </div>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                            <a href="{{ route('master-materi.index') }}"
                                class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-semibold text-sm transition">
                                Batal
                            </a>
                            <button type="submit"
                                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold text-sm transition shadow-md">
                                Simpan Silabus
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        const selectedDates = new Set(@json($oldDates));
        let occupiedData = { occupied: [], details: {} };

        function getSelectedTargets() {
            return Array.from(document.querySelectorAll('.target-checkbox:checked')).map(cb => cb.value);
        }

        function updateTargetCount() {
            const count = getSelectedTargets().length;
            document.getElementById('targetCountBadge').textContent = `${count} dipilih`;
        }

        function selectTargets(mode) {
            document.querySelectorAll('.target-checkbox').forEach(cb => {
                if (mode === 'all') {
                    cb.checked = true;
                } else if (mode === 'none') {
                    cb.checked = false;
                } else {
                    cb.checked = (cb.dataset.gender === mode);
                }
            });
            updateTargetCount();
            fetchOccupiedDates();
        }

        function toggleKategoriRow(kategori) {
            const rowCheckboxes = Array.from(document.querySelectorAll(`.target-checkbox[data-kategori="${kategori}"]`));
            const allChecked = rowCheckboxes.every(cb => cb.checked);
            rowCheckboxes.forEach(cb => cb.checked = !allChecked);
            updateTargetCount();
            fetchOccupiedDates();
        }

        function toggleDate(day) {
            if (selectedDates.has(day)) {
                selectedDates.delete(day);
            } else {
                selectedDates.add(day);
            }
            renderCalendar();
            syncSelectedInputs();
        }

        function clearSelectedDates() {
            selectedDates.clear();
            renderCalendar();
            syncSelectedInputs();
        }

        function syncSelectedInputs() {
            const container = document.getElementById('selectedDatesInputs');
            const summary = document.getElementById('selectedDatesSummary');
            const sorted = Array.from(selectedDates).sort((a, b) => a - b);

            container.innerHTML = '';
            sorted.forEach(day => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'pertemuan_dates[]';
                input.value = day;
                container.appendChild(input);
            });

            if (sorted.length === 0) {
                summary.textContent = 'Belum ada';
            } else {
                summary.textContent = sorted.map(d => `Tgl/Pertemuan ${d}`).join(', ') + ` (${sorted.length} dipilih)`;
            }
        }

        function renderCalendar() {
            const bulanVal = document.getElementById('bulan_input').value;
            const grid = document.getElementById('calendarGrid');
            grid.innerHTML = '';

            if (!bulanVal) return;

            const [year, month] = bulanVal.split('-').map(Number);
            const daysInMonth = new Date(year, month, 0).getDate();
            // JS getDay(): 0=Min, 1=Sen, ... 6=Sab -> ubah ke 0=Sen ... 6=Min
            const firstWeekday = (new Date(year, month - 1, 1).getDay() + 6) % 7;

            // Prune selectedDates > daysInMonth (mis. pindah dari Des 31 ke Feb 28)
            Array.from(selectedDates).forEach(d => {
                if (d > daysInMonth) selectedDates.delete(d);
            });

            for (let empty = 0; empty < firstWeekday; empty++) {
                const spacer = document.createElement('div');
                spacer.className = 'h-11 rounded-lg bg-transparent';
                grid.appendChild(spacer);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const isSelected = selectedDates.has(day);
                const isOccupied = (occupiedData.occupied || []).includes(day);
                const detailList = (occupiedData.details && occupiedData.details[day]) ? occupiedData.details[day] : [];

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.onclick = () => toggleDate(day);

                let classes = 'relative h-11 rounded-lg border text-sm font-bold transition flex flex-col items-center justify-center ';
                if (isSelected) {
                    classes += 'bg-green-600 border-green-700 text-white shadow-sm';
                } else if (isOccupied) {
                    classes += 'bg-amber-50 border-amber-400 text-amber-900 hover:bg-amber-100';
                } else {
                    classes += 'bg-white border-gray-200 text-gray-800 hover:border-green-400 hover:bg-green-50';
                }

                btn.className = classes;
                if (detailList.length > 0) {
                    btn.title = 'Sudah terisi:\n' + detailList.join('\n');
                }

                btn.innerHTML = `<span>${day}</span>` +
                    (isOccupied && !isSelected ? '<span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-0.5"></span>' : '') +
                    (isSelected ? '<span class="text-[9px] leading-none font-medium text-green-100">Dipilih</span>' : '');

                grid.appendChild(btn);
            }
        }

        function fetchOccupiedDates() {
            const bulan = document.getElementById('bulan_input').value;
            const targets = getSelectedTargets();

            if (!bulan || targets.length === 0) {
                occupiedData = { occupied: [], details: {} };
                renderCalendar();
                return;
            }

            const params = new URLSearchParams();
            params.append('bulan', bulan);
            params.append('targets', targets.join(','));

            fetch(`{{ url('admin/master-materi/get-existing-pertemuan') }}?${params.toString()}`)
                .then(res => res.json())
                .then(data => {
                    occupiedData = data && data.occupied ? data : { occupied: [], details: {} };
                    renderCalendar();
                })
                .catch(() => {
                    occupiedData = { occupied: [], details: {} };
                    renderCalendar();
                });
        }

        document.querySelectorAll('.target-checkbox').forEach(cb => {
            cb.addEventListener('change', () => {
                updateTargetCount();
                fetchOccupiedDates();
            });
        });

        document.getElementById('bulan_input').addEventListener('change', () => {
            renderCalendar();
            syncSelectedInputs();
            fetchOccupiedDates();
        });

        // Init saat halaman dimuat
        updateTargetCount();
        renderCalendar();
        syncSelectedInputs();
        fetchOccupiedDates();
    </script>
</x-app-layout>
