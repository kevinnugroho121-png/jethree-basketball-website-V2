<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Konfirmasi Pembayaran') }}
</h2>
</x-slot>

    <div class="py-0">
        <div class="w-full">
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                <div class="p-4 sm:p-5 text-gray-900">

                    @if(session('error') || $errors->any())
                        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs sm:text-sm text-red-800">
                            {{ session('error') ?? $errors->first() }}
                        </div>
                    @endif

                    {{-- HEADER RINGKAS --}}
                    <div class="flex items-center justify-between gap-3 pb-3 mb-4 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 shrink-0 bg-green-100 text-green-700 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-800 leading-tight">Rincian Pembayaran</h3>
                                <p class="text-xs text-gray-500">Cek tagihan lalu pilih Midtrans otomatis atau upload bukti transfer.</p>
                            </div>
                        </div>
                        <a href="{{ route('atlet.tagihan.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-800 whitespace-nowrap">&larr; Kembali</a>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                        {{-- KIRI: RINCIAN TAGIHAN & MIDTRANS --}}
                        <div class="lg:col-span-6 space-y-4">
                            <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2.5">Item Tagihan ({{ count($selected_tagihan) }})</h4>
                                <ul class="space-y-2 max-h-52 overflow-y-auto pr-1">
                                    @foreach($selected_tagihan as $item)
                                        <li class="flex justify-between items-center text-xs sm:text-sm border-b border-gray-200/70 last:border-0 pb-2 last:pb-0 gap-2">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="w-2 h-2 rounded-full bg-green-500 shrink-0"></span>
                                                <span class="text-gray-700 font-medium truncate">
                                                    {{ $item->atlet->nama_lengkap ?? 'Atlet' }} · {{ $item->judul_tagihan }}
                                                </span>
                                            </div>
                                            <span class="font-bold text-gray-800 tabular-nums shrink-0">Rp {{ number_format($item->nominal, 0, ',', '.') }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                {{-- TOTAL BAYAR --}}
                                <div class="border-t border-dashed border-gray-300 mt-3 pt-3 flex justify-between items-center">
                                    <span class="text-xs font-bold uppercase tracking-wide text-gray-600">Total Transfer</span>
                                    <span class="font-extrabold text-xl text-green-600 tabular-nums">Rp {{ number_format($total_bayar, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <form action="{{ route('atlet.pembayaran.midtrans') }}" method="POST">
                                @csrf
                                @foreach($selected_tagihan as $item)<input type="hidden" name="tagihan_ids[]" value="{{ $item->id }}">@endforeach
                                <button type="submit" class="w-full py-2.5 px-4 bg-green-700 text-white text-sm rounded-xl font-bold hover:bg-green-800 transition shadow-sm flex items-center justify-center gap-2">
                                    Bayar Otomatis dengan Midtrans / QRIS
                                </button>
                                <p class="text-[11px] text-gray-500 text-center mt-1.5">Status tagihan otomatis menjadi lunas setelah dikonfirmasi Midtrans.</p>
                            </form>
                        </div>

                        {{-- KANAN: UPLOAD BUKTI MANUAL --}}
                        <div class="lg:col-span-6">
                            @if(config('academy.manual_payment_qr'))
                                <div class="mb-3 rounded-xl border border-green-100 bg-green-50 p-3 text-center">
                                    <p class="text-xs font-bold text-gray-800 mb-2">Scan QR pembayaran resmi JeThree</p>
                                    <img src="{{ asset(config('academy.manual_payment_qr')) }}" alt="QR pembayaran JeThree" class="mx-auto max-h-44 rounded-lg bg-white p-1.5">
                                    <p class="mt-2 text-[11px] text-gray-600">Transfer sesuai total lalu unggah bukti di bawah.</p>
                                </div>
                            @else
                                <div class="mb-3 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-800">
                                    QR pembayaran manual belum dikonfigurasi. Anda tetap dapat mengunggah bukti transfer manual di bawah, atau pakai Midtrans di sebelah kiri.
                                </div>
                            @endif

                            <form action="{{ route('atlet.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @foreach($selected_tagihan as $item)
                                    <input type="hidden" name="tagihan_ids[]" value="{{ $item->id }}">
                                @endforeach

                                <div class="mb-3">
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Upload Bukti Transfer <span class="text-red-500">*</span></label>
                                    <label for="file-upload" class="flex flex-col items-center justify-center px-4 py-4 border-2 border-gray-300 border-dashed rounded-xl hover:bg-gray-50 hover:border-green-400 transition cursor-pointer text-center">
                                        <img id="bukti-preview" src="" alt="Preview bukti" class="hidden max-h-32 rounded-lg mb-2 object-contain border border-gray-200">
                                        <svg id="upload-icon" class="h-8 w-8 text-gray-400 mb-1" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <span class="text-xs font-bold text-green-700">Pilih Gambar Bukti Transfer</span>
                                        <span class="text-[11px] text-gray-500 mt-0.5">Hanya JPG / JPEG / PNG (kompres otomatis &le; 200 KB)</span>
                                        <input id="file-upload" name="bukti_pembayaran" type="file" accept="image/jpeg,image/png,.jpg,.jpeg,.png" class="sr-only" required onchange="previewImage(event)">
                                    </label>
                                    <p id="file-name" class="text-xs text-gray-700 font-semibold mt-1.5 hidden"></p>
                                    <p id="file-error" class="text-xs text-red-600 font-semibold mt-1 hidden"></p>
                                </div>

                                <div class="flex gap-2.5">
                                    <a href="{{ route('atlet.tagihan.index') }}" class="flex-1 py-2.5 text-center border border-gray-300 rounded-xl text-xs sm:text-sm text-gray-600 font-bold hover:bg-gray-100 transition">
                                        Batal
                                    </a>
                                    <button type="submit" class="flex-1 py-2.5 bg-green-600 text-white rounded-xl text-xs sm:text-sm font-bold hover:bg-green-700 transition shadow-sm flex items-center justify-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Kirim Bukti Bayar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const fileName = document.getElementById('file-name');
            const fileError = document.getElementById('file-error');
            const preview = document.getElementById('bukti-preview');
            const icon = document.getElementById('upload-icon');

            fileError.classList.add('hidden');
            fileError.textContent = '';

            const file = input.files && input.files[0];
            if (!file) return;

            const validTypes = ['image/jpeg', 'image/png'];
            const validExt = /\.(jpe?g|png)$/i.test(file.name);
            if (!validTypes.includes(file.type) && !validExt) {
                input.value = '';
                preview.classList.add('hidden');
                icon.classList.remove('hidden');
                fileName.classList.add('hidden');
                fileError.textContent = 'Format file harus gambar JPG, JPEG, atau PNG.';
                fileError.classList.remove('hidden');
                return;
            }

            fileName.textContent = 'File: ' + file.name + ' (' + Math.max(1, Math.round(file.size / 1024)) + ' KB)';
            fileName.classList.remove('hidden');

            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                icon.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    </script>
</x-app-layout>
