<x-app-layout>
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white shadow-md rounded-xl border border-gray-100 overflow-hidden">

                {{-- TOP BAR AKSI & JUDUL --}}
                <div class="px-4 py-2.5 border-b border-gray-100 bg-gray-50 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('pelatih.index') }}" class="h-8 px-3 bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 rounded-lg text-xs font-semibold inline-flex items-center transition">
                            &laquo; Kembali
                        </a>
                        <div>
                            <h1 class="text-sm sm:text-base font-bold uppercase tracking-wide text-gray-800 leading-tight">Formulir Biodata Coach</h1>
                            <p class="text-[11px] text-gray-500">Sistem Informasi Manajemen Akademi Basket</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="openPdfPreview('{{ route('pelatih.cetakPdf', $pelatih->id) }}', 'Preview Biodata Coach — {{ addslashes($pelatih->nama_lengkap) }}', 'Biodata-Coach-{{ addslashes($pelatih->nama_lengkap) }}.pdf')"
                                class="h-8 px-3.5 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 transition shadow-sm inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            Preview PDF A4
                        </button>

                        <a href="{{ route('pelatih.edit', $pelatih->id) }}" class="h-8 px-3.5 bg-yellow-400 text-gray-900 rounded-lg text-xs font-semibold hover:bg-yellow-500 transition shadow-sm inline-flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Edit Data
                        </a>
                    </div>
                </div>

                @php
                    $warnaDetailCoach = match (true) {
                        $pelatih->kategori_fokus == 'KU-10' && $pelatih->gender_fokus == 'Putra' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'border' => 'border-red-200'],
                        $pelatih->kategori_fokus == 'KU-10' && $pelatih->gender_fokus == 'Putri' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'border' => 'border-yellow-200'],
                        $pelatih->kategori_fokus == 'KU-12' && $pelatih->gender_fokus == 'Putra' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'border' => 'border-green-200'],
                        $pelatih->kategori_fokus == 'KU-12' && $pelatih->gender_fokus == 'Putri' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'border' => 'border-purple-200'],
                        $pelatih->kategori_fokus == 'KU-14' && $pelatih->gender_fokus == 'Putra' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'border' => 'border-blue-200'],
                        $pelatih->kategori_fokus == 'KU-14' && $pelatih->gender_fokus == 'Putri' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'border' => 'border-red-200'],
                        $pelatih->kategori_fokus == 'KU-16' && $pelatih->gender_fokus == 'Putra' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-700', 'border' => 'border-yellow-200'],
                        $pelatih->kategori_fokus == 'KU-16' && $pelatih->gender_fokus == 'Putri' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'border' => 'border-green-200'],
                        $pelatih->kategori_fokus == 'KU-18' && $pelatih->gender_fokus == 'Putra' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'border' => 'border-purple-200'],
                        $pelatih->kategori_fokus == 'KU-18' && $pelatih->gender_fokus == 'Putri' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'border' => 'border-blue-200'],
                        default => ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'border' => 'border-gray-200'],
                    };
                @endphp

                <div class="p-3.5 sm:p-4 text-gray-900">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">

                        {{-- KOLOM KIRI: FOTO, STATUS & AKUN --}}
                        <div class="lg:col-span-3 space-y-2.5">
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex flex-col items-center">
                                <div class="w-36 h-48 bg-gray-200 rounded-md overflow-hidden shadow border-2 border-white outline outline-1 outline-gray-300 mb-2.5 relative">
                                    @if($pelatih->foto_profil)
                                        <img src="{{ asset('storage/' . $pelatih->foto_profil) }}" alt="Foto {{ $pelatih->nama_lengkap }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="flex flex-col items-center justify-center h-full text-gray-500 bg-gray-100 text-2xl font-bold">
                                            {{ substr($pelatih->nama_lengkap, 0, 1) }}
                                        </div>
                                    @endif
                                </div>

                                <span class="block w-full py-1.5 text-center font-bold text-xs uppercase rounded border
                                    @if($pelatih->status == 'Aktif') border-green-500 text-green-700 bg-green-50
                                    @else border-red-500 text-red-700 bg-red-50 @endif">
                                    STATUS: {{ $pelatih->status }}
                                </span>
                            </div>

                            <div class="bg-yellow-50/80 border border-yellow-200 rounded-lg p-2.5">
                                <div class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Email Login</div>
                                <div class="text-xs font-semibold text-gray-900 break-all mt-0.5">{{ $pelatih->user->email ?? '-' }}</div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: BIODATA COACH --}}
                        <div class="lg:col-span-9 space-y-3">

                            {{-- A. DATA DIRI COACH --}}
                            <section class="bg-white border border-gray-200 rounded-lg p-3.5">
                                <h3 class="font-bold text-xs text-blue-700 border-b border-gray-200 pb-1.5 mb-2.5 uppercase tracking-wide">A. Data Diri Coach</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3 text-sm">
                                    <div>
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">Nama Lengkap</div>
                                        <div class="font-bold text-gray-900">{{ $pelatih->nama_lengkap }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">No. WhatsApp</div>
                                        <div class="font-semibold text-gray-900 tabular-nums">{{ $pelatih->no_hp ?? '-' }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">Tempat, Tanggal Lahir</div>
                                        <div class="font-medium text-gray-800">
                                            {{ $pelatih->tempat_lahir ?? '-' }}, {{ \Carbon\Carbon::parse($pelatih->tanggal_lahir)->translatedFormat('d F Y') }}
                                            <span class="text-blue-600 font-semibold text-xs ml-1">({{ \Carbon\Carbon::parse($pelatih->tanggal_lahir)->age }} Thn)</span>
                                        </div>
                                    </div>
                                    <div class="sm:col-span-2 lg:col-span-3">
                                        <div class="text-[11px] font-semibold text-gray-500 uppercase">Alamat Domisili</div>
                                        <div class="font-medium text-gray-800">{{ $pelatih->alamat ?? '-' }}</div>
                                    </div>
                                </div>
                            </section>

                            {{-- B. LISENSI & FOKUS MELATIH --}}
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <section class="bg-white border border-gray-200 rounded-lg p-3.5">
                                    <h3 class="font-bold text-xs text-blue-700 border-b border-gray-200 pb-1.5 mb-2.5 uppercase tracking-wide">B. Lisensi Melatih</h3>
                                    @if($pelatih->lisensi)
                                        <span class="inline-block bg-blue-100 text-blue-800 px-2.5 py-1 rounded text-xs font-semibold">{{ $pelatih->lisensi }}</span>
                                    @else
                                        <span class="text-sm text-gray-400 italic">Belum ada lisensi</span>
                                    @endif
                                </section>

                                <section class="bg-white border border-gray-200 rounded-lg p-3.5">
                                    <h3 class="font-bold text-xs text-blue-700 border-b border-gray-200 pb-1.5 mb-2.5 uppercase tracking-wide">C. Kategori Fokus</h3>
                                    <span class="inline-block px-2.5 py-1 rounded text-xs font-semibold border shadow-sm whitespace-nowrap {{ $warnaDetailCoach['bg'] }} {{ $warnaDetailCoach['text'] }} {{ $warnaDetailCoach['border'] }}">
                                        {{ $pelatih->kategori_fokus ?? '-' }}
                                    </span>
                                </section>

                                <section class="bg-white border border-gray-200 rounded-lg p-3.5">
                                    <h3 class="font-bold text-xs text-blue-700 border-b border-gray-200 pb-1.5 mb-2.5 uppercase tracking-wide">D. Gender Fokus</h3>
                                    <span class="inline-block px-2.5 py-1 rounded text-xs font-semibold border shadow-sm whitespace-nowrap {{ $warnaDetailCoach['bg'] }} {{ $warnaDetailCoach['text'] }} {{ $warnaDetailCoach['border'] }}">
                                        {{ $pelatih->gender_fokus ?? '-' }}
                                    </span>
                                </section>
                            </div>

                            <div class="bg-gray-50 border border-gray-200 rounded-lg px-3.5 py-2 flex flex-wrap items-center justify-between text-xs text-gray-600">
                                <span>Kediri, {{ date('d F Y') }}</span>
                                <span class="font-semibold text-gray-800">Coach: {{ $pelatih->nama_lengkap }}</span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>