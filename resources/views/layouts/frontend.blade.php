<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth"
    x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }"
    x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">

<head>
    @php
        $siteName = $setting?->site_name ?? 'Dewa Motekar';
        $defaultDescription = $setting?->getTranslation('motto')
            ?: __('Melestarikan kearifan lokal melalui seni dan budaya, serta membangun generasi yang kreatif dan inovatif dalam menjawab tantangan global.');
        $metaDescription = trim(strip_tags($__env->yieldContent('meta_description', $defaultDescription)));
        $canonicalUrl = trim($__env->yieldContent('canonical', url()->current()));
        $siteBaseUrl = rtrim(url('/'), '/');
        $siteLogoUrl = ($setting && $setting->logo) ? url(Storage::url($setting->logo)) : url('/favicon.ico');
        $contactEmail = $setting?->email ?: 'info@dewamotekar.com';
        $contactPhone = $setting?->whatsapp_number ?: '+62 812-2463-2720';
        $contactPhoneHref = preg_replace('/[^0-9+]/', '', $contactPhone);
        $contactAddress = $setting?->address ?: 'Tasikmalaya, Jawa Barat, Indonesia';

        $sameAsLinks = array_values(array_filter([
            $setting?->facebook_url,
            $setting?->instagram_url,
            $setting?->youtube_url,
        ], fn ($v) => is_string($v) && trim($v) !== ''));

        if ($sameAsLinks === []) {
            $sameAsLinks = [
                'https://www.instagram.com/dewamotekar_pro/?hl=id',
                'https://www.youtube.com/@DewaMotekar_pro',
            ];
        }

        $baseJsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => ['LocalBusiness', 'PerformingGroup', 'Organization'],
                    '@id' => "{$siteBaseUrl}#organization",
                    'name' => $siteName,
                    'url' => $siteBaseUrl,
                    'logo' => $siteLogoUrl,
                    'image' => $siteLogoUrl,
                    'description' => $metaDescription,
                    'email' => $contactEmail,
                    'telephone' => $contactPhone,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => $contactAddress,
                        'addressLocality' => 'Tasikmalaya',
                        'addressRegion' => 'Jawa Barat',
                        'addressCountry' => 'ID',
                    ],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => $contactPhone,
                        'email' => $contactEmail,
                        'contactType' => 'customer service',
                        'availableLanguage' => ['Indonesian', 'English'],
                    ],
                    'sameAs' => $sameAsLinks,
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => "{$siteBaseUrl}#website",
                    'url' => $siteBaseUrl,
                    'name' => $siteName,
                    'inLanguage' => ['id', 'en'],
                    'publisher' => ['@id' => "{$siteBaseUrl}#organization"],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => route('programs.index').'?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => "{$canonicalUrl}#webpage",
                    'url' => $canonicalUrl,
                    'name' => trim($__env->yieldContent('title') ? $__env->yieldContent('title').' | '.$siteName : $siteName),
                    'description' => $metaDescription,
                    'isPartOf' => ['@id' => "{$siteBaseUrl}#website"],
                    'about' => ['@id' => "{$siteBaseUrl}#organization"],
                ],
            ],
        ];
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title')@yield('title') | @endif{{ $siteName }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" type="text/markdown" href="{{ route('llms.txt') }}" title="LLMs.txt">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@hasSection('title')@yield('title') | @endif{{ $siteName }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $siteLogoUrl }}">
    <script type="application/ld+json">{!! json_encode($baseJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    @stack('json_ld')
    @if(isset($setting) && $setting->logo)
        <link rel="icon" href="{{ Storage::url($setting->logo) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif
    <link rel="manifest" href="{{ route('pwa.manifest') }}">
    <meta name="theme-color" content="#9e1b32">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="{{ $siteName }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ route('pwa.icon', 'apple') }}">

    <!-- Editorial Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-ivory dark:bg-obsidian text-stone-800 dark:text-stone-100 font-sans antialiased selection:bg-upi-red selection:text-white transition-colors duration-300">
    <!-- Header Wrapper -->
    <header x-data="{ scrolled: false, mobileMenuOpen: false }"
        @scroll.window="scrolled = (window.pageYOffset > 56)"
        class="{{ request()->routeIs('home') ? 'absolute top-0 inset-x-0 z-50' : 'relative z-50' }}">

        <!-- Top Utility Bar -->
        <div class="{{ request()->routeIs('home') ? 'bg-black/45 backdrop-blur-md border-b border-white/10' : 'bg-[#1a0a0f] border-b border-gold/15' }} text-stone-200 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-10 text-xs">
                <!-- Left: Cultural Tagline (Desktop) -->
                <div class="hidden md:flex items-center gap-2 text-stone-300/90 tracking-wide">
                    <span class="w-1.5 h-1.5 rounded-full bg-gold-light"></span>
                    <span class="font-medium">{{ $setting?->site_name ?? 'Dewa Motekar' }}</span>
                    <span class="text-white/30">&bull;</span>
                    <span class="text-gold-light/90">{{ __('messages.cultural_arts_studio') }}</span>
                </div>

                <!-- Right: Language Switcher, Theme Toggle & Social -->
                <div class="flex items-center justify-between md:justify-end w-full md:w-auto gap-4 sm:gap-5">
                    <!-- Language Switcher Pills -->
                    <div class="inline-flex items-center rounded-full bg-white/10 p-0.5 border border-white/10">
                        <a href="{{ route('lang.switch', 'id') }}"
                            aria-label="Beralih ke Bahasa Indonesia" lang="id" hreflang="id"
                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold transition {{ app()->getLocale() == 'id' ? 'bg-gold-light text-crimson-deep shadow-sm' : 'text-stone-200 hover:text-white' }}">
                            <img src="https://flagcdn.com/w20/id.png" srcset="https://flagcdn.com/w40/id.png 2x" alt="Indonesia" class="h-2.5 w-3.5 rounded-[2px] object-cover">
                            <span>ID</span>
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}"
                            aria-label="Switch to English" lang="en" hreflang="en"
                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold transition {{ app()->getLocale() == 'en' ? 'bg-gold-light text-crimson-deep shadow-sm' : 'text-stone-200 hover:text-white' }}">
                            <img src="https://flagcdn.com/w20/gb.png" srcset="https://flagcdn.com/w40/gb.png 2x" alt="English" class="h-2.5 w-3.5 rounded-[2px] object-cover">
                            <span>EN</span>
                        </a>
                    </div>

                    <div class="flex items-center gap-3.5">
                        <!-- Social Icons -->
                        <div class="flex items-center gap-3 text-stone-300">
                            @if($setting?->facebook_url)
                                <a href="{{ $setting->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                                    class="hover:text-gold-light transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                    </svg>
                                </a>
                            @endif
                            @if($setting?->youtube_url)
                                <a href="{{ $setting->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                                    class="hover:text-gold-light transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                    </svg>
                                </a>
                            @endif
                            @if($setting?->instagram_url)
                                <a href="{{ $setting->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                                    class="hover:text-gold-light transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                                    </svg>
                                </a>
                            @endif
                        </div>

                        <span class="h-3.5 w-px bg-white/15"></span>

                        <!-- Dark Mode Toggle -->
                        <button type="button" @click="darkMode = !darkMode"
                            :aria-label="darkMode ? '{{ __('Mode Terang') }}' : '{{ __('Mode Gelap') }}'"
                            class="p-1 rounded-full text-stone-300 hover:text-gold-light hover:bg-white/10 transition focus:outline-none">
                            <svg x-show="!darkMode" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            <svg x-show="darkMode" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcement Ticker -->
        @if($setting?->getTranslation('announcement'))
            <div class="bg-gradient-to-r from-[#d8bd84] via-gold-light to-[#d8bd84] text-crimson-deep text-xs sm:text-sm py-2 overflow-hidden border-b border-gold/40">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 shrink-0 bg-crimson-deep text-gold-light px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                        {{ __('Pengumuman') }}
                    </span>
                    <div class="overflow-hidden flex-1 relative">
                        <div class="ticker-track gap-12 font-semibold whitespace-nowrap">
                            <span>{{ $setting->getTranslation('announcement') }}</span>
                            <span aria-hidden="true" class="text-crimson-deep/40">&diams;</span>
                            <span aria-hidden="true">{{ $setting->getTranslation('announcement') }}</span>
                            <span aria-hidden="true" class="text-crimson-deep/40">&diams;</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Primary Navigation -->
        <div class="transition-all duration-300 w-full pointer-events-none"
            :class="scrolled ? 'fixed top-0 inset-x-0 z-50 px-0' : '{{ request()->routeIs('home') ? 'relative pt-3 md:pt-5 px-3 md:px-6 lg:px-8' : 'relative px-0' }}'">
            <nav class="site-nav mx-auto transition-all duration-300 pointer-events-auto text-white"
                :class="scrolled ? 'site-nav--solid max-w-full rounded-none' : '{{ request()->routeIs('home') ? 'max-w-7xl rounded-2xl md:rounded-full' : 'site-nav--solid max-w-full rounded-none' }}'">
                <div class="px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                    <div class="flex items-center justify-between transition-all duration-300"
                        :class="scrolled ? 'h-16 lg:h-[4.5rem]' : 'h-[4.5rem] lg:h-20'">

                        <!-- Logo Lockup -->
                        <a href="{{ route('home') }}"
                            class="flex items-center gap-3 shrink-0 group focus:outline-none">
                            @if($setting && $setting->logo)
                                <div class="p-1 rounded-full bg-white/10 ring-1 ring-gold-light/30 group-hover:ring-gold-light/60 transition">
                                    <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="h-10 w-10 object-contain rounded-full">
                                </div>
                            @else
                                <div class="w-11 h-11 bg-gradient-to-br from-gold-light to-gold rounded-full flex items-center justify-center text-crimson-deep font-display font-bold text-xl shadow-inner ring-2 ring-white/20">
                                    D
                                </div>
                            @endif
                            <div class="flex flex-col">
                                <span class="font-display text-lg sm:text-xl font-bold tracking-wide leading-none text-white group-hover:text-gold-light transition-colors">
                                    {{ $setting?->site_name ?? 'Dewa Motekar' }}
                                </span>
                                <span class="text-[10px] font-semibold tracking-[0.22em] text-gold-light/85 mt-1 uppercase">
                                    {{ __('messages.cultural_arts_studio') }}
                                </span>
                            </div>
                        </a>

                        <!-- Desktop Navigation Links -->
                        <div class="hidden lg:flex items-center gap-1 text-[13.5px] font-semibold tracking-wide">
                            <a href="{{ route('home') }}"
                                class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('home') ? 'text-gold-light bg-white/10' : 'text-white/90 hover:text-gold-light hover:bg-white/5' }}">
                                {{ __('Beranda') }}
                            </a>

                            <!-- Profil Dropdown -->
                            <div class="relative" x-data="{ dropdownOpen: false }"
                                @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                                <button type="button" @click="dropdownOpen = !dropdownOpen"
                                    class="px-3.5 py-2 rounded-full transition flex items-center gap-1 focus:outline-none {{ request()->routeIs('profile.*') ? 'text-gold-light bg-white/10' : 'text-white/90 hover:text-gold-light hover:bg-white/5' }}">
                                    <span>{{ __('Profil') }}</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="dropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="dropdownOpen" x-cloak
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                    class="absolute left-0 pt-2 w-56 z-50">
                                    <div class="bg-white dark:bg-[#1f151b] rounded-2xl shadow-2xl border border-gold/20 py-2 overflow-hidden">
                                        <a href="/profil/selayang-pandang"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Selayang Pandang') }}</a>
                                        <a href="/profil/struktur-organisasi"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Struktur Organisasi') }}</a>
                                        <a href="/profil/visi-misi"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Visi Misi') }}</a>
                                        <a href="/profil/sejarah"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Sejarah') }}</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Program dan Agenda Dropdown -->
                            <div class="relative" x-data="{ dropdownOpen: false }"
                                @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                                <button type="button" @click="dropdownOpen = !dropdownOpen"
                                    class="px-3.5 py-2 rounded-full transition flex items-center gap-1 whitespace-nowrap focus:outline-none {{ request()->routeIs('programs.*') ? 'text-gold-light bg-white/10' : 'text-white/90 hover:text-gold-light hover:bg-white/5' }}">
                                    <span>{{ __('Program dan Agenda') }}</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="dropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="dropdownOpen" x-cloak
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                    class="absolute left-0 pt-2 w-52 z-50">
                                    <div class="bg-white dark:bg-[#1f151b] rounded-2xl shadow-2xl border border-gold/20 py-2 overflow-hidden">
                                        <a href="{{ route('programs.index') }}"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Program') }}</a>
                                        <a href="{{ route('programs.agenda') }}"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Agenda') }}</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Pelayanan Dropdown -->
                            <div class="relative" x-data="{ dropdownOpen: false }"
                                @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                                <button type="button" @click="dropdownOpen = !dropdownOpen"
                                    class="px-3.5 py-2 rounded-full transition flex items-center gap-1 focus:outline-none {{ request()->routeIs('services.*') || request()->routeIs('costumes.*') ? 'text-gold-light bg-white/10' : 'text-white/90 hover:text-gold-light hover:bg-white/5' }}">
                                    <span>{{ __('Pelayanan') }}</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="dropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="dropdownOpen" x-cloak
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                    class="absolute left-0 pt-2 z-50" style="min-width: 14rem;">
                                    <div class="bg-white dark:bg-[#1f151b] rounded-2xl shadow-2xl border border-gold/20 py-2">
                                        <a href="{{ route('services.sanggar-tari') }}"
                                            class="block px-4 py-2.5 text-sm font-medium whitespace-nowrap text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Sanggar Tari') }}</a>

                                        <div class="relative" x-data="{ subOpen: false }" @mouseenter="subOpen = true" @mouseleave="subOpen = false">
                                            <button type="button" @click="subOpen = !subOpen"
                                                class="w-full flex items-center justify-between gap-4 px-4 py-2.5 text-sm font-medium whitespace-nowrap text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition focus:outline-none">
                                                <span>{{ __('Lingkung Seni') }}</span>
                                                <svg class="w-3.5 h-3.5 shrink-0 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                            <div x-show="subOpen" x-cloak
                                                x-transition:enter="transition ease-out duration-150"
                                                x-transition:enter-start="opacity-0 translate-x-1 scale-95"
                                                x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                                                x-transition:leave="transition ease-in duration-100"
                                                x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                                                x-transition:leave-end="opacity-0 translate-x-1 scale-95"
                                                class="absolute z-50" style="top: -0.5rem; left: 100%; padding-left: 0.5rem; min-width: 18rem;">
                                                <div class="bg-white dark:bg-[#1f151b] rounded-2xl shadow-2xl border border-gold/20 py-2">
                                                    <a href="{{ route('services.upacara-adat') }}"
                                                        class="block px-4 py-2.5 text-sm font-medium whitespace-nowrap text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Upacara Adat') }}</a>
                                                    <a href="{{ route('services.siraman') }}"
                                                        class="block px-4 py-2.5 text-sm font-medium whitespace-nowrap text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Siraman') }}</a>
                                                    <a href="{{ route('services.sisingaan') }}"
                                                        class="block px-4 py-2.5 text-sm font-medium whitespace-nowrap text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Sisingaan') }}</a>
                                                    <a href="{{ route('services.bintang-tamu') }}"
                                                        class="block px-4 py-2.5 text-sm font-medium whitespace-nowrap text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Bintang Tamu / Penyambutan Pejabat') }}</a>
                                                </div>
                                            </div>
                                        </div>

                                        <a href="{{ route('costumes.index') }}"
                                            class="block px-4 py-2.5 text-sm font-medium whitespace-nowrap text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Rental Kostum') }}</a>
                                        <a href="{{ route('services.makeup-tari') }}"
                                            class="block px-4 py-2.5 text-sm font-medium whitespace-nowrap text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Jasa MakeUP Tari') }}</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Nonoman Dropdown -->
                            <div class="relative" x-data="{ dropdownOpen: false }"
                                @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                                <button type="button" @click="dropdownOpen = !dropdownOpen"
                                    class="px-3.5 py-2 rounded-full transition flex items-center gap-1 whitespace-nowrap focus:outline-none {{ request()->routeIs('staff.*') ? 'text-gold-light bg-white/10' : 'text-white/90 hover:text-gold-light hover:bg-white/5' }}">
                                    <span>{{ __('Data Nonoman') }}</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="dropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="dropdownOpen" x-cloak
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                    x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                    class="absolute right-0 pt-2 w-52 z-50">
                                    <div class="bg-white dark:bg-[#1f151b] rounded-2xl shadow-2xl border border-gold/20 py-2 overflow-hidden">
                                        <a href="{{ route('staff.sanggar') }}"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Sanggar') }}</a>
                                        <a href="{{ route('staff.pelatih') }}"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Pelatih') }}</a>
                                        <a href="{{ route('staff.manajemen') }}"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Manajemen') }}</a>
                                        <a href="{{ route('staff.karyawan') }}"
                                            class="block px-4 py-2.5 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-ivory dark:hover:bg-white/5 hover:text-upi-red dark:hover:text-gold-light transition">{{ __('Karyawan') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right CTA, Search & Mobile Toggle -->
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('registration.create') }}"
                                class="hidden lg:inline-flex site-button site-button--gold px-5 py-2 text-[13px] whitespace-nowrap">
                                {{ __('Daftar Member') }}
                            </a>

                            <button type="button" @click="$dispatch('open-search')"
                                aria-label="{{ __('Cari') }}"
                                class="hidden md:inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white hover:text-gold-light border border-white/10 transition focus:outline-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>

                            <!-- Mobile Menu Button -->
                            <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                                aria-label="{{ __('Open main menu') }}"
                                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white hover:text-gold-light border border-white/15 transition focus:outline-none">
                                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{ 'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }"
                                        class="inline-flex" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2.2" d="M4 7h16M4 12h16M4 17h16" />
                                    <path :class="{ 'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }"
                                        class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Drawer -->
                <div x-show="mobileMenuOpen" x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="lg:hidden border-t border-gold-light/15 bg-crimson-deep/95 backdrop-blur-xl rounded-b-2xl">
                    <div class="px-4 pt-3 pb-5 space-y-1.5 max-h-[75vh] overflow-y-auto">
                        <a href="{{ route('home') }}"
                            class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-white hover:bg-white/10 transition">{{ __('messages.home') }}</a>

                        <div x-data="{ submenuOpen: false }">
                            <button type="button" @click="submenuOpen = !submenuOpen"
                                class="w-full text-left flex justify-between items-center px-3.5 py-2.5 text-sm font-semibold text-white hover:bg-white/10 rounded-xl transition">
                                <span>{{ __('Profil') }}</span>
                                <svg class="w-4 h-4 transition-transform" :class="submenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="submenuOpen" x-cloak class="pl-4 pr-2 py-1.5 space-y-1 bg-black/20 rounded-xl mt-1">
                                <a href="/profil/selayang-pandang" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Selayang Pandang') }}</a>
                                <a href="/profil/struktur-organisasi" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Struktur Organisasi') }}</a>
                                <a href="/profil/visi-misi" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Visi Misi') }}</a>
                                <a href="/profil/sejarah" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Sejarah') }}</a>
                            </div>
                        </div>

                        <div x-data="{ submenuOpen: false }">
                            <button type="button" @click="submenuOpen = !submenuOpen"
                                class="w-full text-left flex justify-between items-center px-3.5 py-2.5 text-sm font-semibold text-white hover:bg-white/10 rounded-xl transition">
                                <span>{{ __('Program dan Agenda') }}</span>
                                <svg class="w-4 h-4 transition-transform" :class="submenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="submenuOpen" x-cloak class="pl-4 pr-2 py-1.5 space-y-1 bg-black/20 rounded-xl mt-1">
                                <a href="{{ route('programs.index') }}" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Program') }}</a>
                                <a href="{{ route('programs.agenda') }}" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Agenda') }}</a>
                            </div>
                        </div>

                        <div x-data="{ submenuOpen: false }">
                            <button type="button" @click="submenuOpen = !submenuOpen"
                                class="w-full text-left flex justify-between items-center px-3.5 py-2.5 text-sm font-semibold text-white hover:bg-white/10 rounded-xl transition">
                                <span>{{ __('Pelayanan') }}</span>
                                <svg class="w-4 h-4 transition-transform" :class="submenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="submenuOpen" x-cloak class="pl-4 pr-2 py-1.5 space-y-1 bg-black/20 rounded-xl mt-1">
                                <a href="{{ route('services.sanggar-tari') }}" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Sanggar Tari') }}</a>
                                <div class="pt-1 pb-1 border-t border-b border-white/10 my-1">
                                    <div class="px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-gold-light">{{ __('Lingkung Seni') }}</div>
                                    <a href="{{ route('services.upacara-adat') }}" class="block pl-5 pr-3 py-1.5 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Upacara Adat') }}</a>
                                    <a href="{{ route('services.siraman') }}" class="block pl-5 pr-3 py-1.5 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Siraman') }}</a>
                                    <a href="{{ route('services.sisingaan') }}" class="block pl-5 pr-3 py-1.5 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Sisingaan') }}</a>
                                    <a href="{{ route('services.bintang-tamu') }}" class="block pl-5 pr-3 py-1.5 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Bintang Tamu / Penyambutan Pejabat') }}</a>
                                </div>
                                <a href="{{ route('costumes.index') }}" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Rental Kostum') }}</a>
                                <a href="{{ route('services.makeup-tari') }}" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Jasa MakeUP Tari') }}</a>
                            </div>
                        </div>

                        <div x-data="{ submenuOpen: false }">
                            <button type="button" @click="submenuOpen = !submenuOpen"
                                class="w-full text-left flex justify-between items-center px-3.5 py-2.5 text-sm font-semibold text-white hover:bg-white/10 rounded-xl transition">
                                <span>{{ __('Data Nonoman') }}</span>
                                <svg class="w-4 h-4 transition-transform" :class="submenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="submenuOpen" x-cloak class="pl-4 pr-2 py-1.5 space-y-1 bg-black/20 rounded-xl mt-1">
                                <a href="{{ route('staff.sanggar') }}" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Sanggar') }}</a>
                                <a href="{{ route('staff.pelatih') }}" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Pelatih') }}</a>
                                <a href="{{ route('staff.manajemen') }}" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Manajemen') }}</a>
                                <a href="{{ route('staff.karyawan') }}" class="block px-3 py-2 text-sm text-stone-200 hover:text-gold-light rounded-lg">{{ __('Karyawan') }}</a>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-white/10 grid grid-cols-2 gap-1.5">
                            <a href="/#berita" @click="mobileMenuOpen = false" class="px-3 py-2 text-xs font-medium text-stone-200 hover:text-gold-light rounded-lg hover:bg-white/5">{{ __('Berita Terbaru') }}</a>
                            <a href="/#prestasi" @click="mobileMenuOpen = false" class="px-3 py-2 text-xs font-medium text-stone-200 hover:text-gold-light rounded-lg hover:bg-white/5">{{ __('Data Prestasi') }}</a>
                            <a href="/#galeri" @click="mobileMenuOpen = false" class="px-3 py-2 text-xs font-medium text-stone-200 hover:text-gold-light rounded-lg hover:bg-white/5">{{ __('Galeri Karya') }}</a>
                            <a href="/#acara" @click="mobileMenuOpen = false" class="px-3 py-2 text-xs font-medium text-stone-200 hover:text-gold-light rounded-lg hover:bg-white/5">{{ __('Jadwal Latihan') }}</a>
                        </div>

                        <div class="pt-3">
                            <a href="{{ route('registration.create') }}" class="site-button site-button--gold w-full px-4 py-3 text-sm">
                                {{ __('Daftar Member') }}
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Breadcrumb for Internal Pages -->
    @unless(request()->routeIs('home'))
        <div class="w-full bg-crimson-deep py-3.5 text-stone-200 text-xs font-medium border-b border-gold/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-gold-light transition">{{ __('Beranda') }}</a>
                <span class="text-gold-light/60">&#10095;</span>
                <span class="text-white font-semibold">@yield('title', __('Halaman'))</span>
            </div>
        </div>
    @endunless

    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Search Slide-Over Drawer -->
    <div x-data="{ searchOpen: false }" @open-search.window="searchOpen = true"
        @keydown.escape.window="searchOpen = false" x-show="searchOpen" x-cloak
        class="fixed inset-0 z-[100] overflow-hidden" aria-labelledby="slide-over-title" role="dialog"
        aria-modal="true">
        <div class="absolute inset-0 overflow-hidden">
            <div x-show="searchOpen" x-transition.opacity
                class="absolute inset-0 bg-black/70 backdrop-blur-sm transition-opacity" @click="searchOpen = false">
            </div>

            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div x-show="searchOpen"
                    x-transition:enter="transform transition ease-in-out duration-300"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-300"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="pointer-events-auto w-screen max-w-md bg-[#180e13] shadow-2xl border-l border-gold/20">

                    <div class="flex h-full flex-col overflow-y-auto py-8 px-6">
                        <div class="flex items-center justify-between border-b border-white/10 pb-6">
                            <div class="flex items-center gap-3 text-white">
                                @if(isset($setting) && $setting->logo)
                                    <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="h-9 w-9 object-contain rounded-full">
                                @else
                                    <div class="w-9 h-9 bg-gold-light rounded-full flex items-center justify-center text-crimson-deep font-display font-bold text-lg">D</div>
                                @endif
                                <span class="font-display text-lg font-bold tracking-wide">{{ $setting?->site_name ?? 'Dewa Motekar' }}</span>
                            </div>
                            <button type="button" @click="searchOpen = false"
                                class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-stone-300 hover:text-white flex items-center justify-center transition focus:outline-none">
                                <span class="sr-only">{{ __('Close panel') }}</span>
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="mt-8 flex-1">
                            <h2 id="slide-over-title" class="font-display text-2xl font-semibold text-white mb-6">
                                {{ __('Pencarian Dewa Motekar') }}
                            </h2>
                            <form action="{{ route('programs.index') }}" method="GET" class="space-y-4"
                                toolname="search_dewa_motekar_programs"
                                tooldescription="Search Dewa Motekar cultural arts training programs and events by keyword.">
                                <div>
                                    <label for="search" class="sr-only">{{ __('Kata Kunci') }}</label>
                                    <input type="text" name="q" id="search"
                                        placeholder="{{ __('Masukkan kata kunci...') }}"
                                        class="block w-full rounded-xl border border-white/15 bg-white/10 py-3.5 px-4 text-white placeholder:text-stone-400 focus:border-gold-light focus:ring-1 focus:ring-gold-light focus:outline-none text-sm">
                                </div>
                                <button type="submit" class="site-button site-button--gold w-full px-4 py-3 text-sm">
                                    {{ __('Cari') }}
                                </button>
                            </form>

                            <div class="mt-10 pt-8 border-t border-white/10">
                                <p class="text-xs font-bold uppercase tracking-[0.2em] text-gold-light/80 mb-4">{{ __('Akses Cepat') }}</p>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('programs.index') }}" @click="searchOpen = false"
                                        class="px-3.5 py-1.5 rounded-full text-xs font-medium bg-white/5 hover:bg-white/15 text-stone-200 border border-white/10 transition">{{ __('Program') }}</a>
                                    <a href="{{ route('programs.agenda') }}" @click="searchOpen = false"
                                        class="px-3.5 py-1.5 rounded-full text-xs font-medium bg-white/5 hover:bg-white/15 text-stone-200 border border-white/10 transition">{{ __('Agenda') }}</a>
                                    <a href="{{ route('costumes.index') }}" @click="searchOpen = false"
                                        class="px-3.5 py-1.5 rounded-full text-xs font-medium bg-white/5 hover:bg-white/15 text-stone-200 border border-white/10 transition">{{ __('Rental Kostum') }}</a>
                                    <a href="{{ route('services.upacara-adat') }}" @click="searchOpen = false"
                                        class="px-3.5 py-1.5 rounded-full text-xs font-medium bg-white/5 hover:bg-white/15 text-stone-200 border border-white/10 transition">{{ __('Upacara Adat') }}</a>
                                    <a href="{{ route('registration.create') }}" @click="searchOpen = false"
                                        class="px-3.5 py-1.5 rounded-full text-xs font-medium bg-gold-light/15 hover:bg-gold-light/25 text-gold-light border border-gold-light/30 transition">{{ __('Daftar Member') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Editorial Footer -->
    <footer class="site-footer text-stone-400 pt-20 pb-0 font-sans relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-12 pb-16">
                <!-- Brand Column -->
                <div class="lg:col-span-5 space-y-6">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3.5 group">
                        @if($setting?->logo)
                            <div class="p-1.5 rounded-full bg-white/5 ring-1 ring-gold-light/25">
                                <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="h-12 w-12 object-contain rounded-full">
                            </div>
                        @else
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-gold-light to-gold flex items-center justify-center text-crimson-deep font-display font-bold text-xl">
                                D
                            </div>
                        @endif
                        <div>
                            <div class="font-display text-2xl font-bold text-white tracking-wide">
                                {{ $setting?->site_name ?? 'Dewa Motekar' }}
                            </div>
                            <div class="text-[11px] font-semibold tracking-[0.22em] text-gold-light/85 uppercase mt-0.5">
                                {{ __('messages.cultural_arts_studio') }}
                            </div>
                        </div>
                    </a>

                    <p class="text-sm leading-relaxed text-stone-400 max-w-md">
                        {{ $setting?->getTranslation('footer_description') ?: ($setting?->getTranslation('motto') ?: __('Melestarikan kearifan lokal melalui seni dan budaya, serta membangun generasi yang kreatif dan inovatif dalam menjawab tantangan global.')) }}
                    </p>

                    <div class="flex items-center gap-3 pt-1">
                        @if($setting?->facebook_url)
                            <a href="{{ $setting->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                                class="w-10 h-10 rounded-full bg-white/5 hover:bg-gold-light/20 border border-white/10 hover:border-gold-light/40 text-stone-300 hover:text-gold-light flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z" />
                                </svg>
                            </a>
                        @endif
                        @if($setting?->instagram_url)
                            <a href="{{ $setting->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                                class="w-10 h-10 rounded-full bg-white/5 hover:bg-gold-light/20 border border-white/10 hover:border-gold-light/40 text-stone-300 hover:text-gold-light flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                                </svg>
                            </a>
                        @endif
                        @if($setting?->youtube_url)
                            <a href="{{ $setting->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                                class="w-10 h-10 rounded-full bg-white/5 hover:bg-gold-light/20 border border-white/10 hover:border-gold-light/40 text-stone-300 hover:text-gold-light flex items-center justify-center transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Navigation Column -->
                <div class="lg:col-span-2">
                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-gold-light mb-5">{{ __('Tautan') }}</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-gold-light transition-colors">{{ __('Beranda') }}</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-gold-light transition-colors">{{ __('Tentang Kami') }}</a></li>
                        <li><a href="{{ route('profile.index') }}" class="hover:text-gold-light transition-colors">{{ __('Profil') }}</a></li>
                        <li><a href="{{ route('programs.index') }}" class="hover:text-gold-light transition-colors">{{ __('Program dan Agenda') }}</a></li>
                        <li><a href="/#berita" class="hover:text-gold-light transition-colors">{{ __('Berita & Informasi') }}</a></li>
                        <li><a href="{{ route('registration.create') }}" class="hover:text-gold-light transition-colors">{{ __('Daftar Member') }}</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-gold-light transition-colors">{{ __('Kontak Kami') }}</a></li>
                    </ul>
                </div>

                <!-- Services & Legal Column -->
                <div class="lg:col-span-2">
                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-gold-light mb-5">{{ __('Pelayanan') }}</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('services.bintang-tamu') }}" class="hover:text-gold-light transition-colors">{{ __('Bintang Tamu') }}</a></li>
                        <li><a href="{{ route('services.upacara-adat') }}" class="hover:text-gold-light transition-colors">{{ __('Upacara Adat') }}</a></li>
                        <li><a href="{{ route('costumes.index') }}" class="hover:text-gold-light transition-colors">{{ __('Rental Kostum') }}</a></li>
                        <li><a href="{{ route('services.sanggar-tari') }}" class="hover:text-gold-light transition-colors">{{ __('Sanggar Tari') }}</a></li>
                        <li class="pt-2 border-t border-white/10"><a href="{{ route('privacy') }}" class="hover:text-gold-light transition-colors">{{ __('Kebijakan Privasi') }}</a></li>
                        <li><a href="{{ route('terms') }}" class="hover:text-gold-light transition-colors">{{ __('Syarat & Ketentuan') }}</a></li>
                    </ul>
                </div>

                <!-- Contact Column -->
                <div class="lg:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-gold-light mb-5">{{ __('Kontak Kami') }}</h3>
                    <ul class="space-y-3.5 text-sm">
                        <li class="font-semibold text-white">{{ $siteName }}</li>
                        <li class="flex items-start gap-2.5 leading-relaxed">
                            <svg class="w-4 h-4 text-gold-light shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ $contactAddress }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:{{ $contactPhoneHref }}" class="hover:text-gold-light transition-colors">
                                {{ __('messages.phone_whatsapp') }}: {{ $contactPhone }}
                            </a>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:{{ $contactEmail }}" class="hover:text-gold-light transition-colors">
                                {{ $contactEmail }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright & Scroll to Top -->
            <div class="border-t border-white/10 py-6 flex flex-col sm:flex-row justify-between items-center gap-4 relative">
                <p class="text-xs sm:text-sm text-stone-500">
                    &copy; {{ date('Y') }} {{ $setting?->site_name ?? 'Dewa Motekar' }}. {{ __('messages.copyright') }}
                </p>
                <button type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
                    aria-label="{{ __('Kembali ke atas') }}"
                    class="site-button site-button--gold sm:absolute sm:right-0 sm:-top-5 w-10 h-10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if ('modelContext' in navigator && navigator.modelContext && typeof navigator.modelContext.registerTool === 'function') {
                navigator.modelContext.registerTool({
                    name: 'get_studio_info',
                    description: 'Retrieve Dewa Motekar Cultural Arts Studio overview, contact details, schedules, services, and costume pricing in Markdown.',
                    inputSchema: { type: 'object', properties: {} },
                    async execute() {
                        const res = await fetch({{ \Illuminate\Support\Js::from(route('llms.txt')) }});
                        return { content: [{ type: 'text', text: await res.text() }] };
                    },
                });

                navigator.modelContext.registerTool({
                    name: 'search_programs',
                    description: 'Search Dewa Motekar cultural arts training programs and events by keyword.',
                    inputSchema: {
                        type: 'object',
                        properties: {
                            query: { type: 'string', description: 'Keyword to filter programs' },
                        },
                        required: ['query'],
                    },
                    async execute(args) {
                        const url = new URL({{ \Illuminate\Support\Js::from(route('programs.index')) }}, window.location.origin);
                        if (args && args.query) {
                            url.searchParams.set('q', String(args.query));
                        }
                        const res = await fetch(url.toString(), { headers: { Accept: 'text/markdown' } });
                        return { content: [{ type: 'text', text: await res.text() }] };
                    },
                });

                navigator.modelContext.registerTool({
                    name: 'list_costume_rentals',
                    description: 'Retrieve Dewa Motekar traditional costume rental catalog and daily rental pricing.',
                    inputSchema: { type: 'object', properties: {} },
                    async execute() {
                        const res = await fetch({{ \Illuminate\Support\Js::from(route('costumes.index')) }}, { headers: { Accept: 'text/markdown' } });
                        return { content: [{ type: 'text', text: await res.text() }] };
                    },
                });
            }

            const revealEls = document.querySelectorAll('.reveal-up');
            if (!revealEls.length) return;
            if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                revealEls.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            revealEls.forEach(el => observer.observe(el));
        });
    </script>
    <!-- PWA Install Banner -->
    <div id="dm-pwa-install"
        class="hidden fixed bottom-5 left-4 right-4 sm:left-auto sm:right-6 sm:w-96 z-[95] rounded-2xl border border-gold-light/35 bg-gradient-to-br from-[#4b101c] via-[#6d1828] to-[#3a0c16] p-4 text-white shadow-2xl backdrop-blur-md">
        <div class="flex items-start gap-3.5">
            <img src="{{ route('pwa.icon', '192') }}" alt="{{ $siteName }}"
                class="h-12 w-12 shrink-0 rounded-xl border border-gold-light/35 object-cover bg-white/10">
            <div class="min-w-0 flex-1">
                <p class="text-sm font-bold text-white leading-snug">
                    {{ __('Pasang Aplikasi') }} {{ $siteName }}
                </p>
                <p class="mt-0.5 text-xs text-stone-200/85 leading-relaxed">
                    {{ __('Akses lebih cepat langsung dari layar utama HP atau desktop Anda.') }}
                </p>
                <div class="mt-3 flex items-center gap-2">
                    <button type="button" id="dm-pwa-install-btn"
                        class="site-button site-button--gold px-4 py-1.5 text-xs">
                        {{ __('Pasang Sekarang') }}
                    </button>
                    <button type="button" id="dm-pwa-dismiss-btn"
                        class="rounded-full px-3 py-1.5 text-xs font-medium text-stone-200/80 hover:text-white hover:bg-white/10 transition">
                        {{ __('Nanti') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }

        (function () {
            const banner = document.getElementById('dm-pwa-install');
            const installBtn = document.getElementById('dm-pwa-install-btn');
            const dismissBtn = document.getElementById('dm-pwa-dismiss-btn');
            if (!banner || !installBtn || !dismissBtn) return;

            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            const dismissedAt = Number(localStorage.getItem('dm_pwa_dismissed_at') || '0');
            const sevenDaysMs = 7 * 24 * 60 * 60 * 1000;

            if (isStandalone || (dismissedAt && Date.now() - dismissedAt < sevenDaysMs)) {
                return;
            }

            let deferredPrompt = null;

            window.addEventListener('beforeinstallprompt', function (event) {
                event.preventDefault();
                deferredPrompt = event;
                banner.classList.remove('hidden');
            });

            installBtn.addEventListener('click', async function () {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                try {
                    await deferredPrompt.userChoice;
                } finally {
                    deferredPrompt = null;
                    banner.classList.add('hidden');
                }
            });

            dismissBtn.addEventListener('click', function () {
                localStorage.setItem('dm_pwa_dismissed_at', String(Date.now()));
                banner.classList.add('hidden');
            });

            window.addEventListener('appinstalled', function () {
                banner.classList.add('hidden');
            });
        })();
    </script>
    @stack('scripts')
</body>

</html>
