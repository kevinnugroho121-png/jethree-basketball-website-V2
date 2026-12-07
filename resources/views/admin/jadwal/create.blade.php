<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Jadwal Latihan Baru') }}
</h2>
        {{-- CSS Flatpickr (Kalender Cantik) --}}
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</x-slot>

    <div class="py-0">
        <div class="w-full">
            <div class="bg-white overflow-hidden shadow-md rounded-xl border border-gray-100">
                <div class="p-4 sm:p-5 text-gray-900">

                    {{-- Pesan Error Validasi --}}
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <strong class="font-bold">Gagal Menyimpan!</strong>
                            <ul class="mt-1 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
</ul>
</div>
                    @endif

                    <form action="{{ route('jadwal.store') }}" method="POST">
                        @csrf

                        {{-- 1. INPUT TANGGAL (Auto-fill dari Kalender jika ada parameter 'date') --}}
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Latihan</label>
                            <input type="text" name="tanggal" 
                                   {{-- PENTING: request()->get('date') menangkap tanggal dari klik kalender --}}
                                   value="{{ old('tanggal', request()->get('date')) }}"
                                   class="datepicker mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                   placeholder="Klik untuk pilih tanggal..." required>
                            <p class="text-xs text-gray-500 mt-1">*Pastikan tidak memilih tanggal masa lalu.</p>
