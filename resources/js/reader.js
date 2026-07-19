import Epub from 'epubjs';

document.addEventListener('DOMContentLoaded', async () => {
    const el = document.getElementById('epub-reader-data');
    if (!el) return;

    const STREAM_URL = el.dataset.streamUrl;
    const SAVE_URL   = el.dataset.saveUrl;
    const EBOOK_ID   = el.dataset.ebookId;
    const CSRF_TOKEN = el.dataset.csrf;
    const LAST_CFI   = el.dataset.lastCfi || null;

    // ── Load preferences dari localStorage ──────────────────
    const prefs = {
        theme:    localStorage.getItem('reader-theme')    || 'white',
        fontSize: parseInt(localStorage.getItem('reader-fontsize') || '16'),
        fontFam:  localStorage.getItem('reader-fontfam')  || 'georgia',
        flow:     localStorage.getItem('reader-flow')     || 'paginated',
    };

    // ── Themes definition ─────────────────────────────────────
    const themes = {
        white: {
            bg: '#ffffff', text: '#1f2937',
            ui_bg: '#111827', ui_text: '#ffffff',
        },
        sepia: {
            bg: '#f4ede3', text: '#4a3728',
            ui_bg: '#3d2b1f', ui_text: '#f4ede3',
        },
        dark: {
            bg: '#1a1a2e', text: '#e2e8f0',
            ui_bg: '#0f0f1a', ui_text: '#e2e8f0',
        },
    };

    const fonts = {
        georgia:      'Georgia, "Times New Roman", serif',
        inter:        '"Inter", Arial, sans-serif',
        merriweather: '"Merriweather", "Times New Roman", serif',
    };

    // ── Fetch EPUB sebagai blob (bawa cookie session) ─────────
    let blobUrl = null;
    try {
        const response = await fetch(STREAM_URL, {
            credentials: 'same-origin',
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
        });

        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        const blob = await response.blob();
        blobUrl = URL.createObjectURL(blob);

    } catch (err) {
        console.error('Gagal fetch EPUB:', err);
        showError('Gagal memuat ebook: ' + err.message);
        return;
    }

    // ── Init epub.js ──────────────────────────────────────────
    const book = Epub(blobUrl, { openAs: 'epub' });

    const rendition = book.renderTo('viewer', {
        manager: 'default',
        flow: prefs.flow,
        width: '100%',
        height: '100%',
    });

    // ── Apply theme ke rendition ──────────────────────────────
    function applyTheme(themeName, fontSize, fontFam) {
        const t = themes[themeName] || themes.white;

        // Update UI warna
        document.getElementById('topbar').style.background    = t.ui_bg;
        document.getElementById('bottombar').style.background = t.ui_bg;
        document.getElementById('reader-wrap').style.background = t.bg;

        // Update tombol warna
        document.querySelectorAll('.ui-btn').forEach(btn => {
            btn.style.color = t.ui_text;
        });

        // Apply ke konten epub
        rendition.themes.default({
            body: {
                'background':   t.bg   + ' !important',
                'color':        t.text + ' !important',
                'font-family':  fonts[fontFam] || fonts.georgia,
                'font-size':    fontSize + 'px !important',
                'line-height':  '1.8 !important',
                'padding':      '0 32px !important',
                'text-align':   'justify !important',
            },
            p: {
                'text-align': 'justify !important',
                'margin':     '0 0 1em 0 !important',
            },
            'h1,h2,h3,h4': {
                'text-align': 'left !important',
            },
        });

        // Simpan preference
        localStorage.setItem('reader-theme',   themeName);
        localStorage.setItem('reader-fontsize', fontSize);
        localStorage.setItem('reader-fontfam',  fontFam);
    }

    // ── Display ───────────────────────────────────────────────
    book.ready.then(() => {
        return rendition.display(LAST_CFI || undefined);
    }).then(() => {
        document.getElementById('loading-overlay').style.display = 'none';

        applyTheme(prefs.theme, prefs.fontSize, prefs.fontFam);

        // Sync UI state dengan preferences
        syncUI();

        // Event listeners navigasi
        document.getElementById('prev-btn').addEventListener('click', () => rendition.prev());
        document.getElementById('next-btn').addEventListener('click', () => rendition.next());

        document.addEventListener('keyup', (e) => {
            if (e.key === 'ArrowLeft')  rendition.prev();
            if (e.key === 'ArrowRight') rendition.next();
        });

        // Swipe support untuk mobile
        let touchStartX = 0;
        document.getElementById('reader-wrap').addEventListener('touchstart', e => {
            touchStartX = e.changedTouches[0].screenX;
        });
        document.getElementById('reader-wrap').addEventListener('touchend', e => {
            const diff = touchStartX - e.changedTouches[0].screenX;
            if (Math.abs(diff) > 50) {
                diff > 0 ? rendition.next() : rendition.prev();
            }
        });

        return book.locations.generate(1000);

    }).catch((err) => {
        console.error('EPUB render error:', err);
        showError('Gagal merender ebook: ' + err.message);
    });

    // ── Progress tracking ─────────────────────────────────────
    rendition.on('relocated', (location) => {
        if (!location?.start?.cfi) return;

        const cfi = location.start.cfi;
        let percent = 0;

        try {
            if (book.locations?.length()) {
                percent = Math.round(book.locations.percentageFromCfi(cfi) * 100);
            }
        } catch(e) {}

        const indicator = document.getElementById('progress-indicator');
        if (indicator) indicator.textContent = percent + '%';

        const pageInfo = document.getElementById('page-info');
        if (pageInfo && location.start.displayed) {
            pageInfo.textContent =
                location.start.displayed.page + ' / ' + location.start.displayed.total;
        }

        // Progress bar bawah
        const progressBar = document.getElementById('progress-bar-fill');
        if (progressBar) progressBar.style.width = percent + '%';

        fetch(SAVE_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify({
                ebook_id:     parseInt(EBOOK_ID),
                cfi_position: cfi,
                percent:      percent,
            }),
        }).catch(e => console.warn('Progress save failed:', e));
    });

    // ── Settings panel ────────────────────────────────────────
    const settingsBtn   = document.getElementById('settings-btn');
    const settingsPanel = document.getElementById('settings-panel');

    settingsBtn?.addEventListener('click', () => {
        settingsPanel.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!settingsPanel?.contains(e.target) && e.target !== settingsBtn) {
            settingsPanel?.classList.add('hidden');
        }
    });

    // Theme buttons
    document.querySelectorAll('[data-theme]').forEach(btn => {
        btn.addEventListener('click', () => {
            prefs.theme = btn.dataset.theme;
            applyTheme(prefs.theme, prefs.fontSize, prefs.fontFam);
            syncUI();
        });
    });

    // Font size
    document.getElementById('font-increase')?.addEventListener('click', () => {
        if (prefs.fontSize < 24) {
            prefs.fontSize += 2;
            applyTheme(prefs.theme, prefs.fontSize, prefs.fontFam);
            document.getElementById('font-size-display').textContent = prefs.fontSize + 'px';
        }
    });

    document.getElementById('font-decrease')?.addEventListener('click', () => {
        if (prefs.fontSize > 12) {
            prefs.fontSize -= 2;
            applyTheme(prefs.theme, prefs.fontSize, prefs.fontFam);
            document.getElementById('font-size-display').textContent = prefs.fontSize + 'px';
        }
    });

    // Font family
    document.querySelectorAll('[data-font]').forEach(btn => {
        btn.addEventListener('click', () => {
            prefs.fontFam = btn.dataset.font;
            applyTheme(prefs.theme, prefs.fontSize, prefs.fontFam);
            syncUI();
        });
    });

    // Flow toggle
    document.getElementById('flow-toggle')?.addEventListener('click', () => {
        prefs.flow = prefs.flow === 'paginated' ? 'scrolled-doc' : 'paginated';
        localStorage.setItem('reader-flow', prefs.flow);

        // Reload rendition dengan flow baru
        const currentCfi = rendition.currentLocation()?.start?.cfi;
        rendition.flow(prefs.flow);
        if (currentCfi) rendition.display(currentCfi);

        document.getElementById('flow-toggle').textContent =
            prefs.flow === 'paginated' ? '📄 Per Halaman' : '📜 Scroll';
    });

    function syncUI() {
        // Aktif theme button
        document.querySelectorAll('[data-theme]').forEach(btn => {
            const isActive = btn.dataset.theme === prefs.theme;
            btn.style.outline = isActive ? '2px solid #3b82f6' : 'none';
            btn.style.outlineOffset = '2px';
        });

        // Aktif font button
        document.querySelectorAll('[data-font]').forEach(btn => {
            const isActive = btn.dataset.font === prefs.fontFam;
            btn.style.background = isActive ? '#3b82f6' : '';
            btn.style.color = isActive ? '#fff' : '';
        });

        // Font size display
        const display = document.getElementById('font-size-display');
        if (display) display.textContent = prefs.fontSize + 'px';

        // Flow toggle text
        const flowBtn = document.getElementById('flow-toggle');
        if (flowBtn) flowBtn.textContent =
            prefs.flow === 'paginated' ? '📄 Per Halaman' : '📜 Scroll';
    }

    function showError(msg) {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) overlay.innerHTML =
            `<div style="text-align:center;font-family:sans-serif;padding:2rem">
                <p style="color:#ef4444;font-size:14px;margin-bottom:8px">Gagal memuat ebook</p>
                <p style="color:#6b7280;font-size:12px">${msg}</p>
             </div>`;
    }

    // Cleanup
    window.addEventListener('beforeunload', () => {
        if (blobUrl) URL.revokeObjectURL(blobUrl);
    });
});
