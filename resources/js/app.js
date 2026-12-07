import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Hapus class is-booting setelah frame pertama agar transisi hover/toggle kembali aktif tanpa kedip saat load
requestAnimationFrame(() => {
    requestAnimationFrame(() => {
        document.documentElement.classList.remove('is-booting');
    });
});

// Prefetch link internal saat hover & tampilkan progress bar tipis saat pindah halaman
(() => {
    const prefetched = new Set();
    let bar = null;

    const ensureBar = () => {
        if (bar) return bar;
        bar = document.createElement('div');
        bar.id = 'j3-nav-progress';
        bar.style.cssText =
            'position:fixed;top:0;left:0;height:2.5px;width:0%;background:linear-gradient(90deg,#16a34a,#22c55e);z-index:99999;pointer-events:none;opacity:0;transition:width 220ms ease,opacity 180ms ease;';
        document.body.appendChild(bar);
        return bar;
    };

    const startProgress = () => {
        const el = ensureBar();
        el.style.opacity = '1';
        el.style.width = '35%';
        setTimeout(() => {
            if (el.style.opacity === '1') el.style.width = '75%';
        }, 120);
    };

    document.addEventListener('pointerenter', (e) => {
        const link = e.target?.closest?.('a[href]');
        if (!link) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;

        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

        try {
            const url = new URL(href, window.location.origin);
            if (url.origin !== window.location.origin) return;
            if (url.pathname.includes('logout') || url.pathname.includes('pdf') || url.pathname.includes('backup')) return;
            if (prefetched.has(url.href) || url.href === window.location.href) return;

            prefetched.add(url.href);
            const hint = document.createElement('link');
            hint.rel = 'prefetch';
            hint.href = url.href;
            hint.as = 'document';
            document.head.appendChild(hint);
        } catch (_) {}
    }, true);

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const link = e.target?.closest?.('a[href]');
        if (!link) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
        try {
            const url = new URL(href, window.location.origin);
            if (url.origin === window.location.origin && url.href !== window.location.href) {
                startProgress();
            }
        } catch (_) {}
    });

    document.addEventListener('submit', (e) => {
        if (!e.defaultPrevented) startProgress();
    });

    window.addEventListener('pageshow', () => {
        if (bar) {
            bar.style.opacity = '0';
            bar.style.width = '0%';
        }
    });
})();

// Kompresi gambar otomatis di sisi client (maks 200 KB) sebelum dikirim ke server
(() => {
    const MAX_BYTES = 200 * 1024; // 200 KB
    const MAX_DIM = 900;

    const compressImageFile = (file) => new Promise((resolve) => {
        if (!file || !file.type.startsWith('image/') || file.size <= MAX_BYTES) {
            return resolve(file);
        }

        const reader = new FileReader();
        reader.onerror = () => resolve(file);
        reader.onload = (ev) => {
            const img = new Image();
            img.onerror = () => resolve(file);
            img.onload = async () => {
                let width = img.naturalWidth || img.width;
                let height = img.naturalHeight || img.height;

                const scaleDown = (maxDim) => {
                    if (width > maxDim || height > maxDim) {
                        const ratio = Math.min(maxDim / width, maxDim / height);
                        width = Math.max(1, Math.round(width * ratio));
                        height = Math.max(1, Math.round(height * ratio));
                    }
                };

                scaleDown(MAX_DIM);

                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                if (!ctx) return resolve(file);

                const toBlob = (quality) => new Promise((res) => {
                    canvas.width = width;
                    canvas.height = height;
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, width, height);
                    ctx.drawImage(img, 0, 0, width, height);
                    canvas.toBlob((b) => res(b), 'image/jpeg', quality);
                });

                let blob = null;
                for (const q of [0.85, 0.72, 0.58, 0.45, 0.34]) {
                    blob = await toBlob(q);
                    if (blob && blob.size <= MAX_BYTES) break;
                }

                // Jika masih > 200 KB, perkecil dimensi lebih lanjut
                if (blob && blob.size > MAX_BYTES) {
                    scaleDown(600);
                    blob = await toBlob(0.45);
                }

                if (!blob || blob.size >= file.size) {
                    return resolve(file);
                }

                const baseName = file.name.replace(/\.[^/.]+$/, '');
                const compressed = new File([blob], baseName + '.jpg', {
                    type: 'image/jpeg',
                    lastModified: Date.now(),
                });
                resolve(compressed);
            };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    const showCompressionBadge = (input, originalSize, finalSize) => {
        let badge = input.parentElement?.querySelector('.j3-compress-info');
        if (!badge) {
            badge = document.createElement('p');
            badge.className = 'j3-compress-info text-[11px] font-medium mt-1';
            input.insertAdjacentElement('afterend', badge);
        }
        const finalKb = Math.max(1, Math.round(finalSize / 1024));
        if (finalSize < originalSize) {
            const origKb = Math.round(originalSize / 1024);
            badge.className = 'j3-compress-info text-[11px] font-semibold text-green-700 mt-1';
            badge.textContent = `Otomatis dikompres: ${origKb} KB → ${finalKb} KB (ringan)`;
        } else {
            badge.className = 'j3-compress-info text-[11px] font-medium text-green-700 mt-1';
            badge.textContent = `Ukuran gambar siap: ${finalKb} KB`;
        }
    };

    document.addEventListener('change', async (e) => {
        const input = e.target;
        if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;
        if (input.dataset.j3Compressed === '1') {
            input.dataset.j3Compressed = '';
            return;
        }
        const file = input.files && input.files[0];
        if (!file || !file.type.startsWith('image/')) return;

        const originalSize = file.size;
        const compressed = await compressImageFile(file);

        if (compressed !== file && typeof DataTransfer !== 'undefined') {
            const dt = new DataTransfer();
            dt.items.add(compressed);
            input.files = dt.files;
            input.dataset.j3Compressed = '1';
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }

        showCompressionBadge(input, originalSize, compressed.size);
    }, true);
})();

/**
 * Global Auto-Search untuk semua form GET yang memiliki input[name="search"].
 * Otomatis submit setelah jeda 450ms mengetik sambil menjaga tombol search tetap berfungsi,
 * dan memulihkan fokus + posisi kursor setelah halaman selesai reload.
 */
(function () {
    const STORAGE_KEY = 'j3_auto_search_state';

    document.addEventListener('DOMContentLoaded', () => {
        const searchInputs = document.querySelectorAll('form[method="GET"] input[name="search"], form:not([method]) input[name="search"]');
        if (!searchInputs.length) return;

        // Pulihkan fokus kursor jika baru saja auto-submit
        try {
            const saved = sessionStorage.getItem(STORAGE_KEY);
            if (saved) {
                sessionStorage.removeItem(STORAGE_KEY);
                const state = JSON.parse(saved);
                if (state && state.path === window.location.pathname) {
                    const target = Array.from(searchInputs).find(el => el.form && (el.form.getAttribute('action') || window.location.href).includes(state.actionPath || '')) || searchInputs[0];
                    if (target) {
                        target.focus({ preventScroll: true });
                        const pos = typeof state.pos === 'number' ? state.pos : target.value.length;
                        try { target.setSelectionRange(pos, pos); } catch (_) {}
                    }
                }
            }
        } catch (_) {}

        searchInputs.forEach((input) => {
            const form = input.form;
            if (!form) return;

            let timer = null;
            let lastSubmitted = input.value;

            input.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    if (input.value === lastSubmitted) return;
                    lastSubmitted = input.value;

                    try {
                        sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                            path: window.location.pathname,
                            actionPath: (form.getAttribute('action') || '').split('?')[0],
                            pos: input.selectionStart ?? input.value.length,
                        }));
                    } catch (_) {}

                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                }, 450);
            });
        });
    });
})();

