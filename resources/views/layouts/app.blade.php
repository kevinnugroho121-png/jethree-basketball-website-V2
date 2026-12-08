<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Jethree App') }}</title>
        <link rel="icon" type="image/png" href="{{ secure_asset('images/logo_j3.png') }}">

        {{-- FONT: Inter & Montserrat (Senada dengan Landing Page) --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Pre-paint state agar sidebar & elemen Alpine tidak kedip saat halaman dimuat --}}
        <script>
            (function () {
                document.documentElement.classList.add('is-booting');
                if (localStorage.getItem('sidebarOpen') === 'false') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            })();
</script>

        {{-- [LIBRARY] SweetAlert2 (defer agar tidak memblokir render awal) --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
        {{-- [LIBRARY] Animate.css (non-blocking) --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" media="print" onload="this.media='all'"/>
        
        {{-- SUNTIKAN CSS: THE MAJESTIC OVERLAY & SMOOTH NAVIGATION --}}
        <style>
            [x-cloak] { display: none !important; }

            /* Matikan transisi/animasi saat boot pertama agar tidak ada snap/kedip */
            html.is-booting *,
            html.is-booting *::before,
            html.is-booting *::after {
                transition: none !important;
                animation-duration: 0s !important;
            }

            /* Kunci lebar sidebar & ukuran logo sebelum Alpine aktif agar tidak loncat/melar saat refresh */
            html.sidebar-collapsed .j3-sidebar { width: 5rem !important; min-width: 5rem !important; max-width: 5rem !important; }
            html:not(.sidebar-collapsed) .j3-sidebar { width: 14rem !important; min-width: 14rem !important; max-width: 14rem !important; }
            html.sidebar-collapsed .j3-sidebar [x-show="sidebarOpen"] { display: none !important; }
            html:not(.sidebar-collapsed) .j3-sidebar [x-show="!sidebarOpen"] { display: none !important; }
            .j3-sidebar img[alt="Logo"] { width: 1.75rem; height: 1.75rem; max-width: 2rem; max-height: 2rem; object-fit: contain; flex-shrink: 0; }
            html.sidebar-collapsed .j3-sidebar img[alt="Logo"] { width: 2rem; height: 2rem; }

            /* Cross-document View Transitions: sidebar & topbar tetap diam, konten fade halus */
            @view-transition { navigation: auto; }
            .j3-sidebar { view-transition-name: j3-sidebar; }
            .j3-topbar  { view-transition-name: j3-topbar; }
            .j3-main    { view-transition-name: j3-main; }
            ::view-transition-old(j3-sidebar),
            ::view-transition-new(j3-sidebar),
            ::view-transition-old(j3-topbar),
            ::view-transition-new(j3-topbar) {
                animation: none;
            }
            ::view-transition-old(j3-main) { animation: j3FadeOut 110ms ease-out both; }
            ::view-transition-new(j3-main) { animation: j3FadeIn 150ms ease-out both; }
            @keyframes j3FadeOut { from { opacity: 1; } to { opacity: 0; } }
            @keyframes j3FadeIn  { from { opacity: 0; } to { opacity: 1; } }

            /* Tema Warna Baru */
            :root {
                --jethree-navy: #0b132b;
                --jethree-green: #2a5d40;
            }
            
            body, button, input, select, textarea {
                font-family: 'Inter', sans-serif;
            }
            body {
                background-color: #f1f5f9; /* Fallback color */
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            /* Menimpa font h1, h2, h3 di dashboard agar pakai Montserrat */
            h1, h2, h3, .font-montserrat {
                font-family: 'Montserrat', sans-serif !important;
            }

            /* Container utama untuk background basket (di-cache di GPU agar ringan) */
            .dashboard-bg-wrapper {
                position: fixed;
                top: 0; left: 0; width: 100vw; height: 100vh;
                z-index: -2;
                background-image: url('{{ asset('images/merak.jpg') }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                opacity: 0.14;
                filter: grayscale(100%);
                pointer-events: none;
                contain: strict;
                transform: translateZ(0);
            }

            /* Lapisan warna solid di bawah foto */
            .dashboard-bg-base {
                position: fixed;
                top: 0; left: 0; width: 100vw; height: 100vh;
                z-index: -3;
                background-color: #f1f5f9; /* Slate 50 - Sangat terang & bersih */
                pointer-events: none;
            }

            /* Lapisan gradien halus di atas foto */
            .dashboard-bg-gradient {
                position: fixed;
                top: 0; left: 0; width: 100vw; height: 100vh;
                z-index: -1;
                background: linear-gradient(135deg, rgba(248, 250, 252, 0.9) 0%, rgba(226, 232, 240, 0.6) 100%);
                pointer-events: none;
            }
            
            /* Custom Scrollbar untuk area konten utama & sidebar */
            .main-content-scroll::-webkit-scrollbar { width: 8px; }
            .main-content-scroll::-webkit-scrollbar-track { background: transparent; }
            .main-content-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
            .main-content-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

            #j3-sidebar-scroll {
                scrollbar-width: thin;
                scrollbar-color: #cbd5e1 transparent;
                overscroll-behavior: contain;
            }
            #j3-sidebar-scroll::-webkit-scrollbar { width: 4px; }
            #j3-sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
            #j3-sidebar-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
            #j3-sidebar-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

            .j3-main {
                overscroll-behavior-y: contain;
            }
            .j3-main .overflow-y-auto,
            .j3-main .overflow-x-auto {
                scrollbar-width: thin;
                scrollbar-color: #cbd5e1 transparent;
            }
            .j3-main .overflow-y-auto::-webkit-scrollbar,
            .j3-main .overflow-x-auto::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            .j3-main .overflow-y-auto::-webkit-scrollbar-thumb,
            .j3-main .overflow-x-auto::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 9999px;
            }
</style>
</head>
    
    <body class="antialiased text-slate-800">
        
        {{-- LAPISAN BACKGROUND MAJESTIC (Sangat Halus untuk Dashboard) --}}
        <div class="dashboard-bg-base"></div>
        <div class="dashboard-bg-wrapper"></div>
        <div class="dashboard-bg-gradient"></div>
        
        <div class="flex h-screen overflow-hidden relative z-0">
            
            {{-- 1. INCLUDE SIDEBAR (MENU KIRI) --}}
            @include('layouts.sidebar')

            {{-- 2. KONTEN UTAMA (KANAN) --}}
            <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
                
                {{-- Top Header (Navigasi Atas) --}}
                @include('layouts.navigation')

                {{-- Area Scrollable (Konten Dashboard) --}}
                <main class="j3-main flex-1 overflow-x-hidden overflow-y-auto bg-transparent p-2.5 sm:p-3 lg:p-4 main-content-scroll">
                    
                    {{-- Slot Header (Judul Halaman) --}}
                    @if (isset($header))
                        <div class="mb-3">
                            {{ $header }}
</div>
                    @endif

                    {{-- Render Konten --}}
                    {{ $slot ?? '' }}
                    @yield('content')
                    
</main>
</div>
</div>

        {{-- GLOBAL PRE-PAINT SCROLL RESTORATION (Semua role, menu, tabel, & kontainer scroll) --}}
        <script>
            (function () {
                if ('scrollRestoration' in history) {
                    history.scrollRestoration = 'manual';
                }

                const navEntry = performance.getEntriesByType ? performance.getEntriesByType('navigation')[0] : null;
                const navType = navEntry ? navEntry.type : '';
                const navOrigin = sessionStorage.getItem('j3_nav_origin');
                sessionStorage.removeItem('j3_nav_origin');

                const fullKey = 'j3_scroll_full:' + window.location.pathname + window.location.search;
                const pathKey = 'j3_scroll_path:' + window.location.pathname;

                const getScrollContainers = () => {
                    const main = document.querySelector('.j3-main');
                    if (!main) return [];
                    const inner = Array.from(main.querySelectorAll('.overflow-y-auto, .overflow-x-auto, .overflow-auto'))
                        .filter((el) => !el.closest('#pdfPreviewModal'));
                    return [main, ...inner];
                };

                const readState = () => {
                    const raw = sessionStorage.getItem(fullKey) || (navOrigin !== 'sidebar' && navOrigin !== 'topbar' ? sessionStorage.getItem(pathKey) : null);
                    if (!raw) return null;
                    try { return JSON.parse(raw); } catch (_) { return null; }
                };

                const shouldRestore = (navType === 'reload' || navType === 'back_forward')
                    || (navOrigin !== 'sidebar' && navOrigin !== 'topbar');

                let userInteracted = false;
                let isRestoring = false;
                const applyRestore = () => {
                    if (!shouldRestore || userInteracted) return;
                    const saved = readState();
                    if (!Array.isArray(saved) || saved.length === 0) return;
                    isRestoring = true;
                    const containers = getScrollContainers();
                    containers.forEach((el, idx) => {
                        const pos = saved[idx];
                        if (!pos) return;
                        if (typeof pos.top === 'number' && pos.top > 0) el.scrollTop = pos.top;
                        if (typeof pos.left === 'number' && pos.left > 0) el.scrollLeft = pos.left;
                    });
                    setTimeout(() => { isRestoring = false; }, 50);
                };

                // 1. Pulihkan secara sinkron sebelum frame pertama digambar (zero-jump)
                applyRestore();

                // 2. Ulangi sekali lagi setelah chart/gambar selesai render jika user belum scroll manual
                requestAnimationFrame(applyRestore);
                window.addEventListener('load', applyRestore, { once: true });

                const saveAll = () => {
                    const containers = getScrollContainers();
                    if (containers.length === 0) return;
                    const snapshot = JSON.stringify(containers.map((el) => ({
                        top: el.scrollTop,
                        left: el.scrollLeft
                    })));
                    sessionStorage.setItem(fullKey, snapshot);
                    sessionStorage.setItem(pathKey, snapshot);
                };

                let rafPending = false;
                document.addEventListener('scroll', (e) => {
                    if (isRestoring) return;
                    const target = e.target;
                    if (!target || !target.closest) return;
                    if (target.closest('.j3-main')) {
                        userInteracted = true;
                        if (!rafPending) {
                            rafPending = true;
                            requestAnimationFrame(() => {
                                rafPending = false;
                                saveAll();
                            });
                        }
                    }
                }, true);

                // Tandai asal klik navigasi & cegah href="#" melompat ke atas
                document.addEventListener('click', (e) => {
                    const link = e.target?.closest?.('a[href]');
                    if (link && link.getAttribute('href') === '#') {
                        e.preventDefault();
                        return;
                    }
                    if (e.target?.closest?.('.j3-topbar a[href]')) {
                        sessionStorage.setItem('j3_nav_origin', 'topbar');
                        return;
                    }
                    if (e.target?.closest?.('.j3-main')) {
                        saveAll();
                    }
                }, true);

                document.addEventListener('submit', () => {
                    saveAll();
                }, true);

                window.addEventListener('pagehide', saveAll);

                // Deteksi otomatis jumlah baris tabel yang muat penuh di tinggi layar user
                const syncPerPage = () => {
                    const rows = Math.max(6, Math.min(25, Math.floor((window.innerHeight - 250) / 48)));
                    document.cookie = 'j3_per_page=' + rows + ';path=/;max-age=2592000;SameSite=Lax';
                };
                syncPerPage();
                let resizeTimer;
                window.addEventListener('resize', () => {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(syncPerPage, 250);
                });
            })();
</script>

        {{-- ========================================================== --}}
        {{-- LOGIC POP-UP NOTIFIKASI OTOMATIS (TETAP AMAN) --}}
        {{-- ========================================================== --}}
        @auth
            @php
                try {
                    $unreadNotif = \App\Models\Notifikasi::where('user_id', Auth::id())
                                                        ->where('is_read', false)
                                                        ->latest()
                                                        ->first();
                } catch (\Exception $e) {
                    $unreadNotif = null;
                }
            @endphp

            @if($unreadNotif)
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        
                        let audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
                        audio.play().catch(error => console.log('Autoplay audio blocked'));

                        Swal.fire({
                            title: '{{ $unreadNotif->judul }}',
                            text: '{{ $unreadNotif->pesan }}',
                            icon: '{{ $unreadNotif->tipe == "sukses" ? "success" : ($unreadNotif->tipe == "tagihan" ? "warning" : "info") }}',
                            
                            confirmButtonText: 'Oke, Saya Mengerti',
                            confirmButtonColor: '#2a5d40', // Diubah ke Forest Green
                            
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            
                            showClass: { popup: 'animate__animated animate__fadeInDown' },
                            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('notifikasi.markRead', $unreadNotif->id) }}";
                            }
                        });
                    });
