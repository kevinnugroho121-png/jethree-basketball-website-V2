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
            badge.textContent = `✅ Otomatis dikompres: ${origKb} KB → ${finalKb} KB (ringan)`;
        } else {
            badge.className = 'j3-compress-info text-[11px] font-medium text-green-700 mt-1';
            badge.textContent = `✅ Ukuran gambar siap: ${finalKb} KB`;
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
