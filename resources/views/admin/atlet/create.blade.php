<x-app-layout>
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white shadow-md rounded-xl border border-gray-100 overflow-hidden">
                <div class="p-3 text-gray-900">

                    {{-- Error Validasi --}}
                    @if ($errors->any())
                        <div class="mb-3 bg-red-50 border border-red-300 text-red-700 px-3 py-2 rounded-lg text-xs">
                            <strong class="font-semibold">Gagal menyimpan data:</strong>
                            <ul class="mt-1 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- FORM UTAMA --}}
                    <form action="{{ route('atlet.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

                            {{-- KOLOM KIRI: FOTO PROFIL & AKUN LOGIN --}}
                            <div class="lg:col-span-3 space-y-3">
                                {{-- Foto Profil --}}
                                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 flex flex-col items-center">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 w-full text-center">Foto Profil</label>

                                    <div class="w-32 h-40 bg-white border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center overflow-hidden relative mb-2.5 shadow-sm hover:border-blue-500 transition">
                                        <img id="preview-foto" src="#" alt="Preview Foto" class="absolute inset-0 w-full h-full object-cover hidden">
                                        <div id="placeholder-foto" class="text-center p-2">
                                            <svg class="mx-auto h-8 w-8 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <p class="mt-1 text-[11px] font-medium text-gray-500">Foto 3x4</p>
                                            <p class="text-[10px] text-gray-400">Max 2MB</p>
                                        </div>
                                    </div>

                                    <input type="file" name="foto_profil" id="foto_profil" accept="image/*"
                                        class="block w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                                        onchange="previewImage(event)">
                                </div>

                                {{-- Akun Login (Wajib) --}}
                                <div class="bg-blue-50/80 p-3 rounded-lg border border-blue-200 space-y-2.5">
                                    <h3 class="text-xs font-bold text-blue-800 uppercase tracking-wider flex items-center gap-1">
                                        🔐 Akun Login (Wajib)
                                    </h3>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Email Login <span class="text-red-500">*</span></label>
                                        <input type="email" name="email" value="{{ old('email') }}" required
                                            class="h-9 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                            placeholder="Contoh: kevin@gmail.com">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                                        <input type="text" name="password" required
                                            class="h-9 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                            placeholder="Minimal 8 karakter">
                                        <p class="text-[11px] text-gray-500 mt-1">Saran: Jethree@2025</p>
                                    </div>
                                </div>
                            </div>

                            {{-- KOLOM KANAN: SELURUH DATA ATLET --}}
                            <div class="lg:col-span-9 space-y-2.5">

                                {{-- BAGIAN A: DATA DIRI --}}
                                <div>
                                    <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-1.5 border-b border-gray-200 pb-1">A. Data Diri Atlet</h3>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5 mb-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama Panggilan</label>
                                            <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                            <select name="jenis_kelamin" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                <option value="">-- Pilih --</option>
                                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5 mb-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                            <div id="info-umur" class="mt-1 text-xs p-1.5 rounded hidden"></div>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">No. HP Atlet (WA)</label>
                                            <input type="number" name="no_hp_atlet" value="{{ old('no_hp_atlet') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                        <textarea name="alamat" rows="1" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-1.5">{{ old('alamat') }}</textarea>
                                    </div>
                                </div>

                                {{-- BAGIAN B (SEKOLAH) & D (ORANG TUA) SEJAJAR --}}
                                <div class="grid grid-cols-1 xl:grid-cols-2 gap-3">
                                    {{-- BAGIAN B: DATA SEKOLAH --}}
                                    <div>
                                        <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-1.5 border-b border-gray-200 pb-1">B. Data Sekolah</h3>
                                        <div class="grid grid-cols-2 gap-2.5">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Jenjang <span class="text-red-500">*</span></label>
                                                <select name="jenjang_sekolah" id="jenjang_sekolah_input" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                    <option value="">-- Pilih --</option>
                                                    <option value="SD" {{ old('jenjang_sekolah') == 'SD' ? 'selected' : '' }}>SD / MI</option>
                                                    <option value="SMP" {{ old('jenjang_sekolah') == 'SMP' ? 'selected' : '' }}>SMP / MTs</option>
                                                    <option value="SMA" {{ old('jenjang_sekolah') == 'SMA' ? 'selected' : '' }}>SMA / SMK / MA</option>
                                                    <option value="Kuliah" {{ old('jenjang_sekolah') == 'Kuliah' ? 'selected' : '' }}>Kuliah</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Sekolah <span class="text-red-500">*</span></label>
                                                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah') }}" id="nama_sekolah_input" placeholder="Contoh: SMAN 2 Kediri" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- BAGIAN D: DATA ORANG TUA --}}
                                    <div>
                                        <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-1.5 border-b border-gray-200 pb-1">D. Data Orang Tua / Wali</h3>
                                        <div class="grid grid-cols-2 gap-2.5">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">No. HP Ortu (WA) <span class="text-red-500">*</span></label>
                                                <input type="number" name="no_hp_orang_tua" value="{{ old('no_hp_orang_tua') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Orang Tua <span class="text-red-500">*</span></label>
                                                <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- BAGIAN C: DATA AKADEMI --}}
                                <div>
                                    <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-1.5 border-b border-gray-200 pb-1">C. Data Akademi (Basket)</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Kategori Kelompok Umur <span class="text-red-500">*</span></label>
                                            <select name="kategori" id="kategori_umur" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50" required>
                                                <option value="">-- Pilih Kategori --</option>
                                                <option value="KU-10 Putra" {{ old('kategori') == 'KU-10 Putra' ? 'selected' : '' }}>KU-10 Putra</option>
                                                <option value="KU-10 Putri" {{ old('kategori') == 'KU-10 Putri' ? 'selected' : '' }}>KU-10 Putri</option>
                                                <option value="KU-12 Putra" {{ old('kategori') == 'KU-12 Putra' ? 'selected' : '' }}>KU-12 Putra</option>
                                                <option value="KU-12 Putri" {{ old('kategori') == 'KU-12 Putri' ? 'selected' : '' }}>KU-12 Putri</option>
                                                <option value="KU-14 Putra" {{ old('kategori') == 'KU-14 Putra' ? 'selected' : '' }}>KU-14 Putra</option>
                                                <option value="KU-14 Putri" {{ old('kategori') == 'KU-14 Putri' ? 'selected' : '' }}>KU-14 Putri</option>
                                                <option value="KU-16 Putra" {{ old('kategori') == 'KU-16 Putra' ? 'selected' : '' }}>KU-16 Putra</option>
                                                <option value="KU-16 Putri" {{ old('kategori') == 'KU-16 Putri' ? 'selected' : '' }}>KU-16 Putri</option>
                                                <option value="KU-18 Putra" {{ old('kategori') == 'KU-18 Putra' ? 'selected' : '' }}>KU-18 Putra</option>
                                                <option value="KU-18 Putri" {{ old('kategori') == 'KU-18 Putri' ? 'selected' : '' }}>KU-18 Putri</option>
                                            </select>
                                            <p class="text-[11px] text-gray-500 mt-1">*Otomatis dari Tgl Lahir & Jenis Kelamin.</p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Posisi</label>
                                            <select name="posisi" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                                <option value="Belum Ditentukan">-- Pilih Posisi --</option>
                                                <option value="Point Guard" {{ old('posisi') == 'Point Guard' ? 'selected' : '' }}>Point Guard</option>
                                                <option value="Shooting Guard" {{ old('posisi') == 'Shooting Guard' ? 'selected' : '' }}>Shooting Guard</option>
                                                <option value="Small Forward" {{ old('posisi') == 'Small Forward' ? 'selected' : '' }}>Small Forward</option>
                                                <option value="Power Forward" {{ old('posisi') == 'Power Forward' ? 'selected' : '' }}>Power Forward</option>
                                                <option value="Center" {{ old('posisi') == 'Center' ? 'selected' : '' }}>Center</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                                            <select name="status" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                <option value="Aktif" selected>Aktif</option>
                                                <option value="Non-Aktif">Non-Aktif</option>
                                                <option value="Keluar">Keluar</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- TOMBOL AKSI --}}
                                <div class="flex justify-end items-center gap-2 pt-2 border-t border-gray-100">
                                    <a href="{{ route('atlet.index') }}" class="h-9 px-4 bg-gray-100 border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-wide hover:bg-gray-200 inline-flex items-center transition">
                                        Batal
                                    </a>
                                    <button type="submit" class="h-9 px-5 bg-blue-600 rounded-lg font-semibold text-xs text-white uppercase tracking-wide hover:bg-blue-700 shadow-sm inline-flex items-center transition">
                                        Simpan Data & Buat Akun
                                    </button>
                                </div>

                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT --}}
    <script>
        // 1. Preview Foto
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e){
                    const output = document.getElementById('preview-foto');
                    const placeholder = document.getElementById('placeholder-foto');
                    output.src = e.target.result;
                    output.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        // [FIX] LOGIKA SEKOLAH DIHAPUS 
        // Karena Controller sudah meminta input terpisah (jenjang_sekolah & nama_sekolah),
        // maka kita tidak perlu Javascript untuk menggabungkannya.

        // 2. Script Validasi Umur & Kategori (Logika Mas Kevin Tetap Ada)
        // 2. ⚡ PERBAIKAN: Fungsi Hitung Kategori Reaktif (Tanggal Lahir + Jenis Kelamin)
        function hitungKategoriOtomatis() {
            var tglLahirInput = document.getElementById('tanggal_lahir').value;
            var jkInput = document.querySelector('select[name="jenis_kelamin"]').value;
            
            var infoDiv = document.getElementById('info-umur');
            var kategoriSelect = document.getElementById('kategori_umur'); 
            
            // Jika tanggal lahir belum diisi, biarkan divisi informasi tersembunyi
            if(!tglLahirInput) return;

            var dob = new Date(tglLahirInput);
            var today = new Date();
            
            infoDiv.className = "mt-2 text-sm p-2 rounded hidden"; 
            infoDiv.innerHTML = "";

            if(isNaN(dob.getTime())) return; 

            if (dob > today) {
                infoDiv.classList.remove('hidden');
                infoDiv.className = "mt-2 text-sm p-2 bg-red-100 border border-red-300 rounded text-red-800";
                infoDiv.innerHTML = '❌ <strong>Error:</strong> Tanggal lahir tidak boleh di masa depan.';
                kategoriSelect.value = ""; 
                return;
            }

            var age = today.getFullYear() - dob.getFullYear();
            var m = today.getMonth() - dob.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                age--;
                var months = 12 + m;
                if(today.getDate() < dob.getDate()) months--;
            } else {
                var months = m;
            }

            var pesanHtml = '<strong>Usia Saat Ini:</strong> ' + age + ' Tahun ' + months + ' Bulan.';
            var kelasWarna = "bg-blue-50 border border-blue-200 text-blue-800";

            if (age < 5) {
                kelasWarna = "bg-red-50 border border-red-200 text-red-800";
                pesanHtml += '<br><span class="font-bold">⛔ Belum Cukup Umur (Minimal 5 Tahun).</span>';
                kategoriSelect.value = ""; 
            } 
            else if (age > 18) {
                kelasWarna = "bg-red-50 border border-red-200 text-red-800";
                pesanHtml += '<br><span class="font-bold">⛔ Usia Melebihi Batas Akademi (Maksimal 18 Tahun).</span>';
                kategoriSelect.value = ""; 
            }
            else {
                // Tentukan suffix gender: jika belum pilih jenis kelamin, default-kan ke Putra dulu
                var genderSuffix = (jkInput === "Perempuan") ? "Putri" : "Putra";
                var kuBase = "";
                
                if (age <= 10) { kuBase = "KU-10"; } 
                else if (age <= 12) { kuBase = "KU-12"; } 
                else if (age <= 14) { kuBase = "KU-14"; } 
                else if (age <= 16) { kuBase = "KU-16"; } 
                else { kuBase = "KU-18"; }
                
                var nilaiFinal = kuBase + " " + genderSuffix;
                kategoriSelect.value = nilaiFinal;

                pesanHtml += '<br><span class="text-green-700 font-bold">✅ Rekomendasi Sistem: Masuk ' + nilaiFinal + '</span>';
            }

            infoDiv.className = "mt-2 text-sm p-2 rounded " + kelasWarna;
            infoDiv.innerHTML = pesanHtml;
            infoDiv.classList.remove('hidden');
        }

        // ⚡ PASANG DI KEDUA ELEMENT: Biar saling memicu update secara real-time
        document.getElementById('tanggal_lahir').addEventListener('change', hitungKategoriOtomatis);
        document.querySelector('select[name="jenis_kelamin"]').addEventListener('change', hitungKategoriOtomatis);

    </script>

    {{-- TAMBAHKAN SCRIPT JQUERY UNTUK AJAX --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Kita bidik input 'no_hp_orang_tua'
            $('input[name="no_hp_orang_tua"]').on('blur', function() {
                var wa_diketik = $(this).val();

                // Pastikan admin mengetik sesuatu (minimal 9 angka untuk nomor HP)
                if(wa_diketik.length > 8) { 
                    $.ajax({
                        url: "{{ route('atlet.checkWa') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            no_hp: wa_diketik // Kirim variabel no_hp ke controller
                        },
                        success: function(response) {
                            if(response.status == 'ditemukan') {
                                // Jika nomor HP sudah ada di DB (kakaknya sudah daftar)
                                // Isi otomatis kolom 'nama_orang_tua'
                                $('input[name="nama_orang_tua"]').val(response.nama_orang_tua);
                                
                                // Kunci kolom 'nama_orang_tua' agar ejaannya tidak diubah
                                $('input[name="nama_orang_tua"]').prop('readonly', true);
                                $('input[name="nama_orang_tua"]').addClass('bg-gray-100 cursor-not-allowed');

                                // Beri tahu admin
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Data Ditemukan!',
                                    text: 'Nama Orang Tua ("' + response.nama_orang_tua + '") otomatis diisi dari data atlet sebelumnya.',
                                    confirmButtonColor: '#2563eb', // Warna biru senada dengan tombol Tailwind-mu
                                    confirmButtonText: 'Baik, Lanjutkan',
                                    background: '#ffffff',
                                    backdrop: `rgba(0,0,123,0.1)` // Efek redup kebiruan di background
                                });
                            } else {
                                // Jika nomor HP baru, pastikan kolom kosong dan bisa diketik
                                $('input[name="nama_orang_tua"]').prop('readonly', false);
                                $('input[name="nama_orang_tua"]').removeClass('bg-gray-100 cursor-not-allowed');
                            }
                        },
                        error: function(xhr) {
                            console.log(xhr.responseText); // Untuk cek error di console browser
                        }
                    });
                }
            });
        });
    </script>
</x-app-layout>