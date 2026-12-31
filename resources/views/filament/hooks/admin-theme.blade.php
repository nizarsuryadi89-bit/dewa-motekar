<link rel="manifest" href="{{ route('pwa.manifest') }}">
<meta name="theme-color" content="#9e1b32">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<link rel="apple-touch-icon" sizes="180x180" href="{{ route('pwa.icon', 'apple') }}">

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js').catch(function () {});
        });
    }
</script>

<style>
    :root {
        --dm-font: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
        --font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
        --dm-crimson: #9e1b32;
        --dm-crimson-dark: #741223;
        --dm-crimson-deep: #4c0f1b;
        --dm-gold: #b08b48;
        --dm-gold-light: #e5cfa0;
        --dm-ivory: #faf7f2;
        --dm-obsidian: #120c10;
    }

    /* Uniform Plus Jakarta Sans typography across the entire admin panel */
    html,
    body,
    .fi-body,
    .fi-body *:not(code):not(pre):not(kbd):not(samp),
    .fi-simple-layout,
    .fi-simple-layout *:not(code):not(pre):not(kbd):not(samp) {
        font-family: var(--dm-font) !important;
        font-feature-settings: 'cv02', 'cv03', 'cv04', 'cv11';
    }

    /* Subtle warm canvas */
    .fi-body {
        background-color: var(--dm-ivory) !important;
    }

    .dark .fi-body {
        background-color: var(--dm-obsidian) !important;
    }

    /* Clean uniform headings */
    .dm-brand-title,
    .fi-header-heading,
    .fi-simple-header-heading {
        font-family: var(--dm-font) !important;
        font-weight: 700 !important;
        letter-spacing: -0.02em;
    }

    /* Refined Topbar */
    .fi-topbar > nav {
        background-color: rgb(255 253 249 / 88%) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgb(176 139 72 / 22%) !important;
        box-shadow: 0 4px 20px rgb(35 16 20 / 4%) !important;
    }

    .dark .fi-topbar > nav {
        background-color: rgb(24 16 21 / 88%) !important;
        border-bottom-color: rgb(229 207 160 / 12%) !important;
    }

    /* Refined Sidebar */
    .fi-sidebar {
        background-color: #ffffff !important;
        border-inline-end: 1px solid rgb(176 139 72 / 20%) !important;
    }

    .dark .fi-sidebar {
        background-color: #181015 !important;
        border-inline-end-color: rgb(229 207 160 / 12%) !important;
    }

    .fi-sidebar-header {
        background-color: transparent !important;
        border-bottom: 1px solid rgb(176 139 72 / 16%) !important;
        box-shadow: none !important;
    }

    .fi-sidebar-group-label {
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.14em !important;
        text-transform: uppercase !important;
        color: #8c6c34 !important;
    }

    .dark .fi-sidebar-group-label {
        color: rgb(229 207 160 / 75%) !important;
    }

    /* Active sidebar item with Crimson & Gold accent */
    .fi-sidebar-item-active > a {
        background: linear-gradient(95deg, rgb(158 27 50 / 12%), rgb(176 139 72 / 10%)) !important;
        box-shadow: inset 3px 0 0 var(--dm-crimson) !important;
    }

    .dark .fi-sidebar-item-active > a {
        background: linear-gradient(95deg, rgb(158 27 50 / 32%), rgb(176 139 72 / 14%)) !important;
        box-shadow: inset 3px 0 0 var(--dm-gold-light) !important;
    }

    .fi-sidebar-item-active .fi-sidebar-item-label,
    .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: var(--dm-crimson) !important;
        font-weight: 700 !important;
    }

    .dark .fi-sidebar-item-active .fi-sidebar-item-label,
    .dark .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: var(--dm-gold-light) !important;
    }

    /* Elevated Editorial Cards & Tables */
    .fi-wi-stats-overview-stat,
    .fi-section,
    .fi-ta-ctn,
    .fi-wi-chart {
        border-radius: 1rem !important;
        border: 1px solid rgb(176 139 72 / 18%) !important;
        box-shadow: 0 8px 28px rgb(35 16 20 / 4%) !important;
    }

    .dark .fi-wi-stats-overview-stat,
    .dark .fi-section,
    .dark .fi-ta-ctn,
    .dark .fi-wi-chart {
        background-color: #1b1318 !important;
        border-color: rgb(229 207 160 / 12%) !important;
        box-shadow: 0 10px 30px rgb(0 0 0 / 30%) !important;
    }

    .fi-wi-stats-overview-stat {
        transition: transform 200ms ease, box-shadow 200ms ease, border-color 200ms ease;
    }

    .fi-wi-stats-overview-stat:hover {
        transform: translateY(-2px);
        border-color: rgb(176 139 72 / 42%) !important;
        box-shadow: 0 14px 32px rgb(35 16 20 / 8%) !important;
    }

    /* Login Page Backdrop */
    .fi-simple-layout {
        background:
            radial-gradient(circle at 15% 20%, rgb(176 139 72 / 16%), transparent 45%),
            radial-gradient(circle at 85% 80%, rgb(158 27 50 / 28%), transparent 48%),
            linear-gradient(135deg, #3c0c16, #5a1423 52%, #240910) !important;
    }

    .fi-simple-main {
        border-radius: 1.25rem !important;
        border: 1px solid rgb(229 207 160 / 28%) !important;
        box-shadow: 0 24px 64px rgb(0 0 0 / 45%) !important;
    }

    /* Topbar Website Button */
    .dm-view-site-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.42rem 0.9rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #741223;
        background: linear-gradient(115deg, #f8f2e7, #f1e4c6);
        border: 1px solid rgb(176 139 72 / 42%);
        transition: all 180ms ease;
        text-decoration: none;
    }

    .dm-view-site-btn:hover {
        background: linear-gradient(115deg, #f3e6ca, #e8d2a2);
        border-color: rgb(176 139 72 / 70%);
        transform: translateY(-1px);
    }

    .dark .dm-view-site-btn {
        color: #e5cfa0;
        background: rgb(158 27 50 / 28%);
        border-color: rgb(229 207 160 / 28%);
    }

    .dark .dm-view-site-btn:hover {
        background: rgb(158 27 50 / 45%);
    }

    /* Welcome Banner */
    .dm-welcome-banner {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        background:
            radial-gradient(circle at 88% 18%, rgb(229 207 160 / 22%), transparent 42%),
            radial-gradient(circle at 12% 88%, rgb(158 27 50 / 38%), transparent 48%),
            linear-gradient(130deg, #4b101c, #741b2c 54%, #3a0d17);
        border: 1px solid rgb(229 207 160 / 28%);
        box-shadow: 0 18px 44px rgb(38 10 18 / 22%);
    }

    .dm-welcome-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 2rem;
        right: 2rem;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgb(229 207 160 / 65%), transparent);
        pointer-events: none;
    }

    .dm-banner-action {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.55rem 1rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 180ms ease;
    }

    .dm-banner-action--gold {
        color: #3a1a21;
        background: linear-gradient(115deg, #dec58e, #f2e4c2 52%, #d8bd84);
        border: 1px solid rgb(229 207 160 / 55%);
    }

    .dm-banner-action--gold:hover {
        background: linear-gradient(115deg, #e7d19f, #f8edd1 52%, #e2c891);
        transform: translateY(-1px);
    }

    .dm-banner-action--glass {
        color: #fff9f0;
        background: rgb(255 249 240 / 10%);
        border: 1px solid rgb(229 207 160 / 32%);
        backdrop-filter: blur(8px);
    }

    .dm-banner-action--glass:hover {
        background: rgb(255 249 240 / 18%);
        border-color: rgb(229 207 160 / 58%);
        transform: translateY(-1px);
    }
</style>