</div>

                        {{-- 2. KATEGORI & GENDER (Pilihan Wajib Admin) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            {{-- Kategori --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Umur</label>
                                <select name="kategori" id="kategori_select" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Semua Umur" {{ old('kategori') == 'Semua Umur' ? 'selected' : '' }}>Semua Umur</option>
                                    <option value="KU-10" {{ old('kategori') == 'KU-10' ? 'selected' : '' }}>KU-10 (SD)</option>
                                    <option value="KU-12" {{ old('kategori') == 'KU-12' ? 'selected' : '' }}>KU-12 (SMP Awal)</option>
                                    <option value="KU-14" {{ old('kategori') == 'KU-14' ? 'selected' : '' }}>KU-14 (SMP)</option>
                                    <option value="KU-16" {{ old('kategori') == 'KU-16' ? 'selected' : '' }}>KU-16 (SMA)</option>
                                    <option value="KU-18" {{ old('kategori') == 'KU-18' ? 'selected' : '' }}>KU-18 (SMA Akhir)</option>
</select>
</div>

                            {{-- Gender Latihan --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Gender Latihan</label>
                                <select name="gender" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    <option value="">-- Pilih Gender --</option>
                                    <option value="Putra" {{ old('gender') == 'Putra' ? 'selected' : '' }}>Putra</option>
                                    <option value="Putri" {{ old('gender') == 'Putri' ? 'selected' : '' }}>Putri</option>
                                    <option value="Campuran" {{ old('gender') == 'Campuran' ? 'selected' : '' }}>Campuran</option>
</select>
</div>
</div>

                        {{-- 2B. PELATIH PENANGGUNG JAWAB & MATERI SILABUS (OPSIONAL) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pelatih (Opsional)</label>
                                <select name="pelatih_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">-- Terbuka (Semua Coach Freelance Bisa Hadir) --</option>
                                    @foreach($pelatihs as $p)
                                        <option value="{{ $p->id }}" {{ old('pelatih_id') == $p->id ? 'selected' : '' }}>
                                            Coach {{ $p->nama_lengkap }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-gray-500 mt-1">*Kosongkan jika jadwal terbuka untuk coach mana saja yang datang.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Materi dari Silabus (Opsional)</label>
                                <select name="materi" id="materi_select" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">-- Biarkan Diisi oleh Coach di Lapangan --</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">*Otomatis memuat daftar pertemuan dari menu Master Materi.</p>
                            </div>
                        </div>

                        {{-- 3. INPUT JAM --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai</label>
                                <input type="text" name="jam_mulai" value="{{ old('jam_mulai') }}"
                                    class="timepicker mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                    placeholder="00:00" required>
</div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai</label>
                                <input type="text" name="jam_selesai" value="{{ old('jam_selesai') }}"
                                    class="timepicker mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                    placeholder="00:00" required>
</div>
</div>

                        {{-- SCRIPT AJAX UNTUK MATERI OTOMATIS --}}
                        <script>
                            document.getElementById('kategori_select').addEventListener('change', function() {
                                let kategori = this.value;
                                let materiSelect = document.getElementById('materi_select');

                                // Kosongkan dan beri pesan loading
                                materiSelect.innerHTML = '<option value="">Sedang memuat materi...</option>';

                                if (kategori) {
                                    // Tarik data dari server (Gudang Silabus) secara diam-diam
                                    fetch(`{{ url('admin/master-materi/get-by-kategori') }}?kategori=${kategori}`)
                                        .then(response => response.json())
                                        .then(data => {
                                            materiSelect.innerHTML = '<option value="">-- Pilih Materi Dari Silabus --</option>';
                                            
                                            if(data.length > 0) {
                                                data.forEach(materi => {
                                                    // Teks yang akan disimpan ke database (Contoh: "Pertemuan 1 - Ball Handling")
                                                    let optionText = `Pertemuan ${materi.pertemuan_ke} - ${materi.judul_materi}`;
                                                    materiSelect.innerHTML += `<option value="${optionText}">${optionText}</option>`;
                                                });
                                            } else {
                                                materiSelect.innerHTML = '<option value="">Silabus belum dibuat untuk kategori ini</option>';
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error:', error);
                                            materiSelect.innerHTML = '<option value="">Gagal memuat data materi</option>';
                                        });
                                } else {
                                    materiSelect.innerHTML = '<option value="">-- Pilih Kategori Umur Terlebih Dahulu --</option>';
                                }
                            });
</script>

                        {{-- 5. LOKASI & STATUS --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Latihan</label>
                                <input type="text" name="lokasi" 
                                    value="{{ old('lokasi', 'Lapangan Basket Merak Kelud Motor Wates') }}" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
</div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Jadwal</label>
                                <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Dibatalkan" {{ old('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan / Libur</option>
</select>
</div>
</div>

                        {{-- Tombol Aksi --}}
                        <div class="flex justify-end gap-3 mt-8 border-t pt-4">
                            <a href="{{ route('jadwal.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-gray-300 transition">
                                Batal
</a>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-blue-500 transition shadow-lg">
                                Simpan Jadwal
</button>
</div>
</form>

</div>
</div>
</div>
</div>

    {{-- SCRIPT FLATPICKR --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Setup Datepicker (BARU: Mengaktifkan pemilihan banyak tanggal sekaligus)
        flatpickr(".datepicker", {
            mode: "multiple",    // KUNCI: Biar bisa diklik banyak tanggal
            conjunction: ", ",   // Pembatas antar tanggal berupa koma
            dateFormat: "Y-m-d", 
            altInput: true,      
            altFormat: "d M Y",  // Format diperringkas karena menampung banyak tanggal
            minDate: "today",    
            defaultDate: "{{ request()->get('date') }}", 
            locale: {
                firstDayOfWeek: 1 
            }
        });

        // Setup Timepicker
        flatpickr(".timepicker", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i", // Format 24 jam (16:00)
            time_24hr: true,
        });
</script>

    {{-- SCRIPT AJAX UNTUK MATERI OTOMATIS --}}
    <script>
        function loadSilabusMateri() {
            const kategoriEl = document.getElementById('kategori_select');
            const genderEl = document.querySelector('select[name="gender"]');
            const materiSelect = document.getElementById('materi_select');
            const kategori = kategoriEl ? kategoriEl.value : '';
            const genderRaw = genderEl ? genderEl.value : '';
            const gender = (genderRaw === 'Putra' || genderRaw === 'Putri') ? genderRaw : '';

            materiSelect.innerHTML = '<option value="">Sedang memuat materi...</option>';

            if (!kategori) {
                materiSelect.innerHTML = '<option value="">-- Biarkan Diisi oleh Coach di Lapangan --</option>';
                return;
            }

            const params = new URLSearchParams({ kategori });
            if (gender) params.append('gender', gender);

            fetch(`{{ url('admin/master-materi/get-by-kategori') }}?${params.toString()}`)
                .then(response => response.json())
                .then(data => {
                    materiSelect.innerHTML = '<option value="">-- Biarkan Diisi oleh Coach di Lapangan --</option>';
                    data.forEach(materi => {
                        const prefixParts = [];
                        if (materi.bulan) prefixParts.push(materi.bulan);
                        if (materi.gender) prefixParts.push(materi.gender);
                        const prefix = prefixParts.length ? `[${prefixParts.join(' · ')}] ` : '';
                        const optionText = `${prefix}Pertemuan ${materi.pertemuan_ke} - ${materi.judul_materi}`;
                        const opt = document.createElement('option');
                        opt.value = materi.judul_materi;
                        opt.textContent = optionText;
                        materiSelect.appendChild(opt);
                    });
                })
                .catch(() => {
                    materiSelect.innerHTML = '<option value="">-- Biarkan Diisi oleh Coach di Lapangan --</option>';
                });
        }

        document.getElementById('kategori_select')?.addEventListener('change', loadSilabusMateri);
        document.querySelector('select[name="gender"]')?.addEventListener('change', loadSilabusMateri);
</script>
</x-app-layout>