/**
 * Global Bulk Select & Delete untuk semua tabel dengan wrapper [data-bulk-table].
 * Mengelola tombol PILIH/BATAL, kolom centang paling kanan, Select All, dan form HAPUS (N).
 */
(function () {
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-bulk-table]').forEach((root) => {
            const toggleBtn = root.querySelector('[data-bulk-toggle]');
            const toggleLabel = root.querySelector('[data-bulk-toggle-label]');
            const selectAll = root.querySelector('[data-bulk-select-all]');
            const bulkForm = root.querySelector('[data-bulk-form]');
            const bulkIds = root.querySelector('[data-bulk-ids]');
            const bulkLabel = root.querySelector('[data-bulk-label]');
            const bulkCols = Array.from(root.querySelectorAll('[data-bulk-col]'));
            const rowCheckboxes = Array.from(root.querySelectorAll('[data-bulk-row]'));
            const confirmMsg = root.dataset.bulkConfirm || 'Yakin ingin menghapus {count} data terpilih?';

            if (!toggleBtn || !selectAll || !bulkForm || rowCheckboxes.length === 0) return;

            let selectionMode = false;

            function syncBulkUI() {
                const checked = rowCheckboxes.filter(cb => cb.checked);
                const count = checked.length;

                bulkLabel.textContent = `HAPUS (${count})`;
                bulkForm.classList.toggle('hidden', !selectionMode || count === 0);

                selectAll.checked = count > 0 && count === rowCheckboxes.length;
                selectAll.indeterminate = count > 0 && count < rowCheckboxes.length;

                rowCheckboxes.forEach(cb => {
                    const tr = cb.closest('tr');
                    if (tr) tr.classList.toggle('bg-red-50/70', cb.checked);
                });
            }

            toggleBtn.addEventListener('click', () => {
                selectionMode = !selectionMode;
                bulkCols.forEach(col => col.classList.toggle('hidden', !selectionMode));

                if (selectionMode) {
                    toggleLabel.textContent = 'BATAL';
                    toggleBtn.classList.remove('bg-white', 'text-gray-700', 'border-gray-300', 'hover:bg-gray-100');
                    toggleBtn.classList.add('bg-gray-200', 'text-gray-800', 'border-gray-400', 'hover:bg-gray-300');
                } else {
                    toggleLabel.textContent = 'PILIH';
                    toggleBtn.classList.add('bg-white', 'text-gray-700', 'border-gray-300', 'hover:bg-gray-100');
                    toggleBtn.classList.remove('bg-gray-200', 'text-gray-800', 'border-gray-400', 'hover:bg-gray-300');
                    selectAll.checked = false;
                    selectAll.indeterminate = false;
                    rowCheckboxes.forEach(cb => { cb.checked = false; });
                }
                syncBulkUI();
            });

            selectAll.addEventListener('change', () => {
                rowCheckboxes.forEach(cb => { cb.checked = selectAll.checked; });
                syncBulkUI();
            });

            rowCheckboxes.forEach(cb => cb.addEventListener('change', syncBulkUI));

            bulkForm.addEventListener('submit', (e) => {
                const checked = rowCheckboxes.filter(cb => cb.checked);
                if (checked.length === 0) {
                    e.preventDefault();
                    return;
                }
                if (!confirm(confirmMsg.replace('{count}', String(checked.length)))) {
                    e.preventDefault();
                    return;
                }
                bulkIds.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    bulkIds.appendChild(input);
                });
            });
        });
    });
})();
