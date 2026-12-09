<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Keuangan & SPP') }}
</h2>
</x-slot>

    {{-- JAVASCRIPT: HITUNG TOTAL --}}
    <script>
        function hitungTotal() {
            let checkboxes = document.querySelectorAll('.tagihan-checkbox:checked');
            let total = 0;
            let count = 0;

            checkboxes.forEach((checkbox) => {
                total += parseInt(checkbox.getAttribute('data-nominal'));
                count++;
            });

            // Update Teks
            document.getElementById('total-bayar').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
            document.getElementById('info-item').innerText = count + ' Bulan Dipilih';

            // Tampilkan/Sembunyikan Panel Bawah
            let paySection = document.getElementById('payment-section');
            if (count > 0) {
                paySection.classList.remove('hidden');
            } else {
                paySection.classList.add('hidden');
            }
        }
</script>

    <div class="w-full h-[calc(100vh-5.75rem)] flex flex-col gap-3 overflow-hidden">

        @if(session('success') || session('error'))
            <div class="shrink-0 rounded-lg border px-4 py-2.5 text-xs sm:text-sm font-semibold {{ session('success') ? 'border-green-200 bg-green-50 text-green-800' : 'border-red-200 bg-red-50 text-red-800' }}">
                {{ session('success') ?? session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 h-full min-h-0">

            {{-- ==================================================== --}}
            {{-- KOLOM KIRI: FORM TAGIHAN (RINGKAS & BELUM LUNAS DI ATAS) --}}
            {{-- ==================================================== --}}
            <form action="{{ route('atlet.pembayaran.bulk') }}" method="POST" class="lg:col-span-5 flex flex-col h-full min-h-0 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                @csrf

                {{-- 1. HEADER --}}
                <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center gap-2 bg-white shrink-0">
                    <h3 class="font-bold text-gray-800 text-base">Daftar Tagihan</h3>
                    <div class="flex items-center gap-2">
                        @if($tagihan_belum->count() > 1)
                            <button type="button" onclick="toggleSemuaTagihan()"
                                class="text-[11px] font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                Pilih Semua
                            </button>
                        @endif
                        @if($tagihan_belum->count() > 0)
                            <span class="bg-red-50 text-red-600 text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-red-100">
                                {{ $tagihan_belum->count() }} Belum Lunas
                            </span>
                        @endif
                    </div>
                </div>

                @php
                    $tagihanSorted = $semua_tagihan->sortBy(function ($t) {
                        return match($t->status) {
                            'Belum Lunas' => 0,
                            'Menunggu Verifikasi' => 1,
                            default => 2,
                        };
                    });
                @endphp

                {{-- 2. LIST TAGIHAN (SCROLLABLE & RINGKAS) --}}
                <div class="flex-1 overflow-y-auto p-3.5 space-y-2 bg-gray-50/40">
                    @forelse($tagihanSorted as $tagihan)
                        @php
                            $isLunas = $tagihan->status == 'Lunas';
                            $isPending = $tagihan->status == 'Menunggu Verifikasi';
                            $isBelum = $tagihan->status == 'Belum Lunas';
                        @endphp

                        <div class="relative bg-white px-3.5 py-2.5 rounded-xl border transition-all flex items-center gap-3 select-none
                            {{ $isLunas ? 'border-green-200 bg-green-50/30' : '' }}
                            {{ $isPending ? 'border-yellow-200 bg-yellow-50/30' : '' }}
                            {{ $isBelum ? 'border-gray-200 hover:border-blue-400 cursor-pointer shadow-sm' : '' }}"
                            @if($isBelum) onclick="document.getElementById('chk-{{ $tagihan->id }}').click()" @endif
                        >
                            {{-- Checkbox / Ikon Status --}}
                            <div class="flex-shrink-0">
                                @if($isLunas)
                                    <div class="w-5 h-5 bg-green-500 rounded-full flex items-center justify-center text-white shadow-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                @elseif($isPending)
                                    <div class="w-5 h-5 bg-yellow-400 rounded-full flex items-center justify-center text-white shadow-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                @else
                                    <input type="checkbox" name="tagihan_ids[]" value="{{ $tagihan->id }}"
                                           id="chk-{{ $tagihan->id }}"
                                           data-nominal="{{ $tagihan->nominal }}"
                                           onclick="event.stopPropagation(); hitungTotal()"
                                           class="tagihan-checkbox w-5 h-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500 cursor-pointer">
                                @endif
                            </div>

                            {{-- Info Bulan --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <h4 class="text-sm font-bold text-gray-800 truncate">
                                        {{ \Carbon\Carbon::create()->month($tagihan->bulan)->translatedFormat('F') }} {{ $tagihan->tahun }}
                                    </h4>
                                    <span class="text-[10px] font-semibold uppercase tracking-wide text-gray-400 shrink-0">{{ $tagihan->jenis_tagihan ?? 'SPP' }}</span>
                                </div>
                                <p class="text-[11px] text-gray-500 truncate">{{ $tagihan->atlet->nama_lengkap ?? 'Atlet' }}</p>
                            </div>

                            {{-- Nominal & Badge --}}
                            <div class="text-right shrink-0">
                                <p class="text-sm font-bold text-gray-800 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
                                </p>
                                @if($isLunas)
                                    <span class="text-[10px] text-green-700 font-bold bg-green-100 px-1.5 py-0.5 rounded">LUNAS</span>
                                @elseif($isPending)
                                    <span class="text-[10px] text-yellow-700 font-bold bg-yellow-100 px-1.5 py-0.5 rounded">DIPROSES</span>
                                @else
                                    <span class="text-[10px] text-red-600 font-semibold bg-red-50 px-1.5 py-0.5 rounded">Belum Bayar</span>
                                @endif
                            </div>
                        </div>

                    @empty
                        <div class="h-36 flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-200 rounded-xl">
                            <p class="text-sm">Data tagihan belum tersedia.</p>
                        </div>
                    @endforelse
                </div>

                {{-- 3. PANEL PEMBAYARAN --}}
                <div id="payment-section" class="hidden border-t border-gray-200 bg-white p-3 animate-fade-in-up shrink-0">
                    <div class="flex items-center justify-between bg-gray-900 text-white px-4 py-3 rounded-xl shadow-md">
                        <div>
                            <p class="text-[11px] text-gray-400" id="info-item">0 Bulan Dipilih</p>
                            <h4 class="text-lg font-bold text-green-400 tabular-nums" id="total-bayar">Rp 0</h4>
                        </div>
                        <button type="submit" class="bg-green-600 hover:bg-green-500 text-white text-xs sm:text-sm font-bold py-2 px-4 rounded-lg transition shadow-md flex items-center gap-1.5 whitespace-nowrap">
                            <span>Bayar Sekarang</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </div>
            </form>


            {{-- ==================================================== --}}
            {{-- KOLOM KANAN: RIWAYAT PEMBAYARAN (RAPI TANPA WRAP BERLEBIH) --}}
            {{-- ==================================================== --}}
            <div class="lg:col-span-7 flex flex-col h-full min-h-0 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-100 bg-white shrink-0">
                    <h3 class="font-bold text-gray-800 text-base">Riwayat Pembayaran</h3>
                </div>

                <div class="flex-1 overflow-auto">
                    <table class="w-full text-xs sm:text-sm text-left text-gray-600">
                        <thead class="text-[11px] text-gray-600 uppercase bg-gray-50 sticky top-0 border-b border-gray-100">
                            <tr>
                                <th class="px-3 py-2.5 whitespace-nowrap">Atlet / Bulan</th>
                                <th class="px-3 py-2.5 whitespace-nowrap">Tanggal</th>
                                <th class="px-3 py-2.5 whitespace-nowrap">Metode</th>
                                <th class="px-3 py-2.5 text-right whitespace-nowrap">Nominal</th>
                                <th class="px-3 py-2.5 text-center whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($history_bayar as $history)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-3 py-2.5">
                                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-400 truncate max-w-[140px]">{{ $history->atlet->nama_lengkap ?? 'Atlet' }}</span>
                                        <span class="font-bold text-gray-800 whitespace-nowrap">{{ \Carbon\Carbon::create()->month($history->bulan)->translatedFormat('F') }} {{ $history->tahun }}</span>
                                    </td>
                                    <td class="px-3 py-2.5 text-xs whitespace-nowrap text-gray-500">
                                        {{ $history->tanggal_lunas ? \Carbon\Carbon::parse($history->tanggal_lunas)->translatedFormat('d M Y') : $history->updated_at->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="px-3 py-2.5 text-xs text-gray-600">
                                        {{ !empty($history->metode_pembayaran) ? $history->metode_pembayaran : ($history->bukti_pembayaran ? 'Transfer Bank' : 'Manual / Admin') }}
                                    </td>
                                    <td class="px-3 py-2.5 text-right font-bold text-gray-800 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($history->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                        <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full border border-green-200">
                                            LUNAS
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                                        Belum ada riwayat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        function toggleSemuaTagihan() {
            const boxes = Array.from(document.querySelectorAll('.tagihan-checkbox'));
            if (!boxes.length) return;
            const allChecked = boxes.every(cb => cb.checked);
            boxes.forEach(cb => { cb.checked = !allChecked; });
            hitungTotal();
        }
    </script>

    {{-- Script Animasi CSS Sederhana --}}
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.3s ease-out forwards;
        }
</style>
</x-app-layout>
