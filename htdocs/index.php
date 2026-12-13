<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#7c3aed">
    <meta name="description" content="Anime & Waifu Vault - Koleksi Anime dan Waifu Favoritmu">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="WaifuVault">
    <title>Anime & Waifu Vault ✨</title>
    <link rel="icon" type="image/png" href="icons/icon.png">
    <link rel="apple-touch-icon" href="icons/icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css"
        crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"
        crossorigin="anonymous"></script>
    <link rel="manifest" href="manifest.php" crossorigin="use-credentials">
    <link rel="apple-touch-icon" href="icons/icon.png">
    <script src="vendor/tailwindcss-cdn.js"></script>
    <!-- SortableJS: dimuat dari CDN, TIDAK dicache oleh SW (lihat service-worker.js Rule 0) -->
    <!-- Browser mengelola HTTP cache-nya sendiri. crossorigin dihapus agar tidak ada CORS preflight -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Nunito:wght@400;600;700;800&display=swap');




        .logo img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 2px solid #7c3aed;
        }

        #splash-screen img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
        }

        html,
        body {
            max-width: 100%;
            overflow-x: hidden;
            position: relative;
            margin: 0;
            padding: 0;
        }

        main {
            overflow-x: hidden;
            width: 100%;
        }

        /* KEMBALI KE ANIMASI LAMA YANG SANGAT RINGAN DI HP (HW Accelerated) */
        .card-entrance {
            /* Animasi otomatis jalan saat halaman dibuka, tanpa menunggu scroll */
            animation: cardFadeIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            /* Mengaktifkan GPU HP untuk menanggung beban animasi */
            transform: translateZ(0);
            -webkit-transform: translateZ(0);
            will-change: transform, opacity;
        }

        @keyframes cardFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px) translateZ(0);
                -webkit-transform: translateY(30px) translateZ(0);
            }

            to {
                opacity: 1;
                transform: translateY(0) translateZ(0);
                -webkit-transform: translateY(0) translateZ(0);
            }
        }


        .page-header-sticky {
            position: relative;
            background: transparent !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border: none !important;
            box-shadow: none !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        :root {
            --glass: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
            --purple-glow: rgba(167, 139, 250, 0.3);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0a1e;
            min-height: 100vh;
            color: #e2d9f3;
            overflow-x: hidden;
        }

        html.modal-open,
        body.modal-open {
            overflow: hidden;
        }

        body.modal-open {
            position: fixed;
            left: 0;
            right: 0;
            width: 100%;
        }

        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse at 20% 20%, rgba(124, 58, 237, 0.2) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 80%, rgba(236, 72, 153, 0.15) 0%, transparent 60%),
                radial-gradient(ellipse at 50% 50%, rgba(59, 130, 246, 0.1) 0%, transparent 60%);
            z-index: 0;
            pointer-events: none;
        }

        /* Theme settings trigger + popup */
        #navbar-brand-row {
            position: relative;
        }

        .theme-settings-btn {
            margin-left: auto;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(167, 139, 250, 0.35);
            color: #e9ddff;
            border-radius: 999px;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.04em;
            cursor: pointer;
            transition: all 0.2s ease;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .theme-settings-btn:hover {
            background: rgba(167, 139, 250, 0.2);
            border-color: rgba(196, 181, 253, 0.65);
            color: #fff;
        }

        .theme-settings-panel {
            --theme-panel-peek: 38px;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 242px !important;
            min-width: 0 !important;
            max-width: calc(100vw - 24px) !important;
            max-height: calc(100dvh - 88px);
            padding: 10px;
            border-radius: 16px;
            border: 1px solid rgba(167, 139, 250, 0.3);
            background: rgba(15, 10, 30, 0.92);
            box-shadow: 0 18px 30px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            z-index: 300;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            overflow: hidden;
            clip-path: inset(0 0 calc(100% - var(--theme-panel-peek)) 0 round 999px);
            filter: blur(8px);
            transform: translateY(-6px) scaleX(0.52) scaleY(0.22);
            transform-origin: top right;
            transition:
                opacity 0.18s ease,
                transform 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                clip-path 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                filter 0.28s ease,
                visibility 0s linear 0.42s;
        }

        .theme-settings-panel.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            overflow-y: auto;
            scrollbar-width: thin;
            clip-path: inset(0 0 0 0 round 16px);
            filter: blur(0);
            transform: translateY(0) scaleX(1) scaleY(1);
            transition:
                opacity 0.18s ease,
                transform 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                clip-path 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                filter 0.28s ease,
                visibility 0s linear 0s;
        }

        .theme-settings-panel.closing {
            opacity: 0;
            visibility: visible;
            pointer-events: none;
            clip-path: inset(0 0 calc(100% - var(--theme-panel-peek)) 0 round 999px);
            filter: blur(8px);
            transform: translateY(-6px) scaleX(0.52) scaleY(0.22);
            transition:
                opacity 0.18s ease,
                transform 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                clip-path 0.42s cubic-bezier(0.22, 1, 0.36, 1),
                filter 0.28s ease,
                visibility 0s linear 0s;
        }

        .theme-settings-title {
            font-size: 11px;
            font-weight: 700;
            color: rgba(226, 217, 243, 0.82);
            margin-bottom: 8px;
            opacity: 0;
            transform: translateY(-4px);
        }

        .theme-settings-panel.open .theme-settings-title {
            animation: themeOptionIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            animation-delay: 0.14s;
        }

        .theme-option-btn {
            width: 100%;
            text-align: left;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.04);
            color: #e9ddff;
            font-size: 11.5px;
            font-weight: 700;
            padding: 7px 11px;
            transition: all 0.2s ease;
            opacity: 0;
            transform: translateY(-6px);
        }

        .theme-option-btn+.theme-option-btn {
            margin-top: 6px;
        }

        .theme-settings-panel.open .theme-option-btn {
            animation: themeOptionIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .theme-settings-panel.open .theme-option-btn:nth-of-type(1) {
            animation-delay: 0.18s;
        }

        .theme-settings-panel.open .theme-option-btn:nth-of-type(2) {
            animation-delay: 0.23s;
        }

        .theme-settings-panel.open .theme-option-btn:nth-of-type(3) {
            animation-delay: 0.28s;
        }

        .theme-settings-panel.closing .theme-settings-title,
        .theme-settings-panel.closing .theme-option-btn {
            animation: themeOptionOut 0.24s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .theme-settings-panel.closing .theme-settings-title {
            animation-delay: 0s;
        }

        .theme-settings-panel.closing .theme-option-btn:nth-of-type(1) {
            animation-delay: 0.02s;
        }

        .theme-settings-panel.closing .theme-option-btn:nth-of-type(2) {
            animation-delay: 0.05s;
        }

        .theme-settings-panel.closing .theme-option-btn:nth-of-type(3) {
            animation-delay: 0.08s;
        }

        @keyframes themeOptionIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes themeOptionOut {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

            to {
                opacity: 0;
                transform: translateY(-5px) scale(0.985);
            }
        }

        .theme-settings-btn.theme-picked {
            animation: themeButtonPulse 0.42s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes themeButtonPulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 rgba(167, 139, 250, 0);
            }

            45% {
                transform: scale(0.96);
                box-shadow: 0 0 0 6px rgba(167, 139, 250, 0.12);
            }

            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(167, 139, 250, 0);
            }
        }

        .theme-option-btn:hover {
            background: rgba(167, 139, 250, 0.18);
            border-color: rgba(196, 181, 253, 0.6);
            color: #fff;
        }

        .theme-option-btn.active {
            background: rgba(167, 139, 250, 0.3);
            border-color: rgba(196, 181, 253, 0.8);
            color: #fff;
        }

        /* Theme: light */
        body.theme-light {
            background: #f4f6fb;
            color: #1f2937;
        }

        body.theme-light::before {
            background:
                radial-gradient(ellipse at 20% 20%, rgba(56, 189, 248, 0.11) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 80%, rgba(251, 113, 133, 0.09) 0%, transparent 60%),
                radial-gradient(ellipse at 50% 50%, rgba(129, 140, 248, 0.08) 0%, transparent 60%);
        }

        body.theme-light #navbar {
            background: rgba(255, 255, 255, 0.85);
            border-bottom: 1px solid rgba(15, 23, 42, 0.12);
        }

        body.theme-light .shiny-text-vault {
            background: none;
            -webkit-text-fill-color: #111827;
            color: #111827;
            animation: none;
        }

        body.theme-light .theme-settings-btn {
            background: rgba(15, 23, 42, 0.05);
            border-color: rgba(15, 23, 42, 0.2);
            color: #1f2937;
        }

        body.theme-light .theme-settings-panel {
            background: rgba(255, 255, 255, 0.96);
            border-color: rgba(15, 23, 42, 0.14);
        }

        body.theme-light .theme-settings-title {
            color: #475569;
        }

        body.theme-light .theme-option-btn {
            background: rgba(15, 23, 42, 0.05);
            border-color: rgba(15, 23, 42, 0.12);
            color: #1f2937;
        }

        body.theme-light .theme-option-btn.active {
            background: rgba(99, 102, 241, 0.18);
            border-color: rgba(99, 102, 241, 0.45);
            color: #1f2937;
        }

        body.theme-light .glass,
        body.theme-light .glass-card,
        body.theme-light .modal-box,
        body.theme-light .modern-switcher,
        body.theme-light .modern-filter-switcher,
        body.theme-light .bottom-nav-switcher {
            background: rgba(255, 255, 255, 0.74) !important;
            border-color: rgba(15, 23, 42, 0.14) !important;
            backdrop-filter: blur(16px) saturate(140%) !important;
            -webkit-backdrop-filter: blur(16px) saturate(140%) !important;
            box-shadow:
                0 10px 24px rgba(148, 163, 184, 0.14),
                inset 0 1px 0 rgba(255, 255, 255, 0.62) !important;
        }

        /* Light mode: semua teks card dibuat gelap agar tidak kontras putih */
        body.theme-light .glass-card,
        body.theme-light .glass-card h1,
        body.theme-light .glass-card h2,
        body.theme-light .glass-card h3,
        body.theme-light .glass-card h4,
        body.theme-light .glass-card p,
        body.theme-light .glass-card span,
        body.theme-light .glass-card small,
        body.theme-light .glass-card .text-white,
        body.theme-light .glass-card .text-gray-300,
        body.theme-light .glass-card .text-gray-400,
        body.theme-light .glass-card .text-gray-500,
        body.theme-light .glass-card .text-purple-200,
        body.theme-light .glass-card .text-purple-300,
        body.theme-light .glass-card .text-purple-400,
        body.theme-light .glass-card .text-pink-300 {
            color: #111827 !important;
        }

        body.theme-light .glass-card .status-badge {
            color: #111827 !important;
            font-weight: 800;
        }

        body.theme-light .glass-input {
            background: rgba(255, 255, 255, 0.95);
            border-color: rgba(15, 23, 42, 0.18);
            color: #111827;
        }

        body.theme-light .glass-input::placeholder {
            color: rgba(55, 65, 81, 0.5);
        }

        body.theme-light .tab-btn {
            color: #334155 !important;
        }

        body.theme-light .tab-btn.active {
            color: #111827 !important;
        }

        body.theme-light .bottom-nav-switcher {
            background: rgba(255, 255, 255, 0.74) !important;
            border: 1px solid rgba(148, 163, 184, 0.28) !important;
            box-shadow:
                0 16px 38px rgba(148, 163, 184, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.55),
                inset 0 -1px 0 rgba(148, 163, 184, 0.18) !important;
            backdrop-filter: blur(24px) saturate(145%) !important;
            -webkit-backdrop-filter: blur(24px) saturate(145%) !important;
        }

        body.theme-light .bottom-nav-switcher label {
            color: rgba(71, 85, 105, 0.76) !important;
        }

        body.theme-light .bottom-nav-switcher label:has(input:checked) {
            color: #0f172a !important;
        }

        body.theme-light .bottom-nav-switcher .bnav-layer {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(241, 245, 249, 0.85)) !important;
            border: 1px solid rgba(203, 213, 225, 0.82) !important;
            box-shadow:
                0 10px 24px -8px rgba(148, 163, 184, 0.38),
                inset 0 1px 0 rgba(255, 255, 255, 0.95) !important;
        }

        body.theme-light .text-white,
        body.theme-light .text-purple-200,
        body.theme-light .text-purple-300,
        body.theme-light .text-purple-400,
        body.theme-light .text-pink-300,
        body.theme-light .text-gray-400,
        body.theme-light .text-gray-500,
        body.theme-light .text-gray-300 {
            color: #1f2937 !important;
        }

        body.theme-light .shiny-text-vault {
            background: linear-gradient(120deg, #5b21b6 0%, #7c3aed 35%, #ec4899 50%, #7c3aed 65%, #5b21b6 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
            animation: shine-animation 2.4s linear infinite;
        }

        body.theme-light #stats-grid .stat-card-inner {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.82), rgba(245, 248, 255, 0.68)) !important;
            border: 1px solid rgba(148, 163, 184, 0.22) !important;
            box-shadow:
                0 18px 40px rgba(148, 163, 184, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.92) !important;
            backdrop-filter: blur(18px) saturate(135%) !important;
            -webkit-backdrop-filter: blur(18px) saturate(135%) !important;
        }

        body.theme-light #stats-grid .star-border-container {
            background: rgba(255, 255, 255, 0.52);
            box-shadow: 0 20px 42px rgba(148, 163, 184, 0.18);
        }

        body.theme-light #stat-total,
        body.theme-light #stat-completed,
        body.theme-light #stat-watching,
        body.theme-light #stat-waifus {
            text-shadow: 0 8px 24px rgba(255, 255, 255, 0.45);
        }

        body.theme-light #stat-total {
            color: #7c3aed !important;
        }

        body.theme-light #stat-completed {
            color: #4ade80 !important;
        }

        body.theme-light #stat-watching {
            color: #60a5fa !important;
        }

        body.theme-light #stat-waifus {
            color: #ec4899 !important;
        }

        body.theme-light #stats-grid .stat-card-inner .text-xs {
            color: #1f2937 !important;
        }

        body.theme-light .glass-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.78), rgba(246, 248, 252, 0.64)) !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
            box-shadow:
                0 18px 36px rgba(148, 163, 184, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.86),
                inset 0 -1px 0 rgba(203, 213, 225, 0.2) !important;
        }

        body.theme-light .glass-card::before {
            background:
                radial-gradient(140px 90px at 14% 10%, rgba(255, 255, 255, 0.34), transparent 70%),
                radial-gradient(220px 130px at 85% 100%, rgba(139, 92, 246, 0.08), transparent 72%);
        }

        body.theme-light .glass-card:hover {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.92), rgba(243, 246, 255, 0.78)) !important;
            border-color: rgba(124, 58, 237, 0.25) !important;
            box-shadow:
                0 22px 42px rgba(129, 140, 248, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.95),
                inset 0 -1px 0 rgba(196, 181, 253, 0.24) !important;
        }

        body.theme-light .anime-card .status-badge,
        body.theme-light #det-anime-status.status-badge {
            color: #1f2937 !important;
            border-width: 1px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.55);
        }


        body.theme-light .status-watching {
            background: rgba(96, 165, 250, 0.18);
            border-color: rgba(59, 130, 246, 0.26);
            color: #1d4ed8;
        }

        body.theme-light .status-completed {
            background: rgba(74, 222, 128, 0.2);
            border-color: rgba(34, 197, 94, 0.28);
            color: #166534;
        }

        body.theme-light .status-on_hold {
            background: rgba(250, 204, 21, 0.18);
            border-color: rgba(234, 179, 8, 0.26);
            color: #92400e;
        }

        body.theme-light .status-dropped {
            background: rgba(251, 113, 133, 0.18);
            border-color: rgba(244, 63, 94, 0.24);
            color: #be123c;
        }

        body.theme-light .status-plan_to_watch {
            background: rgba(192, 132, 252, 0.18);
            border-color: rgba(147, 51, 234, 0.22);
            color: #6b21a8;
        }

        body.theme-light .heart-btn:not(.fav) {
            color: rgba(71, 85, 105, 0.6);
        }

        body.theme-light .waifu-card .absolute.bg-black\/40,
        body.theme-light .waifu-card-list .absolute.bg-black\/40 {
            background: rgba(255, 255, 255, 0.72) !important;
            color: #334155 !important;
            border: 1px solid rgba(148, 163, 184, 0.2);
        }

        body.theme-light .btn-edit {
            background: rgba(124, 58, 237, 0.1);
            border-color: rgba(124, 58, 237, 0.24);
            color: #7c3aed;
        }

        body.theme-light .btn-edit:hover {
            background: rgba(124, 58, 237, 0.18);
            border-color: rgba(124, 58, 237, 0.34);
            color: #6d28d9;
        }

        body.theme-light .btn-danger {
            background: rgba(251, 113, 133, 0.1);
            border-color: rgba(244, 63, 94, 0.24);
            color: #ef4444;
        }

        body.theme-light .btn-danger:hover {
            background: rgba(251, 113, 133, 0.18);
            border-color: rgba(244, 63, 94, 0.34);
            color: #dc2626;
        }

        body.theme-light .dashboard-see-all {
            background: rgba(255, 255, 255, 0.74);
            border-color: rgba(148, 163, 184, 0.22);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.9),
                0 10px 24px rgba(148, 163, 184, 0.16);
            color: #111827 !important;
        }

        body.theme-light .dashboard-panel {
            border-color: rgba(148, 163, 184, 0.2);
            background:
                linear-gradient(145deg, rgba(255, 255, 255, 0.78), rgba(246, 248, 252, 0.55)),
                rgba(255, 255, 255, 0.64);
            box-shadow:
                0 14px 30px rgba(148, 163, 184, 0.14),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(14px) saturate(132%);
            -webkit-backdrop-filter: blur(14px) saturate(132%);
        }

        body.theme-light .dashboard-panel::after {
            background: linear-gradient(90deg, transparent, rgba(148, 163, 184, 0.34), transparent);
        }

        body.theme-light .dashboard-panel-fav-waifu::before {
            background:
                radial-gradient(180px 120px at 110% -10%, rgba(251, 113, 133, 0.16), transparent 65%),
                radial-gradient(160px 110px at 0% 110%, rgba(244, 114, 182, 0.1), transparent 62%);
        }

        body.theme-light .dashboard-panel-fav-anime::before {
            background:
                radial-gradient(180px 120px at 110% -10%, rgba(129, 140, 248, 0.18), transparent 65%),
                radial-gradient(160px 110px at 0% 110%, rgba(96, 165, 250, 0.1), transparent 62%);
        }

        body.theme-light .dashboard-panel-recent::before {
            background:
                radial-gradient(180px 120px at 110% -10%, rgba(56, 189, 248, 0.16), transparent 65%),
                radial-gradient(160px 110px at 0% 110%, rgba(34, 197, 94, 0.08), transparent 62%);
        }

        body.theme-light:not(.reduce-motion) .dashboard-panel::before {
            animation: dashboardPanelGlowShift 8.5s ease-in-out infinite alternate;
        }

        body.theme-light:not(.reduce-motion) .dashboard-panel:hover {
            transform: translateY(-2px);
            box-shadow:
                0 18px 34px rgba(148, 163, 184, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
            border-color: rgba(129, 140, 248, 0.28);
            transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
        }

        @keyframes dashboardPanelGlowShift {
            0% {
                background-position: 0% 0%, 100% 100%;
                opacity: 0.95;
            }

            100% {
                background-position: 8% -6%, 92% 106%;
                opacity: 1;
            }
        }

        body.theme-light #btn-more-waifu {
            color: #111827 !important;
        }

        body.theme-light .dashboard-see-all:hover {
            background: rgba(255, 255, 255, 0.9);
            color: #111827 !important;
        }

        body.theme-light .toast-item {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(241, 245, 249, 0.82)) !important;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            border-left-width: 4px !important;
            color: #1e293b !important;
            box-shadow:
                0 18px 38px rgba(148, 163, 184, 0.22),
                inset 0 1px 0 rgba(255, 255, 255, 0.96) !important;
            backdrop-filter: blur(18px) saturate(145%) !important;
            -webkit-backdrop-filter: blur(18px) saturate(145%) !important;
        }

        body.theme-light .toast-title {
            color: #334155 !important;
        }

        body.theme-light .toast-desc {
            color: #64748b !important;
        }

        body.theme-light .toast-item.success {
            border-left-color: #10b981 !important;
        }

        body.theme-light .toast-item.success .toast-title {
            color: #059669 !important;
        }

        body.theme-light .toast-item.error {
            border-left-color: #ef4444 !important;
        }

        body.theme-light .toast-item.error .toast-title {
            color: #dc2626 !important;
        }

        body.theme-light .toast-item.info {
            border-left-color: #3b82f6 !important;
        }

        body.theme-light .toast-item.info .toast-title {
            color: #2563eb !important;
        }

        body.theme-light .toast-item.warning {
            border-left-color: #f59e0b !important;
        }

        body.theme-light .toast-item.warning .toast-title {
            color: #d97706 !important;
        }

        @media (min-width: 640px) {
            #navbar .max-w-6xl {
                align-items: center;
            }

            #navbar-brand-row {
                flex: 1 1 auto;
                width: 100%;
                gap: 18px;
                justify-content: flex-start;
            }

            #theme-settings-btn {
                order: 2;
                margin-left: auto !important;
                margin-right: 0;
                flex-shrink: 0;
            }

            #navbar-title {
                order: 1;
            }

        }

        body.theme-light #page-anime h2,
        body.theme-light #page-waifu h2,
        body.theme-light #page-anime p.text-sm,
        body.theme-light #page-waifu p.text-sm,
        body.theme-light #dashboard-user-name,
        body.theme-light #page-dashboard .text-purple-400\/70 {
            color: #1e293b !important;
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.7);
        }

        body.theme-light .label,
        body.theme-light #anime-modal-title,
        body.theme-light #waifu-modal-title,
        body.theme-light #search-loading,
        body.theme-light #search-waifu-loading,
        body.theme-light #det-anime-genres,
        body.theme-light #det-anime-eps,
        body.theme-light #det-waifu-anime,
        body.theme-light #det-waifu-bio,
        body.theme-light #detail-subtitle {
            color: #64748b !important;
        }

        body.theme-light #anime-modal .mb-5,
        body.theme-light #waifu-modal .mb-5 {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.08), rgba(236, 72, 153, 0.08)) !important;
            border-color: rgba(196, 181, 253, 0.52) !important;
        }

        body.theme-light .modern-switcher,
        body.theme-light .modern-filter-switcher {
            background: var(--pill-track-bg, var(--control-bg)) !important;
            border-color: var(--border-glass) !important;
            box-shadow:
                var(--shadow-glass) !important;
        }

        body.theme-light .modern-switcher label,
        body.theme-light .modern-filter-switcher label,
        body.theme-light .modern-switcher .text,
        body.theme-light .modern-filter-switcher .text {
            color: var(--text-soft) !important;
            text-shadow: none !important;
        }

        body.theme-light .modern-switcher label:has(input:checked),
        body.theme-light .modern-filter-switcher label:has(input:checked),
        body.theme-light .modern-switcher label:has(input:checked) .text,
        body.theme-light .modern-filter-switcher label:has(input:checked) .text {
            color: var(--text-main) !important;
        }

        body.theme-light .modern-switcher .layer,
        body.theme-light .modern-filter-switcher .layer {
            background: var(--control-layer) !important;
            border-color: var(--control-layer-border) !important;
            box-shadow: var(--pill-rest-shadow) !important;
        }

        body.theme-light #anime-sub-controls .glass-input,
        body.theme-light #waifu-sub-controls .glass-input,
        body.theme-light .pagination-per-page .glass-input {
            background: rgba(255, 255, 255, 0.96) !important;
            color: #334155 !important;
            border-color: rgba(203, 213, 225, 0.8) !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.95),
                0 6px 16px rgba(148, 163, 184, 0.08) !important;
        }

        body.theme-light #anime-sub-controls .glass-input::placeholder,
        body.theme-light #waifu-sub-controls .glass-input::placeholder {
            color: rgba(100, 116, 139, 0.48);
        }

        body.theme-light #anime-sub-controls .text-purple-100,
        body.theme-light #waifu-sub-controls .text-purple-100,
        body.theme-light #anime-sub-controls .text-purple-400,
        body.theme-light #waifu-sub-controls .text-purple-400,
        body.theme-light #anime-sub-controls .text-gray-500,
        body.theme-light #waifu-sub-controls .text-gray-500 {
            color: #64748b !important;
        }

        body.theme-light #anime-sub-controls,
        body.theme-light #waifu-sub-controls {
            background: rgba(255, 255, 255, 0.72) !important;
            border-color: rgba(191, 219, 254, 0.45) !important;
        }

        body.theme-light #anime-sub-controls .filter-row-element,
        body.theme-light #waifu-sub-controls .filter-row-element,
        body.theme-light #anime-sub-controls .filter-row-element span,
        body.theme-light #waifu-sub-controls .filter-row-element span,
        body.theme-light #anime-sub-controls button,
        body.theme-light #waifu-sub-controls button,
        body.theme-light #anime-sub-controls select,
        body.theme-light #waifu-sub-controls select,
        body.theme-light #anime-sub-controls option,
        body.theme-light #waifu-sub-controls option,
        body.theme-light #anime-sub-controls label,
        body.theme-light #waifu-sub-controls label,
        body.theme-light #current-sort-label,
        body.theme-light #current-waifu-sort-label {
            color: #64748b !important;
            font-weight: 800 !important;
            text-shadow: none !important;
        }

        body.theme-light #anime-sub-controls .glass-input-search,
        body.theme-light #waifu-sub-controls .glass-input-search,
        body.theme-light #anime-sub-controls .glass-input-search::placeholder,
        body.theme-light #waifu-sub-controls .glass-input-search::placeholder {
            color: rgba(100, 116, 139, 0.78) !important;
            font-weight: 700 !important;
            text-shadow: none !important;
        }

        body.theme-light #anime-sub-controls .filter-row-element svg,
        body.theme-light #waifu-sub-controls .filter-row-element svg,
        body.theme-light #anime-sub-controls #sort-icon,
        body.theme-light #waifu-sub-controls #waifu-sort-icon {
            color: #64748b !important;
        }

        body.theme-light #page-anime .control-pill-btn,
        body.theme-light #page-waifu .control-pill-btn {
            background: linear-gradient(135deg, rgba(237, 233, 254, 0.82), rgba(224, 231, 255, 0.7)) !important;
            border-color: rgba(196, 181, 253, 0.72) !important;
            color: #7c3aed !important;
            box-shadow:
                0 12px 28px rgba(167, 139, 250, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.95) !important;
        }

        body.theme-light #page-anime .control-pill-btn span,
        body.theme-light #page-waifu .control-pill-btn span {
            color: #7c3aed !important;
        }

        body.theme-light .custom-select-btn {
            background: rgba(255, 255, 255, 0.96) !important;
            border: 1px solid rgba(203, 213, 225, 0.84) !important;
            color: #334155 !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.94),
                0 8px 20px rgba(148, 163, 184, 0.12) !important;
        }

        body.theme-light .custom-select-btn:hover {
            background: rgba(248, 250, 252, 0.98) !important;
        }

        body.theme-light .custom-dropdown-menu::before {
            background-color: rgba(255, 255, 255, 0.78);
        }

        body.theme-light .glass-inner {
            background-color: rgba(255, 255, 255, 0.92);
            border-color: rgba(226, 232, 240, 0.95);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.96),
                0 10px 28px rgba(148, 163, 184, 0.12);
        }

        body.theme-light .dropdown-item {
            color: #475569;
            text-shadow: none;
        }

        body.theme-light .dropdown-item:hover,
        body.theme-light .dropdown-item.active {
            background-color: rgba(237, 233, 254, 0.9);
            color: #6d28d9;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.88);
        }

        /* GANTI BAGIAN INI: body.theme-light #anime-modal .modal-box, dkk */
        body.theme-light #anime-modal .modal-box,
        body.theme-light #waifu-modal .modal-box,
        body.theme-light #profile-settings-modal .modal-box,
        body.theme-light #favorites-list-modal .modal-box,
        body.theme-light #confirm-modal .modal-box,
        body.theme-light #crop-modal .modal-box,
        body.theme-light #detail-modal-anime .modal-box,
        body.theme-light #detail-modal-waifu .modal-box,
        body.theme-light #modal-detail .modal-box {
            /* Background dipernis agar lebih bening (Opacity 64% - 42%) */
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.64), rgba(245, 247, 252, 0.42)) !important;
            border-color: rgba(255, 255, 255, 0.6) !important;
            /* Border putih tegas tapi tipis */
            backdrop-filter: blur(24px) saturate(180%) !important;
            /* Blur ditingkatkan */
            -webkit-backdrop-filter: blur(24px) saturate(180%) !important;
            box-shadow:
                0 24px 56px rgba(148, 163, 184, 0.22),
                inset 0 1px 0 rgba(255, 255, 255, 0.85) !important;
            /* Pantulan cahaya atas lebih terang */
        }

        body.theme-light #detail-modal-anime .modal-box::before,
        body.theme-light #detail-modal-waifu .modal-box::before,
        body.theme-light #modal-detail .modal-box::before {
            background:
                radial-gradient(140px 90px at 14% 10%, rgba(255, 255, 255, 0.4), transparent 70%),
                radial-gradient(220px 130px at 85% 100%, rgba(139, 92, 246, 0.08), transparent 72%);
        }

        body.theme-light #detail-modal-anime .text-white,
        body.theme-light #detail-modal-waifu .text-white,
        body.theme-light #modal-detail .text-white,
        body.theme-light #profile-settings-modal .text-white,
        body.theme-light #fav-modal-title,
        body.theme-light #confirm-title,
        body.theme-light #confirm-desc,
        body.theme-light #detail-title,
        body.theme-light #det-anime-judul,
        body.theme-light #det-waifu-nama,
        body.theme-light #det-waifu-umur {
            color: #1e293b !important;
        }

        body.theme-light #detail-modal-anime button[class*="bg-black"],
        body.theme-light #detail-modal-waifu button[class*="bg-black"],
        body.theme-light #modal-detail button[class*="bg-black"],
        body.theme-light #favorites-list-modal .fav-top-row button {
            background: rgba(255, 255, 255, 0.86) !important;
            color: #475569 !important;
            border: 1px solid rgba(148, 163, 184, 0.22);
            box-shadow: 0 8px 20px rgba(148, 163, 184, 0.14);
        }

        body.theme-light #detail-modal-anime button[class*="bg-black"]:hover,
        body.theme-light #detail-modal-waifu button[class*="bg-black"]:hover,
        body.theme-light #modal-detail button[class*="bg-black"]:hover,
        body.theme-light #favorites-list-modal .fav-top-row button:hover {
            background: rgba(248, 250, 252, 0.96) !important;
            color: #334155 !important;
        }

        body.theme-light #favorites-list-modal .sticky-header-fix {
            background: rgba(255, 255, 255, 0.88) !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
            box-shadow: 0 10px 26px rgba(148, 163, 184, 0.14);
        }

        body.theme-light #anime-modal input[type="file"],
        body.theme-light #waifu-modal input[type="file"],
        body.theme-light #profile-settings-modal input[type="file"] {
            color: #475569 !important;
        }

        body.theme-light #anime-modal .modal-box input[type="file"]::file-selector-button,
        body.theme-light #waifu-modal .modal-box input[type="file"]::file-selector-button,
        body.theme-light #anime-modal .modal-box input[type="file"]::-webkit-file-upload-button,
        body.theme-light #waifu-modal .modal-box input[type="file"]::-webkit-file-upload-button,
        body.theme-light #profile-settings-modal .modal-box input[type="file"]::file-selector-button,
        body.theme-light #profile-settings-modal .modal-box input[type="file"]::-webkit-file-upload-button {
            background: rgba(255, 255, 255, 0.98) !important;
            border: 1px solid rgba(203, 213, 225, 0.86) !important;
            color: #7c3aed !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.96),
                0 8px 18px rgba(196, 181, 253, 0.16);
        }

        body.theme-light #waifu-modal #btn-revert-official,
        body.theme-light #profile-settings-modal #btn-choose-profile-photo {
            background: linear-gradient(135deg, rgba(244, 114, 182, 0.12), rgba(251, 207, 232, 0.38)) !important;
            border-color: rgba(244, 114, 182, 0.28) !important;
            color: #be185d !important;
        }

        body.theme-light #anime-modal .text-gray-500,
        body.theme-light #waifu-modal .text-gray-500,
        body.theme-light #anime-modal .text-gray-400,
        body.theme-light #waifu-modal .text-gray-400,
        body.theme-light #profile-settings-modal .text-gray-400,
        body.theme-light #profile-settings-modal .text-gray-300 {
            color: #64748b !important;
        }

        body.theme-light #waifu-modal label[for="waifu-is-fav"] {
            color: #334155 !important;
        }

        body.theme-light #profile-settings-modal h3,
        body.theme-light #profile-settings-modal label,
        body.theme-light #profile-settings-modal p,
        body.theme-light #profile-settings-modal #profile-settings-message {
            color: #475569 !important;
        }

        body.theme-light #profile-settings-modal hr {
            border-color: rgba(203, 213, 225, 0.65) !important;
        }

        body.theme-light #profile-settings-modal .btn-primary {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed) !important;
            color: #ffffff !important;
            box-shadow: 0 12px 24px rgba(124, 58, 237, 0.18) !important;
        }

        body.theme-light #profile-settings-modal .btn-edit {
            background: linear-gradient(135deg, rgba(237, 233, 254, 0.96), rgba(252, 231, 243, 0.78)) !important;
            border: 1px solid rgba(196, 181, 253, 0.72) !important;
            color: #7c3aed !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.96),
                0 10px 22px rgba(196, 181, 253, 0.18) !important;
        }

        body.theme-light #profile-settings-modal .btn-danger {
            background: rgba(255, 255, 255, 0.9) !important;
            border: 1px solid rgba(252, 165, 165, 0.85) !important;
            color: #ef4444 !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }

        body.theme-light .profile-nav-btn {
            border-color: rgba(196, 181, 253, 0.58) !important;
            background: rgba(255, 255, 255, 0.92) !important;
            box-shadow: 0 8px 20px rgba(148, 163, 184, 0.12);
        }

        body.theme-light #favorites-list-modal .modern-switcher,
        body.theme-light #anime-sub-controls,
        body.theme-light #waifu-sub-controls,
        body.theme-light .pagination-toolbar,
        body.theme-light .view-toggle-container {
            background: rgba(255, 255, 255, 0.7) !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
            box-shadow:
                0 14px 32px rgba(148, 163, 184, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.85) !important;
        }

        body.theme-light .pagination-toolbar,
        body.theme-light .pagination-toolbar *,
        body.theme-light .pagination-per-page,
        body.theme-light .pagination-per-page span {
            color: #64748b !important;
            text-shadow: none !important;
        }

        body.theme-light #page-anime .pagination-per-page span,
        body.theme-light #page-waifu .pagination-per-page span {
            color: #64748b !important;
            font-weight: 800 !important;
        }



        body.theme-light .pagination-per-page .custom-select-btn span,
        body.theme-light .pagination-per-page .custom-select-btn svg,
        body.theme-light .pagination-per-page select.glass-input,
        body.theme-light .pagination-per-page .glass-input {
            color: #7c3aed !important;
            fill: currentColor;
            stroke: currentColor;
            font-weight: 800 !important;
        }

        body.theme-light .pagination-wrapper,
        body.theme-light .pagination-numbers {
            background: transparent !important;
        }

        body.theme-light .pagination-btn {
            background: rgba(255, 255, 255, 0.86) !important;
            border-color: rgba(203, 213, 225, 0.86) !important;
            color: #475569 !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.95),
                0 8px 16px rgba(148, 163, 184, 0.1) !important;
        }

        body.theme-light .pagination-btn.active {
            background: linear-gradient(135deg, rgba(237, 233, 254, 0.98), rgba(224, 231, 255, 0.88)) !important;
            border-color: rgba(203, 213, 225, 0.92) !important;
            color: #7c3aed !important;
        }

        body.theme-light .custom-select-btn:focus,
        body.theme-light .custom-select-btn:focus-visible,
        body.theme-light .pagination-per-page .glass-input:focus,
        body.theme-light .pagination-per-page .glass-input:focus-visible,
        body.theme-light .pagination-per-page select.glass-input:focus,
        body.theme-light .pagination-per-page select.glass-input:focus-visible {
            outline: none !important;
            border-color: rgba(203, 213, 225, 0.96) !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.98),
                0 8px 18px rgba(148, 163, 184, 0.12) !important;
        }

        body.theme-light .pagination-btn,
        body.theme-light .custom-select-btn,
        body.theme-light #current-sort-label,
        body.theme-light #current-waifu-sort-label,
        body.theme-light #sort-icon,
        body.theme-light #waifu-sort-icon {
            color: #334155 !important;
        }

        body.theme-light select.glass-input option {
            background: #ffffff;
            color: #111827;
        }

        /* Perbaikan Gradasi Judul Anime Detail di Light Mode */
        body.theme-light #detail-modal-anime .bg-gradient-to-t {
            background-image: linear-gradient(to top, #ffffff, transparent, transparent) !important;
        }

        /* Theme: dark */
        body.theme-dark {
            background: #080a12;
            color: #e5e7eb;
        }

        body.theme-dark::before {
            background:
                radial-gradient(ellipse at 20% 20%, rgba(59, 130, 246, 0.17) 0%, transparent 62%),
                radial-gradient(ellipse at 80% 80%, rgba(139, 92, 246, 0.2) 0%, transparent 62%),
                radial-gradient(ellipse at 50% 50%, rgba(236, 72, 153, 0.1) 0%, transparent 62%);
        }

        body.theme-dark #navbar {
            background: rgba(8, 10, 18, 0.78);
            border-bottom: 1px solid rgba(148, 163, 184, 0.15);
        }

        body.theme-dark .theme-settings-panel {
            background: rgba(8, 10, 18, 0.95);
            border-color: rgba(148, 163, 184, 0.2);
        }

        /* Dark mode: kebalikan light, glass gelap dengan teks terang */
        /* GANTI BAGIAN INI: body.theme-dark .glass, .glass-card, .modal-box, dkk */
        body.theme-dark .glass,
        body.theme-dark .glass-card,
        body.theme-dark .modal-box,
        body.theme-dark .modern-switcher,
        body.theme-dark .modern-filter-switcher,
        body.theme-dark .bottom-nav-switcher {
            background: var(--pill-track-bg, linear-gradient(145deg, rgba(16, 20, 32, 0.78), rgba(10, 14, 24, 0.72))) !important;
            border-color: var(--pill-track-border, rgba(255, 255, 255, 0.16)) !important;
            backdrop-filter: blur(24px) saturate(160%) !important;
            -webkit-backdrop-filter: blur(24px) saturate(160%) !important;
            box-shadow: var(--shadow-glass) !important;
        }

        body.theme-dark .glass-card,
        body.theme-dark .glass-card h1,
        body.theme-dark .glass-card h2,
        body.theme-dark .glass-card h3,
        body.theme-dark .glass-card h4,
        body.theme-dark .glass-card p,
        body.theme-dark .glass-card span,
        body.theme-dark .glass-card small,
        body.theme-dark .glass-card .text-white,
        body.theme-dark .glass-card .text-gray-300,
        body.theme-dark .glass-card .text-gray-400,
        body.theme-dark .glass-card .text-gray-500,
        body.theme-dark .glass-card .text-purple-200,
        body.theme-dark .glass-card .text-purple-300,
        body.theme-dark .glass-card .text-purple-400,
        body.theme-dark .glass-card .text-pink-300 {
            color: #e5e7eb !important;
        }

        body.theme-dark .bottom-nav-switcher {
            background: var(--bnav-bg, rgba(16, 20, 32, 0.78)) !important;
            border: 1px solid var(--border-glass, rgba(255, 255, 255, 0.16)) !important;
            box-shadow: var(--shadow-glass) !important;
            backdrop-filter: blur(24px) saturate(160%) !important;
            -webkit-backdrop-filter: blur(24px) saturate(160%) !important;
        }

        body.theme-dark .bottom-nav-switcher label {
            color: var(--bnav-text, rgba(226, 232, 240, 0.6));
        }

        body.theme-dark .bottom-nav-switcher label:has(input:checked) {
            color: var(--bnav-active, #f8fafc);
        }

        body.theme-dark .bottom-nav-switcher .bnav-layer {
            background: var(--bnav-layer);
            border: 1px solid var(--control-layer-border);
            box-shadow: var(--pill-rest-shadow);
        }

        /* --- MODERN SWITCHER (Adaptasi dari contoh.txt) --- */
        .modern-switcher {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 4px;
            background: rgba(255, 255, 255, 0.05);
            /* Warna Glass */
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2);
            width: 100%;
            min-width: 200px;
        }

        @media (min-width: 640px) {
            .modern-switcher {
                width: fit-content;
                min-width: 240px;
            }
        }

        .modern-switcher input[type="radio"] {
            display: none;
        }

        .modern-switcher label {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 16px;
            cursor: pointer;
            border-radius: 8px;
            transition: color 0.3s ease;
            color: #6b7280;
            /* Gray (Non-aktif) */
        }

        .modern-switcher label:has(input:checked) {
            color: #c4b5fd;
            /* Purple Terang (Aktif) */
        }

        /* Layer / Kaca yang Melayang */
        .modern-switcher .layer {
            position: absolute;
            top: 4px;
            bottom: 4px;
            left: 4px;
            width: calc(50% - 4px);
            background: rgba(167, 139, 250, 0.25);
            border: 1px solid rgba(167, 139, 250, 0.4);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.2);
            z-index: 1;
            pointer-events: none;
            transition: left 0.26s cubic-bezier(0.25, 1, 0.5, 1), width 0.26s cubic-bezier(0.25, 1, 0.5, 1);
            will-change: left, width;
            transform: translateZ(0);
        }

        /* Posisi Kaca */
        .modern-switcher:has(label:nth-child(1) input:checked) .layer {
            left: 4px;
        }

        .modern-switcher:has(label:nth-child(2) input:checked) .layer {
            left: 50%;
        }

        /* 3-Tab Switcher untuk Kontrol Anime (Urutan / Status / Genre) */
        #switcher-anime.modern-switcher-3 {
            grid-template-columns: repeat(3, 1fr);
            min-width: 0;
        }

        @media (min-width: 640px) {
            #switcher-anime.modern-switcher-3 {
                min-width: 320px;
            }
        }

        @media (max-width: 639px) {
            #switcher-anime.modern-switcher-3 label {
                padding: 8px 6px;
            }
        }

        #switcher-anime.modern-switcher-3 .layer {
            width: calc(33.333% - 4px);
        }

        #switcher-anime.modern-switcher-3:has(label:nth-child(1) input:checked) .layer {
            left: 4px;
        }

        #switcher-anime.modern-switcher-3:has(label:nth-child(2) input:checked) .layer {
            left: calc(33.333% + 2px);
        }

        #switcher-anime.modern-switcher-3:has(label:nth-child(3) input:checked) .layer {
            left: calc(66.666% - 2px);
        }

        /* Multi-select Genre Filter Strip & Detail Chips */
        .anime-genre-strip {
            display: flex;
            align-items: center;
            gap: 6px;
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 2px;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-x;
        }

        .anime-genre-strip::-webkit-scrollbar {
            display: none;
        }

        @media (min-width: 640px) {
            .anime-genre-strip {
                flex-wrap: wrap;
                overflow-x: visible;
            }
        }

        .anime-genre-panel {
            display: flex;
            flex-direction: column;
            gap: 8px;
            width: 100%;
        }

        .anime-genre-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 2px 4px 6px;
            border-bottom: 1px solid var(--border-subtle);
        }

        .anime-genre-reset-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid var(--pill-track-border, var(--border-subtle));
            background: var(--pill-track-bg, var(--input-bg));
            color: var(--text-soft);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: transform 0.16s var(--lg-spring), background 0.2s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .anime-genre-reset-btn:active {
            transform: scale(0.95);
        }

        #anime-sub-controls .anime-genre-reset-btn,
        #anime-sub-controls .anime-genre-pill {
            background: var(--pill-track-bg, var(--input-bg)) !important;
            border-color: var(--pill-track-border, var(--border-subtle)) !important;
            color: rgba(216, 180, 254, 0.72) !important;
            box-shadow: var(--pill-rest-shadow) !important;
        }

        #anime-sub-controls .anime-genre-reset-btn.is-active,
        #anime-sub-controls .anime-genre-pill.is-active {
            background: var(--control-layer) !important;
            border-color: rgba(196, 181, 253, 0.75) !important;
            color: #ffffff !important;
            box-shadow: var(--pill-caustic-shadow) !important;
        }

        body.theme-light #anime-sub-controls .anime-genre-reset-btn,
        body.theme-light #anime-sub-controls .anime-genre-pill {
            background: rgba(255, 255, 255, 0.88) !important;
            border-color: rgba(15, 23, 42, 0.14) !important;
            color: rgba(100, 116, 139, 0.85) !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06) !important;
        }

        body.theme-light #anime-sub-controls .anime-genre-reset-btn.is-active,
        body.theme-light #anime-sub-controls .anime-genre-pill.is-active {
            background: var(--control-layer) !important;
            border-color: rgba(15, 23, 42, 0.42) !important;
            color: #0f172a !important;
            box-shadow: var(--pill-caustic-shadow) !important;
        }

        body.theme-dark #anime-sub-controls .anime-genre-reset-btn,
        body.theme-dark #anime-sub-controls .anime-genre-pill {
            background: rgba(12, 14, 22, 0.80) !important;
            border-color: rgba(148, 163, 184, 0.18) !important;
            color: rgba(148, 163, 184, 0.82) !important;
            box-shadow: var(--pill-rest-shadow) !important;
        }

        body.theme-dark #anime-sub-controls .anime-genre-reset-btn.is-active,
        body.theme-dark #anime-sub-controls .anime-genre-pill.is-active {
            background: var(--control-layer) !important;
            border-color: rgba(255, 255, 255, 0.52) !important;
            color: #ffffff !important;
            box-shadow: var(--pill-caustic-shadow) !important;
        }

        .stats-line-card {
            padding: 12px;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            background: var(--input-bg);
        }

        .stats-line-node {
            cursor: pointer;
        }

        .stats-line-node .node-dot {
            transition: r 0.18s ease, stroke-width 0.18s ease;
        }

        .stats-line-node:hover .node-dot {
            r: 7.5;
            stroke-width: 3;
        }

        .stats-line-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 9px;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
            background: var(--pill-track-bg, var(--input-bg));
            color: var(--text-main);
            font-size: 10.5px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.15s var(--lg-spring), border-color 0.2s ease;
        }

        .stats-line-chip:hover {
            border-color: var(--control-layer-border);
            transform: translateY(-1px);
        }

        .anime-genre-pill {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid var(--pill-track-border, var(--border-subtle));
            background: var(--pill-track-bg, var(--input-bg));
            color: var(--text-soft);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.02em;
            white-space: nowrap;
            cursor: pointer;
            box-shadow: var(--pill-rest-shadow);
            transition: transform 0.16s var(--lg-spring), background 0.2s ease, color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .anime-genre-pill:active {
            transform: scale(0.95);
        }

        .det-genre-chip {
            padding: 3px 9px;
            font-size: 0.64rem !important;
            letter-spacing: 0.04em !important;
            text-transform: none !important;
        }

        /* Animasi Membal (Squish) halus seirama navbar (2 tab & 3 tab) */
        .modern-switcher:not(.modern-switcher-3):not(.lg-drag-snap):not(.is-dragging)[c-previous="1"]:has(label:nth-child(2) input:checked) .layer {
            animation: slideRight 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .modern-switcher:not(.modern-switcher-3):not(.lg-drag-snap):not(.is-dragging)[c-previous="2"]:has(label:nth-child(1) input:checked) .layer {
            animation: slideLeft 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        #switcher-anime.modern-switcher-3:not(.lg-drag-snap):not(.is-dragging)[c-previous="1"]:has(label:nth-child(2) input:checked) .layer {
            animation: slideAnime1to2 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        #switcher-anime.modern-switcher-3:not(.lg-drag-snap):not(.is-dragging)[c-previous="2"]:has(label:nth-child(3) input:checked) .layer {
            animation: slideAnime2to3 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        #switcher-anime.modern-switcher-3:not(.lg-drag-snap):not(.is-dragging)[c-previous="1"]:has(label:nth-child(3) input:checked) .layer {
            animation: slideAnime1to3 0.36s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        #switcher-anime.modern-switcher-3:not(.lg-drag-snap):not(.is-dragging)[c-previous="2"]:has(label:nth-child(1) input:checked) .layer {
            animation: slideAnime2to1 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        #switcher-anime.modern-switcher-3:not(.lg-drag-snap):not(.is-dragging)[c-previous="3"]:has(label:nth-child(2) input:checked) .layer {
            animation: slideAnime3to2 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        #switcher-anime.modern-switcher-3:not(.lg-drag-snap):not(.is-dragging)[c-previous="3"]:has(label:nth-child(1) input:checked) .layer {
            animation: slideAnime3to1 0.36s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        @keyframes slideAnime1to2 {
            0% { left: 4px; width: calc(33.333% - 4px); }
            45% { left: 10%; width: calc(49% - 4px); }
            100% { left: calc(33.333% + 2px); width: calc(33.333% - 4px); }
        }

        @keyframes slideAnime2to3 {
            0% { left: calc(33.333% + 2px); width: calc(33.333% - 4px); }
            45% { left: 42%; width: calc(49% - 4px); }
            100% { left: calc(66.666% - 2px); width: calc(33.333% - 4px); }
        }

        @keyframes slideAnime1to3 {
            0% { left: 4px; width: calc(33.333% - 4px); }
            45% { left: 16%; width: calc(60% - 4px); }
            100% { left: calc(66.666% - 2px); width: calc(33.333% - 4px); }
        }

        @keyframes slideAnime2to1 {
            0% { left: calc(33.333% + 2px); width: calc(33.333% - 4px); }
            45% { left: 12%; width: calc(49% - 4px); }
            100% { left: 4px; width: calc(33.333% - 4px); }
        }

        @keyframes slideAnime3to2 {
            0% { left: calc(66.666% - 2px); width: calc(33.333% - 4px); }
            45% { left: 41%; width: calc(49% - 4px); }
            100% { left: calc(33.333% + 2px); width: calc(33.333% - 4px); }
        }

        @keyframes slideAnime3to1 {
            0% { left: calc(66.666% - 2px); width: calc(33.333% - 4px); }
            45% { left: 22%; width: calc(60% - 4px); }
            100% { left: 4px; width: calc(33.333% - 4px); }
        }

        @keyframes slideRight {
            0% {
                left: 4px;
                width: calc(50% - 4px);
            }

            45% {
                left: 16%;
                width: calc(66% - 4px);
            }

            100% {
                left: 50%;
                width: calc(50% - 4px);
            }
        }

        @keyframes slideLeft {
            0% {
                left: 50%;
                width: calc(50% - 4px);
            }

            45% {
                left: 18%;
                width: calc(66% - 4px);
            }

            100% {
                left: 4px;
                width: calc(50% - 4px);
            }
        }

        /* --- MODERN FILTER SWITCHER (For multiple options) --- */
        .modern-filter-switcher {
            position: relative;
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding: 4px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2);
            width: 100%;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .modern-filter-switcher::-webkit-scrollbar {
            display: none;
        }

        .modern-filter-switcher input[type="radio"] {
            display: none;
        }

        .modern-filter-switcher label {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px 16px;
            cursor: pointer;
            border-radius: 8px;
            transition: color 0.3s ease;
            color: #6b7280;
            white-space: nowrap;
            flex: 1 0 auto;
        }

        .modern-filter-switcher label:has(input:checked) {
            color: #c4b5fd;
        }

        .modern-filter-switcher .layer {
            position: absolute;
            top: 4px;
            bottom: 4px;
            left: 4px;
            width: 0px;
            background: rgba(167, 139, 250, 0.25);
            border: 1px solid rgba(167, 139, 250, 0.4);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.2);
            z-index: 1;
            pointer-events: none;
        }

        /* Waifu Background */
        #waifu-bg {
            position: fixed;
            bottom: 0;
            right: 0;
            z-index: 0;
            pointer-events: none;
            transition: opacity 0.6s ease;
            contain: layout style paint;
            opacity: 0;
            object-fit: contain;
            object-position: bottom right;

            /* Teknik Masking: Agar gambar memudar halus ke kiri dan atas */
            -webkit-mask-image: linear-gradient(to right, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 80%),
                linear-gradient(to top, rgba(0, 0, 0, 1) 70%, rgba(0, 0, 0, 0) 100%);
            mask-image: linear-gradient(to right, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 80%),
                linear-gradient(to top, rgba(0, 0, 0, 1) 70%, rgba(0, 0, 0, 0) 100%);
            -webkit-mask-composite: source-in;
            mask-composite: intersect;
        }

        /* Pengaturan khusus di Web / laptop */
        @media (min-width: 1024px) {
            #waifu-bg {
                height: 95vh;
                width: 45vw;
                right: -2%;
                /* Sedikit dirapatkan ke kanan */
            }

            #waifu-bg.active {
                opacity: 0.3;
            }

            /* Opacity sedikit dinaikkan agar cantik */
        }

        /* Pengaturan khusus di HP */
        /* index.php — Perbaikan agar BG Waifu tidak turun/naik saat search bar Chrome toggle */
        @media (max-width: 1023px) {
            #waifu-bg {
                position: fixed !important;

                /* 1. Gunakan svh (Small Viewport) agar tinggi tetap konsisten */
                height: 75svh !important;
                width: auto;
                max-width: 90vw;
                right: 0 !important;

                /* 2. KUNCI POSISI: svh memastikan jarak dari atas tidak berubah saat search bar sembunyi */
                top: 12svh !important;
                bottom: auto !important;
                margin: 0 !important;

                transform: none !important;
                -webkit-transform: translateZ(0);
                transform: translateZ(0);

                object-fit: contain;
                object-position: center right;
                pointer-events: none;

                /* Masking tetap sama */
                -webkit-mask-image:
                    linear-gradient(to right, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 40%),
                    linear-gradient(to bottom, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 15%, rgba(0, 0, 0, 1) 85%, rgba(0, 0, 0, 0) 100%);
                mask-image:
                    linear-gradient(to right, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 40%),
                    linear-gradient(to bottom, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 15%, rgba(0, 0, 0, 1) 85%, rgba(0, 0, 0, 0) 100%);

                -webkit-mask-composite: source-in;
                mask-composite: intersect;
            }

            #waifu-bg.active {
                opacity: 0.25 !important;
            }
        }

        .glass {
            background: var(--glass);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
        }

        .glass-card {
            background: linear-gradient(140deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.05));
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow:
                0 10px 25px rgba(0, 0, 0, 0.35),
                inset 0 1px 0 rgba(255, 255, 255, 0.35),
                inset 0 -1px 0 rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px) saturate(145%);
            -webkit-backdrop-filter: blur(18px) saturate(145%);
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(140px 90px at 14% 10%, rgba(255, 255, 255, 0.26), transparent 70%),
                radial-gradient(220px 130px at 85% 100%, rgba(167, 139, 250, 0.20), transparent 72%);
            z-index: 0;
            border-radius: inherit;
        }

        .glass-card>* {
            position: relative;
            z-index: 1;
        }

        .glass-card:hover {
            background: linear-gradient(140deg, rgba(255, 255, 255, 0.22), rgba(255, 255, 255, 0.08));
            border-color: rgba(167, 139, 250, 0.6);
            transform: translateY(-3px);
            box-shadow:
                0 15px 35px rgba(0, 0, 0, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.45),
                inset 0 -1px 0 rgba(255, 255, 255, 0.1);
        }

        .glare-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(-30deg,
                    hsla(0, 0%, 0%, 0) 60%,
                    rgba(199, 101, 255, 0.50) 80%,
                    hsla(0, 0%, 0%, 0) 100%);
            background-size: 350% 350%, 100% 100%;
            background-repeat: no-repeat;
            background-position: -100% -100%, 0 0;
            pointer-events: none;
            border-radius: inherit;
            z-index: 15;
        }

        /* Navbar */
        #navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            background: rgba(15, 10, 30, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(167, 139, 250, 0.2);
        }

        /* Sidebar tabs */
        .tab-btn {
            transition: color 0.4s ease;
            /* Transisi warna teks yang smooth */
            position: relative;
            z-index: 10;
        }

        .tab-btn.active {
            color: #c4b5fd;
        }

        #nav-indicator {
            position: absolute;
            bottom: -1px;
            /* Menempel pada border bawah navbar */
            height: 2px;
            background: linear-gradient(90deg, #7c3aed, #ec4899);
            border-radius: 2px;
            /* Gerakan organik cubic-bezier */
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            z-index: 5;
        }

        /* Page sections */
        .page {
            display: none;
            opacity: 0;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform, opacity, filter;
        }

        .page.slide-next {
            display: block;
            animation: slideNext 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        /* Animasi Mundur (Ke kiri) */
        .page.slide-prev {
            display: block;
            animation: slidePrev 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes slideNext {
            from {
                opacity: 0;
                transform: translateX(30px);
                filter: blur(4px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
                filter: blur(0);
            }
        }

        @keyframes slidePrev {
            from {
                opacity: 0;
                transform: translateX(-30px);
                filter: blur(4px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
                filter: blur(0);
            }
        }

        /* Tetap butuh .active untuk kondisi awal/default */
        .page.active {
            display: block;
            opacity: 1;
        }


        /* Anime card */
        .anime-card {
            position: relative;
            overflow: hidden;
        }

        .anime-card .status-badge {
            font-size: 0.65rem;
            padding: 2px 8px;
            border-radius: 999px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-watching {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .status-completed {
            background: rgba(34, 197, 94, 0.2);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-on_hold {
            background: rgba(234, 179, 8, 0.2);
            color: #fde047;
            border: 1px solid rgba(234, 179, 8, 0.3);
        }

        .status-dropped {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .status-plan_to_watch {
            background: rgba(167, 139, 250, 0.2);
            color: #c4b5fd;
            border: 1px solid rgba(167, 139, 250, 0.3);
        }

        /* Progress bar */
        .progress-bar {
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #7c3aed, #ec4899);
            border-radius: 4px;
            transition: width 0.5s ease;
        }

        /* Input styles */
        .glass-input {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(167, 139, 250, 0.25);
            border-radius: 10px;
            padding: 10px 14px;
            color: #e2d9f3;
            width: 100%;
            outline: none;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
        }

        .glass-input:focus {
            border-color: rgba(167, 139, 250, 0.6);
            background: rgba(255, 255, 255, 0.09);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
        }

        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        select.glass-input option {
            background: #1e1535;
            color: #e2d9f3;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Nunito', sans-serif;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
        }

        .btn-glass-primary {
            background: rgba(124, 58, 237, 0.15) !important;
            backdrop-filter: blur(12px) saturate(150%) url(#glass-displacement) !important;
            -webkit-backdrop-filter: blur(12px) saturate(150%) url(#glass-displacement) !important;
            border: 1px solid rgba(167, 139, 250, 0.3) !important;
            color: #c4b5fd !important;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow:
                0 0 2px 1px rgba(167, 139, 250, 0.1) inset,
                0 4px 15px -3px rgba(124, 58, 237, 0.2);
            font-family: 'Nunito', sans-serif;
        }

        .btn-glass-primary:hover {
            background: rgba(124, 58, 237, 0.25) !important;
            border-color: rgba(167, 139, 250, 0.5) !important;
            transform: translateY(-2px);
            box-shadow:
                0 0 4px 1px rgba(167, 139, 250, 0.2) inset,
                0 8px 20px -3px rgba(124, 58, 237, 0.4);
            color: #ffffff !important;
        }

        .btn-glass-primary:active {
            transform: scale(0.95) translateY(0);
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            font-weight: 800;
            letter-spacing: 0.5px;
            border: 1.5px solid rgba(239, 68, 68, 0.5);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.5);
            border-color: rgba(239, 68, 68, 0.7);
            color: #ffffff;
        }

        .btn-edit {
            background: rgba(167, 139, 250, 0.3);
            color: #c4b5fd;
            font-weight: 800;
            letter-spacing: 0.5px;
            border: 1.5px solid rgba(167, 139, 250, 0.5);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-edit:hover {
            background: rgba(167, 139, 250, 0.5);
            border-color: rgba(167, 139, 250, 0.7);
            color: #ffffff;
        }

        /* Waifu card */
        .waifu-card {
            position: relative;
        }

        .heart-btn {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .heart-btn.fav {
            color: #f43f5e;
            filter: drop-shadow(0 0 6px rgba(244, 63, 94, 0.5));
        }

        .heart-btn:not(.fav) {
            color: rgba(255, 255, 255, 0.3);
        }

        .heart-btn:hover {
            transform: scale(1.2);
        }

        /* Search results */
        #search-results-list {
            max-height: 300px;
            overflow-y: auto;
        }

        #search-results-list::-webkit-scrollbar {
            width: 4px;
        }

        #search-results-list::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        #search-results-list::-webkit-scrollbar-thumb {
            background: rgba(167, 139, 250, 0.4);
            border-radius: 4px;
        }

        /* Cari dan ganti bagian ini di index.php */
        .search-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            cursor: pointer;
            transition: all 0.2s;
            border-bottom: none !important;
            outline: none !important;
            -webkit-tap-highlight-color: transparent;
        }

        /* Pastikan juga hover-nya halus tanpa garis tambahan */
        .search-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            /* Memberi kesan modern saat melayang */
        }

        .search-thumb-wrap {
            width: 40px;
            height: 56px;
            border-radius: 8px;
            overflow: hidden;
            background: #2d1b4e;
            position: relative;
            flex-shrink: 0;
        }

        .search-thumb-wrap.waifu {
            width: 40px;
            height: 40px;
            border-radius: 999px;
        }

        .search-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            filter: blur(8px);
            transition: opacity 180ms ease, filter 220ms ease;
        }

        .search-thumb-img.loaded {
            opacity: 1;
            filter: blur(0);
        }

        .search-thumb-loading {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(26, 16, 48, 0.35);
            transition: opacity 160ms ease;
        }

        .search-thumb-wrap.loaded .search-thumb-loading {
            opacity: 0;
            pointer-events: none;
        }

        .search-skeleton-item {
            cursor: default;
            pointer-events: none;
        }

        .search-skeleton-thumb,
        .search-skeleton-line {
            background: rgba(255, 255, 255, 0.08);
            animation: searchPulse 1.1s ease-in-out infinite;
        }

        .search-skeleton-pink .search-skeleton-thumb,
        .search-skeleton-pink .search-skeleton-line {
            background: rgba(236, 72, 153, 0.18);
        }

        .search-skeleton-pink .search-skeleton-line.short,
        .search-skeleton-pink .search-skeleton-line.tiny {
            background: rgba(236, 72, 153, 0.12);
        }

        .search-skeleton-thumb {
            width: 40px;
            height: 56px;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .search-skeleton-lines {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .search-skeleton-line {
            height: 10px;
            border-radius: 6px;
            width: 100%;
        }

        .search-skeleton-line.short {
            width: 72%;
            height: 9px;
        }

        .search-skeleton-line.tiny {
            width: 54%;
            height: 8px;
        }

        @keyframes searchPulse {
            0% {
                opacity: 0.45;
            }

            50% {
                opacity: 1;
            }

            100% {
                opacity: 0.45;
            }
        }

        .modal-box::-webkit-scrollbar {
            width: 4px;
        }

        .modal-box::-webkit-scrollbar-thumb {
            background: rgba(167, 139, 250, 0.4);
            border-radius: 4px;
        }

        /* Toast */
        #toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 999;
            transform: translateX(200%);
            transition: transform 0.3s ease;
        }

        #toast.show {
            transform: translateX(0);
        }

        /* Scrollbar global */
        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.03);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(167, 139, 250, 0.3);
            border-radius: 4px;
        }

        .label {
            font-size: 0.8rem;
            font-weight: 600;
            color: rgba(196, 181, 253, 0.8);
            margin-bottom: 4px;
            display: block;
        }

        /* Image preview */
        .img-preview {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid rgba(167, 139, 250, 0.3);
        }

        /* Waifu gallery */
        .gallery-img {
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .gallery-img:hover {
            border-color: rgba(167, 139, 250, 0.5);
            transform: scale(1.02);
        }

        /* Stats cards (StarBorder Effect) */
        .star-border-container {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            padding: 1.5px;
            /* Border thickness */
            background: rgba(255, 255, 255, 0.06);
        }

        .stat-card-inner {
            position: relative;
            z-index: 10;
            background: rgba(26, 16, 48, 0.4);
            /* Opaque dark background to see border */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 12.5px;
            padding: 16px;
            text-align: center;
            height: 100%;
        }

        @keyframes starMovementBar {
            0% {
                transform: translateX(0%);
            }

            100% {
                transform: translateX(250%);
            }
        }

        .star-movement-bottom,
        .star-movement-top {
            position: absolute;
            width: 80%;
            height: 50%;
            opacity: 1;
            left: -100%;
            border-radius: 0;
            animation: starMovementBar linear infinite alternate;
            z-index: 0;
        }

        .star-movement-bottom {
            bottom: 0;
            top: auto;
        }

        .star-movement-top {
            top: 0;
            bottom: auto;
        }

        @media (max-width: 640px) {
            .glass-input {
                padding: 8px 12px !important;
                font-size: 11px !important;
            }

            #anime-sub-controls {
                padding: 10px !important;
                /* Kurangi ruang kosong di dalam kotak */
                min-height: auto !important;
            }

            /* Tombol Status agar tidak terlalu raksasa, dinaikkan sedikit ukurannya */
            .filter-status-btn {
                padding: 6px 14px !important;
                font-size: 11px !important;
            }

            .dashboard-panel {
                padding: 14px;
                border-radius: 20px;
            }
        }

        /* index.php - Tambahkan di bagian bawah blok <style> */

        /* 1. Atur urutan tumpukan modal (Layering System) */
        #favorites-list-modal {
            z-index: 200;
        }

        /* Lapisan bawah */
        #anime-modal,
        #waifu-modal,
        #detail-modal-anime,
        #detail-modal-waifu,
        #crop-modal {
            z-index: 300;
            /* Lapisan tengah (Detail & Edit muncul di atas favorit) */
        }

        #lightbox {
            z-index: 1000;
        }

        /* Lapisan atas (Gambar zoom) */
        #toast {
            z-index: 1200;
        }

        /* Paling atas (Notifikasi) */

        /* 2. Perbaikan Header Modal agar tidak "transparan" saat di-scroll (Jembatan) */
        .sticky-header-fix {
            position: sticky;
            top: 0;
            z-index: 50;
            /* Pastikan di atas list */

            /* Efek Liquid Glass iOS: Tebal tapi tetap blur */
            background-color: rgba(26, 16, 48, 0.94) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);

            /* Tambahan border halus dan bayangan agar ada dimensi */
            border-bottom: 1px solid rgba(167, 139, 250, 0.15);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);

            /* Spacing agar teks judul punya rongga dan tidak mepet ke atas kotak */
            padding: 1.5rem 1.5rem;
        }

        /* index.php — Tambahkan di dalam blok <style> */
        .active-view {
            background: rgba(167, 139, 250, 0.2);
            color: #c4b5fd;
            box-shadow: 0 0 10px rgba(167, 139, 250, 0.1);
        }

        /* Desain List (Memanjang ke Samping) */
        .waifu-card-list {
            display: flex;
            flex-direction: row;
            height: 120px;
            align-items: center;
            transition: all 0.3s ease;
        }

        .waifu-card-list:hover {
            border-color: rgba(167, 139, 250, 0.4);
            background: rgba(255, 255, 255, 0.1);
        }

        .pagination-btn {
            padding: 6px 12px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #a78bfa;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .pagination-btn:hover:not(:disabled) {
            background: rgba(167, 139, 250, 0.2);
            border-color: rgba(167, 139, 250, 0.4);
        }

        .pagination-btn.active {
            background: #7c3aed;
            color: white;
            border-color: #7c3aed;
        }

        .pagination-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
            color: #4b5563;
        }

        /* Animasi muncul untuk elemen filter */
        .filter-item-anim {
            animation: filterPop 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        @keyframes filterPop {
            from {
                opacity: 0;
                transform: scale(0.92) translateY(5px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        /* Membuat transisi warna tombol aktif jadi smooth */
        .active-view {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        /* Efek hover pada tombol filter status */
        .filter-status-btn {
            transition: all 0.3s ease;
        }

        .filter-row-element {
            height: 42px !important;
            /* Tinggi seragam untuk semua */
            display: flex;
            align-items: center;
        }

        /* Khusus bar kontrol Anime/Waifu agar ujung membulat seperti navbar dan proporsional */
        #anime-sub-controls .filter-row-element,
        #waifu-sub-controls .filter-row-element {
            height: 44px !important;
            border-radius: 999px !important;
        }

        #anime-sub-controls .glass-input-search,
        #waifu-sub-controls .glass-input-search {
            border-radius: 999px !important;
        }

        /* Khusus elemen di screenshot halaman Anime/Waifu */
        #page-anime .control-pill-switcher,
        #page-waifu .control-pill-switcher {
            border-radius: 999px;
        }

        #page-anime .control-pill-switcher label,
        #page-waifu .control-pill-switcher label,
        #page-anime .control-pill-switcher .layer,
        #page-waifu .control-pill-switcher .layer {
            border-radius: 999px;
        }

        #page-anime .control-pill-btn,
        #page-waifu .control-pill-btn {
            border-radius: 999px !important;
            min-height: 44px;
        }

        /* Pekatkan teks di halaman Anime/Waifu agar lebih jelas terbaca */
        #page-anime .page-header-sticky h2,
        #page-waifu .page-header-sticky h2 {
            color: #fff7ff !important;
            text-shadow: 0 1px 1px rgba(0, 0, 0, 0.28);
        }

        #page-anime .page-header-sticky p,
        #page-waifu .page-header-sticky p {
            color: rgba(248, 241, 255, 0.88) !important;
        }

        #anime-sub-controls .filter-row-element,
        #waifu-sub-controls .filter-row-element,
        #anime-sub-controls .filter-row-element span,
        #waifu-sub-controls .filter-row-element span {
            color: #fff8ff !important;
            font-weight: 700;
        }

        #anime-sub-controls .glass-input-search,
        #waifu-sub-controls .glass-input-search {
            color: #fff9ff !important;
            font-weight: 600;
        }

        #anime-sub-controls button,
        #waifu-sub-controls button,
        #anime-sub-controls select,
        #waifu-sub-controls select,
        #anime-sub-controls option,
        #waifu-sub-controls option,
        #anime-sub-controls label,
        #waifu-sub-controls label {
            color: #fff8ff !important;
            font-weight: 700;
        }

        #anime-sub-controls .glass-input-search::placeholder,
        #waifu-sub-controls .glass-input-search::placeholder {
            color: rgba(255, 249, 255, 0.72) !important;
        }

        #page-anime .pagination-per-page span,
        #page-waifu .pagination-per-page span {
            color: rgba(252, 246, 255, 0.8) !important;
            font-weight: 600;
        }

        /* Khusus chip status Anime (SEMUA/WATCHING/dll) agar bulat & simetris */
        #switcher-anime-status {
            --cc-gap: 6px;
            --cc-chip-h: 40px;
            --cc-outer-r: calc((var(--cc-chip-h) + (var(--cc-gap) * 2)) / 2);
            --cc-inner-r: calc(var(--cc-chip-h) / 2);
            border-radius: var(--cc-outer-r);
            padding: var(--cc-gap);
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        #switcher-anime-status label,
        #switcher-anime-status .layer {
            border-radius: var(--cc-inner-r);
        }

        #switcher-anime-status label {
            padding: 0 12px;
            min-height: var(--cc-chip-h);
            height: var(--cc-chip-h);
            flex: 1 1 0;
            min-width: 0;
            white-space: nowrap;
            box-sizing: border-box;
        }

        @media (min-width: 640px) {
            #switcher-anime-status {
                touch-action: pan-y !important;
            }
        }

        #switcher-anime-status .layer {
            transition: left 0.26s cubic-bezier(0.22, 1, 0.36, 1), width 0.26s cubic-bezier(0.22, 1, 0.36, 1), transform 0.22s var(--lg-spring);
        }

        @media (max-width: 639px) {
            #anime-sub-controls.is-status-mode {
                --cc-shell-gap: 6px;
                --cc-shell-inner-h: 54px;
                --cc-shell-radius: calc((var(--cc-shell-inner-h) + (var(--cc-shell-gap) * 2)) / 2);
                border-radius: var(--cc-shell-radius) !important;
                padding: var(--cc-shell-gap) !important;
            }

            #switcher-anime-status {
                display: flex !important;
                flex-wrap: nowrap !important;
                justify-content: flex-start !important;
                overflow-x: auto !important;
                overflow-y: hidden !important;
                -webkit-overflow-scrolling: touch;
                touch-action: pan-x !important;
                overscroll-behavior-x: contain;
                scrollbar-width: none;
                border-radius: calc(var(--cc-shell-inner-h) / 2) !important;
                padding: var(--cc-gap) !important;
            }

            #switcher-anime-status::-webkit-scrollbar {
                display: none;
            }

            #switcher-anime-status label {
                flex: 0 0 auto !important;
                padding: 0 14px !important;
                min-height: var(--cc-chip-h) !important;
                height: var(--cc-chip-h) !important;
                border-radius: var(--cc-inner-r) !important;
            }

            #switcher-anime-status .layer {
                top: var(--cc-gap) !important;
                bottom: var(--cc-gap) !important;
                height: auto !important;
                border-radius: var(--cc-inner-r) !important;
            }
        }

        #switcher-anime-status .layer {
            top: var(--cc-gap);
            bottom: var(--cc-gap);
            min-height: 0;
        }

        /* Concentric Corners untuk BAR BESAR (container status anime) */
        #anime-sub-controls.is-status-mode {
            --cc-shell-gap: 6px;
            --cc-shell-inner-h: 54px;
            --cc-shell-radius: calc((var(--cc-shell-inner-h) + (var(--cc-shell-gap) * 2)) / 2);
            border-radius: var(--cc-shell-radius) !important;
            padding: var(--cc-shell-gap) !important;
        }

        #anime-sub-controls.is-status-mode #switcher-anime-status {
            min-height: var(--cc-shell-inner-h);
            border-radius: calc(var(--cc-shell-inner-h) / 2);
        }

        @media (min-width: 640px) {
            .glass-input {
                padding: 0 18px !important;
                /* Padding horizontal saja agar tinggi terkontrol */
                height: 42px !important;
                font-size: 13px !important;
            }
        }

        /* index.php — Ganti bagian ini untuk memperbaiki kasta lapisan */

        /* --- LIQUID GLASS DROPDOWN MENU (Perbaikan 100% Mirip txt) --- */
        .custom-dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            width: 100%;
            z-index: 99999 !important;
            display: none;

            /* Kunci efek pinggiran tebal membal */
            padding: 0.4rem;
            border-radius: 1.8rem;
            transition: padding 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            isolation: isolate;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .custom-dropdown-menu.show {
            display: flex;
            flex-direction: column;
            animation: filterPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* Saat di-hover, padding luar membesar mendorong kaca ke dalam (Squish) */
        .custom-dropdown-menu:hover {
            padding: 0.6rem;
        }

        /* Mesin distorsi ditaruh di layer paling belakang menu */
        .custom-dropdown-menu::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            /* TINT UNGU-PUTIH: Agak pekat tapi tetap transparan */
            background-color: rgba(200, 190, 255, 0.40);
            /* FROSTED EFFECT: Blur dinaikkan menjadi 16px untuk efek embun tebal */
            backdrop-filter: blur(16px) url(#glass-distortion);
            -webkit-backdrop-filter: blur(16px) url(#glass-distortion);
            z-index: -1;
        }

        /* --- WADAH DALAM (Warna Kaca) --- */
        .glass-inner {
            display: flex;
            flex-direction: column;
            max-height: min(260px, 44dvh);
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            /* Latar kaca: agak pekat agar dropdown lebih kelihatan */
            background-color: rgba(255, 255, 255, 0.14);
            /* Garis pembatas layer: cukup kelihatan tapi tidak terlalu mencolok */
            border: 1px solid rgba(255, 255, 255, 0.30);
            border-radius: 1.4rem;
            padding: 0.4rem;
            box-shadow:
                inset 0 2px 15px rgba(255, 255, 255, 0.04),
                0 0 0 0.5px rgba(255, 255, 255, 0.10);
            /* BUGFIX: Pastikan dropdown-item di layer atas pseudo-element */
            position: relative;
            z-index: 1;
        }

        /* KUNCI UTAMA: Paksa list anime berada di lapisan paling belakang */
        #anime-list {
            position: relative !important;
            z-index: 1 !important;
        }

        /* Pastikan container filter punya kasta lebih tinggi dari list */
        #anime-sub-controls,
        #waifu-sub-controls {
            position: relative !important;
            z-index: 100 !important;
            overflow: visible !important;
        }

        .glass-input-search {
            padding-left: 2.75rem !important;
            padding-right: 2.75rem !important;
            /* pl-11 setara 44px, pr untuk tombol clear pill */
        }

        .search-clear-pill {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 900;
            line-height: 1;
            border: 1px solid var(--border-subtle, rgba(255, 255, 255, 0.22));
            background: var(--pill-bg, rgba(255, 255, 255, 0.14));
            color: var(--text-main, #ffffff) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22), 0 2px 6px rgba(0, 0, 0, 0.22);
            cursor: pointer;
            z-index: 5;
            transition: transform 0.16s ease, background 0.18s ease, opacity 0.18s ease, border-color 0.18s ease;
        }

        .search-clear-pill:hover {
            background: rgba(255, 255, 255, 0.24);
            border-color: rgba(255, 255, 255, 0.42);
            transform: translateY(-50%) scale(1.06);
        }

        .search-clear-pill:active {
            transform: translateY(-50%) scale(0.92);
        }

        .search-clear-pill.hidden {
            display: none !important;
        }

        body.theme-light .search-clear-pill {
            background: rgba(15, 23, 42, 0.08) !important;
            border-color: rgba(15, 23, 42, 0.16) !important;
            color: #334155 !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8), 0 1px 3px rgba(15, 23, 42, 0.08) !important;
        }

        body.theme-light .search-clear-pill:hover {
            background: rgba(15, 23, 42, 0.15) !important;
            border-color: rgba(15, 23, 42, 0.28) !important;
            color: #0f172a !important;
        }

        .dropdown-item {
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 700;
            /* Putih tegas agar terbaca di atas background apapun */
            color: #ffffff;
            /* Bayangan teks gelap tipis = kontras tinggi tanpa merusak estetika glass */
            text-shadow:
                0 1px 4px rgba(0, 0, 0, 0.6),
                0 0 8px rgba(0, 0, 0, 0.4);
            letter-spacing: 0.03em;
            transition: all 0.2s ease-in;
            display: flex;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            border-radius: 1rem;
            background: transparent;
            border-left: none !important;
            /* BUGFIX MOBILE: Pastikan item selalu bisa diklik/disentuh */
            position: relative;
            z-index: 2;
            pointer-events: auto;
        }

        /* Efek Hover & Active Item */
        .dropdown-item:hover,
        .dropdown-item.active {
            /* Sorotan menu dibuat sangat tipis agar tetap elegan */
            background-color: rgba(255, 255, 255, 0.08);
            box-shadow: inset -1px -1px 2px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            color: #fff;
        }

        /* index.php — CSS untuk Efek Shiny Text Tanpa React */
        .shiny-text-vault {
            display: inline-block;
            /* Gradasi warna sesuai kode React Senpai (#7300e6 & #f993fb) */
            background: linear-gradient(120deg, #7300e6 0%, #7300e6 35%, #f993fb 50%, #7300e6 65%, #7300e6 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            /* Animasi 2 detik, linear, dan terus menerus */
            animation: shine-animation 2s linear infinite;
        }

        @keyframes shine-animation {
            0% {
                background-position: 150% center;
            }

            100% {
                background-position: -50% center;
            }
        }

        /* index.php — Gaya Kursor Drag */
        .drag-active .glass-card {
            border: 1px dashed rgba(167, 139, 250, 0.5);
        }

        #fav-modal-content.drag-active {
            -webkit-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
        }

        /* KUNCI UTAMA 1: Matikan klik pada elemen anak (seperti teks/gambar) agar HP menerima sinyal sentuhan yang 100% utuh untuk Drag! */
        #fav-modal-content.drag-active .glass-card * {
            pointer-events: none !important;
        }

        /*
             * FIX MOBILE DAD v40:
             * touch-action: pan-y DIHAPUS — ini akar masalah! pan-y membuat browser
             * "mencuri" event sentuhan sebelum SortableJS bisa mendeteksi drag.
             * Solusi: touch-action: none pada CONTAINER agar SortableJS pegang kendali penuh.
             * SortableJS (scroll:true + scrollEl) yang handle auto-scroll ke tepi.
             * content-visibility: visible wajib agar BoundingRect akurat untuk hit-testing.
             */
        #fav-modal-content.drag-active {
            touch-action: none;
            overscroll-behavior: none;
        }

        #fav-modal-content.drag-active .glass-card {
            touch-action: none !important;
            content-visibility: visible !important;
            contain-intrinsic-size: unset !important;
            cursor: grab;
            -webkit-user-drag: none;
        }

        #fav-modal-content.drag-active .glass-card:active {
            cursor: grabbing;
        }

        #fav-modal-content .sortable-ghost {
            opacity: 0.35 !important;
            transform: scale(0.98);
        }

        #fav-modal-content .sortable-chosen {
            transform: scale(1.03);
            box-shadow: 0 10px 30px rgba(124, 58, 237, 0.3);
        }

        #fav-modal-content .sortable-drag {
            transform: scale(1.04);
        }

        #fav-modal-content {
            align-items: stretch;
            padding-bottom: 24px;
        }

        #fav-modal-content .glass-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        #fav-modal-content .glass-card[data-fav-type="anime"] {
            min-height: 100%;
        }

        #fav-modal-content .glass-card .aspect-square {
            aspect-ratio: 1 / 1;
            overflow: hidden;
            flex-shrink: 0;
        }

        #fav-modal-content .glass-card[data-fav-type="anime"] .card-image-wrap {
            aspect-ratio: 2 / 3;
            min-height: 0;
        }

        #fav-modal-content .glass-card[data-fav-type="anime"] .card-image-wrap img {
            object-fit: cover;
            object-position: center top;
        }

        #fav-modal-content .glass-card p {
            min-height: 1.4rem;
            line-height: 1.2;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: auto;
        }

        #fav-modal-content .fav-card-title {
            position: relative;
            z-index: 20;
            width: 100%;
            white-space: normal;
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            text-overflow: ellipsis;
            word-break: break-word;
            min-height: 2rem;
        }

        body.theme-light #fav-modal-content .fav-card-title {
            color: #1e293b !important;
            text-shadow: none !important;
            background: linear-gradient(180deg,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 0.74) 40%,
                    rgba(255, 255, 255, 0.96) 100%);
            border-radius: 0.65rem;
            padding: 0.5rem 0.45rem 0.35rem;
        }

        body.theme-light #fav-modal-content .glass-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.72), rgba(255, 255, 255, 0.46)) !important;
            border-color: rgba(203, 213, 225, 0.64) !important;
            backdrop-filter: blur(16px) saturate(140%) !important;
            -webkit-backdrop-filter: blur(16px) saturate(140%) !important;
            box-shadow:
                0 14px 28px rgba(148, 163, 184, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.72),
                inset 0 -1px 0 rgba(203, 213, 225, 0.32) !important;
        }

        body.theme-light #fav-modal-content .glass-card .card-image-wrap {
            margin-bottom: 0.55rem;
        }

        body.theme-dark #fav-modal-content .glass-card {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.7), rgba(2, 6, 23, 0.52)) !important;
            border-color: rgba(148, 163, 184, 0.34) !important;
            backdrop-filter: blur(16px) saturate(140%) !important;
            -webkit-backdrop-filter: blur(16px) saturate(140%) !important;
            box-shadow:
                0 16px 30px rgba(2, 6, 23, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.12),
                inset 0 -1px 0 rgba(2, 6, 23, 0.36) !important;
        }

        #favorites-list-modal .fav-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        #favorites-list-modal .fav-toolbar {
            display: flex;
            align-items: center;
            /* Mengembalikan fungsi agar tombol EDIT/SIMPAN berada di pojok kanan */
            justify-content: space-between !important;
            gap: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            padding-top: 16px;
        }

        #favorites-list-modal .modal-box {
            border: 1px solid rgba(167, 139, 250, 0.2) !important;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6);
            overflow-x: hidden;
            overflow-y: auto;
            /* KUNCI 1: Buka gembok agar bisa di-scroll ke bawah */
            overscroll-behavior: contain;
            /* Cegah scroll bablas ke background web */
        }

        #favorites-list-modal .fav-toggle {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(167, 139, 250, 0.2);
            padding: 5px;
            border-radius: 14px;
            width: auto !important;
            flex-shrink: 0;
            /* Jangan biarkan switch mengecil di HP */
        }

        #favorites-list-modal .fav-toggle-inner {
            display: flex;
            gap: 2px;
        }

        #favorites-list-modal .fav-toggle-btn {
            padding: 10px 18px !important;
            /* Ukuran tombol lebih besar */
            font-size: 11px !important;
            /* Teks lebih tegas */
            min-width: 90px;
            border-radius: 10px;
        }

        #favorites-list-modal #manual-controls {
            flex-shrink: 0;
            align-items: center;
        }

        #favorites-list-modal .btn-edit,
        #favorites-list-modal .btn-primary {
            height: 46px !important;
            padding: 0 24px !important;
            font-size: 11px !important;
            min-width: 90px;
            margin-top: 0 !important;
            /* Pastikan sejajar sempurna */
        }

        /* Samakan dengan style kapsul bulat di area lain */
        #favorites-list-modal #switcher-fav {
            border-radius: 999px !important;
        }

        #favorites-list-modal #switcher-fav label,
        #favorites-list-modal #switcher-fav .layer {
            border-radius: 999px !important;
        }

        #favorites-list-modal #manual-controls .btn-edit,
        #favorites-list-modal #manual-controls .btn-primary {
            border-radius: 999px !important;
        }

        /* index.php — Perbaikan tampilan HP agar sama seperti LAPTOP */

        /* index.php — Perbaikan Final Khusus HP */
        @media (max-width: 640px) {
            #favorites-list-modal .sticky-header-fix {
                padding: 1rem 0.75rem;
                /* Kurangi padding samping agar ruang lebih luas */
            }

            #favorites-list-modal .fav-toolbar {
                justify-content: space-between !important;
                gap: 4px;
                /* Jarak antar elemen sangat rapat agar muat */
                flex-wrap: nowrap !important;
            }

            #favorites-list-modal .fav-toggle {
                width: auto !important;
                flex: none !important;
                /* Hapus paksaan memanjang */
                padding: 3px;
            }

            #favorites-list-modal .fav-toggle-btn {
                height: 36px !important;
                /* Ukuran lebih kecil untuk HP */
                padding: 0 10px !important;
                min-width: 60px;
                font-size: 9px !important;
            }

            #favorites-list-modal .btn-edit,
            #favorites-list-modal .btn-primary {
                height: 36px !important;
                /* Tinggi tombol aksi disesuaikan */
                padding: 0 16px !important;
                min-width: 65px;
                font-size: 9px !important;
            }

            #favorites-list-modal #fav-order-slider {
                width: calc(50% - 3px);
            }
        }

        /* Toolbar pagination: dropdown tetap di sisi kiri, controls fleksibel di kanan */
        .pagination-toolbar {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pagination-per-page {
            flex-shrink: 0;
            white-space: nowrap;
        }

        .pagination-controls-host {
            flex: 1;
            min-width: 0;
            width: 100%;
        }

        /* 1. Wrapper utama agar Prev di pojok kiri dan Next di pojok kanan */
        .pagination-wrapper {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            align-items: center;
            width: 100%;
            gap: 8px;
        }

        /* 2. Cegah tombol Prev dan Next jadi gepeng/mengecil di HP */
        .pagination-wrapper>button.pagination-btn {
            flex-shrink: 0;
            min-width: 40px;
            /* Pastikan tombol prev/next ukurannya nyaman dipencet */
        }

        /* 3. Kotak khusus angka yang memakan sisa ruang tengah dan bisa di-scroll */
        .pagination-numbers {
            display: flex;
            align-items: center;
            overflow-x: auto;
            scroll-behavior: smooth;
            gap: 6px;
            padding: 4px 2px;
            touch-action: pan-x;
            -webkit-overflow-scrolling: touch;

            /* Sembunyikan scrollbar jelek */
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .pagination-numbers::-webkit-scrollbar {
            display: none;
        }

        /* 4. Cegah tombol angka jadi gepeng */
        .pagination-numbers button {
            flex-shrink: 0;
        }

        @media (hover: hover) and (pointer: fine) {
            .pagination-numbers {
                cursor: grab;
            }

            .pagination-numbers.is-dragging {
                cursor: grabbing;
                user-select: none;
            }
        }

        @media (max-width: 640px) {
            .pagination-toolbar {
                gap: 8px;
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .pagination-wrapper {
                gap: 6px;
            }

            .pagination-controls-host {
                width: 100%;
            }

            .pagination-per-page {
                align-self: flex-start;
            }

            .pagination-per-page .glass-input {
                width: 68px !important;
                font-size: 11px !important;
            }

            .pagination-wrapper>button.pagination-btn {
                min-width: 36px;
                padding: 6px 10px;
            }

            .pagination-numbers {
                gap: 5px;
            }
        }

        /* --- MODERN TOAST MANAGER --- */
        #toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            width: min(350px, calc(100vw - 48px));
            height: 190px;
            pointer-events: none;
            perspective: 900px;
        }

        .toast-item {
            background: rgba(15, 10, 30, 0.45) !important;
            backdrop-filter: blur(12px) saturate(150%) url(#glass-displacement) !important;
            -webkit-backdrop-filter: blur(12px) saturate(150%) url(#glass-displacement) !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-left: 4px solid #7c3aed;
            color: #fff;
            padding: 16px;
            border-radius: 12px;
            box-shadow:
                0 0 2px 1px rgba(255, 255, 255, 0.15) inset,
                0 0 10px 4px rgba(255, 255, 255, 0.05) inset,
                0 10px 25px -5px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            gap: 4px;
            width: 100%;
            pointer-events: auto;
            position: absolute;
            right: 0;
            bottom: 0;
            --stack-index: 0;
            --stack-y: calc(var(--stack-index) * -10px);
            --stack-scale: calc(1 - (var(--stack-index) * 0.04));
            --stack-rotate: calc(var(--stack-index) * -1deg);
            transform: translateX(120%) translateY(0) scale(1) rotate(0deg);
            opacity: 0;
            transition: transform 0.42s cubic-bezier(0.215, 0.610, 0.355, 1), opacity 0.3s ease;
            will-change: transform, opacity;
        }

        .toast-item.show {
            transform: translateX(0) translateY(var(--stack-y)) scale(var(--stack-scale)) rotate(var(--stack-rotate));
            opacity: calc(1 - (var(--stack-index) * 0.16));
        }

        .toast-item.hide {
            opacity: 0;
            transform: translateX(120%) translateY(0) scale(0.98);
        }

        .toast-title {
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toast-desc {
            font-size: 12px;
            color: #9ca3af;
            line-height: 1.5;
        }

        /* Varian Warna Toast */
        .toast-item.success {
            border-left-color: #10b981;
        }

        .toast-item.success .toast-title {
            color: #10b981;
        }

        .toast-item.error {
            border-left-color: #ef4444;
        }

        .toast-item.error .toast-title {
            color: #ef4444;
        }

        .toast-item.info {
            border-left-color: #3b82f6;
        }

        .toast-item.info .toast-title {
            color: #3b82f6;
        }

        .toast-item.warning {
            border-left-color: #f59e0b;
        }

        .toast-item.warning .toast-title {
            color: #f59e0b;
        }

        @media (max-width: 640px) {
            #toast-container {
                left: 20px;
                right: 20px;
                width: auto;
                height: 175px;
            }

            .toast-item {
                width: 100%;
                max-width: 100%;
            }
        }

        /* */
        /* --- ANIMASI MODAL ALA LINEAR / FRAMER MOTION --- */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(8px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            box-sizing: border-box;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }

        /* Kotak Modal Awal (Kecil & Ke Atas) */
        .modal-box {
            position: relative;
            background: #0f0a1e;
            /* Warna gelap */
            border: 2px solid rgba(124, 58, 237, 0.3);
            /* Border ungu tipis */
            border-radius: 24px;
            /* Sudut sangat bulat seperti di kodinganmu */
            width: 90%;
            max-width: 500px;
            max-height: 85vh;
            overflow-y: auto;
            box-sizing: border-box;
            /* Mulai dari posisi kecil dan agak ke atas */
            transform: scale(0.8) translateY(-40px);
            opacity: 0;
            /* Transisi dengan timing function "Spring" manual */
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Khusus popup form: beri jarak isi agar rapi di HP maupun desktop kecil */
        #anime-modal .modal-box,
        #waifu-modal .modal-box,
        #profile-settings-modal .modal-box {
            padding: 14px;
            width: min(92vw, 760px);
            overflow-x: visible;
        }

        #anime-modal .modal-box input,
        #anime-modal .modal-box textarea,
        #anime-modal .modal-box select,
        #waifu-modal .modal-box input,
        #waifu-modal .modal-box textarea,
        #waifu-modal .modal-box select,
        #profile-settings-modal .modal-box input,
        #profile-settings-modal .modal-box textarea,
        #profile-settings-modal .modal-box select {
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }

        @media (max-width: 640px) {

            #anime-modal .modal-box,
            #waifu-modal .modal-box,
            #profile-settings-modal .modal-box {
                width: calc(100vw - 24px);
                padding: 12px;
            }

            #profile-settings-modal .modal-box {
                padding-left: 14px;
                padding-right: 14px;
            }
        }

        /* Tambah Anime/Waifu: hanya edit bentuk agar lebih bulat */
        #anime-modal .modal-box,
        #waifu-modal .modal-box {
            border-radius: 34px;
        }

        #anime-modal .modal-box>.mb-5,
        #waifu-modal .modal-box>.mb-5 {
            border-radius: 24px !important;
        }

        #anime-modal .modal-box .glass-input,
        #waifu-modal .modal-box .glass-input,
        #anime-modal .modal-box select,
        #waifu-modal .modal-box select {
            border-radius: 20px !important;
            min-height: 56px;
        }

        #anime-modal .modal-box textarea.glass-input,
        #waifu-modal .modal-box textarea.glass-input {
            border-radius: 22px !important;
            min-height: 112px;
        }

        #anime-modal .modal-box .btn-primary,
        #waifu-modal .modal-box .btn-primary,
        #anime-modal .modal-box .btn-edit,
        #waifu-modal .modal-box .btn-edit,
        #anime-modal .modal-box .btn-danger,
        #waifu-modal .modal-box .btn-danger,
        #anime-modal .modal-box form>.flex.gap-3>button,
        #waifu-modal .modal-box form>.flex.gap-3>button {
            border-radius: 999px !important;
            min-height: 56px;
        }

        #anime-modal .modal-box button[onclick="searchAnimeAPI()"],
        #waifu-modal .modal-box button[onclick="searchWaifuAPI()"] {
            border-radius: 999px !important;
            min-height: 48px;
            padding-left: 18px;
            padding-right: 18px;
        }

        #anime-modal .modal-box input[type="file"]::file-selector-button,
        #waifu-modal .modal-box input[type="file"]::file-selector-button,
        #anime-modal .modal-box input[type="file"]::-webkit-file-upload-button,
        #waifu-modal .modal-box input[type="file"]::-webkit-file-upload-button {
            border-radius: 999px;
            border: 1px solid rgba(167, 139, 250, 0.38);
            background: rgba(255, 255, 255, 0.1);
            color: #e2d9f3;
            padding: 7px 14px;
            margin-right: 8px;
            cursor: pointer;
        }

        #waifu-modal #waifu-is-fav {
            border-radius: 10px;
        }

        #waifu-modal #gallery-management-section button {
            border-radius: 18px !important;
        }

        /* Pengaturan Akun: Concentric Corners untuk bar kontrol */
        #profile-settings-modal .modal-box {
            --cc-gap: 3px;
            --cc-outer-radius: 28px;
            --cc-inner-radius: calc(var(--cc-outer-radius) - var(--cc-gap));
            border-radius: 32px;
            padding: 18px;
        }

        #profile-settings-modal .modal-box .mb-3,
        #profile-settings-modal .modal-box .flex.gap-4.items-center.mb-4,
        #profile-settings-modal .modal-box #password-change-section {
            border-radius: 24px;
        }

        #profile-settings-modal .modal-box .glass-input {
            border-radius: var(--cc-inner-radius) !important;
            min-height: 52px;
            padding-left: 16px;
            padding-right: 16px;
        }

        #profile-settings-modal .modal-box textarea.glass-input {
            border-radius: 22px !important;
            min-height: 112px;
            padding-top: 14px;
            padding-bottom: 14px;
        }

        #profile-settings-modal .modal-box .btn-primary,
        #profile-settings-modal .modal-box .btn-edit,
        #profile-settings-modal .modal-box .btn-danger {
            border-radius: var(--cc-outer-radius) !important;
            min-height: 50px;
        }

        #profile-settings-modal .modal-box #btn-save-profile,
        #profile-settings-modal .modal-box #btn-enable-biometric,
        #profile-settings-modal .modal-box #btn-logout {
            border-radius: 999px !important;
        }

        #profile-settings-modal .modal-box #btn-toggle-password-form,
        #profile-settings-modal .modal-box #btn-change-password,
        #profile-settings-modal .modal-box #btn-reveal-profile-password,
        #profile-settings-modal .modal-box #btn-choose-profile-photo {
            border-radius: 22px !important;
        }

        #profile-settings-modal .modal-box #password-change-section {
            width: 100%;
            padding: 4px 2px 2px;
            overflow-x: visible;
        }

        #profile-settings-modal .modal-box #password-change-section>* {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }

        #profile-settings-modal .modal-box #password-change-section label {
            display: block;
            padding-left: 2px;
        }

        #profile-settings-modal .modal-box #btn-choose-profile-photo {
            min-height: 50px;
        }

        #profile-settings-modal .modal-box input[type="file"]::file-selector-button,
        #profile-settings-modal .modal-box input[type="file"]::-webkit-file-upload-button {
            border-radius: 999px;
            border: 1px solid rgba(167, 139, 250, 0.35);
            background: rgba(255, 255, 255, 0.08);
            color: #e2d9f3;
            padding: 7px 14px;
            margin-right: 8px;
            cursor: pointer;
        }

        /* Saat Modal Terbuka (Membal & Pas di Tengah) */
        .modal-overlay.open .modal-box {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        /* Animasi untuk konten di dalam modal agar ikut meluncur perlahan */
        .modal-overlay.open .modal-box>div {
            animation: fadeSlideUp 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Sembunyikan scrollbar agar rapi */
        .modal-box::-webkit-scrollbar {
            display: none;
        }

        .modal-box {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Liquid glass khusus popup card detail Anime/Waifu */
        #detail-modal-anime .modal-box,
        #detail-modal-waifu .modal-box,
        #modal-detail .modal-box {
            position: relative;
            background: linear-gradient(140deg, rgba(255, 255, 255, 0.18), rgba(255, 255, 255, 0.05));
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow:
                0 24px 55px rgba(0, 0, 0, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.35),
                inset 0 -1px 0 rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px) saturate(145%);
            -webkit-backdrop-filter: blur(18px) saturate(145%);
            overflow-x: hidden;
            overflow-y: auto;
        }

        #detail-modal-anime .modal-box::before,
        #detail-modal-waifu .modal-box::before,
        #modal-detail .modal-box::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(140px 90px at 14% 10%, rgba(255, 255, 255, 0.26), transparent 70%),
                radial-gradient(220px 130px at 85% 100%, rgba(167, 139, 250, 0.20), transparent 72%);
            z-index: 0;
        }

        #detail-modal-anime .modal-box>*,
        #detail-modal-waifu .modal-box>*,
        #modal-detail .modal-box>* {
            position: relative;
            z-index: 1;
        }

        #detail-modal-anime .modal-box,
        #modal-detail .modal-box {
            max-width: 560px;
        }

        #detail-modal-waifu.modal-overlay {
            align-items: flex-start;
            overflow-y: auto;
        }

        #detail-modal-waifu .modal-box {
            max-width: 640px;
            max-height: min(90vh, calc(100dvh - 24px));
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-y;
        }

        /* --- LIQUID GLASS STATS CARDS (Total Anime, dkk) --- */
        #stats-grid .star-border-container {
            background: rgba(255, 255, 255, 0.02);
            border: none;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.5);
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
            /* Animasi membal saat kotak di-hover */
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        #stats-grid .star-border-container:hover {
            transform: scale(1.05) translateY(-4px);
        }

        #stats-grid .stat-card-inner {
            /* Warna kaca bening super tipis */
            background-color: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;

            /* EFEK DISTORSI KACA (Liquid Glass) */
            backdrop-filter: blur(12px) url(#glass-distortion) !important;
            -webkit-backdrop-filter: blur(12px) url(#glass-distortion) !important;

            /* Cahaya pantulan 3D di dalam kaca */
            box-shadow: inset 0 2px 15px rgba(255, 255, 255, 0.05);
            border-radius: 12.5px;
        }

        .dashboard-panel {
            position: relative;
            padding: 18px 18px 20px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background:
                linear-gradient(160deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.025)),
                rgba(13, 10, 26, 0.42);
            box-shadow:
                0 18px 38px rgba(0, 0, 0, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px) saturate(120%);
            -webkit-backdrop-filter: blur(12px) saturate(120%);
            overflow: hidden;
        }

        .dashboard-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(180px 120px at 110% -10%, rgba(167, 139, 250, 0.12), transparent 65%),
                radial-gradient(160px 110px at 0% 110%, rgba(236, 72, 153, 0.08), transparent 62%);
            z-index: 0;
        }

        .dashboard-panel::after {
            content: '';
            position: absolute;
            left: 18px;
            right: 18px;
            top: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            pointer-events: none;
        }

        .dashboard-panel>* {
            position: relative;
            z-index: 1;
        }

        .dashboard-panel-fav-waifu::before {
            background:
                radial-gradient(180px 120px at 110% -10%, rgba(244, 114, 182, 0.14), transparent 65%),
                radial-gradient(160px 110px at 0% 110%, rgba(251, 207, 232, 0.08), transparent 62%);
        }

        .dashboard-panel-fav-anime::before {
            background:
                radial-gradient(180px 120px at 110% -10%, rgba(167, 139, 250, 0.16), transparent 65%),
                radial-gradient(160px 110px at 0% 110%, rgba(96, 165, 250, 0.08), transparent 62%);
        }

        .dashboard-panel-recent::before {
            background:
                radial-gradient(180px 120px at 110% -10%, rgba(59, 130, 246, 0.14), transparent 65%),
                radial-gradient(160px 110px at 0% 110%, rgba(16, 185, 129, 0.07), transparent 62%);
        }

        .dashboard-panel .dashboard-see-all {
            position: relative;
            z-index: 1;
        }

        .view-toggle-container,
        #anime-sub-controls,
        #waifu-sub-controls,
        .pagination-toolbar {
            background: linear-gradient(140deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.03));
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
            box-shadow:
                0 10px 24px rgba(0, 0, 0, 0.26),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(12px) saturate(140%);
            -webkit-backdrop-filter: blur(12px) saturate(140%);

            /* INI TAMBAHANNYA AGAR TIDAK NEMBUS CARD */
            position: relative !important;
            z-index: 200 !important;
            overflow: visible !important;
        }

        .pagination-toolbar {
            border-radius: 16px;
            padding: 14px;
        }

        .pagination-per-page .glass-input {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(255, 255, 255, 0.22) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }

        .pagination-wrapper,
        .pagination-numbers {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 12px;
        }

        .pagination-btn {
            background: linear-gradient(140deg, rgba(255, 255, 255, 0.14), rgba(255, 255, 255, 0.04));
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ddd6fe;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .pagination-btn:hover:not(:disabled) {
            background: linear-gradient(140deg, rgba(167, 139, 250, 0.26), rgba(167, 139, 250, 0.12));
            border-color: rgba(196, 181, 253, 0.55);
        }

        .pagination-btn.active {
            background: linear-gradient(140deg, rgba(167, 139, 250, 0.45), rgba(124, 58, 237, 0.34));
            border-color: rgba(221, 214, 254, 0.7);
            color: #fff;
        }





        /* --- DASHBOARD: Tombol "Lihat Semua" --- */
        .dashboard-see-all {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 14px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.04em;
            /* Glass container (rumah kecil) */
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.15), 0 4px 12px rgba(0, 0, 0, 0.2);
            /* Animasi transisi */
            transition: transform 0.15s cubic-bezier(0.34, 1.56, 0.64, 1),
                background 0.15s ease,
                box-shadow 0.15s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .dashboard-see-all:hover {
            background: rgba(255, 255, 255, 0.14);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 6px 16px rgba(0, 0, 0, 0.25);
            transform: translateY(-2px);
            color: #fff !important;
        }

        /* Animasi "membal" saat ditekan - disamakan dengan tombol Tambah */
        .dashboard-see-all:active {
            transform: scale(0.95) translateY(0);
            background: rgba(255, 255, 255, 0.20);
            box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        /* --- BOTTOM NAVIGATION BAR (Liquid Glass            /* --- BOTTOM NAVIGATION BAR (FabBar / Liquid Glass iOS 18) --- */
        .bottom-nav-bar {
            position: fixed;
            bottom: env(safe-area-inset-bottom, 20px);
            left: 0;
            right: 0;
            z-index: 150;
            display: flex;
            justify-content: center;
            /* Beri jarak dari dasar layar agar benar-benar melayang (FabBar look) */
            padding: 0 16px 12px 16px;
            pointer-events: none;
            transition: transform 0.4s ease, opacity 0.4s ease;
        }

        /* Spacer diperlebar karena bar sekarang lebih melayang */
        .bottom-nav-spacer {
            height: 110px;
        }

        .bottom-nav-switcher {
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            padding: 6px;
            width: 100%;
            max-width: 440px;
            pointer-events: auto;
            /* Perfect pill shape */
            border-radius: 40px;
            /* Premium Deep Glass */
            background: rgba(20, 10, 40, 0.45);
            backdrop-filter: blur(28px) saturate(210%);
            -webkit-backdrop-filter: blur(28px) saturate(210%);
            border: 0.5px solid rgba(255, 255, 255, 0.22);
            /* Fix: Ensure animation stays inside */
            overflow: hidden;
            box-shadow:
                0 15px 35px -5px rgba(0, 0, 0, 0.5),
                0 5px 15px rgba(0, 0, 0, 0.2),
                inset 0 1px 0.5px rgba(255, 255, 255, 0.25),
                inset 0 -1px 0 rgba(0, 0, 0, 0.1);
        }

        .bottom-nav-switcher input[type="radio"] {
            display: none;
        }

        .bottom-nav-switcher label {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px 8px 10px;
            cursor: pointer;
            border-radius: 32px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: rgba(255, 255, 255, 0.5);
            gap: 4px;
            -webkit-tap-highlight-color: transparent;
            user-select: none;
        }

        /* Indikator feedback saat ditekan (Bubbly effect) */
        .bottom-nav-switcher label:active {
            transform: scale(0.92);
        }

        .bottom-nav-switcher label .bnav-icon {
            font-size: 20px;
            line-height: 1;
            filter: grayscale(1) opacity(0.6);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .bottom-nav-switcher label .bnav-text {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-family: 'Nunito', sans-serif;
            transition: all 0.3s ease;
            opacity: 0.6;
        }

        .bottom-nav-switcher label:has(input:checked) {
            color: #ffffff;
        }

        .bottom-nav-switcher label:has(input:checked) .bnav-icon {
            transform: scale(1.22) translateY(-2px);
            filter: grayscale(0) opacity(1);
        }

        .bottom-nav-switcher label:has(input:checked) .bnav-text {
            opacity: 1;
            transform: translateY(-1px);
        }

        /* Sliding Bubbly Layer - The "Fab" in FabBar */
        .bottom-nav-switcher .bnav-layer {
            position: absolute;
            top: 6px;
            bottom: 6px;
            left: 6px;
            width: calc(33.333% - 4px);
            background: linear-gradient(135deg, rgba(167, 139, 250, 0.45), rgba(124, 58, 237, 0.35));
            border: 1px solid rgba(167, 139, 250, 0.4);
            border-radius: 999px;
            box-shadow:
                0 8px 20px -4px rgba(124, 58, 237, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            transform: translateZ(0);
            overflow: hidden;
            isolation: isolate;
        }

        /* Edge collision: kapsul deform lembut seperti air menyentuh dinding, lalu kembali */
        .bottom-nav-switcher.hit-edge-left .bnav-layer {
            animation: bnavBalloonHitLeft 0.58s cubic-bezier(0.22, 1, 0.36, 1) both;
            transform-origin: left center;
        }

        .bottom-nav-switcher.hit-edge-right .bnav-layer {
            animation: bnavBalloonHitRight 0.58s cubic-bezier(0.22, 1, 0.36, 1) both;
            transform-origin: right center;
        }

        /* Press feedback: kapsul tetap di slot, tapi terasa seperti balon air ditekan */
        .bottom-nav-switcher.press-bounce .bnav-layer {
            animation: bnavPressBounce 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
            transform-origin: center;
        }

        /* Draggable State Support */
        .bottom-nav-switcher.is-dragging .bnav-layer {
            transition: none !important;
            animation: none !important;
            left: var(--drag-offset, 6px) !important;
            transform: scaleX(var(--drag-scale, 1)) !important;
            transform-origin: center;
        }

        /* Position layer based on checked radio */
        .bottom-nav-switcher:has(label:nth-child(1) input:checked) .bnav-layer {
            left: 6px;
        }

        .bottom-nav-switcher:has(label:nth-child(2) input:checked) .bnav-layer {
            left: calc(33.333% + 2px);
        }

        .bottom-nav-switcher:has(label:nth-child(3) input:checked) .bnav-layer {
            left: calc(66.666% - 2px);
        }

        /* Continuous silky liquid flow across slots (tanpa patah/membesar di tengah B) */
        .bottom-nav-switcher[data-prev="1"]:has(label:nth-child(2) input:checked) .bnav-layer,
        .bottom-nav-switcher[data-prev="1"]:has(label:nth-child(3) input:checked) .bnav-layer,
        .bottom-nav-switcher[data-prev="2"]:has(label:nth-child(1) input:checked) .bnav-layer,
        .bottom-nav-switcher[data-prev="2"]:has(label:nth-child(3) input:checked) .bnav-layer,
        .bottom-nav-switcher[data-prev="3"]:has(label:nth-child(1) input:checked) .bnav-layer,
        .bottom-nav-switcher[data-prev="3"]:has(label:nth-child(2) input:checked) .bnav-layer {
            animation: none;
        }

        @keyframes bnavBalloonHitLeft {
            0% {
                transform: translateZ(0) translateX(0) scale(1, 1);
                border-radius: 34px;
            }

            28% {
                transform: translateZ(0) translateX(-4px) scale(1.1, 0.91);
                border-top-left-radius: 18px;
                border-bottom-left-radius: 18px;
                border-top-right-radius: 40px;
                border-bottom-right-radius: 40px;
            }

            60% {
                transform: translateZ(0) translateX(2px) scale(0.95, 1.06);
                border-top-left-radius: 38px;
                border-bottom-left-radius: 38px;
                border-top-right-radius: 26px;
                border-bottom-right-radius: 26px;
            }

            100% {
                transform: translateZ(0) translateX(0) scale(1, 1);
                border-radius: 34px;
            }
        }

        @keyframes bnavBalloonHitRight {
            0% {
                transform: translateZ(0) translateX(0) scale(1, 1);
                border-radius: 34px;
            }

            28% {
                transform: translateZ(0) translateX(4px) scale(1.1, 0.91);
                border-top-right-radius: 18px;
                border-bottom-right-radius: 18px;
                border-top-left-radius: 40px;
                border-bottom-left-radius: 40px;
            }

            60% {
                transform: translateZ(0) translateX(-2px) scale(0.95, 1.06);
                border-top-right-radius: 38px;
                border-bottom-right-radius: 38px;
                border-top-left-radius: 26px;
                border-bottom-left-radius: 26px;
            }

            100% {
                transform: translateZ(0) translateX(0) scale(1, 1);
                border-radius: 34px;
            }
        }

        @keyframes bnavPressBounce {
            0% {
                transform: translateZ(0) scale(1, 1);
                border-radius: 34px;
                box-shadow:
                    0 8px 20px -4px rgba(124, 58, 237, 0.4),
                    inset 0 1px 0 rgba(255, 255, 255, 0.3);
            }

            28% {
                transform: translateZ(0) scale(1.1, 0.84);
                border-top-left-radius: 18px;
                border-top-right-radius: 18px;
                border-bottom-left-radius: 44px;
                border-bottom-right-radius: 44px;
                box-shadow:
                    0 12px 26px -6px rgba(124, 58, 237, 0.52),
                    inset 0 2px 0 rgba(255, 255, 255, 0.38);
            }

            58% {
                transform: translateZ(0) scale(0.92, 1.08);
                border-top-left-radius: 42px;
                border-top-right-radius: 42px;
                border-bottom-left-radius: 24px;
                border-bottom-right-radius: 24px;
            }

            100% {
                transform: translateZ(0) scale(1, 1);
                border-radius: 34px;
                box-shadow:
                    0 8px 20px -4px rgba(124, 58, 237, 0.4),
                    inset 0 1px 0 rgba(255, 255, 255, 0.3);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bottom-nav-switcher.press-bounce .bnav-layer {
                animation: none;
            }
        }

        /* Responsive: HP - melayang lebih tinggi */
        @media (max-width: 767px) {
            .bottom-nav-bar {
                bottom: env(safe-area-inset-bottom, 25px);
                padding: 0 20px;
            }

            .bottom-nav-switcher {
                width: 100%;
                border-radius: 40px;
                /* Bubbly entrance animation */
                transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1),
                    opacity 0.4s ease;
            }

            .bottom-nav-switcher label .bnav-text {
                font-size: 10px;
            }
        }

        /* State: nav tersembunyi saat ada notif */
        .bottom-nav-bar.bnav-hidden .bottom-nav-switcher {
            transform: translateY(100%) scale(0.08);
            opacity: 0;
            border-radius: 50%;
            pointer-events: none;
            /* Animasi HILANG — smooth ease-in tanpa membal */
            transition: transform 0.4s cubic-bezier(0.4, 0, 1, 1),
                opacity 0.3s cubic-bezier(0.4, 0, 1, 1),
                border-radius 0.35s cubic-bezier(0.4, 0, 1, 1);
        }

        /* MATIKAN SVG FILTER DI HP UNTUK PERFORMANCE */
        .btn-glass-primary {
            backdrop-filter: blur(8px) saturate(120%) !important;
            -webkit-backdrop-filter: blur(8px) saturate(120%) !important;
        }

        .custom-dropdown-menu::before {
            backdrop-filter: blur(8px) !important;
            -webkit-backdrop-filter: blur(8px) !important;
        }

        /* Responsive: Laptop/Desktop - kecil tapi teks besar */
        @media (min-width: 768px) {
            .bottom-nav-bar {
                padding: 0 0 16px 0;
            }

            .bottom-nav-switcher {
                max-width: 380px;
                border-radius: 999px;
            }

            .bottom-nav-switcher label {
                padding: 10px 12px 8px;
            }

            .bottom-nav-switcher label .bnav-icon {
                font-size: 20px;
            }

            .bottom-nav-switcher label .bnav-text {
                font-size: 12px;
                font-weight: 800;
            }
        }

        /* ==========================================
               🚀 PATCH PERFORMA: GPU TEXTURE SNAPSHOT
               (Visual 100% Asli, tapi dikunci sebagai gambar GPU agar tidak lag)
               ========================================== */

        /* 1. KUNCI EFEK KACA MENJADI TEKSTUR GAMBAR (SNAPSHOT) */
        .custom-dropdown-menu::before,
        .btn-glass-primary,
        #stats-grid .stat-card-inner,
        .toast-item,
        .modern-switcher .layer,
        .bottom-nav-switcher .bnav-layer {
            /* Paksa pindah ke chip grafis (GPU) */
            transform: translateZ(0);
            -webkit-transform: translateZ(0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;

            /* KUNCI RAHASIA: Hapus 'backdrop-filter' dari will-change. 
                   Ini akan memaksa Chrome/Safari HP memfoto efek kaca dan TIDAK 
                   menghitung ulang riak airnya setiap kali layar di-scroll! */
            will-change: transform;
        }

        /* 2. ISOLASI KARTU AGAR SCROLL LICIN TANPA POP-IN */
        .glass-card,
        .anime-card,
        .waifu-card,
        .waifu-card-list {
            /* Menggantikan "contain: layout paint" dengan teknologi terbaru agar scroll enteng tapi kartu tidak telat muncul */
            content-visibility: auto;
            contain-intrinsic-size: 150px;

            /* Kunci ke dalam memori grafis HP */
            transform: translateZ(0);
            -webkit-transform: translateZ(0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

        /* 3. KUNCI BACKGROUND WAIFU */
        #waifu-bg {
            will-change: opacity;
            transform: translateZ(0);
            -webkit-transform: translateZ(0);
        }

        /* 4. MATIKAN SENSOR JARI PADA EFEK CAHAYA */
        .glare-overlay,
        .star-movement-top,
        .star-movement-bottom {
            pointer-events: none !important;
            will-change: transform;
        }

        /* index.php — Paksa tampilkan tombol panah (spinner) pada input angka */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            opacity: 1 !important;
            display: block !important;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        /* Memberi ruang sedikit di kanan agar spinner tidak menumpuk dengan teks */
        input[type="number"] {
            padding-right: 30px !important;
        }

        /* --- TEMPELKAN DI SINI (AKHIR BLOK STYLE) --- */

        /* Memaksa Popup Detail agar Selalu Glassy di Semua Mode */
        #detail-modal-anime .modal-box,
        #detail-modal-waifu .modal-box {
            isolation: isolate;
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Tambahan efek gloss pada gradasi agar judul terbaca jelas */
        body.theme-light #detail-modal-anime .bg-gradient-to-t {
            background-image: linear-gradient(to top, rgba(255, 255, 255, 0.95), transparent, transparent) !important;
        }

        body.theme-dark #detail-modal-anime .bg-gradient-to-t {
            background-image: linear-gradient(to top, rgba(8, 10, 18, 0.95), transparent, transparent) !important;
        }

        /* Membuat kotak Progress Bar di Light Mode lebih bening (glassy) */
        body.theme-light #detail-modal-anime .glass {
            background: rgba(255, 255, 255, 0.35) !important;
            /* Menurunkan opacity agar lebih glass */
            border-color: rgba(124, 58, 237, 0.15) !important;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.4),
                0 8px 20px rgba(0, 0, 0, 0.05) !important;
        }

        /* Mempertegas warna teks di dalam kotak progress agar tidak samar */
        body.theme-light #detail-modal-anime .glass p.text-purple-300 {
            color: #7c3aed !important;
            /* Ungu lebih tegas */
        }

        body.theme-light #detail-modal-anime .glass #det-anime-eps {
            color: #4b5563 !important;
            /* Abu-abu gelap agar terbaca */
        }

        /* Membuat animasi "ngisi" pada bar episode saat popup muncul */
        /* Styling dasar progress bar, transisi diatur via JavaScript agar selalu trigger */
        /* Styling bar episode agar selalu siap dianimasikan */
        #det-anime-progress {
            width: 0%;
        }

        /* Mengubah sifat transisi tombol menjadi membal (spring/water effect) */
        .theme-settings-btn {
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        }

        /* Reaksi saat tombol sedang ditekan (Mengecil/Squish) */
        .theme-settings-btn:active {
            transform: scale(0.85) !important;
            opacity: 0.85;
        }

        /* --- EFEK CONCENTRIC CORNERS MENU TEMA (SEMUA MODE) --- */
        .theme-settings-panel {
            /* Rumus Presisi Concentric Corners */
            --tc-pad: 8px;
            /* Jarak antara kotak luar dan tombol */
            --tc-inner-rad: 18px;
            /* Kebulatan tombol dalam */
            --tc-outer-rad: calc(var(--tc-inner-rad) + var(--tc-pad));
            /* Kotak luar otomatis 26px */

            padding: var(--tc-pad) !important;
            border-radius: var(--tc-outer-rad) !important;
        }

        /* Memperbaiki potongan animasi agar tidak menabrak sudut yang baru */
        .theme-settings-panel.open {
            clip-path: inset(0 0 0 0 round var(--tc-outer-rad)) !important;
        }

        .theme-settings-panel:not(.open),
        .theme-settings-panel.closing {
            clip-path: inset(0 0 calc(100% - var(--theme-panel-peek)) 0 round var(--tc-outer-rad)) !important;
        }

        /* Menyesuaikan bentuk tombol agar sejajar dengan lengkungan kotak luar */
        .theme-option-btn {
            border-radius: var(--tc-inner-rad) !important;
        }

        /* Menggeser judul menu tema agar tidak mepet pinggir dan sejajar dengan isi tombol */
        .theme-settings-title {
            padding-left: 12px !important;
            /* Menggeser ke kanan agar sejajar */
            padding-right: 12px !important;
            margin-bottom: 10px !important;
            /* Menambah sedikit ruang napas di bawahnya */
        }

        /* --- PERBAIKAN BUG SCROLL & KARTU FAVORIT --- */

        /* 1. FIX: Kembalikan fungsi scroll pada Popup Waifu yang terblokir efek Glass */
        #detail-modal-waifu .modal-box {
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }

        /* 2. FIX: Judul list favorit agar simetris, rapi, dan terpotong otomatis (maks 2 baris) */
        #fav-modal-content .glass-card p.fav-card-title {
            display: -webkit-box !important;
            /* Wajib untuk mengaktifkan pemotong baris */
            -webkit-box-orient: vertical !important;
            -webkit-line-clamp: 2 !important;
            /* Maksimal 2 baris teks */
            line-clamp: 2 !important;
            overflow: hidden !important;
            margin-top: auto !important;
            /* Dorong teks selalu ke bawah */
            height: 2.8em !important;
            /* Paksa semua judul punya "ruang" tinggi yang sama */
            line-height: 1.4em !important;
            /* Jarak antar baris teks */
            text-align: center !important;
        }

        /* --- FIX: Posisikan Popup Detail Waifu ke Tengah Layar --- */
        #detail-modal-waifu.modal-overlay {
            align-items: center !important;
        }

        /* ====================================================================
               PERFORMANCE TOGGLE: LIGHTWEIGHT MODE — FULL OVERRIDE
               Menghapus SEMUA beban GPU: backdrop-filter, SVG filter,
               box-shadow berlapis, animasi looping, transisi bouncy,
               radial-gradient pseudo-element, dan will-change.
               =================================================================== */

        /* --- 1. JUDUL VAULT: Tetap tampil, warna statis tanpa animasi shine --- */
        body.reduce-motion .shiny-text-vault {
            background: none !important;
            -webkit-text-fill-color: #c4b5fd !important;
            color: #c4b5fd !important;
            animation: none !important;
            display: inline-block !important;
            background-clip: unset !important;
            -webkit-background-clip: unset !important;
        }

        body.theme-light.reduce-motion .shiny-text-vault {
            -webkit-text-fill-color: #111827 !important;
            color: #111827 !important;
        }

        /* --- 2. MATIKAN SEMUA BACKDROP-FILTER (Penyebab lag #1 di HP) --- */
        body.reduce-motion *,
        body.reduce-motion *::before,
        body.reduce-motion *::after {
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        /* Ganti efek kaca transparan dengan background solid semi-transparan */
        body.reduce-motion .glass,
        body.reduce-motion .glass-card {
            background: rgba(26, 16, 48, 0.85) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
        }

        body.reduce-motion .glass-card::before {
            display: none !important;
            /* Matikan radial-gradient overlay */
        }

        body.reduce-motion .modal-overlay {
            background: rgba(0, 0, 0, 0.6) !important;
        }

        body.reduce-motion .modal-box {
            background: rgba(15, 10, 30, 0.97) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
        }

        body.reduce-motion #detail-modal-anime .modal-box,
        body.reduce-motion #detail-modal-waifu .modal-box,
        body.reduce-motion #modal-detail .modal-box {
            background: rgba(20, 14, 40, 0.97) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
        }

        body.reduce-motion #detail-modal-anime .modal-box::before,
        body.reduce-motion #detail-modal-waifu .modal-box::before,
        body.reduce-motion #modal-detail .modal-box::before {
            display: none !important;
        }

        body.reduce-motion .stat-card-inner {
            background: rgba(26, 16, 48, 0.8) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08) !important;
        }

        body.reduce-motion .toast-item {
            background: rgba(15, 10, 30, 0.92) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
        }

        body.reduce-motion .sticky-header-fix {
            background-color: rgba(26, 16, 48, 0.97) !important;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2) !important;
        }

        body.reduce-motion #navbar {
            background: rgba(15, 10, 30, 0.92) !important;
        }

        body.reduce-motion .bottom-nav-switcher {
            background: rgba(15, 10, 30, 0.92) !important;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.3) !important;
        }

        body.reduce-motion .btn-glass-primary {
            background: rgba(124, 58, 237, 0.2) !important;
            box-shadow: none !important;
        }

        body.reduce-motion .custom-dropdown-menu::before {
            background-color: rgba(26, 16, 48, 0.95) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
        }

        body.reduce-motion .view-toggle-container,
        body.reduce-motion #anime-sub-controls,
        body.reduce-motion #waifu-sub-controls,
        body.reduce-motion .pagination-toolbar {
            background: rgba(26, 16, 48, 0.85) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2) !important;
        }

        body.reduce-motion .theme-settings-btn {
            background: rgba(255, 255, 255, 0.1) !important;
        }

        body.reduce-motion .theme-settings-panel {
            background: rgba(15, 10, 30, 0.96) !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4) !important;
        }

        /* --- 3. LIGHT THEME + LIGHTWEIGHT: Solid background & teks terbaca --- */
        body.theme-light.reduce-motion .glass,
        body.theme-light.reduce-motion .glass-card {
            background: rgba(255, 255, 255, 0.94) !important;
            box-shadow: 0 2px 8px rgba(148, 163, 184, 0.18) !important;
            border-color: rgba(203, 213, 225, 0.5) !important;
        }

        body.theme-light.reduce-motion .glass-card::before {
            display: none !important;
        }

        /* POPUP MODAL (Semua modal: anime, waifu, detail, crop, confirm, favorites, profile) */
        body.theme-light.reduce-motion .modal-overlay {
            background: rgba(148, 163, 184, 0.45) !important;
        }

        body.theme-light.reduce-motion .modal-box,
        body.theme-light.reduce-motion #anime-modal .modal-box,
        body.theme-light.reduce-motion #waifu-modal .modal-box,
        body.theme-light.reduce-motion #profile-settings-modal .modal-box,
        body.theme-light.reduce-motion #favorites-list-modal .modal-box,
        body.theme-light.reduce-motion #confirm-modal .modal-box,
        body.theme-light.reduce-motion #crop-modal .modal-box {
            background: #ffffff !important;
            border-color: rgba(203, 213, 225, 0.6) !important;
            box-shadow: 0 8px 30px rgba(100, 116, 139, 0.2) !important;
            color: #1e293b !important;
        }

        /* POPUP DETAIL CARD (Anime, Waifu, Modal-Detail) */
        body.theme-light.reduce-motion #detail-modal-anime .modal-box,
        body.theme-light.reduce-motion #detail-modal-waifu .modal-box,
        body.theme-light.reduce-motion #modal-detail .modal-box {
            background: #ffffff !important;
            border-color: rgba(203, 213, 225, 0.5) !important;
            box-shadow: 0 8px 30px rgba(100, 116, 139, 0.2) !important;
        }

        body.theme-light.reduce-motion #detail-modal-anime .modal-box::before,
        body.theme-light.reduce-motion #detail-modal-waifu .modal-box::before,
        body.theme-light.reduce-motion #modal-detail .modal-box::before {
            display: none !important;
        }

        /* Teks di dalam popup detail agar terbaca gelap */
        body.theme-light.reduce-motion #detail-modal-anime .text-white,
        body.theme-light.reduce-motion #detail-modal-waifu .text-white,
        body.theme-light.reduce-motion #modal-detail .text-white,
        body.theme-light.reduce-motion #anime-modal .text-white,
        body.theme-light.reduce-motion #waifu-modal .text-white,
        body.theme-light.reduce-motion #det-anime-judul,
        body.theme-light.reduce-motion #det-waifu-nama,
        body.theme-light.reduce-motion #det-waifu-umur,
        body.theme-light.reduce-motion #detail-title,
        body.theme-light.reduce-motion #anime-modal-title,
        body.theme-light.reduce-motion #waifu-modal-title,
        body.theme-light.reduce-motion #fav-modal-title,
        body.theme-light.reduce-motion #confirm-title {
            color: #1e293b !important;
        }

        body.theme-light.reduce-motion #det-anime-eps,
        body.theme-light.reduce-motion #det-anime-genres,
        body.theme-light.reduce-motion #det-waifu-bio,
        body.theme-light.reduce-motion #det-waifu-anime,
        body.theme-light.reduce-motion #detail-subtitle,
        body.theme-light.reduce-motion #detail-bio,
        body.theme-light.reduce-motion #confirm-desc {
            color: #64748b !important;
        }

        /* BAGIAN API SEARCH (Tambah via API) — background & teks terbaca */
        body.theme-light.reduce-motion #anime-modal .mb-5[style],
        body.theme-light.reduce-motion #waifu-modal .mb-5[style] {
            background: rgba(237, 233, 254, 0.6) !important;
            border-color: rgba(196, 181, 253, 0.4) !important;
        }

        body.theme-light.reduce-motion .label {
            color: #475569 !important;
        }

        body.theme-light.reduce-motion .glass-input {
            background: rgba(255, 255, 255, 0.95) !important;
            border-color: rgba(203, 213, 225, 0.6) !important;
            color: #1e293b !important;
        }

        body.theme-light.reduce-motion .glass-input::placeholder {
            color: rgba(100, 116, 139, 0.5) !important;
        }

        body.theme-light.reduce-motion select.glass-input option {
            background: #ffffff !important;
            color: #1e293b !important;
        }

        /* Search results list di dalam modal */
        body.theme-light.reduce-motion .search-item {
            color: #334155 !important;
        }

        body.theme-light.reduce-motion .search-item:hover {
            background: rgba(237, 233, 254, 0.5) !important;
        }

        /* Tombol modal (Batal, Simpan, dll.) */
        body.theme-light.reduce-motion .modal-box button[onclick*="close"],
        body.theme-light.reduce-motion .modal-box .text-gray-400 {
            color: #64748b !important;
            border-color: rgba(203, 213, 225, 0.5) !important;
        }

        body.theme-light.reduce-motion .text-gray-400,
        body.theme-light.reduce-motion .text-gray-500,
        body.theme-light.reduce-motion .text-gray-300 {
            color: #64748b !important;
        }

        body.theme-light.reduce-motion .text-purple-200,
        body.theme-light.reduce-motion .text-purple-300,
        body.theme-light.reduce-motion .text-purple-400,
        body.theme-light.reduce-motion .text-pink-300,
        body.theme-light.reduce-motion .text-pink-400 {
            color: #475569 !important;
        }

        /* File input di dalam modal */
        body.theme-light.reduce-motion input[type="file"] {
            color: #64748b !important;
        }

        /* NAVBAR */
        body.theme-light.reduce-motion #navbar {
            background: rgba(255, 255, 255, 0.97) !important;
            border-bottom: 1px solid rgba(203, 213, 225, 0.5) !important;
        }

        /* BOTTOM NAV */
        body.theme-light.reduce-motion .bottom-nav-switcher {
            background: rgba(255, 255, 255, 0.97) !important;
            border-color: rgba(203, 213, 225, 0.5) !important;
            box-shadow: 0 -2px 8px rgba(148, 163, 184, 0.15) !important;
        }

        /* STAT CARDS */
        body.theme-light.reduce-motion .stat-card-inner {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 8px rgba(148, 163, 184, 0.12) !important;
        }

        /* STICKY HEADER (Favorites modal, dll.) */
        body.theme-light.reduce-motion .sticky-header-fix {
            background-color: rgba(255, 255, 255, 0.98) !important;
            border-bottom: 1px solid rgba(203, 213, 225, 0.3) !important;
            box-shadow: 0 1px 4px rgba(148, 163, 184, 0.1) !important;
        }

        /* CONTROL BARS (Anime/Waifu sub-controls, pagination, view toggle) */
        body.theme-light.reduce-motion .view-toggle-container,
        body.theme-light.reduce-motion #anime-sub-controls,
        body.theme-light.reduce-motion #waifu-sub-controls,
        body.theme-light.reduce-motion .pagination-toolbar {
            background: rgba(255, 255, 255, 0.92) !important;
            border-color: rgba(203, 213, 225, 0.4) !important;
            box-shadow: 0 2px 6px rgba(148, 163, 184, 0.1) !important;
        }

        /* TOAST */
        body.theme-light.reduce-motion .toast-item {
            background: rgba(255, 255, 255, 0.98) !important;
            border-color: rgba(203, 213, 225, 0.5) !important;
            box-shadow: 0 4px 12px rgba(148, 163, 184, 0.15) !important;
        }

        /* THEME SETTINGS PANEL */
        body.theme-light.reduce-motion .theme-settings-panel {
            background: rgba(255, 255, 255, 0.98) !important;
            border-color: rgba(203, 213, 225, 0.5) !important;
        }

        /* FAVORIT MODAL — card di dalamnya */
        body.theme-light.reduce-motion #fav-modal-content .glass-card {
            background: rgba(255, 255, 255, 0.95) !important;
            border-color: rgba(203, 213, 225, 0.4) !important;
            box-shadow: 0 2px 6px rgba(148, 163, 184, 0.1) !important;
        }

        /* GRADASI di detail anime yang menimpa gambar */
        body.theme-light.reduce-motion #detail-modal-anime .bg-gradient-to-t {
            background-image: linear-gradient(to top, #ffffff, transparent, transparent) !important;
        }

        /* --- 4. MATIKAN SEMUA ANIMASI LOOPING (Background, partikel, glow) --- */
        body.reduce-motion .star-movement-bottom,
        body.reduce-motion .star-movement-top,
        body.reduce-motion .glare-overlay {
            display: none !important;
        }

        body.reduce-motion::before {
            animation: none !important;
        }

        /* --- 5. ANIMASI MASUK: Polos, hanya fade, tanpa gerak --- */
        body.reduce-motion .card-entrance {
            animation: rmFade 0.15s ease-out forwards !important;
            will-change: auto !important;
        }

        @keyframes rmFade {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        body.reduce-motion .page.slide-next,
        body.reduce-motion .page.slide-prev {
            animation: rmFade 0.1s ease-out forwards !important;
            filter: none !important;
        }

        body.reduce-motion .filter-item-anim {
            animation: rmFade 0.1s ease-out forwards !important;
        }

        /* --- 6. MODAL: Buka/tutup instan, tanpa spring/scale/blur --- */
        body.reduce-motion .modal-box {
            transition: opacity 0.15s ease !important;
            transform: none !important;
        }

        body.reduce-motion .modal-overlay {
            transition: opacity 0.15s ease !important;
        }

        body.reduce-motion .modal-overlay.open .modal-box {
            transform: none !important;
        }

        body.reduce-motion .modal-overlay.open .modal-box>div {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }

        /* --- 7. SEMUA TRANSISI: Ganti bouncy/spring jadi linear cepat --- */
        body.reduce-motion .bnav-layer,
        body.reduce-motion .modern-switcher .layer,
        body.reduce-motion .modern-filter-switcher .layer {
            animation: none !important;
            transition: left 0.1s linear, width 0.1s linear !important;
        }

        body.reduce-motion #nav-indicator {
            transition: left 0.1s linear, width 0.1s linear !important;
        }

        body.reduce-motion .glass-card {
            transition: none !important;
        }

        body.reduce-motion .glass-card:hover {
            transform: none !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
        }

        body.reduce-motion .btn-primary:hover,
        body.reduce-motion .btn-glass-primary:hover,
        body.reduce-motion .btn-edit:hover,
        body.reduce-motion .btn-danger:hover {
            transform: none !important;
        }

        body.reduce-motion .heart-btn:hover {
            transform: none !important;
        }

        body.reduce-motion .gallery-img:hover {
            transform: none !important;
        }

        body.reduce-motion #stats-grid .star-border-container {
            transition: none !important;
        }

        body.reduce-motion #stats-grid .star-border-container:hover {
            transform: none !important;
        }

        body.reduce-motion .dashboard-see-all {
            transition: background 0.1s ease, color 0.1s ease !important;
        }

        body.reduce-motion .dashboard-see-all:hover {
            transform: none !important;
        }

        /* --- 8. MENU TEMA: Muncul instan tanpa stagger animation --- */
        body.reduce-motion .theme-settings-panel {
            transition: opacity 0.12s ease, visibility 0s !important;
            transform: none !important;
            clip-path: none !important;
            filter: none !important;
        }

        body.reduce-motion .theme-settings-panel.open {
            clip-path: none !important;
            filter: none !important;
            transform: none !important;
        }

        body.reduce-motion .theme-settings-panel.closing {
            clip-path: none !important;
            filter: none !important;
            transform: none !important;
        }

        body.reduce-motion .theme-settings-panel .theme-settings-title,
        body.reduce-motion .theme-settings-panel .theme-option-btn,
        body.reduce-motion .theme-settings-panel .perf-option-btn {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }

        /* --- 9. TOAST: Masuk/keluar polos tanpa 3D rotate --- */
        body.reduce-motion .toast-item {
            transition: opacity 0.15s ease !important;
            transform: none !important;
        }

        body.reduce-motion .toast-item.show {
            transform: none !important;
            opacity: 1 !important;
        }

        body.reduce-motion .toast-item.hide {
            transform: none !important;
            opacity: 0 !important;
        }

        /* --- 10. MATIKAN WILL-CHANGE GLOBAL (Hemat VRAM) --- */
        body.reduce-motion * {
            will-change: auto !important;
        }

        /* --- 11. HAPUS SEMUA PSEUDO-ELEMENT DEKORATIF YANG BERAT --- */
        body.reduce-motion .search-skeleton-thumb,
        body.reduce-motion .search-skeleton-line {
            animation: none !important;
            opacity: 0.5 !important;
        }

        body.reduce-motion .theme-settings-btn.theme-picked {
            animation: none !important;
        }

        /* --- 12. IMAGE HOVER: Matikan zoom scale pada gambar card --- */
        body.reduce-motion .glass-card img {
            transition: none !important;
        }

        body.reduce-motion .group:hover img {
            transform: none !important;
        }

        /* --- 13. SORTABLE DRAG: Sederhanakan efek drag --- */
        body.reduce-motion #fav-modal-content .sortable-chosen {
            transform: none !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3) !important;
        }

        body.reduce-motion #fav-modal-content .sortable-drag {
            transform: none !important;
        }

        /* --- 14. PREFERS-REDUCED-MOTION FALLBACK (Sistem OS) --- */
        @media (prefers-reduced-motion: reduce) {
            body:not(.full-motion-override) .shiny-text-vault {
                animation: none !important;
            }

            body:not(.full-motion-override) .star-movement-bottom,
            body:not(.full-motion-override) .star-movement-top,
            body:not(.full-motion-override) .glare-overlay {
                display: none !important;
            }
        }

        /* ==========================================================================
               CENTRALIZED 3-THEME SYSTEM (DEFAULT / LIGHT / DARK) + LIGHTWEIGHT SYNC
               ========================================================================== */
        :root {
            --lg-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
            --lg-smooth: cubic-bezier(0.22, 1, 0.36, 1);
            --lg-rim-angle: 135deg;
        }

        @property --lg-rim-angle {
            syntax: '<angle>';
            inherits: true;
            initial-value: 135deg;
        }

        /* 1) MODE DEFAULT — Violet/Purple Identity (#0f0a1e) */
        body,
        body.theme-default {
            --bg-page: #0f0a1e;
            --bg-aura:
                radial-gradient(circle 540px at 16% 14%, rgba(139, 92, 246, 0.28) 0%, transparent 70%),
                radial-gradient(circle 480px at 86% 22%, rgba(236, 72, 153, 0.18) 0%, transparent 70%),
                radial-gradient(circle 520px at 50% 90%, rgba(99, 102, 241, 0.16) 0%, transparent 70%);
            --loader-bg: rgba(15, 10, 30, 0.96);
            --nav-bg: linear-gradient(145deg, rgba(28, 18, 54, 0.78), rgba(16, 11, 34, 0.68));
            --nav-solid: #160f2d;
            --surface-glass: linear-gradient(150deg, rgba(44, 28, 82, 0.54), rgba(22, 14, 44, 0.66));
            --surface-panel: linear-gradient(155deg, rgba(38, 24, 72, 0.56), rgba(20, 12, 40, 0.64));
            --surface-card: linear-gradient(155deg, rgba(48, 30, 88, 0.52), rgba(24, 15, 48, 0.68));
            --surface-solid: #1a1134;
            --modal-bg: linear-gradient(155deg, rgba(30, 19, 58, 0.92), rgba(16, 10, 34, 0.95));
            --modal-solid: #160e2c;
            --modal-overlay: rgba(8, 4, 20, 0.72);
            --sticky-bg: rgba(24, 15, 48, 0.96);
            --dropdown-bg: rgba(26, 16, 52, 0.96);
            --dropdown-hover: rgba(167, 139, 250, 0.22);
            --border-glass: rgba(196, 181, 253, 0.24);
            --border-subtle: rgba(196, 181, 253, 0.14);
            --shadow-glass: 0 20px 46px rgba(5, 2, 16, 0.45), inset 0 1.5px 0.5px rgba(255, 255, 255, 0.22);
            --shadow-card: 0 14px 32px rgba(5, 2, 16, 0.36), inset 0 1px 0.5px rgba(255, 255, 255, 0.20);
            --text-main: #f3eeff;
            --text-muted: #c4b5fd;
            --text-soft: #a796d8;
            --input-bg: rgba(255, 255, 255, 0.08);
            --input-border: rgba(196, 181, 253, 0.26);
            --placeholder: rgba(196, 181, 253, 0.56);
            --control-bg: rgba(34, 21, 64, 0.66);
            --control-layer: linear-gradient(145deg, rgba(167, 139, 250, 0.32), rgba(139, 92, 246, 0.16));
            --control-layer-border: rgba(167, 139, 250, 0.42);
            --pill-track-bg: rgba(30, 18, 58, 0.72);
            --pill-track-border: rgba(196, 181, 253, 0.24);
            --pill-active-bg: linear-gradient(145deg, rgba(167, 139, 250, 0.20), rgba(124, 58, 237, 0.08));
            --pill-active-border: rgba(167, 139, 250, 0.62);
            --pill-rest-shadow:
                0 6px 16px rgba(10, 5, 28, 0.32),
                inset 0 1.5px 1px rgba(196, 181, 253, 0.32),
                inset 0 -1px 1px rgba(124, 58, 237, 0.24);
            --pill-caustic-shadow:
                inset 0 1.5px 1.5px rgba(196, 181, 253, 0.56),
                inset 0 -1.5px 2px rgba(139, 92, 246, 0.36),
                inset 2px 0 4px rgba(167, 139, 250, 0.26),
                inset -2px 0 4px rgba(124, 58, 237, 0.30),
                0 10px 24px -6px rgba(10, 5, 28, 0.48);
            --pill-rim-gradient: conic-gradient(
                from var(--lg-rim-angle, 135deg) at 50% 50%,
                rgba(196, 181, 253, 0.72) 0deg,
                rgba(167, 139, 250, 0.42) 70deg,
                rgba(139, 92, 246, 0.14) 155deg,
                rgba(167, 139, 250, 0.46) 235deg,
                rgba(196, 181, 253, 0.68) 310deg,
                rgba(196, 181, 253, 0.72) 360deg
            );
            --pill-blob-bg: radial-gradient(circle at 30% 25%, rgba(196, 181, 253, 0.30), rgba(139, 92, 246, 0.20) 56%, transparent 86%);
            --pill-cover-bg: linear-gradient(145deg, rgba(167, 139, 250, 0.16), rgba(124, 58, 237, 0.02));
            --btn-main-bg: linear-gradient(135deg, #9333ea 0%, #ec4899 100%);
            --btn-main-text: #ffffff;
            --btn-main-border: rgba(255, 255, 255, 0.28);
            --btn-edit-bg: rgba(167, 139, 250, 0.18);
            --btn-edit-border: rgba(196, 181, 253, 0.34);
            --btn-edit-text: #f3eeff;
            --btn-danger-bg: rgba(239, 68, 68, 0.18);
            --btn-danger-border: rgba(248, 113, 113, 0.38);
            --btn-danger-text: #fecaca;
            --chip-bg: rgba(24, 14, 48, 0.78);
            --chip-text: #f3eeff;
            --chip-border: rgba(221, 214, 254, 0.32);
            --progress-track: rgba(255, 255, 255, 0.14);
            --progress-fill: linear-gradient(90deg, #a855f7, #ec4899);
            --detail-fade: #160e2c;
            --bnav-bg: linear-gradient(145deg, rgba(30, 18, 58, 0.84), rgba(16, 10, 34, 0.78));
            --bnav-layer: var(--control-layer);
            --bnav-text: rgba(221, 214, 254, 0.72);
            --bnav-active: #ffffff;
            --switch-bg: rgba(255, 255, 255, 0.11);
            --switch-border: rgba(196, 181, 253, 0.28);
            --switch-thumb: linear-gradient(145deg, #ffffff, #ddd6fe);
        }

        /* 2) MODE LIGHT — Crisp Pearl Alabaster & High-Contrast Dark Slate */
        body.theme-light {
            --bg-page: #eef2f8;
            --bg-aura:
                radial-gradient(circle 520px at 14% 14%, rgba(148, 163, 184, 0.20) 0%, transparent 70%),
                radial-gradient(circle 480px at 86% 20%, rgba(99, 102, 241, 0.13) 0%, transparent 70%),
                radial-gradient(circle 520px at 50% 90%, rgba(56, 189, 248, 0.13) 0%, transparent 70%);
            --loader-bg: rgba(238, 242, 248, 0.96);
            --nav-bg: linear-gradient(145deg, rgba(255, 255, 255, 0.88), rgba(241, 245, 252, 0.78));
            --nav-solid: #ffffff;
            --surface-glass: linear-gradient(145deg, rgba(255, 255, 255, 0.88), rgba(244, 247, 253, 0.74));
            --surface-panel: linear-gradient(155deg, rgba(255, 255, 255, 0.88), rgba(242, 246, 253, 0.74));
            --surface-card: linear-gradient(155deg, rgba(255, 255, 255, 0.92), rgba(244, 247, 253, 0.80));
            --surface-solid: #ffffff;
            --modal-bg: linear-gradient(155deg, rgba(255, 255, 255, 0.90), rgba(248, 250, 252, 0.86));
            --modal-solid: #ffffff;
            --modal-overlay: rgba(15, 23, 42, 0.38);
            --sticky-bg: rgba(255, 255, 255, 0.98);
            --dropdown-bg: rgba(255, 255, 255, 0.98);
            --dropdown-hover: rgba(15, 23, 42, 0.06);
            --border-glass: rgba(15, 23, 42, 0.11);
            --border-subtle: rgba(15, 23, 42, 0.08);
            --shadow-glass: 0 16px 40px rgba(15, 23, 42, 0.08), inset 0 1.5px 0.5px #ffffff;
            --shadow-card: 0 12px 28px rgba(15, 23, 42, 0.07), inset 0 1.5px 0.5px #ffffff;
            --text-main: #0f172a;
            --text-muted: #475569;
            --text-soft: #64748b;
            --input-bg: rgba(255, 255, 255, 0.92);
            --input-border: rgba(15, 23, 42, 0.14);
            --placeholder: #64748b;
            --control-bg: rgba(255, 255, 255, 0.86);
            --control-layer: linear-gradient(145deg, rgba(255, 255, 255, 0.94), rgba(248, 250, 252, 0.82));
            --control-layer-border: rgba(15, 23, 42, 0.12);
            --pill-track-bg: rgba(241, 245, 252, 0.84);
            --pill-track-border: rgba(15, 23, 42, 0.10);
            --pill-active-bg: linear-gradient(145deg, rgba(255, 255, 255, 0.52), rgba(241, 245, 252, 0.28));
            --pill-active-border: rgba(255, 255, 255, 0.98);
            --pill-rest-shadow:
                0 6px 16px rgba(15, 23, 42, 0.09),
                inset 0 1.5px 1px #ffffff,
                inset 0 -1px 1px rgba(148, 163, 184, 0.16);
            --pill-caustic-shadow:
                inset 0 1.5px 1.5px rgba(255, 255, 255, 0.98),
                inset 0 -1.5px 2px rgba(148, 163, 184, 0.28),
                inset 2px 0 4px rgba(255, 255, 255, 0.72),
                inset -2px 0 4px rgba(203, 213, 225, 0.34),
                0 10px 22px -6px rgba(15, 23, 42, 0.14);
            --pill-rim-gradient: conic-gradient(
                from var(--lg-rim-angle, 135deg) at 50% 50%,
                rgba(255, 255, 255, 1) 0deg,
                rgba(255, 255, 255, 0.75) 65deg,
                rgba(148, 163, 184, 0.26) 160deg,
                rgba(255, 255, 255, 0.65) 245deg,
                rgba(255, 255, 255, 0.98) 315deg,
                rgba(255, 255, 255, 1) 360deg
            );
            --pill-blob-bg: radial-gradient(circle at 30% 25%, rgba(255, 255, 255, 0.96), rgba(226, 232, 240, 0.42) 58%, transparent 88%);
            --pill-cover-bg: linear-gradient(145deg, rgba(255, 255, 255, 0.34), rgba(255, 255, 255, 0.05));
            --btn-main-bg: linear-gradient(180deg, #181c28 0%, #090b11 100%);
            --btn-main-text: #f8fafc;
            --btn-main-border: #090b11;
            --btn-edit-bg: rgba(15, 23, 42, 0.06);
            --btn-edit-border: rgba(15, 23, 42, 0.14);
            --btn-edit-text: #0f172a;
            --btn-danger-bg: rgba(220, 38, 38, 0.09);
            --btn-danger-border: rgba(220, 38, 38, 0.28);
            --btn-danger-text: #b91c1c;
            --chip-bg: rgba(255, 255, 255, 0.90);
            --chip-text: #0f172a;
            --chip-border: rgba(15, 23, 42, 0.14);
            --progress-track: rgba(15, 23, 42, 0.10);
            --progress-fill: linear-gradient(90deg, #0f172a, #475569);
            --detail-fade: #ffffff;
            --bnav-bg: linear-gradient(145deg, rgba(255, 255, 255, 0.90), rgba(241, 245, 252, 0.82));
            --bnav-layer: var(--control-layer);
            --bnav-text: #64748b;
            --bnav-active: #0f172a;
            --switch-bg: rgba(15, 23, 42, 0.07);
            --switch-border: rgba(15, 23, 42, 0.14);
            --switch-thumb: linear-gradient(145deg, #1e293b, #090b11);
        }

        /* 3) MODE DARK — Neutral Obsidian (#080a10) + Layered Charcoal Cards */
        body.theme-dark {
            --bg-page: #080a10;
            --bg-aura:
                radial-gradient(circle 520px at 14% 12%, rgba(148, 163, 184, 0.12) 0%, transparent 70%),
                radial-gradient(circle 480px at 86% 20%, rgba(99, 102, 241, 0.14) 0%, transparent 70%),
                radial-gradient(circle 520px at 50% 90%, rgba(56, 189, 248, 0.10) 0%, transparent 70%);
            --loader-bg: rgba(8, 10, 16, 0.96);
            --nav-bg: linear-gradient(145deg, rgba(20, 24, 36, 0.78), rgba(12, 15, 24, 0.66));
            --nav-solid: #121622;
            --surface-glass: linear-gradient(145deg, rgba(24, 28, 42, 0.78), rgba(14, 17, 26, 0.72));
            --surface-panel: linear-gradient(155deg, rgba(22, 26, 38, 0.76), rgba(14, 17, 26, 0.70));
            --surface-card: linear-gradient(155deg, rgba(26, 31, 46, 0.80), rgba(16, 19, 30, 0.76));
            --surface-solid: #121622;
            --modal-bg: linear-gradient(155deg, rgba(22, 26, 38, 0.94), rgba(12, 15, 24, 0.96));
            --modal-solid: #121622;
            --modal-overlay: rgba(4, 6, 12, 0.74);
            --sticky-bg: rgba(18, 22, 34, 0.97);
            --dropdown-bg: rgba(18, 22, 34, 0.98);
            --dropdown-hover: rgba(255, 255, 255, 0.10);
            --border-glass: rgba(255, 255, 255, 0.16);
            --border-subtle: rgba(255, 255, 255, 0.10);
            --shadow-glass: 0 20px 46px rgba(0, 0, 0, 0.48), inset 0 1.5px 0.5px rgba(255, 255, 255, 0.22);
            --shadow-card: 0 14px 32px rgba(0, 0, 0, 0.38), inset 0 1px 0.5px rgba(255, 255, 255, 0.18);
            --text-main: #f8fafc;
            --text-muted: #cbd5e1;
            --text-soft: #94a3b8;
            --input-bg: rgba(255, 255, 255, 0.06);
            --input-border: rgba(255, 255, 255, 0.16);
            --placeholder: rgba(148, 163, 184, 0.78);
            --control-bg: rgba(10, 12, 18, 0.78);
            --control-layer: linear-gradient(145deg, rgba(30, 35, 48, 0.68), rgba(8, 10, 16, 0.74));
            --control-layer-border: rgba(148, 163, 184, 0.22);
            --pill-track-bg: rgba(8, 10, 16, 0.82);
            --pill-track-border: rgba(148, 163, 184, 0.15);
            --pill-active-bg: linear-gradient(145deg, rgba(28, 32, 44, 0.52), rgba(6, 8, 14, 0.60));
            --pill-active-border: rgba(148, 163, 184, 0.38);
            --pill-rest-shadow:
                0 6px 16px rgba(0, 0, 0, 0.44),
                inset 0 1.5px 1px rgba(148, 163, 184, 0.18),
                inset 0 -1px 1px rgba(0, 0, 0, 0.36);
            --pill-caustic-shadow:
                inset 0 1.5px 1.5px rgba(148, 163, 184, 0.34),
                inset 0 -1.5px 2px rgba(71, 85, 105, 0.26),
                inset 2px 0 4px rgba(148, 163, 184, 0.18),
                inset -2px 0 4px rgba(0, 0, 0, 0.50),
                0 10px 24px -6px rgba(0, 0, 0, 0.64);
            --pill-rim-gradient: conic-gradient(
                from var(--lg-rim-angle, 135deg) at 50% 50%,
                rgba(148, 163, 184, 0.46) 0deg,
                rgba(100, 116, 139, 0.26) 70deg,
                rgba(15, 23, 42, 0.12) 160deg,
                rgba(100, 116, 139, 0.24) 240deg,
                rgba(148, 163, 184, 0.42) 315deg,
                rgba(148, 163, 184, 0.46) 360deg
            );
            --pill-blob-bg: radial-gradient(circle at 30% 25%, rgba(148, 163, 184, 0.18), rgba(30, 41, 59, 0.24) 56%, transparent 86%);
            --pill-cover-bg: linear-gradient(145deg, rgba(148, 163, 184, 0.10), rgba(0, 0, 0, 0.16));
            --btn-main-bg: linear-gradient(180deg, #ffffff 0%, #e2e8f0 100%);
            --btn-main-text: #090b11;
            --btn-main-border: #ffffff;
            --btn-edit-bg: rgba(255, 255, 255, 0.09);
            --btn-edit-border: rgba(255, 255, 255, 0.20);
            --btn-edit-text: #f1f5f9;
            --btn-danger-bg: rgba(239, 68, 68, 0.15);
            --btn-danger-border: rgba(239, 68, 68, 0.34);
            --btn-danger-text: #fca5a5;
            --chip-bg: rgba(12, 15, 24, 0.72);
            --chip-text: #f8fafc;
            --chip-border: rgba(255, 255, 255, 0.24);
            --progress-track: rgba(255, 255, 255, 0.12);
            --progress-fill: linear-gradient(90deg, #f8fafc, #94a3b8);
            --detail-fade: #121622;
            --bnav-bg: linear-gradient(145deg, rgba(18, 22, 34, 0.82), rgba(11, 14, 22, 0.72));
            --bnav-layer: var(--control-layer);
            --bnav-text: rgba(203, 213, 225, 0.68);
            --bnav-active: #ffffff;
            --switch-bg: rgba(255, 255, 255, 0.11);
            --switch-border: rgba(255, 255, 255, 0.22);
            --switch-thumb: linear-gradient(145deg, #ffffff, #cbd5e1);
        }

        /* === PAGE BASE & AURA === */
        body,
        body.theme-default,
        body.theme-light,
        body.theme-dark {
            background: var(--bg-page) !important;
            color: var(--text-main) !important;
        }

        body::before,
        body.theme-default::before,
        body.theme-light::before,
        body.theme-dark::before {
            background: var(--bg-aura) !important;
        }

        #app-init-loader {
            background: var(--loader-bg) !important;
        }

        #app-init-loader p {
            color: var(--text-muted) !important;
        }

        /* === FLOATING CAPSULE NAVBAR & THEME PANEL === */
        #navbar {
            position: sticky !important;
            top: 12px !important;
            z-index: 200 !important;
            width: min(1136px, calc(100% - 24px)) !important;
            margin: 12px auto 0 !important;
            border-radius: 999px !important;
            border: 1px solid var(--border-glass) !important;
            background: var(--nav-bg) !important;
            box-shadow: var(--shadow-glass) !important;
            backdrop-filter: blur(22px) saturate(175%) !important;
            -webkit-backdrop-filter: blur(22px) saturate(175%) !important;
        }

        #navbar>div {
            padding: 8px 14px !important;
        }

        #navbar-title,
        #navbar-title.shiny-text-vault {
            background: none !important;
            -webkit-text-fill-color: var(--text-main) !important;
            color: var(--text-main) !important;
            font-size: 1.08rem !important;
            font-weight: 800 !important;
            letter-spacing: -0.02em !important;
            animation: none !important;
            text-shadow: none !important;
        }

        .profile-nav-btn {
            width: 36px !important;
            height: 36px !important;
            border-radius: 999px !important;
            border: 1.5px solid var(--border-glass) !important;
        }

        .theme-settings-btn {
            border-radius: 999px !important;
            padding: 7px 14px !important;
            border: 1px solid var(--border-glass) !important;
            background: var(--control-bg) !important;
            color: var(--text-main) !important;
            box-shadow: var(--shadow-card) !important;
        }

        .theme-settings-panel {
            border-radius: 24px !important;
            border: 1px solid var(--border-glass) !important;
            background: var(--dropdown-bg) !important;
            box-shadow: var(--shadow-glass) !important;
            backdrop-filter: blur(22px) saturate(170%) !important;
            -webkit-backdrop-filter: blur(22px) saturate(170%) !important;
        }

        .theme-settings-title {
            color: var(--text-soft) !important;
        }

        .theme-option-btn {
            background: var(--input-bg) !important;
            border-color: var(--border-subtle) !important;
            color: var(--text-main) !important;
        }

        .theme-option-btn.active {
            background: var(--btn-main-bg) !important;
            color: var(--btn-main-text) !important;
            border-color: var(--btn-main-border) !important;
        }

        /* === 3-MODE LIQUID GLASS THEME SWITCH (DEFAULT / DARK / LIGHT) === */
        .lg-dash-switch {
            position: relative;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            align-items: center;
            width: 108px;
            height: 34px;
            padding: 3px;
            border-radius: 999px;
            border: 1px solid var(--switch-border);
            background: var(--switch-bg);
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(14px) saturate(160%);
            -webkit-backdrop-filter: blur(14px) saturate(160%);
            overflow: visible;
            flex-shrink: 0;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        .lg-dash-switch-thumb {
            position: absolute;
            top: 3px;
            bottom: 3px;
            left: 3px;
            width: calc((100% - 6px) / 3);
            border-radius: 999px;
            background: var(--switch-thumb);
            border: 1px solid rgba(255, 255, 255, 0.45);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.24);
            transition: left 0.26s var(--lg-spring), transform 0.24s var(--lg-spring), background 0.25s ease;
            will-change: left, transform;
            pointer-events: none;
            z-index: 1;
        }

        .lg-dash-switch[data-mode="default"] .lg-dash-switch-thumb {
            left: 3px;
        }

        .lg-dash-switch[data-mode="dark"] .lg-dash-switch-thumb {
            left: calc(33.333% + 1px);
        }

        .lg-dash-switch[data-mode="light"] .lg-dash-switch-thumb {
            left: calc(66.666% - 1px);
        }

        .lg-dash-switch-opt {
            position: relative;
            z-index: 2;
            border: none;
            outline: none;
            background: transparent;
            padding: 0;
            height: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            line-height: 1;
            cursor: pointer;
            border-radius: 999px;
            opacity: 0.65;
            transition: opacity 0.2s ease, transform 0.16s ease;
        }

        .lg-dash-switch-opt:focus-visible {
            box-shadow: inset 0 0 0 1.5px var(--text-muted);
        }

        .lg-dash-switch-opt.is-active {
            opacity: 1;
        }

        .lg-dash-switch-opt:active {
            transform: scale(0.92);
        }

        /* === BENTO BERANDA LAYOUT === */
        #app-main {
            padding-top: 1.4rem !important;
            padding-bottom: calc(108px + env(safe-area-inset-bottom)) !important;
        }

        .dash-bento-top {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
            gap: 16px;
            margin-bottom: 20px;
            align-items: stretch;
        }

        #page-dashboard .dashboard-hero-shell {
            position: relative;
            padding: 28px !important;
            margin-bottom: 0 !important;
            border-radius: 30px !important;
            border: 1px solid var(--border-glass) !important;
            background: var(--surface-glass) !important;
            box-shadow: var(--shadow-glass) !important;
            backdrop-filter: blur(22px) saturate(165%) !important;
            -webkit-backdrop-filter: blur(22px) saturate(165%) !important;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 20px;
        }

        .dash-hero-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .dash-kicker-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
            background: var(--input-bg);
            color: var(--text-muted);
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .dash-kicker-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: var(--text-main);
        }

        #page-dashboard #dashboard-user-name {
            font-size: clamp(2rem, 3.4vw, 2.75rem) !important;
            font-weight: 800 !important;
            letter-spacing: -0.03em !important;
            color: var(--text-main) !important;
            line-height: 1.06 !important;
            margin-bottom: 6px !important;
        }

        .dash-hero-sub {
            color: var(--text-muted) !important;
            font-size: 0.88rem !important;
            line-height: 1.5 !important;
            max-width: 44ch;
        }

        .dash-quick-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            width: 100%;
        }

        .dash-quick-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 18px;
            border-radius: 999px;
            border: 1px solid var(--btn-edit-border);
            background: var(--btn-edit-bg);
            color: var(--btn-edit-text);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: transform 0.22s var(--lg-spring), background 0.2s ease;
        }

        .dash-quick-btn-solid {
            background: var(--btn-main-bg);
            color: var(--btn-main-text);
            border-color: var(--btn-main-border);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.20);
        }

        .dash-quick-btn:hover {
            transform: translateY(-2px);
        }

        .dash-quick-btn:active {
            transform: scale(0.97);
        }

        /* === 2x2 STATS GRID === */
        #page-dashboard #stats-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 12px !important;
            margin-bottom: 0 !important;
        }

        #page-dashboard #stats-grid .star-movement-top,
        #page-dashboard #stats-grid .star-movement-bottom {
            opacity: 0 !important;
            pointer-events: none !important;
        }

        #page-dashboard #stats-grid .star-border-container {
            padding: 0 !important;
            border-radius: 26px !important;
            border: 1px solid var(--border-glass) !important;
            background: var(--surface-card) !important;
            box-shadow: var(--shadow-card) !important;
            backdrop-filter: blur(20px) saturate(160%) !important;
            -webkit-backdrop-filter: blur(20px) saturate(160%) !important;
            transition: transform 0.24s var(--lg-smooth) !important;
        }

        #page-dashboard #stats-grid .star-border-container:hover {
            transform: translate3d(0, -3px, 0);
        }

        #page-dashboard #stats-grid .stat-card-inner {
            background: transparent !important;
            padding: 20px !important;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: left !important;
            gap: 10px;
        }

        .stat-card-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .stat-label {
            font-size: 0.68rem !important;
            font-weight: 800 !important;
            letter-spacing: 0.12em !important;
            text-transform: uppercase !important;
            color: var(--text-soft) !important;
            margin: 0 !important;
        }

        .stat-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
        }

        .stat-dot-slate {
            background: #a78bfa;
        }

        body.theme-light .stat-dot-slate {
            background: #475569;
        }

        body.theme-dark .stat-dot-slate {
            background: #e2e8f0;
        }

        .stat-dot-emerald {
            background: #22c55e;
        }

        .stat-dot-sky {
            background: #0ea5e9;
        }

        .stat-dot-rose {
            background: #ec4899;
        }

        .stat-dot-amber {
            background: #f59e0b;
        }

        .stat-dot-violet {
            background: #8b5cf6;
        }

        #page-dashboard #stat-total,
        #page-dashboard #stat-completed,
        #page-dashboard #stat-watching,
        #page-dashboard #stat-waifus,
        #page-dashboard #stat-episodes {
            font-family: 'Inter', sans-serif !important;
            font-variant-numeric: tabular-nums;
            font-size: clamp(1.85rem, 2.6vw, 2.35rem) !important;
            font-weight: 800 !important;
            letter-spacing: -0.03em !important;
            color: var(--text-main) !important;
            line-height: 1 !important;
        }

        #page-dashboard #stat-top-genre {
            font-family: 'Nunito', sans-serif !important;
            font-size: clamp(1.15rem, 1.8vw, 1.48rem) !important;
            font-weight: 800 !important;
            letter-spacing: -0.02em !important;
            color: var(--text-main) !important;
            line-height: 1.2 !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .stats-bar-track {
            width: 100%;
            height: 8px;
            border-radius: 999px;
            background: var(--progress-track);
            overflow: hidden;
        }

        .stats-bar-fill {
            height: 100%;
            border-radius: 999px;
            background: var(--progress-fill);
            transition: width 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .stats-bar-row {
            padding: 8px 10px;
            border-radius: 14px;
            border: 1px solid var(--border-subtle);
            background: var(--input-bg);
            cursor: pointer;
            transition: transform 0.16s var(--lg-spring), border-color 0.2s ease, background 0.2s ease;
        }

        .stats-bar-row:hover {
            border-color: var(--control-layer-border);
            transform: translateY(-1px);
        }

        .stats-ratio-card {
            padding: 12px 14px;
            border-radius: 16px;
            border: 1px solid var(--border-subtle);
            background: var(--input-bg);
        }

        /* === DUAL BENTO & RECENT SHOWCASE === */
        .dash-bento-dual {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        #page-dashboard .dashboard-panel {
            padding: 22px !important;
            border-radius: 30px !important;
            border: 1px solid var(--border-glass) !important;
            background: var(--surface-panel) !important;
            box-shadow: var(--shadow-glass) !important;
            backdrop-filter: blur(22px) saturate(165%) !important;
            -webkit-backdrop-filter: blur(22px) saturate(165%) !important;
        }

        .dash-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }

        .dash-section-title-group {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .dash-section-eyebrow {
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--text-soft);
        }

        #page-dashboard .dashboard-panel h3 {
            font-family: 'Nunito', sans-serif !important;
            font-size: 1.12rem !important;
            font-weight: 800 !important;
            letter-spacing: -0.015em !important;
            text-transform: none !important;
            color: var(--text-main) !important;
            margin: 0 !important;
        }

        #page-dashboard .dashboard-see-all {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 14px !important;
            border-radius: 999px !important;
            border: 1px solid var(--btn-edit-border) !important;
            background: var(--btn-edit-bg) !important;
            color: var(--btn-edit-text) !important;
            font-size: 0.74rem !important;
            font-weight: 700 !important;
            transition: transform 0.2s var(--lg-spring), background 0.2s ease !important;
        }

        #page-dashboard .dashboard-see-all:hover {
            transform: translateY(-1px);
        }

        /* === GLASS CARDS & POSTER CARDS === */
        .glass,
        .glass-card {
            border-radius: 24px !important;
            border: 1px solid var(--border-glass) !important;
            background: var(--surface-card) !important;
            box-shadow: var(--shadow-card) !important;
            color: var(--text-main) !important;
            backdrop-filter: blur(18px) saturate(160%) !important;
            -webkit-backdrop-filter: blur(18px) saturate(160%) !important;
        }

        .lg-poster-card {
            padding: 8px !important;
            display: flex;
            flex-direction: column;
            transition: transform 0.26s var(--lg-smooth) !important;
        }

        .lg-poster-card:hover {
            transform: translate3d(0, -4px, 0);
        }

        .lg-poster-media {
            position: relative;
            width: 100%;
            aspect-ratio: 3 / 4;
            border-radius: 18px;
            overflow: hidden;
            background: rgba(15, 23, 42, 0.22);
        }

        .lg-poster-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8, 10, 16, 0.04) 48%, rgba(8, 10, 16, 0.65) 100%);
            pointer-events: none;
        }

        .lg-glass-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--chip-bg) !important;
            border: 1px solid var(--chip-border) !important;
            color: var(--chip-text) !important;
            font-size: 0.62rem !important;
            font-weight: 800 !important;
            letter-spacing: 0.07em !important;
            text-transform: uppercase;
            backdrop-filter: blur(12px) saturate(150%);
            -webkit-backdrop-filter: blur(12px) saturate(150%);
        }

        .lg-index-chip {
            padding: 3px 8px;
            font-size: 0.6rem !important;
            letter-spacing: 0.04em !important;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
        }

        .lg-fav-orb {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--chip-bg);
            border: 1px solid var(--chip-border);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            font-size: 13px;
            transition: transform 0.2s var(--lg-spring);
        }

        .lg-fav-orb:active {
            transform: scale(0.9);
        }

        .lg-waifu-avatar {
            position: absolute;
            bottom: 10px;
            left: 10px;
            width: 42px;
            height: 42px;
            border-radius: 999px;
            border: 1.5px solid rgba(255, 255, 255, 0.80);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.36);
            overflow: hidden;
            background: var(--surface-solid);
        }

        .lg-poster-body {
            padding: 10px 6px 4px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }

        .lg-poster-title {
            font-size: 0.88rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: var(--text-main) !important;
            line-height: 1.25;
        }

        .lg-poster-sub {
            font-size: 0.72rem;
            font-weight: 500;
            color: var(--text-soft) !important;
        }

        .lg-card-actions {
            display: flex;
            gap: 6px;
            margin-top: auto;
            padding-top: 4px;
        }

        @media (hover: hover) and (pointer: fine) {
            .lg-card-actions {
                opacity: 0;
                transform: translateY(3px);
                transition: opacity 0.22s ease, transform 0.22s ease;
            }

            .lg-poster-card:hover .lg-card-actions,
            .waifu-card-list:hover .lg-card-actions {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* === COLLECTION PAGES, CONTROLS, DROPDOWNS & PAGINATION === */
        #page-anime .page-hero-shell h2,
        #page-waifu .page-hero-shell h2 {
            color: var(--text-main) !important;
            letter-spacing: -0.025em !important;
        }

        #page-anime .page-hero-shell p,
        #page-waifu .page-hero-shell p {
            color: var(--text-soft) !important;
        }

        #anime-sub-controls,
        #waifu-sub-controls,
        .view-toggle-container,
        .pagination-toolbar {
            background: var(--control-bg) !important;
            border-color: var(--border-glass) !important;
            color: var(--text-main) !important;
        }

        .modern-switcher,
        .modern-filter-switcher {
            border-radius: 999px !important;
            border: 1px solid var(--border-glass) !important;
            background: var(--control-bg) !important;
            overflow: hidden !important;
        }

        .modern-switcher,
        .lg-dash-switch,
        .bottom-nav-switcher,
        .bottom-nav-bar,
        #anime-sub-controls,
        #waifu-sub-controls {
            overflow: visible !important;
        }

        @media (min-width: 640px) {
            #switcher-anime-status {
                overflow: visible !important;
            }
        }

        /* === iOS 26 LIQUID BUBBLE TOGGLE EFFECT (Buttery Smooth Slide + Pop-Out Droplet Lens) === */
        :root {
            --lg-slide-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --lg-bubble-press-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --lg-bubble-release-ease: cubic-bezier(0.22, 1.15, 0.36, 1);
        }

        .modern-switcher label,
        .modern-filter-switcher label,
        .bottom-nav-switcher label,
        .lg-dash-switch-opt {
            position: relative;
            z-index: 20 !important;
        }

        .modern-switcher label,
        .modern-filter-switcher label,
        .lg-dash-switch-opt {
            transition: color 0.26s ease, transform 0.22s var(--lg-slide-ease);
        }

        .modern-switcher label:active,
        .modern-filter-switcher label:active,
        .lg-dash-switch-opt:active {
            transform: scale(0.95);
        }

        .modern-switcher .layer,
        .modern-filter-switcher .layer,
        .lg-dash-switch-thumb {
            isolation: isolate;
            z-index: 5;
            scale: 1 1;
            transform: translateZ(0);
            transform-origin: center center;
            transition:
                left 0.36s var(--lg-slide-ease),
                width 0.36s var(--lg-slide-ease),
                scale 0.44s cubic-bezier(0.26, 1.34, 0.42, 1),
                background 0.26s ease,
                border-color 0.26s ease,
                box-shadow 0.26s ease !important;
        }

        .bottom-nav-switcher .bnav-layer {
            isolation: isolate;
            z-index: 5;
            scale: 1 1;
            transform-origin: center center;
            transition:
                left 0.46s var(--lg-slide-ease),
                width 0.46s var(--lg-slide-ease),
                scale 0.56s cubic-bezier(0.26, 1.34, 0.42, 1),
                background 0.28s ease,
                border-color 0.28s ease,
                box-shadow 0.28s ease !important;
        }

        .modern-switcher.is-bubble-active .layer,
        .modern-filter-switcher.is-bubble-active .layer,
        .lg-dash-switch.is-bubble-active .lg-dash-switch-thumb {
            transition:
                left 0.36s var(--lg-slide-ease),
                width 0.36s var(--lg-slide-ease),
                scale 0.44s cubic-bezier(0.26, 1.34, 0.42, 1),
                background 0.24s ease,
                border-color 0.24s ease,
                box-shadow 0.24s ease !important;
        }

        .modern-switcher.lg-drag-snap .layer,
        .lg-dash-switch.lg-drag-snap .lg-dash-switch-thumb,
        .bottom-nav-switcher.lg-drag-snap .bnav-layer {
            animation: none !important;
        }

        .lg-dash-switch-thumb {
            background: var(--control-layer) !important;
            border: 1px solid var(--control-layer-border) !important;
        }

        .lg-draggable-switcher.is-dragging .layer,
        .lg-draggable-switcher.is-dragging .lg-dash-switch-thumb,
        .bottom-nav-switcher.is-dragging .bnav-layer {
            animation: none !important;
            transition:
                scale 0.32s var(--lg-slide-ease),
                background 0.24s ease,
                border-color 0.24s ease,
                box-shadow 0.24s ease !important;
        }

        .lg-bubble-shadow,
        .lg-bubble-liquids,
        .lg-bubble-cover,
        .lg-bubble-rim {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
        }

        .lg-bubble-rim {
            inset: -1px;
            padding: 1.5px;
            z-index: 6;
            background: var(--pill-rim-gradient);
            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0.66;
            transition: opacity 0.24s ease;
        }

        .modern-switcher:hover .lg-bubble-rim,
        .modern-filter-switcher:hover .lg-bubble-rim,
        .lg-dash-switch:hover .lg-bubble-rim,
        .bottom-nav-switcher:hover .lg-bubble-rim,
        .lg-theme-switch:hover .lg-bubble-rim,
        .auth-tab-row:hover .lg-bubble-rim,
        .is-bubble-active .lg-bubble-rim,
        .is-dragging .lg-bubble-rim,
        .press-bounce .lg-bubble-rim,
        .hit-edge-left .lg-bubble-rim,
        .hit-edge-right .lg-bubble-rim {
            opacity: 1;
        }

        .lg-bubble-shadow {
            opacity: 0;
            z-index: 4;
            box-shadow: var(--pill-caustic-shadow);
            transition: opacity 0.26s ease-out;
        }

        .lg-bubble-liquids {
            overflow: hidden;
            z-index: 2;
            filter: none;
            opacity: 0.65;
        }

        .is-bubble-active .lg-bubble-liquids,
        .is-dragging .lg-bubble-liquids {
            filter: url(#goo);
            opacity: 0.85;
        }

        .lg-bubble-goo-blob {
            position: absolute;
            inset: -2px;
            border-radius: inherit;
            background: var(--pill-blob-bg);
            opacity: 0.9;
            transition: opacity 0.24s ease;
        }

        .lg-bubble-cover {
            z-index: 3;
            background: var(--pill-cover-bg, linear-gradient(145deg, rgba(167, 139, 250, 0.16), rgba(124, 58, 237, 0.02)));
            border-radius: inherit;
            opacity: 0.85;
            transition: opacity 0.24s ease-out;
        }

        /* Bubble lens expands BEYOND the pill track borders with theme-matched clear water refraction */
        .modern-switcher.is-bubble-active .layer,
        .modern-switcher.is-dragging .layer,
        .lg-dash-switch.is-bubble-active .lg-dash-switch-thumb,
        .lg-dash-switch.is-dragging .lg-dash-switch-thumb {
            scale: calc(1.18 + (var(--lg-delta, 0) * 0.018)) calc(1.36 - (var(--lg-delta, 0) * 0.012)) !important;
            background: var(--pill-active-bg) !important;
            border-color: var(--pill-active-border) !important;
            box-shadow: var(--pill-caustic-shadow) !important;
        }

        .bottom-nav-switcher.is-bubble-active .bnav-layer,
        .bottom-nav-switcher.is-dragging .bnav-layer {
            scale: calc(1.18 + (var(--lg-delta, 0) * 0.018)) calc(1.36 - (var(--lg-delta, 0) * 0.012)) !important;
            background: var(--pill-active-bg) !important;
            border-color: var(--pill-active-border) !important;
            box-shadow: var(--pill-caustic-shadow) !important;
        }

        .modern-filter-switcher.is-bubble-active .layer,
        .modern-filter-switcher.is-dragging .layer {
            scale: calc(1.14 + (var(--lg-delta, 0) * 0.015)) 1.32 !important;
            background: var(--pill-active-bg) !important;
            border-color: var(--pill-active-border) !important;
            box-shadow: var(--pill-caustic-shadow) !important;
        }

        @media (hover: hover) and (pointer: fine) {
            .modern-switcher.is-bubble-active .layer,
            .modern-switcher.is-dragging .layer,
            .lg-dash-switch.is-bubble-active .lg-dash-switch-thumb,
            .lg-dash-switch.is-dragging .lg-dash-switch-thumb,
            .bottom-nav-switcher.is-bubble-active .bnav-layer,
            .bottom-nav-switcher.is-dragging .bnav-layer,
            .modern-filter-switcher.is-bubble-active .layer,
            .modern-filter-switcher.is-dragging .layer {
                backdrop-filter: blur(2.5px) saturate(135%) brightness(1.06);
                -webkit-backdrop-filter: blur(2.5px) saturate(135%) brightness(1.06);
            }
        }

        @media (max-width: 639px) {
            .modern-filter-switcher.is-bubble-active .layer {
                scale: 1.06 1.12 !important;
            }
        }

        .is-bubble-active .lg-bubble-shadow,
        .is-dragging .lg-bubble-shadow {
            opacity: 1;
        }

        .is-bubble-active .lg-bubble-cover,
        .is-dragging .lg-bubble-cover {
            opacity: 0.14;
        }

        body.reduce-motion .lg-bubble-liquids,
        body.reduce-motion .lg-bubble-rim {
            filter: none !important;
            display: none !important;
        }

        body.reduce-motion .modern-switcher .layer,
        body.reduce-motion .modern-filter-switcher .layer,
        body.reduce-motion .bottom-nav-switcher .bnav-layer,
        body.reduce-motion .lg-dash-switch-thumb {
            transition: left 0.12s linear, width 0.12s linear !important;
            scale: 1 1 !important;
            transform: none !important;
        }

        body.reduce-motion .is-bubble-active .lg-bubble-shadow,
        body.reduce-motion .is-bubble-active .lg-bubble-cover {
            opacity: 0 !important;
        }

        .modern-switcher,
        .modern-filter-switcher,
        .lg-dash-switch {
            background: var(--pill-track-bg, var(--control-bg)) !important;
            border-color: var(--pill-track-border, var(--border-glass)) !important;
        }

        .modern-switcher label,
        .modern-filter-switcher label,
        .modern-switcher .text,
        .modern-filter-switcher .text {
            color: var(--text-soft) !important;
        }

        .modern-switcher label:has(input:checked),
        .modern-filter-switcher label:has(input:checked),
        .modern-switcher label:has(input:checked) .text,
        .modern-filter-switcher label:has(input:checked) .text {
            color: var(--text-main) !important;
        }

        .modern-switcher .layer,
        .modern-filter-switcher .layer {
            background: var(--control-layer) !important;
            border: 1px solid var(--control-layer-border) !important;
        }

        .custom-dropdown-menu::before {
            background-color: var(--dropdown-bg) !important;
            border-color: var(--border-glass) !important;
        }

        .dropdown-item {
            color: var(--text-main) !important;
        }

        .dropdown-item:hover,
        .dropdown-item.active {
            background: var(--dropdown-hover) !important;
            color: var(--text-main) !important;
        }

        .pagination-btn {
            background: var(--btn-edit-bg) !important;
            border-color: var(--btn-edit-border) !important;
            color: var(--text-main) !important;
        }

        .pagination-btn.active {
            background: var(--btn-main-bg) !important;
            color: var(--btn-main-text) !important;
            border-color: var(--btn-main-border) !important;
        }

        /* === BUTTONS, INPUTS, PROGRESS & SLIDERS === */
        .btn-primary,
        .btn-glass-primary {
            background: var(--btn-main-bg) !important;
            color: var(--btn-main-text) !important;
            border: 1px solid var(--btn-main-border) !important;
            border-radius: 999px !important;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        .btn-edit {
            border-radius: 999px !important;
            background: var(--btn-edit-bg) !important;
            border: 1px solid var(--btn-edit-border) !important;
            color: var(--btn-edit-text) !important;
        }

        .btn-danger {
            border-radius: 999px !important;
            background: var(--btn-danger-bg) !important;
            border: 1px solid var(--btn-danger-border) !important;
            color: var(--btn-danger-text) !important;
        }

        .label {
            color: var(--text-muted) !important;
        }

        .glass-input {
            border-radius: 14px !important;
            border: 1px solid var(--input-border) !important;
            background: var(--input-bg) !important;
            color: var(--text-main) !important;
        }

        .glass-input::placeholder {
            color: var(--placeholder) !important;
        }

        select.glass-input option {
            background: var(--modal-solid) !important;
            color: var(--text-main) !important;
        }

        .progress-bar {
            height: 6px !important;
            border-radius: 999px !important;
            background: var(--progress-track) !important;
            border: none !important;
            overflow: hidden;
        }

        .progress-fill {
            border-radius: 999px !important;
            background: var(--progress-fill) !important;
            box-shadow: none !important;
        }

        /* === MODALS, STICKY HEADERS & TOASTS (ALL 3 THEMES) === */
        .modal-overlay {
            background: var(--modal-overlay) !important;
        }

        .modal-box,
        #anime-modal .modal-box,
        #waifu-modal .modal-box,
        #detail-modal-anime .modal-box,
        #detail-modal-waifu .modal-box,
        #modal-detail .modal-box,
        #favorites-list-modal .modal-box,
        #crop-modal .modal-box,
        #confirm-modal .modal-box,
        #profile-settings-modal .modal-box,
        #profile-crop-modal .modal-box {
            background: var(--modal-bg) !important;
            border-color: var(--border-glass) !important;
            color: var(--text-main) !important;
            box-shadow: var(--shadow-glass) !important;
        }

        #detail-modal-anime .bg-gradient-to-t,
        #detail-modal-waifu .bg-gradient-to-t {
            background-image: linear-gradient(to top, var(--detail-fade), transparent, transparent) !important;
        }

        .sticky-header-fix {
            background-color: var(--sticky-bg) !important;
            border-bottom-color: var(--border-subtle) !important;
            color: var(--text-main) !important;
        }

        .toast-item {
            background: var(--dropdown-bg) !important;
            border-color: var(--border-glass) !important;
            color: var(--text-main) !important;
        }

        /* Global light-mode overrides for hardcoded Tailwind text classes inside modals & cards */
        body.theme-light .modal-box h1,
        body.theme-light .modal-box h2,
        body.theme-light .modal-box h3,
        body.theme-light .modal-box h4,
        body.theme-light .modal-box .text-white,
        body.theme-light .modal-box .text-purple-200,
        body.theme-light .modal-box .text-purple-300,
        body.theme-light #fav-modal-content .fav-card-title,
        body.theme-light .glass-card .text-white,
        body.theme-light .glass-card .text-purple-200 {
            color: var(--text-main) !important;
        }

        body.theme-light .modal-box p,
        body.theme-light .modal-box .text-gray-300,
        body.theme-light .modal-box .text-gray-400,
        body.theme-light .modal-box .text-gray-500,
        body.theme-light .modal-box .text-purple-400,
        body.theme-light .modal-box .text-pink-300,
        body.theme-light .glass-card .text-gray-400,
        body.theme-light .glass-card .text-purple-300\/70 {
            color: var(--text-muted) !important;
        }

        body.theme-dark .modal-box .text-purple-200,
        body.theme-dark .modal-box .text-purple-300,
        body.theme-dark #fav-modal-content .fav-card-title {
            color: var(--text-main) !important;
        }

        body.theme-dark .modal-box .text-purple-400,
        body.theme-dark .modal-box .text-gray-400 {
            color: var(--text-soft) !important;
        }

        /* === FLOATING BOTTOM NAVIGATION === */
        .bottom-nav-switcher {
            background: var(--bnav-bg) !important;
            border: 1px solid var(--border-glass) !important;
            box-shadow: var(--shadow-glass) !important;
            backdrop-filter: blur(22px) saturate(175%) !important;
            -webkit-backdrop-filter: blur(22px) saturate(175%) !important;
        }

        .bottom-nav-switcher label {
            color: var(--bnav-text) !important;
        }

        .bottom-nav-switcher label:has(input:checked) {
            color: var(--bnav-active) !important;
        }

        .bottom-nav-switcher .bnav-layer {
            background: var(--bnav-layer) !important;
            border: 1px solid var(--control-layer-border) !important;
        }

        /* === MOBILE (HP) RESPONSIVE SYNC === */
        @media (max-width: 960px) {

            .dash-bento-top,
            .dash-bento-dual {
                grid-template-columns: 1fr !important;
            }
        }

        @media (max-width: 768px) {
            #navbar {
                top: 8px !important;
                width: calc(100% - 20px) !important;
                margin: 8px auto 0 !important;
                backdrop-filter: blur(16px) saturate(155%) !important;
                -webkit-backdrop-filter: blur(16px) saturate(155%) !important;
            }

            #navbar>div {
                padding: 7px 10px !important;
            }

            #navbar-brand-row {
                justify-content: space-between !important;
            }

            #navbar-title,
            #navbar-title.shiny-text-vault {
                font-size: 0.96rem !important;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            #app-main {
                padding-top: 1rem !important;
                padding-bottom: calc(104px + env(safe-area-inset-bottom)) !important;
            }

            #page-dashboard .dashboard-hero-shell {
                padding: 20px !important;
                border-radius: 24px !important;
                gap: 16px;
            }

            .dash-quick-actions {
                width: 100%;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .dash-quick-btn {
                padding: 10px 12px;
                font-size: 0.74rem;
            }

            #page-dashboard #stats-grid {
                gap: 10px !important;
            }

            #page-dashboard #stats-grid .star-border-container {
                border-radius: 22px !important;
            }

            #page-dashboard #stats-grid .stat-card-inner {
                padding: 16px !important;
            }

            #page-dashboard .dashboard-panel {
                padding: 16px !important;
                border-radius: 24px !important;
            }

            .glass-card {
                border-radius: 20px !important;
            }

            .lg-poster-card {
                padding: 6px !important;
            }

            .lg-poster-media {
                border-radius: 14px;
            }

            .lg-poster-title {
                font-size: 0.8rem;
            }

            .lg-card-actions button {
                padding-top: 5px !important;
                padding-bottom: 5px !important;
            }
        }

        /* === LIGHTWEIGHT MODE (body.reduce-motion) — SYNCHRONIZED ACROSS ALL 3 THEMES === */
        body.reduce-motion #navbar {
            background: var(--nav-solid) !important;
        }

        body.reduce-motion .glass,
        body.reduce-motion .glass-card,
        body.reduce-motion #page-dashboard .dashboard-hero-shell,
        body.reduce-motion #page-dashboard #stats-grid .star-border-container,
        body.reduce-motion #page-dashboard .dashboard-panel,
        body.reduce-motion #fav-modal-content .glass-card {
            background: var(--surface-solid) !important;
            border-color: var(--border-glass) !important;
            color: var(--text-main) !important;
        }

        body.reduce-motion .stat-card-inner {
            background: transparent !important;
            box-shadow: none !important;
        }

        body.reduce-motion .modal-overlay {
            background: var(--modal-overlay) !important;
        }

        body.reduce-motion .modal-box,
        body.reduce-motion #anime-modal .modal-box,
        body.reduce-motion #waifu-modal .modal-box,
        body.reduce-motion #detail-modal-anime .modal-box,
        body.reduce-motion #detail-modal-waifu .modal-box,
        body.reduce-motion #modal-detail .modal-box,
        body.reduce-motion #profile-settings-modal .modal-box,
        body.reduce-motion #profile-crop-modal .modal-box,
        body.reduce-motion #favorites-list-modal .modal-box,
        body.reduce-motion #confirm-modal .modal-box,
        body.reduce-motion #crop-modal .modal-box {
            background: var(--modal-solid) !important;
            border-color: var(--border-glass) !important;
            color: var(--text-main) !important;
        }

        body.reduce-motion .sticky-header-fix {
            background-color: var(--sticky-bg) !important;
        }

        body.reduce-motion .toast-item,
        body.reduce-motion .theme-settings-panel,
        body.reduce-motion .custom-dropdown-menu::before {
            background: var(--dropdown-bg) !important;
        }

        body.reduce-motion .view-toggle-container,
        body.reduce-motion #anime-sub-controls,
        body.reduce-motion #waifu-sub-controls,
        body.reduce-motion .pagination-toolbar {
            background: var(--surface-solid) !important;
        }

        body.reduce-motion .bottom-nav-switcher {
            background: var(--nav-solid) !important;
        }

        body.reduce-motion .btn-glass-primary {
            background: var(--btn-main-bg) !important;
            color: var(--btn-main-text) !important;
        }

        body.reduce-motion .theme-settings-btn {
            background: var(--surface-solid) !important;
            color: var(--text-main) !important;
        }

        /* === LIGHT MODE: FROSTED WHITE GLASS UNTUK MODAL TAMBAH/EDIT ANIME & WAIFU === */
        body.theme-light #anime-modal .modal-box,
        body.theme-light #waifu-modal .modal-box {
            background: linear-gradient(155deg, rgba(255, 255, 255, 0.88), rgba(248, 250, 252, 0.84)) !important;
            backdrop-filter: blur(22px) saturate(160%) !important;
            -webkit-backdrop-filter: blur(22px) saturate(160%) !important;
            border-color: rgba(15, 23, 42, 0.12) !important;
            color: #0f172a !important;
        }

        body.theme-light #anime-modal-title,
        body.theme-light #waifu-modal-title,
        body.theme-light #anime-modal .label,
        body.theme-light #waifu-modal .label,
        body.theme-light #waifu-modal label[for="waifu-is-fav"] {
            color: #0f172a !important;
        }

        body.theme-light #anime-modal .mb-5[style],
        body.theme-light #waifu-modal .mb-5[style] {
            background: rgba(255, 255, 255, 0.72) !important;
            border: 1px solid rgba(15, 23, 42, 0.12) !important;
        }

        body.theme-light #anime-modal p,
        body.theme-light #waifu-modal p,
        body.theme-light #anime-modal .text-gray-500,
        body.theme-light #anime-modal .text-gray-400,
        body.theme-light #waifu-modal .text-gray-400,
        body.theme-light #anime-modal .text-pink-400\/60,
        body.theme-light #waifu-modal .text-pink-400\/60,
        body.theme-light #search-loading,
        body.theme-light #search-waifu-loading {
            color: #334155 !important;
        }

        body.theme-light #anime-gambar-file,
        body.theme-light #waifu-pict-file {
            color: #334155 !important;
        }

        body.theme-light #anime-modal input[type="file"]::file-selector-button,
        body.theme-light #waifu-modal input[type="file"]::file-selector-button,
        body.theme-light #btn-revert-official {
            background: rgba(255, 255, 255, 0.92) !important;
            border: 1px solid rgba(15, 23, 42, 0.16) !important;
            color: #0f172a !important;
            border-radius: 999px !important;
            font-weight: 700 !important;
        }

        body.theme-light #anime-modal button[onclick*="closeAnimeModal"],
        body.theme-light #waifu-modal button[onclick*="closeWaifuModal"] {
            background: rgba(255, 255, 255, 0.82) !important;
            border: 1px solid rgba(15, 23, 42, 0.16) !important;
            color: #0f172a !important;
            border-radius: 999px !important;
        }

        body.theme-light #waifu-modal #gallery-management-section {
            border-top-color: rgba(15, 23, 42, 0.12) !important;
        }

        body.theme-light #waifu-modal #gallery-management-section button[onclick*="add-art-file"] {
            background: rgba(255, 255, 255, 0.78) !important;
            border: 2px dashed rgba(15, 23, 42, 0.28) !important;
            color: #1e293b !important;
        }

        body.theme-light.reduce-motion #anime-modal .modal-box,
        body.theme-light.reduce-motion #waifu-modal .modal-box {
            background: #ffffff !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        /* === ANIME STATUS-BASED COLORING SYSTEM (3 THEMES + LIGHTWEIGHT) === */
        body,
        body.theme-default,
        body.theme-dark {
            --st-watching-text: #7dd3fc;
            --st-watching-bg: rgba(12, 34, 58, 0.78);
            --st-watching-solid: #0f2947;
            --st-watching-border: rgba(56, 189, 248, 0.45);
            --st-watching-grad: linear-gradient(90deg, #38bdf8, #3b82f6);
            --st-watching-glow: 0 14px 32px rgba(56, 189, 248, 0.20), inset 0 1px 0.5px rgba(125, 211, 252, 0.25);

            --st-completed-text: #86efac;
            --st-completed-bg: rgba(10, 40, 28, 0.78);
            --st-completed-solid: #0d3323;
            --st-completed-border: rgba(52, 211, 153, 0.45);
            --st-completed-grad: linear-gradient(90deg, #34d399, #10b981);
            --st-completed-glow: 0 14px 32px rgba(16, 185, 129, 0.20), inset 0 1px 0.5px rgba(134, 239, 172, 0.25);

            --st-plan-text: #d8b4fe;
            --st-plan-bg: rgba(38, 18, 66, 0.78);
            --st-plan-solid: #2b154c;
            --st-plan-border: rgba(192, 132, 252, 0.45);
            --st-plan-grad: linear-gradient(90deg, #c084fc, #8b5cf6);
            --st-plan-glow: 0 14px 32px rgba(168, 85, 247, 0.22), inset 0 1px 0.5px rgba(216, 180, 254, 0.25);

            --st-hold-text: #fde047;
            --st-hold-bg: rgba(52, 36, 10, 0.80);
            --st-hold-solid: #3d2a0b;
            --st-hold-border: rgba(250, 204, 21, 0.45);
            --st-hold-grad: linear-gradient(90deg, #facc15, #f59e0b);
            --st-hold-glow: 0 14px 32px rgba(245, 158, 11, 0.20), inset 0 1px 0.5px rgba(253, 224, 71, 0.25);

            --st-dropped-text: #fda4af;
            --st-dropped-bg: rgba(56, 14, 26, 0.80);
            --st-dropped-solid: #441120;
            --st-dropped-border: rgba(251, 113, 133, 0.45);
            --st-dropped-grad: linear-gradient(90deg, #fb7185, #ef4444);
            --st-dropped-glow: 0 14px 32px rgba(239, 68, 68, 0.20), inset 0 1px 0.5px rgba(253, 164, 175, 0.25);
        }

        body.theme-light {
            --st-watching-text: #0369a1;
            --st-watching-bg: rgba(224, 242, 254, 0.92);
            --st-watching-solid: #e0f2fe;
            --st-watching-border: rgba(2, 132, 199, 0.42);
            --st-watching-grad: linear-gradient(90deg, #0284c7, #2563eb);
            --st-watching-glow: 0 12px 28px rgba(2, 132, 199, 0.16), inset 0 1px 0 #ffffff;

            --st-completed-text: #15803d;
            --st-completed-bg: rgba(220, 252, 231, 0.92);
            --st-completed-solid: #dcfce7;
            --st-completed-border: rgba(22, 163, 74, 0.42);
            --st-completed-grad: linear-gradient(90deg, #16a34a, #059669);
            --st-completed-glow: 0 12px 28px rgba(22, 163, 74, 0.16), inset 0 1px 0 #ffffff;

            --st-plan-text: #6d28d9;
            --st-plan-bg: rgba(237, 233, 254, 0.92);
            --st-plan-solid: #ede9fe;
            --st-plan-border: rgba(124, 58, 237, 0.42);
            --st-plan-grad: linear-gradient(90deg, #7c3aed, #6366f1);
            --st-plan-glow: 0 12px 28px rgba(124, 58, 237, 0.16), inset 0 1px 0 #ffffff;

            --st-hold-text: #a16207;
            --st-hold-bg: rgba(254, 243, 199, 0.94);
            --st-hold-solid: #fef3c7;
            --st-hold-border: rgba(217, 119, 6, 0.45);
            --st-hold-grad: linear-gradient(90deg, #d97706, #ca8a04);
            --st-hold-glow: 0 12px 28px rgba(217, 119, 6, 0.16), inset 0 1px 0 #ffffff;

            --st-dropped-text: #be123c;
            --st-dropped-bg: rgba(255, 228, 230, 0.94);
            --st-dropped-solid: #ffe4e6;
            --st-dropped-border: rgba(225, 29, 72, 0.42);
            --st-dropped-grad: linear-gradient(90deg, #e11d48, #dc2626);
            --st-dropped-glow: 0 12px 28px rgba(225, 29, 72, 0.16), inset 0 1px 0 #ffffff;
        }

        .status-watching,
        [data-status="watching"] {
            --st-text: var(--st-watching-text);
            --st-bg: var(--st-watching-bg);
            --st-solid: var(--st-watching-solid);
            --st-border: var(--st-watching-border);
            --st-grad: var(--st-watching-grad);
            --st-glow: var(--st-watching-glow);
        }

        .status-completed,
        [data-status="completed"] {
            --st-text: var(--st-completed-text);
            --st-bg: var(--st-completed-bg);
            --st-solid: var(--st-completed-solid);
            --st-border: var(--st-completed-border);
            --st-grad: var(--st-completed-grad);
            --st-glow: var(--st-completed-glow);
        }

        .status-plan_to_watch,
        [data-status="plan_to_watch"] {
            --st-text: var(--st-plan-text);
            --st-bg: var(--st-plan-bg);
            --st-solid: var(--st-plan-solid);
            --st-border: var(--st-plan-border);
            --st-grad: var(--st-plan-grad);
            --st-glow: var(--st-plan-glow);
        }

        .status-on_hold,
        [data-status="on_hold"] {
            --st-text: var(--st-hold-text);
            --st-bg: var(--st-hold-bg);
            --st-solid: var(--st-hold-solid);
            --st-border: var(--st-hold-border);
            --st-grad: var(--st-hold-grad);
            --st-glow: var(--st-hold-glow);
        }

        .status-dropped,
        [data-status="dropped"] {
            --st-text: var(--st-dropped-text);
            --st-bg: var(--st-dropped-bg);
            --st-solid: var(--st-dropped-solid);
            --st-border: var(--st-dropped-border);
            --st-grad: var(--st-dropped-grad);
            --st-glow: var(--st-dropped-glow);
        }

        /* 1) Badge status di card anime & modal detail (tidak tertimpa theme-light/dark span) */
        .anime-card .status-badge.lg-glass-chip,
        body.theme-light .glass-card .status-badge.lg-glass-chip,
        body.theme-dark .glass-card .status-badge.lg-glass-chip,
        body.theme-default .glass-card .status-badge.lg-glass-chip,
        #detail-modal-anime #det-anime-status.status-badge {
            color: var(--st-text, var(--chip-text)) !important;
            background: var(--st-bg, var(--chip-bg)) !important;
            border: 1px solid var(--st-border, var(--chip-border)) !important;
            backdrop-filter: blur(12px) saturate(150%);
            -webkit-backdrop-filter: blur(12px) saturate(150%);
            font-weight: 800 !important;
        }

        #detail-modal-anime #det-anime-status.status-badge {
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.72rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        /* 2) Progress bar episode di card & modal detail */
        .anime-card[data-status] .progress-fill,
        #detail-modal-anime[data-status] #det-anime-progress {
            background: var(--st-grad, var(--progress-fill)) !important;
        }

        /* 3) Aksen hover halus pada card anime */
        .anime-card[data-status]:hover {
            border-color: var(--st-border, var(--border-glass)) !important;
            box-shadow: var(--st-glow, var(--shadow-card)) !important;
        }

        /* Lightweight mode: solid badge, tanpa backdrop-filter, hover ringan */
        body.reduce-motion .anime-card .status-badge.lg-glass-chip,
        body.reduce-motion #detail-modal-anime #det-anime-status.status-badge {
            background: var(--st-solid, var(--surface-solid)) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        body.reduce-motion .anime-card[data-status]:hover {
            border-color: var(--st-border, var(--border-glass)) !important;
            box-shadow: none !important;
        }

        /* ==========================================================================
               MODAL CONCENTRIC CORNERS, LIQUID GLASS CAPSULES & TIERED MOBILE GPU 60FPS
               ========================================================================== */
        #anime-modal .modal-box,
        #waifu-modal .modal-box {
            --modal-outer-r: 30px;
            --modal-pad: 14px;
            --section-pad: 14px;
            --section-r: calc(var(--modal-outer-r) - var(--modal-pad));
            --field-r: calc(var(--section-r) - 4px);
            border-radius: var(--modal-outer-r) !important;
            padding: var(--modal-pad) !important;
            box-shadow:
                var(--shadow-glass),
                inset 0 1px 1px rgba(255, 255, 255, 0.28),
                inset 0 -1px 1px rgba(0, 0, 0, 0.14) !important;
        }

        #anime-modal-title,
        #waifu-modal-title {
            text-align: center !important;
            font-size: 1.28rem !important;
            font-weight: 800 !important;
            letter-spacing: -0.015em !important;
            margin: 4px 0 14px !important;
            padding: 0 8px !important;
            border: none !important;
            background: transparent !important;
        }

        .lg-modal-stack {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .lg-modal-group {
            border-radius: var(--section-r);
            padding: var(--section-pad);
            border: 1px solid var(--border-subtle);
            background: var(--input-bg);
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.14),
                inset 0 -1px 1px rgba(0, 0, 0, 0.08);
        }

        body.theme-light .lg-modal-group {
            background: rgba(255, 255, 255, 0.72) !important;
            border-color: rgba(15, 23, 42, 0.11) !important;
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.95),
                0 4px 14px rgba(15, 23, 42, 0.04) !important;
        }

        #anime-modal .label,
        #waifu-modal .label {
            padding-left: 6px !important;
            margin-bottom: 5px !important;
            display: block;
        }

        #anime-modal .glass-input,
        #waifu-modal .glass-input {
            border-radius: var(--field-r) !important;
        }

        .lg-fav-check-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 42px;
            padding: 0 14px;
            border-radius: var(--field-r);
            border: 1px solid var(--input-border);
            background: var(--input-bg);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14);
            cursor: pointer;
            transition: transform 0.2s var(--lg-spring), border-color 0.2s ease;
        }

        .lg-fav-check-pill:active {
            transform: scale(0.98);
        }

        body.theme-light .lg-fav-check-pill {
            background: rgba(255, 255, 255, 0.88) !important;
            border-color: rgba(15, 23, 42, 0.13) !important;
        }

        .lg-modal-footer {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding-top: 4px;
        }

        .lg-modal-cancel {
            min-height: 46px;
            border-radius: 999px !important;
            border: 1px solid var(--btn-edit-border) !important;
            background: var(--btn-edit-bg) !important;
            color: var(--btn-edit-text) !important;
            font-size: 0.88rem !important;
            font-weight: 700 !important;
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.20);
            transition: transform 0.22s var(--lg-spring), background 0.2s ease;
        }

        .lg-modal-submit {
            min-height: 46px;
            border-radius: 999px !important;
            font-size: 0.88rem !important;
            font-weight: 800 !important;
        }

        /* === CONSISTENT LIQUID GLASS CAPSULES & FUNCTIONAL BUTTONS (3 THEMES) === */
        #navbar,
        .bottom-nav-switcher,
        .modern-switcher,
        .modern-filter-switcher,
        #switcher-anime,
        #switcher-waifu,
        #switcher-anime-status,
        #switcher-fav,
        #dashboard-theme-switch,
        #theme-settings-panel,
        .custom-dropdown-menu::before {
            box-shadow:
                var(--shadow-glass),
                inset 0 1px 1px rgba(255, 255, 255, 0.26),
                inset 0 -1px 1px rgba(0, 0, 0, 0.14) !important;
        }

        .bnav-layer,
        .modern-switcher .layer,
        .modern-filter-switcher .layer,
        .lg-dash-switch-thumb {
            box-shadow: var(--pill-rest-shadow) !important;
        }

        .btn-primary,
        .btn-glass-primary,
        .dash-quick-btn,
        .btn-edit,
        .btn-danger,
        .dashboard-see-all,
        .pagination-btn,
        #theme-settings-btn,
        .lg-fav-orb {
            box-shadow:
                0 6px 16px rgba(0, 0, 0, 0.14),
                inset 0 1px 1px rgba(255, 255, 255, 0.28),
                inset 0 -1px 1px rgba(0, 0, 0, 0.10) !important;
            transition: transform 0.22s var(--lg-spring), opacity 0.2s ease !important;
        }

        .btn-primary:active,
        .btn-glass-primary:active,
        .dash-quick-btn:active,
        .btn-edit:active,
        .btn-danger:active,
        .dashboard-see-all:active,
        .pagination-btn:active,
        #theme-settings-btn:active,
        .lg-modal-cancel:active {
            transform: scale(0.96) !important;
        }

        /* === TIERED GLASS & GPU 60FPS OPTIMIZATION FOR MOBILE / TOUCH === */
        @media (max-width: 768px),
        (hover: none) and (pointer: coarse) {

            /* 1) Matikan total SVG filter di HP */
            * {
                filter: none;
            }

            .btn-glass-primary,
            .glass,
            .glass-card,
            .bottom-nav-switcher {
                filter: none !important;
            }

            /* 2) Hapus backdrop-filter pada elemen berulang dalam area scroll -> CSS Specular Glass */
            .glass,
            .glass-card,
            .lg-poster-card,
            .waifu-card-list,
            .lg-glass-chip,
            .anime-card .status-badge.lg-glass-chip,
            .lg-fav-orb,
            .stat-card-inner,
            #page-dashboard #stats-grid .star-border-container,
            #page-dashboard .dashboard-panel,
            #page-dashboard .dashboard-hero-shell,
            .lg-modal-group {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
                will-change: auto !important;
            }

            .glass-card,
            .lg-poster-card,
            .waifu-card-list {
                contain: layout style paint;
                box-shadow:
                    0 8px 20px rgba(0, 0, 0, 0.18),
                    inset 0 1px 1px rgba(255, 255, 255, 0.26),
                    inset 0 -1px 1px rgba(0, 0, 0, 0.12) !important;
            }

            body.theme-light .glass-card,
            body.theme-light .lg-poster-card,
            body.theme-light .waifu-card-list {
                box-shadow:
                    0 6px 18px rgba(15, 23, 42, 0.07),
                    inset 0 1px 1px #ffffff !important;
            }

            /* 3) Pertahankan blur ringan (8px-10px, tanpa saturate) hanya pada overlay/floating chrome utama */
            #navbar,
            .bottom-nav-switcher,
            #anime-modal .modal-box,
            #waifu-modal .modal-box,
            .modal-box,
            .theme-settings-panel,
            .custom-dropdown-menu::before {
                backdrop-filter: blur(9px) !important;
                -webkit-backdrop-filter: blur(9px) !important;
            }

            /* 4) GPU-only transitions on touch */
            .page,
            .glass-card,
            .lg-poster-card {
                will-change: auto !important;
            }
        }

        /* Ensure reduce-motion disables all backdrop-filter and heavy shadows */
        body.reduce-motion #navbar,
        body.reduce-motion .bottom-nav-switcher,
        body.reduce-motion .modal-box,
        body.reduce-motion #anime-modal .modal-box,
        body.reduce-motion #waifu-modal .modal-box,
        body.reduce-motion .theme-settings-panel,
        body.reduce-motion .custom-dropdown-menu::before,
        body.reduce-motion .lg-dash-switch {
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        /* === GAMBAR LOGIN PICKER DI #theme-settings-panel === */
        .auth-art-box {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 6px;
            padding: 8px;
            border-radius: 14px;
            border: 1px solid var(--border-subtle);
            background: var(--input-bg);
        }

        .auth-art-thumb {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            object-fit: cover;
            object-position: center top;
            border: 1px solid var(--border-glass);
            flex-shrink: 0;
            background: rgba(0, 0, 0, 0.18);
        }

        .auth-art-actions {
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex: 1;
            min-width: 0;
        }

        .auth-art-btn {
            width: 100%;
            border-radius: 999px;
            border: 1px solid var(--btn-edit-border);
            background: var(--btn-edit-bg);
            color: var(--btn-edit-text);
            font-size: 11px;
            font-weight: 700;
            padding: 5px 10px;
            cursor: pointer;
            text-align: center;
            transition: transform 0.18s var(--lg-spring), background 0.18s ease;
        }

        .auth-art-btn:active {
            transform: scale(0.96);
        }

        .auth-art-btn-reset {
            border-color: var(--btn-danger-border);
            background: var(--btn-danger-bg);
            color: var(--btn-danger-text);
        }

        /* === MOBILE GPU 60FPS OPTIMIZATIONS (ZERO VISUAL/LAYOUT CHANGE) === */
        @media (max-width: 768px),
        (hover: none) and (pointer: coarse) {

            #page-dashboard #stats-grid .star-movement-top,
            #page-dashboard #stats-grid .star-movement-bottom {
                display: none !important;
                animation: none !important;
            }

            @keyframes slideNext {
                from {
                    opacity: 0;
                    transform: translate3d(24px, 0, 0);
                }

                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }

            @keyframes slidePrev {
                from {
                    opacity: 0;
                    transform: translate3d(-24px, 0, 0);
                }

                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }

            .theme-settings-panel,
            .theme-settings-panel.open,
            .theme-settings-panel.closing {
                filter: none !important;
            }

            .card-entrance,
            .custom-dropdown-menu::before,
            .btn-glass-primary,
            #stats-grid .stat-card-inner,
            .toast-item,
            .modern-switcher .layer,
            .bottom-nav-switcher .bnav-layer,
            .lg-dash-switch-thumb {
                will-change: auto !important;
            }

            .is-dragging .layer,
            .is-dragging .bnav-layer,
            .is-dragging .lg-dash-switch-thumb {
                will-change: transform !important;
            }

            .glass-card,
            .anime-card,
            .waifu-card {
                contain-intrinsic-size: auto 240px;
            }
        }

        @media (hover: none) and (pointer: coarse) {
            .glare-overlay {
                display: none !important;
            }
        }

        /* ==========================================================================
               DRAGGABLE LIQUID SWITCHER ANIMATIONS & MORPHING DROPDOWNS
               ========================================================================== */
        .lg-draggable-switcher {
            touch-action: pan-y;
            user-select: none;
            -webkit-user-select: none;
        }

        #switcher-anime-status.lg-draggable-switcher {
            touch-action: pan-x;
        }

        .lg-draggable-switcher.is-dragging .layer,
        .lg-draggable-switcher.is-dragging .lg-dash-switch-thumb,
        .lg-draggable-switcher.is-dragging .lg-theme-switch-thumb,
        .lg-draggable-switcher.is-dragging .auth-tab-slider {
            transition:
                scale 0.32s var(--lg-slide-ease),
                background 0.24s ease,
                border-color 0.24s ease,
                box-shadow 0.24s ease !important;
            animation: none !important;
        }

        .modern-switcher.lg-drag-snap .layer,
        .lg-dash-switch.lg-drag-snap .lg-dash-switch-thumb,
        .lg-theme-switch.lg-drag-snap .lg-theme-switch-thumb,
        .auth-tab-row.lg-drag-snap .auth-tab-slider {
            animation: none !important;
            transition: left 0.24s cubic-bezier(0.22, 1, 0.36, 1), width 0.24s cubic-bezier(0.22, 1, 0.36, 1), transform 0.24s var(--lg-spring) !important;
        }

        @keyframes lgSwitchPressBounce {
            0% {
                transform: scale3d(1, 1, 1);
            }

            40% {
                transform: scale3d(1.06, 0.92, 1);
            }

            75% {
                transform: scale3d(0.97, 1.03, 1);
            }

            100% {
                transform: scale3d(1, 1, 1);
            }
        }

        @keyframes lgSwitchEdgeLeft {
            0% {
                transform: translateX(0) scaleX(1);
            }

            35% {
                transform: translateX(-2px) scaleX(0.95);
            }

            70% {
                transform: translateX(1px) scaleX(1.02);
            }

            100% {
                transform: translateX(0) scaleX(1);
            }
        }

        @keyframes lgSwitchEdgeRight {
            0% {
                transform: translateX(0) scaleX(1);
            }

            35% {
                transform: translateX(2px) scaleX(0.95);
            }

            70% {
                transform: translateX(-1px) scaleX(1.02);
            }

            100% {
                transform: translateX(0) scaleX(1);
            }
        }

        .lg-draggable-switcher.press-bounce .layer,
        .lg-draggable-switcher.press-bounce .lg-dash-switch-thumb {
            animation: lgSwitchPressBounce 0.36s var(--lg-spring) both !important;
        }

        .lg-draggable-switcher.hit-edge-left .layer,
        .lg-draggable-switcher.hit-edge-left .lg-dash-switch-thumb {
            animation: lgSwitchEdgeLeft 0.44s var(--lg-spring) both !important;
        }

        .lg-draggable-switcher.hit-edge-right .layer,
        .lg-draggable-switcher.hit-edge-right .lg-dash-switch-thumb {
            animation: lgSwitchEdgeRight 0.44s var(--lg-spring) both !important;
        }

        /* --- Morphing Liquid Glass Dropdowns (Downward & Upward) --- */
        .custom-dropdown-menu {
            display: flex !important;
            flex-direction: column;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform-origin: top left;
            clip-path: inset(0 0 calc(100% - 28px) 0 round 1.8rem);
            transform: translate3d(0, -6px, 0) scaleX(0.62) scaleY(0.28);
            transition:
                opacity 0.18s ease,
                transform 0.36s var(--lg-smooth),
                clip-path 0.36s var(--lg-smooth),
                visibility 0s linear 0.36s !important;
        }

        .custom-dropdown-menu.lg-drop-up {
            transform-origin: bottom left;
            clip-path: inset(calc(100% - 28px) 0 0 0 round 1.8rem);
            transform: translate3d(0, 6px, 0) scaleX(0.62) scaleY(0.28);
        }

        .custom-dropdown-menu.show,
        .custom-dropdown-menu.open {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
            clip-path: inset(0 0 0 0 round 1.8rem);
            transform: translate3d(0, 0, 0) scaleX(1) scaleY(1);
            animation: none !important;
            transition:
                opacity 0.18s ease,
                transform 0.38s var(--lg-spring),
                clip-path 0.38s var(--lg-smooth),
                visibility 0s linear 0s !important;
        }

        .custom-dropdown-menu.closing {
            opacity: 0 !important;
            visibility: visible !important;
            pointer-events: none !important;
            clip-path: inset(0 0 calc(100% - 28px) 0 round 1.8rem);
            transform: translate3d(0, -6px, 0) scaleX(0.62) scaleY(0.28);
            transition:
                opacity 0.16s ease,
                transform 0.26s var(--lg-smooth),
                clip-path 0.26s var(--lg-smooth),
                visibility 0s linear 0s !important;
        }

        .custom-dropdown-menu.lg-drop-up.closing {
            clip-path: inset(calc(100% - 28px) 0 0 0 round 1.8rem);
            transform: translate3d(0, 6px, 0) scaleX(0.62) scaleY(0.28);
        }

        .custom-dropdown-menu .dropdown-item {
            opacity: 0;
            transform: translate3d(0, -4px, 0);
            transition: opacity 0.2s ease, transform 0.24s var(--lg-smooth), background 0.18s ease;
        }

        .custom-dropdown-menu.lg-drop-up .dropdown-item {
            transform: translate3d(0, 4px, 0);
        }

        .custom-dropdown-menu.show .dropdown-item,
        .custom-dropdown-menu.open .dropdown-item {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        .custom-dropdown-menu.show .dropdown-item:nth-child(1),
        .custom-dropdown-menu.open .dropdown-item:nth-child(1) {
            transition-delay: 0.04s;
        }

        .custom-dropdown-menu.show .dropdown-item:nth-child(2),
        .custom-dropdown-menu.open .dropdown-item:nth-child(2) {
            transition-delay: 0.07s;
        }

        .custom-dropdown-menu.show .dropdown-item:nth-child(3),
        .custom-dropdown-menu.open .dropdown-item:nth-child(3) {
            transition-delay: 0.10s;
        }

        .custom-dropdown-menu.show .dropdown-item:nth-child(4),
        .custom-dropdown-menu.open .dropdown-item:nth-child(4) {
            transition-delay: 0.13s;
        }

        /* Trigger button squish, pulse & chevron rotation */
        .custom-select-btn,
        [onclick="toggleCustomDropdown()"],
        [onclick="toggleWaifuCustomDropdown()"] {
            transition: transform 0.2s var(--lg-spring), background 0.2s ease !important;
        }

        .custom-select-btn:active,
        [onclick="toggleCustomDropdown()"]:active,
        [onclick="toggleWaifuCustomDropdown()"]:active {
            transform: scale(0.97) !important;
        }

        .lg-dropdown-chevron {
            display: inline-block;
            transition: transform 0.26s var(--lg-smooth);
        }

        .is-dropdown-open .lg-dropdown-chevron,
        .is-dropdown-open svg {
            transform: rotate(180deg);
        }

        @keyframes lgDropdownPickedPulse {
            0% {
                transform: scale(1);
            }

            45% {
                transform: scale(0.96);
            }

            100% {
                transform: scale(1);
            }
        }

        .dropdown-picked {
            animation: lgDropdownPickedPulse 0.34s var(--lg-spring) !important;
        }

        /* Lightweight Mode: instant & zero clip-path/spring overhead */
        body.reduce-motion .custom-dropdown-menu,
        body.reduce-motion .custom-dropdown-menu.show,
        body.reduce-motion .custom-dropdown-menu.open,
        body.reduce-motion .custom-dropdown-menu.closing,
        body.reduce-motion .custom-dropdown-menu .dropdown-item {
            clip-path: none !important;
            transition: none !important;
            animation: none !important;
        }

        body.reduce-motion .custom-dropdown-menu:not(.show):not(.open) {
            display: none !important;
        }

        body.reduce-motion .custom-dropdown-menu.show .dropdown-item,
        body.reduce-motion .custom-dropdown-menu.open .dropdown-item {
            opacity: 1 !important;
            transform: none !important;
        }

        /* ===== DAFTAR KARAKTER ANIME (DETAIL & MODAL PREVIEW) ===== */
        #detail-modal-anime.modal-overlay {
            overflow-y: auto;
        }

        #detail-modal-anime .modal-box {
            max-height: min(90vh, calc(100dvh - 24px));
            overflow-x: hidden !important;
            overflow-y: auto !important;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-y;
        }

        @media (max-width: 640px) {
            #detail-modal-anime.modal-overlay {
                padding: max(10px, env(safe-area-inset-top)) 10px max(10px, env(safe-area-inset-bottom)) !important;
            }
            #detail-modal-anime .modal-box {
                width: calc(100vw - 20px) !important;
                max-height: calc(100dvh - 20px) !important;
                border-radius: 20px !important;
            }
            #detail-modal-anime #det-anime-img {
                height: 192px !important;
            }
            #detail-modal-anime .p-6 {
                padding: 16px 16px 20px !important;
            }
            #detail-modal-anime .anime-char-section {
                padding: 10px;
            }
            #detail-modal-anime .anime-char-card {
                flex: 0 0 96px;
                width: 96px;
            }
            #detail-modal-anime .anime-char-btn {
                min-height: 26px;
                padding: 5px 6px;
                font-size: 10px;
                line-height: 1.2;
            }
        }

        .anime-char-section {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border-subtle, rgba(255, 255, 255, 0.14));
            border-radius: 14px;
            padding: 12px;
        }

        .anime-char-section.is-modal-preview {
            margin-bottom: 14px;
            background: rgba(124, 58, 237, 0.08);
            border-color: rgba(167, 139, 250, 0.24);
        }

        .anime-char-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .anime-char-title {
            font-size: 0.82rem;
            font-weight: 700;
            color: #d8b4fe;
            letter-spacing: 0.01em;
        }

        .anime-char-count {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(167, 139, 250, 0.18);
            border: 1px solid rgba(167, 139, 250, 0.3);
            color: #e9d5ff;
        }

        .anime-char-strip {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 2px 2px 6px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: rgba(167, 139, 250, 0.35) transparent;
            cursor: grab;
        }

        .anime-char-strip.is-dragging {
            cursor: grabbing;
            user-select: none;
        }

        .anime-char-strip::-webkit-scrollbar {
            height: 5px;
        }

        .anime-char-strip::-webkit-scrollbar-thumb {
            background: rgba(167, 139, 250, 0.35);
            border-radius: 999px;
        }

        .anime-char-card {
            flex: 0 0 98px;
            width: 98px;
            display: flex;
            flex-direction: column;
            padding: 6px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.13);
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .anime-char-card:hover {
            border-color: rgba(192, 132, 252, 0.45);
            transform: translateY(-2px);
        }

        .anime-char-card.is-compact {
            flex: 0 0 82px;
            width: 82px;
            padding: 5px;
        }

        .anime-char-thumb-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 3 / 4;
            border-radius: 8px;
            overflow: hidden;
            background: rgba(15, 10, 30, 0.5);
        }

        .anime-char-thumb {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            pointer-events: none;
        }

        .anime-char-role {
            position: absolute;
            left: 4px;
            bottom: 4px;
            font-size: 9px;
            font-weight: 700;
            line-height: 1.1;
            padding: 2px 6px;
            border-radius: 999px;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        .anime-char-role.role-main {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.92), rgba(236, 72, 153, 0.9));
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.35);
        }

        .anime-char-role.role-supporting {
            background: rgba(15, 23, 42, 0.78);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .anime-char-name {
            font-size: 11px;
            font-weight: 700;
            line-height: 1.25;
            color: #f8fafc;
            margin-top: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 27px;
            word-break: break-word;
        }

        .anime-char-card.is-compact .anime-char-name {
            font-size: 10px;
            min-height: 24px;
        }

        .anime-char-btn {
            margin-top: 6px;
            width: 100%;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 6px;
            border-radius: 7px;
            text-align: center;
            cursor: pointer;
            transition: filter 0.18s ease, transform 0.18s ease;
        }

        .anime-char-btn:active {
            transform: scale(0.96);
        }

        .anime-char-btn.btn-add-waifu {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.24), rgba(139, 92, 246, 0.26));
            border: 1px solid rgba(244, 114, 182, 0.38);
            color: #fbcfe8;
        }

        .anime-char-btn.btn-add-waifu:hover {
            filter: brightness(1.12);
        }

        .anime-char-btn.btn-saved-waifu {
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(52, 211, 153, 0.4);
            color: #a7f3d0;
        }

        .anime-char-skeleton {
            flex: 0 0 98px;
            width: 98px;
            border-radius: 12px;
            padding: 6px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .anime-char-skeleton.is-compact {
            flex: 0 0 82px;
            width: 82px;
        }

        .anime-char-skel-box {
            width: 100%;
            aspect-ratio: 3 / 4;
            border-radius: 8px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.05) 25%, rgba(255, 255, 255, 0.13) 50%, rgba(255, 255, 255, 0.05) 75%);
            background-size: 200% 100%;
            animation: animeCharSkelShimmer 1.3s infinite linear;
        }

        .anime-char-skel-line {
            height: 9px;
            margin-top: 7px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.09);
        }

        @keyframes animeCharSkelShimmer {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .anime-char-empty {
            font-size: 0.75rem;
            color: rgba(203, 213, 225, 0.78);
            padding: 8px 4px;
        }

        /* Theme Dark & Light & Lightweight overrides for Daftar Karakter */
        body.theme-dark .anime-char-section {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.1);
        }

        body.theme-dark .anime-char-card {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.1);
        }

        body.theme-light .anime-char-section {
            background: rgba(255, 255, 255, 0.74) !important;
            border-color: rgba(196, 181, 253, 0.55) !important;
        }

        body.theme-light .anime-char-title {
            color: #6d28d9 !important;
        }

        body.theme-light .anime-char-count {
            background: rgba(124, 58, 237, 0.12) !important;
            border-color: rgba(124, 58, 237, 0.28) !important;
            color: #5b21b6 !important;
        }

        body.theme-light .anime-char-card {
            background: rgba(255, 255, 255, 0.88) !important;
            border-color: rgba(203, 213, 225, 0.78) !important;
            box-shadow: 0 4px 12px rgba(148, 163, 184, 0.12);
        }

        body.theme-light .anime-char-thumb-wrap {
            background: rgba(226, 232, 240, 0.8);
        }

        body.theme-light .anime-char-name {
            color: #1e293b !important;
        }

        body.theme-light .anime-char-btn.btn-add-waifu {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.15), rgba(124, 58, 237, 0.15)) !important;
            border-color: rgba(219, 39, 119, 0.35) !important;
            color: #9d174d !important;
        }

        body.theme-light .anime-char-btn.btn-saved-waifu {
            background: rgba(16, 185, 129, 0.15) !important;
            border-color: rgba(16, 185, 129, 0.38) !important;
            color: #065f46 !important;
        }

        body.theme-light .anime-char-empty {
            color: #64748b !important;
        }

        body.theme-light .anime-char-skeleton {
            background: rgba(241, 245, 249, 0.9);
            border-color: rgba(203, 213, 225, 0.7);
        }

        body.theme-light .anime-char-skel-box,
        body.theme-light .anime-char-skel-line {
            background: rgba(203, 213, 225, 0.65);
        }

        body.reduce-motion .anime-char-card,
        body.reduce-motion .anime-char-btn,
        body.reduce-motion .anime-char-role {
            transition: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        body.reduce-motion .anime-char-skel-box {
            animation: none !important;
        }
    </style>
</head>

<body>
    <svg style="display: none">
        <filter id="glass-distortion" x="0%" y="0%" width="100%" height="100%" filterUnits="objectBoundingBox">
            <feTurbulence type="fractalNoise" baseFrequency="0.001 0.005" numOctaves="1" seed="17"
                result="turbulence" />
            <feComponentTransfer in="turbulence" result="mapped">
                <feFuncR type="gamma" amplitude="1" exponent="10" offset="0.5" />
                <feFuncG type="gamma" amplitude="0" exponent="1" offset="0" />
                <feFuncB type="gamma" amplitude="0" exponent="1" offset="0.5" />
            </feComponentTransfer>
            <feDisplacementMap in="SourceGraphic" in2="mapped" scale="15" xChannelSelector="R" yChannelSelector="R" />
        </filter>
    </svg>
    <svg class="filter" xmlns="http://www.w3.org/2000/svg" style="display:none; position:absolute; width:0; height:0;">
        <defs>
            <filter id="glass-displacement" x="-20%" y="-20%" width="140%" height="140%">
                <feTurbulence type="fractalNoise" baseFrequency="0.02" numOctaves="3" result="noise" />
                <feDisplacementMap in="SourceGraphic" in2="noise" scale="12" xChannelSelector="R" yChannelSelector="G"
                    result="disp" />
                <feGaussianBlur in="disp" stdDeviation="0.4" result="blurred" />
                <feMerge>
                    <feMergeNode in="blurred" />
                </feMerge>
            </filter>
            <filter id="goo" color-interpolation-filters="sRGB">
                <feGaussianBlur in="SourceGraphic" stdDeviation="2" result="goo-blur" />
                <feColorMatrix in="goo-blur" type="matrix"
                    values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 16 -10" result="goo-matrix" />
                <feComposite in="goo-matrix" in2="SourceGraphic" operator="atop" />
            </filter>
        </defs>
    </svg>

    <div id="app-init-loader"
        class="fixed inset-0 z-[900] flex items-center justify-center bg-[#0f0a1e]/95 transition-opacity duration-500">
        <div class="flex flex-col items-center gap-3 text-purple-200">
            <div class="h-10 w-10 rounded-full border-4 border-purple-300/30 border-t-purple-300 animate-spin"></div>
            <p class="text-xs tracking-wide">Memeriksa session akun...</p>
        </div>
    </div>

    <!-- Waifu background -->
    <img id="waifu-bg" src="" alt="" />

    <!-- Navbar -->
    <nav id="navbar">
        <div
            class="max-w-6xl mx-auto px-4 py-3 sm:py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-0">

            <div id="navbar-brand-row" class="flex items-center justify-start w-full sm:w-auto gap-3">
                <h1 id="navbar-title"
                    class="shiny-text-vault font-extrabold text-xl sm:text-2xl whitespace-nowrap tracking-tight"
                    style="font-family: 'Nunito', sans-serif;">
                    Anime & Waifu Vault
                </h1>
                <button id="theme-settings-btn" class="theme-settings-btn" type="button" aria-haspopup="true"
                    aria-expanded="false">
                    Setting
                </button>
                <div id="theme-settings-panel" class="theme-settings-panel hidden" role="menu"
                    aria-label="Pengaturan">
                    <p class="theme-settings-title">Pilih Tema</p>
                    <button type="button" class="theme-option-btn" data-theme-choice="default">Default</button>
                    <button type="button" class="theme-option-btn" data-theme-choice="light">Light</button>
                    <button type="button" class="theme-option-btn" data-theme-choice="dark">Dark</button>

                    <p class="theme-settings-title !mt-4">Mode Performa</p>
                    <button type="button" class="perf-option-btn theme-option-btn" data-perf-choice="full">Full
                        Build</button>
                    <button type="button" class="perf-option-btn theme-option-btn"
                        data-perf-choice="light">Lightweight</button>

                    <p class="theme-settings-title !mt-4">Gambar Login</p>
                    <div class="auth-art-box">
                        <img id="auth-artwork-preview" class="auth-art-thumb" src="assets/auth-hero.jpg"
                            alt="Preview gambar login" onerror="this.onerror=null; this.src='icons/icon.png';">
                        <div class="auth-art-actions">
                            <input type="file" id="auth-artwork-file-input" accept="image/*" class="hidden">
                            <button type="button" id="btn-pick-auth-artwork" class="auth-art-btn">Pilih Gambar</button>
                            <button type="button" id="btn-reset-auth-artwork"
                                class="auth-art-btn auth-art-btn-reset hidden">Reset Default</button>
                        </div>
                    </div>

                    <p class="theme-settings-title !mt-4">Export &amp; Import Data</p>
                    <button type="button" id="btn-export-mal-xml" class="theme-option-btn">Export MAL / AniList (.xml)</button>
                    <button type="button" id="btn-export-vault-json" class="theme-option-btn">Export Backup (.json)</button>
                    <input type="file" id="vault-import-file-input" accept=".xml,.json,.csv,.txt" class="hidden">
                    <button type="button" id="btn-import-data" class="theme-option-btn">Import Data (XML / JSON / CSV)</button>

                    <p class="theme-settings-title !mt-4">Sinkronisasi Data</p>
                    <button type="button" id="btn-sync-incremental" class="theme-option-btn">🔄 Sinkron Beberapa</button>
                    <button type="button" id="btn-sync-full" class="theme-option-btn">🔁 Full Sinkron</button>
                    <p id="vault-sync-pending-hint" class="text-[10px] font-semibold opacity-75 mt-1 px-1" style="color: var(--text-soft);">Memeriksa status sinkron...</p>
                    <p id="vault-sync-history-text" class="hidden text-[10px] opacity-65 mt-0.5 px-1 leading-snug" style="color: var(--text-soft);"></p>
                    <div id="vault-sync-progress-box" class="hidden mt-2 p-2.5 rounded-xl border text-[11px]"
                        style="border-color: var(--border-subtle); background: var(--input-bg); color: var(--text-main);">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span id="vault-sync-status-text" class="font-bold truncate">Menyiapkan...</span>
                            <button type="button" id="btn-cancel-sync-all" class="text-[10px] font-extrabold opacity-75 hover:opacity-100 underline flex-shrink-0">Batal</button>
                        </div>
                        <div id="vault-sync-eta-text" class="text-[10px] font-semibold opacity-75 mb-1.5" style="color: var(--text-soft);">Estimasi sisa: menghitung...</div>
                        <div class="stats-bar-track">
                            <div id="vault-sync-progress-fill" class="stats-bar-fill" style="width: 0%;"></div>
                        </div>
                    </div>
                    <div id="vault-sync-failed-box" class="hidden mt-2 p-2.5 rounded-xl border text-[10px]"
                        style="border-color: rgba(251, 191, 36, 0.35); background: rgba(251, 191, 36, 0.08); color: var(--text-main);">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <span id="vault-sync-failed-title" class="font-extrabold text-amber-300">⚠️ Belum tersinkron:</span>
                            <button type="button" id="btn-close-sync-failed" class="text-[10px] font-bold opacity-75 hover:opacity-100 underline flex-shrink-0">Tutup</button>
                        </div>
                        <ul id="vault-sync-failed-list" class="space-y-0.5 max-h-28 overflow-y-auto pr-1 opacity-90" style="scrollbar-width: thin;"></ul>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-1 sm:gap-10 sm:mr-8 relative"
                style="display:none;">
                <div id="nav-indicator"></div>

                <button id="install-pwa-btn"
                    class="hidden sm:flex items-center gap-2 bg-purple-600/20 hover:bg-purple-600/40 text-purple-200 px-3 py-1.5 rounded-full text-[12px] font-bold border border-purple-500/30 transition-all mr-2"
                    style="display: none;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    INSTALL APP
                </button>

                <button onclick="showPage('dashboard')"
                    class="tab-btn active flex-1 sm:flex-none text-center px-1 py-2 rounded-lg text-gray-300 hover:text-purple-300 text-[14px] sm:text-base"
                    id="tab-dashboard">Dashboard</button>
                <button onclick="showPage('anime')"
                    class="tab-btn flex-1 sm:flex-none text-center px-1 py-2 rounded-lg text-gray-300 hover:text-purple-300 text-[14px] sm:text-base"
                    id="tab-anime">Anime</button>
                <button onclick="showPage('waifu')"
                    class="tab-btn flex-1 sm:flex-none text-center px-1 py-2 rounded-lg text-gray-300 hover:text-purple-300 text-[14px] sm:text-base"
                    id="tab-waifu">Waifu</button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main id="app-main"
        class="relative z-10 max-w-6xl mx-auto px-4 pt-12 pb-10 opacity-0 pointer-events-none transition-opacity duration-500">
        <!-- Bottom Nav Spacer - agar konten tidak tertutup -->
        <style>
            #app-main {
                padding-bottom: 100px !important;
            }
        </style>

        <!-- DASHBOARD PAGE -->
        <div id="page-dashboard" class="page active">
            <div class="dash-bento-top">
                <div class="dashboard-hero-shell card-entrance">
                    <div class="dash-hero-top">
                        <span class="dash-kicker-pill">
                            <span class="dash-kicker-dot" aria-hidden="true"></span>
                            <span>Archive Overview</span>
                        </span>
                        <div id="dashboard-theme-switch" class="lg-dash-switch" data-mode="default" role="radiogroup"
                            aria-label="Pilih tema tampilan">
                            <div class="lg-dash-switch-thumb" aria-hidden="true"></div>
                            <button type="button" class="lg-dash-switch-opt is-active" data-theme-pick="default"
                                onclick="applyThemeMode('default')" title="Tema Default"
                                aria-label="Tema Default">✨</button>
                            <button type="button" class="lg-dash-switch-opt" data-theme-pick="dark"
                                onclick="applyThemeMode('dark')" title="Tema Dark" aria-label="Tema Dark">🌙</button>
                            <button type="button" class="lg-dash-switch-opt" data-theme-pick="light"
                                onclick="applyThemeMode('light')" title="Tema Light" aria-label="Tema Light">☀️</button>
                        </div>
                    </div>

                    <div>
                        <h2 id="dashboard-user-name" style="font-family: 'Nunito', sans-serif;">Yuuki</h2>
                        <p class="dash-hero-sub">Ruang kurasi pribadi untuk memantau daftar tontonan anime dan karakter
                            favoritmu.</p>
                    </div>

                    <div class="dash-quick-actions">
                        <button type="button" onclick="openAnimeModal()" class="dash-quick-btn dash-quick-btn-solid">
                            <span>＋</span>
                            <span>Tambah Anime</span>
                        </button>
                        <button type="button" onclick="openWaifuModal()" class="dash-quick-btn">
                            <span>＋</span>
                            <span>Tambah Waifu</span>
                        </button>
                        <button type="button" onclick="showPage('anime')" class="dash-quick-btn">
                            <span>Katalog Anime →</span>
                        </button>
                        <button type="button" onclick="showPage('waifu')" class="dash-quick-btn">
                            <span>Galeri Waifu →</span>
                        </button>
                    </div>
                </div>

                <div id="stats-grid">
                    <div class="star-border-container">
                        <div class="star-movement-bottom"></div>
                        <div class="star-movement-top"></div>
                        <div class="stat-card-inner">
                            <div class="stat-card-meta">
                                <span class="stat-label">Total Anime</span>
                                <span class="stat-dot stat-dot-slate" aria-hidden="true"></span>
                            </div>
                            <div id="stat-total">0</div>
                        </div>
                    </div>
                    <div class="star-border-container">
                        <div class="star-movement-bottom"></div>
                        <div class="star-movement-top"></div>
                        <div class="stat-card-inner">
                            <div class="stat-card-meta">
                                <span class="stat-label">Completed</span>
                                <span class="stat-dot stat-dot-emerald" aria-hidden="true"></span>
                            </div>
                            <div id="stat-completed">0</div>
                        </div>
                    </div>
                    <div class="star-border-container">
                        <div class="star-movement-bottom"></div>
                        <div class="star-movement-top"></div>
                        <div class="stat-card-inner">
                            <div class="stat-card-meta">
                                <span class="stat-label">Watching</span>
                                <span class="stat-dot stat-dot-sky" aria-hidden="true"></span>
                            </div>
                            <div id="stat-watching">0</div>
                        </div>
                    </div>
                    <div class="star-border-container">
                        <div class="star-movement-bottom"></div>
                        <div class="star-movement-top"></div>
                        <div class="stat-card-inner">
                            <div class="stat-card-meta">
                                <span class="stat-label">Waifus</span>
                                <span class="stat-dot stat-dot-rose" aria-hidden="true"></span>
                            </div>
                            <div id="stat-waifus">0</div>
                        </div>
                    </div>
                    <div class="star-border-container">
                        <div class="star-movement-bottom"></div>
                        <div class="star-movement-top"></div>
                        <div class="stat-card-inner">
                            <div class="stat-card-meta">
                                <span class="stat-label">Total Episode</span>
                                <span class="stat-dot stat-dot-amber" aria-hidden="true"></span>
                            </div>
                            <div id="stat-episodes">0</div>
                        </div>
                    </div>
                    <div id="stat-top-genre-card" class="star-border-container cursor-pointer" onclick="openGenreStatsModal()"
                        role="button" tabindex="0" aria-label="Buka grafik statistik genre dan koleksi">
                        <div class="star-movement-bottom"></div>
                        <div class="star-movement-top"></div>
                        <div class="stat-card-inner">
                            <div class="stat-card-meta">
                                <span class="stat-label">Top Genre ↗</span>
                                <span class="stat-dot stat-dot-violet" aria-hidden="true"></span>
                            </div>
                            <div id="stat-top-genre" title="-">-</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dash-bento-dual">
                <div class="dashboard-panel dashboard-panel-fav-waifu">
                    <div class="dash-section-head">
                        <div class="dash-section-title-group">
                            <span class="dash-section-eyebrow">Curated Characters</span>
                            <h3>Waifu Favorit</h3>
                        </div>
                        <button onclick="showFavoritesList('waifu')" id="btn-more-waifu"
                            class="dashboard-see-all hidden">Semua →</button>
                    </div>
                    <div id="fav-waifu-list-dashboard" class="grid grid-cols-2 gap-3"></div>
                </div>

                <div class="dashboard-panel dashboard-panel-fav-anime">
                    <div class="dash-section-head">
                        <div class="dash-section-title-group">
                            <span class="dash-section-eyebrow">Top Picks</span>
                            <h3>Anime Favorit</h3>
                        </div>
                        <button onclick="showFavoritesList('anime')" id="btn-more-anime"
                            class="dashboard-see-all hidden">Semua →</button>
                    </div>
                    <div id="fav-anime-list-dashboard" class="grid grid-cols-2 gap-3"></div>
                </div>
            </div>

            <div class="dashboard-panel dashboard-panel-recent">
                <div class="dash-section-head">
                    <div class="dash-section-title-group">
                        <span class="dash-section-eyebrow">Recently Updated</span>
                        <h3>Anime Terbaru</h3>
                    </div>
                    <button onclick="showPage('anime')" class="dashboard-see-all">Buka Katalog →</button>
                </div>
                <div id="recent-anime-list" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3.5"></div>
            </div>
        </div>

        <!-- ANIME PAGE -->
        <div id="page-anime" class="page">
            <div class="page-header-sticky py-6 page-hero-shell">
                <div class="vault-page-kicker"></div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-purple-200"
                    style="font-family: 'Nunito', sans-serif;">Koleksi Anime 🎌</h2>
                <p class="text-sm text-purple-400/60 mt-1 font-medium"></p>
            </div>

            <div class="flex flex-col gap-2 mb-6 card-entrance collection-toolbar-shell"
                style="position: relative; z-index: 50;">
                <div class="flex items-center justify-between gap-2">
                    <form class="modern-switcher modern-switcher-3 control-pill-switcher" id="switcher-anime">
                        <label>
                            <input type="radio" name="sw-anime" value="sort" checked
                                onchange="setAnimeControlMode('sort')">
                            <span class="text text-xs sm:text-sm font-extrabold">✨ URUTAN</span>
                        </label>
                        <label>
                            <input type="radio" name="sw-anime" value="filter" onchange="setAnimeControlMode('filter')">
                            <span class="text text-xs sm:text-sm font-extrabold">📑 STATUS</span>
                        </label>
                        <label>
                            <input type="radio" name="sw-anime" value="genre" onchange="setAnimeControlMode('genre')">
                            <span class="text text-xs sm:text-sm font-extrabold">🏷️ GENRE</span>
                        </label>
                        <div class="layer"></div>
                    </form>
                    <button onclick="openAnimeModal()"
                        class="hidden sm:flex btn-glass-primary control-pill-btn items-center gap-2 text-[11px] h-[44px] px-6 shadow-lg shadow-purple-500/20">
                        <span class="font-extrabold">+ TAMBAH ANIME</span>
                    </button>
                </div>

                <div id="anime-sub-controls"
                    class="bg-white/5 p-2.5 rounded-[28px] border border-white/10 flex items-center shadow-inner overflow-visible">
                </div>

                <button onclick="openAnimeModal()"
                    class="flex sm:hidden btn-glass-primary control-pill-btn items-center justify-center gap-2 text-[11px] py-3.5 w-full">
                    <span class="font-extrabold">+ TAMBAH ANIME</span>
                </button>
            </div>

            <div id="anime-list" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3"
                style="position: relative; z-index: 1;"></div>

            <div id="anime-empty" class="text-center py-14 px-4 text-gray-500 hidden">
                <div id="anime-empty-icon" class="text-5xl mb-3">📭</div>
                <p id="anime-empty-text" class="text-sm font-medium">Belum ada anime. Tambah sekarang!</p>
                <button id="anime-empty-reset-btn" type="button" onclick="resetAnimeFilters()"
                    class="hidden mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-extrabold border border-purple-400/35 bg-white/5 hover:bg-white/10 transition"
                    style="color: var(--text-main);">
                    ↺ Reset Filter
                </button>
            </div>

            <div class="pagination-toolbar mt-10 border-t border-white/5 pt-6">
                <div class="pagination-per-page flex items-center gap-2">
                    <span class="text-xs text-gray-500">Tampilkan:</span>
                    <select onchange="changePerPage('anime', this.value)" class="glass-input !py-1 !px-2 !w-20 text-xs">
                        <option value="10" selected>10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
                <div id="anime-pagination-controls" class="pagination-controls-host"></div>
            </div>
        </div>

        <!-- WAIFU PAGE -->
        <div id="page-waifu" class="page">
            <div class="page-header-sticky py-6 page-hero-shell waifu-hero-shell">
                <div class="vault-page-kicker"></div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-purple-200"
                    style="font-family: 'Nunito', sans-serif;">Waifu List 💕</h2>
                <p class="text-sm text-purple-400/60 mt-1 font-medium"></p>
            </div>

            <div class="flex flex-col gap-3 mb-6 card-entrance" style="position: relative; z-index: 50;">

                <div class="flex items-center justify-between gap-3">
                    <form class="modern-switcher control-pill-switcher" id="switcher-waifu">
                        <label>
                            <input type="radio" name="sw-waifu" value="grid" checked onchange="changeWaifuView('grid')">
                            <span class="text text-xs sm:text-sm font-extrabold">GRID</span>
                        </label>
                        <label>
                            <input type="radio" name="sw-waifu" value="list" onchange="changeWaifuView('list')">
                            <span class="text text-xs sm:text-sm font-extrabold">LIST</span>
                        </label>
                        <div class="layer"></div>
                    </form>

                    <button onclick="openWaifuModal()"
                        class="hidden sm:flex btn-glass-primary control-pill-btn items-center gap-2 text-[11px] h-[44px] px-6 shadow-lg shadow-purple-500/20">
                        <span class="font-extrabold">+ TAMBAH WAIFU</span>
                    </button>
                </div>

                <div id="waifu-sub-controls"
                    class="bg-white/5 p-2.5 rounded-[28px] border border-white/10 flex items-center shadow-inner overflow-visible">
                </div>

                <button onclick="openWaifuModal()"
                    class="flex sm:hidden btn-glass-primary control-pill-btn items-center justify-center gap-2 text-[11px] py-3.5 w-full shadow-lg shadow-purple-500/10">
                    <span class="font-extrabold">+ TAMBAH WAIFU</span>
                </button>
            </div>

            <div id="waifu-list" class="grid gap-4 mt-4" style="position: relative; z-index: 1;"></div>

            <div id="waifu-empty" class="text-center py-14 px-4 text-gray-500 hidden">
                <div id="waifu-empty-icon" class="text-5xl mb-3">💔</div>
                <p id="waifu-empty-text" class="text-sm font-medium">Belum ada waifu. Tambah sekarang!</p>
                <button id="waifu-empty-reset-btn" type="button" onclick="resetWaifuFilters()"
                    class="hidden mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-extrabold border border-purple-400/35 bg-white/5 hover:bg-white/10 transition"
                    style="color: var(--text-main);">
                    ↺ Reset Filter
                </button>
            </div>

            <div class="pagination-toolbar mt-10 border-t border-white/5 pt-6">
                <div class="pagination-per-page flex items-center gap-2">
                    <span class="text-xs text-gray-500">Tampilkan:</span>
                    <select onchange="changePerPage('waifu', this.value)" class="glass-input !py-1 !px-2 !w-20 text-xs">
                        <option value="10" selected>10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
                <div id="waifu-pagination-controls" class="pagination-controls-host"></div>
            </div>
        </div>

    </main>

    <!-- ===== ANIME MODAL ===== -->
    <div id="anime-modal" class="modal-overlay" onclick="closeAnimeModal(event)">
        <div class="modal-box">
            <h3 id="anime-modal-title" class="text-purple-200" style="font-family: 'Nunito', sans-serif;">Tambah Anime
            </h3>

            <div class="lg-modal-stack">
                <!-- Grup 1: Pencarian API -->
                <div class="lg-modal-group mb-5"
                    style="background: rgba(124,58,237,0.1); border: 1px solid rgba(124,58,237,0.2);">
                    <label class="label">🔍 Cari Anime</label>
                    <div class="flex gap-2">
                        <input type="text" id="api-search" class="glass-input text-sm"
                            placeholder="Cari judul anime...">
                        <button type="button" onclick="searchAnimeAPI()"
                            class="btn-primary text-sm whitespace-nowrap px-4">Cari</button>
                    </div>
                    <p class="text-[10px] text-pink-400/60 mt-2 italic">Tips: Jika judul tidak muncul, isi manual pada
                        form di bawah.</p>
                    <div id="search-loading" class="text-xs text-purple-400 mt-2 hidden">⏳ Mencari...</div>
                    <div id="search-results-list" class="mt-3 space-y-1 hidden max-h-60 overflow-y-auto"></div>
                </div>

                <div id="anime-modal-chars-wrap" class="anime-char-section is-modal-preview hidden">
                    <div class="anime-char-header">
                        <span class="anime-char-title">👥 Karakter di Anime Ini</span>
                        <span id="anime-modal-chars-count" class="anime-char-count">0</span>
                    </div>
                    <div id="anime-modal-chars-list" class="anime-char-strip"></div>
                </div>

                <form id="anime-form" onsubmit="submitAnime(event)" class="lg-modal-stack">
                    <input type="hidden" id="anime-id" value="">
                    <input type="hidden" id="anime-mal-id" value="">
                    <input type="hidden" id="anime-gambar-existing" value="">

                    <!-- Grup 2: Informasi Utama -->
                    <div class="lg-modal-group grid grid-cols-2 gap-3">
                        <div class="col-span-2">
                            <label class="label">Judul Anime *</label>
                            <input type="text" id="anime-judul" class="glass-input" placeholder="Judul anime..."
                                required>
                        </div>
                        <div class="col-span-2">
                            <label class="label">Genre (Pisahkan dengan koma)</label>
                            <input type="text" id="anime-genres" class="glass-input"
                                placeholder="Action, Adventure, Fantasy...">
                        </div>
                        <div>
                            <label class="label">Eps Ditonton</label>
                            <input type="number" id="anime-eps-nonton" class="glass-input" placeholder="0" min="0" oninput="clampWatchedEpisodes()">
                        </div>
                        <div>
                            <label class="label">Total Episode <span class="text-[10px] opacity-60 font-normal">(dari API)</span></label>
                            <input type="number" id="anime-eps-total" class="glass-input opacity-75 cursor-not-allowed" placeholder="0" min="0" readonly title="Diambil otomatis dari API">
                        </div>
                        <div class="col-span-2">
                            <label class="label">Status</label>
                            <select id="anime-status" class="glass-input">
                                <option value="plan_to_watch">Plan to Watch</option>
                                <option value="watching">Watching</option>
                                <option value="completed">Completed</option>
                                <option value="on_hold">On Hold</option>
                                <option value="dropped">Dropped</option>
                            </select>
                        </div>
                    </div>

                    <!-- Grup 3: Media / Gambar -->
                    <div class="lg-modal-group">
                        <label class="label">Gambar</label>
                        <div class="flex items-center gap-3">
                            <img id="anime-img-preview" src="" alt="" class="img-preview hidden">
                            <div class="flex-1 space-y-2 min-w-0">
                                <input type="text" id="anime-gambar-url" class="glass-input text-sm"
                                    placeholder="URL gambar (dari API atau manual)">
                                <div class="text-xs text-gray-500 text-center">— atau —</div>
                                <input type="file" id="anime-gambar-file" class="text-xs text-gray-400 w-full"
                                    accept="image/*" onchange="previewAnimeImg(this)">
                            </div>
                        </div>
                    </div>

                    <div class="lg-modal-footer">
                        <button type="button" onclick="closeAnimeModal()" class="lg-modal-cancel">Batal</button>
                        <button type="submit" class="btn-primary lg-modal-submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===== WAIFU MODAL ===== -->
    <div id="waifu-modal" class="modal-overlay" onclick="closeWaifuModal(event)">
        <div class="modal-box">
            <h3 id="waifu-modal-title" class="text-purple-200" style="font-family: 'Nunito', sans-serif;">Tambah Waifu
            </h3>

            <div class="lg-modal-stack">
                <!-- Grup 1: Pencarian API -->
                <div class="lg-modal-group mb-5"
                    style="background: rgba(236,72,153,0.1); border: 1px solid rgba(236,72,153,0.2);">
                    <label class="label">🔍 Cari Waifu</label>
                    <div class="flex gap-2">
                        <input type="text" id="api-search-waifu" class="glass-input text-sm"
                            placeholder="Ketik nama waifu/karakter...">
                        <button type="button" onclick="searchWaifuAPI()"
                            class="btn-primary text-sm whitespace-nowrap px-4"
                            style="background: linear-gradient(135deg, #ec4899, #be185d);">Cari</button>
                    </div>
                    <p class="text-[10px] text-pink-400/60 mt-2 italic">Tips: Jika karakter tidak muncul, bisa mengisi
                        Nama & Asal secara manual di bawah.</p>
                    <div id="search-waifu-loading" class="text-xs text-pink-400 mt-2 hidden">⏳ Mencari...</div>
                    <div id="search-waifu-results-list" class="mt-3 space-y-1 hidden max-h-60 overflow-y-auto"></div>
                </div>

                <form id="waifu-form" onsubmit="submitWaifu(event)" class="lg-modal-stack">
                    <input type="hidden" id="waifu-id" value="">
                    <input type="hidden" id="waifu-pict-existing" value="">
                    <input type="hidden" id="waifu-art-existing" value="">

                    <!-- Grup 2: Informasi Utama -->
                    <div class="lg-modal-group grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label class="label">Nama Karakter *</label>
                            <input type="text" id="waifu-nama" class="glass-input" placeholder="Contoh: Lilith"
                                required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label">Asal (Anime / Game / Manga)</label>
                            <input type="text" id="waifu-anime" class="glass-input"
                                placeholder="Contoh: The Nonexistence of You and Me">
                            <div id="waifu-anime-sequels-wrap" class="flex flex-wrap gap-1.5 mt-2 hidden"></div>
                        </div>
                        <div>
                            <label class="label">Umur</label>
                            <input type="text" id="waifu-umur" class="glass-input" placeholder="17...">
                        </div>
                        <div class="flex flex-col justify-end">
                            <label class="label">Status Favorit</label>
                            <label for="waifu-is-fav" class="lg-fav-check-pill">
                                <input type="checkbox" id="waifu-is-fav" class="w-4 h-4 accent-pink-500 flex-shrink-0">
                                <span class="text-xs sm:text-sm text-pink-300 font-semibold select-none">💕 Jadikan
                                    Waifu Favorit</span>
                            </label>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label">Bio</label>
                            <textarea id="waifu-bio" class="glass-input resize-none" rows="3"
                                placeholder="Ceritakan tentang waifu ini..."></textarea>
                        </div>
                    </div>

                    <!-- Grup 3: Media / Foto Profil & Galeri ART -->
                    <div class="lg-modal-group space-y-4">
                        <div>
                            <label class="label">Foto Profil Utama</label>
                            <div class="flex items-center gap-3">
                                <img id="waifu-pict-preview" src="" class="img-preview hidden" alt="">
                                <div class="flex-1 space-y-2 min-w-0">
                                    <input type="file" id="waifu-pict-file" class="text-xs text-gray-400 w-full"
                                        accept="image/*" onchange="previewWaifuPict(this)">
                                    <button type="button" id="btn-revert-official" onclick="revertToOfficial()"
                                        class="text-[10px] bg-pink-500/20 text-pink-300 border border-pink-400/30 px-2.5 py-1 rounded-full hidden">
                                        ⏪ Gunakan Gambar Official
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="gallery-management-section" class="border-t border-white/10 pt-4 hidden">
                            <label class="label">Galeri ART (Tanpa Limit)</label>
                            <div id="modal-gallery-list" class="grid grid-cols-4 gap-2 mb-3"></div>
                            <input type="file" id="add-art-file" class="hidden" accept="image/*"
                                onchange="uploadToGallery()">
                            <button type="button" onclick="document.getElementById('add-art-file').click()"
                                class="w-full py-2.5 border-2 border-dashed border-white/10 rounded-2xl text-xs text-gray-500 hover:border-purple-500/50">
                                + Tambah Foto ART Baru
                            </button>
                        </div>
                    </div>

                    <div class="lg-modal-footer">
                        <button type="button" onclick="closeWaifuModal()" class="lg-modal-cancel">Batal</button>
                        <button type="submit" class="btn-primary lg-modal-submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Gallery Lightbox -->
    <div id="lightbox" class="modal-overlay" onclick="document.getElementById('lightbox').classList.remove('open')"
        style="cursor: zoom-out;">
        <img id="lightbox-img" src="" alt=""
            style="max-width: 90vw; max-height: 90vh; object-fit: contain; border-radius: 12px;">
    </div>

    <!-- Toast -->
    <div id="toast-container"></div>




    <!-- Service Worker Register -->
    <script> //Dari sini nambahnya

        // index.php — Tambahkan Logika Swipe Navigasi Sequential

        let touchstartX = 0;
        let touchendX = 0;
        let touchstartY = 0;
        let touchendY = 0;
        let ignorePageSwipeGesture = false;
        let modalScrollLockY = 0;
        let forceTopOnNextModalUnlock = false;

        function lockBodyScroll() {
            if (document.body.classList.contains('modal-open')) return;
            modalScrollLockY = window.scrollY || window.pageYOffset || 0;
            document.documentElement.classList.add('modal-open');
            document.body.classList.add('modal-open');
            document.body.style.top = `-${modalScrollLockY}px`;
        }

        function unlockBodyScroll() {
            if (!document.body.classList.contains('modal-open')) return;

            const mustGoTop = forceTopOnNextModalUnlock;
            forceTopOnNextModalUnlock = false;

            const savedY = Math.abs(parseInt(document.body.style.top || '0', 10)) || modalScrollLockY || 0;

            document.documentElement.classList.remove('modal-open');
            document.body.classList.remove('modal-open');
            document.body.style.top = '';

            if (mustGoTop) {
                window.scrollTo(0, 0);
                // Double force untuk memastikan browser tidak restore posisi lama
                setTimeout(() => window.scrollTo(0, 0), 0);
                setTimeout(() => window.scrollTo(0, 0), 50);
            } else {
                window.scrollTo(0, savedY);
            }
        }

        function syncModalScrollLock() {
            const hasOpenModal = !!document.querySelector('.modal-overlay.open');
            if (hasOpenModal) {
                lockBodyScroll();
            } else {
                unlockBodyScroll();
            }
        }

        // Urutan halaman agar navigasi berurutan (Sequential)
        const pageOrder = ['dashboard', 'anime', 'waifu'];

        function shouldIgnoreGlobalPageSwipe(target) {
            if (!target || typeof target.closest !== 'function') return false;
            return !!target.closest('[data-prevent-page-swipe], .pagination-numbers');
        }

        function handleGesture() {
            if (document.querySelector('.modal-overlay.open')) return;
            const swipeDistance = touchendX - touchstartX;
            const verticalDistance = Math.abs(touchendY - touchstartY);

            // Syarat swipe: Jarak horizontal cukup jauh DAN tidak terlalu miring ke atas/bawah
            if (Math.abs(swipeDistance) > 70 && verticalDistance < 50) {
                const currentPage = document.querySelector('.page.active').id.replace('page-', '');
                const currentIndex = pageOrder.indexOf(currentPage);

                if (swipeDistance < 0) {
                    // SWIPE KIRI -> Ke halaman berikutnya (Next)
                    if (currentIndex < pageOrder.length - 1) {
                        showPage(pageOrder[currentIndex + 1]);
                    }
                } else {
                    // SWIPE KANAN -> Ke halaman sebelumnya (Prev)
                    if (currentIndex > 0) {
                        showPage(pageOrder[currentIndex - 1]);
                    }
                }
            }
        }

        // Hanya pasang event listener jika di perangkat mobile
        if (window.innerWidth < 640) {
            document.addEventListener('touchstart', e => {
                if (document.querySelector('.modal-overlay.open')) return;
                ignorePageSwipeGesture = shouldIgnoreGlobalPageSwipe(e.target);
                touchstartX = e.changedTouches[0].screenX;
                touchstartY = e.changedTouches[0].screenY;
            }, { passive: true });

            document.addEventListener('touchend', e => {
                if (document.querySelector('.modal-overlay.open')) return;
                if (ignorePageSwipeGesture) {
                    ignorePageSwipeGesture = false;
                    return;
                }
                touchendX = e.changedTouches[0].screenX;
                touchendY = e.changedTouches[0].screenY;
                handleGesture();
            }, { passive: true });

            document.addEventListener('touchcancel', () => {
                ignorePageSwipeGesture = false;
            }, { passive: true });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const modalObserver = new MutationObserver((mutations) => {
                let shouldSync = false;
                for (const mutation of mutations) {
                    const target = mutation.target;
                    if (target && target.nodeType === 1 && target.classList && target.classList.contains('modal-overlay')) {
                        shouldSync = true;
                        break;
                    }
                }
                if (shouldSync) syncModalScrollLock();
            });

            modalObserver.observe(document.body, { attributes: true, subtree: true, attributeFilter: ['class'] });

            syncModalScrollLock();
        });

        // index.php — Tambahkan variabel state baru
        let animeSort = { field: 'id', order: 'desc' };

        /* index.php — Tambahkan variabel state Waifu */
        let waifuSort = { field: 'id', order: 'desc' };
        let animeSearchQuery = '';
        let waifuSearchQuery = '';
        let animeFavTimestamps = {};
        let waifuFavTimestamps = {};
        let favOrderModes = { waifu: 'auto', anime: 'auto' };
        let favCustomOrders = { waifu: [], anime: [] };
        let favOrderMode = 'auto';
        let currentFavType = '';
        let sortableInstance = null;

        function loadFavTimestamps() {
            try {
                const savedWaifu = localStorage.getItem('waifuFavTimestamps');
                const savedAnime = localStorage.getItem('animeFavTimestamps');
                waifuFavTimestamps = savedWaifu ? JSON.parse(savedWaifu) : {};
                animeFavTimestamps = savedAnime ? JSON.parse(savedAnime) : {};
            } catch (e) {
                waifuFavTimestamps = {};
                animeFavTimestamps = {};
            }
        }

        function saveFavTimestamps() {
            localStorage.setItem('waifuFavTimestamps', JSON.stringify(waifuFavTimestamps));
            localStorage.setItem('animeFavTimestamps', JSON.stringify(animeFavTimestamps));
        }

        function getFavAddedTime(type, id) {
            const source = (type === 'anime') ? allAnimes : allWaifus;
            const item = Array.isArray(source) ? source.find(entry => String(entry.id) === String(id)) : null;
            if (item && item.fav_marked_at) {
                const dbTime = new Date(item.fav_marked_at).getTime();
                if (!Number.isNaN(dbTime)) return dbTime;
            }

            const key = String(id);
            if (type === 'anime') return Number(animeFavTimestamps[key] || 0);
            return Number(waifuFavTimestamps[key] || 0);
        }

        function getFavOrderMode(type) {
            return favOrderModes[type] === 'manual' ? 'manual' : 'auto';
        }

        async function loadFavModesFromServer() {
            try {
                const res = await fetch('api.php?action=get_fav_modes');
                const data = await res.json();
                if (data && data.success && data.modes) {
                    favOrderModes = {
                        waifu: data.modes.waifu === 'manual' ? 'manual' : 'auto',
                        anime: data.modes.anime === 'manual' ? 'manual' : 'auto'
                    };
                    localStorage.setItem('favOrderModes', JSON.stringify(favOrderModes));
                }
            } catch (e) {
                // fallback ke localStorage yang sudah ada
            }
        }

        async function saveFavModeToServer(type, mode) {
            try {
                await fetch(`api.php?action=set_fav_mode&type=${encodeURIComponent(type)}&mode=${encodeURIComponent(mode)}`);
                markLocalSyncChange('settings');
            } catch (e) {
                // biarkan local mode tetap jalan
            }
        }

        function sortByCustomOrder(items, type) {
            const dbSorted = [...items].sort((a, b) => {
                const orderA = Number(a?.sort_order || 0);
                const orderB = Number(b?.sort_order || 0);
                const rankA = orderA > 0 ? orderA : Number.MAX_SAFE_INTEGER;
                const rankB = orderB > 0 ? orderB : Number.MAX_SAFE_INTEGER;
                if (rankA !== rankB) return rankA - rankB;
                return Number(b?.id || 0) - Number(a?.id || 0);
            });

            if (dbSorted.some(item => Number(item?.sort_order || 0) > 0)) {
                return dbSorted;
            }

            const currentIds = items.map(item => String(item.id));
            const currentSet = new Set(currentIds);
            const savedOrder = Array.isArray(favCustomOrders[type]) ? favCustomOrders[type].map(String) : [];

            const keptOrder = savedOrder.filter(id => currentSet.has(id));
            const keptSet = new Set(keptOrder);
            const newItems = currentIds.filter(id => !keptSet.has(id));
            const nextOrder = [...keptOrder, ...newItems];

            if (JSON.stringify(savedOrder) !== JSON.stringify(nextOrder)) {
                favCustomOrders[type] = nextOrder;
                localStorage.setItem('favCustomOrders', JSON.stringify(favCustomOrders));
            }

            const orderMap = new Map(nextOrder.map((id, idx) => [id, idx]));
            return [...items].sort((a, b) => {
                const posA = orderMap.has(String(a.id)) ? orderMap.get(String(a.id)) : Number.MAX_SAFE_INTEGER;
                const posB = orderMap.has(String(b.id)) ? orderMap.get(String(b.id)) : Number.MAX_SAFE_INTEGER;
                if (posA !== posB) return posA - posB;
                return Number(b.id || 0) - Number(a.id || 0);
            });
        }

        function initFavOrderMode() {
            try {
                const savedModes = localStorage.getItem('favOrderModes');
                const savedOrders = localStorage.getItem('favCustomOrders');
                if (savedModes) {
                    const parsed = JSON.parse(savedModes);
                    favOrderModes = {
                        waifu: parsed?.waifu === 'manual' ? 'manual' : 'auto',
                        anime: parsed?.anime === 'manual' ? 'manual' : 'auto'
                    };
                } else {
                    const legacyMode = localStorage.getItem('favOrderMode') === 'manual' ? 'manual' : 'auto';
                    favOrderModes = { waifu: legacyMode, anime: legacyMode };
                    localStorage.setItem('favOrderModes', JSON.stringify(favOrderModes));
                }

                if (savedOrders) {
                    const parsedOrders = JSON.parse(savedOrders);
                    favCustomOrders = {
                        waifu: Array.isArray(parsedOrders?.waifu) ? parsedOrders.waifu : [],
                        anime: Array.isArray(parsedOrders?.anime) ? parsedOrders.anime : []
                    };
                }
            } catch (e) {
                favOrderModes = { waifu: 'auto', anime: 'auto' };
                favCustomOrders = { waifu: [], anime: [] };
                localStorage.setItem('favOrderModes', JSON.stringify(favOrderModes));
                localStorage.setItem('favCustomOrders', JSON.stringify(favCustomOrders));
            }

            favOrderMode = getFavOrderMode('waifu');
        }

        function setFavOrderMode(mode, shouldRefreshList = true, targetType = currentFavType) {
            if (!targetType) return;

            favOrderModes[targetType] = mode;
            favOrderMode = mode;
            localStorage.setItem('favOrderModes', JSON.stringify(favOrderModes));
            localStorage.setItem('favOrderMode', mode);
            saveFavModeToServer(targetType, mode);

            // Trigger visual sinkronisasi radio
            const radio = document.querySelector(`input[name="sw-fav"][value="${mode}"]`);
            if (radio && !radio.checked) { radio.checked = true; radio.dispatchEvent(new Event('change')); }

            const ctrl = document.getElementById('manual-controls');
            if (mode === 'auto') {
                ctrl?.classList.add('hidden');
                toggleDragMode(false);
            } else {
                ctrl?.classList.remove('hidden');
            }

            if (shouldRefreshList && currentFavType === targetType) showFavoritesList(targetType);
            loadDashboard();
        }

        function showFavoritesList(type) {
            currentFavType = type; // Kunci agar mode drag tahu kategori mana
            const modal = document.getElementById('favorites-list-modal');
            const title = document.getElementById('fav-modal-title');
            const content = document.getElementById('fav-modal-content');

            // Sinkronkan tombol opsi dengan pilihan di localStorage
            const currentMode = getFavOrderMode(type);
            setFavOrderMode(currentMode, false, type);

            let favs = (type === 'waifu') ? allWaifus.filter(w => w.is_fav == 1) : allAnimes.filter(a => a.is_fav == 1);

            if (currentMode === 'auto') {
                favs.sort((a, b) => {
                    const favTimeA = getFavAddedTime(type, a.id);
                    const favTimeB = getFavAddedTime(type, b.id);

                    if (favTimeA !== favTimeB) return favTimeB - favTimeA;

                    const idA = Number(a?.id || 0);
                    const idB = Number(b?.id || 0);
                    return idB - idA;
                });
            } else {
                favs = sortByCustomOrder(favs, type);
            }

            if (title) title.innerHTML = (type === 'waifu') ? '💕 Semua Waifu Favorit' : '⭐ Semua Anime Favorit';
            if (content) {
                content.innerHTML = favs.length
                    ? favs.map(item => renderSimpleFavCard(item, type)).join('')
                    : '<p class="text-gray-500 col-span-full text-center py-10">Belum ada favorit.</p>';
            }

            modal?.classList.add('open');
        }

        function renderSimpleFavCard(item, type) {
            const id = item.id;
            const nama = type === 'waifu' ? item.nama : item.judul;
            const rawPict = type === 'waifu'
                ? (item.pict_path || item.official_pict_url || item.art_path || '')
                : (item.gambar_path || '');
            const pict = resolveMediaUrl(rawPict || '');

            const clickAction = type === 'waifu' ? `showWaifuDetail(${id})` : `showAnimeDetail(${id})`;

            return `
                <div data-id="${id}" data-fav-type="${type}" class="glass-card p-3 cursor-pointer group hover:border-pink-500/50 relative" onclick="${clickAction}" onmouseenter="glareIn(this)" onmouseleave="glareOut(this)" ontouchstart="glareIn(this)" ontouchend="glareOut(this)" ontouchcancel="glareOut(this)">
                    <div class="glare-overlay"></div>
                    <div class="card-image-wrap aspect-square mb-2 overflow-hidden rounded-lg relative bg-black/20">
                        <img src="${pict}" data-base-src="${pict}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110 opacity-0" loading="lazy" decoding="async" onload="handleCardImageLoad(this)" onerror="handleCardImageError(this)">
                        <div class="card-image-loading absolute inset-0 flex items-center justify-center">
                            <div class="h-7 w-7 rounded-full border-4 border-purple-300/20 border-t-purple-300 animate-spin"></div>
                        </div>
                    </div>
                    <p class="fav-card-title text-xs font-bold text-white text-center">${escHtml(nama)}${type === 'waifu' && Number(item.is_fav) === 1 ? ' ❤️' : ''}</p>
                </div>`;
        }

        // index.php — Ganti fungsi ini agar arah awal selalu benar
        // index.php — Update baris 585
        function changeSortField(field) {
            animeSort.field = field;

            if (field === 'judul') {
                animeSort.order = 'asc'; // Nama defaultnya A-Z
            } else {
                animeSort.order = 'desc'; // Tanggal & Favorit defaultnya Terbaru (↓)
            }

            const fieldLabel = field === 'judul'
                ? 'Nama (A-Z)'
                : (field === 'is_fav' ? 'Favorit Dahulu' : 'Terakhir Ditambah');
            showToast(`Urutan Anime: ${fieldLabel}`);

            updateSortVisual();
            renderAnimes();
        }

        function toggleSortOrder() {
            animeSort.order = animeSort.order === 'desc' ? 'asc' : 'desc';
            updateSortVisual();

            // Toast keterangan agar Senpai tidak bingung
            let msg = "";
            if (animeSort.field === 'judul') {
                msg = animeSort.order === 'asc' ? "A ke Z" : "Z ke A";
            } else {
                msg = animeSort.order === 'desc' ? "Terbaru ke Terlama" : "Terlama ke Terbaru";
            }
            showToast(`Urutan: ${msg}`);
            renderAnimes();
        }

        /* index.php — Perbaikan Sinkronisasi Visual Panah */
        function updateSortVisual() {
            const sortIcon = document.getElementById('sort-icon');
            if (!sortIcon) return;

            // Logic: Nama (A-Z=asc=↓), Lainnya (Newest=desc=↓)
            if (animeSort.field === 'judul') {
                sortIcon.textContent = animeSort.order === 'asc' ? '↓' : '↑';
            } else {
                sortIcon.textContent = animeSort.order === 'desc' ? '↓' : '↑';
            }
        }

        // Hanya ada satu deklarasi di sini

        function instantSearchAnime(query) {
            animeSearchQuery = String(query || '').toLowerCase();
            const clr = document.getElementById('anime-search-clear-btn');
            if (clr) clr.classList.toggle('hidden', !animeSearchQuery);
            animeState.page = 1;
            renderAnimes();
        }

        function clearAnimeSearch() {
            const inp = document.getElementById('anime-search-input');
            if (inp) {
                inp.value = '';
                inp.focus();
            }
            instantSearchAnime('');
        }

        function instantSearchWaifu(query) {
            waifuSearchQuery = String(query || '').toLowerCase();
            const clr = document.getElementById('waifu-search-clear-btn');
            if (clr) clr.classList.toggle('hidden', !waifuSearchQuery);
            waifuState.page = 1;
            renderWaifus();
        }

        function clearWaifuSearch() {
            const inp = document.getElementById('waifu-search-input');
            if (inp) {
                inp.value = '';
                inp.focus();
            }
            instantSearchWaifu('');
        }

        function setFavCardInteraction(activeDrag) {
            const content = document.getElementById('fav-modal-content');
            if (!content) return;

            const cards = content.querySelectorAll('[data-id]');
            cards.forEach(card => {
                if (activeDrag) {
                    if (!card.dataset.onclickBackup) {
                        card.dataset.onclickBackup = card.getAttribute('onclick') || '';
                    }
                    card.removeAttribute('onclick');
                } else {
                    const backup = card.dataset.onclickBackup || '';
                    if (backup) card.setAttribute('onclick', backup);
                    delete card.dataset.onclickBackup;
                }
            });
        }

        function destroySortableInstance() {
            if (!sortableInstance) return;
            try {
                sortableInstance.destroy();
            } catch (e) {
                // Abaikan error destroy ganda
            }
            sortableInstance = null;
        }

        function applyCustomOrderToLocalData(type, orderedIds) {
            if (!Array.isArray(orderedIds) || !orderedIds.length) return;

            const orderMap = new Map(orderedIds.map((id, idx) => [String(id), idx + 1]));
            const target = type === 'anime' ? allAnimes : allWaifus;

            target.forEach(item => {
                const key = String(item.id);
                if (orderMap.has(key)) {
                    item.sort_order = orderMap.get(key);
                }
            });
        }

        /**
         * ensureSortableLoaded — Guard Definitif untuk Bug "Sortable undefined setelah Cache"
         *
         * Masalah: Meski SW tidak intercept jsdelivr, ada edge case di mana script
         * gagal dieksekusi saat pertama kali (race condition saat SW baru mengambil alih,
         * atau browser cache corrupt, dll.). Fungsi ini memastikan Sortable SELALU tersedia
         * sebelum digunakan, dengan cara me-reload script secara dinamis jika perlu.
         */
        function ensureSortableLoaded() {
            // Jika Sortable sudah ada, langsung resolve
            if (typeof Sortable !== 'undefined') {
                return Promise.resolve(true);
            }

            console.warn('[DAD] Sortable tidak ditemukan, memuat ulang secara dinamis...');

            return new Promise((resolve) => {
                // Hapus script tag lama jika ada (untuk memaksa reload bersih)
                const oldScript = document.querySelector('script[src*="sortablejs"]');
                if (oldScript) oldScript.remove();

                const script = document.createElement('script');
                // Tambah timestamp agar browser tidak pakai cache HTTP yang rusak
                script.src = `https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js?_r=${Date.now()}`;
                script.onload = () => {
                    console.log('[DAD] Sortable berhasil dimuat ulang!');
                    resolve(typeof Sortable !== 'undefined');
                };
                script.onerror = () => {
                    console.error('[DAD] Gagal memuat Sortable. Periksa koneksi internet.');
                    resolve(false);
                };
                document.head.appendChild(script);
            });
        }

        function toggleDragMode(active) {
            const content = document.getElementById('fav-modal-content');
            const saveBtn = document.getElementById('btn-save-drag');
            const editBtn = document.getElementById('btn-edit-drag');

            if (active) {
                saveBtn.classList.remove('hidden');
                editBtn.classList.add('hidden');
                content.classList.add('drag-active');
                setFavCardInteraction(true);

                // ── GUARD: Pastikan Sortable tersedia sebelum pakai ───────
                ensureSortableLoaded().then(function (isReady) {
                    if (!isReady) {
                        toastManager.add({
                            title: 'Gagal memuat fitur Drag',
                            description: 'Hubungkan ke internet lalu coba lagi.',
                            type: 'error'
                        });
                        // Rollback UI
                        saveBtn.classList.add('hidden');
                        editBtn.classList.remove('hidden');
                        content.classList.remove('drag-active');
                        setFavCardInteraction(false);
                        return;
                    }

                    // ── Buat instance Sortable baru ───────────────────────
                    destroySortableInstance();
                    const _modalScrollBox = document.querySelector('#favorites-list-modal .modal-box');

                    sortableInstance = new Sortable(content, {
                        animation: 200,
                        ghostClass: 'sortable-ghost',
                        chosenClass: 'sortable-chosen',
                        dragClass: 'sortable-drag',

                        // forceFallback: wajib true — HTML5 DnD tidak support touch
                        forceFallback: true,
                        // fallbackOnBody: ghost di-append ke <body> → fix z-index di dalam modal
                        fallbackOnBody: true,
                        // fallbackTolerance: 3px — minimal movement sebelum drag tercatat
                        fallbackTolerance: 3,

                        // 150ms delay cukup untuk bedakan dari tap/scroll biasa
                        delay: 150,
                        delayOnTouchOnly: true,
                        touchStartThreshold: 5,

                        swapThreshold: 0.65,

                        scroll: true,
                        scrollSensitivity: 80,
                        scrollSpeed: 10,

                        // Bekukan scroll modal saat drag agar koordinat ghost akurat
                        onStart: function () {
                            if (_modalScrollBox) {
                                _modalScrollBox._dadSavedOverflow = _modalScrollBox.style.overflowY;
                                _modalScrollBox.style.overflowY = 'hidden';
                            }
                        },
                        onEnd: function () {
                            if (_modalScrollBox) {
                                _modalScrollBox.style.overflowY = _modalScrollBox._dadSavedOverflow || '';
                                delete _modalScrollBox._dadSavedOverflow;
                            }
                        }
                    });
                });

            } else {
                saveBtn.classList.add('hidden');
                editBtn.classList.remove('hidden');
                content.classList.remove('drag-active');
                destroySortableInstance();
                setFavCardInteraction(false);
            }
        }

        /* index.php — Perbaikan Fungsi Save */
        async function saveCustomOrder() {
            const content = document.getElementById('fav-modal-content');
            const cards = content.querySelectorAll('[data-id]');
            const orderedIds = Array.from(cards).map(card => card.dataset.id);

            if (!currentFavType) {
                showToast("Kategori favorit tidak ditemukan!", true);
                return;
            }

            if (!orderedIds.length) {
                showToast("Tidak ada urutan yang bisa disimpan.", true);
                return;
            }

            showToast("Menyimpan urutan...");

            try {
                const res = await fetch('api.php?action=update_fav_order', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ type: currentFavType, ids: orderedIds })
                });
                const data = await res.json();
                if (!data.success) throw new Error(data.message || 'Gagal menyimpan urutan');

                favCustomOrders[currentFavType] = orderedIds;
                localStorage.setItem('favCustomOrders', JSON.stringify(favCustomOrders));
                applyCustomOrderToLocalData(currentFavType, orderedIds);
                markLocalSyncChange(currentFavType);

                showToast("Urutan berhasil disimpan!");
                toggleDragMode(false);
                showFavoritesList(currentFavType);
                loadDashboard();
            } catch (e) {
                showToast("Gagal menyimpan urutan!", true);
            }
        }

        // Fungsi cerdas untuk menggantikan confirm() bawaan browser
        function showConfirmDialog(title, description, okText = 'Hapus', cancelText = 'Batal') {
            return new Promise((resolve) => {
                const modal = document.getElementById('confirm-modal');
                document.getElementById('confirm-title').textContent = title;
                document.getElementById('confirm-desc').textContent = description;

                const btnCancel = document.getElementById('confirm-cancel-btn');
                const btnOk = document.getElementById('confirm-ok-btn');

                btnOk.textContent = okText;
                btnCancel.textContent = cancelText;

                // Fungsi bersih-bersih setelah tombol diklik
                const cleanup = () => {
                    modal.classList.remove('open');
                    btnCancel.onclick = null;
                    btnOk.onclick = null;
                };

                btnCancel.onclick = () => { cleanup(); resolve(false); };
                btnOk.onclick = () => { cleanup(); resolve(true); };

                modal.classList.add('open');
            });
        }

        // --- TOAST MANAGER ---
        const toastManager = {
            updateStack: function (container) {
                const activeToasts = Array.from(container.querySelectorAll('.toast-item:not(.hide)')).reverse();
                activeToasts.forEach((item, index) => {
                    const stackIndex = Math.min(index, 4);
                    item.style.setProperty('--stack-index', String(stackIndex));
                    item.style.zIndex = String(100 - stackIndex);
                });
            },
            add: function ({ title, description, type = 'info', duration = 4000 }) {
                const container = document.getElementById('toast-container');
                if (!container) return;

                const toast = document.createElement('div');
                toast.className = `toast-item ${type}`;

                // Tentukan Ikon berdasarkan Tipe
                let icon = 'ℹ️';
                if (type === 'success') icon = '✅';
                if (type === 'error') icon = '❌';
                if (type === 'warning') icon = '⚠️';

                toast.innerHTML = `
                        <div class="toast-title">${icon} ${title}</div>
                        ${description ? `<div class="toast-desc">${description}</div>` : ''}
                    `;

                container.appendChild(toast);
                this.updateStack(container);

                // Animasi Masuk (Slide In)
                requestAnimationFrame(() => {
                    toast.classList.add('show');
                    this.updateStack(container);
                });

                // Animasi Keluar (Slide Out) lalu Hapus elemen
                setTimeout(() => {
                    toast.classList.remove('show');
                    toast.classList.add('hide');
                    this.updateStack(container);
                    setTimeout(() => {
                        toast.remove();
                        this.updateStack(container);
                    }, 400);
                }, duration);
            }
        };

        // Fallback untuk fungsi lama agar kodingan lain tidak error
        function showToast(msg) {
            toastManager.add({ title: "Info", description: msg, type: "info" });
        }


        // index.php — Fitur Scroll Mouse untuk mengubah angka Episode
        document.addEventListener('wheel', function (e) {
            // Bekerja saat input number aktif atau sedang diarahkan kursor (kecuali input readonly seperti Total Episode)
            const hovered = e.target && e.target.closest ? e.target.closest('input[type="number"]') : null;
            const input = (document.activeElement && document.activeElement.type === 'number')
                ? document.activeElement
                : hovered;
            if (input && input.type === 'number' && !input.readOnly && !input.disabled) {
                e.preventDefault();
                const step = parseFloat(input.step) || 1;
                const val = parseFloat(input.value) || 0;
                const minAttr = input.getAttribute('min');
                const minVal = (minAttr !== null && minAttr !== '') ? parseFloat(minAttr) : 0;
                const maxAttr = input.getAttribute('max');
                const maxVal = (maxAttr !== null && maxAttr !== '') ? parseFloat(maxAttr) : Infinity;

                let nextVal = (e.deltaY < 0) ? (val + step) : (val - step);
                nextVal = Math.max(minVal, Math.min(maxVal, nextVal));
                input.value = nextVal;

                // Beritahu sistem bahwa data berubah
                input.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }, { passive: false });
        //batas penambahan Swipe Navigation dan Service Worker

    </script>


    <!-- Main JS -->
    <script src="search_api.js?v=20261211a"></script>
    <script src="auth.js?v=20261209g"></script>



    <script>

        // index.php — Tambahkan variabel dan fungsi ini
        let lastKnownSync = { anime: null, waifu: null, settings: null };
        let autoSyncStarted = false;
        let autoSyncTimer = null;
        let isSyncChecking = false;
        let syncSnapshotReady = false;
        // index.php — Tambahkan fungsi ini
        function updateLocalSyncStatus(data) {
            if (data.last_anime !== undefined && data.last_anime !== null) lastKnownSync.anime = Number(data.last_anime);
            if (data.last_waifu !== undefined && data.last_waifu !== null) lastKnownSync.waifu = Number(data.last_waifu);
            if (data.last_settings !== undefined && data.last_settings !== null) lastKnownSync.settings = Number(data.last_settings);
        }

        function markLocalSyncChange(type) {
            if (!type) return;
            const current = Number(lastKnownSync[type] ?? 0);
            lastKnownSync[type] = current + 1;
        }

        const warmedImageSet = new Set();
        function warmImageCache(urls = []) {
            if (!Array.isArray(urls)) return;
            urls.forEach(raw => {
                const src = resolveMediaUrl(raw);
                if (!src || warmedImageSet.has(src)) return;
                warmedImageSet.add(src);
                const img = new Image();
                img.decoding = 'async';
                img.src = src;
            });
        }

        // Glare Hover Effect Functions
        function glareIn(el) {
            if (window.matchMedia && window.matchMedia('(hover: none)').matches) return;
            const overlay = el.querySelector('.glare-overlay');
            if (!overlay) return;
            overlay.style.transition = 'none';
            overlay.style.backgroundPosition = '-100% -100%, 0 0';
            void overlay.offsetWidth; // Force reflow
            overlay.style.transition = '1250ms ease';
            overlay.style.backgroundPosition = '100% 100%, 0 0';
        }

        function glareOut(el) {
            if (window.matchMedia && window.matchMedia('(hover: none)').matches) return;
            const overlay = el.querySelector('.glare-overlay');
            if (!overlay) return;
            overlay.style.transition = '1250ms ease';
            overlay.style.backgroundPosition = '-100% -100%, 0 0';
        }

        async function checkSyncNow() {
            if (document.hidden) return;
            if (document.body.classList.contains('auth-locked')) return;
            if (isSyncChecking) return;
            isSyncChecking = true;
            try {
                const res = await fetch('api.php?action=get_sync_status', { cache: 'no-store' });
                if (!res.ok) {
                    if (res.status === 401) {
                        window.dispatchEvent(new CustomEvent('vault-force-session-refresh'));
                    }
                    return;
                }
                const data = await res.json();
                let shouldRefreshFavoritesModal = false;
                const activePage = document.querySelector('.page.active')?.id || '';

                const remoteAnimeVersion = Number(data.last_anime ?? 0);
                const remoteWaifuVersion = Number(data.last_waifu ?? 0);
                const remoteSettingsVersion = Number(data.last_settings ?? 0);

                // Prevent initial double-render/flicker after first load.
                if (!syncSnapshotReady) {
                    lastKnownSync.anime = remoteAnimeVersion;
                    lastKnownSync.waifu = remoteWaifuVersion;
                    lastKnownSync.settings = remoteSettingsVersion;
                    syncSnapshotReady = true;
                    return;
                }

                const localAnimeVersion = Number(lastKnownSync.anime ?? 0);
                const localWaifuVersion = Number(lastKnownSync.waifu ?? 0);
                const localSettingsVersion = Number(lastKnownSync.settings ?? 0);

                const animeChanged = remoteAnimeVersion > localAnimeVersion;
                const waifuChanged = remoteWaifuVersion > localWaifuVersion;
                const settingsChanged = remoteSettingsVersion > localSettingsVersion;

                // Cek perubahan Anime
                if (animeChanged) {
                    console.log("🔄 Mendeteksi perubahan Anime, memperbarui...");
                    if (activePage === 'page-anime') await loadAnimes(true);
                    shouldRefreshFavoritesModal = true;
                }

                // Cek perubahan Waifu
                if (waifuChanged) {
                    console.log("🔄 Mendeteksi perubahan Waifu, memperbarui...");
                    if (activePage === 'page-waifu') await loadWaifus(true);
                    shouldRefreshFavoritesModal = true;
                }

                // Cek perubahan mode favorit & riwayat sinkron (BARU DITAMBAH / KUSTOM)
                if (settingsChanged) {
                    console.log("🔄 Mendeteksi perubahan pengaturan/sinkron, menyelaraskan...");
                    await loadFavModesFromServer();
                    if (typeof window.loadVaultSyncStateFromServer === 'function') {
                        await window.loadVaultSyncStateFromServer();
                    }
                    // Ask auth layer to refresh username/profile state across devices.
                    window.dispatchEvent(new CustomEvent('vault-force-session-refresh'));
                    shouldRefreshFavoritesModal = true;
                }

                if ((animeChanged || waifuChanged || settingsChanged) && activePage === 'page-dashboard') {
                    loadDashboard();
                }

                const favModal = document.getElementById('favorites-list-modal');
                if (shouldRefreshFavoritesModal && favModal && favModal.classList.contains('open') && currentFavType) {
                    showFavoritesList(currentFavType);
                }

                // Update state lokal
                lastKnownSync.anime = remoteAnimeVersion;
                lastKnownSync.waifu = remoteWaifuVersion;
                lastKnownSync.settings = remoteSettingsVersion;
            } catch (e) {
                // Abaikan error jika koneksi sedang tidak stabil
            } finally {
                isSyncChecking = false;
            }
        }

        async function initAutoSync() {
            if (document.body.classList.contains('auth-locked')) return;
            if (autoSyncStarted) return;
            autoSyncStarted = true;

            await checkSyncNow();

            autoSyncTimer = setInterval(checkSyncNow, 2500);

            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') {
                    checkSyncNow();
                }
            });

            window.addEventListener('focus', checkSyncNow);
        }

        // Panggil fungsi ini saat halaman pertama kali dimuat
        window.addEventListener('load', () => {
            initAutoSync();
        });

        // ============ STATE ============
        let allAnimes = [];
        let allWaifus = [];
        let currentFilter = 'all';
        let currentOfficialUrl = "";

        function forceViewportTop() {
            window.scrollTo({ top: 0, left: 0, behavior: 'auto' });
        }

        // ============ NAVIGATION ============
        // index.php — Ganti fungsi showPage kamu dengan versi cerdas ini
        /* index.php — Ganti fungsi showPage (Baris 633-662) */
        // Paksa selalu tampil dari atas saat pindah tab tanpa animasi/jitter
        function _pinViewportTopOnTabSwitch() {
            forceViewportTop();
            requestAnimationFrame(forceViewportTop);
            setTimeout(forceViewportTop, 60);
        }

        function showPage(name) {
            const pages = document.querySelectorAll('.page');
            const buttons = document.querySelectorAll('.tab-btn');
            const targetPage = document.getElementById('page-' + name);
            const currentPage = document.querySelector('.page.active');

            if (targetPage === currentPage) return;

            const pageOrder = ['dashboard', 'anime', 'waifu'];
            const currentIndex = pageOrder.indexOf(currentPage.id.replace('page-', ''));
            const targetIndex = pageOrder.indexOf(name);
            const directionClass = targetIndex > currentIndex ? 'slide-next' : 'slide-prev';

            pages.forEach(p => p.classList.remove('active', 'slide-next', 'slide-prev'));
            buttons.forEach(b => b.classList.remove('active'));

            targetPage.classList.add('active', directionClass);
            const tabBtn = document.getElementById('tab-' + name);
            if (tabBtn) tabBtn.classList.add('active');

            // Reset posisi viewport ke atas saat dan setelah tab aktif berganti
            _pinViewportTopOnTabSwitch();

            updateNavIndicator(name);

            // Pemicu Load Data
            if (name === 'anime') {
                loadAnimes();
                setAnimeControlMode('sort'); // Aktifkan mode urutan otomatis saat masuk
            } else if (name === 'waifu') {
                loadWaifus();
                renderWaifuSubControls();
            } else if (name === 'dashboard') {
                loadDashboard();
            }

            // Jaga tetap di atas setelah render awal konten halaman baru
            _pinViewportTopOnTabSwitch();
        }

        function updateNavIndicator(name) {
            // Nav indicator sudah diganti oleh bottom nav switcher layer
            // Tetap ada agar tidak error jika dipanggil dari tempat lain
            const btn = document.getElementById('tab-' + name);
            const indicator = document.getElementById('nav-indicator');
            if (btn && indicator) {
                indicator.style.width = btn.offsetWidth + 'px';
                indicator.style.left = btn.offsetLeft + 'px';
            }
        }

        // Inisialisasi posisi awal saat halaman dimuat
        window.addEventListener('load', () => {
            setTimeout(() => updateNavIndicator('dashboard'), 100);
        });

        // Update posisi jika layar di-resize (penting untuk Web ke HP)
        window.addEventListener('resize', () => {
            const activeTab = document.querySelector('.tab-btn.active');
            if (activeTab) {
                const name = activeTab.id.replace('tab-', '');
                updateNavIndicator(name);
            }
        });



        function handleCardImageLoad(img) {
            if (!img) return;
            const wrapper = img.closest('.card-image-wrap');
            const loader = wrapper ? wrapper.querySelector('.card-image-loading') : null;
            if (loader) loader.classList.add('hidden');
            img.style.opacity = '1';
        }

        function handleCardImageError(img) {
            if (!img) return;
            const wrapper = img.closest('.card-image-wrap');
            const loader = wrapper ? wrapper.querySelector('.card-image-loading') : null;
            if (loader) loader.classList.remove('hidden');
            img.style.opacity = '0';

            if (img.dataset.retryPending === '1') return;
            const baseSrc = img.dataset.baseSrc || '';
            if (!baseSrc) return;

            img.dataset.retryPending = '1';
            setTimeout(() => {
                img.dataset.retryPending = '0';
                const sep = baseSrc.includes('?') ? '&' : '?';
                img.src = `${baseSrc}${sep}retry=${Date.now()}`;
            }, 1200);
        }

        // ============ DASHBOARD ============
        /* index.php — Versi loadDashboard yang sudah dibersihkan */
        async function loadDashboard() {
            try {
                const [aRes, wRes] = await Promise.all([
                    fetch('api.php?action=get_animes'),
                    fetch('api.php?action=get_waifus')
                ]);
                const aData = await aRes.json();
                const wData = await wRes.json();

                allAnimes = aData.data || [];
                allWaifus = wData.data || [];
                warmImageCache(allAnimes.slice(0, 20).map(item => item.gambar_path));
                warmImageCache(allWaifus.slice(0, 20).map(item => item.pict_path || item.official_pict_url || item.art_path));

                const getLatestValue = (item) => {
                    if (item && item.updated_at) {
                        const updatedAt = new Date(item.updated_at).getTime();
                        if (!Number.isNaN(updatedAt)) return updatedAt;
                    }
                    if (item && item.created_at) {
                        const createdAt = new Date(item.created_at).getTime();
                        if (!Number.isNaN(createdAt)) return createdAt;
                    }
                    return Number(item?.id || 0);
                };

                // 1. Update Statistik
                document.getElementById('stat-total').textContent = allAnimes.length;
                document.getElementById('stat-completed').textContent = allAnimes.filter(a => a.status === 'completed').length;
                document.getElementById('stat-watching').textContent = allAnimes.filter(a => a.status === 'watching').length;
                document.getElementById('stat-waifus').textContent = allWaifus.length;

                const totalWatchedEps = allAnimes.reduce((sum, a) => sum + Math.max(0, Number(a.eps_nonton || 0)), 0);
                const statEpEl = document.getElementById('stat-episodes');
                if (statEpEl) statEpEl.textContent = totalWatchedEps.toLocaleString('id-ID');

                const statGenreEl = document.getElementById('stat-top-genre');
                if (statGenreEl) {
                    const genreRanks = typeof getAvailableAnimeGenres === 'function'
                        ? getAvailableAnimeGenres().slice().sort((a, b) => b.count - a.count || a.label.localeCompare(b.label))
                        : [];
                    if (genreRanks.length > 0) {
                        statGenreEl.textContent = genreRanks[0].label;
                        statGenreEl.title = `${genreRanks[0].label} (${genreRanks[0].count} anime)`;
                    } else {
                        statGenreEl.textContent = '-';
                        statGenreEl.title = 'Belum ada genre';
                    }
                }

                // 2. LOGIKA BACKGROUND & LIST WAIFU FAVORIT
                const favWaifus = allWaifus.filter(w => w.is_fav == 1);
                if (getFavOrderMode('waifu') === 'manual') {
                    const orderedWaifus = sortByCustomOrder(favWaifus, 'waifu');
                    favWaifus.splice(0, favWaifus.length, ...orderedWaifus);
                } else {
                    favWaifus.sort((a, b) => {
                        const favTimeA = getFavAddedTime('waifu', a.id);
                        const favTimeB = getFavAddedTime('waifu', b.id);
                        if (favTimeA !== favTimeB) return favTimeB - favTimeA;
                        return getLatestValue(b) - getLatestValue(a);
                    });
                }
                const bg = document.getElementById('waifu-bg');

                // Render Kartu Favorit
                const waifuFavContainer = document.getElementById('fav-waifu-list-dashboard');
                if (waifuFavContainer) {
                    waifuFavContainer.innerHTML = favWaifus.length
                        ? favWaifus.slice(0, 4).map(w => renderWaifuCard(w, 0)).join('')
                        : '<p class="text-gray-500 text-[10px] col-span-2 py-4 text-center">Belum ada favorit.</p>';
                }

                // FIX: Update Background (Cek pict_path ATAU official_pict_url)
                if (favWaifus.length > 0) {
                    const latestFav = favWaifus[0];
                    const imgPath = resolveMediaUrl(latestFav.pict_path || latestFav.official_pict_url);

                    if (imgPath) {
                        // Hanya update kalau sumber gambarnya berubah
                        if (!bg.src.includes(imgPath)) {
                            bg.src = imgPath;
                            bg.onload = () => bg.classList.add('active');
                        } else {
                            bg.classList.add('active');
                        }
                    }
                } else {
                    bg.classList.remove('active');
                }

                // 3. Render 4 Anime Favorit
                const favAnimes = allAnimes.filter(a => a.is_fav == 1);
                if (getFavOrderMode('anime') === 'manual') {
                    const orderedAnimes = sortByCustomOrder(favAnimes, 'anime');
                    favAnimes.splice(0, favAnimes.length, ...orderedAnimes);
                } else {
                    favAnimes.sort((a, b) => {
                        const favTimeA = getFavAddedTime('anime', a.id);
                        const favTimeB = getFavAddedTime('anime', b.id);
                        if (favTimeA !== favTimeB) return favTimeB - favTimeA;
                        return getLatestValue(b) - getLatestValue(a);
                    });
                }
                const animeFavContainer = document.getElementById('fav-anime-list-dashboard');
                if (animeFavContainer) {
                    animeFavContainer.innerHTML = favAnimes.length
                        ? favAnimes.slice(0, 4).map(a => renderAnimeCard(a, 0)).join('')
                        : '<p class="text-gray-500 text-[10px] col-span-2 py-4 text-center">Belum ada favorit.</p>';
                }

                // 4. Render 5 Anime Terbaru (berdasarkan waktu DITAMBAHKAN, bukan waktu diedit/disinkronkan)
                const getAddedValue = (item) => {
                    if (item && item.created_at) {
                        const createdAt = new Date(String(item.created_at).replace(' ', 'T')).getTime();
                        if (!Number.isNaN(createdAt)) return createdAt;
                    }
                    return 0;
                };
                const recent = [...allAnimes].sort((a, b) => {
                    const diff = getAddedValue(b) - getAddedValue(a);
                    return diff !== 0 ? diff : (Number(b?.id || 0) - Number(a?.id || 0));
                }).slice(0, 5);
                document.getElementById('recent-anime-list').innerHTML = recent.map(a => renderAnimeCard(a, 0)).join('');

                // Sembunyikan/Tampilkan tombol "Lihat Semua"
                document.getElementById('btn-more-waifu')?.classList.toggle('hidden', favWaifus.length === 0);
                document.getElementById('btn-more-anime')?.classList.toggle('hidden', favAnimes.length === 0);

                // Randomize animasi kecepatan muter star border (antara 4s sampe 8s)
                randomizeStarBorderSpeed();
                if (typeof window.updateSyncPendingHint === 'function') {
                    window.updateSyncPendingHint();
                }

                // PENTING: Jangan tambah kod update background lagi di bawah sini!

            } catch (e) { console.error("Error load dashboard:", e); }
        }

        // Fungsi untuk mengubah speed durasi animasi menjadi random
        function randomizeStarBorderSpeed() {
            const containers = document.querySelectorAll('.star-border-container');
            containers.forEach(container => {
                // Random durasi ms antara 4000 (4s) dan 8500 (8.5s)
                const randomDuration = (Math.random() * (8.5 - 4.0) + 4.0).toFixed(2);
                const top = container.querySelector('.star-movement-top');
                const bottom = container.querySelector('.star-movement-bottom');
                if (top) top.style.animationDuration = `${randomDuration}s`;
                if (bottom) bottom.style.animationDuration = `${randomDuration}s`;
            });
        }

        let animeState = { page: 1, perPage: 10 };
        let waifuState = { page: 1, perPage: 10 };

        // Fungsi untuk mengganti jumlah item per halaman
        function changePerPage(type, value) {
            if (type === 'anime') {
                animeState.perPage = parseInt(value);
                animeState.page = 1;
                renderAnimes();
            } else {
                waifuState.perPage = parseInt(value);
                waifuState.page = 1;
                renderWaifus();
            }

            // Saat user ganti jumlah card, langsung balik ke atas konten.
            forceViewportTop();
            requestAnimationFrame(forceViewportTop);
        }

        function enableHorizontalDragScroll(scroller) {
            if (!scroller || scroller.dataset.dragReady === '1') return;
            scroller.dataset.dragReady = '1';

            let isDragging = false;
            let dragMoved = false;
            let startX = 0;
            let startScrollLeft = 0;
            let scrollRaf = null;
            let pendingScrollLeft = 0;

            const endDrag = () => {
                isDragging = false;
                if (scrollRaf) {
                    cancelAnimationFrame(scrollRaf);
                    scrollRaf = null;
                }
                scroller.classList.remove('is-dragging');
            };

            scroller.addEventListener('pointerdown', (e) => {
                if (e.pointerType === 'mouse' && e.button !== 0) return;
                isDragging = true;
                dragMoved = false;
                startX = e.clientX;
                startScrollLeft = scroller.scrollLeft;
                scroller.classList.add('is-dragging');
                // HAPUS setPointerCapture agar elemen anak (tombol) tetap bisa diklik
            });

            scroller.addEventListener('pointermove', (e) => {
                if (!isDragging) return;
                const deltaX = e.clientX - startX;
                if (Math.abs(deltaX) > 5) {
                    dragMoved = true;
                    // Hanya preventDefault jika benar-benar drag agar tidak blokir klik awal
                    e.preventDefault();
                }
                if (dragMoved) {
                    pendingScrollLeft = startScrollLeft - deltaX;
                    if (!scrollRaf) {
                        scrollRaf = requestAnimationFrame(() => {
                            scrollRaf = null;
                            if (isDragging) scroller.scrollLeft = pendingScrollLeft;
                        });
                    }
                }
            });

            scroller.addEventListener('pointerup', endDrag);
            scroller.addEventListener('pointercancel', endDrag);
            scroller.addEventListener('pointerleave', () => {
                if (isDragging) endDrag();
            });

            scroller.addEventListener('click', (e) => {
                if (dragMoved) {
                    e.preventDefault();
                    e.stopPropagation();
                    dragMoved = false;
                }
            }, true);
        }

        /* index.php — Ganti fungsi renderPaginationControls dengan ini */
        function renderPaginationControls(type, totalItems) {
            // Ambil data halaman saat ini
            const state = type === 'anime' ? animeState : waifuState;
            const totalPages = Math.ceil(totalItems / state.perPage);
            const containerId = type === 'anime' ? 'anime-pagination-controls' : 'waifu-pagination-controls';
            const container = document.getElementById(containerId);

            if (!container) return;
            container.innerHTML = ''; // Bersihkan kontainer lama

            if (totalPages <= 1) return; // Jika cuma 1 halaman, sembunyikan tombol

            // 1. Buat bungkus utama
            const wrapper = document.createElement('div');
            wrapper.className = 'pagination-wrapper';

            // 2. Buat tombol Prev (Mundur)
            const btnPrev = document.createElement('button');
            btnPrev.className = 'pagination-btn';
            btnPrev.innerHTML = '←';
            btnPrev.disabled = state.page === 1;
            btnPrev.onclick = () => changePage(type, state.page - 1);
            wrapper.appendChild(btnPrev);

            // 3. Buat bungkus khusus angka yang bisa di-scroll
            const numbersContainer = document.createElement('div');
            numbersContainer.className = 'pagination-numbers';
            numbersContainer.setAttribute('data-prevent-page-swipe', 'true');
            enableHorizontalDragScroll(numbersContainer);

            // 4. Looping pembuat angka halaman
            for (let i = 1; i <= totalPages; i++) {
                const btnPage = document.createElement('button');
                // Jika ini adalah halaman yang sedang dibuka, beri class 'active'
                btnPage.className = `pagination-btn ${i === state.page ? 'active' : ''}`;
                btnPage.textContent = i;
                btnPage.onclick = () => changePage(type, i);
                numbersContainer.appendChild(btnPage);
            }
            wrapper.appendChild(numbersContainer);

            // 5. Buat tombol Next (Maju)
            const btnNext = document.createElement('button');
            btnNext.className = 'pagination-btn';
            btnNext.innerHTML = '→';
            btnNext.disabled = state.page === totalPages;
            btnNext.onclick = () => changePage(type, state.page + 1);
            wrapper.appendChild(btnNext);

            // 6. Masukkan semua hasil rakitan ke dalam container asli di HTML
            container.appendChild(wrapper);

            // Auto-center angka aktif hanya secara horizontal (tanpa menggeser scroll vertikal halaman)
            setTimeout(() => {
                const activeBtn = numbersContainer.querySelector('.active');
                if (!activeBtn) return;

                const targetLeft = activeBtn.offsetLeft - ((numbersContainer.clientWidth - activeBtn.offsetWidth) / 2);
                const maxLeft = Math.max(0, numbersContainer.scrollWidth - numbersContainer.clientWidth);
                const nextLeft = Math.min(Math.max(0, targetLeft), maxLeft);

                numbersContainer.scrollTo({ left: nextLeft, behavior: 'smooth' });
            }, 50);
        }

        function changePage(type, newPage) {
            if (type === 'anime') {
                animeState.page = newPage;
                renderAnimes();
            } else {
                waifuState.page = newPage;
                renderWaifus();
            }
            // Animasi smooth scroll ke atas setelah render konten baru selesai
            requestAnimationFrame(() => {
                window.scrollTo({ top: 0, left: 0, behavior: 'smooth' });
                setTimeout(() => window.scrollTo({ top: 0, left: 0, behavior: 'smooth' }), 50);
            });
        }

        // ============ ANIME ============
        async function loadAnimes(forceFresh = false) {
            if (Array.isArray(allAnimes) && allAnimes.length) {
                warmImageCache(allAnimes.slice(0, 20).map(item => item.gambar_path));
                renderAnimes();
            }
            const animeUrl = forceFresh
                ? `api.php?action=get_animes&_sync=${Date.now()}`
                : 'api.php?action=get_animes';
            const res = await fetch(animeUrl, forceFresh ? { cache: 'no-store' } : undefined);
            const data = await res.json();
            allAnimes = data.data || [];
            warmImageCache(allAnimes.slice(0, 20).map(item => item.gambar_path));
            if (animeControlMode === 'genre') {
                renderAnimeSubControls();
            }
            renderAnimes();
            if (typeof updateSyncPendingHint === 'function') updateSyncPendingHint();
        }

        let animeControlMode = 'sort'; // 'sort', 'filter', atau 'genre'
        const selectedAnimeGenres = new Set();

        function parseAnimeGenresList(rawGenres) {
            if (!rawGenres) return [];
            const list = Array.isArray(rawGenres) ? rawGenres : String(rawGenres).split(',');
            const seen = new Set();
            const result = [];
            list.forEach((g) => {
                const clean = String(g || '').trim();
                if (!clean) return;
                const key = clean.toLowerCase();
                if (seen.has(key)) return;
                seen.add(key);
                result.push(clean);
            });
            return result;
        }

        function getAvailableAnimeGenres() {
            const counts = new Map();
            (allAnimes || []).forEach((a) => {
                parseAnimeGenresList(a.genres).forEach((g) => {
                    const key = g.toLowerCase();
                    const prev = counts.get(key);
                    if (prev) {
                        prev.count += 1;
                    } else {
                        counts.set(key, { key, label: g, count: 1 });
                    }
                });
            });
            return Array.from(counts.values()).sort((a, b) => a.label.localeCompare(b.label));
        }

        function syncAnimeGenreFilterUi() {
            const panel = document.querySelector('#anime-sub-controls .anime-genre-panel');
            if (!panel) return false;
            const countLabel = panel.querySelector('.anime-genre-count-label');
            const resetBtn = panel.querySelector('.anime-genre-reset-btn');
            const allActive = selectedAnimeGenres.size === 0;
            if (countLabel) {
                countLabel.textContent = `Pilih Genre${selectedAnimeGenres.size > 0 ? ` • ${selectedAnimeGenres.size} dipilih` : ''}`;
            }
            if (resetBtn) {
                resetBtn.classList.toggle('is-active', allActive);
                resetBtn.textContent = allActive ? 'Semua Genre' : 'Reset (Semua)';
            }
            panel.querySelectorAll('.anime-genre-pill[data-genre-key]').forEach((btn) => {
                const key = btn.dataset.genreKey || '';
                btn.classList.toggle('is-active', selectedAnimeGenres.has(key));
            });
            return true;
        }

        function toggleAnimeGenreFilter(genreKey) {
            const key = String(genreKey || '').toLowerCase();
            if (!key) return;
            if (selectedAnimeGenres.has(key)) {
                selectedAnimeGenres.delete(key);
            } else {
                selectedAnimeGenres.add(key);
            }
            animeState.page = 1;
            if (!syncAnimeGenreFilterUi()) {
                renderAnimeSubControls();
            }
            renderAnimes();
        }

        function clearAnimeGenreFilter() {
            selectedAnimeGenres.clear();
            animeState.page = 1;
            if (!syncAnimeGenreFilterUi()) {
                renderAnimeSubControls();
            }
            renderAnimes();
        }

        /* index.php — Update fungsi setAnimeControlMode */
        function setAnimeControlMode(mode) {
            animeControlMode = mode;
            // Trigger visual sinkronisasi radio
            const radio = document.querySelector(`input[name="sw-anime"][value="${mode}"]`);
            if (radio && !radio.checked) { radio.checked = true; radio.dispatchEvent(new Event('change')); }

            if (mode === 'sort') {
                currentFilter = 'all';
            }
            renderAnimeSubControls();
            renderAnimes();
        }


        /* index.php — Update fungsi render agar lebih rapat */
        function renderAnimeSubControls() {
            const container = document.getElementById('anime-sub-controls');
            if (!container) return;

            const prevGenreStrip = container.querySelector('.anime-genre-strip');
            const prevGenreScrollLeft = prevGenreStrip ? prevGenreStrip.scrollLeft : 0;
            container.innerHTML = '';
            container.classList.remove('is-status-mode');

            if (animeControlMode === 'sort') {
                const calIcon = `<span class="text-red-400 text-sm">📅</span>`;
                const sortLabels = {
                    id: calIcon + '<span>TERAKHIR DITAMBAH</span>',
                    judul: '<span class="text-sm">🔤</span><span>NAMA (A-Z)</span>',
                    is_fav: '<span class="text-sm">⭐</span><span>FAVORIT DAHULU</span>'
                };

                const arrow = (animeSort.field === 'judul') ? (animeSort.order === 'asc' ? '↓' : '↑') : (animeSort.order === 'desc' ? '↓' : '↑');

                container.innerHTML = `
                    <div class="flex flex-col sm:flex-row gap-2.5 items-center w-full filter-item-anim overflow-visible" style="position: relative; z-index: 200;">
                        <div class="flex items-center gap-2 w-full sm:w-auto relative" style="z-index: 300;"> 
                            <button onclick="toggleCustomDropdown()" class="filter-row-element glass-input !w-full sm:!w-72 flex justify-between items-center bg-white/5 border-purple-500/30">
                                <span id="current-sort-label" class="font-bold text-purple-100 flex items-center gap-3">
                                    ${sortLabels[animeSort.field]}
                                </span>
                                <span class="lg-dropdown-chevron text-[8px] opacity-60">▼</span>
                            </button>
                            
                            <div id="custom-sort-menu" class="custom-dropdown-menu">
                                <div class="glass-inner">
                                    <div class="dropdown-item ${animeSort.field === 'id' ? 'active' : ''}" onclick="selectSort('id')">
                                        ${calIcon} <span>TERAKHIR DITAMBAH</span>
                                    </div>
                                    <div class="dropdown-item ${animeSort.field === 'judul' ? 'active' : ''}" onclick="selectSort('judul')">
                                        <span class="text-sm">🔤</span> <span>NAMA (A-Z)</span>
                                    </div>
                                    <div class="dropdown-item ${animeSort.field === 'is_fav' ? 'active' : ''}" onclick="selectSort('is_fav')">
                                        <span class="text-sm">⭐</span> <span>FAVORIT DAHULU</span>
                                    </div>
                                </div>
                            </div>
                            
                            <button onclick="toggleSortOrder()" class="filter-row-element glass-input !w-11 flex items-center justify-center border-purple-500/50">
                                <span id="sort-icon" class="text-purple-400 font-bold text-base">${arrow}</span>
                            </button>
                        </div>
                        
                        <div class="hidden sm:block h-6 w-[1px] bg-white/10 mx-0.5"></div>
                        
                        <div class="relative w-full">
                            <input type="text" id="anime-search-input" oninput="instantSearchAnime(this.value)" value="${escHtml(animeSearchQuery)}" class="filter-row-element glass-input glass-input-search" placeholder="Cari anime...">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs opacity-40 pointer-events-none">🔍</span>
                            <button type="button" id="anime-search-clear-btn" aria-label="Hapus pencarian anime" onclick="clearAnimeSearch()" class="search-clear-pill ${animeSearchQuery ? '' : 'hidden'}">✕</button>
                        </div>
                    </div>
                `;
            } else if (animeControlMode === 'genre') {
                const genres = getAvailableAnimeGenres();
                if (!genres.length) {
                    container.innerHTML = `<div class="text-xs px-3 py-2 opacity-70">Belum ada data genre di daftar anime kamu.</div>`;
                    return;
                }
                const allActive = selectedAnimeGenres.size === 0;
                container.innerHTML = `
                    <div class="anime-genre-panel" data-prevent-page-swipe="true">
                        <div class="anime-genre-toolbar">
                            <span class="anime-genre-count-label text-[11px] font-bold tracking-wide" style="color: var(--text-soft);">
                                Pilih Genre${selectedAnimeGenres.size > 0 ? ` • ${selectedAnimeGenres.size} dipilih` : ''}
                            </span>
                            <button type="button" class="anime-genre-reset-btn ${allActive ? 'is-active' : ''}" onclick="clearAnimeGenreFilter()">
                                ${allActive ? 'Semua Genre' : 'Reset (Semua)'}
                            </button>
                        </div>
                        <div class="anime-genre-strip">
                            ${genres.map((g) => {
                                const isSelected = selectedAnimeGenres.has(g.key);
                                const safeArg = g.key.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                                return `<button type="button" class="anime-genre-pill ${isSelected ? 'is-active' : ''}" data-genre-key="${escHtml(g.key)}" onclick="toggleAnimeGenreFilter('${safeArg}')">
                                    <span>${escHtml(g.label)}</span>
                                    <span class="opacity-65 text-[10px]">(${g.count})</span>
                                </button>`;
                            }).join('')}
                        </div>
                    </div>
                `;
                if (prevGenreScrollLeft > 0) {
                    const newStrip = container.querySelector('.anime-genre-strip');
                    if (newStrip) newStrip.scrollLeft = prevGenreScrollLeft;
                }
            } else {
                container.classList.add('is-status-mode');
                // Status Buttons (Simplified) -> Modern Switcher Filter
                container.innerHTML = `
                    <form class="modern-filter-switcher w-full" id="switcher-anime-status" style="touch-action: pan-x; overscroll-behavior-x: contain;">
                        ${['all', 'watching', 'completed', 'plan_to_watch', 'on_hold', 'dropped'].map((s, index) => {
                    const label = s === 'all' ? 'SEMUA' : s.replace(/_/g, ' ');
                    const isActive = currentFilter === s;
                    return `<label style="animation-delay: ${index * 25}ms">
                                <input type="radio" name="sw-anime-status" value="${s}" ${isActive ? 'checked' : ''} onchange="filterAnime('${s}')">
                                <span class="text text-[10px] font-extrabold">${label.toUpperCase()}</span>
                            </label>`;
                }).join('')}
                        <div class="layer"></div>
                    </form>
                `;
                setTimeout(() => {
                    const form = document.getElementById('switcher-anime-status');
                    if (form) {
                        syncAnimeStatusLayer();
                        if (window.innerWidth >= 640) {
                            if (typeof window.initDraggableLiquidSwitcher === 'function') {
                                window.initDraggableLiquidSwitcher(form);
                            }
                        } else {
                            form.classList.add('lg-draggable-switcher');
                            if (typeof window.enhanceLiquidBubbleSwitcher === 'function') {
                                window.enhanceLiquidBubbleSwitcher(form);
                            }
                            form.setAttribute('data-prevent-page-swipe', 'true');
                            ['touchstart', 'touchmove', 'touchend'].forEach((evt) => {
                                form.addEventListener(evt, (e) => e.stopPropagation(), { passive: true });
                            });
                            const checked = form.querySelector('input:checked');
                            if (checked && checked.parentElement) {
                                checked.parentElement.scrollIntoView({ behavior: 'auto', inline: 'center', block: 'nearest' });
                            }
                        }
                    }
                }, 50);
            }
        }

        /* index.php — Fungsi Kontrol Urutan Waifu */

        /* index.php — Logika Kontrol Waifu */

        /* index.php — Pastikan fungsi renderWaifuSubControls seperti ini */
        /* index.php — Update fungsi agar ada Search Bar sesuai SS */
        let waifuOriginFilter = 'all';

        function normalizeAnimeSeriesBase(rawTitle) {
            const firstPart = String(rawTitle || '').split('•')[0];
            let t = String(firstPart || '').trim();
            if (!t) return '';
            let prev;
            do {
                prev = t;
                t = t
                    .replace(/\s*[:\-–—]?\s*\b(the\s+)?final\s+season\b.*$/i, '')
                    .replace(/\s*[:\-–—]?\s*\bseason\s+\d+\b.*$/i, '')
                    .replace(/\s*[:\-–—]?\s*\b\d+(st|nd|rd|th)\s+season\b.*$/i, '')
                    .replace(/\s*[:\-–—]?\s*\bs\d+\b$/i, '')
                    .replace(/\s*[:\-–—]?\s*\bpart\s+(\d+|[ivx]+)\b.*$/i, '')
                    .replace(/\s*[:\-–—]?\s*\b(\d+(st|nd|rd|th)\s+)?cour\b.*$/i, '')
                    .replace(/\s*[:\-–—]?\s*\b(ova|ona|specials?|extra\s+edition|pvs?|movie\s*\d*|gekijouban)\b.*$/i, '')
                    .replace(/\s+(II|III|IV|V|VI)$/i, '')
                    .replace(/[\s:\-–—]+$/g, '')
                    .trim();
            } while (t !== prev && t.length > 0);

            const franchiseRules = [
                [/^uma\s*musume\b/i, 'Uma Musume'],
                [/^sword\s*art\s*online\b/i, 'Sword Art Online'],
                [/^love\s*live!\b/i, 'Love Live!'],
                [/^the\s+idolm@?ster\b/i, 'The iDOLM@STER'],
                [/^\[?oshi\s+no\s+ko\]?\b/i, '[Oshi no Ko]'],
                [/^konosuba\b|^kono\s+subarashii\s+sekai/i, 'KonoSuba'],
                [/^re:\s*zero\b/i, 'Re:Zero'],
                [/^toaru\s+/i, 'Toaru Series'],
                [/^fate\s*[\/:]/i, 'Fate Series'],
                [/^tensei\s+shitara\s+slime\b/i, 'Tensei Shitara Slime Datta Ken'],
                [/^mushoku\s+tensei\b/i, 'Mushoku Tensei']
            ];
            for (const [regex, canonical] of franchiseRules) {
                if (regex.test(t)) return canonical;
            }
            return t || String(rawTitle || '').trim();
        }

        function getSeriesAnimesForTitle(rawTitle) {
            const base = normalizeAnimeSeriesBase(rawTitle).toLowerCase();
            if (!base || !Array.isArray(allAnimes)) return [];
            return allAnimes.filter((a) => {
                const aBase = normalizeAnimeSeriesBase(a.judul || '').toLowerCase();
                return aBase && (aBase === base || aBase.startsWith(base + ':') || base.startsWith(aBase + ':'));
            });
        }

        function openAnimeFromWaifuDetail(animeId) {
            document.getElementById('detail-modal-waifu')?.classList.remove('open');
            showAnimeDetail(animeId);
        }

        function openAddAnimeFromWaifuOrigin(rawTitle) {
            document.getElementById('detail-modal-waifu')?.classList.remove('open');
            openAnimeModal();
            const searchEl = document.getElementById('api-search');
            const titleEl = document.getElementById('anime-judul');
            const cleanTitle = normalizeAnimeSeriesBase(rawTitle) || String(rawTitle || '').trim();
            if (titleEl) titleEl.value = cleanTitle;
            if (searchEl) {
                searchEl.value = cleanTitle;
                searchEl.dispatchEvent(new Event('input', { bubbles: true }));
            }
        }

        function getAvailableWaifuOrigins() {
            const rawBases = [];
            const colonPrefixCounts = new Map();
            (allWaifus || []).forEach((w) => {
                const raw = String(w.anime_asal || '').trim();
                if (!raw) return;
                const base = normalizeAnimeSeriesBase(raw);
                rawBases.push(base);
                const colonIdx = base.indexOf(':');
                if (colonIdx > 0) {
                    const prefix = base.slice(0, colonIdx).trim();
                    const pKey = prefix.toLowerCase();
                    if (prefix.length >= 7) {
                        if (!colonPrefixCounts.has(pKey)) {
                            colonPrefixCounts.set(pKey, new Set());
                        }
                        colonPrefixCounts.get(pKey).add(base.toLowerCase());
                    }
                }
            });

            const counts = new Map();
            rawBases.forEach((base) => {
                let finalLabel = base;
                const colonIdx = base.indexOf(':');
                if (colonIdx > 0) {
                    const prefix = base.slice(0, colonIdx).trim();
                    const pKey = prefix.toLowerCase();
                    const variants = colonPrefixCounts.get(pKey);
                    if (variants && variants.size >= 2) {
                        finalLabel = prefix;
                    }
                }
                const key = finalLabel.toLowerCase();
                const prev = counts.get(key);
                if (prev) {
                    prev.count += 1;
                    if (finalLabel.length < prev.label.length) {
                        prev.label = finalLabel;
                    }
                } else {
                    counts.set(key, { key, label: finalLabel, count: 1 });
                }
            });
            return Array.from(counts.values()).sort((a, b) => a.label.localeCompare(b.label));
        }

        function toggleWaifuOriginDropdown() {
            const menu = document.getElementById('waifu-origin-menu');
            const btn = document.getElementById('waifu-origin-btn');
            if (!menu) return;
            if (menu.classList.contains('show') || menu.classList.contains('open')) {
                closeLiquidDropdown(menu, btn);
            } else {
                openLiquidDropdown(menu, btn);
            }
        }

        function filterWaifuOriginMenu(query) {
            const q = String(query || '').trim().toLowerCase();
            const list = document.getElementById('waifu-origin-list');
            if (!list) return;
            list.querySelectorAll('.waifu-origin-opt').forEach((el) => {
                const lbl = (el.dataset.originLabel || '').toLowerCase();
                el.style.display = (!q || lbl.includes(q)) ? '' : 'none';
            });
        }

        function selectWaifuOriginFilter(val) {
            waifuOriginFilter = String(val || 'all').toLowerCase();
            waifuState.page = 1;
            const menu = document.getElementById('waifu-origin-menu');
            const btn = document.getElementById('waifu-origin-btn');
            closeLiquidDropdown(menu, btn);
            renderWaifuSubControls();
            renderWaifus();
        }

        function resetAnimeFilters() {
            animeSearchQuery = '';
            currentFilter = 'all';
            selectedAnimeGenres.clear();
            animeState.page = 1;
            renderAnimeSubControls();
            renderAnimes();
        }

        function resetWaifuFilters() {
            waifuSearchQuery = '';
            waifuOriginFilter = 'all';
            waifuState.page = 1;
            renderWaifuSubControls();
            renderWaifus();
        }

        function renderWaifuSubControls() {
            const container = document.getElementById('waifu-sub-controls');
            if (!container) return;

            container.style.overflow = 'visible';
            const calIcon = `<span class="text-red-400 text-sm">📅</span>`;
            const sortLabels = {
                id: calIcon + '<span>BARU DITAMBAHKAN</span>',
                nama: '<span class="text-sm">🔤</span><span>NAMA (A-Z)</span>',
                is_fav: '<span class="text-sm">❤️</span><span>FAVORIT DAHULU</span>'
            };

            const arrow = (waifuSort.field === 'nama')
                ? (waifuSort.order === 'asc' ? '↓' : '↑')
                : (waifuSort.order === 'desc' ? '↓' : '↑');

            const origins = getAvailableWaifuOrigins();
            if (waifuOriginFilter !== 'all' && !origins.some(o => o.key === waifuOriginFilter)) {
                waifuOriginFilter = 'all';
            }
            const activeOriginObj = origins.find(o => o.key === waifuOriginFilter);
            const activeOriginLabel = activeOriginObj ? `${activeOriginObj.label} (${activeOriginObj.count})` : 'Semua Asal Anime';

            container.innerHTML = `
                <div class="flex flex-col sm:flex-row gap-2.5 items-center w-full filter-item-anim overflow-visible" style="position: relative; z-index: 200;">
                    <div class="flex items-center gap-2 w-full sm:w-auto relative" style="z-index: 300;"> 
                        <button onclick="toggleWaifuCustomDropdown()" class="filter-row-element glass-input !w-full sm:!w-60 flex justify-between items-center bg-white/5 border-purple-500/30">
                            <span id="current-waifu-sort-label" class="font-bold text-purple-100 flex items-center gap-3">
                                ${sortLabels[waifuSort.field]}
                            </span>
                            <span class="lg-dropdown-chevron text-[8px] opacity-60">▼</span>
                        </button>
                        
                        <div id="waifu-custom-sort-menu" class="custom-dropdown-menu">
                            <div class="glass-inner">
                                <div class="dropdown-item ${waifuSort.field === 'id' ? 'active' : ''}" onclick="selectWaifuSort('id')">
                                    ${calIcon} <span>BARU DITAMBAHKAN</span>
                                </div>
                                <div class="dropdown-item ${waifuSort.field === 'nama' ? 'active' : ''}" onclick="selectWaifuSort('nama')">
                                    <span class="text-sm">🔤</span> <span>NAMA (A-Z)</span>
                                </div>
                                <div class="dropdown-item ${waifuSort.field === 'is_fav' ? 'active' : ''}" onclick="selectWaifuSort('is_fav')">
                                    <span class="text-sm">❤️</span> <span>FAVORIT DAHULU</span>
                                </div>
                            </div>
                        </div>
                        
                        <button onclick="toggleWaifuSortOrder()" class="filter-row-element glass-input !w-11 flex items-center justify-center border-purple-500/50">
                            <span id="waifu-sort-icon" class="text-purple-400 font-bold text-base">${arrow}</span>
                        </button>
                    </div>

                    <div class="hidden sm:block h-6 w-[1px] bg-white/10 mx-0.5"></div>

                    <div class="relative w-full sm:w-56" style="z-index: 260;">
                        <button id="waifu-origin-btn" type="button" onclick="toggleWaifuOriginDropdown()"
                            class="filter-row-element glass-input !w-full flex justify-between items-center gap-2 bg-white/5 border-purple-500/30">
                            <span class="flex items-center gap-2 min-w-0 truncate text-xs font-bold">
                                <span>🎬</span>
                                <span class="truncate">${escHtml(activeOriginLabel)}</span>
                            </span>
                            <span class="lg-dropdown-chevron text-[8px] opacity-60 flex-shrink-0">▼</span>
                        </button>
                        <div id="waifu-origin-menu" class="custom-dropdown-menu !w-full sm:!w-72">
                            <div class="glass-inner !p-2">
                                <input type="text" oninput="filterWaifuOriginMenu(this.value)" onclick="event.stopPropagation()"
                                    placeholder="Cari judul anime..."
                                    class="glass-input !py-1.5 !px-3 !text-xs !mb-1.5 w-full">
                                <div id="waifu-origin-list" class="max-h-60 overflow-y-auto flex flex-col gap-0.5 pr-0.5" style="scrollbar-width: thin;">
                                    <div class="dropdown-item !py-2 !px-3 !text-xs ${waifuOriginFilter === 'all' ? 'active' : ''}"
                                        onclick="selectWaifuOriginFilter('all')">
                                        <span>🎬 Semua Asal Anime</span>
                                    </div>
                                    ${origins.map(o => {
                                        const safeKey = o.key.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                                        return `<div class="dropdown-item waifu-origin-opt !py-2 !px-3 !text-xs flex items-center justify-between gap-2 ${waifuOriginFilter === o.key ? 'active' : ''}"
                                            data-origin-label="${escHtml(o.label)}"
                                            onclick="selectWaifuOriginFilter('${safeKey}')">
                                            <span class="truncate">${escHtml(o.label)}</span>
                                            <span class="opacity-65 text-[10px] flex-shrink-0">(${o.count})</span>
                                        </div>`;
                                    }).join('')}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative w-full">
                        <input type="text" id="waifu-search-input" oninput="instantSearchWaifu(this.value)" value="${escHtml(waifuSearchQuery)}" class="filter-row-element glass-input glass-input-search" placeholder="Cari waifu...">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs opacity-40 pointer-events-none">🔍</span>
                        <button type="button" id="waifu-search-clear-btn" aria-label="Hapus pencarian waifu" onclick="clearWaifuSearch()" class="search-clear-pill ${waifuSearchQuery ? '' : 'hidden'}">✕</button>
                    </div>
                </div>
            `;
        }

        function toggleWaifuCustomDropdown() {
            const menu = document.getElementById('waifu-custom-sort-menu');
            const btn = document.querySelector('[onclick="toggleWaifuCustomDropdown()"]');
            if (!menu) return;
            if (menu.classList.contains('show') || menu.classList.contains('open')) {
                closeLiquidDropdown(menu, btn);
            } else {
                openLiquidDropdown(menu, btn);
            }
        }

        function selectWaifuSort(field) {
            waifuSort.field = field;
            // Jika pilih nama, defaultnya A-Z (asc), lainnya Terbaru (desc)
            waifuSort.order = (field === 'nama') ? 'asc' : 'desc';

            const fieldLabel = field === 'nama'
                ? 'Nama (A-Z)'
                : (field === 'is_fav' ? 'Favorit Dahulu' : 'Terakhir Ditambah');
            showToast(`Urutan Waifu: ${fieldLabel}`);

            const menu = document.getElementById('waifu-custom-sort-menu');
            const btn = document.querySelector('[onclick="toggleWaifuCustomDropdown()"]');
            renderWaifus();
            closeLiquidDropdown(menu, btn, () => {
                renderWaifuSubControls();
                const newBtn = document.querySelector('[onclick="toggleWaifuCustomDropdown()"]');
                if (newBtn) {
                    newBtn.classList.remove('dropdown-picked');
                    void newBtn.offsetWidth;
                    newBtn.classList.add('dropdown-picked');
                }
            });
        }

        function toggleWaifuSortOrder() {
            waifuSort.order = waifuSort.order === 'desc' ? 'asc' : 'desc';

            let msg = "";
            if (waifuSort.field === 'nama') {
                msg = waifuSort.order === 'asc' ? 'A ke Z' : 'Z ke A';
            } else {
                msg = waifuSort.order === 'desc' ? 'Terbaru ke Terlama' : 'Terlama ke Terbaru';
            }
            showToast(`Urutan Waifu: ${msg}`);

            renderWaifuSubControls();
            renderWaifus();
        }


        /* index.php — Ganti seluruh blok renderAnimes (Baris 681-764) */
        /* index.php — Perbaikan renderAnimes agar mencari di daftar Anime */
        function getAnimeAddedOrderMap() {
            const ordered = [...allAnimes].sort((a, b) => {
                const ta = a.created_at ? new Date(a.created_at).getTime() : 0;
                const tb = b.created_at ? new Date(b.created_at).getTime() : 0;
                if (ta !== tb) return ta - tb;
                return Number(a.id) - Number(b.id);
            });
            const map = new Map();
            ordered.forEach((item, i) => map.set(String(item.id), i + 1));
            return map;
        }

        function getWaifuAddedOrderMap() {
            const ordered = [...allWaifus].sort((a, b) => {
                const ta = a.created_at ? new Date(a.created_at).getTime() : 0;
                const tb = b.created_at ? new Date(b.created_at).getTime() : 0;
                if (ta !== tb) return ta - tb;
                return Number(a.id) - Number(b.id);
            });
            const map = new Map();
            ordered.forEach((item, i) => map.set(String(item.id), i + 1));
            return map;
        }

        function renderAnimes() {
            const container = document.getElementById('anime-list');
            const empty = document.getElementById('anime-empty');
            if (!container) return;

            // PERBAIKAN 1: Murni gunakan waktu Dibuat/ID agar tidak terlempar saat di-edit/favorit
            const getAnimeTimeValue = (item) => {
                if (item && item.created_at) {
                    const createdAt = new Date(item.created_at).getTime();
                    if (!Number.isNaN(createdAt)) return createdAt;
                }
                return Number(item?.id || 0);
            };

            let filtered = allAnimes.filter(a => {
                const matchStatus = (currentFilter === 'all' || a.status === currentFilter);
                const matchSearch = a.judul.toLowerCase().includes(animeSearchQuery);
                let matchGenres = true;
                if (selectedAnimeGenres.size > 0) {
                    const animeGenreKeys = parseAnimeGenresList(a.genres).map(g => g.toLowerCase());
                    matchGenres = Array.from(selectedAnimeGenres).every(g => animeGenreKeys.includes(g));
                }
                return matchStatus && matchSearch && matchGenres;
            });

            filtered.sort((a, b) => {
                const favA = Number(a.is_fav || 0);
                const favB = Number(b.is_fav || 0);
                const timeA = getAnimeTimeValue(a);
                const timeB = getAnimeTimeValue(b);
                // PERBAIKAN 2: Gunakan getFavAddedTime agar membaca waktu dari Database, bukan cuma Cache Lokal!
                const favTimeA = getFavAddedTime('anime', a.id);
                const favTimeB = getFavAddedTime('anime', b.id);

                if (animeSort.field === 'is_fav') {
                    if (favA !== favB) return favB - favA;
                    if (favA === 1 && favB === 1 && favTimeA !== favTimeB) {
                        return animeSort.order === 'desc' ? favTimeB - favTimeA : favTimeA - favTimeB;
                    }
                    return animeSort.order === 'desc' ? timeB - timeA : timeA - timeB;
                }
                if (animeSort.field === 'judul') {
                    return animeSort.order === 'asc' ? a.judul.localeCompare(b.judul) : b.judul.localeCompare(a.judul);
                }
                return animeSort.order === 'desc' ? timeB - timeA : timeA - timeB;
            });

            const start = (animeState.page - 1) * animeState.perPage;
            const paginated = filtered.slice(start, start + animeState.perPage);

            if (!filtered.length) {
                container.innerHTML = '';
                empty.classList.remove('hidden');
                const hasActiveFilter = Boolean(animeSearchQuery || currentFilter !== 'all' || selectedAnimeGenres.size > 0);
                const iconEl = document.getElementById('anime-empty-icon');
                const textEl = document.getElementById('anime-empty-text');
                const resetBtn = document.getElementById('anime-empty-reset-btn');
                if (iconEl) iconEl.textContent = hasActiveFilter ? '🔍' : '📭';
                if (textEl) textEl.textContent = hasActiveFilter
                    ? 'Tidak ada anime yang cocok dengan filter atau pencarian ini.'
                    : 'Belum ada anime. Tambah sekarang!';
                if (resetBtn) resetBtn.classList.toggle('hidden', !hasActiveFilter);
                document.getElementById('anime-pagination-controls').innerHTML = '';
            } else {
                empty.classList.add('hidden');
                const addedOrderMap = getAnimeAddedOrderMap();
                container.innerHTML = paginated.map(a => renderAnimeCard(a, addedOrderMap.get(String(a.id)) || 0)).join('');
                renderPaginationControls('anime', filtered.length);
            }
        }

        // Fungsi Render Kartu Anime (Tampilan Edit/Hapus Seperti Waifu)
        function renderAnimeCard(a, listNumber = 0) {
            const pct = a.eps_total > 0 ? Math.min(100, Math.round((a.eps_nonton / a.eps_total) * 100)) : 0;
            const img = resolveMediaUrl(a.gambar_path || '');
            const statusLabels = { watching: 'Watching', completed: 'Completed', on_hold: 'On Hold', dropped: 'Dropped', plan_to_watch: 'Plan' };
            const showListNumber = listNumber > 0;

            return `
            <div class="glass-card anime-card lg-poster-card cursor-pointer group card-entrance relative" data-status="${a.status}" onclick="showAnimeDetail(${a.id})" onmouseenter="glareIn(this)" onmouseleave="glareOut(this)" ontouchstart="glareIn(this)" ontouchend="glareOut(this)" ontouchcancel="glareOut(this)">
                <div class="glare-overlay"></div>
                <div class="card-image-wrap lg-poster-media">
                    <img src="${img}" alt="${escHtml(a.judul)}" loading="lazy" decoding="async"
                        data-base-src="${img}"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 opacity-0"
                        onload="handleCardImageLoad(this)" onerror="handleCardImageError(this)">
                    <div class="card-image-loading absolute inset-0 flex items-center justify-center">
                        <div class="h-7 w-7 rounded-full border-2 border-white/20 border-t-white animate-spin"></div>
                    </div>
                    <div class="lg-poster-scrim"></div>
                    <div class="absolute top-2.5 left-2.5 flex items-center gap-1 max-w-[calc(100%-3.5rem)] flex-wrap">
                        <span class="status-badge lg-glass-chip status-${a.status}">${statusLabels[a.status]}</span>
                        ${showListNumber ? `<span class="lg-glass-chip lg-index-chip">#${listNumber}</span>` : ''}
                    </div>
                    <button onclick="event.stopPropagation(); toggleAnimeFav(${a.id}, ${a.is_fav})" class="absolute top-2.5 right-2.5 heart-btn lg-fav-orb ${a.is_fav == 1 ? 'fav' : ''}" aria-label="Favorit">
                        ${a.is_fav == 1 ? '❤️' : '🤍'}
                    </button>
                </div>

                <div class="lg-poster-body">
                    <h4 class="anime-card-title lg-poster-title truncate" title="${escHtml(a.judul)}">${escHtml(a.judul)}</h4>
                    ${a.eps_total > 0 ? `
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:${pct}%"></div>
                    </div>
                    <p class="lg-poster-sub flex justify-between">
                        <span>${a.eps_nonton}/${a.eps_total} eps</span> 
                        <span>${pct}%</span>
                    </p>
                    ` : `<p class="lg-poster-sub">${a.eps_nonton > 0 ? a.eps_nonton + ' eps ditonton' : 'Belum ditonton'}</p>`}

                    <div class="lg-card-actions">
                        <button onclick="event.stopPropagation(); editAnime(${a.id})" class="btn-edit flex-1 py-1.5 text-[10px] font-bold tracking-wider uppercase">Edit</button>
                        <button onclick="event.stopPropagation(); deleteAnime(${a.id})" class="btn-danger flex-1 py-1.5 text-[10px] font-bold tracking-wider uppercase">Hapus</button>
                    </div>
                </div>
            </div>`;
        }

        async function toggleAnimeFav(id, currentFav) {
            await fetch(`api.php?action=toggle_anime_fav&id=${id}`);

            const nextFav = Number(currentFav) ? 0 : 1;
            const key = String(id);
            if (nextFav === 1) {
                animeFavTimestamps[key] = Date.now();
            } else {
                delete animeFavTimestamps[key];
            }
            saveFavTimestamps();
            markLocalSyncChange('anime');

            const anime = allAnimes.find(item => String(item.id) === key);
            if (anime) {
                anime.is_fav = nextFav;
                anime.fav_marked_at = nextFav ? new Date().toISOString() : null;
            }

            showToast('Status favorit anime diperbarui!');
            renderAnimes();
            loadDashboard(); // Refresh tampilan dashboard
            if (document.getElementById('page-anime').classList.contains('active')) loadAnimes();
        }

        function syncAnimeStatusLayer() {
            const form = document.getElementById('switcher-anime-status');
            if (!form) return;
            const layer = form.querySelector('.layer');
            const checked = form.querySelector('input:checked');
            if (layer && checked && checked.parentElement) {
                const lbl = checked.parentElement;
                layer.style.top = '';
                layer.style.height = '';
                layer.style.left = lbl.offsetLeft + 'px';
                layer.style.width = lbl.offsetWidth + 'px';
            }
        }
        window.addEventListener('resize', syncAnimeStatusLayer);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(syncAnimeStatusLayer);
        }

        function filterAnime(status) {
            currentFilter = status;

            const form = document.getElementById('switcher-anime-status');
            if (form) {
                const layer = form.querySelector('.layer');
                const checked = form.querySelector(`input[value="${status}"]`);
                if (layer && checked) {
                    const lbl = checked.parentElement;
                    const nextLeft = lbl.offsetLeft;
                    const nextWidth = lbl.offsetWidth;
                    if (typeof layer.getAnimations === 'function') {
                        layer.getAnimations().forEach(a => a.cancel());
                    }
                    layer.style.top = '';
                    layer.style.height = '';
                    layer.style.transition = 'left 0.26s cubic-bezier(0.22, 1, 0.36, 1), width 0.26s cubic-bezier(0.22, 1, 0.36, 1)';
                    layer.style.left = nextLeft + 'px';
                    layer.style.width = nextWidth + 'px';
                    if (!document.body.classList.contains('reduce-motion')) {
                        if (typeof window.triggerLiquidBubblePulse === 'function') {
                            window.triggerLiquidBubblePulse(form, 320);
                        }
                        const bounceCls = status === 'all'
                            ? 'hit-edge-left'
                            : (status === 'dropped' ? 'hit-edge-right' : 'press-bounce');
                        form.classList.remove('press-bounce', 'hit-edge-left', 'hit-edge-right');
                        void form.offsetWidth;
                        form.classList.add(bounceCls);
                        clearTimeout(form._lgBounceTimer);
                        form._lgBounceTimer = setTimeout(() => {
                            form.classList.remove('press-bounce', 'hit-edge-left', 'hit-edge-right');
                        }, 450);
                    }
                    if (window.innerWidth < 640 && typeof lbl.scrollIntoView === 'function') {
                        lbl.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                    }
                    if (form.dataset.fromDrag === '1') {
                        delete form.dataset.fromDrag;
                    }
                }
            }

            const labelStr = status === 'all' ? 'Semua' : status.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
            showToast(`Status Anime: ${labelStr}`);

            renderAnimes();
        }

        function syncAnimeEpisodeLimit() {
            const watchedInput = document.getElementById('anime-eps-nonton');
            const totalInput = document.getElementById('anime-eps-total');
            if (!watchedInput || !totalInput) return;
            const total = parseInt(totalInput.value, 10) || 0;
            if (total > 0) {
                watchedInput.setAttribute('max', String(total));
            } else {
                watchedInput.removeAttribute('max');
            }
            clampWatchedEpisodes();
        }
        window.syncAnimeEpisodeLimit = syncAnimeEpisodeLimit;

        function clampWatchedEpisodes() {
            const watchedInput = document.getElementById('anime-eps-nonton');
            const totalInput = document.getElementById('anime-eps-total');
            if (!watchedInput) return;
            if (watchedInput.value === '') return;

            let val = parseInt(watchedInput.value, 10);
            if (Number.isNaN(val) || val < 0) val = 0;

            const total = totalInput ? (parseInt(totalInput.value, 10) || 0) : 0;
            if (total > 0 && val > total) {
                val = total;
            }
            if (String(val) !== watchedInput.value) {
                watchedInput.value = String(val);
            }
        }

        // Anime Modal
        function openAnimeModal(data = null) {
            document.getElementById('anime-modal').classList.add('open');
            resetAnimeForm();
            if (data) {
                document.getElementById('anime-modal-title').textContent = 'Edit Anime';
                document.getElementById('anime-id').value = data.id;
                document.getElementById('anime-mal-id').value = data.mal_id || '';
                document.getElementById('anime-judul').value = data.judul;
                document.getElementById('anime-genres').value = data.genres || '';
                document.getElementById('anime-eps-nonton').value = data.eps_nonton;
                document.getElementById('anime-eps-total').value = data.eps_total;
                syncAnimeEpisodeLimit();
                document.getElementById('anime-status').value = data.status;
                document.getElementById('anime-gambar-existing').value = data.gambar_path || '';
                if (data.gambar_path) {
                    document.getElementById('anime-gambar-url').value = data.gambar_path;
                    showAnimeImgPreview(data.gambar_path);
                }
                loadAnimeModalCharacters({
                    animeId: Number(data.id) || 0,
                    malId: Number(data.mal_id) || 0,
                    title: data.judul || ''
                });
            } else {
                document.getElementById('anime-modal-title').textContent = 'Tambah Anime';
            }
        }

        function closeAnimeModal(e) {
            // Menutup hanya jika klik di luar box atau tombol tutup
            if (!e || e.target === document.getElementById('anime-modal')) {
                document.getElementById('anime-modal').classList.remove('open');
            }
        }

        function resetAnimeForm() {
            document.getElementById('anime-form').reset();
            document.getElementById('anime-id').value = '';
            const malEl = document.getElementById('anime-mal-id');
            if (malEl) {
                malEl.value = '';
                delete malEl.dataset.anilistId;
            }
            document.getElementById('anime-gambar-existing').value = '';
            document.getElementById('anime-img-preview').classList.add('hidden');
            document.getElementById('search-results-list').classList.add('hidden');
            document.getElementById('search-results-list').innerHTML = '';
            document.getElementById('api-search').value = '';
            document.getElementById('anime-genres').value = '';
            resetAnimeModalCharacters();
            syncAnimeEpisodeLimit();

            // PERBAIKAN: Paksa kembalikan status ke 'plan_to_watch' agar Custom Select UI ikut ter-reset
            const statusSelect = document.getElementById('anime-status');
            if (statusSelect) {
                statusSelect.value = 'plan_to_watch';
            }
        }

        async function editAnime(id) {
            const anime = allAnimes.find(a => a.id == id);
            if (anime) openAnimeModal(anime);
        }

        async function deleteAnime(id) {
            // Ganti alert bawaan dengan modal kustom kita
            const isConfirmed = await showConfirmDialog(
                'Hapus Anime Ini?',
                'Tindakan ini tidak dapat dibatalkan. Anime ini akan dihapus permanen dari daftar Vault-mu.'
            );
            if (!isConfirmed) return;

            await fetch(`api.php?action=delete_anime&id=${id}`);
            markLocalSyncChange('anime');
            allAnimes = allAnimes.filter(item => String(item.id) !== String(id));

            toastManager.add({
                title: "Terhapus!",
                description: "Anime telah dihapus permanen.",
                type: "success"
            });

            renderAnimes();
            loadAnimes();
            loadDashboard();
        }

        async function submitAnime(e) {
            e.preventDefault();
            const id = document.getElementById('anime-id').value;
            const action = id ? 'update_anime' : 'add_anime';

            const fd = new FormData();
            if (id) fd.append('id', id);
            fd.append('mal_id', document.getElementById('anime-mal-id').value);
            fd.append('judul', document.getElementById('anime-judul').value);
            fd.append('eps_nonton', document.getElementById('anime-eps-nonton').value || 0);
            fd.append('eps_total', document.getElementById('anime-eps-total').value || 0);
            fd.append('genres', document.getElementById('anime-genres').value);
            fd.append('status', document.getElementById('anime-status').value);
            fd.append('gambar_existing', document.getElementById('anime-gambar-existing').value);

            const urlInput = document.getElementById('anime-gambar-url').value;
            const fileInput = document.getElementById('anime-gambar-file');

            if (fileInput.files[0]) {
                fd.append('gambar', fileInput.files[0]);
            } else if (urlInput && !urlInput.startsWith('uploads/')) {
                fd.append('gambar_url', urlInput);
            }

            const res = await fetch(`api.php?action=${action}`, { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success) {
                markLocalSyncChange('anime');
                if (id && typeof markAnimeIdSynced === 'function') {
                    markAnimeIdSynced(id, false);
                }
                if (id) {
                    const existing = allAnimes.find(item => String(item.id) === String(id));
                    if (existing) {
                        const updatedMalId = Number(document.getElementById('anime-mal-id').value) || 0;
                        if (updatedMalId > 0) existing.mal_id = updatedMalId;
                        existing.judul = document.getElementById('anime-judul').value;
                        existing.eps_nonton = Number(document.getElementById('anime-eps-nonton').value || 0);
                        existing.eps_total = Number(document.getElementById('anime-eps-total').value || 0);
                        existing.genres = document.getElementById('anime-genres').value;
                        existing.status = document.getElementById('anime-status').value;
                        existing.gambar_path = fileInput.files[0]
                            ? URL.createObjectURL(fileInput.files[0])
                            : (urlInput || document.getElementById('anime-gambar-existing').value || existing.gambar_path);
                    }
                    renderAnimes();
                }
                toastManager.add({
                    title: "Success!",
                    description: id ? "Anime berhasil diperbarui✨" : "Anime berhasil ditambahkan✨",
                    type: "success"
                });
                forceTopOnNextModalUnlock = true;
                modalScrollLockY = 0;
                closeAnimeModal();
                forceViewportTop();
                setTimeout(forceViewportTop, 0);
                loadAnimes();
                loadDashboard();
            } else {
                toastManager.add({ title: "Gagal!", description: data.message || 'Gagal menyimpan!', type: "error" });
            }
        }

        function previewAnimeImg(input) {
            if (input.files[0]) {
                const url = URL.createObjectURL(input.files[0]);
                showAnimeImgPreview(url);
                document.getElementById('anime-gambar-url').value = '';
            }
        }

        function showAnimeImgPreview(url) {
            const el = document.getElementById('anime-img-preview');
            el.src = resolveMediaUrl(url);
            el.classList.remove('hidden');
        }

        // ============ WAIFU ============
        async function loadWaifus(forceFresh = false) {
            if (Array.isArray(allWaifus) && allWaifus.length) {
                warmImageCache(allWaifus.slice(0, 20).map(item => item.pict_path || item.official_pict_url || item.art_path));
                renderWaifus();
            }
            const waifuUrl = forceFresh
                ? `api.php?action=get_waifus&_sync=${Date.now()}`
                : 'api.php?action=get_waifus';
            const res = await fetch(waifuUrl, forceFresh ? { cache: 'no-store' } : undefined);
            const data = await res.json();
            allWaifus = data.data || [];
            warmImageCache(allWaifus.slice(0, 20).map(item => item.pict_path || item.official_pict_url || item.art_path));
            renderWaifuSubControls();
            renderWaifus();
        }

        let waifuViewMode = 'grid';

        // index.php - Fungsi Sinkronisasi Switch
        function changeWaifuView(mode) {
            waifuViewMode = mode;
            // Trigger visual sinkronisasi radio
            const radio = document.querySelector(`input[name="sw-waifu"][value="${mode}"]`);
            if (radio && !radio.checked) { radio.checked = true; radio.dispatchEvent(new Event('change')); }

            renderWaifus();
        }

        /* index.php — Update renderWaifus dengan logika Sort */
        /* index.php — Ganti bagian sorting di dalam renderWaifus() */
        function renderWaifus() {
            const container = document.getElementById('waifu-list');
            const empty = document.getElementById('waifu-empty');
            if (!container) return;

            const getWaifuTimeValue = (item) => {
                if (item && item.created_at) {
                    const createdAt = new Date(item.created_at).getTime();
                    if (!Number.isNaN(createdAt)) return createdAt;
                }
                return Number(item?.id || 0);
            };

            let sorted = allWaifus.filter(w => {
                const matchSearch = w.nama.toLowerCase().includes(waifuSearchQuery) ||
                    (w.anime_asal && w.anime_asal.toLowerCase().includes(waifuSearchQuery));
                let matchOrigin = true;
                if (waifuOriginFilter !== 'all') {
                    const baseLower = normalizeAnimeSeriesBase(w.anime_asal || '').toLowerCase();
                    matchOrigin = baseLower === waifuOriginFilter || baseLower.startsWith(waifuOriginFilter + ':');
                }
                return matchSearch && matchOrigin;
            });

            sorted.sort((a, b) => {
                const favA = Number(a.is_fav || 0);
                const favB = Number(b.is_fav || 0);
                const timeA = getWaifuTimeValue(a);
                const timeB = getWaifuTimeValue(b);
                const favTimeA = getFavAddedTime('waifu', a.id);
                const favTimeB = getFavAddedTime('waifu', b.id);

                if (waifuSort.field === 'is_fav') {
                    if (favA !== favB) return favB - favA;
                    if (favA === 1 && favB === 1 && favTimeA !== favTimeB) {
                        return waifuSort.order === 'desc' ? favTimeB - favTimeA : favTimeA - favTimeB;
                    }
                    return waifuSort.order === 'desc' ? timeB - timeA : timeA - timeB;
                }
                if (waifuSort.field === 'nama') {
                    return waifuSort.order === 'asc' ? a.nama.localeCompare(b.nama) : b.nama.localeCompare(a.nama);
                }
                return waifuSort.order === 'desc' ? timeB - timeA : timeA - timeB;
            });

            const start = (waifuState.page - 1) * waifuState.perPage;
            const paginated = sorted.slice(start, start + waifuState.perPage);

            if (waifuViewMode === 'grid') {
                container.className = "grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4";
            } else {
                container.className = "grid grid-cols-1 gap-3";
            }

            if (!sorted.length) {
                container.innerHTML = '';
                empty.classList.remove('hidden');
                const hasActiveFilter = Boolean(waifuSearchQuery || waifuOriginFilter !== 'all');
                const iconEl = document.getElementById('waifu-empty-icon');
                const textEl = document.getElementById('waifu-empty-text');
                const resetBtn = document.getElementById('waifu-empty-reset-btn');
                if (iconEl) iconEl.textContent = hasActiveFilter ? '🔍' : '💔';
                if (textEl) textEl.textContent = hasActiveFilter
                    ? 'Tidak ada waifu yang cocok dengan filter atau pencarian ini.'
                    : 'Belum ada waifu. Tambah sekarang!';
                if (resetBtn) resetBtn.classList.toggle('hidden', !hasActiveFilter);
                document.getElementById('waifu-pagination-controls').innerHTML = '';
            } else {
                empty.classList.add('hidden');
                const addedOrderMap = getWaifuAddedOrderMap();
                container.innerHTML = paginated.map(w => {
                    const num = addedOrderMap.get(String(w.id)) || 0;
                    return waifuViewMode === 'grid' ? renderWaifuCard(w, num) : renderWaifuCardHorizontal(w, num);
                }).join('');
                renderPaginationControls('waifu', sorted.length);
            }
        }

        // Desain 2: Memanjang ke Samping (Khusus Mode List)
        function renderWaifuCardHorizontal(w, listNumber = 0) {
            const pict = resolveMediaUrl(w.pict_path || w.official_pict_url || w.art_path || '');
            const isFav = Number(w.is_fav) === 1;
            const showListNumber = listNumber > 0;
            return `
            <div class="glass-card waifu-card-list p-2 overflow-hidden group cursor-pointer flex items-center gap-3 card-entrance relative" onclick="showWaifuDetail(${w.id})" onmouseenter="glareIn(this)" onmouseleave="glareOut(this)" ontouchstart="glareIn(this)" ontouchend="glareOut(this)" ontouchcancel="glareOut(this)">
                <div class="glare-overlay"></div>
                <div class="card-image-wrap img-container relative w-[84px] h-[104px] rounded-2xl overflow-hidden flex-shrink-0 bg-black/20">
                    <img src="${pict}" data-base-src="${pict}" class="w-full h-full object-cover opacity-0" loading="lazy" decoding="async" onload="handleCardImageLoad(this)" onerror="handleCardImageError(this)">
                    <div class="card-image-loading absolute inset-0 flex items-center justify-center">
                        <div class="h-6 w-6 rounded-full border-2 border-white/20 border-t-white animate-spin"></div>
                    </div>
                    <button onclick="event.stopPropagation(); toggleFav(${w.id}, ${w.is_fav})" class="absolute top-1.5 left-1.5 heart-btn lg-fav-orb !w-7 !h-7 ${w.is_fav ? 'fav' : ''} text-xs">
                        ${w.is_fav ? '❤️' : '🤍'}
                    </button>
                </div>
                
                <div class="py-2 pr-2 flex-1 min-w-0 flex flex-col justify-center">
                    <div class="flex items-center gap-1.5 min-w-0">
                        ${showListNumber ? `<span class="lg-glass-chip lg-index-chip flex-shrink-0">#${listNumber}</span>` : ''}
                        <h4 class="lg-poster-title text-base truncate leading-tight">${escHtml(w.nama)}${isFav ? ' ❤️' : ''}</h4>
                    </div>
                    <p class="lg-poster-sub truncate mt-1">${escHtml(w.anime_asal || 'Unknown Origin')}</p>
                </div>

                <div class="lg-card-actions flex flex-col justify-center gap-1.5 pr-2 !mt-0 !pt-0 w-auto">
                    <button onclick="event.stopPropagation(); editWaifu(${w.id})" 
                        class="btn-edit py-1.5 px-3 text-[10px] font-bold tracking-wider uppercase w-full">
                        Edit
                    </button>
                    <button onclick="event.stopPropagation(); deleteWaifu(${w.id})" 
                        class="btn-danger py-1.5 px-3 text-[10px] font-bold tracking-wider uppercase w-full">
                        Hapus
                    </button>
                </div>
            </div>`;
        }


        function renderWaifuCard(w, listNumber = 0) {
            const pict = resolveMediaUrl(w.pict_path || w.official_pict_url || w.art_path || '');
            const mainArt = resolveMediaUrl(w.art_path || w.pict_path || w.official_pict_url || '');
            const isFav = Number(w.is_fav) === 1;
            const showListNumber = listNumber > 0;

            return `
            <div class="glass-card waifu-card lg-poster-card overflow-hidden group cursor-pointer card-entrance relative" onclick="showWaifuDetail(${w.id})" onmouseenter="glareIn(this)" onmouseleave="glareOut(this)" ontouchstart="glareIn(this)" ontouchend="glareOut(this)" ontouchcancel="glareOut(this)">
                <div class="glare-overlay"></div>
                <div class="card-image-wrap lg-poster-media flex-shrink-0">
                    <img src="${mainArt}" data-base-src="${mainArt}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 opacity-0" loading="lazy" decoding="async" alt="${escHtml(w.nama)}" onload="handleCardImageLoad(this)" onerror="handleCardImageError(this)">
                    <div class="card-image-loading absolute inset-0 flex items-center justify-center">
                        <div class="h-7 w-7 rounded-full border-2 border-white/20 border-t-white animate-spin"></div>
                    </div>
                    <div class="lg-poster-scrim"></div>
                    
                    <div class="card-image-wrap lg-waifu-avatar">
                        <img src="${pict}" data-base-src="${pict}" class="w-full h-full object-cover opacity-0" loading="lazy" decoding="async" onload="handleCardImageLoad(this)" onerror="handleCardImageError(this)">
                        <div class="card-image-loading absolute inset-0 flex items-center justify-center">
                            <div class="h-4 w-4 rounded-full border-2 border-white/20 border-t-white animate-spin"></div>
                        </div>
                    </div>
                    
                    ${showListNumber ? `<span class="lg-glass-chip lg-index-chip absolute top-2.5 left-2.5">#${listNumber}</span>` : ''}
                    <button onclick="event.stopPropagation(); toggleFav(${w.id}, ${w.is_fav})" class="absolute top-2.5 right-2.5 heart-btn lg-fav-orb ${w.is_fav ? 'fav' : ''}" aria-label="Favorit">
                        ${w.is_fav ? '❤️' : '🤍'}
                    </button>
                </div>

                <div class="lg-poster-body">
                    <div>
                        <h4 class="lg-poster-title truncate">${escHtml(w.nama)}${isFav ? ' ❤️' : ''}</h4>
                        <p class="lg-poster-sub truncate mt-0.5">${escHtml(w.anime_asal || 'Unknown Origin')}</p>
                    </div>
                    
                    <div class="lg-card-actions">
                        <button onclick="event.stopPropagation(); editWaifu(${w.id})" class="btn-edit flex-1 py-1.5 text-[10px] font-bold tracking-wider uppercase">Edit</button>
                        <button onclick="event.stopPropagation(); deleteWaifu(${w.id})" class="btn-danger flex-1 py-1.5 text-[10px] font-bold tracking-wider uppercase">Hapus</button>
                    </div>
                </div>
            </div>`;
        }

        async function toggleFav(id, currentFav) {
            // PERBAIKAN: Selalu gunakan 'toggle_fav' karena api.php Anda sudah cerdas 
            // bisa mendeteksi apakah harus menambah atau menghapus favorit
            const res = await fetch(`api.php?action=toggle_fav&id=${id}`);
            const data = await res.json();

            if (data.success) {
                const nextFav = Number(currentFav) ? 0 : 1;
                const key = String(id);

                if (nextFav === 1) {
                    waifuFavTimestamps[key] = Date.now();
                } else {
                    delete waifuFavTimestamps[key];
                }
                saveFavTimestamps();
                markLocalSyncChange('waifu');

                const waifu = allWaifus.find(item => String(item.id) === key);
                if (waifu) {
                    waifu.is_fav = nextFav;
                    waifu.fav_marked_at = nextFav ? new Date().toISOString() : null;
                }

                showToast("Status favorit diperbarui!");
                renderWaifus();
                // Segarkan data agar heart berubah warna dan dashboard terupdate
                loadWaifus();
                setTimeout(loadDashboard, 300);
            }
        }

        function openWaifuModal(data = null) {
            document.getElementById('waifu-modal').classList.add('open');
            resetWaifuForm();
            const seqWrap = document.getElementById('waifu-anime-sequels-wrap');
            if (seqWrap) {
                seqWrap.innerHTML = '';
                seqWrap.classList.add('hidden');
            }
            if (data) {
                document.getElementById('waifu-modal-title').textContent = 'Edit Waifu';
                document.getElementById('waifu-id').value = data.id;
                document.getElementById('waifu-nama').value = data.nama;
                document.getElementById('waifu-anime').value = data.anime_asal || '';
                document.getElementById('waifu-umur').value = data.umur || '';
                document.getElementById('waifu-bio').value = data.bio || '';
                document.getElementById('waifu-is-fav').checked = !!(data.is_fav == 1);

                // Simpan gambar lama (dari upload atau official) ke field existing
                document.getElementById('waifu-pict-existing').value = data.pict_path || data.official_pict_url || '';

                // Tampilkan preview foto profil utama
                const currentPict = data.pict_path || data.official_pict_url;
                if (currentPict) {
                    const el = document.getElementById('waifu-pict-preview');
                    el.src = resolveMediaUrl(currentPict);
                    el.classList.remove('hidden');
                }
            } else {
                document.getElementById('waifu-modal-title').textContent = 'Tambah Waifu';
            }
        }

        function closeWaifuModal(e) {
            if (!e || e.target === document.getElementById('waifu-modal')) {
                document.getElementById('waifu-modal').classList.remove('open');
            }
        }

        function resetWaifuForm() {
            document.getElementById('waifu-form').reset();
            document.getElementById('waifu-id').value = '';
            document.getElementById('waifu-pict-existing').value = '';
            document.getElementById('waifu-art-existing').value = '';
            document.getElementById('waifu-pict-preview').classList.add('hidden');

        }

        async function editWaifu(id) {
            const res = await fetch(`api.php?action=get_waifu_details&id=${id}`);
            const data = await res.json();

            // Buka modal dulu
            openWaifuModal(data);

            // Simpan link official untuk tombol revert (Balik ke Official)
            currentOfficialUrl = data.official_pict_url || "";
            const revertBtn = document.getElementById('btn-revert-official');
            if (currentOfficialUrl) {
                revertBtn.classList.remove('hidden');
            } else {
                revertBtn.classList.add('hidden');
            }

            // Munculkan bagian manajemen galeri
            document.getElementById('gallery-management-section').classList.remove('hidden');
            renderModalGallery(data.gallery || []);
        }

        async function deleteWaifu(id) {
            // Ganti alert bawaan dengan modal kustom kita
            const isConfirmed = await showConfirmDialog(
                'Hapus Waifu Ini?',
                'Tindakan ini tidak dapat dibatalkan. Waifu dan semua foto galeri miliknya akan lenyap.'
            );
            if (!isConfirmed) return;

            await fetch(`api.php?action=delete_waifu&id=${id}`);
            markLocalSyncChange('waifu');
            allWaifus = allWaifus.filter(item => String(item.id) !== String(id));

            toastManager.add({
                title: "Terhapus!",
                description: "Waifu dan galerinya telah dihapus.",
                type: "success"
            });

            renderWaifus();
            loadWaifus();
            loadDashboard();
        }

        async function submitWaifu(e) {
            e.preventDefault();
            const id = document.getElementById('waifu-id').value;
            const action = id ? 'update_waifu' : 'add_waifu';
            const bioValue = document.getElementById('waifu-bio').value || '';
            const fd = new FormData();
            if (id) fd.append('id', id);
            fd.append('nama', document.getElementById('waifu-nama').value);
            fd.append('anime_asal', document.getElementById('waifu-anime').value);
            fd.append('umur', document.getElementById('waifu-umur').value);
            fd.append('bio', bioValue);
            fd.append('pict_existing', document.getElementById('waifu-pict-existing').value);
            if (document.getElementById('waifu-is-fav').checked) fd.append('is_fav', '1');

            const pictFile = document.getElementById('waifu-pict-file');
            if (pictFile.files[0]) fd.append('pict', pictFile.files[0]);

            const res = await fetch(`api.php?action=${action}`, { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success) {
                markLocalSyncChange('waifu');
                if (typeof getSeriesAnimesForTitle === 'function' && typeof markAnimeIdSynced === 'function') {
                    const savedWaifuOrigin = String(document.getElementById('waifu-anime')?.value || '').trim();
                    getSeriesAnimesForTitle(savedWaifuOrigin).forEach((matchedAnime) => {
                        markAnimeIdSynced(matchedAnime.id, false);
                    });
                }
                if (id) {
                    const existing = allWaifus.find(item => String(item.id) === String(id));
                    if (existing) {
                        existing.nama = document.getElementById('waifu-nama').value;
                        existing.anime_asal = document.getElementById('waifu-anime').value;
                        existing.umur = document.getElementById('waifu-umur').value;
                        existing.bio = document.getElementById('waifu-bio').value;
                        existing.is_fav = document.getElementById('waifu-is-fav').checked ? 1 : 0;
                        existing.pict_path = pictFile.files[0]
                            ? URL.createObjectURL(pictFile.files[0])
                            : (document.getElementById('waifu-pict-existing').value || existing.pict_path);
                    }
                    renderWaifus();
                }
                toastManager.add({
                    title: "Success!",
                    description: id ? "Waifu berhasil diperbarui❤️" : "Waifu berhasil ditambahkan❤️",
                    type: "success"
                });
                forceTopOnNextModalUnlock = true;
                modalScrollLockY = 0;
                closeWaifuModal();
                forceViewportTop();
                setTimeout(forceViewportTop, 0);
                loadWaifus();
                loadDashboard(); // Update tampilan depan
            } else {
                toastManager.add({ title: "Gagal!", description: data.message || 'Gagal menyimpan!', type: "error" });
            }
        }

        // Fungsi untuk mengembalikan foto profil ke link asli API
        function revertToOfficial() {
            if (!currentOfficialUrl) return;
            document.getElementById('waifu-pict-existing').value = currentOfficialUrl;
            document.getElementById('waifu-pict-preview').src = resolveMediaUrl(currentOfficialUrl);
            showToast("Kembali ke foto Official!");
        }

        // Menampilkan list foto di dalam modal edit
        function renderModalGallery(gallery) {
            const container = document.getElementById('modal-gallery-list');
            container.innerHTML = gallery.map(img => `
                <div class="relative group aspect-square">
                    <div class="card-image-wrap relative w-full h-full rounded-lg overflow-hidden bg-black/20 border border-white/10">
                        <img src="${resolveMediaUrl(img.image_path)}" data-base-src="${resolveMediaUrl(img.image_path)}" class="w-full h-full object-cover rounded-lg opacity-0" loading="eager" decoding="async" onload="handleCardImageLoad(this)" onerror="handleCardImageError(this)">
                        <div class="card-image-loading absolute inset-0 flex items-center justify-center">
                            <div class="h-5 w-5 rounded-full border-4 border-pink-300/20 border-t-pink-300 animate-spin"></div>
                        </div>
                    </div>
                    <button type="button" onclick="deleteGalleryItem(${img.id})" class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-4 h-4 text-[10px] flex items-center justify-center">✕</button>
                </div>
            `).join('');
        }

        let cropperInstance = null;

        // Fungsi pemicu saat tombol "+ Tambah Foto ART Baru" diklik
        function startArtCrop() {
            document.getElementById('add-art-file').click();
        }

        // Upload ART baru ke galeri tanpa limit
        async function uploadToGallery() {
            const fileInput = document.getElementById('add-art-file');
            const file = fileInput.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                const cropImg = document.getElementById('crop-preview-image');
                cropImg.src = e.target.result;

                // Tampilkan modal pemotong
                document.getElementById('crop-modal').classList.add('open');

                // Inisialisasi Cropper (Rasio bebas/disesuaikan)
                if (cropperInstance) cropperInstance.destroy();
                cropperInstance = new Cropper(cropImg, {
                    aspectRatio: NaN, // Bebas sesuaikan kotak potong
                    viewMode: 1,
                    dragMode: 'move',
                    background: false,
                    autoCropArea: 0.8
                });
            };
            reader.readAsDataURL(file);
        }

        async function executeCropAndUpload() {
            const waifuId = document.getElementById('waifu-id').value;
            if (!cropperInstance || !waifuId) return;

            // Ambil hasil potongan dalam kualitas tinggi
            cropperInstance.getCroppedCanvas({ maxWidth: 2048, maxHeight: 2048 }).toBlob(async (blob) => {
                const fd = new FormData();
                fd.append('waifu_id', waifuId);
                fd.append('art', blob, 'cropped_art.jpg'); // Kirim sebagai file 'art' ke PHP

                showToast("Sedang memproses upload...");

                const res = await fetch('api.php?action=add_gallery_item', { method: 'POST', body: fd });
                const data = await res.json();

                if (data.success) {
                    markLocalSyncChange('waifu');
                    showToast("Art baru berhasil disesuaikan & disimpan!");
                    closeCropModal();
                    editWaifu(waifuId); // Refresh tampilan galeri di modal
                } else {
                    showToast("Gagal menyimpan gambar!", true);
                }
            }, 'image/jpeg', 0.9);
        }

        function closeCropModal() {
            document.getElementById('crop-modal').classList.remove('open');
            document.getElementById('add-art-file').value = '';
            if (cropperInstance) cropperInstance.destroy();
        }

        // Hapus foto art
        async function deleteGalleryItem(gid) {
            const isConfirmed = await showConfirmDialog(
                'Hapus Foto ART?',
                'Foto ini akan dihapus selamanya dari galeri waifu-mu.'
            );
            if (!isConfirmed) return;

            const waifuId = document.getElementById('waifu-id').value;
            await fetch(`api.php?action=delete_gallery_item&id=${gid}`);
            markLocalSyncChange('waifu');
            editWaifu(waifuId);
        }

        function previewWaifuPict(input) {
            if (input.files[0]) {
                const el = document.getElementById('waifu-pict-preview');
                el.src = URL.createObjectURL(input.files[0]);
                el.classList.remove('hidden');
            }
        }

        function resolveMediaUrl(url) {
            const raw = (url || '').toString().trim();
            if (!raw) return '';

            if (raw.startsWith('data:') || raw.startsWith('blob:')) return raw;
            if (raw.startsWith('uploads/')) return raw;
            if (raw.startsWith('/uploads/')) return raw;

            try {
                const parsed = new URL(raw, window.location.href);
                if (parsed.origin === window.location.origin) {
                    return parsed.pathname + parsed.search + parsed.hash;
                }

                // Route external image hosts through proxy to avoid mobile hotlink blocks.
                return `api.php?action=image_proxy&url=${encodeURIComponent(parsed.href)}`;
            } catch (_) {
                return raw;
            }
        }


        // Card sederhana khusus untuk list di dalam popup agar lebih rapi


        // KUNCI 2: Pastikan mesin Drag dimatikan saat ditutup agar tidak nyangkut saat dibuka lagi
        function forceCloseFavoritesModal() {
            document.getElementById('favorites-list-modal').classList.remove('open');
            if (document.getElementById('fav-modal-content').classList.contains('drag-active')) {
                toggleDragMode(false);
            }
        }

        function closeFavoritesModal(e) {
            if (e && e.target && e.target.id === 'favorites-list-modal') {
                forceCloseFavoritesModal();
            }
        }

        // ============ LIGHTBOX ============
        function openLightbox(src) {
            document.getElementById('lightbox-img').src = resolveMediaUrl(src);
            document.getElementById('lightbox').classList.add('open');
        }

        // ============ UTILS ============
        function escHtml(str) {
            if (!str) return '';
            return str.toString().replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        // ============ INIT ============
        loadFavTimestamps();
        initFavOrderMode();
        loadFavModesFromServer().finally(() => {
            loadDashboard();
        });

        window.addEventListener('vault-authenticated', () => {
            loadFavModesFromServer().finally(() => {
                loadDashboard();
                loadAnimes();
                loadWaifus();
                initAutoSync();
                if (typeof window.loadVaultSyncStateFromServer === 'function') {
                    window.loadVaultSyncStateFromServer();
                }
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const animeInput = document.getElementById('api-search');
            if (animeInput) {
                animeInput.addEventListener('input', () => {
                    // Jalankan langsung tanpa debounce agar list muncul per ketikan.
                    searchAnimeAPI();
                });
            }

            const waifuInput = document.getElementById('api-search-waifu');
            if (waifuInput) {
                waifuInput.addEventListener('input', () => {
                    // Jalankan langsung tanpa debounce agar list muncul per ketikan.
                    searchWaifuAPI();
                });
            }
        });
        // Fungsi Detail Anime
        // Fungsi Detail Anime: Sekarang menggunakan Fetch agar stabil di semua halaman
        let animeDetailRequestSeq = 0;
        let waifuDetailRequestSeq = 0;

        let animeModalCharSeq = 0;
        let currentDetailAnimeChars = [];
        let currentDetailAnimeTitle = '';
        let currentDetailAnimeTitles = [];
        let lastDetailAnimeContext = null;

        function escapeAnimeCharHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function normalizeCharMatchTokens(name) {
            const raw = String(name || '').trim().toLowerCase();
            if (!raw) return { exact: '', swapped: '', sorted: '' };
            const clean = raw.replace(/\s+/g, ' ');
            let swapped = clean;
            if (clean.includes(',')) {
                const parts = clean.split(',').map(p => p.trim()).filter(Boolean);
                if (parts.length === 2) swapped = `${parts[1]} ${parts[0]}`;
            }
            const tokens = swapped.split(/\s+/).filter(Boolean);
            const sorted = tokens.length >= 2 ? [...tokens].sort().join(' ') : swapped;
            return { exact: clean, swapped, sorted };
        }

        function isGenericWaifuOrigin(origin) {
            const o = String(origin || '').trim().toLowerCase();
            return !o || o === 'unknown origin' || o === '-';
        }

        function doesWaifuMatchAnimeSeries(waifuOriginRaw, targetTitles = []) {
            const cleanTargets = (Array.isArray(targetTitles) ? targetTitles : [targetTitles])
                .map(t => String(t || '').trim())
                .filter(Boolean);
            if (!cleanTargets.length) return true;

            const originParts = String(waifuOriginRaw || '').split('•').map(s => s.trim()).filter(Boolean);
            if (!originParts.length) return false;

            const normalizeCmp = (s) => {
                const base = typeof normalizeAnimeSeriesBase === 'function'
                    ? normalizeAnimeSeriesBase(s)
                    : String(s || '').trim();
                return base.toLowerCase();
            };
            const normalizeAlpha = (s) => normalizeCmp(s).replace(/[^a-z0-9]+/g, '');

            const targetPairs = cleanTargets.map(t => ({
                base: normalizeCmp(t),
                alpha: normalizeAlpha(t)
            })).filter(p => p.base || p.alpha);

            return originParts.some((part) => {
                if (isGenericWaifuOrigin(part)) return false;
                const wBase = normalizeCmp(part);
                const wAlpha = normalizeAlpha(part);
                return targetPairs.some(({ base: tBase, alpha: tAlpha }) => {
                    if (wBase && tBase) {
                        if (wBase === tBase) return true;
                        if (wBase.startsWith(tBase + ':') || wBase.startsWith(tBase + ' ')) return true;
                        if (tBase.startsWith(wBase + ':') || tBase.startsWith(wBase + ' ')) return true;
                    }
                    if (wAlpha && tAlpha && wAlpha.length >= 4 && tAlpha.length >= 4) {
                        if (wAlpha === tAlpha) return true;
                    }
                    return false;
                });
            });
        }

        function findExistingWaifuByCharName(charName, animeTitle = '', extraTitles = []) {
            const target = normalizeCharMatchTokens(charName);
            if (!target.exact || !Array.isArray(allWaifus)) return null;
            const targetTitles = [animeTitle, ...(Array.isArray(extraTitles) ? extraTitles : [])]
                .map(t => String(t || '').trim())
                .filter(Boolean);

            const candidates = allWaifus.filter((w) => {
                const candidate = normalizeCharMatchTokens(w.nama);
                return candidate.exact === target.exact
                    || candidate.exact === target.swapped
                    || candidate.swapped === target.exact
                    || (target.sorted.includes(' ') && candidate.sorted === target.sorted);
            });
            if (!candidates.length) return null;
            if (!targetTitles.length) return candidates[0];

            // 1. Prioritaskan waifu yang asal animenya memang satu seri / alias dengan anime ini
            const sameSeries = candidates.find(w =>
                !isGenericWaifuOrigin(w.anime_asal) && doesWaifuMatchAnimeSeries(w.anime_asal, targetTitles)
            );
            if (sameSeries) return sameSeries;

            // 2. Jika tidak ada yang seri-nya cocok, hanya izinkan waifu yang belum punya asal anime spesifik
            //    JANGAN pernah menimpa/mencocokkan waifu dari anime lain yang kebetulan namanya sama (mis. Nemesis).
            const genericMatch = candidates.find(w => isGenericWaifuOrigin(w.anime_asal));
            return genericMatch || null;
        }

        async function syncMatchedWaifusWithAnimeChars(chars, animeTitle, opts = {}) {
            if (!Array.isArray(chars) || !chars.length || !Array.isArray(allWaifus) || !allWaifus.length) return 0;
            const { silentRefresh = false, syncGallery = false, animeTitles = [] } = opts;
            const targetTitles = [animeTitle, ...(Array.isArray(animeTitles) ? animeTitles : [])].filter(Boolean);
            const updates = [];

            chars.forEach((ch) => {
                const w = findExistingWaifuByCharName(ch.name, animeTitle, animeTitles);
                if (!w) return;
                const curOrigin = String(w.anime_asal || '').trim();
                const isGenericOrigin = isGenericWaifuOrigin(curOrigin);

                // Pengaman ganda: jika asal anime sudah terisi dan berbeda seri, jangan pernah ubah
                if (!isGenericOrigin && targetTitles.length && !doesWaifuMatchAnimeSeries(curOrigin, targetTitles)) {
                    return;
                }

                const curPict = String(w.pict_path || '').trim();
                const curOfficial = String(w.official_pict_url || '').trim();
                const chImg = String(ch.image_url || '').trim();
                const isValidRemoteImg = Boolean(chImg && chImg.startsWith('http') && !chImg.includes('dicebear.com'));
                const isCustomLocalPict = Boolean(curPict && !curPict.startsWith('http') && !curPict.includes('dicebear.com'));

                const needOfficial = Boolean(isValidRemoteImg && curOfficial !== chImg);
                const needPictUpdate = Boolean(isValidRemoteImg && !isCustomLocalPict && curPict !== chImg);
                const needOrigin = Boolean(animeTitle && isGenericOrigin);

                if (needOfficial || needPictUpdate || needOrigin || (syncGallery && isValidRemoteImg)) {
                    updates.push({
                        id: Number(w.id),
                        anime_asal: needOrigin ? animeTitle : curOrigin,
                        official_pict_url: (needOfficial || needPictUpdate || syncGallery) ? chImg : curOfficial,
                        force_origin: false,
                        sync_gallery: Boolean(syncGallery)
                    });
                }
            });

            if (!updates.length) return 0;
            try {
                const res = await fetch('api.php?action=sync_waifu_character_links', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'same-origin',
                    body: JSON.stringify({ items: updates })
                });
                const json = await res.json();
                if (!res.ok || !json || !json.success || !Array.isArray(json.updated) || !json.updated.length) return 0;

                json.updated.forEach((u) => {
                    const memW = allWaifus.find(item => Number(item.id) === Number(u.id));
                    if (memW) {
                        memW.anime_asal = u.anime_asal;
                        if (u.pict_path !== undefined) memW.pict_path = u.pict_path;
                        memW.official_pict_url = u.official_pict_url;
                    }
                });
                if (!silentRefresh) {
                    if (typeof markLocalSyncChange === 'function') markLocalSyncChange('waifu');
                    if (typeof renderWaifuSubControls === 'function') renderWaifuSubControls();
                    if (typeof renderWaifus === 'function') renderWaifus();
                }
                return json.updated.length;
            } catch (_) {
                return 0;
            }
        }

        function renderAnimeCharacterSkeletons(container, count = 4, compact = false) {
            if (!container) return;
            const cls = compact ? 'anime-char-skeleton is-compact' : 'anime-char-skeleton';
            container.innerHTML = Array.from({ length: count }).map(() => `
                <div class="${cls}">
                    <div class="anime-char-skel-box"></div>
                    <div class="anime-char-skel-line"></div>
                    <div class="anime-char-skel-line" style="width: 65%;"></div>
                </div>
            `).join('');
        }

        function renderAnimeCharacterStrip(container, list, opts = {}) {
            if (!container) return;
            const compact = !!opts.compact;
            const allowQuickWaifu = !!opts.allowQuickWaifu;
            const fallbackAvatar = 'https://api.dicebear.com/7.x/adventurer/svg?seed=anime-char';

            if (!Array.isArray(list) || list.length === 0) {
                container.innerHTML = `<div class="anime-char-empty">Belum ada data karakter dari API untuk judul ini.</div>`;
                return;
            }

            container.innerHTML = list.map((ch, idx) => {
                const safeName = escapeAnimeCharHtml(ch.name || 'Unknown');
                const isMain = String(ch.role || '').toLowerCase() === 'main';
                const roleLabel = isMain ? 'Main' : 'Support';
                const roleClass = isMain ? 'role-main' : 'role-supporting';
                const rawImg = ch.image_url || '';
                const imgSrc = escapeAnimeCharHtml(rawImg ? resolveMediaUrl(rawImg) : fallbackAvatar);

                let actionHtml = '';
                if (allowQuickWaifu) {
                    const savedWaifu = findExistingWaifuByCharName(ch.name, currentDetailAnimeTitle, currentDetailAnimeTitles);
                    if (savedWaifu) {
                        actionHtml = `<button type="button" class="anime-char-btn btn-saved-waifu" onclick="handleAnimeCharWaifuAction(${idx})">✓ Di Waifu</button>`;
                    } else {
                        actionHtml = `<button type="button" class="anime-char-btn btn-add-waifu" onclick="handleAnimeCharWaifuAction(${idx})">+ Waifu</button>`;
                    }
                }

                return `
                    <div class="anime-char-card${compact ? ' is-compact' : ''}">
                        <div class="anime-char-thumb-wrap">
                            <img src="${imgSrc}" alt="${safeName}" class="anime-char-thumb" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='${fallbackAvatar}';">
                            <span class="anime-char-role ${roleClass}">${roleLabel}</span>
                        </div>
                        <p class="anime-char-name" title="${safeName}">${safeName}</p>
                        ${actionHtml}
                    </div>
                `;
            }).join('');

            enableHorizontalDragScroll(container);
            container.scrollLeft = 0;
        }

        function resetAnimeModalCharacters() {
            animeModalCharSeq++;
            const wrap = document.getElementById('anime-modal-chars-wrap');
            const listEl = document.getElementById('anime-modal-chars-list');
            const countEl = document.getElementById('anime-modal-chars-count');
            if (wrap) wrap.classList.add('hidden');
            if (listEl) listEl.innerHTML = '';
            if (countEl) countEl.textContent = '0';
        }

        window.loadAnimeModalCharacters = async function loadAnimeModalCharacters(opts = {}) {
            const wrap = document.getElementById('anime-modal-chars-wrap');
            const listEl = document.getElementById('anime-modal-chars-list');
            const countEl = document.getElementById('anime-modal-chars-count');
            if (!wrap || !listEl || typeof window.fetchAnimeCharactersCached !== 'function') return;

            const malId = Number(opts.malId) || 0;
            const anilistId = Number(opts.anilistId) || 0;
            const animeId = Number(opts.animeId) || 0;
            const title = (opts.title || '').toString().trim();

            if (malId <= 0 && anilistId <= 0 && !title) {
                resetAnimeModalCharacters();
                return;
            }

            const seq = ++animeModalCharSeq;
            wrap.classList.remove('hidden');
            if (countEl) countEl.textContent = '...';
            renderAnimeCharacterSkeletons(listEl, 4, true);

            try {
                const res = await window.fetchAnimeCharactersCached({ animeId, malId, anilistId, title });
                if (seq !== animeModalCharSeq) return;

                if (res.mal_id) {
                    const malInput = document.getElementById('anime-mal-id');
                    if (malInput && !malInput.value) {
                        malInput.value = String(res.mal_id);
                    }
                    if (animeId > 0) {
                        const memAnime = allAnimes.find(item => String(item.id) === String(animeId));
                        if (memAnime && !memAnime.mal_id) memAnime.mal_id = res.mal_id;
                    }
                }

                const chars = Array.isArray(res.data) ? res.data : [];
                if (countEl) countEl.textContent = String(chars.length);
                renderAnimeCharacterStrip(listEl, chars, { compact: true, allowQuickWaifu: false });
            } catch (_) {
                if (seq !== animeModalCharSeq) return;
                if (countEl) countEl.textContent = '0';
                listEl.innerHTML = `<div class="anime-char-empty">Karakter belum dapat dimuat saat ini.</div>`;
            }
        };

        async function loadDetailAnimeCharacters(animeData, requestSeq) {
            const listEl = document.getElementById('det-anime-chars-list');
            const countEl = document.getElementById('det-anime-chars-count');
            if (!listEl || typeof window.fetchAnimeCharactersCached !== 'function') return;

            lastDetailAnimeContext = {
                id: Number(animeData.id) || 0,
                mal_id: Number(animeData.mal_id) || 0,
                judul: animeData.judul || ''
            };

            try {
                const res = await window.fetchAnimeCharactersCached({
                    animeId: lastDetailAnimeContext.id,
                    malId: lastDetailAnimeContext.mal_id,
                    title: lastDetailAnimeContext.judul
                });
                if (requestSeq !== animeDetailRequestSeq) return;

                if (res.mal_id && lastDetailAnimeContext.id > 0) {
                    const memAnime = allAnimes.find(item => String(item.id) === String(lastDetailAnimeContext.id));
                    if (memAnime) memAnime.mal_id = res.mal_id;
                }

                currentDetailAnimeChars = Array.isArray(res.data) ? res.data : [];
                currentDetailAnimeTitle = animeData.judul || '';
                currentDetailAnimeTitles = Array.isArray(res.anime_titles) ? res.anime_titles : [];
                if (countEl) countEl.textContent = String(currentDetailAnimeChars.length);
                renderAnimeCharacterStrip(listEl, currentDetailAnimeChars, { compact: false, allowQuickWaifu: true });
                syncMatchedWaifusWithAnimeChars(currentDetailAnimeChars, currentDetailAnimeTitle, {
                    syncGallery: true,
                    animeTitles: currentDetailAnimeTitles
                }).then(() => {
                    if (lastDetailAnimeContext.id > 0 && typeof markAnimeIdSynced === 'function') {
                        markAnimeIdSynced(lastDetailAnimeContext.id, true);
                    }
                });
            } catch (_) {
                if (requestSeq !== animeDetailRequestSeq) return;
                currentDetailAnimeChars = [];
                if (countEl) countEl.textContent = '!';
                listEl.innerHTML = `
                    <div class="anime-char-empty flex items-center gap-2">
                        <span>Gagal memuat karakter.</span>
                        <button type="button" onclick="retryDetailAnimeCharacters()" class="underline text-purple-300 font-semibold">Coba lagi</button>
                    </div>
                `;
            }
        }

        function retryDetailAnimeCharacters() {
            if (!lastDetailAnimeContext) return;
            const listEl = document.getElementById('det-anime-chars-list');
            const countEl = document.getElementById('det-anime-chars-count');
            if (countEl) countEl.textContent = '...';
            renderAnimeCharacterSkeletons(listEl, 4, false);
            loadDetailAnimeCharacters(lastDetailAnimeContext, animeDetailRequestSeq);
        }

        async function handleAnimeCharWaifuAction(idx) {
            const ch = currentDetailAnimeChars[idx];
            if (!ch) return;

            const existingWaifu = findExistingWaifuByCharName(ch.name, currentDetailAnimeTitle, currentDetailAnimeTitles);
            document.getElementById('detail-modal-anime')?.classList.remove('open');

            if (existingWaifu) {
                showWaifuDetail(existingWaifu.id);
                return;
            }

            openWaifuModal();
            document.getElementById('waifu-nama').value = ch.name || '';
            document.getElementById('waifu-anime').value = currentDetailAnimeTitle || '';
            document.getElementById('waifu-bio').value = '';

            const imgUrl = ch.image_url || '';
            if (imgUrl) {
                document.getElementById('waifu-pict-existing').value = imgUrl;
                const prev = document.getElementById('waifu-pict-preview');
                if (prev) {
                    prev.src = resolveMediaUrl(imgUrl);
                    prev.classList.remove('hidden');
                }
            }

            const charId = Number(ch.char_id) || 0;
            const source = ch.source || 'jikan';
            if (charId <= 0) return;

            const loadingEl = document.getElementById('search-waifu-loading');
            if (loadingEl) loadingEl.classList.remove('hidden');
            try {
                const res = await fetch(`api.php?action=search_character_full&id=${charId}&source=${encodeURIComponent(source)}`, { cache: 'no-store' });
                const json = await res.json();
                if (res.ok && json.success && json.data?.about) {
                    const bioEl = document.getElementById('waifu-bio');
                    if (bioEl && !bioEl.value.trim()) {
                        const cleanBio = String(json.data.about)
                            .replace(/~!([\s\S]*?)!~/g, '')
                            .replace(/<br\s*\/?>/gi, '\n')
                            .replace(/<\/?[^>]+(>|$)/g, '')
                            .replace(/\\r/g, '')
                            .replace(/\[Written by MAL Rewrite\]/g, '')
                            .replace(/\n{3,}/g, '\n\n')
                            .trim();
                        bioEl.value = cleanBio;
                    }
                }
            } catch (_) {
                // Biarkan user tetap bisa simpan manual jika detail bio gagal diambil
            } finally {
                if (loadingEl) loadingEl.classList.add('hidden');
            }
        }

        async function showAnimeDetail(id) {
            const requestSeq = ++animeDetailRequestSeq;
            const modal = document.getElementById('detail-modal-anime');
            const imgEl = document.getElementById('det-anime-img');
            const imgLoadingEl = document.getElementById('det-anime-loading');
            const progressEl = document.getElementById('det-anime-progress');
            const charListEl = document.getElementById('det-anime-chars-list');
            const charCountEl = document.getElementById('det-anime-chars-count');

            // Reset seketika
            modal.removeAttribute('data-status');
            progressEl.style.width = '0%';
            imgEl.style.opacity = '0';
            imgLoadingEl?.classList.remove('hidden');
            document.getElementById('det-anime-judul').textContent = '';
            const detGenresEl = document.getElementById('det-anime-genres');
            if (detGenresEl) {
                detGenresEl.innerHTML = '';
                detGenresEl.classList.add('hidden');
            }
            document.getElementById('det-anime-eps').textContent = '';
            currentDetailAnimeChars = [];
            currentDetailAnimeTitle = '';
            if (charCountEl) charCountEl.textContent = '...';
            renderAnimeCharacterSkeletons(charListEl, 4, false);

            modal.classList.add('open');

            const res = await fetch(`api.php?action=get_anime_details&id=${id}`);
            const a = await res.json();

            if (!a || requestSeq !== animeDetailRequestSeq) return;

            const img = resolveMediaUrl(a.gambar_path || `https://api.dicebear.com/7.x/shapes/svg?seed=${a.id}`);
            const pct = a.eps_total > 0 ? Math.min(100, Math.round((a.eps_nonton / a.eps_total) * 100)) : 0;
            const labels = { watching: 'Watching', completed: 'Completed', on_hold: 'On Hold', dropped: 'Dropped', plan_to_watch: 'Plan' };

            imgEl.onload = () => {
                if (requestSeq === animeDetailRequestSeq) {
                    imgLoadingEl?.classList.add('hidden');
                    imgEl.style.opacity = '1';
                }
            };
            imgEl.src = img;
            modal.setAttribute('data-status', a.status || '');
            document.getElementById('det-anime-judul').textContent = a.judul;
            document.getElementById('det-anime-status').textContent = labels[a.status];
            document.getElementById('det-anime-status').className = `status-badge status-${a.status} mb-3 inline-block`;
            if (detGenresEl) {
                const genresList = parseAnimeGenresList(a.genres);
                if (genresList.length > 0) {
                    detGenresEl.innerHTML = genresList.map(g => `<span class="lg-glass-chip det-genre-chip">${escHtml(g)}</span>`).join('');
                    detGenresEl.classList.remove('hidden');
                } else {
                    detGenresEl.innerHTML = '';
                    detGenresEl.classList.add('hidden');
                }
            }
            document.getElementById('det-anime-eps').textContent = `${a.eps_nonton} / ${a.eps_total || '?'} Episode (${pct}%)`;

            // Langsung isi tanpa delay atau animasi
            progressEl.style.width = pct + '%';

            loadDetailAnimeCharacters(a, requestSeq);
        }

        // Fungsi Detail Waifu
        async function showWaifuDetail(id) {
            const requestSeq = ++waifuDetailRequestSeq;
            const modal = document.getElementById('detail-modal-waifu');
            const bannerEl = document.getElementById('det-waifu-banner');
            const pictEl = document.getElementById('det-waifu-pict');
            const pictLoadingEl = document.getElementById('det-waifu-loading');
            const galleryContainer = document.querySelector('#detail-modal-waifu .grid');

            // Bersihkan konten lama dulu agar tidak carry-over saat ganti item cepat.
            bannerEl.style.backgroundImage = '';
            pictEl.style.opacity = '0';
            pictLoadingEl?.classList.remove('hidden');
            document.getElementById('det-waifu-nama').textContent = '';
            const detWaifuAnimeEl = document.getElementById('det-waifu-anime');
            if (detWaifuAnimeEl) detWaifuAnimeEl.textContent = '';
            const detWaifuSeriesEl = document.getElementById('det-waifu-series-links');
            if (detWaifuSeriesEl) {
                detWaifuSeriesEl.innerHTML = '';
                detWaifuSeriesEl.classList.add('hidden');
            }
            document.getElementById('det-waifu-bio').textContent = '';
            if (galleryContainer) galleryContainer.innerHTML = '';

            modal.classList.add('open');

            const res = await fetch(`api.php?action=get_waifu_details&id=${id}`);
            const w = await res.json();
            if (!w || requestSeq !== waifuDetailRequestSeq) return;

            const pict = resolveMediaUrl(w.pict_path || w.official_pict_url || 'https://api.dicebear.com/7.x/adventurer/svg?seed=' + w.nama);
            document.getElementById('det-waifu-banner').style.backgroundImage = `url(${pict})`;
            pictEl.dataset.errorHandled = '0';
            pictEl.onload = () => {
                if (requestSeq !== waifuDetailRequestSeq) return;
                pictLoadingEl?.classList.add('hidden');
                pictEl.style.opacity = '1';
            };
            pictEl.onerror = () => {
                if (requestSeq !== waifuDetailRequestSeq) return;
                if (pictEl.dataset.errorHandled === '1') {
                    pictLoadingEl?.classList.add('hidden');
                    pictEl.style.opacity = '1';
                    return;
                }
                pictEl.dataset.errorHandled = '1';
                pictEl.src = `https://api.dicebear.com/7.x/adventurer/svg?seed=${encodeURIComponent(w.nama || 'waifu')}`;
            };
            pictEl.src = pict;
            document.getElementById('det-waifu-nama').textContent = w.nama;
            if (detWaifuAnimeEl) {
                detWaifuAnimeEl.textContent = w.anime_asal || '';
            }
            if (detWaifuSeriesEl) {
                const seriesAnimes = getSeriesAnimesForTitle(w.anime_asal || '');
                const extraParts = String(w.anime_asal || '').split('•').map(s => s.trim()).filter(Boolean);
                if (seriesAnimes.length > 0) {
                    const animeChips = seriesAnimes.map(a => `
                        <button type="button" onclick="openAnimeFromWaifuDetail(${a.id})"
                            class="lg-glass-chip det-genre-chip hover:opacity-90 cursor-pointer">
                            🎬 ${escHtml(a.judul)}
                        </button>
                    `).join('');
                    detWaifuSeriesEl.innerHTML = animeChips;
                    detWaifuSeriesEl.classList.remove('hidden');
                } else if (w.anime_asal && String(w.anime_asal).trim().toLowerCase() !== 'unknown origin') {
                    const safeOrigin = normalizeAnimeSeriesBase(extraParts[0] || w.anime_asal).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                    detWaifuSeriesEl.innerHTML = `
                        <span class="lg-glass-chip det-genre-chip opacity-75">Belum ada di Daftar Anime</span>
                        <button type="button" onclick="openAddAnimeFromWaifuOrigin('${safeOrigin}')"
                            class="lg-glass-chip det-genre-chip cursor-pointer hover:opacity-90">
                            ＋ Tambah ke Anime
                        </button>
                    `;
                    detWaifuSeriesEl.classList.remove('hidden');
                }
            }
            document.getElementById('det-waifu-bio').textContent = w.bio || 'No description.';

            // Tampilkan semua koleksi foto ART
            if (galleryContainer) {
                galleryContainer.className = "grid grid-cols-2 sm:grid-cols-3 gap-2 mt-4";
                galleryContainer.innerHTML = (w.gallery || []).map(img => `
                    <div class="card-image-wrap relative w-full h-24 rounded-xl overflow-hidden bg-black/20">
                        <img src="${resolveMediaUrl(img.image_path)}" data-base-src="${resolveMediaUrl(img.image_path)}" class="w-full h-24 object-cover rounded-xl cursor-zoom-in opacity-0" loading="eager" decoding="async" onload="handleCardImageLoad(this)" onerror="handleCardImageError(this)" onclick="openLightbox('${img.image_path}')">
                        <div class="card-image-loading absolute inset-0 flex items-center justify-center">
                            <div class="h-6 w-6 rounded-full border-4 border-pink-300/20 border-t-pink-300 animate-spin"></div>
                        </div>
                    </div>
                `).join('');
            }
        }

        // Handler klik luar modal untuk menutup
        function closeDetailAnime(e) {
            if (!e || e.target === document.getElementById('detail-modal-anime')) {
                document.getElementById('detail-modal-anime').classList.remove('open');
            }
        }

        function closeDetailWaifu(e) {
            if (!e || e.target === document.getElementById('detail-modal-waifu')) {
                document.getElementById('detail-modal-waifu').classList.remove('open');
            }
        }

        // Fallback helper untuk modal berbasis id agar kompatibel dengan markup lama/baru.
        function openModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.add('open');
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('open');
        }

        // index.php — Tambahkan fungsi kontrol baru

        // === REUSABLE DRAGGABLE LIQUID SWITCHER & MORPHING DROPDOWN HELPERS ===
        function openLiquidDropdown(menu, triggerBtn) {
            if (!menu) return;
            document.querySelectorAll('.custom-dropdown-menu.show, .custom-dropdown-menu.open').forEach((other) => {
                if (other !== menu) {
                    const otherWrapper = other.closest('.custom-select-wrapper');
                    const otherBtn = otherWrapper ? otherWrapper.querySelector('.custom-select-btn') : null;
                    closeLiquidDropdown(other, otherBtn);
                }
            });
            if (menu._lgCloseTimer) {
                clearTimeout(menu._lgCloseTimer);
                menu._lgCloseTimer = null;
            }
            if (triggerBtn && menu.closest('#anime-modal, #waifu-modal')) {
                const box = triggerBtn.closest('.modal-box');
                const btnRect = triggerBtn.getBoundingClientRect();
                const boundsTop = box ? box.getBoundingClientRect().top : 0;
                const boundsBottom = box ? box.getBoundingClientRect().bottom : window.innerHeight;
                const spaceAbove = btnRect.top - boundsTop;
                const spaceBelow = boundsBottom - btnRect.bottom;
                if (spaceAbove < 210 && spaceBelow > spaceAbove) {
                    menu.classList.remove('lg-drop-up');
                    menu.style.top = 'calc(100% + 8px)';
                    menu.style.bottom = 'auto';
                } else {
                    menu.classList.add('lg-drop-up');
                    menu.style.top = 'auto';
                    menu.style.bottom = 'calc(100% + 10px)';
                }
            }
            menu.classList.remove('closing');
            menu.classList.add('show', 'open');
            if (triggerBtn) triggerBtn.classList.add('is-dropdown-open');
        }

        function closeLiquidDropdown(menu, triggerBtn, onClosed) {
            if (!menu) {
                if (typeof onClosed === 'function') onClosed();
                return;
            }
            if (menu._lgCloseTimer) {
                clearTimeout(menu._lgCloseTimer);
                menu._lgCloseTimer = null;
            }
            if (triggerBtn) triggerBtn.classList.remove('is-dropdown-open');
            const isReduceMotion = document.body.classList.contains('reduce-motion');
            if (isReduceMotion || (!menu.classList.contains('show') && !menu.classList.contains('open'))) {
                menu.classList.remove('show', 'open', 'closing');
                if (typeof onClosed === 'function') onClosed();
                return;
            }
            menu.classList.remove('show', 'open');
            menu.classList.add('closing');
            menu._lgCloseTimer = setTimeout(() => {
                menu.classList.remove('closing');
                menu._lgCloseTimer = null;
                if (typeof onClosed === 'function') onClosed();
            }, 240);
        }

        window.openLiquidDropdown = openLiquidDropdown;
        window.closeLiquidDropdown = closeLiquidDropdown;

        window.enhanceLiquidBubbleSwitcher = function (container) {
            if (!container) return;
            const thumb = container.querySelector('.layer, .bnav-layer, .lg-dash-switch-thumb, .lg-theme-switch-thumb, .auth-tab-slider');
            if (!thumb) return;

            if (!thumb.querySelector('.lg-bubble-shadow')) {
                const shadow = document.createElement('span');
                shadow.className = 'lg-bubble-shadow';
                shadow.setAttribute('aria-hidden', 'true');

                const liquids = document.createElement('span');
                liquids.className = 'lg-bubble-liquids';
                liquids.setAttribute('aria-hidden', 'true');
                const blob = document.createElement('span');
                blob.className = 'lg-bubble-goo-blob';
                liquids.appendChild(blob);

                const cover = document.createElement('span');
                cover.className = 'lg-bubble-cover';
                cover.setAttribute('aria-hidden', 'true');

                const rim = document.createElement('span');
                rim.className = 'lg-bubble-rim';
                rim.setAttribute('aria-hidden', 'true');

                thumb.appendChild(shadow);
                thumb.appendChild(liquids);
                thumb.appendChild(cover);
                thumb.appendChild(rim);
            } else if (!thumb.querySelector('.lg-bubble-rim')) {
                const rim = document.createElement('span');
                rim.className = 'lg-bubble-rim';
                rim.setAttribute('aria-hidden', 'true');
                thumb.appendChild(rim);
            }

            if (container.dataset.lgBubbleBound === '1') return;
            container.dataset.lgBubbleBound = '1';

            const releaseBubble = () => {
                if (!container.classList.contains('is-dragging')) {
                    container.classList.remove('is-bubble-active');
                    container.style.setProperty('--lg-delta', '0');
                }
            };

            container.addEventListener('pointerdown', () => {
                if (document.body.classList.contains('reduce-motion')) return;
                clearTimeout(container._lgBubbleTimer);
                container.classList.add('is-bubble-active');
            }, { passive: true });

            const isBottomNav = container.id === 'bottom-nav-switcher';

            container.addEventListener('pointerup', () => {
                clearTimeout(container._lgBubbleTimer);
                container._lgBubbleTimer = setTimeout(releaseBubble, isBottomNav ? 180 : 120);
            }, { passive: true });

            container.addEventListener('pointercancel', releaseBubble, { passive: true });

            container.addEventListener('change', () => {
                window.triggerLiquidBubblePulse(container, isBottomNav ? 280 : 150);
            });
        };

        window.triggerLiquidBubblePulse = function (container, durationMs = 280) {
            if (!container || document.body.classList.contains('reduce-motion')) return;
            window.enhanceLiquidBubbleSwitcher(container);
            clearTimeout(container._lgBubbleTimer);
            container.classList.add('is-bubble-active');
            container._lgBubbleTimer = setTimeout(() => {
                if (!container.classList.contains('is-dragging')) {
                    container.classList.remove('is-bubble-active');
                    container.style.setProperty('--lg-delta', '0');
                }
            }, durationMs);
        };

        window.initDraggableLiquidSwitcher = function (container, customOpts = {}) {
            if (!container) return;
            window.enhanceLiquidBubbleSwitcher(container);
            if (container.dataset.lgDragReady === '1') return;
            container.dataset.lgDragReady = '1';
            container.classList.add('lg-draggable-switcher');
            container.setAttribute('data-prevent-page-swipe', 'true');

            ['touchstart', 'touchmove', 'touchend'].forEach((evt) => {
                container.addEventListener(evt, (e) => e.stopPropagation(), { passive: true });
            });

            const getItems = () => {
                if (typeof customOpts.getItems === 'function') return Array.from(customOpts.getItems(container));
                const labels = container.querySelectorAll('label');
                if (labels.length) return Array.from(labels);
                return Array.from(container.querySelectorAll('.lg-dash-switch-opt, .lg-theme-switch-opt, .auth-tab'));
            };

            const getThumb = () => {
                if (typeof customOpts.getThumb === 'function') return customOpts.getThumb(container);
                return container.querySelector('.layer, .lg-dash-switch-thumb, .lg-theme-switch-thumb, .auth-tab-slider');
            };

            const getActiveIndex = (items) => {
                const idx = items.findIndex((el) => {
                    const inp = el.querySelector('input[type="radio"]');
                    if (inp) return inp.checked;
                    return el.classList.contains('is-active') || el.classList.contains('active');
                });
                return idx >= 0 ? idx : 0;
            };

            const activateItem = (item) => {
                if (!item) return;
                const inp = item.querySelector('input[type="radio"]');
                if (inp) {
                    if (!inp.checked) {
                        inp.checked = true;
                        inp.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                } else {
                    isProgrammaticActivate = true;
                    try { item.click(); } finally { isProgrammaticActivate = false; }
                }
            };

            const pulseClass = (cls, duration = 380) => {
                container.classList.remove('press-bounce', 'hit-edge-left', 'hit-edge-right');
                void container.offsetWidth;
                container.classList.add(cls);
                setTimeout(() => container.classList.remove(cls), duration);
            };

            let startX = 0;
            let lastMoveX = 0;
            let smoothedDelta = 0;
            let startThumbLeft = 0;
            let activeIdx = 0;
            let dragging = false;
            let hasDragged = false;
            let suppressClickOnce = false;
            let isProgrammaticActivate = false;
            let pointerId = null;
            let minLeft = 0;
            let maxLeft = 0;
            let currentThumbLeft = 0;
            let edgeHit = '';
            let moveRaf = null;

            container.addEventListener('click', (e) => {
                if (isProgrammaticActivate) return;
                if (suppressClickOnce) {
                    suppressClickOnce = false;
                    e.preventDefault();
                    e.stopPropagation();
                }
            }, true);

            container.addEventListener('pointerdown', (e) => {
                if (e.button !== 0 && e.pointerType === 'mouse') return;
                const items = getItems();
                const thumb = getThumb();
                if (!items.length || !thumb) return;

                activeIdx = getActiveIndex(items);
                pointerId = e.pointerId;
                startX = e.clientX;
                lastMoveX = e.clientX;
                smoothedDelta = 0;
                dragging = true;
                hasDragged = false;
                edgeHit = '';

                if (typeof thumb.getAnimations === 'function') {
                    thumb.getAnimations().forEach(a => {
                        if (typeof CSSAnimation !== 'undefined' && a instanceof CSSAnimation) {
                            a.cancel();
                        }
                    });
                }

                const cs = window.getComputedStyle(container);
                const padL = parseFloat(cs.paddingLeft) || 0;
                const padR = parseFloat(cs.paddingRight) || 0;
                const activeEl = items[activeIdx];
                const thumbW = thumb.offsetWidth || (activeEl ? activeEl.offsetWidth : 0);
                const trackWidth = Math.max(container.clientWidth, container.scrollWidth || 0);
                minLeft = padL;
                maxLeft = Math.max(minLeft, trackWidth - padR - thumbW);
                const actualLeft = activeEl ? activeEl.offsetLeft : thumb.offsetLeft;
                startThumbLeft = Math.max(minLeft, Math.min(maxLeft, actualLeft));
                currentThumbLeft = startThumbLeft;
            });

            container.addEventListener('pointermove', (e) => {
                if (!dragging || e.pointerId !== pointerId) return;
                const dx = e.clientX - startX;
                if (!hasDragged && Math.abs(dx) <= 6) return;

                const thumb = getThumb();
                if (!thumb) return;

                if (!hasDragged) {
                    hasDragged = true;
                    container.classList.add('is-dragging');
                    try { container.setPointerCapture(e.pointerId); } catch (_) { }
                }

                const instantStep = e.clientX - lastMoveX;
                lastMoveX = e.clientX;
                smoothedDelta = (smoothedDelta * 0.72) + (Math.min(8, Math.abs(instantStep) * 0.55) * 0.28);

                const trackWidth = Math.max(container.clientWidth, container.scrollWidth || 0);
                const rawLeft = startThumbLeft + dx;
                let clampedLeft = rawLeft;
                edgeHit = '';
                if (rawLeft < minLeft) {
                    const over = Math.min(4, (minLeft - rawLeft) * 0.14);
                    clampedLeft = Math.max(0, minLeft - over);
                    edgeHit = 'left';
                } else if (rawLeft > maxLeft) {
                    const over = Math.min(4, (rawLeft - maxLeft) * 0.14);
                    clampedLeft = Math.min(trackWidth - thumb.offsetWidth, maxLeft + over);
                    edgeHit = 'right';
                }

                currentThumbLeft = clampedLeft;
                const rimAngle = (135 + Math.max(-55, Math.min(55, dx * 0.65))).toFixed(1) + 'deg';
                container.style.setProperty('--lg-delta', smoothedDelta.toFixed(2));
                container.style.setProperty('--lg-rim-angle', rimAngle);
                if (!moveRaf) {
                    moveRaf = requestAnimationFrame(() => {
                        moveRaf = null;
                        if (!dragging) return;
                        const activeThumb = getThumb();
                        if (activeThumb) {
                            activeThumb.style.left = currentThumbLeft + 'px';
                        }
                    });
                }
            });

            const finishDrag = (e) => {
                if (!dragging || (e.pointerId !== undefined && e.pointerId !== pointerId)) return;
                dragging = false;
                if (moveRaf) {
                    cancelAnimationFrame(moveRaf);
                    moveRaf = null;
                }
                const items = getItems();
                const thumb = getThumb();

                if (!hasDragged) {
                    const targetItem = e.target && e.target.closest ? items.find((it) => it === e.target || it.contains(e.target)) : null;
                    const targetIdx = targetItem ? items.indexOf(targetItem) : -1;
                    if (targetIdx === activeIdx) {
                        pulseClass('press-bounce', 340);
                    }
                    return;
                }

                container.classList.remove('is-dragging');
                container.classList.remove('is-bubble-active');
                container.style.setProperty('--lg-delta', '0');
                container.style.setProperty('--lg-rim-angle', '135deg');
                const thumbWidth = thumb ? thumb.offsetWidth : 0;
                const thumbCenter = currentThumbLeft + thumbWidth / 2;
                let bestIdx = activeIdx;
                let bestDist = Infinity;
                items.forEach((it, i) => {
                    const center = it.offsetLeft + it.offsetWidth / 2;
                    const dist = Math.abs(thumbCenter - center);
                    if (dist < bestDist) {
                        bestDist = dist;
                        bestIdx = i;
                    }
                });

                const isStatusFilter = container.id === 'switcher-anime-status';
                const isModern2 = container.classList.contains('modern-switcher');

                if (bestIdx !== activeIdx) {
                    if (isStatusFilter) {
                        const targetLbl = items[bestIdx];
                        const targetInp = targetLbl ? targetLbl.querySelector('input[type="radio"]') : null;
                        if (thumb) {
                            thumb.style.left = currentThumbLeft + 'px';
                            thumb.style.transform = '';
                        }
                        container.classList.add('lg-drag-snap');
                        if (thumb) void thumb.offsetWidth;
                        container.dataset.fromDrag = '1';
                        if (targetInp) targetInp.checked = true;
                        if (thumb && targetLbl) {
                            thumb.style.left = targetLbl.offsetLeft + 'px';
                            thumb.style.width = targetLbl.offsetWidth + 'px';
                        }
                        requestAnimationFrame(() => {
                            if (targetInp) {
                                targetInp.dispatchEvent(new Event('change', { bubbles: true }));
                            } else {
                                activateItem(targetLbl);
                            }
                        });
                        setTimeout(() => {
                            container.classList.remove('lg-drag-snap');
                            delete container.dataset.fromDrag;
                        }, 270);
                    } else if (isModern2) {
                        if (thumb) {
                            thumb.style.left = currentThumbLeft + 'px';
                            thumb.style.transform = '';
                        }
                        container.classList.add('lg-drag-snap');
                        if (thumb) void thumb.offsetWidth;

                        container.dataset.fromDrag = '1';
                        const targetInp = items[bestIdx] ? items[bestIdx].querySelector('input[type="radio"]') : null;
                        if (targetInp) {
                            targetInp.checked = true;
                        }

                        if (thumb) thumb.style.left = '';

                        requestAnimationFrame(() => {
                            if (targetInp) {
                                targetInp.dispatchEvent(new Event('change', { bubbles: true }));
                            } else {
                                activateItem(items[bestIdx]);
                            }
                        });

                        setTimeout(() => {
                            container.classList.remove('lg-drag-snap');
                            delete container.dataset.fromDrag;
                        }, 260);
                    } else {
                        if (thumb) {
                            thumb.style.left = currentThumbLeft + 'px';
                            thumb.style.transform = '';
                        }
                        activateItem(items[bestIdx]);
                        container.classList.add('lg-drag-snap');
                        if (thumb) void thumb.offsetWidth;
                        if (thumb) {
                            thumb.style.left = '';
                            thumb.style.transform = '';
                        }
                        setTimeout(() => container.classList.remove('lg-drag-snap'), 260);
                    }
                } else {
                    if (isStatusFilter && typeof syncAnimeStatusLayer === 'function') {
                        if (thumb) thumb.style.transform = '';
                        syncAnimeStatusLayer();
                    } else {
                        if (thumb) {
                            thumb.style.left = currentThumbLeft + 'px';
                            thumb.style.transform = '';
                        }
                        container.classList.add('lg-drag-snap');
                        if (thumb) void thumb.offsetWidth;
                        if (thumb) {
                            thumb.style.left = '';
                            thumb.style.transform = '';
                        }
                        setTimeout(() => container.classList.remove('lg-drag-snap'), 320);
                    }
                    // Biarkan scale droplet settle dengan mulus tanpa memicu keyframe kedua yang bikin jitter
                }

                // Suppress any trailing native click from the drag gesture AFTER activateItem ran
                suppressClickOnce = true;
                setTimeout(() => { suppressClickOnce = false; }, 160);
            };

            container.addEventListener('pointerup', finishDrag);
            container.addEventListener('pointercancel', finishDrag);
        };

        function toggleCustomDropdown() {
            const menu = document.getElementById('custom-sort-menu');
            const btn = document.querySelector('[onclick="toggleCustomDropdown()"]');
            if (!menu) return;
            if (menu.classList.contains('show') || menu.classList.contains('open')) {
                closeLiquidDropdown(menu, btn);
            } else {
                openLiquidDropdown(menu, btn);
            }
        }

        function selectSort(field) {
            changeSortField(field);
            const menu = document.getElementById('custom-sort-menu');
            const btn = document.querySelector('[onclick="toggleCustomDropdown()"]');
            closeLiquidDropdown(menu, btn, () => {
                renderAnimeSubControls();
                const newBtn = document.querySelector('[onclick="toggleCustomDropdown()"]');
                if (newBtn) {
                    newBtn.classList.remove('dropdown-picked');
                    void newBtn.offsetWidth;
                    newBtn.classList.add('dropdown-picked');
                }
            });
        }

        window.addEventListener('click', function (e) {
            const menu = document.getElementById('custom-sort-menu');
            const btn = document.querySelector('[onclick="toggleCustomDropdown()"]');
            if (menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) {
                closeLiquidDropdown(menu, btn);
            }
            const waifuMenu = document.getElementById('waifu-custom-sort-menu');
            const waifuBtn = document.querySelector('[onclick="toggleWaifuCustomDropdown()"]');
            if (waifuMenu && waifuBtn && !waifuMenu.contains(e.target) && !waifuBtn.contains(e.target)) {
                closeLiquidDropdown(waifuMenu, waifuBtn);
            }
            const originMenu = document.getElementById('waifu-origin-menu');
            const originBtn = document.getElementById('waifu-origin-btn');
            if (originMenu && originBtn && !originMenu.contains(e.target) && !originBtn.contains(e.target)) {
                closeLiquidDropdown(originMenu, originBtn);
            }
        });

        window.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            document.querySelectorAll('.custom-dropdown-menu.show, .custom-dropdown-menu.open').forEach((menu) => {
                const wrapper = menu.closest('.custom-select-wrapper');
                const btn = wrapper
                    ? wrapper.querySelector('.custom-select-btn')
                    : (menu.id === 'custom-sort-menu'
                        ? document.querySelector('[onclick="toggleCustomDropdown()"]')
                        : (menu.id === 'waifu-custom-sort-menu'
                            ? document.querySelector('[onclick="toggleWaifuCustomDropdown()"]')
                            : (menu.id === 'waifu-origin-menu'
                                ? document.getElementById('waifu-origin-btn')
                                : null)));
                closeLiquidDropdown(menu, btn);
            });
            const statsModal = document.getElementById('genre-stats-modal');
            if (statsModal && statsModal.classList.contains('open')) {
                statsModal.classList.remove('open');
            }
        });

        function openGenreStatsModal() {
            const modal = document.getElementById('genre-stats-modal');
            if (!modal) return;

            const ratioGrid = document.getElementById('stats-fav-ratio-grid');
            const genreBars = document.getElementById('stats-top-genres-bars');
            const waifuOriginBars = document.getElementById('stats-top-waifu-origins-bars');

            const totalA = allAnimes.length;
            const favA = allAnimes.filter(a => Number(a.is_fav) === 1).length;
            const pctFavA = totalA > 0 ? Math.round((favA / totalA) * 100) : 0;

            const totalW = allWaifus.length;
            const favW = allWaifus.filter(w => Number(w.is_fav) === 1).length;
            const pctFavW = totalW > 0 ? Math.round((favW / totalW) * 100) : 0;

            if (ratioGrid) {
                ratioGrid.innerHTML = `
                    <div class="stats-ratio-card">
                        <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                            <span>Anime Favorit</span>
                            <span>${pctFavA}%</span>
                        </div>
                        <div class="stats-bar-track mb-1.5">
                            <div class="stats-bar-fill" style="width:${pctFavA}%"></div>
                        </div>
                        <p class="text-[11px] opacity-70">${favA} dari ${totalA} judul</p>
                    </div>
                    <div class="stats-ratio-card">
                        <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                            <span>Waifu Favorit</span>
                            <span>${pctFavW}%</span>
                        </div>
                        <div class="stats-bar-track mb-1.5">
                            <div class="stats-bar-fill" style="width:${pctFavW}%"></div>
                        </div>
                        <p class="text-[11px] opacity-70">${favW} dari ${totalW} karakter</p>
                    </div>
                `;
            }

            const buildInteractiveLineChartHtml = (items, handlerName, unitLabel, gradId, accentColor) => {
                const W = 440;
                const H = 162;
                const padL = 24;
                const padR = 24;
                const padT = 26;
                const padB = 34;
                const plotW = W - padL - padR;
                const plotH = H - padT - padB;
                const maxVal = Math.max(1, ...items.map(it => Number(it.count || 0)));

                const coords = items.map((it, i) => {
                    const x = items.length === 1
                        ? padL + plotW / 2
                        : padL + (i / (items.length - 1)) * plotW;
                    const y = padT + plotH - ((Number(it.count || 0) / maxVal) * plotH);
                    const shortLabel = it.label.length > 9 ? it.label.slice(0, 8) + '…' : it.label;
                    const safeKey = String(it.key || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                    return { x, y, count: it.count, label: it.label, shortLabel, safeKey };
                });

                const linePoints = coords.map(c => `${c.x.toFixed(1)},${c.y.toFixed(1)}`).join(' ');
                const areaPath = coords.length > 1
                    ? `M ${coords[0].x.toFixed(1)},${(padT + plotH).toFixed(1)} ` +
                      coords.map(c => `L ${c.x.toFixed(1)},${c.y.toFixed(1)}`).join(' ') +
                      ` L ${coords[coords.length - 1].x.toFixed(1)},${(padT + plotH).toFixed(1)} Z`
                    : '';

                const gridLines = [0, 0.5, 1].map((r) => {
                    const gy = (padT + plotH * (1 - r)).toFixed(1);
                    return `<line x1="${padL}" y1="${gy}" x2="${W - padR}" y2="${gy}" stroke="currentColor" stroke-opacity="0.1" stroke-dasharray="3 3" />`;
                }).join('');

                const nodesSvg = coords.map((c) => `
                    <g class="stats-line-node" onclick="${handlerName}('${c.safeKey}')">
                        <title>${escHtml(c.label)} (${c.count} ${unitLabel})</title>
                        <circle cx="${c.x.toFixed(1)}" cy="${c.y.toFixed(1)}" r="13" fill="transparent"></circle>
                        <circle cx="${c.x.toFixed(1)}" cy="${c.y.toFixed(1)}" r="8" fill="${accentColor}" fill-opacity="0.2"></circle>
                        <circle class="node-dot" cx="${c.x.toFixed(1)}" cy="${c.y.toFixed(1)}" r="5" fill="${accentColor}" stroke="var(--surface-solid, #121622)" stroke-width="2"></circle>
                        <text x="${c.x.toFixed(1)}" y="${(c.y - 10).toFixed(1)}" text-anchor="middle" fill="var(--text-main)" font-size="10" font-weight="800">${c.count}</text>
                        <text x="${c.x.toFixed(1)}" y="${(H - 10).toFixed(1)}" text-anchor="middle" fill="var(--text-soft)" font-size="9.5" font-weight="700">${escHtml(c.shortLabel)}</text>
                    </g>
                `).join('');

                const chipsHtml = coords.map((c, idx) => `
                    <button type="button" class="stats-line-chip" onclick="${handlerName}('${c.safeKey}')">
                        <span class="opacity-65">#${idx + 1}</span>
                        <span>${escHtml(c.label)}</span>
                        <span class="opacity-70">(${c.count})</span>
                    </button>
                `).join('');

                return `
                    <div class="stats-line-card">
                        <svg viewBox="0 0 ${W} ${H}" class="w-full h-auto overflow-visible" style="color: var(--text-soft);">
                            <defs>
                                <linearGradient id="${gradId}" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="${accentColor}" stop-opacity="0.34" />
                                    <stop offset="100%" stop-color="${accentColor}" stop-opacity="0.02" />
                                </linearGradient>
                            </defs>
                            ${gridLines}
                            ${areaPath ? `<path d="${areaPath}" fill="url(#${gradId})" />` : ''}
                            ${coords.length > 1 ? `<polyline fill="none" stroke="${accentColor}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" points="${linePoints}" />` : ''}
                            ${nodesSvg}
                        </svg>
                        <div class="flex flex-wrap gap-1.5 mt-2 pt-2 border-t" style="border-color: var(--border-subtle);">
                            ${chipsHtml}
                        </div>
                    </div>
                `;
            };

            const isLightMode = document.body.classList.contains('theme-light');
            const isDarkMode = document.body.classList.contains('theme-dark');
            const genreAccent = isLightMode ? '#0f172a' : (isDarkMode ? '#e2e8f0' : '#a855f7');
            const waifuAccent = isLightMode ? '#334155' : (isDarkMode ? '#cbd5e1' : '#ec4899');

            if (genreBars) {
                const genres = (typeof getAvailableAnimeGenres === 'function')
                    ? getAvailableAnimeGenres().slice().sort((a, b) => b.count - a.count || a.label.localeCompare(b.label)).slice(0, 8)
                    : [];
                if (!genres.length) {
                    genreBars.innerHTML = `<p class="text-xs opacity-65 py-2">Belum ada data genre di daftar anime.</p>`;
                } else {
                    genreBars.innerHTML = buildInteractiveLineChartHtml(genres, 'jumpToGenreFromStats', 'anime', 'gradTopGenres', genreAccent);
                }
            }

            if (waifuOriginBars) {
                const origins = (typeof getAvailableWaifuOrigins === 'function')
                    ? getAvailableWaifuOrigins().slice().sort((a, b) => b.count - a.count || a.label.localeCompare(b.label)).slice(0, 5)
                    : [];
                if (!origins.length) {
                    waifuOriginBars.innerHTML = `<p class="text-xs opacity-65 py-2">Belum ada data asal anime di daftar waifu.</p>`;
                } else {
                    waifuOriginBars.innerHTML = buildInteractiveLineChartHtml(origins, 'jumpToWaifuOriginFromStats', 'karakter', 'gradTopWaifus', waifuAccent);
                }
            }

            modal.classList.add('open');
        }

        function closeGenreStatsModal(event) {
            const modal = document.getElementById('genre-stats-modal');
            if (!modal) return;
            if (!event || event.target === modal) {
                modal.classList.remove('open');
            }
        }

        function jumpToGenreFromStats(genreKey) {
            closeGenreStatsModal();
            selectedAnimeGenres.clear();
            selectedAnimeGenres.add(String(genreKey || '').toLowerCase());
            currentFilter = 'all';
            animeState.page = 1;
            if (typeof showPage === 'function') showPage('anime');
            setAnimeControlMode('genre');
        }

        function jumpToWaifuOriginFromStats(originKey) {
            closeGenreStatsModal();
            waifuOriginFilter = String(originKey || 'all').toLowerCase();
            waifuState.page = 1;
            if (typeof showPage === 'function') showPage('waifu');
            renderWaifuSubControls();
            renderWaifus();
        }

        document.addEventListener('DOMContentLoaded', () => {
            ['switcher-anime', 'switcher-waifu', 'switcher-fav', 'dashboard-theme-switch'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) window.initDraggableLiquidSwitcher(el);
            });
        });


        // Efek animasi Squish
        function initModernSwitchers() {
            document.querySelectorAll('.modern-switcher').forEach(switcher => {
                const radios = switcher.querySelectorAll('input[type="radio"]');
                let previousIndex = '1';

                radios.forEach((radio, index) => {
                    if (radio.checked) previousIndex = (index + 1).toString();
                });
                switcher.setAttribute('c-previous', previousIndex);

                radios.forEach((radio, index) => {
                    radio.addEventListener('change', () => {
                        if (radio.checked) {
                            const newIdx = (index + 1).toString();
                            clearTimeout(switcher._cPrevResetTimer);
                            if (switcher.dataset.fromDrag === '1') {
                                switcher.setAttribute('c-previous', newIdx);
                                previousIndex = newIdx;
                            } else {
                                switcher.setAttribute('c-previous', previousIndex);
                                previousIndex = newIdx;
                                switcher._cPrevResetTimer = setTimeout(() => {
                                    switcher.setAttribute('c-previous', newIdx);
                                }, 340);
                            }
                        }
                    });
                });
            });
        }

        // Panggil setelah halaman dimuat
        document.addEventListener('DOMContentLoaded', initModernSwitchers);

    </script>

    <div id="detail-modal-anime" class="modal-overlay" onclick="closeDetailAnime(event)">
        <div class="modal-box p-0 max-w-md">
            <div class="relative">
                <img id="det-anime-img" src=""
                    class="w-full h-64 object-contain bg-black/20 transition-opacity duration-200">
                <div id="det-anime-loading"
                    class="absolute inset-0 flex items-center justify-center bg-black/25 hidden">
                    <div class="h-9 w-9 rounded-full border-4 border-purple-300/25 border-t-purple-300 animate-spin">
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#1a1030] via-transparent to-transparent"></div>
                <button onclick="document.getElementById('detail-modal-anime').classList.remove('open')"
                    class="absolute top-4 right-4 z-20 bg-black/50 p-2 rounded-full text-white">✕</button>
            </div>
            <div class="p-6 -mt-12 relative z-10">
                <h3 id="det-anime-judul" class="text-2xl font-bold text-white mb-1 leading-tight"></h3>

                <span id="det-anime-status" class="status-badge mb-3 inline-block"></span>
                <p id="det-anime-genres" class="text-xs text-purple-300/80 mb-3 italic"></p>
                <div class="glass p-4 rounded-xl border-purple-500/20">
                    <p class="text-purple-300 text-sm mb-1">Progress Menonton</p>
                    <div class="progress-bar mb-2 h-2">
                        <div id="det-anime-progress" class="progress-fill"></div>
                    </div>
                    <p id="det-anime-eps" class="text-xs text-gray-400"></p>
                </div>
                <div id="det-anime-chars-section" class="anime-char-section mt-3">
                    <div class="anime-char-header">
                        <span class="anime-char-title">👥 Daftar Karakter</span>
                        <span id="det-anime-chars-count" class="anime-char-count">...</span>
                    </div>
                    <div id="det-anime-chars-list" class="anime-char-strip"></div>
                </div>
            </div>
        </div>
    </div>

    <div id="detail-modal-waifu" class="modal-overlay" onclick="closeDetailWaifu(event)">
        <div class="modal-box p-0 overflow-y-auto max-h-[90vh]">
            <div class="relative h-48 bg-purple-900/20">
                <div id="det-waifu-banner" class="absolute inset-0 opacity-30 bg-cover bg-center blur-sm"></div>
                <div id="det-waifu-loading"
                    class="absolute -bottom-10 left-6 w-32 h-32 rounded-full border-4 border-[#1a1030] bg-[#1a1030]/80 flex items-center justify-center z-10 hidden">
                    <div class="h-8 w-8 rounded-full border-4 border-pink-300/25 border-t-pink-300 animate-spin"></div>
                </div>
                <img id="det-waifu-pict" src=""
                    class="absolute -bottom-10 left-6 w-32 h-32 rounded-full border-4 border-[#1a1030] object-cover shadow-xl z-20 transition-opacity duration-200 cursor-pointer"
                    onclick="openLightbox(this.src)">
                <button onclick="document.getElementById('detail-modal-waifu').classList.remove('open')"
                    class="absolute top-4 right-4 bg-black/50 p-2 rounded-full text-white z-20">✕</button>
            </div>
            <div class="p-6 pt-12">
                <div class="flex items-center justify-between mb-2">
                    <h3 id="det-waifu-nama" class="text-2xl font-bold text-white"></h3>
                    <span id="det-waifu-umur" class="text-pink-400 font-semibold"></span>
                </div>
                <p id="det-waifu-anime" class="text-purple-300 text-sm mb-2"></p>
                <div id="det-waifu-series-links" class="flex flex-wrap gap-1.5 mb-4 hidden"></div>
                <p id="det-waifu-bio" class="text-gray-400 text-sm leading-relaxed mb-6 italic"></p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 mt-4"></div>
            </div>
        </div>
    </div>

    <div id="genre-stats-modal" class="modal-overlay" onclick="closeGenreStatsModal(event)">
        <div class="modal-box max-w-lg w-full max-h-[88vh] overflow-y-auto p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-widest opacity-60">Collection Insights</p>
                    <h3 class="text-xl font-extrabold" style="font-family: 'Nunito', sans-serif; color: var(--text-main);">
                        📊 Statistik Koleksi &amp; Genre
                    </h3>
                </div>
                <button type="button" onclick="closeGenreStatsModal()"
                    class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold border transition-all"
                    style="background: var(--input-bg); border-color: var(--border-subtle); color: var(--text-main);">✕</button>
            </div>
            <div id="stats-fav-ratio-grid" class="grid grid-cols-2 gap-2.5 mb-5"></div>
            <div class="mb-5">
                <p class="text-xs font-extrabold uppercase tracking-wider mb-2 opacity-75">Top Genre Anime (Klik untuk Filter)</p>
                <div id="stats-top-genres-bars"></div>
            </div>
            <div>
                <p class="text-xs font-extrabold uppercase tracking-wider mb-2 opacity-75">Top Asal Anime Waifu (Klik untuk Filter)</p>
                <div id="stats-top-waifu-origins-bars"></div>
            </div>
        </div>
    </div>

    <div id="modal-detail" class="modal-overlay" onclick="if(event.target===this) closeModal('modal-detail')">
        <div class="modal-box p-0 overflow-hidden flex flex-col">
            <div class="relative w-full h-64 sm:h-80 bg-gray-900">
                <img id="detail-pict" src="" alt="Detail" class="w-full h-full object-cover">

                <button onclick="closeModal('modal-detail')"
                    class="absolute top-4 right-4 bg-black/50 hover:bg-black/80 text-white p-2 rounded-full backdrop-blur-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div class="p-6">
                <h3 id="detail-title" class="text-3xl font-bold text-white mb-1"></h3>
                <p id="detail-subtitle" class="text-sm font-semibold text-purple-400 mb-4"></p>

                <p id="detail-bio" class="text-sm text-gray-300 leading-relaxed whitespace-pre-wrap"></p>
            </div>
        </div>
    </div>

    <script>
        // Service Worker Registration
        const isLocalHost = ['localhost', '127.0.0.1', '::1'].includes(location.hostname);
        const canUsePwaFeatures = window.isSecureContext || location.protocol === 'https:' || isLocalHost;

        if ('serviceWorker' in navigator && canUsePwaFeatures) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('./service-worker.js?v=20261205v19', { scope: './' })
                    .then(reg => {
                        console.log('SW Registered!');
                        reg.update();
                    })
                    .catch(err => console.log('SW Register Failed:', err));
            });
        } else if (!canUsePwaFeatures) {
            window.addEventListener('load', () => {
                const msg = 'PWA install butuh HTTPS. Jika dibuka dari IP lokal HTTP di HP, tombol install tidak akan muncul.';
                console.warn(msg);
                if (typeof showToast === 'function') {
                    showToast(msg, true);
                }
            });
        }

        // PWA Install Prompt Logic
        let deferredPrompt;
        const installBtn = document.getElementById('install-pwa-btn');
        const THEME_STORAGE_KEY = 'awv_theme_mode';
        const PERF_STORAGE_KEY = 'awv_performance_mode';

        function applyPerformanceMode(mode, options = {}) {
            const { silent = false } = options;
            const safeMode = mode === 'light' ? 'light' : 'full';

            if (safeMode === 'light') {
                document.body.classList.add('reduce-motion');
            } else {
                document.body.classList.remove('reduce-motion');
            }

            document.querySelectorAll('.perf-option-btn').forEach((btn) => {
                btn.classList.toggle('active', btn.dataset.perfChoice === safeMode);
            });

            try {
                localStorage.setItem(PERF_STORAGE_KEY, safeMode);
            } catch (e) { }

            if (!silent && typeof toastManager !== 'undefined' && toastManager?.add) {
                toastManager.add({
                    title: 'Mode Performa',
                    description: `Mode ${safeMode === 'light' ? 'Lightweight' : 'Full Build'} aktif.`,
                    type: 'info',
                    duration: 2200
                });
            }
        }

        function applyThemeMode(mode, options = {}) {
            const { silent = false } = options;
            const allowed = ['default', 'light', 'dark'];
            const safeMode = allowed.includes(mode) ? mode : 'default';

            document.body.classList.remove('theme-default', 'theme-light', 'theme-dark');
            document.body.classList.add('theme-' + safeMode);

            const metaTheme = document.querySelector('meta[name="theme-color"]');
            if (metaTheme) {
                const palette = {
                    default: '#0b0d17',
                    light: '#f2f5fc',
                    dark: '#090b12'
                };
                metaTheme.setAttribute('content', palette[safeMode] || palette.default);
            }

            document.querySelectorAll('.theme-option-btn[data-theme-choice]').forEach((btn) => {
                btn.classList.toggle('active', btn.dataset.themeChoice === safeMode);
            });

            const dashSwitch = document.getElementById('dashboard-theme-switch');
            if (dashSwitch) {
                dashSwitch.setAttribute('data-mode', safeMode);
                dashSwitch.querySelectorAll('.lg-dash-switch-opt').forEach((opt) => {
                    const isMatch = opt.dataset.themePick === safeMode;
                    opt.classList.toggle('is-active', isMatch);
                    opt.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
                });
            }
            window.dispatchEvent(new CustomEvent('awv-theme-changed', { detail: { mode: safeMode } }));

            try {
                localStorage.setItem(THEME_STORAGE_KEY, safeMode);
            } catch (e) {
                console.warn('Tidak bisa menyimpan preferensi tema:', e);
            }

            if (!silent && typeof toastManager !== 'undefined' && toastManager?.add) {
                const themeLabels = {
                    default: 'Default',
                    light: 'Light',
                    dark: 'Dark'
                };
                toastManager.add({
                    title: 'Tema Diganti',
                    description: `Tema ${themeLabels[safeMode] || 'Default'} aktif.`,
                    type: 'success',
                    duration: 2200
                });
            }
        }

        window.applyThemeMode = applyThemeMode;
        window.toggleQuickLiquidTheme = function () {
            const order = ['default', 'dark', 'light'];
            const cur = document.body.classList.contains('theme-light')
                ? 'light'
                : (document.body.classList.contains('theme-dark') ? 'dark' : 'default');
            const nextMode = order[(order.indexOf(cur) + 1) % order.length];
            applyThemeMode(nextMode);
        };

        function initThemeSettings() {
            const btn = document.getElementById('theme-settings-btn');
            const panel = document.getElementById('theme-settings-panel');
            if (!btn || !panel) return;
            panel.classList.remove('hidden');
            let closeTimer = null;

            const savedTheme = (() => {
                try {
                    return localStorage.getItem(THEME_STORAGE_KEY) || 'default';
                } catch (e) {
                    return 'default';
                }
            })();

            applyThemeMode(savedTheme, { silent: true });

            const savedPerf = (() => {
                try {
                    return localStorage.getItem(PERF_STORAGE_KEY) || 'full';
                } catch (e) {
                    return 'full';
                }
            })();

            applyPerformanceMode(savedPerf, { silent: true });

            const setPanelOpen = (open, onClosed = null) => {
                if (closeTimer) {
                    clearTimeout(closeTimer);
                    closeTimer = null;
                }

                if (open) {
                    panel.classList.remove('closing');
                    panel.classList.add('open');
                } else {
                    if (!panel.classList.contains('open')) {
                        btn.setAttribute('aria-expanded', 'false');
                        if (typeof onClosed === 'function') onClosed();
                        return;
                    }
                    panel.classList.remove('open');
                    panel.classList.add('closing');
                    closeTimer = setTimeout(() => {
                        panel.classList.remove('closing');
                        closeTimer = null;
                        if (typeof onClosed === 'function') onClosed();
                    }, 440);
                }

                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const willOpen = !panel.classList.contains('open');
                setPanelOpen(willOpen);
            });

            panel.querySelectorAll('.theme-option-btn[data-theme-choice]').forEach((optionBtn) => {
                optionBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const nextTheme = optionBtn.dataset.themeChoice || 'default';
                    setPanelOpen(false, () => {
                        applyThemeMode(nextTheme);
                        btn.classList.remove('theme-picked');
                        void btn.offsetWidth;
                        btn.classList.add('theme-picked');
                        setTimeout(() => btn.classList.remove('theme-picked'), 450);
                    });
                });
            });

            panel.querySelectorAll('.perf-option-btn').forEach((perfBtn) => {
                perfBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const nextPerf = perfBtn.dataset.perfChoice || 'full';
                    setPanelOpen(false, () => {
                        applyPerformanceMode(nextPerf);
                    });
                });
            });

            document.addEventListener('click', (e) => {
                if (panel.classList.contains('open') && !panel.contains(e.target) && e.target !== btn) {
                    setPanelOpen(false);
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    setPanelOpen(false);
                }
            });

            // === UBAH GAMBAR LOGIN / SIGN UP ===
            const AUTH_ART_KEY = 'awv_auth_hero_img';
            const AUTH_ART_DEFAULT = 'assets/auth-hero.jpg';
            const artPreview = document.getElementById('auth-artwork-preview');
            const artFileInput = document.getElementById('auth-artwork-file-input');
            const btnPickArt = document.getElementById('btn-pick-auth-artwork');
            const btnResetArt = document.getElementById('btn-reset-auth-artwork');

            const syncAuthArtworkPreview = () => {
                let customUrl = '';
                try { customUrl = localStorage.getItem(AUTH_ART_KEY) || ''; } catch (e) { }
                if (artPreview) {
                    artPreview.src = customUrl || AUTH_ART_DEFAULT;
                }
                if (btnResetArt) {
                    btnResetArt.classList.toggle('hidden', !customUrl);
                }
            };
            syncAuthArtworkPreview();

            if (btnPickArt && artFileInput) {
                btnPickArt.addEventListener('click', (e) => {
                    e.stopPropagation();
                    artFileInput.click();
                });

                artFileInput.addEventListener('change', (e) => {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        const img = new Image();
                        img.onload = () => {
                            const maxDim = 960;
                            let w = img.naturalWidth || img.width;
                            let h = img.naturalHeight || img.height;
                            if (w > maxDim || h > maxDim) {
                                const scale = Math.min(maxDim / w, maxDim / h);
                                w = Math.round(w * scale);
                                h = Math.round(h * scale);
                            }
                            const canvas = document.createElement('canvas');
                            canvas.width = w;
                            canvas.height = h;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(img, 0, 0, w, h);

                            let dataUrl = canvas.toDataURL('image/webp', 0.82);
                            if (!dataUrl.startsWith('data:image/webp')) {
                                dataUrl = canvas.toDataURL('image/jpeg', 0.82);
                            }

                            try {
                                const fd = new FormData();
                                fd.append('image_data', dataUrl);
                                fetch('api.php?action=upload_auth_artwork', { method: 'POST', body: fd })
                                    .then(r => r.json())
                                    .then(res => {
                                        const finalUrl = (res && res.success && res.url) ? res.url : dataUrl;
                                        try { localStorage.setItem(AUTH_ART_KEY, finalUrl); } catch (e) { }
                                        syncAuthArtworkPreview();
                                        window.dispatchEvent(new CustomEvent('awv-auth-artwork-changed'));
                                        if (typeof showToast === 'function') {
                                            showToast(res && res.success ? 'Gambar Login disimpan ke folder assets!' : 'Gambar Login disimpan lokal.');
                                        }
                                    })
                                    .catch(() => {
                                        try { localStorage.setItem(AUTH_ART_KEY, dataUrl); } catch (e) { }
                                        syncAuthArtworkPreview();
                                        window.dispatchEvent(new CustomEvent('awv-auth-artwork-changed'));
                                    });
                            } catch (err) {
                                if (typeof showToast === 'function') {
                                    showToast('Gagal menyimpan gambar.', true);
                                }
                            }
                        };
                        img.src = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                    artFileInput.value = '';
                });
            }

            if (btnResetArt) {
                btnResetArt.addEventListener('click', (e) => {
                    e.stopPropagation();
                    fetch('api.php?action=reset_auth_artwork', { method: 'POST' }).catch(() => { });
                    try { localStorage.removeItem(AUTH_ART_KEY); } catch (err) { }
                    syncAuthArtworkPreview();
                    window.dispatchEvent(new CustomEvent('awv-auth-artwork-changed'));
                    if (typeof showToast === 'function') {
                        showToast('Gambar Login dikembalikan ke default.');
                    }
                });
            }

            // === EXPORT & IMPORT DATA (MAL XML / JSON / CSV) ===
            const btnExportMal = document.getElementById('btn-export-mal-xml');
            const btnExportJson = document.getElementById('btn-export-vault-json');
            const btnImportData = document.getElementById('btn-import-data');
            const importFileInput = document.getElementById('vault-import-file-input');

            const triggerVaultDownload = (url, label) => {
                const a = document.createElement('a');
                a.href = url;
                a.rel = 'noopener';
                document.body.appendChild(a);
                a.click();
                a.remove();
                if (typeof showToast === 'function') {
                    showToast(`Mengunduh ${label}...`);
                }
            };

            if (btnExportMal) {
                btnExportMal.addEventListener('click', (e) => {
                    e.stopPropagation();
                    setPanelOpen(false, () => {
                        triggerVaultDownload('api.php?action=export_mal_xml', 'Export MyAnimeList (.xml)');
                    });
                });
            }

            if (btnExportJson) {
                btnExportJson.addEventListener('click', (e) => {
                    e.stopPropagation();
                    setPanelOpen(false, () => {
                        triggerVaultDownload('api.php?action=export_vault_json', 'Backup Vault (.json)');
                    });
                });
            }

            if (btnImportData && importFileInput) {
                btnImportData.addEventListener('click', (e) => {
                    e.stopPropagation();
                    importFileInput.click();
                });

                importFileInput.addEventListener('change', async (e) => {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;

                    const origText = btnImportData.textContent;
                    btnImportData.disabled = true;
                    btnImportData.textContent = 'Mengimpor data...';

                    try {
                        const fd = new FormData();
                        fd.append('import_file', file);
                        const res = await fetch('api.php?action=import_data', {
                            method: 'POST',
                            body: fd,
                            credentials: 'same-origin'
                        });
                        const data = await res.json();
                        if (!res.ok || !data || !data.success) {
                            throw new Error((data && data.message) || 'Gagal mengimpor file');
                        }

                        if (Number(data.needs_enrich || 0) > 0) {
                            btnImportData.textContent = 'Melengkapi poster...';
                            let afterId = 0;
                            for (let batch = 0; batch < 40; batch++) {
                                const eRes = await fetch(`api.php?action=enrich_missing_anime_meta&after_id=${afterId}`, {
                                    credentials: 'same-origin'
                                });
                                const eData = await eRes.json();
                                if (!eData || !eData.success || eData.done || !eData.next_after_id || eData.next_after_id <= afterId) {
                                    break;
                                }
                                afterId = eData.next_after_id;
                            }
                        }

                        if (typeof markLocalSyncChange === 'function') {
                            markLocalSyncChange('anime');
                            markLocalSyncChange('waifu');
                        }
                        if (typeof loadAnimes === 'function') await loadAnimes(true);
                        if (typeof loadWaifus === 'function') await loadWaifus(true);

                        setPanelOpen(false);
                        const summaryParts = [];
                        if (data.anime_added) summaryParts.push(`+${data.anime_added} anime`);
                        if (data.anime_updated) summaryParts.push(`~${data.anime_updated} update`);
                        if (data.waifu_added) summaryParts.push(`+${data.waifu_added} waifu`);
                        if (data.waifu_updated) summaryParts.push(`~${data.waifu_updated} waifu update`);
                        if (typeof showToast === 'function') {
                            showToast(`Import selesai (${summaryParts.join(', ') || 'selesai'}).`);
                        }
                    } catch (err) {
                        if (typeof showToast === 'function') {
                            showToast(err.message || 'Gagal import data.', true);
                        }
                    } finally {
                        btnImportData.disabled = false;
                        btnImportData.textContent = origText;
                        importFileInput.value = '';
                    }
                });
            }

            // === SINKRONISASI BERTAHAP ANIME & WAIFU (LINTAS PERANGKAT LAPTOP <-> HP) ===
            const SYNCED_ANIMES_STORAGE_KEY = 'awv_synced_anime_ids_v1';
            const btnSyncInc = document.getElementById('btn-sync-incremental');
            const btnSyncFull = document.getElementById('btn-sync-full');
            const pendingHintEl = document.getElementById('vault-sync-pending-hint');
            const historyTextEl = document.getElementById('vault-sync-history-text');
            const syncBox = document.getElementById('vault-sync-progress-box');
            const syncStatusEl = document.getElementById('vault-sync-status-text');
            const syncEtaEl = document.getElementById('vault-sync-eta-text');
            const syncFillEl = document.getElementById('vault-sync-progress-fill');
            const btnCancelSync = document.getElementById('btn-cancel-sync-all');
            const failedBoxEl = document.getElementById('vault-sync-failed-box');
            const failedTitleEl = document.getElementById('vault-sync-failed-title');
            const failedListEl = document.getElementById('vault-sync-failed-list');
            const btnCloseFailed = document.getElementById('btn-close-sync-failed');
            let cancelVaultSync = false;
            let isVaultSyncRunning = false;
            let localActiveRunId = '';
            let syncPersistTimer = null;

            if (btnCloseFailed && failedBoxEl) {
                btnCloseFailed.addEventListener('click', (e) => {
                    e.stopPropagation();
                    failedBoxEl.classList.add('hidden');
                });
            }

            window.getSyncedAnimeIdSet = function () {
                try {
                    const raw = JSON.parse(localStorage.getItem(SYNCED_ANIMES_STORAGE_KEY) || '[]');
                    return new Set(Array.isArray(raw) ? raw.map(Number).filter(n => n > 0) : []);
                } catch (_) {
                    return new Set();
                }
            };

            window.saveSyncedAnimeIdSet = function (set) {
                try {
                    localStorage.setItem(SYNCED_ANIMES_STORAGE_KEY, JSON.stringify(Array.from(set)));
                } catch (_) { }
            };

            function renderFailedSyncItems(failedItems = []) {
                if (!failedBoxEl || !failedListEl) return;
                if (Array.isArray(failedItems) && failedItems.length > 0) {
                    if (failedTitleEl) failedTitleEl.textContent = `⚠️ Belum tersinkron (${failedItems.length}):`;
                    failedListEl.innerHTML = failedItems.map(item =>
                        `<li class="truncate" title="${escHtml(item.title)} — ${escHtml(item.reason || '')}">• <span class="font-bold">${escHtml(item.title)}</span>${item.reason ? ` <span class="opacity-65">(${escHtml(item.reason)})</span>` : ''}</li>`
                    ).join('');
                    failedBoxEl.classList.remove('hidden');
                } else {
                    failedListEl.innerHTML = '';
                    failedBoxEl.classList.add('hidden');
                }
            }

            function renderSyncHistoryBanner(state = {}) {
                if (!historyTextEl) return;
                const summary = String(state.last_summary || '').trim();
                const at = String(state.last_run_at || '').trim();
                const modeLabel = state.last_mode === 'full' ? 'Full Sinkron' : (state.last_mode === 'incremental' ? 'Sinkron Beberapa' : '');
                if (!summary && !at) {
                    historyTextEl.classList.add('hidden');
                    historyTextEl.textContent = '';
                    return;
                }
                const prefix = [modeLabel, at].filter(Boolean).join(' • ');
                historyTextEl.textContent = `Riwayat terakhir${prefix ? ` (${prefix})` : ''}: ${summary || 'Selesai'}`;
                historyTextEl.classList.remove('hidden');
            }

            window.saveVaultSyncStateToServer = async function (patch = {}, bumpSettings = true) {
                if (document.body.classList.contains('auth-locked')) return null;
                try {
                    const bodyPayload = Object.assign({}, patch, { bump_settings: Boolean(bumpSettings) });
                    const res = await fetch('api.php?action=save_vault_sync_state', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        credentials: 'same-origin',
                        body: JSON.stringify(bodyPayload)
                    });
                    if (!res.ok) return null;
                    const data = await res.json();
                    if (bumpSettings && typeof markLocalSyncChange === 'function') {
                        markLocalSyncChange('settings');
                    }
                    return data && data.state ? data.state : null;
                } catch (_) {
                    return null;
                }
            };

            window.loadVaultSyncStateFromServer = async function () {
                if (document.body.classList.contains('auth-locked')) return null;
                try {
                    const res = await fetch(`api.php?action=get_vault_sync_state&_sync=${Date.now()}`, {
                        credentials: 'same-origin',
                        cache: 'no-store'
                    });
                    if (!res.ok) return null;
                    const data = await res.json();
                    const state = data && data.state ? data.state : null;
                    if (!state) return null;

                    if (!isVaultSyncRunning) {
                        const serverIds = new Set(Array.isArray(state.synced_ids) ? state.synced_ids.map(Number).filter(n => n > 0) : []);
                        window.saveSyncedAnimeIdSet(serverIds);
                        window.updateSyncPendingHint();
                        renderSyncHistoryBanner(state);
                        renderFailedSyncItems(state.failed_items || []);

                        if (state.is_running && state.active_run_id && state.active_run_id !== localActiveRunId) {
                            const done = Number(state.progress_done || 0);
                            const total = Math.max(1, Number(state.progress_total || 1));
                            const pct = Math.min(98, Math.max(4, Math.round((done / total) * 100)));
                            if (syncBox) syncBox.classList.remove('hidden');
                            if (syncFillEl) syncFillEl.style.width = pct + '%';
                            if (syncStatusEl) {
                                syncStatusEl.textContent = `Perangkat lain (${done}/${total}): ${state.progress_title || 'Menyinkronkan...'}`;
                            }
                            if (syncEtaEl) {
                                syncEtaEl.textContent = state.progress_eta || 'Sedang berjalan di perangkat lain...';
                            }
                            if (btnCancelSync) btnCancelSync.classList.add('hidden');
                            if (btnSyncInc) btnSyncInc.disabled = true;
                            if (btnSyncFull) btnSyncFull.disabled = true;
                        } else {
                            if (btnCancelSync) btnCancelSync.classList.remove('hidden');
                            if (btnSyncInc) btnSyncInc.disabled = false;
                            if (btnSyncFull) btnSyncFull.disabled = false;
                            if (syncBox && !syncBox.classList.contains('hidden')) {
                                syncBox.classList.add('hidden');
                                if (syncFillEl) syncFillEl.style.width = '0%';
                            }
                        }
                    }
                    return state;
                } catch (_) {
                    return null;
                }
            };

            window.markAnimeIdSynced = function (animeId, synced = true, persistRemote = true) {
                const idNum = Number(animeId || 0);
                if (idNum <= 0) return;
                const set = window.getSyncedAnimeIdSet();
                if (synced) set.add(idNum);
                else set.delete(idNum);
                window.saveSyncedAnimeIdSet(set);
                if (typeof window.updateSyncPendingHint === 'function') window.updateSyncPendingHint();
                if (persistRemote && !isVaultSyncRunning) {
                    clearTimeout(syncPersistTimer);
                    syncPersistTimer = setTimeout(() => {
                        const latestIds = Array.from(window.getSyncedAnimeIdSet());
                        window.saveVaultSyncStateToServer({ synced_ids: latestIds }, true);
                    }, 350);
                }
            };

            function formatSyncEta(seconds) {
                const s = Math.max(0, Math.round(Number(seconds) || 0));
                if (s < 1) return '< 1 dtk';
                if (s < 60) return `~${s} dtk`;
                const mins = Math.floor(s / 60);
                const remSec = s % 60;
                if (mins >= 60) {
                    const hrs = Math.floor(mins / 60);
                    const remMin = mins % 60;
                    return remMin > 0 ? `~${hrs} jam ${remMin} mnt` : `~${hrs} jam`;
                }
                return remSec > 0 ? `~${mins} mnt ${remSec} dtk` : `~${mins} mnt`;
            }

            window.updateSyncPendingHint = function () {
                const list = Array.isArray(allAnimes) ? allAnimes : [];
                const syncedSet = window.getSyncedAnimeIdSet();
                const pendingCount = list.filter(a => !syncedSet.has(Number(a.id))).length;
                if (btnSyncInc) {
                    btnSyncInc.textContent = pendingCount > 0
                        ? `🔄 Sinkron Beberapa (${pendingCount})`
                        : '🔄 Sinkron Beberapa';
                }
                if (pendingHintEl) {
                    if (!list.length) {
                        pendingHintEl.textContent = 'Belum ada daftar anime.';
                    } else if (pendingCount === 0) {
                        pendingHintEl.textContent = `Semua ${list.length} anime sudah disinkron ✓`;
                    } else {
                        pendingHintEl.textContent = `${pendingCount} dari ${list.length} anime belum disinkron (estimasi ${formatSyncEta(pendingCount * 1.25)})`;
                    }
                }
            };

            window.updateSyncPendingHint();
            if (!document.body.classList.contains('auth-locked')) {
                window.loadVaultSyncStateFromServer();
            }

            if (btnCancelSync) {
                btnCancelSync.addEventListener('click', (e) => {
                    e.stopPropagation();
                    cancelVaultSync = true;
                    if (syncStatusEl) syncStatusEl.textContent = 'Menghentikan... progres tersimpan';
                });
            }

            async function runVaultSync(mode = 'incremental') {
                if (isVaultSyncRunning) return;
                const remoteState = await window.loadVaultSyncStateFromServer();
                if (remoteState && remoteState.is_running && remoteState.active_run_id !== localActiveRunId) {
                    if (typeof showToast === 'function') {
                        showToast('Sinkronisasi sedang berjalan di perangkat lain.', true);
                    }
                    return;
                }

                const allList = Array.isArray(allAnimes) ? allAnimes.slice() : [];
                if (!allList.length) {
                    if (typeof showToast === 'function') showToast('Daftar anime masih kosong.', true);
                    return;
                }

                if (mode === 'full') {
                    window.saveSyncedAnimeIdSet(new Set());
                    window.updateSyncPendingHint();
                }

                const syncedSet = window.getSyncedAnimeIdSet();
                const listToSync = mode === 'full'
                    ? allList
                    : allList.filter(a => !syncedSet.has(Number(a.id)));

                const animeMissingMeta = (a) => !Number(a.mal_id || 0)
                    || !String(a.genres || '').trim()
                    || Number(a.eps_total || 0) <= 0
                    || !String(a.gambar_path || '').trim();
                const needMetaEnrich = mode === 'full' || listToSync.some(animeMissingMeta);

                if (mode === 'incremental' && listToSync.length === 0 && !needMetaEnrich) {
                    if (typeof showToast === 'function') {
                        showToast('Semua anime sudah tersinkron. Pakai "Full Sinkron" jika ingin cek ulang semua.');
                    }
                    return;
                }

                isVaultSyncRunning = true;
                cancelVaultSync = false;
                localActiveRunId = 'run_' + Date.now() + '_' + Math.random().toString(36).slice(2, 7);

                if (btnCancelSync) btnCancelSync.classList.remove('hidden');
                if (btnSyncInc) btnSyncInc.disabled = true;
                if (btnSyncFull) btnSyncFull.disabled = true;
                if (mode === 'full' && btnSyncFull) btnSyncFull.textContent = '⏳ Full Sinkron...';
                else if (btnSyncInc) btnSyncInc.textContent = '⏳ Menyinkronkan...';

                if (syncBox) syncBox.classList.remove('hidden');
                if (failedBoxEl) failedBoxEl.classList.add('hidden');
                if (failedListEl) failedListEl.innerHTML = '';
                if (syncFillEl) syncFillEl.style.width = '4%';
                const initialEtaStr = `Estimasi sisa: ${formatSyncEta(Math.max(1, listToSync.length) * 1.25)}`;
                if (syncEtaEl) syncEtaEl.textContent = initialEtaStr;

                await window.saveVaultSyncStateToServer({
                    synced_ids: Array.from(syncedSet),
                    failed_items: [],
                    is_running: true,
                    active_run_id: localActiveRunId,
                    progress_done: 0,
                    progress_total: listToSync.length,
                    progress_title: needMetaEnrich ? 'Menyelaraskan metadata anime...' : (listToSync[0]?.judul || ''),
                    progress_eta: initialEtaStr
                }, true);

                const sleep = (ms) => new Promise(r => setTimeout(r, ms));
                let totalAnimeEnriched = 0;
                let totalWaifuSynced = 0;
                let doneThisRun = 0;
                const failedItems = [];

                try {
                    // Tahap 1: Lengkapi metadata & poster anime yang masih kurang (hanya jika diperlukan)
                    if (needMetaEnrich) {
                        if (syncStatusEl) syncStatusEl.textContent = 'Menyelaraskan metadata anime...';
                        let afterId = 0;
                        for (let batch = 0; batch < 30; batch++) {
                            if (cancelVaultSync) break;
                            const eRes = await fetch(`api.php?action=enrich_missing_anime_meta&after_id=${afterId}`, {
                                credentials: 'same-origin'
                            });
                            const eData = await eRes.json();
                            if (!eData || !eData.success) break;
                            totalAnimeEnriched += Number(eData.enriched || 0);
                            if (eData.done || !eData.next_after_id || eData.next_after_id <= afterId) break;
                            afterId = eData.next_after_id;
                            await sleep(650);
                        }
                    }

                    // Tahap 2: Sinkronkan karakter & gambar/judul waifu bertahap (1 anime / 950ms + auto-retry aman)
                    const total = listToSync.length;
                    const phase2StartMs = Date.now();
                    for (let i = 0; i < total; i++) {
                        if (cancelVaultSync) break;
                        const a = listToSync[i];
                        const pct = Math.min(98, Math.max(8, Math.round(((i + 1) / Math.max(1, total)) * 100)));
                        if (syncFillEl) syncFillEl.style.width = pct + '%';
                        if (syncStatusEl) syncStatusEl.textContent = `Sinkron ${i + 1}/${total}: ${a.judul || 'Anime'}`;

                        const remainingBeforeThis = total - i;
                        const avgSec = doneThisRun > 0
                            ? Math.max(0.95, (Date.now() - phase2StartMs) / doneThisRun / 1000)
                            : 1.25;
                        const etaText = `Estimasi sisa: ${formatSyncEta(remainingBeforeThis * avgSec)}`;
                        if (syncEtaEl) syncEtaEl.textContent = etaText;

                        if (typeof window.fetchAnimeCharactersCached === 'function') {
                            let lastErr = null;
                            let syncedOk = false;
                            const retryWaits = [0, 2400, 3600];
                            for (let attempt = 0; attempt < retryWaits.length && !syncedOk && !cancelVaultSync; attempt++) {
                                try {
                                    if (attempt > 0) {
                                        if (syncStatusEl) syncStatusEl.textContent = `Coba ulang (${i + 1}/${total}): ${a.judul || 'Anime'}`;
                                        await sleep(retryWaits[attempt]);
                                        if (cancelVaultSync) break;
                                    }
                                    const cRes = await window.fetchAnimeCharactersCached({
                                        animeId: Number(a.id) || 0,
                                        malId: Number(a.mal_id) || 0,
                                        title: a.judul || ''
                                    });
                                    if (cRes && Array.isArray(cRes.data) && cRes.data.length > 0 && typeof syncMatchedWaifusWithAnimeChars === 'function') {
                                        const count = await syncMatchedWaifusWithAnimeChars(cRes.data, a.judul || '', {
                                            silentRefresh: true,
                                            syncGallery: true,
                                            animeTitles: Array.isArray(cRes.anime_titles) ? cRes.anime_titles : []
                                        });
                                        totalWaifuSynced += Number(count || 0);
                                    }
                                    window.markAnimeIdSynced(a.id, true, false);
                                    syncedOk = true;
                                } catch (err) {
                                    lastErr = err;
                                }
                            }
                            if (!syncedOk && !cancelVaultSync) {
                                failedItems.push({
                                    id: Number(a.id) || 0,
                                    title: a.judul || `Anime #${a.id}`,
                                    reason: (lastErr && lastErr.message) ? lastErr.message : 'Gagal mengambil data API'
                                });
                            }
                        }

                        doneThisRun++;
                        if ((doneThisRun % 5 === 0) && !cancelVaultSync) {
                            await window.saveVaultSyncStateToServer({
                                synced_ids: Array.from(window.getSyncedAnimeIdSet()),
                                is_running: true,
                                active_run_id: localActiveRunId,
                                progress_done: doneThisRun,
                                progress_total: total,
                                progress_title: a.judul || 'Anime',
                                progress_eta: etaText
                            }, true);
                        }

                        if (i < total - 1 && !cancelVaultSync) {
                            await sleep(950);
                        }
                    }

                    if (syncFillEl) syncFillEl.style.width = '100%';
                    if (syncStatusEl) syncStatusEl.textContent = cancelVaultSync ? `Dihentikan (${doneThisRun}/${total} tersimpan).` : 'Selesai!';
                    if (syncEtaEl) syncEtaEl.textContent = cancelVaultSync ? 'Progres sudah disimpan — lanjutkan kapan saja.' : 'Estimasi sisa: selesai (0 dtk)';

                    renderFailedSyncItems(failedItems);

                    const nowStamp = new Date().toLocaleString('id-ID', {
                        day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit'
                    });
                    const failNote = failedItems.length > 0 ? `, ${failedItems.length} belum` : '';
                    const summaryText = cancelVaultSync
                        ? `Dihentikan (${doneThisRun}/${total} dicek, ${totalWaifuSynced} waifu)`
                        : `${totalAnimeEnriched} anime & ${totalWaifuSynced} waifu diperbarui${failNote}`;

                    const savedState = await window.saveVaultSyncStateToServer({
                        synced_ids: Array.from(window.getSyncedAnimeIdSet()),
                        failed_items: failedItems,
                        last_run_at: nowStamp,
                        last_mode: mode,
                        last_summary: summaryText,
                        is_running: false,
                        active_run_id: '',
                        progress_done: doneThisRun,
                        progress_total: total,
                        progress_title: '',
                        progress_eta: ''
                    }, true);
                    renderSyncHistoryBanner(savedState || { last_run_at: nowStamp, last_mode: mode, last_summary: summaryText });

                    if (typeof markLocalSyncChange === 'function') {
                        markLocalSyncChange('anime');
                        markLocalSyncChange('waifu');
                    }
                    if (typeof loadAnimes === 'function') await loadAnimes(true);
                    if (typeof loadWaifus === 'function') await loadWaifus(true);
                    if (typeof loadDashboard === 'function') await loadDashboard();

                    if (typeof showToast === 'function') {
                        const statusPrefix = cancelVaultSync
                            ? `Sinkronisasi dihentikan (${doneThisRun}/${listToSync.length} disimpan)`
                            : (mode === 'full' ? 'Full sinkron selesai' : 'Sinkronisasi selesai');
                        const failSuffix = failedItems.length > 0 ? ` (${failedItems.length} belum — cek daftar di Setting)` : '';
                        showToast(`${statusPrefix}: ${totalAnimeEnriched} anime & ${totalWaifuSynced} waifu diperbarui.${failSuffix}`);
                    }
                } catch (err) {
                    await window.saveVaultSyncStateToServer({
                        synced_ids: Array.from(window.getSyncedAnimeIdSet()),
                        failed_items: failedItems,
                        is_running: false,
                        active_run_id: ''
                    }, true);
                    if (typeof showToast === 'function') {
                        showToast('Terjadi kendala saat sinkronisasi. Progres sebelumnya tetap tersimpan.', true);
                    }
                } finally {
                    isVaultSyncRunning = false;
                    localActiveRunId = '';
                    if (btnSyncInc) btnSyncInc.disabled = false;
                    if (btnSyncFull) btnSyncFull.disabled = false;
                    if (btnSyncFull) btnSyncFull.textContent = '🔁 Full Sinkron';
                    window.updateSyncPendingHint();
                    setTimeout(() => {
                        if (syncBox && !isVaultSyncRunning) {
                            syncBox.classList.add('hidden');
                            if (syncFillEl) syncFillEl.style.width = '0%';
                        }
                    }, 1800);
                }
            }

            if (btnSyncInc) {
                btnSyncInc.addEventListener('click', (e) => {
                    e.stopPropagation();
                    runVaultSync('incremental');
                });
            }

            if (btnSyncFull) {
                btnSyncFull.addEventListener('click', (e) => {
                    e.stopPropagation();
                    runVaultSync('full');
                });
            }
        }

        document.addEventListener('DOMContentLoaded', initThemeSettings);

        window.addEventListener('beforeinstallprompt', (e) => {
            // Prevent Chrome 67 and earlier from automatically showing the prompt
            e.preventDefault();
            // Stash the event so it can be triggered later.
            deferredPrompt = e;
            // Update UI to show the install button
            if (installBtn) {
                installBtn.style.display = 'flex';
            }
            console.log('PWA: Ready to install');
        });

        if (installBtn) {
            installBtn.addEventListener('click', async () => {
                if (!deferredPrompt) return;
                // Show the install prompt
                deferredPrompt.prompt();
                // Wait for the user to respond to the prompt
                const { outcome } = await deferredPrompt.userChoice;
                console.log(`User response to the install prompt: ${outcome}`);
                // We've used the prompt, and can't use it again, throw it away
                deferredPrompt = null;
                // Hide the button
                installBtn.style.display = 'none';
            });
        }

        window.addEventListener('appinstalled', (evt) => {
            console.log('PWA: Installed');
            if (installBtn) installBtn.style.display = 'none';
        });

        window.addEventListener('load', () => {
            initAutoSync();

            // Cek jika saat load kita berada di tab anime, langsung gambar filternya
            const activeTab = document.querySelector('.tab-btn.active');
            if (activeTab && activeTab.id === 'tab-anime') {
                setAnimeControlMode('sort');
            }
        });
    </script>

    <div id="crop-modal" class="modal-overlay">
        <div class="modal-box max-w-2xl p-6">
            <h3 class="text-xl font-bold text-white mb-4">Sesuaikan Komposisi ART</h3>
            <div class="max-h-[60vh] overflow-hidden rounded-xl bg-black/40 mb-6">
                <img id="crop-preview-image" src="" style="display: block; max-width: 100%;">
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeCropModal()"
                    class="flex-1 py-3 text-gray-400 border border-white/10 rounded-xl hover:bg-white/5 font-semibold transition-all">Batal</button>
                <button type="button" onclick="executeCropAndUpload()"
                    class="flex-1 btn-primary py-3 rounded-xl font-bold">Potong & Upload</button>
            </div>
        </div>
    </div>

    <div id="favorites-list-modal" class="modal-overlay" onclick="closeFavoritesModal(event)">
        <div class="modal-box p-0 overflow-y-auto max-h-[85vh] border-purple-500/20">

            <div class="sticky-header-fix">
                <div class="fav-top-row">
                    <h3 id="fav-modal-title" class="text-xl font-bold text-white flex items-center gap-2"></h3>
                    <button onclick="forceCloseFavoritesModal()"
                        class="bg-white/5 hover:bg-white/10 p-2 rounded-full text-gray-400 transition-all">✕</button>
                </div>

                <div class="fav-toolbar">
                    <form class="modern-switcher w-full sm:w-auto" id="switcher-fav">
                        <label>
                            <input type="radio" name="sw-fav" value="auto" checked onchange="setFavOrderMode('auto')">
                            <span class="text text-[10px] font-extrabold flex gap-1 whitespace-nowrap"><span
                                    class="sm:hidden">✨ BARU</span><span class="hidden sm:inline">✨ BARU
                                    DITAMBAH</span></span>
                        </label>
                        <label>
                            <input type="radio" name="sw-fav" value="manual" onchange="setFavOrderMode('manual')">
                            <span class="text text-[10px] font-extrabold flex gap-1 whitespace-nowrap"><span
                                    class="sm:hidden">🎮 KUSTOM</span><span class="hidden sm:inline">🎮 KUSTOM
                                    (DRAG)</span></span>
                        </label>
                        <div class="layer"></div>
                    </form>

                    <div id="manual-controls" class="hidden flex gap-2">
                        <button id="btn-edit-drag" onclick="toggleDragMode(true)"
                            class="btn-edit px-4 py-1.5 text-[10px] font-extrabold">EDIT</button>
                        <button id="btn-save-drag" onclick="saveCustomOrder()"
                            class="btn-primary hidden px-4 py-1.5 text-[10px] font-extrabold">SIMPAN</button>
                    </div>
                </div>
            </div>

            <div id="fav-modal-content" class="grid grid-cols-2 sm:grid-cols-3 gap-4 p-6 pt-4 pb-10"></div>
        </div>
    </div>

    <div id="confirm-modal" class="modal-overlay" style="z-index: 600;">
        <div class="modal-box max-w-sm p-6" style="border: 1px solid rgba(239, 68, 68, 0.3);">
            <h3 id="confirm-title" class="text-xl font-bold text-white mb-2">Apakah kamu yakin?</h3>
            <p id="confirm-desc" class="text-sm text-gray-400 mb-6">
                Tindakan ini tidak bisa dibatalkan.
            </p>
            <div class="flex gap-3 justify-end mt-4">
                <button type="button" id="confirm-cancel-btn"
                    class="px-4 py-2 rounded-xl text-gray-300 hover:bg-white/10 font-semibold transition-all text-sm">
                    Batal
                </button>
                <button type="button" id="confirm-ok-btn"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-all text-sm shadow-lg shadow-red-600/20">
                    Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- BOTTOM NAVIGATION BAR (Liquid Glass iOS) -->
    <div class="bottom-nav-bar" id="bottom-nav-bar" data-prevent-page-swipe>
        <form class="bottom-nav-switcher" id="bottom-nav-switcher" data-prev="1">
            <label>
                <input type="radio" name="bnav" value="dashboard" checked>
                <span class="bnav-icon">🏠</span>
                <span class="bnav-text">Dashboard</span>
            </label>
            <label>
                <input type="radio" name="bnav" value="anime">
                <span class="bnav-icon">🎌</span>
                <span class="bnav-text">Anime</span>
            </label>
            <label>
                <input type="radio" name="bnav" value="waifu">
                <span class="bnav-icon">💖</span>
                <span class="bnav-text">Waifu</span>
            </label>
            <div class="bnav-layer"></div>
        </form>
    </div>

    <script>

        // --- Bottom Nav Sync ---
        (function () {
            const switcher = document.getElementById('bottom-nav-switcher');
            if (!switcher) return;
            if (typeof window.enhanceLiquidBubbleSwitcher === 'function') {
                window.enhanceLiquidBubbleSwitcher(switcher);
            }
            const radios = switcher.querySelectorAll('input[name="bnav"]');
            const pageMap = { 'dashboard': 1, 'anime': 2, 'waifu': 3 };

            let isDragging = false;
            let edgeHitTimer = null;
            let lastEdgeHitSide = '';
            let lastEdgeHitAt = 0;
            let pressBounceTimer = null;
            let edgeSyncRaf = null;
            let edgeSyncToken = 0;

            function triggerPressBounceEffect() {
                if (isDragging || switcher.classList.contains('is-dragging')) return;

                switcher.classList.remove('press-bounce');
                void switcher.offsetWidth;
                switcher.classList.add('press-bounce');

                if (pressBounceTimer) clearTimeout(pressBounceTimer);
                pressBounceTimer = setTimeout(() => {
                    switcher.classList.remove('press-bounce');
                    pressBounceTimer = null;
                }, 450);
            }

            function triggerEdgeCollisionEffect(nextIndex, prevIndex, force = false) {
                if ((nextIndex !== 1 && nextIndex !== 3) || (!force && nextIndex === prevIndex)) return;

                const side = nextIndex === 1 ? 'left' : 'right';
                const now = Date.now();
                // Debounce hanya saat force (drag menekan dinding) agar tetap responsif saat tap biasa.
                if (force && lastEdgeHitSide === side && now - lastEdgeHitAt < 100) return;
                lastEdgeHitSide = side;
                lastEdgeHitAt = now;

                switcher.classList.remove('hit-edge-left', 'hit-edge-right');
                void switcher.offsetWidth;
                switcher.classList.add(nextIndex === 1 ? 'hit-edge-left' : 'hit-edge-right');

                if (edgeHitTimer) clearTimeout(edgeHitTimer);
                edgeHitTimer = setTimeout(() => {
                    switcher.classList.remove('hit-edge-left', 'hit-edge-right');
                }, 800);
            }

            function syncEdgeCollisionWithLayerPosition(nextIndex, prevIndex) {
                if ((nextIndex !== 1 && nextIndex !== 3) || nextIndex === prevIndex) return;

                const layer = switcher.querySelector('.bnav-layer');
                if (!layer) {
                    triggerEdgeCollisionEffect(nextIndex, prevIndex);
                    return;
                }

                edgeSyncToken += 1;
                const token = edgeSyncToken;
                if (edgeSyncRaf) cancelAnimationFrame(edgeSyncRaf);

                const startedAt = performance.now();
                const maxWaitMs = 420;
                const tolerancePx = 1.1;
                const movingToLeftEdge = nextIndex === 1;

                const finish = () => {
                    if (token !== edgeSyncToken) return;
                    edgeSyncRaf = null;
                    triggerEdgeCollisionEffect(nextIndex, prevIndex);
                };

                const check = () => {
                    if (token !== edgeSyncToken) return;

                    const barRect = switcher.getBoundingClientRect();
                    const layerRect = layer.getBoundingClientRect();
                    const currentLeft = layerRect.left - barRect.left;
                    const barWidth = switcher.clientWidth;
                    const targetLeft = nextIndex === 1
                        ? 6
                        : (barWidth * (2 / 3) - 2);

                    const reachedEdge = movingToLeftEdge
                        ? currentLeft <= (targetLeft + tolerancePx)
                        : currentLeft >= (targetLeft - tolerancePx);
                    const timeoutReached = (performance.now() - startedAt) >= maxWaitMs;

                    if (reachedEdge || timeoutReached) {
                        finish();
                        return;
                    }

                    edgeSyncRaf = requestAnimationFrame(check);
                };

                edgeSyncRaf = requestAnimationFrame(check);
            }

            radios.forEach(radio => {
                radio.addEventListener('change', function () {
                    if (this.checked) showPage(this.value);
                });
            });

            switcher.querySelectorAll('label').forEach(label => {
                const radio = label.querySelector('input[name="bnav"]');
                if (!radio) return;

                label.addEventListener('pointerdown', () => {
                    if (radio.checked && !wasDragging) {
                        triggerPressBounceEffect();
                    }
                });
            });

            // Override showPage untuk sinkronisasi pintar
            const _origShowPage = window.showPage;
            window.showPage = function (name) {
                const prevIndex = Number(switcher.getAttribute('data-prev')) || 1;
                const nextIndex = Number(pageMap[name]) || prevIndex;

                const targetRadio = switcher.querySelector(`input[name="bnav"][value="${name}"]`);
                if (targetRadio && !targetRadio.checked) {
                    targetRadio.checked = true;
                }

                const navBar = document.getElementById('bottom-nav-bar');
                if (navBar) navBar.classList.remove('bnav-hidden');

                const tContainer = document.getElementById('toast-container');
                if (tContainer) {
                    tContainer.querySelectorAll('.toast-item.show').forEach(t => {
                        t.classList.remove('show');
                        t.classList.add('hide');
                        setTimeout(() => t.remove(), 400);
                    });
                }

                _origShowPage(name);

                if (typeof window.triggerLiquidBubblePulse === 'function' && !isDragging) {
                    const distSlots = Math.abs(nextIndex - prevIndex);
                    window.triggerLiquidBubblePulse(switcher, distSlots >= 2 ? 480 : 380);
                }

                if (isDragging) {
                    switcher.setAttribute('data-prev', pageMap[name]);
                } else {
                    syncEdgeCollisionWithLayerPosition(nextIndex, prevIndex);
                    setTimeout(() => {
                        switcher.setAttribute('data-prev', pageMap[name]);
                    }, 560);
                }
            };

            // --- PERBAIKAN DRAG ABSOLUT UNTUK HP (REVISED: PERCENTAGE LOGIC) ---
            let hasMoved = false;
            let wasDragging = false;
            let startX = 0;
            let lastClientX = 0;
            let smoothedBnavDelta = 0;
            let pendingEdgeCollisionSide = 0;
            let dragRaf = null;
            let pendingOffsetPx = 0;
            let initialLeft = 0;
            let barWidth = 0;
            let pillWidth = 0;
            let lastSelectedIndex = -1;

            switcher.style.touchAction = 'none';

            function startDrag(clientX, clientY) {
                if (switcher.closest('.bnav-hidden')) return;

                const layer = switcher.querySelector('.bnav-layer');
                const layerRect = layer.getBoundingClientRect();

                // Area grab pill (toleransi luas agar mudah di-grab HP)
                if (
                    clientX < layerRect.left - 40 ||
                    clientX > layerRect.right + 40 ||
                    clientY < layerRect.top - 40 ||
                    clientY > layerRect.bottom + 40
                ) {
                    return;
                }

                isDragging = true;
                hasMoved = false;
                wasDragging = false;
                barWidth = switcher.offsetWidth;
                pillWidth = layer.offsetWidth;

                startX = clientX;
                lastClientX = clientX;
                smoothedBnavDelta = 0;
                pendingEdgeCollisionSide = 0;

                const currentChecked = switcher.querySelector('input[name="bnav"]:checked');
                lastSelectedIndex = currentChecked ? pageMap[currentChecked.value] - 1 : 0;

                // Gunakan posisi slot yang sebenarnya berdasarkan index aktif,
                // bukan layer.offsetLeft yang bisa salah saat animasi sedang berjalan di HP
                const slotPositions = [
                    6,
                    barWidth * (1 / 3) + 2,
                    barWidth * (2 / 3) - 2
                ];
                initialLeft = slotPositions[lastSelectedIndex] ?? 6;
                pendingOffsetPx = initialLeft;

                switcher.style.setProperty('--drag-offset', initialLeft + 'px');
            }

            function moveDrag(clientX, preventDefaultFn) {
                if (!isDragging) return;

                const deltaX = clientX - startX;
                const instantDx = clientX - lastClientX;
                lastClientX = clientX;
                smoothedBnavDelta = (smoothedBnavDelta * 0.72) + (Math.min(8, Math.abs(instantDx) * 0.55) * 0.28);

                if (!hasMoved && Math.abs(deltaX) > 4) {
                    hasMoved = true;
                    switcher.classList.add('is-dragging', 'is-bubble-active');
                    // Cegah label menerima klik saat sedang geser
                    switcher.querySelectorAll('label').forEach(l => l.style.pointerEvents = 'none');
                }

                if (hasMoved) {
                    if (preventDefaultFn) preventDefaultFn();

                    const rawLeftPos = initialLeft + deltaX;
                    let leftPos = rawLeftPos;
                    const minLeft = 6;
                    const maxLeft = barWidth - pillWidth - 6;
                    leftPos = Math.max(minLeft, Math.min(leftPos, maxLeft));
                    pendingOffsetPx = leftPos;

                    const rimAngle = (135 + Math.max(-55, Math.min(55, deltaX * 0.55))).toFixed(1) + 'deg';
                    switcher.style.setProperty('--lg-delta', smoothedBnavDelta.toFixed(2));
                    switcher.style.setProperty('--lg-rim-angle', rimAngle);
                    if (!dragRaf) {
                        dragRaf = requestAnimationFrame(() => {
                            dragRaf = null;
                            if (isDragging) {
                                switcher.style.setProperty('--drag-offset', pendingOffsetPx + 'px');
                            }
                        });
                    }

                    // --- LOGIKA PERSENTASE (Lebih akurat di semua layar HP) ---
                    // Cek posisi tengah pill relatif terhadap lebar bar
                    const pillCenter = leftPos + (pillWidth / 2);
                    const percent = (pillCenter / barWidth) * 100;

                    let closestIndex = 0;
                    if (percent > 33.33 && percent < 66.66) closestIndex = 1;
                    else if (percent >= 66.66) closestIndex = 2;

                    if (closestIndex !== lastSelectedIndex) {
                        lastSelectedIndex = closestIndex;
                        const labels = Array.from(switcher.querySelectorAll('label'));
                        const targetRadio = labels[closestIndex].querySelector('input');
                        if (targetRadio && !targetRadio.checked) {
                            targetRadio.checked = true;
                            showPage(targetRadio.value);
                            // Feedback getar ringan jika didukung HP
                            if (navigator.vibrate) navigator.vibrate(5);
                        }
                    }

                    const pushingLeftWall = rawLeftPos < minLeft - 0.5;
                    const pushingRightWall = rawLeftPos > maxLeft + 0.5;
                    if (pushingLeftWall && closestIndex === 0) {
                        pendingEdgeCollisionSide = 1;
                    } else if (pushingRightWall && closestIndex === 2) {
                        pendingEdgeCollisionSide = 3;
                    } else {
                        pendingEdgeCollisionSide = 0;
                    }
                }
            }

            function endDrag() {
                if (!isDragging) return;
                if (dragRaf) {
                    cancelAnimationFrame(dragRaf);
                    dragRaf = null;
                }

                const edgeSideToHit = pendingEdgeCollisionSide;
                pendingEdgeCollisionSide = 0;

                if (hasMoved) {
                    switcher.classList.remove('is-dragging');
                    switcher.classList.remove('is-bubble-active');
                    switcher.style.removeProperty('--drag-scale');
                    switcher.style.setProperty('--lg-delta', '0');
                    switcher.style.setProperty('--lg-rim-angle', '135deg');
                    switcher.querySelectorAll('label').forEach(l => l.style.removeProperty('pointer-events'));

                    setTimeout(() => {
                        if (!isDragging) switcher.style.removeProperty('--drag-offset');
                    }, 40);

                    if (edgeSideToHit === 1 || edgeSideToHit === 3) {
                        setTimeout(() => {
                            triggerEdgeCollisionEffect(edgeSideToHit, edgeSideToHit, true);
                        }, 45);
                    }

                    wasDragging = true;
                    setTimeout(() => { wasDragging = false; }, 300); // Shield klik lebih lama
                }

                isDragging = false;
                hasMoved = false;
            }

            // Shield klik global untuk switcher dan anak-anaknya (label)
            switcher.addEventListener('click', function (e) {
                if (wasDragging) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            }, { capture: true });

            // Support Touch (HP)
            switcher.addEventListener('touchstart', function (e) {
                startDrag(e.touches[0].clientX, e.touches[0].clientY);
            }, { passive: true });

            window.addEventListener('touchmove', function (e) {
                if (isDragging) {
                    moveDrag(e.touches[0].clientX, () => {
                        if (e.cancelable) e.preventDefault();
                    });
                }
            }, { passive: false });

            window.addEventListener('touchend', endDrag);
            window.addEventListener('touchcancel', endDrag);

            // Support Mouse (Laptop)
            switcher.addEventListener('mousedown', function (e) {
                if (e.button !== 0) return;
                startDrag(e.clientX, e.clientY);
            });

            window.addEventListener('mousemove', function (e) {
                if (isDragging) {
                    moveDrag(e.clientX, () => { e.preventDefault(); });
                }
            });

            window.addEventListener('mouseup', endDrag);
            window.addEventListener('mouseleave', function (e) {
                if (e.target === window.document) endDrag();
            });

            switcher.addEventListener('dragstart', e => e.preventDefault());
        })();
    </script>

    <script>
        // --- Bottom Nav: Hide saat Toast muncul (Mobile only) ---
        (function () {
            const bottomNav = document.getElementById('bottom-nav-bar');
            const toastContainer = document.getElementById('toast-container');
            if (!bottomNav || !toastContainer) return;

            let hideTimer = null;

            function hasActiveToasts() {
                // Jangan hitung toast yang sedang dalam proses menghilang (class .hide)
                return toastContainer.querySelectorAll('.toast-item:not(.hide)').length > 0;
            }

            function isMobile() {
                return window.innerWidth <= 767;
            }

            function hideBottomNav() {
                if (!isMobile()) return;
                clearTimeout(hideTimer);
                bottomNav.classList.add('bnav-hidden');
            }

            function showBottomNav() {
                if (!isMobile()) {
                    bottomNav.classList.remove('bnav-hidden');
                    return;
                }
                // Delay sedikit agar animasi toast hide selesai dulu
                clearTimeout(hideTimer);
                hideTimer = setTimeout(() => {
                    if (!hasActiveToasts()) {
                        bottomNav.classList.remove('bnav-hidden');
                    }
                }, 450);
            }

            // Observasi perubahan pada toast-container
            const observer = new MutationObserver(() => {
                if (hasActiveToasts()) {
                    hideBottomNav();
                } else {
                    showBottomNav();
                }
            });

            observer.observe(toastContainer, { childList: true, subtree: true });
        })();
    </script>

    <!-- Custom JS Select untuk Mobile (Menggantikan bawaan Android Chrome Select Picker) -->
    <script>
        // [BEGIN] REPLACEMENT SCRIPT
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('select').forEach(select => {
                const wrapper = document.createElement('div');
                // KUNCI PERBAIKAN 1: Tambahkan z-index: 99999 agar MUSTAHIL tertembus oleh Card
                wrapper.className = 'custom-select-wrapper relative';
                wrapper.style.zIndex = '99999';

                select.parentNode.insertBefore(wrapper, select);
                wrapper.appendChild(select);
                select.style.display = 'none';

                const btn = document.createElement('div');
                btn.className = 'custom-select-btn flex items-center justify-between gap-2 px-4 py-2 bg-white/5 border border-purple-500/30 rounded-xl cursor-pointer hover:bg-white/10 transition-colors text-sm font-semibold text-purple-200';

                const textSpan = document.createElement('span');
                textSpan.textContent = select.options[select.selectedIndex]?.textContent || select.options[0].textContent;

                const chevron = document.createElement('span');
                chevron.innerHTML = `<svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>`;

                btn.appendChild(textSpan);
                btn.appendChild(chevron);
                wrapper.appendChild(btn);

                const menu = document.createElement('div');
                // KUNCI PERBAIKAN 2: Hanya panggil class utama agar CSS Liquid Glass kita bisa bekerja
                menu.className = 'custom-dropdown-menu lg-drop-up !w-auto !min-w-full';

                // --- TAMBAHAN BARU: Paksa menu terbuka ke ATAS ---
                menu.style.top = 'auto';
                menu.style.bottom = 'calc(100% + 10px)';
                // --------------------------------------------------

                // WADAH KACA (Ini yang sebelumnya terlewat di script-mu)
                const glassInner = document.createElement('div');
                glassInner.className = 'glass-inner';
                menu.appendChild(glassInner);

                Array.from(select.options).forEach(opt => {
                    const optionDiv = document.createElement('div');
                    optionDiv.className = 'dropdown-item';
                    optionDiv.innerHTML = `<span>${opt.textContent}</span>`;

                    if (opt.selected) optionDiv.classList.add('active');

                    optionDiv.addEventListener('click', (e) => {
                        e.stopPropagation();
                        // Update original select
                        select.value = opt.value;
                        textSpan.textContent = opt.textContent;
                        select.dispatchEvent(new Event('change'));

                        // Tutup menu dengan morphing closing
                        closeLiquidDropdown(menu, btn);
                        btn.classList.remove('dropdown-picked');
                        void btn.offsetWidth;
                        btn.classList.add('dropdown-picked');

                        // Update warna aktif
                        glassInner.querySelectorAll('.dropdown-item').forEach(d => d.classList.remove('active'));
                        optionDiv.classList.add('active');
                    });
                    glassInner.appendChild(optionDiv);
                });

                wrapper.appendChild(menu);

                // Efek buka tutup
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isShowing = menu.classList.contains('show') || menu.classList.contains('open');

                    if (isShowing) {
                        closeLiquidDropdown(menu, btn);
                    } else {
                        openLiquidDropdown(menu, btn);
                    }
                });

                // Sinkronisasi fungsi jika diubah lewat sistem
                const origSetter = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value').set;
                Object.defineProperty(select, 'value', {
                    set(val) {
                        origSetter.call(this, val);
                        const selectedOpt = Array.from(select.options).find(o => o.value === val);
                        if (selectedOpt) {
                            textSpan.textContent = selectedOpt.textContent;
                            glassInner.querySelectorAll('.dropdown-item').forEach(d => d.classList.remove('active'));
                            const activeDiv = Array.from(glassInner.children).find(d => d.textContent.trim() === selectedOpt.textContent.trim());
                            if (activeDiv) activeDiv.classList.add('active');
                        }
                    },
                    get() {
                        return Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value').get.call(this);
                    }
                });
            });

            // Deteksi klik area luar untuk menutup menu dengan morphing closing
            window.addEventListener('click', function (e) {
                document.querySelectorAll('.custom-select-wrapper').forEach(wrapper => {
                    const menu = wrapper.querySelector('.custom-dropdown-menu');
                    const btn = wrapper.querySelector('.custom-select-btn');
                    if (menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) {
                        closeLiquidDropdown(menu, btn);
                    }
                });
            });


        });
        // [END] REPLACEMENT SCRIPT
    </script>

</body>

</html>