<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ebook->title }} — Widyabook</title>
    @vite(['resources/css/app.css', 'resources/js/reader.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Merriweather:ital,wght@0,400;0,700;1,400&family=Lora:ital,wght@0,400;0,600;1,400&display=swap');
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #111827;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
        }

        /* ── Top bar ── */
        #topbar {
            height: 52px;
            background: #111827;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            flex-shrink: 0;
            gap: 12px;
            transition: background .3s;
        }

        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar-center { flex: 1; text-align: center; }
        .topbar-right { display: flex; align-items: center; gap: 8px; }

        .ui-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: rgba(255,255,255,.7);
            padding: 6px 8px;
            border-radius: 6px;
            font-size: 13px;
            transition: background .15s, color .15s;
            white-space: nowrap;
        }
        .ui-btn:hover { background: rgba(255,255,255,.1); color: #fff; }

        #ebook-title {
            font-size: 13px;
            font-weight: 500;
            color: rgba(255,255,255,.8);
            max-width: 300px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        /* ── Reader area ── */
        #reader-wrap {
            flex: 1;
            position: relative;
            background: #ffffff;
            overflow: hidden;
            transition: background .3s;
        }

        #viewer { width: 100%; height: 100%; }

        #loading-overlay {
            position: absolute;
            inset: 0;
            background: #f9fafb;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 10;
            gap: 12px;
        }

        .loading-spinner {
            width: 36px;
            height: 36px;
            border: 3px solid #e5e7eb;
            border-top-color: #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .loading-text {
            font-size: 13px;
            color: #9ca3af;
            font-family: sans-serif;
        }

        /* ── Progress bar ── */
        #progress-bar {
            height: 2px;
            background: rgba(255,255,255,.1);
            flex-shrink: 0;
        }

        #progress-bar-fill {
            height: 100%;
            background: #3b82f6;
            width: 0%;
            transition: width .3s ease;
        }

        /* ── Bottom bar ── */
        #bottombar {
            height: 56px;
            background: #111827;
            border-top: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            flex-shrink: 0;
            transition: background .3s;
        }

        .nav-btn {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.1);
            color: rgba(255,255,255,.8);
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all .15s;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-btn:hover { background: rgba(255,255,255,.15); color: #fff; }

        #nav-next { background: #3b82f6; border-color: #3b82f6; color: #fff; }
        #nav-next:hover { background: #2563eb; }

        #page-info { font-size: 12px; color: rgba(255,255,255,.4); }
        #progress-indicator { font-size: 12px; color: rgba(255,255,255,.5); min-width: 36px; text-align: center; }

        /* ── Settings panel ── */
        #settings-panel {
            position: absolute;
            top: 58px;
            right: 8px;
            width: 260px;
            background: #1f2937;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
            padding: 16px;
            z-index: 100;
            box-shadow: 0 8px 32px rgba(0,0,0,.4);
        }

        .settings-section { margin-bottom: 16px; }
        .settings-section:last-child { margin-bottom: 0; }

        .settings-label {
            font-size: 10px;
            font-weight: 600;
            color: rgba(255,255,255,.4);
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 8px;
        }

        /* Theme buttons */
        .theme-btns { display: flex; gap: 8px; }
        .theme-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 2px solid rgba(255,255,255,.15);
            cursor: pointer;
            transition: all .15s;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .theme-btn:hover { transform: scale(1.1); }

        /* Font size */
        .fontsize-ctrl {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,.06);
            border-radius: 8px;
            padding: 4px;
        }
        .fs-btn {
            width: 28px;
            height: 28px;
            background: rgba(255,255,255,.1);
            border: none;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .15s;
        }
        .fs-btn:hover { background: rgba(255,255,255,.2); }
        #font-size-display {
            flex: 1;
            text-align: center;
            font-size: 12px;
            color: rgba(255,255,255,.7);
        }

        /* Font family */
        .font-btns { display: flex; gap: 6px; }
        .font-btn {
            flex: 1;
            padding: 6px 4px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 6px;
            color: rgba(255,255,255,.6);
            cursor: pointer;
            font-size: 10px;
            text-align: center;
            transition: all .15s;
        }
        .font-btn:hover { background: rgba(255,255,255,.12); }

        /* Flow toggle */
        #flow-toggle {
            width: 100%;
            padding: 8px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 8px;
            color: rgba(255,255,255,.7);
            cursor: pointer;
            font-size: 12px;
            text-align: center;
            transition: all .15s;
        }
        #flow-toggle:hover { background: rgba(255,255,255,.1); }

        .settings-divider {
            height: 1px;
            background: rgba(255,255,255,.08);
            margin: 12px 0;
        }
    </style>