</script>
            @endif
        @endauth

        {{-- GLOBAL POP-UP MODAL PREVIEW PDF (Di lapisan paling atas, bebas dari stacking context sidebar/topbar) --}}
        <div id="pdfPreviewModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/65 backdrop-blur-sm p-3 sm:p-6" onclick="if(event.target === this) closePdfPreview()">
            <div class="bg-white w-full max-w-5xl h-[90vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col border border-gray-200">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between gap-3 shrink-0">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-red-600 font-bold text-base"></span>
                        <h3 id="pdfPreviewTitle" class="text-sm font-bold text-gray-800 truncate">Preview Biodata PDF</h3>
</div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button id="pdfDownloadBtn" type="button" onclick="savePdfWithDialog()" class="h-8 px-3.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg inline-flex items-center gap-1.5 transition shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Download PDF
</button>
                        <button type="button" onclick="closePdfPreview()" class="h-8 px-3.5 bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg transition">
                            Tutup
</button>
</div>
</div>
                <div class="relative flex-1 bg-gray-100 min-h-0">
                    <div id="pdfPreviewLoading" class="absolute inset-0 flex items-center justify-center text-sm font-medium text-gray-500">
                        Memuat preview PDF...
</div>
                    <iframe id="pdfPreviewFrame" src="" class="relative z-10 w-full h-full border-0" onload="document.getElementById('pdfPreviewLoading').classList.add('hidden')"></iframe>
