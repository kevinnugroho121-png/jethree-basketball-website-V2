<x-app-layout>
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white overflow-hidden shadow-md rounded-xl border border-gray-100">

                {{-- Header Card Ringkas --}}
                <div class="px-4 py-2.5 border-b border-gray-100 bg-gray-50 flex items-center justify-between gap-2">
                    <span class="text-sm font-bold text-gray-800">📢 Buat Pengumuman Baru (Broadcast)</span>
                    <a href="{{ route('notifikasi.index') }}" class="h-8 px-3 bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 text-xs font-semibold rounded-lg transition inline-flex items-center whitespace-nowrap">
                        &laquo; Kembali
                    </a>
                </div>

                <div class="p-4 text-gray-900">

                    {{-- MENAMPILKAN ERROR (JIKA ADA) --}}
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 px-3.5 py-2.5 text-sm rounded">
                            <strong class="font-bold">Gagal Mengirim!</strong>
                            <ul class="mt-1 list-disc list-inside text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('notifikasi.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            {{-- 1. TARGET PENERIMA --}}
                            <div>
                                <label for="target_role" class="block text-xs font-bold text-gray-700 mb-1">Kirim Ke Siapa? <span class="text-red-500">*</span></label>
                                <select name="target_role" id="target_role" class="w-full h-9 rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500 cursor-pointer" required>
                                    <option value="">-- Pilih Penerima --</option>
                                    <option value="semua" {{ old('target_role') == 'semua' ? 'selected' : '' }}>📢 Semua Pengguna (Atlet, Pelatih &amp; Owner)</option>
                                    <option value="atlet" {{ old('target_role') == 'atlet' ? 'selected' : '' }}>🏃 Khusus Atlet</option>
                                    <option value="pelatih" {{ old('target_role') == 'pelatih' ? 'selected' : '' }}>👟 Khusus Pelatih</option>
                                </select>
                                <p class="text-[11px] text-gray-500 mt-1">Pesan dikirim otomatis ke dashboard masing-masing pengguna.</p>
                            </div>

                            {{-- 2. JUDUL PENGUMUMAN --}}
                            <div>
                                <label for="judul" class="block text-xs font-bold text-gray-700 mb-1">Judul Pengumuman <span class="text-red-500">*</span></label>
                                <input type="text" name="judul" id="judul" value="{{ old('judul') }}" placeholder="Contoh: Perubahan Jadwal Latihan"
                                    class="w-full h-9 rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500" required>
                            </div>
                        </div>

                        {{-- 3. ISI PESAN --}}
                        <div class="mb-4">
                            <label for="pesan" class="block text-xs font-bold text-gray-700 mb-1">Isi Pesan <span class="text-red-500">*</span></label>
                            <textarea name="pesan" id="pesan" rows="5" placeholder="Tuliskan detail pengumuman di sini..."
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-green-500 focus:ring-green-500" required>{{ old('pesan') }}</textarea>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="flex justify-end gap-2 border-t border-gray-100 pt-3">
                            <a href="{{ route('notifikasi.index') }}" class="h-9 px-4 bg-white border border-gray-300 text-gray-700 text-xs font-bold rounded-lg hover:bg-gray-100 transition inline-flex items-center">
                                Batal
                            </a>
                            <button type="submit" class="h-9 px-5 bg-blue-600 text-white text-xs sm:text-sm font-bold rounded-lg hover:bg-blue-700 shadow-sm transition inline-flex items-center gap-1.5">
                                🚀 Publikasikan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>