</head>
<body>

    {{-- Data untuk reader.js --}}
    <div id="epub-reader-data"
        data-stream-url="{{ route('user.ebook.stream', $ebook) }}"
        data-save-url="{{ route('user.reading.progress') }}"
        data-ebook-id="{{ $ebook->id }}"
        data-csrf="{{ csrf_token() }}"
        data-last-cfi="{{ $progress?->cfi_position ?? '' }}"
        style="display:none">
    </div>

    {{-- TOP BAR ─────────────────────────────────── --}}
    <div id="topbar">
        <div class="topbar-left">
            <a href="{{ route('user.ebooks.show', $ebook) }}"
               class="ui-btn" style="display:flex;align-items:center;gap:6px">
                ← Kembali
            </a>
        </div>

        <div class="topbar-center">
            <span id="ebook-title">{{ $ebook->title }}</span>
        </div>

        <div class="topbar-right">
            <span id="progress-indicator" class="ui-btn" style="cursor:default">0%</span>

            {{-- Settings toggle --}}
            <button id="settings-btn" class="ui-btn" title="Pengaturan tampilan">
                ⚙ Tampilan
            </button>
        </div>
    </div>

    {{-- SETTINGS PANEL ───────────────────────────── --}}
    <div id="settings-panel" class="hidden" style="position:fixed;top:58px;right:8px">

        {{-- Tema latar --}}
        <div class="settings-section">
            <div class="settings-label">Tema latar</div>
            <div class="theme-btns">
                <button class="theme-btn" data-theme="white"
                    style="background:#ffffff;border-color:#d1d5db" title="Putih">☀</button>
                <button class="theme-btn" data-theme="sepia"
                    style="background:#f4ede3;border-color:#c9a87c" title="Sepia">🌅</button>
                <button class="theme-btn" data-theme="dark"
                    style="background:#1a1a2e;border-color:#4a4a6a;color:#fff" title="Gelap">🌙</button>
            </div>
        </div>

        <div class="settings-divider"></div>

        {{-- Ukuran font --}}
        <div class="settings-section">
            <div class="settings-label">Ukuran teks</div>
            <div class="fontsize-ctrl">
                <button id="font-decrease" class="fs-btn">−</button>
                <span id="font-size-display">16px</span>
                <button id="font-increase" class="fs-btn">+</button>
            </div>
        </div>

        <div class="settings-divider"></div>

        {{-- Font family --}}
        <div class="settings-section">
            <div class="settings-label">Jenis font</div>
            <div class="font-btns">
                <button class="font-btn" data-font="georgia"
                    style="font-family:Georgia,serif">Georgia</button>
                <button class="font-btn" data-font="inter"
                    style="font-family:Inter,sans-serif">Inter</button>
                <button class="font-btn" data-font="merriweather"
                    style="font-family:Merriweather,serif">Merriweather</button>
            </div>
        </div>

        <div class="settings-divider"></div>

        {{-- Mode baca --}}
        <div class="settings-section">
            <div class="settings-label">Mode baca</div>
            <button id="flow-toggle">📄 Per Halaman</button>
        </div>

    </div>

    {{-- READER AREA ───────────────────────────────── --}}
    <div id="reader-wrap">
        <div id="loading-overlay">
            <div class="loading-spinner"></div>
            <p class="loading-text">Memuat ebook...</p>
        </div>
        <div id="viewer"></div>
    </div>

    {{-- PROGRESS BAR ─────────────────────────────── --}}
    <div id="progress-bar">
        <div id="progress-bar-fill"></div>
    </div>

    {{-- BOTTOM BAR ───────────────────────────────── --}}
    <div id="bottombar">
        <button id="prev-btn" class="nav-btn">
            ← Sebelumnya
        </button>

        <span id="page-info"></span>

        <button id="nav-next" id="next-btn" class="nav-btn">
            Berikutnya →
        </button>
    </div>

    <script>
    // Fix: pastikan next-btn punya id yang benar
    document.querySelector('#nav-next').id = 'next-btn';
    </script>

</body>
</html>
