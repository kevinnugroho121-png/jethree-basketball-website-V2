<x-app-layout>
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white shadow-md rounded-xl border border-gray-100 overflow-hidden">
                <div class="p-3 text-gray-900">

                    {{-- Tampilkan Error Validasi --}}
                    @if ($errors->any())
                        <div class="mb-3 bg-red-50 border border-red-300 text-red-700 px-3 py-2 rounded-lg text-xs">
                            <strong class="font-semibold">Gagal Menyimpan!</strong>
                            <ul class="mt-1 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- FORM EDIT (WAJIB ADA ENCTYPE UNTUK FOTO) --}}
                    <form action="{{ route('atlet.update', $atlet->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

                            {{-- KOLOM KIRI: FOTO PROFIL & EMAIL LOGIN --}}
                            <div class="lg:col-span-3 space-y-2.5">
                                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 flex flex-col items-center">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 w-full text-center">Foto Profil</label>

                                    <div class="w-32 h-40 bg-white border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center overflow-hidden relative mb-2.5 shadow-sm">
                                        <img id="preview-foto"
                                             src="{{ $atlet->foto_profil ? asset('storage/' . $atlet->foto_profil) : '#' }}"
                                             alt="Preview Foto"
                                             class="absolute inset-0 w-full h-full object-cover {{ $atlet->foto_profil ? '' : 'hidden' }}">

                                        <div id="placeholder-foto" class="text-center p-2 {{ $atlet->foto_profil ? 'hidden' : '' }}">
                                            <svg class="mx-auto h-8 w-8 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <p class="mt-1 text-[11px] text-gray-500">Belum ada foto</p>
                                        </div>
                                    </div>

                                    <input type="file" name="foto_profil" accept="image/*"
                                           class="block w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                                           onchange="previewImage(event)">
                                    <p class="text-[11px] text-gray-500 mt-1.5 text-center">*Upload foto baru untuk mengganti.</p>
                                </div>

                                {{-- Email Login (Read Only) --}}
                                <div class="bg-yellow-50/80 p-3 rounded-lg border border-yellow-200 space-y-1.5">
                                    <div class="text-xs font-bold text-gray-700 uppercase tracking-wider">📧 Email Login</div>
                                    <input type="text" value="{{ $atlet->user->email ?? 'Akun belum terhubung' }}" disabled
                                        class="h-8 w-full rounded-md text-xs border-gray-300 bg-gray-100 text-gray-600 cursor-not-allowed">
                                    <p class="text-[10px] text-gray-500 leading-snug">
                                        * Email/password hanya bisa diubah oleh Atlet di menu profil, atau buat akun baru.
                                    </p>
                                </div>
                            </div>

                            {{-- KOLOM KANAN: FORM BIODATA --}}
                            <div class="lg:col-span-9 space-y-2.5">

                                {{-- BAGIAN A: DATA DIRI --}}
                                <div>
                                    <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-1.5 border-b border-gray-200 pb-1">
                                        A. Data Diri Atlet (Mode Edit: {{ $atlet->nama_lengkap }})
                                    </h3>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5 mb-2">
                                        <div>
                                            <label for="nama_lengkap" class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $atlet->nama_lengkap) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                        </div>
                                        <div>
                                            <label for="nama_panggilan" class="block text-xs font-medium text-gray-700 mb-1">Nama Panggilan</label>
                                            <input type="text" name="nama_panggilan" value="{{ old('nama_panggilan', $atlet->nama_panggilan) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        </div>
                                        <div>
                                            <label for="jenis_kelamin" class="block text-xs font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                                            <select name="jenis_kelamin" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                                <option value="Laki-laki" {{ $atlet->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="Perempuan" {{ $atlet->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5 mb-2">
                                        <div>
                                            <label for="tempat_lahir" class="block text-xs font-medium text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $atlet->tempat_lahir) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                        </div>
                                        <div>
                                            <label for="tanggal_lahir" class="block text-xs font-medium text-gray-700 mb-1">Tanggal Lahir 🔒</label>
                                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $atlet->tanggal_lahir) }}"
                                                   class="h-9 block w-full rounded-md border-gray-200 bg-gray-100 text-gray-500 cursor-not-allowed shadow-sm text-sm"
                                                   readonly title="Tanggal lahir tidak dapat diubah sembarangan">
                                        </div>
                                        <div>
                                            <label for="no_hp_atlet" class="block text-xs font-medium text-gray-700 mb-1">No. HP Atlet (WA)</label>
                                            <input type="text" name="no_hp_atlet" value="{{ old('no_hp_atlet', $atlet->no_hp_atlet) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="alamat" class="block text-xs font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                        <textarea name="alamat" rows="1" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-1.5">{{ old('alamat', $atlet->alamat) }}</textarea>
                                    </div>
                                </div>

                                {{-- BAGIAN B (SEKOLAH) & D (ORANG TUA) SEJAJAR --}}
                                <div class="grid grid-cols-1 xl:grid-cols-2 gap-3">
                                    <div>
                                        <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-1.5 border-b border-gray-200 pb-1">B. Data Sekolah</h3>
                                        <div class="grid grid-cols-2 gap-2.5">
                                            <div>
                                                <label for="jenjang_sekolah" class="block text-xs font-medium text-gray-700 mb-1">Jenjang <span class="text-red-500">*</span></label>
                                                <select name="jenjang_sekolah" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                    <option value="SD" {{ (old('jenjang_sekolah', $atlet->jenjang_sekolah) == 'SD') ? 'selected' : '' }}>SD / MI</option>
                                                    <option value="SMP" {{ (old('jenjang_sekolah', $atlet->jenjang_sekolah) == 'SMP') ? 'selected' : '' }}>SMP / MTs</option>
                                                    <option value="SMA" {{ (old('jenjang_sekolah', $atlet->jenjang_sekolah) == 'SMA') ? 'selected' : '' }}>SMA / SMK / MA</option>
                                                    <option value="Kuliah" {{ (old('jenjang_sekolah', $atlet->jenjang_sekolah) == 'Kuliah') ? 'selected' : '' }}>Kuliah</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label for="nama_sekolah" class="block text-xs font-medium text-gray-700 mb-1">Nama Sekolah <span class="text-red-500">*</span></label>
                                                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $atlet->nama_sekolah) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-1.5 border-b border-gray-200 pb-1">D. Data Orang Tua / Wali</h3>
                                        <div class="grid grid-cols-2 gap-2.5">
                                            <div>
                                                <label for="nama_orang_tua" class="block text-xs font-medium text-gray-700 mb-1">Nama Orang Tua <span class="text-red-500">*</span></label>
                                                <input type="text" name="nama_orang_tua" value="{{ old('nama_orang_tua', $atlet->nama_orang_tua) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                            </div>
                                            <div>
                                                <label for="no_hp_orang_tua" class="block text-xs font-medium text-gray-700 mb-1">No. HP Ortu (WA) <span class="text-red-500">*</span></label>
                                                <input type="text" name="no_hp_orang_tua" value="{{ old('no_hp_orang_tua', $atlet->no_hp_orang_tua) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- BAGIAN C: DATA AKADEMI --}}
                                <div>
                                    <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-1.5 border-b border-gray-200 pb-1">C. Data Akademi (Basket)</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                                        <div>
                                            <label for="kategori" class="block text-xs font-medium text-gray-700 mb-1">Kategori Kelompok Umur <span class="text-red-500">*</span></label>
                                            <select name="kategori" id="kategori_umur" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                <option value="">-- Pilih Kategori --</option>
                                                @if(!in_array($atlet->kategori, ['KU-10 Putra', 'KU-10 Putri', 'KU-12 Putra', 'KU-12 Putri', 'KU-14 Putra', 'KU-14 Putri', 'KU-16 Putra', 'KU-16 Putri', 'KU-18 Putra', 'KU-18 Putri']))
                                                    <option value="{{ $atlet->kategori }}" selected>{{ $atlet->kategori }} (Data Lama - Harap Ubah!)</option>
                                                @endif
                                                @foreach(['KU-10 Putra', 'KU-10 Putri', 'KU-12 Putra', 'KU-12 Putri', 'KU-14 Putra', 'KU-14 Putri', 'KU-16 Putra', 'KU-16 Putri', 'KU-18 Putra', 'KU-18 Putri'] as $katOption)
                                                    <option value="{{ $katOption }}" {{ old('kategori', $atlet->kategori) == $katOption ? 'selected' : '' }}>
                                                        {{ $katOption }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label for="posisi" class="block text-xs font-medium text-gray-700 mb-1">Posisi Bermain</label>
                                            <select name="posisi" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                                <option value="Belum Ditentukan">-- Pilih Posisi --</option>
                                                <option value="Point Guard" {{ $atlet->posisi == 'Point Guard' ? 'selected' : '' }}>Point Guard (PG)</option>
                                                <option value="Shooting Guard" {{ $atlet->posisi == 'Shooting Guard' ? 'selected' : '' }}>Shooting Guard (SG)</option>
                                                <option value="Small Forward" {{ $atlet->posisi == 'Small Forward' ? 'selected' : '' }}>Small Forward (SF)</option>
                                                <option value="Power Forward" {{ $atlet->posisi == 'Power Forward' ? 'selected' : '' }}>Power Forward (PF)</option>
                                                <option value="Center" {{ $atlet->posisi == 'Center' ? 'selected' : '' }}>Center (C)</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label for="status" class="block text-xs font-medium text-gray-700 mb-1">Status Keanggotaan <span class="text-red-500">*</span></label>
                                            <select name="status" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                <option value="Aktif" {{ $atlet->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Non-Aktif" {{ $atlet->status == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                                <option value="Keluar" {{ $atlet->status == 'Keluar' ? 'selected' : '' }}>Keluar</option>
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
                                        Update Data Atlet
                                    </button>
                                </div>

                            </div> {{-- End Kolom Kanan --}}
                        </div> {{-- End Grid --}}
                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT: PREVIEW FOTO EDIT & AUTO UPDATE GENDER KATEGORI --}}
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if(file) {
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

        // ⚡ BARU: Logika pengubah suffix Kategori mengikuti dropdown Jenis Kelamin
        document.querySelector('select[name="jenis_kelamin"]').addEventListener('change', function() {
            const kategoriSelect = document.getElementById('kategori_umur');
            const nilaiSekarang = kategoriSelect.value;
            
            if (nilaiSekarang) {
                // Pecah teks (Contoh: "KU-12 Putra" diambil bagian "KU-12" nya saja)
                const kuBase = nilaiSekarang.split(' ')[0]; 
                const suffixBaru = (this.value === "Perempuan") ? "Putri" : "Putra";
                
                // Set nilai final baru ke dropdown kategori secara instan
                kategoriSelect.value = kuBase + " " + suffixBaru;
            }
        });
    </script>
</x-app-layout>