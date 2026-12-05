<x-app-layout>
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white shadow-md rounded-xl border border-gray-100 overflow-hidden">

                {{-- TOP BAR AKSI & JUDUL --}}
                <div class="px-4 py-2.5 border-b border-gray-100 bg-gray-50 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('atlet.index') }}" class="h-8 px-3 bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 rounded-lg text-xs font-semibold inline-flex items-center transition no-print">
                            &laquo; Kembali
                        </a>
                        <div>
                            <h1 class="text-sm sm:text-base font-bold uppercase tracking-wide text-gray-800 leading-tight">Formulir Biodata Atlet</h1>
                            <p class="text-[11px] text-gray-500">Sistem Informasi Manajemen Akademi Basket</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 no-print">
                        <button type="button" onclick="openPdfPreview('{{ route('atlet.pdf', $atlet->id) }}', '{{ addslashes($atlet->nama_lengkap) }}')" class="h-8 px-3.5 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 transition shadow-sm inline-flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Preview PDF A4
                        </button>

                        <a href="{{ route('atlet.edit', $atlet->id) }}" class="h-8 px-3.5 bg-yellow-400 text-gray-900 rounded-lg text-xs font-semibold hover:bg-yellow-500 transition shadow-sm inline-flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                            Edit Data
                        </a>
                    </div>
                </div>

                <div class="p-3.5 sm:p-4 text-gray-900">

                    {{-- KOTAK PERINGATAN MATERI TERTINGGAL (Jika Ada) --}}
                    @if(isset($materiTertinggal) && $materiTertinggal->count() > 0)
                        <div class="mb-3 bg-yellow-50 border-l-4 border-yellow-500 px-3.5 py-2.5 rounded-r text-xs text-yellow-900">
                            <div class="flex items-start gap-2.5">
                                <span class="text-base leading-none">⚠️</span>
                                <div class="flex-1">
                                    <span class="font-bold uppercase">Tertinggal {{ $materiTertinggal->count() }} Materi Latihan</span>
                                    <span class="text-yellow-800 ml-1">(Bergabung {{ \Carbon\Carbon::parse($atlet->tanggal_gabung)->translatedFormat('d F Y') }}):</span>
                                    <div class="mt-1 flex flex-wrap gap-1.5">
                                        @foreach($materiTertinggal as $jadwal)
                                            <span class="bg-yellow-100 border border-yellow-300 px-2 py-0.5 rounded text-[11px] font-medium">
                                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }} - {{ $jadwal->materi }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

                        {{-- === KOLOM KIRI: FOTO, STATUS & AKUN === --}}
                        <div class="lg:col-span-3 space-y-2.5">
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex flex-col items-center">
                                <div class="w-36 h-48 bg-gray-200 rounded-md overflow-hidden shadow border-2 border-white outline outline-1 outline-gray-300 mb-2.5 relative">
                                    @if($atlet->foto_profil)
                                        <img src="{{ asset('storage/' . $atlet->foto_profil) }}"
                                             alt="Foto {{ $atlet->nama_lengkap }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <div class="flex flex-col items-center justify-center h-full text-gray-400 bg-gray-100">
                                            <span class="text-xs text-center px-2 font-semibold">Pas Foto 3x4</span>
                                        </div>
                                    @endif
                                </div>

                                <span class="block w-full py-1.5 text-center font-bold text-xs uppercase rounded border
                                    @if($atlet->status == 'Aktif') border-green-500 text-green-700 bg-green-50
                                    @elseif($atlet->status == 'Non-Aktif') border-yellow-500 text-yellow-700 bg-yellow-50
                                    @else border-red-500 text-red-700 bg-red-50 @endif">
                                    STATUS: {{ $atlet->status }}
                                </span>
                            </div>

                            <div class="bg-yellow-50/80 border border-yellow-200 rounded-lg p-2.5">
                                <div class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Email Login</div>
                                <div class="text-xs font-semibold text-gray-900 break-all mt-0.5">{{ $atlet->user->email ?? '-' }}</div>
                            </div>
                        </div>

                        {{-- === KOLOM KANAN: DETAIL BIODATA === --}}
                        <div class="lg:col-span-9 space-y-3">

                            {{-- A. DATA DIRI ATLET --}}
                            <section class="bg-white border border-gray-200 rounded-lg p-3">
                                <h3 class="font-bold text-xs text-blue-700 border-b border-gray-200 pb-1.5 mb-2.5 uppercase tracking-wide">A. Data Diri Atlet</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-2.5 text-sm">
                                    <div>
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">Nama Lengkap</div>
                                        <div class="font-bold text-gray-900">{{ $atlet->nama_lengkap }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">Nama Panggilan</div>
                                        <div class="font-medium text-gray-800">{{ $atlet->nama_panggilan ?? '-' }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">Jenis Kelamin</div>
                                        <div class="font-medium text-gray-800">{{ $atlet->jenis_kelamin }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">Tempat, Tanggal Lahir</div>
                                        <div class="font-medium text-gray-800">
                                            {{ $atlet->tempat_lahir }}, {{ \Carbon\Carbon::parse($atlet->tanggal_lahir)->translatedFormat('d F Y') }}
                                            <span class="text-blue-600 font-semibold text-xs ml-1">({{ \Carbon\Carbon::parse($atlet->tanggal_lahir)->age }} Thn)</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">No. HP Atlet (WA)</div>
                                        <div class="font-semibold text-gray-900 tabular-nums">{{ $atlet->no_hp_atlet ?: '-' }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">Alamat Lengkap</div>
                                        <div class="font-medium text-gray-800">{{ $atlet->alamat ?? '-' }}</div>
                                    </div>
                                </div>
                            </section>

                            {{-- B. SEKOLAH, C. AKADEMI & D. ORANG TUA --}}
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <section class="bg-white border border-gray-200 rounded-lg p-3">
                                    <h3 class="font-bold text-xs text-blue-700 border-b border-gray-200 pb-1.5 mb-2.5 uppercase tracking-wide">B. Data Sekolah</h3>
                                    <div class="space-y-2 text-sm">
                                        <div>
                                            <div class="text-[11px] font-semibold text-gray-500 uppercase">Jenjang</div>
                                            <div class="font-medium text-gray-800">{{ $atlet->jenjang_sekolah }}</div>
                                        </div>
                                        <div>
                                            <div class="text-[11px] font-semibold text-gray-500 uppercase">Nama Sekolah</div>
                                            <div class="font-medium text-gray-800">{{ $atlet->nama_sekolah }}</div>
                                        </div>
                                    </div>
                                </section>

                                <section class="bg-white border border-gray-200 rounded-lg p-3">
                                    <h3 class="font-bold text-xs text-blue-700 border-b border-gray-200 pb-1.5 mb-2.5 uppercase tracking-wide">C. Data Akademi</h3>
                                    <div class="space-y-2 text-sm">
                                        <div>
                                            <div class="text-[11px] font-semibold text-gray-500 uppercase">Kategori</div>
                                            <span class="inline-block mt-0.5 bg-blue-800 text-white py-0.5 px-2.5 text-xs font-semibold rounded">
                                                {{ $atlet->kategori }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="text-[11px] font-semibold text-gray-500 uppercase">Posisi</div>
                                            <div class="font-medium text-gray-800">{{ $atlet->posisi ?? '-' }}</div>
                                        </div>
                                    </div>
                                </section>

                                <section class="bg-white border border-gray-200 rounded-lg p-3">
                                    <h3 class="font-bold text-xs text-blue-700 border-b border-gray-200 pb-1.5 mb-2.5 uppercase tracking-wide">D. Orang Tua / Wali</h3>
                                    <div class="space-y-2 text-sm">
                                        <div>
                                            <div class="text-[11px] font-semibold text-gray-500 uppercase">Nama Orang Tua</div>
                                            <div class="font-medium text-gray-800">{{ $atlet->nama_orang_tua }}</div>
                                        </div>
                                        <div>
                                            <div class="text-[11px] font-semibold text-gray-500 uppercase">No. HP (WA)</div>
                                            <div class="font-semibold text-gray-900 tabular-nums flex flex-wrap items-center gap-1.5">
                                                <span>{{ $atlet->no_hp_orang_tua }}</span>
                                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', $atlet->no_hp_orang_tua) }}" target="_blank" class="text-green-600 hover:text-green-800 text-xs font-semibold">
                                                    (Chat WA 💬)
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                            {{-- FOOTER INFO RINGKAS --}}
                            <div class="bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 flex flex-wrap items-center justify-between text-xs text-gray-600">
                                <span>Kediri, {{ date('d F Y') }}</span>
                                <span class="font-semibold text-gray-800">Atlet: {{ $atlet->nama_lengkap }}</span>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>