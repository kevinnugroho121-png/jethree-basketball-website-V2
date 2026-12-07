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
 * Global Custom Confirm Modal (pengganti native window.confirm di seluruh menu).
 * Mendukung varian warna: 'danger' (merah), 'success' (hijau), 'primary' (biru), 'amber' (kuning).
 */
function inferConfirmConfig(message, el) {
    const lower = (message || '').toLowerCase();
    const explicitVariant = el?.dataset?.confirmVariant;
    const explicitTitle = el?.dataset?.confirmTitle;
    const explicitBtn = el?.dataset?.confirmBtn;
    const explicitSub = el?.dataset?.confirmSubtitle;

    if (explicitVariant) {
        return {
            variant: explicitVariant,
            title: explicitTitle || 'Konfirmasi Tindakan',
            confirmText: explicitBtn || 'Ya, Lanjutkan',
            subtitle: explicitSub || '',
        };
    }

    if (lower.includes('tolak')) {
        return {
            variant: 'danger',
            title: 'Konfirmasi Penolakan',
            confirmText: 'Ya, Tolak',
            subtitle: 'Berkas lama akan dihapus agar atlet dapat mengunggah ulang.',
        };
    }

    if (lower.includes('hapus')) {
        return {
            variant: 'danger',
            title: 'Konfirmasi Hapus Data',
            confirmText: 'Ya, Hapus',
            subtitle: 'Data yang dihapus tidak dapat dikembalikan.',
        };
    }

    if (lower.includes('lunas') || lower.includes('valid') || lower.includes('verifikasi')) {
        return {
            variant: 'success',
            title: 'Konfirmasi Verifikasi',
            confirmText: 'Ya, Verifikasi',
            subtitle: 'Status pembayaran akan diperbarui menjadi Lunas.',
        };
    }

    if (lower.includes('whatsapp') || lower.includes('rapor') || lower.includes('kirim')) {
        return {
            variant: 'success',
            title: 'Konfirmasi Kirim WhatsApp',
            confirmText: 'Ya, Kirim',
            subtitle: 'Pesan akan langsung dikirimkan melalui layanan WhatsApp.',
        };
    }

    if (lower.includes('tagihan') || lower.includes('buat')) {
        return {
            variant: 'primary',
            title: 'Konfirmasi Buat Tagihan',
            confirmText: 'Ya, Buat Tagihan',
            subtitle: 'Tagihan baru & notifikasi otomatis akan diproses.',
        };
    }

    return {
        variant: 'primary',
        title: 'Konfirmasi Tindakan',
        confirmText: 'Ya, Lanjutkan',
        subtitle: '',
    };
}

function showConfirmModal({
    title = 'Konfirmasi Hapus',
    message = 'Yakin ingin melanjutkan?',
    subtitle = '',
    confirmText = 'Ya, Lanjutkan',
    cancelText = 'Batal',
    variant = 'danger',
} = {}) {
    const themes = {
        danger: {
            iconBg: '#fee2e2',
            iconColor: '#dc2626',
            btnBg: '#dc2626',
            btnHover: '#b91c1c',
            subColor: '#ef4444',
            svg: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>',
        },
        success: {
            iconBg: '#dcfce7',
            iconColor: '#16a34a',
            btnBg: '#16a34a',
            btnHover: '#15803d',
            subColor: '#15803d',
            svg: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        },
        primary: {
            iconBg: '#dbeafe',
            iconColor: '#2563eb',
            btnBg: '#2563eb',
            btnHover: '#1d4ed8',
            subColor: '#2563eb',
            svg: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        },
        amber: {
            iconBg: '#fef3c7',
            iconColor: '#d97706',
            btnBg: '#d97706',
            btnHover: '#b45309',
            subColor: '#b45309',
            svg: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>',
        },
    };
    const theme = themes[variant] || themes.primary;

    return new Promise((resolve) => {
        const existing = document.getElementById('j3ConfirmModal');
        if (existing) existing.remove();

        const overlay = document.createElement('div');
        overlay.id = 'j3ConfirmModal';
        overlay.className = 'fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/55 backdrop-blur-sm p-4 opacity-0 transition-opacity duration-150';
        overlay.innerHTML = `
            <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 max-w-md w-full overflow-hidden transform scale-95 transition-transform duration-150" role="dialog" aria-modal="true" aria-labelledby="j3ConfirmTitle">
                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <div class="shrink-0 rounded-full flex items-center justify-center" style="width: 48px; height: 48px; min-width: 48px; min-height: 48px; background-color: ${theme.iconBg}; color: ${theme.iconColor};">
                            <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                ${theme.svg}
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 id="j3ConfirmTitle" class="text-base font-bold text-gray-900"></h3>
                            <p id="j3ConfirmMessage" class="mt-1.5 text-sm text-gray-600 leading-relaxed"></p>
                            ${subtitle ? `<p id="j3ConfirmSubtitle" class="mt-2 text-xs font-medium" style="color: ${theme.subColor};"></p>` : ''}
                        </div>
                    </div>
                </div>
                <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-2.5">
                    <button type="button" data-confirm-cancel
                        class="px-4 py-2 rounded-xl bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 font-semibold text-sm transition">
                    </button>
                    <button type="button" data-confirm-ok
                        class="px-5 py-2 rounded-xl text-white font-semibold text-sm shadow-sm transition"
                        style="background-color: ${theme.btnBg};">
                    </button>
                </div>
            </div>
        `;

        overlay.querySelector('#j3ConfirmTitle').textContent = title;
        overlay.querySelector('#j3ConfirmMessage').textContent = message;
        if (subtitle) overlay.querySelector('#j3ConfirmSubtitle').textContent = subtitle;
        overlay.querySelector('[data-confirm-cancel]').textContent = cancelText;
        const okBtn = overlay.querySelector('[data-confirm-ok]');
        okBtn.textContent = confirmText;
        okBtn.addEventListener('mouseenter', () => { okBtn.style.backgroundColor = theme.btnHover; });
        okBtn.addEventListener('mouseleave', () => { okBtn.style.backgroundColor = theme.btnBg; });

        document.body.appendChild(overlay);

        const card = overlay.firstElementChild;
        requestAnimationFrame(() => {
            overlay.classList.remove('opacity-0');
            card.classList.remove('scale-95');
            card.classList.add('scale-100');
        });

        const cleanup = (result) => {
            document.removeEventListener('keydown', onKeyDown);
            overlay.classList.add('opacity-0');
            card.classList.remove('scale-100');
            card.classList.add('scale-95');
            setTimeout(() => overlay.remove(), 140);
            resolve(result);
        };

        const onKeyDown = (ev) => {
            if (ev.key === 'Escape') cleanup(false);
        };

        document.addEventListener('keydown', onKeyDown);
        overlay.addEventListener('click', (ev) => {
            if (ev.target === overlay) cleanup(false);
        });
        overlay.querySelector('[data-confirm-cancel]').addEventListener('click', () => cleanup(false));
        okBtn.addEventListener('click', () => cleanup(true));
        okBtn.focus();
    });
}

