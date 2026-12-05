<x-app-layout>
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white shadow-md rounded-xl border border-gray-100 overflow-hidden">
                <div class="p-3 sm:p-4 text-gray-900">

                    {{-- Tampilkan Error Validasi --}}
                    @if ($errors->any())
                        <div class="mb-3 bg-red-50 border border-red-300 text-red-700 px-3 py-2 rounded-lg text-xs">
                            <strong class="font-semibold">Terjadi Kesalahan!</strong>
                            <ul class="mt-1 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pelatih.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

                            {{-- KOLOM KIRI: FOTO PROFIL & AKUN LOGIN --}}
                            <div class="lg:col-span-3 space-y-3">
                                {{-- Foto Profil --}}
                                <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 flex flex-col items-center">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2 w-full text-center">Foto Profil</label>

                                    <div class="relative w-32 h-40 bg-white border-2 border-dashed border-gray-300 rounded-lg overflow-hidden flex items-center justify-center mb-2.5 shadow-sm">
                                        <img id="preview-img" src="#" alt="Preview" class="w-full h-full object-cover hidden">
                                        <span id="preview-text" class="text-xs text-gray-400 text-center px-2">Belum ada foto</span>
                                    </div>

                                    <input type="file" name="foto_profil" id="foto_input"
                                        class="block w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                                        onchange="previewImage(this)">

                                    <button type="button" id="btn-batal-foto" onclick="resetFoto()" class="mt-1.5 text-xs text-red-600 hover:text-red-800 font-medium hidden">
                                        × Batalkan Foto
                                    </button>
                                </div>

                                {{-- Akun Login --}}
                                <div class="bg-blue-50/80 p-3 rounded-lg border border-blue-200 space-y-2.5">
                                    <h3 class="text-xs font-bold text-blue-800 uppercase tracking-wider flex items-center gap-1">
                                        🔐 Akun Login (Wajib)
                                    </h3>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Email Login <span class="text-red-500">*</span></label>
                                        <input type="email" name="email" value="{{ old('email') }}" class="h-9 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="contoh: coach.budi@gmail.com" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                                        <input type="password" name="password" class="h-9 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Minimal 8 karakter" required>
                                    </div>
                                </div>
                            </div>

                            {{-- KOLOM KANAN: BIODATA COACH --}}
                            <div class="lg:col-span-9 space-y-3">

                                <div>
                                    <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-2 border-b border-gray-200 pb-1">A. Biodata Lengkap Coach</h3>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-2.5">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Nama lengkap beserta gelar (jika ada)" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Lisensi Melatih <span class="text-gray-400">(Opsional)</span></label>
                                            <input type="text" name="lisensi" value="{{ old('lisensi') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Contoh: Lisensi C Perbasi Jawa Timur">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-2.5">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Contoh: Kediri" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                            <p class="text-[10px] text-green-600 mt-0.5">*Min. 17 tahun.</p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">No. WhatsApp <span class="text-red-500">*</span></label>
                                            <input type="number" name="no_hp" value="{{ old('no_hp') }}" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="08xxxxxxxxxx" required>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-gray-400">(Opsional)</span></label>
                                        <textarea name="alamat" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-1.5" placeholder="Masukkan alamat domisili saat ini...">{{ old('alamat') }}</textarea>
                                    </div>
                                </div>

                                <div>
                                    <h3 class="font-bold text-xs text-blue-700 uppercase tracking-wide mb-2 border-b border-gray-200 pb-1">B. Fokus Kelas & Status</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Kategori Umur Latihan <span class="text-red-500">*</span></label>
                                            <select name="kategori_fokus" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                <option value="" disabled selected>-- Pilih Kategori Umur --</option>
                                                <option value="KU-10" {{ old('kategori_fokus') == 'KU-10' ? 'selected' : '' }}>KU-10</option>
                                                <option value="KU-12" {{ old('kategori_fokus') == 'KU-12' ? 'selected' : '' }}>KU-12</option>
                                                <option value="KU-14" {{ old('kategori_fokus') == 'KU-14' ? 'selected' : '' }}>KU-14</option>
                                                <option value="KU-16" {{ old('kategori_fokus') == 'KU-16' ? 'selected' : '' }}>KU-16</option>
                                                <option value="Umum" {{ old('kategori_fokus') == 'Umum' ? 'selected' : '' }}>Umum / Semuanya</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Gender Fokus Latihan <span class="text-red-500">*</span></label>
                                            <select name="gender_fokus" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                                                <option value="" disabled selected>-- Pilih Fokus Gender --</option>
                                                <option value="Putra" {{ old('gender_fokus') == 'Putra' ? 'selected' : '' }}>Putra</option>
                                                <option value="Putri" {{ old('gender_fokus') == 'Putri' ? 'selected' : '' }}>Putri</option>
                                                <option value="Campuran" {{ old('gender_fokus') == 'Campuran' ? 'selected' : '' }}>Campuran (Putra & Putri)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                                            <select name="status" class="h-9 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                                <option value="Aktif" selected>Aktif</option>
                                                <option value="Non-Aktif">Non-Aktif</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- TOMBOL AKSI --}}
                                <div class="flex justify-end items-center gap-2 pt-2 border-t border-gray-100">
                                    <a href="{{ route('pelatih.index') }}" class="h-9 px-4 bg-gray-100 border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-wide hover:bg-gray-200 inline-flex items-center transition">
                                        Batal
                                    </a>
                                    <button type="submit" class="h-9 px-5 bg-blue-600 rounded-lg font-semibold text-xs text-white uppercase tracking-wide hover:bg-blue-700 shadow-sm inline-flex items-center transition">
                                        Simpan Data
                                    </button>
                                </div>

                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT PREVIEW FOTO --}}
    <script>
        function previewImage(input) {
            var preview = document.getElementById('preview-img');
            var previewText = document.getElementById('preview-text');
            var btnBatal = document.getElementById('btn-batal-foto');

            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    previewText.classList.add('hidden');
                    btnBatal.classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function resetFoto() {
            document.getElementById('foto_input').value = ""; 
            document.getElementById('preview-img').classList.add('hidden'); 
            document.getElementById('preview-text').classList.remove('hidden'); 
            document.getElementById('btn-batal-foto').classList.add('hidden'); 
        }
    </script>
</x-app-layout>