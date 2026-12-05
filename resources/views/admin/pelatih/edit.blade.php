<x-app-layout>
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white shadow-md rounded-xl border border-gray-100 overflow-hidden">
                <div class="p-3 sm:p-4 text-gray-900">

                    <form action="{{ route('pelatih.update', $pelatih->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

                            {{-- KOLOM KIRI: FOTO PROFIL & INFO AKUN --}}
                            <div class="lg:col-span-3 space-y-2.5">
                                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 flex flex-col items-center">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 w-full text-center">Foto Profil</label>

                                    <div class="relative w-32 h-40 bg-white rounded-lg overflow-hidden border-2 border-dashed border-gray-300 flex items-center justify-center mb-2.5 shadow-sm">
                                        @if($pelatih->foto_profil)
                                            <img id="preview-img" src="{{ asset('storage/' . $pelatih->foto_profil) }}" class="w-full h-full object-cover">
                                            <span id="preview-text" class="text-xs text-gray-400 text-center px-1 hidden">No Foto</span>
                                        @else
                                            <img id="preview-img" src="#" class="w-full h-full object-cover hidden">
                                            <span id="preview-text" class="text-xs text-gray-400 text-center px-1">No Foto</span>
                                        @endif
                                    </div>

                                    <input type="file" name="foto_profil" id="foto_input"
                                        class="block w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                                        onchange="previewImage(this)">
                                    <p class="text-[11px] text-gray-500 mt-1.5 text-center">Format: JPG/PNG, Max 2MB.</p>

                                    @if($pelatih->foto_profil)
                                        <div class="mt-2">
                                            <label class="inline-flex items-center cursor-pointer">
                                                <input type="checkbox" name="hapus_foto" value="1" id="hapus_foto_checkbox" class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500" onchange="toggleHapusFoto()">
                                                <span class="ml-1.5 text-xs text-red-600 font-semibold hover:text-red-800">🗑️ Hapus Foto</span>
                                            </label>
                                        </div>
                                    @endif
                                </div>

                                {{-- Info Akun --}}
                                <div class="bg-yellow-50/80 p-3 rounded-lg border border-yellow-200 space-y-1.5">
                                    <div class="text-xs font-bold text-gray-700 uppercase tracking-wider">🔐 Akun Login</div>
                                    <input type="text" value="{{ $pelatih->user->email ?? 'Tidak terhubung akun' }}" disabled
                                        class="h-8 w-full rounded-md text-xs border-gray-300 bg-gray-100 text-gray-600 cursor-not-allowed">
                                    <p class="text-[10px] text-gray-500 leading-snug">
                                        * Jika Coach lupa password, reset melalui menu User.
                                    </p>
                                </div>
                            </div>

                            {{-- KOLOM KANAN: FORM EDIT BIODATA --}}
                            <div class="lg:col-span-9 space-y-3">

                                <div>
                                    <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-2 border-b border-gray-200 pb-1">
                                        A. Edit Biodata Coach ({{ $pelatih->nama_lengkap }})
                                    </h3>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-2.5">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pelatih->nama_lengkap) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Lisensi Melatih</label>
                                            <input type="text" name="lisensi" value="{{ old('lisensi', $pelatih->lisensi) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Contoh: Lisensi C Perbasi Jawa Timur">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-2.5">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $pelatih->tempat_lahir) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pelatih->tanggal_lahir) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">No. WhatsApp <span class="text-red-500">*</span></label>
                                            <input type="number" name="no_hp" value="{{ old('no_hp', $pelatih->no_hp) }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                        <textarea name="alamat" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-1.5">{{ old('alamat', $pelatih->alamat) }}</textarea>
                                    </div>
                                </div>

                                <div>
                                    <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-2 border-b border-gray-200 pb-1">B. Fokus Kelas & Status</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Kategori Umur Latihan <span class="text-red-500">*</span></label>
                                            <select name="kategori_fokus" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                <option value="KU-10" {{ old('kategori_fokus', $pelatih->kategori_fokus) == 'KU-10' ? 'selected' : '' }}>KU-10</option>
                                                <option value="KU-12" {{ old('kategori_fokus', $pelatih->kategori_fokus) == 'KU-12' ? 'selected' : '' }}>KU-12</option>
                                                <option value="KU-14" {{ old('kategori_fokus', $pelatih->kategori_fokus) == 'KU-14' ? 'selected' : '' }}>KU-14</option>
                                                <option value="KU-16" {{ old('kategori_fokus', $pelatih->kategori_fokus) == 'KU-16' ? 'selected' : '' }}>KU-16</option>
                                                <option value="Umum" {{ old('kategori_fokus', $pelatih->kategori_fokus) == 'Umum' ? 'selected' : '' }}>Umum / Semuanya</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Gender Fokus Latihan <span class="text-red-500">*</span></label>
                                            <select name="gender_fokus" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                <option value="Putra" {{ old('gender_fokus', $pelatih->gender_fokus) == 'Putra' ? 'selected' : '' }}>Putra</option>
                                                <option value="Putri" {{ old('gender_fokus', $pelatih->gender_fokus) == 'Putri' ? 'selected' : '' }}>Putri</option>
                                                <option value="Campuran" {{ old('gender_fokus', $pelatih->gender_fokus) == 'Campuran' ? 'selected' : '' }}>Campuran (Putra & Putri)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                                            <select name="status" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                                <option value="Aktif" {{ $pelatih->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Non-Aktif" {{ $pelatih->status == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- TOMBOL AKSI --}}
                                <div class="flex justify-end items-center gap-2 pt-2 border-t border-gray-100">
                                    <a href="{{ route('pelatih.index') }}" class="h-9 px-4 bg-gray-100 border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-wide hover:bg-gray-200 inline-flex items-center transition">
                                        Batal
                                    </a>
                                    <button type="submit" class="h-9 px-5 bg-green-600 rounded-lg font-semibold text-xs text-white uppercase tracking-wide hover:bg-green-700 shadow-sm inline-flex items-center transition">
                                        Simpan Perubahan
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
        function previewImage(input) {
            var preview = document.getElementById('preview-img');
            var previewText = document.getElementById('preview-text');
            var hapusCheckbox = document.getElementById('hapus_foto_checkbox');
            
            // Kalau user pilih foto baru, uncheck hapus foto otomatis
            if(hapusCheckbox) hapusCheckbox.checked = false;

            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    previewText.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function toggleHapusFoto() {
            var checkbox = document.getElementById('hapus_foto_checkbox');
            var preview = document.getElementById('preview-img');
            var previewText = document.getElementById('preview-text');
            var input = document.getElementById('foto_input');

            if (checkbox.checked) {
                // Jika dicentang Hapus, sembunyikan foto, reset input file
                input.value = ""; 
                preview.classList.add('hidden');
                previewText.classList.remove('hidden');
                previewText.innerText = "Akan Dihapus";
                previewText.classList.add('text-red-500', 'font-bold');
            } else {
                // Jika batal hapus (uncheck), kembalikan (ini refresh sederhana)
                // Idealnya simpan src lama di variabel, tapi reload halaman juga cukup jika user bingung.
                previewText.innerText = "No Foto";
                previewText.classList.remove('text-red-500', 'font-bold');
                // Note: Gambar asli baru balik kalau halaman direfresh, tapi fungsi hapus sudah batal.
            }
        }
    </script>
</x-app-layout>