</div>
</div>
</div>

        <script>
            window._currentPdfUrl = '';
            window._currentPdfFilename = 'Dokumen.pdf';

            window.openPdfPreview = function(url, titleText, filename) {
                const modal = document.getElementById('pdfPreviewModal');
                const frame = document.getElementById('pdfPreviewFrame');
                const loading = document.getElementById('pdfPreviewLoading');
                const title = document.getElementById('pdfPreviewTitle');

                window._currentPdfUrl = url;
                if (filename) {
                    window._currentPdfFilename = filename.replace(/[\\/:*?"<>|]/g, '');
                } else {
                    window._currentPdfFilename = ('Biodata-' + titleText).replace(/[\\/:*?"<>|]/g, '') + '.pdf';
                }

                title.textContent = titleText.startsWith('Preview') ? titleText : ('Preview PDF — ' + titleText);
                loading.classList.remove('hidden');
                frame.src = url + (url.includes('#') ? '' : '#navpanes=0&view=FitH');

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            window.savePdfFromUrl = async function(url, filename) {
                if (!url) return;
                const cleanName = (filename || 'Dokumen.pdf').replace(/[\\/:*?"<>|]/g, '');
                const downloadUrl = url + (url.includes('?') ? '&' : '?') + 'download=1';

                if ('showSaveFilePicker' in window) {
                    try {
                        const handle = await window.showSaveFilePicker({
                            suggestedName: cleanName,
                            types: [{
                                description: 'PDF Document',
                                accept: { 'application/pdf': ['.pdf'] }
                            }]
                        });
                        const response = await fetch(url, { credentials: 'same-origin' });
                        const blob = await response.blob();
                        const writable = await handle.createWritable();
                        await writable.write(blob);
                        await writable.close();
                        return;
                    } catch (err) {
                        if (err.name === 'AbortError') return;
                    }
                }

                window.location.href = downloadUrl;
            };

            window.savePdfWithDialog = function() {
                return window.savePdfFromUrl(window._currentPdfUrl, window._currentPdfFilename);
            };

            window.closePdfPreview = function() {
                const modal = document.getElementById('pdfPreviewModal');
                const frame = document.getElementById('pdfPreviewFrame');
                frame.src = '';
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') window.closePdfPreview();
            });
</script>

</body>
</html>