window.j3Confirm = showConfirmModal;

/**
 * Upgrade semua form & tombol yang masih memakai inline confirm('...') ke modal modern berdasar warna konteksnya.
 */
(function () {
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Form dengan onsubmit="return confirm('...')"
        document.querySelectorAll('form[onsubmit*="confirm("]').forEach((form) => {
            const raw = form.getAttribute('onsubmit') || '';
            const match = raw.match(/confirm\((['"`])([\s\S]*?)\1\)/);
            if (!match) return;

            const message = match[2];
            form.removeAttribute('onsubmit');
            const cfg = inferConfirmConfig(message, form);

            let confirmed = false;
            form.addEventListener('submit', async (e) => {
                if (confirmed) return;
                e.preventDefault();
                const ok = await showConfirmModal({
                    ...cfg,
                    message,
                });
                if (!ok) return;
                confirmed = true;
                form.submit();
            });
        });

        // 2. Button / Link dengan onclick="return confirm('...')"
        document.querySelectorAll('button[onclick*="confirm("], a[onclick*="confirm("]').forEach((el) => {
            const raw = el.getAttribute('onclick') || '';
            const match = raw.match(/confirm\((['"`])([\s\S]*?)\1\)/);
            if (!match) return;

            const message = match[2];
            el.removeAttribute('onclick');
            const cfg = inferConfirmConfig(message, el);

            el.addEventListener('click', async (e) => {
                e.preventDefault();
                const formAttr = el.getAttribute('form');
                const targetForm = formAttr ? document.getElementById(formAttr) : el.closest('form');
                if (targetForm && typeof targetForm.reportValidity === 'function' && !targetForm.reportValidity()) {
                    return;
                }

                const ok = await showConfirmModal({
                    ...cfg,
                    message,
                });
                if (!ok) return;

                if (targetForm) {
                    targetForm.submit();
                } else if (el.tagName === 'A' && el.href) {
                    window.location.href = el.href;
                }
            });
        });
    });
})();

/**
 * Global Bulk Select & Delete untuk semua tabel dengan wrapper [data-bulk-table].
 * Mengelola tombol HAPUS BANYAK/BATAL, kolom centang paling kanan, Select All, dan form HAPUS (N).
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
            let bulkConfirmed = false;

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
                    toggleBtn.classList.remove('bg-red-600', 'text-white', 'hover:bg-red-700');
                    toggleBtn.classList.add('bg-gray-200', 'text-gray-800', 'hover:bg-gray-300');
                } else {
                    toggleLabel.textContent = 'HAPUS BANYAK';
                    toggleBtn.classList.add('bg-red-600', 'text-white', 'hover:bg-red-700');
                    toggleBtn.classList.remove('bg-gray-200', 'text-gray-800', 'hover:bg-gray-300');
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

            bulkForm.addEventListener('submit', async (e) => {
                if (bulkConfirmed) return;
                e.preventDefault();

                const checked = rowCheckboxes.filter(cb => cb.checked);
                if (checked.length === 0) return;

                const ok = await showConfirmModal({
                    variant: 'danger',
                    title: 'Konfirmasi Hapus Banyak',
                    message: confirmMsg.replace('{count}', String(checked.length)),
                    subtitle: 'Data yang dihapus tidak dapat dikembalikan.',
                    confirmText: `Ya, Hapus (${checked.length})`,
                });
                if (!ok) return;

                bulkIds.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    bulkIds.appendChild(input);
                });

                bulkConfirmed = true;
                bulkForm.submit();
            });
        });
    });
})();
