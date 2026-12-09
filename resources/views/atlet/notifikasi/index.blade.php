<x-app-layout>
    @php
        $unreadInList = $notifikasis->where('is_read', 0)->count();
    @endphp
    <div class="py-0">
        <div class="w-full">
            <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
                {{-- HEADER --}}
                <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/70 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-base font-bold text-gray-800">Riwayat Notifikasi &amp; Pengumuman</h3>
                        @if($unreadInList > 0)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700">{{ $unreadInList }} baru</span>
                        @endif
                    </div>
                    @if($unreadInList > 0)
                        <form action="{{ route('notifikasi.markAllRead') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-green-600 hover:bg-green-700 text-white text-xs font-semibold transition shadow-sm">
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif
                </div>

                @forelse($notifikasis as $notifikasi)
                    @php
                        $kat = strtolower((string) ($notifikasi->kategori ?? 'umum'));
                        $katTheme = match($kat) {
                            'pembayaran' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'badge' => 'Pembayaran'],
                            'tagihan'    => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'badge' => 'Tagihan'],
                            'jadwal'     => ['bg' => 'bg-blue-100',  'text' => 'text-blue-700',  'badge' => 'Jadwal'],
                            default      => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'badge' => 'Pengumuman'],
                        };
                    @endphp
                    <div class="px-4 py-3 border-b border-gray-100 last:border-0 transition flex items-start gap-3 relative
                                {{ $notifikasi->is_read == 0 ? 'bg-green-50/40' : 'bg-white hover:bg-slate-50/70' }}">

                        @if($notifikasi->is_read == 0)
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-green-600"></div>
                        @endif

                        {{-- Ikon Kategori --}}
                        <div class="shrink-0 w-9 h-9 rounded-full {{ $katTheme['bg'] }} {{ $katTheme['text'] }} flex items-center justify-center mt-0.5">
                            @if(in_array($kat, ['pembayaran', 'tagihan']))
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @elseif($kat === 'jadwal')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            @endif
                        </div>

                        {{-- Konten --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2 min-w-0">
                                    <h4 class="text-sm font-bold {{ $notifikasi->is_read == 0 ? 'text-gray-900' : 'text-gray-700' }}">
                                        {{ $notifikasi->judul }}
                                    </h4>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $katTheme['bg'] }} {{ $katTheme['text'] }}">
                                        {{ $katTheme['badge'] }}
                                    </span>
                                    @if($notifikasi->is_read == 0)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-700 uppercase">Baru</span>
                                    @endif
                                </div>
                                <span class="text-[11px] font-medium text-gray-400 whitespace-nowrap">
                                    {{ $notifikasi->created_at->translatedFormat('d M Y, H:i') }}
                                </span>
                            </div>

                            <p class="text-xs sm:text-sm text-gray-600 mt-1 leading-relaxed">
                                {{ $notifikasi->pesan }}
                            </p>

                            @if($notifikasi->is_read == 0 || !empty($notifikasi->link))
                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    @if(!empty($notifikasi->link))
                                        <a href="{{ url($notifikasi->link) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-2.5 py-1 rounded-lg transition">
                                            Lihat Detail &rarr;
                                        </a>
                                    @endif
                                    @if($notifikasi->is_read == 0)
                                        <a href="{{ route('notifikasi.markRead', $notifikasi->id) }}" class="inline-flex items-center text-[11px] font-semibold text-green-700 hover:text-green-900 bg-green-50 hover:bg-green-100 px-2.5 py-1 rounded-lg border border-green-200 transition">
                                            Tandai Dibaca
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-16">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
                            <svg class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-medium text-gray-900">Belum ada pengumuman</h3>
                        <p class="mt-1 text-sm text-gray-500">Semua riwayat notifikasi akan tersimpan di sini.</p>
                    </div>
                @endforelse

                {{-- Pagination --}}
                @if($notifikasis->hasPages())
                    <div class="px-5 py-3 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <p class="text-xs text-gray-500">
                            Menampilkan <span class="font-semibold text-gray-700">{{ $notifikasis->firstItem() }}</span> -
                            <span class="font-semibold text-gray-700">{{ $notifikasis->lastItem() }}</span>
                            dari <span class="font-semibold text-gray-700">{{ $notifikasis->total() }}</span> data
                        </p>

                        <div class="flex items-center gap-1">
                            @if ($notifikasis->onFirstPage())
                                <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&laquo;</span>
                            @else
                                <a href="{{ $notifikasis->previousPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&laquo;</a>
                            @endif

                            @foreach ($notifikasis->getUrlRange(1, $notifikasis->lastPage()) as $page => $url)
                                @if ($page == $notifikasis->currentPage())
                                    <span class="px-3 py-1.5 text-xs text-white bg-green-600 border border-green-600 rounded-lg font-bold shadow-sm">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-green-50 hover:text-green-700 hover:border-green-300 transition">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($notifikasis->hasMorePages())
                                <a href="{{ $notifikasis->nextPageUrl() }}" class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-100 transition">&raquo;</a>
                            @else
                                <span class="px-3 py-1.5 text-xs text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed">&raquo;</span>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>