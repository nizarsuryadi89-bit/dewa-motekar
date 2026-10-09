<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth"
    x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }"
    x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title')@yield('title') | @endif{{ $setting?->site_name ?? 'Dewa Motekar' }}</title>
    @if(isset($setting) && $setting->logo)
        <link rel="icon" type="image/png" href="{{ Storage::url($setting->logo) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        .swiper-pagination-bullet-active {
            background-color: #3b82f6 !important;
        }
    </style>
</head>

<body
    class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200 font-sans antialiased transition-colors duration-300">
    <!-- Top Header -->
    <div class="{{ request()->routeIs('home') ? 'absolute top-0 w-full z-50 bg-black text-white md:bg-black/30 md:backdrop-blur-sm' : 'relative w-full bg-black text-white' }}"
        style="z-index: 60;">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between md:justify-end items-center h-10 space-x-6 text-xs">
            <!-- Language Flags -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('lang.switch', 'en') }}"
                    aria-label="Switch to English" lang="en" hreflang="en"
                    class="{{ app()->getLocale() == 'en' ? 'opacity-100' : 'opacity-60 hover:opacity-100' }} transition">
                    <img src="https://flagcdn.com/w20/gb.png" srcset="https://flagcdn.com/w40/gb.png 2x" alt="English"
                        class="h-3.5 shadow-sm">
                </a>
                <a href="{{ route('lang.switch', 'id') }}"
                    aria-label="Beralih ke Bahasa Indonesia" lang="id" hreflang="id"
                    class="{{ app()->getLocale() == 'id' ? 'opacity-100' : 'opacity-60 hover:opacity-100' }} transition">
                    <img src="https://flagcdn.com/w20/id.png" srcset="https://flagcdn.com/w40/id.png 2x" alt="Indonesia"
                        class="h-3.5 shadow-sm">
                </a>
            </div>

            <!-- Social Icons -->
            <div class="flex items-center space-x-4 opacity-90">
                @if($setting?->facebook_url)
                    <a href="{{ $setting->facebook_url }}" target="_blank" class="hover:text-gray-300 transition"><svg
                            class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg></a>
                @endif
                <a href="#" target="_blank" class="hover:text-gray-300 transition"><svg class="w-3.5 h-3.5"
                        fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z" />
                    </svg></a>
                @if($setting?->youtube_url)
                    <a href="{{ $setting->youtube_url }}" target="_blank" class="hover:text-gray-300 transition"><svg
                            class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                        </svg></a>
                @endif
                @if($setting?->instagram_url)
                    <a href="{{ $setting->instagram_url }}" target="_blank" class="hover:text-gray-300 transition"><svg
                            class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                        </svg></a>
                @endif
            </div>
        </div>
    </div>

    <!-- Announcement Marquee -->
    @if($setting?->getTranslation('announcement'))
        <div class="bg-yellow-500 text-yellow-900 text-sm py-1.5 overflow-hidden relative z-40" style="z-index: 55;">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <marquee behavior="scroll" direction="left" class="font-semibold">
                    {{ $setting->getTranslation('announcement') }}
                </marquee>
            </div>
        </div>
    @endif

    <!-- Navigation -->
    <div x-data="{ scrolled: false, mobileMenuOpen: false }" @scroll.window="scrolled = (window.pageYOffset > 50)"
        class="transition-all duration-300 z-50 w-full pointer-events-none"
        :class="scrolled ? 'fixed top-0 bg-[#990000] shadow-lg px-0' : '{{ request()->routeIs('home') ? 'absolute mt-10 md:mt-12 px-0 md:px-4 lg:px-8' : 'relative bg-[#990000] shadow-md px-0' }}'">
        <nav class="mx-auto transition-all duration-300 pointer-events-auto text-white"
            :class="scrolled ? 'max-w-full rounded-none bg-transparent shadow-none' : 'max-w-7xl {{ request()->routeIs('home') ? 'bg-black md:bg-[#990000] md:rounded-full shadow-2xl' : 'bg-transparent' }}'">
            <div class="px-4 md:px-8 max-w-7xl mx-auto">
                <div class="flex items-center justify-between transition-all duration-300"
                    :class="scrolled ? 'h-16 lg:h-20' : 'h-20'">

                    <!-- Logo Section -->
                    <a href="{{ route('home') }}"
                        class="flex items-center space-x-3 shrink-0 hover:opacity-90 transition-opacity">
                        @if($setting && $setting->logo)
                            <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="h-12">
                        @else
                            <div
                                class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-upi-red font-bold text-xl shadow-inner">
                                D</div>
                        @endif
                        <div class="flex flex-col">
                            <span
                                class="text-xl font-bold tracking-tight leading-none uppercase">{{ $setting?->site_name ?? 'Dewa Motekar' }}</span>
                            <span
                                class="text-[10px] font-bold tracking-widest text-red-200 mt-1 uppercase">{{ __('messages.cultural_arts_studio') }}</span>
                        </div>
                    </a>

                    <!-- Main Menu -->
                    <div class="hidden lg:flex items-center text-sm font-bold tracking-wide">
                        <a href="/" class="text-white hover:text-yellow-300 transition px-3">{{ __('Beranda') }}</a>

                        <!-- Profil Dropdown -->
                        <div class="relative group px-3" x-data="{ dropdownOpen: false }"
                            @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                            <button
                                class="text-white hover:text-yellow-300 transition flex items-center focus:outline-none py-4">
                                {{ __('Profil') }}
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="dropdownOpen" x-transition.opacity
                                class="absolute left-0 mt-0 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                                <a href="/profil/selayang-pandang"
                                    class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-upi-red transition">{{ __('Selayang Pandang') }}</a>
                                <a href="/profil/struktur-organisasi"
                                    class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-upi-red transition">{{ __('Struktur Organisasi') }}</a>
                                <a href="/profil/visi-misi"
                                    class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-upi-red transition">{{ __('Visi Misi') }}</a>
                                <a href="/profil/sejarah"
                                    class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-upi-red transition">{{ __('Sejarah') }}</a>
                            </div>
                        </div>

                        <!-- Program dan Agenda Dropdown -->
                        <div class="relative group px-3" x-data="{ dropdownOpen: false }"
                            @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                            <button
                                class="text-white hover:text-yellow-300 transition flex items-center focus:outline-none py-4 whitespace-nowrap">
                                {{ __('Program dan Agenda') }}
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="dropdownOpen" x-transition.opacity
                                class="absolute left-0 mt-0 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                                <a href="{{ route('programs.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-upi-red">{{ __('Program') }}</a>
                                <a href="{{ route('programs.agenda') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-upi-red">{{ __('Agenda') }}</a>
                            </div>
                        </div>

                        <!-- Pelayanan Dropdown -->
                        <div class="relative group px-3" x-data="{ dropdownOpen: false }"
                            @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                            <button
                                class="text-white hover:text-yellow-300 transition flex items-center focus:outline-none py-4">
                                {{ __('Pelayanan') }}
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="dropdownOpen" x-transition.opacity
                                class="absolute left-0 mt-0 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                                <a href="{{ route('services.bintang-tamu') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-upi-red">{{ __('Bintang Tamu') }}</a>
                                <a href="{{ route('services.upacara-adat') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-upi-red">{{ __('Upacara Adat') }}</a>
                                <a href="{{ route('costumes.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-upi-red">{{ __('Rental Kostum') }}</a>
                                <a href="{{ route('services.sanggar-tari') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-upi-red">{{ __('Sanggar Tari') }}</a>
                            </div>
                        </div>



                        <!-- Data Nonoman Dropdown -->
                        <div class="relative group px-3" x-data="{ dropdownOpen: false }"
                            @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                            <button
                                class="text-white hover:text-yellow-300 transition flex items-center focus:outline-none py-4 whitespace-nowrap">
                                {{ __('Data Nonoman') }}
                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="dropdownOpen" x-transition.opacity
                                class="absolute right-0 mt-0 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                                <a href="{{ route('staff.sanggar') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-upi-red">{{ __('Sanggar') }}</a>
                                <a href="{{ route('staff.manajemen') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-upi-red">{{ __('Manajemen') }}</a>
                                <a href="{{ route('staff.karyawan') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-upi-red">{{ __('Karyawan') }}</a>
                            </div>
                        </div>

                        <!-- Tombol Daftar Member -->
                        <div class="px-3 ml-2">
                            <a href="{{ route('registration.create') }}" class="bg-yellow-400 text-black px-5 py-2 rounded-full font-bold hover:bg-yellow-300 transition-colors shadow-md border border-yellow-500 whitespace-nowrap">
                                {{ __('Daftar Member') }}
                            </a>
                        </div>
                    </div>

                    <!-- Search Icon & Mobile Toggle -->
                    <div class="flex items-center">
                        <button type="button" @click="$dispatch('open-search')"
                            class="text-white hover:text-yellow-300 transition focus:outline-none hidden md:block">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>

                        <!-- Mobile menu button -->
                        <div class="lg:hidden ml-4">
                            <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                                class="inline-flex items-center justify-center p-2 rounded-md text-white hover:text-yellow-300 focus:outline-none">
                                <svg class="h-7 w-7" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }"
                                        class="inline-flex" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }"
                                        class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" x-cloak class="lg:hidden border-t border-upi-red-dark">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-upi-red h-[70vh] overflow-y-auto rounded-b-2xl">
                    <a href="/"
                        class="block px-3 py-2 rounded-md text-base font-medium hover:bg-upi-red-dark">{{ __('messages.home') }}</a>

                    <div x-data="{ submenuOpen: false }">
                        <button @click="submenuOpen = !submenuOpen"
                            class="w-full text-left flex justify-between items-center px-3 py-2 text-base font-medium text-white hover:bg-upi-red-dark rounded-md">
                            {{ __('Profil') }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="submenuOpen" class="pl-4 pr-2 py-1 space-y-1 bg-upi-red-dark/50 rounded-md mt-1">
                            <a href="/profil/selayang-pandang"
                                class="block px-3 py-2 text-sm font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Selayang Pandang') }}</a>
                            <a href="/profil/struktur-organisasi"
                                class="block px-3 py-2 text-sm font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Struktur Organisasi') }}</a>
                            <a href="/profil/visi-misi"
                                class="block px-3 py-2 text-sm font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Visi Misi') }}</a>
                            <a href="/profil/sejarah"
                                class="block px-3 py-2 text-sm font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Sejarah') }}</a>
                        </div>
                    </div>

                    <div x-data="{ submenuOpen: false }">
                        <button @click="submenuOpen = !submenuOpen"
                            class="w-full text-left flex justify-between items-center px-3 py-2 text-base font-medium text-white hover:bg-upi-red-dark rounded-md">
                            {{ __('Program dan Agenda') }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="submenuOpen" class="pl-4 pr-2 py-1 space-y-1 bg-upi-red-dark/50 rounded-md mt-1">
                            <a href="{{ route('programs.index') }}"
                                class="block px-3 py-2 text-sm text-gray-100 hover:text-white hover:bg-upi-red rounded-md">{{ __('Program') }}</a>
                            <a href="{{ route('programs.agenda') }}"
                                class="block px-3 py-2 text-sm text-gray-100 hover:text-white hover:bg-upi-red rounded-md">{{ __('Agenda') }}</a>
                        </div>
                    </div>

                    <div x-data="{ submenuOpen: false }">
                        <button @click="submenuOpen = !submenuOpen"
                            class="w-full text-left flex justify-between items-center px-3 py-2 text-base font-medium text-white hover:bg-upi-red-dark rounded-md">
                            {{ __('Pelayanan') }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="submenuOpen" class="pl-4 pr-2 py-1 space-y-1 bg-upi-red-dark/50 rounded-md mt-1">
                            <a href="{{ route('services.bintang-tamu') }}"
                                class="block px-3 py-2 text-sm text-gray-100 hover:text-white hover:bg-upi-red rounded-md">{{ __('Bintang Tamu') }}</a>
                            <a href="{{ route('services.upacara-adat') }}"
                                class="block px-3 py-2 text-sm text-gray-100 hover:text-white hover:bg-upi-red rounded-md">{{ __('Upacara Adat') }}</a>
                            <a href="{{ route('costumes.index') }}"
                                class="block px-3 py-2 text-sm text-gray-100 hover:text-white hover:bg-upi-red rounded-md">{{ __('Rental Kostum') }}</a>
                            <a href="{{ route('services.sanggar-tari') }}"
                                class="block px-3 py-2 text-sm text-gray-100 hover:text-white hover:bg-upi-red rounded-md">{{ __('Sanggar Tari') }}</a>
                        </div>
                    </div>

                    <a href="/#berita"
                        class="block px-3 py-2 text-base font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Berita Terbaru') }}</a>
                    <a href="/#galeri"
                        class="block px-3 py-2 text-base font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Galeri Karya') }}</a>
                    <a href="/#dokumentasi"
                        class="block px-3 py-2 text-base font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Dokumentasi Kegiatan') }}</a>
                    <a href="/#prestasi"
                        class="block px-3 py-2 text-base font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Data Prestasi') }}</a>

                    <div x-data="{ submenuOpen: false }">
                        <button @click="submenuOpen = !submenuOpen"
                            class="w-full text-left flex justify-between items-center px-3 py-2 text-base font-medium text-white hover:bg-upi-red-dark rounded-md">
                            {{ __('Data Nonoman') }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="submenuOpen" class="pl-4 pr-2 py-1 space-y-1 bg-upi-red-dark/50 rounded-md mt-1">
                            <a href="{{ route('staff.sanggar') }}"
                                class="block px-3 py-2 text-sm font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Sanggar') }}</a>
                            <a href="{{ route('staff.manajemen') }}"
                                class="block px-3 py-2 text-sm font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Manajemen') }}</a>
                            <a href="{{ route('staff.karyawan') }}"
                                class="block px-3 py-2 text-sm font-medium text-white hover:bg-upi-red-dark rounded-md">{{ __('Karyawan') }}</a>
                        </div>
                    </div>
                    
                    <div class="px-3 mt-4 mb-2">
                        <a href="{{ route('registration.create') }}" class="block w-full text-center bg-yellow-400 text-black px-4 py-3 rounded-md font-bold hover:bg-yellow-300 transition shadow">
                            {{ __('Daftar Member') }}
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <!-- Breadcrumb for Internal Pages -->
    @unless(request()->routeIs('home'))
        <div class="w-full bg-upi-red-dark py-3 text-white text-[13px] font-medium shadow-inner border-t border-red-900/30">
            <div class="max-w-7xl mx-auto">
                <div class="px-4 md:px-8 flex items-center space-x-2">
                    <a href="{{ route('home') }}"
                        class="hover:text-yellow-300 transition opacity-90">{{ __('Beranda') }}</a>
                    <span class="opacity-60 text-xs mx-1">&#10095;</span>
                    <span class="text-white font-semibold">@yield('title', __('Halaman'))</span>
                </div>
            </div>
        </div>
    @endunless

    <main class="min-h-screen">
        @yield('content')
    </main>

    <div x-data="{ searchOpen: false }" @open-search.window="searchOpen = true"
        @keydown.escape.window="searchOpen = false" x-show="searchOpen" x-cloak
        class="fixed inset-0 z-[100] overflow-hidden" aria-labelledby="slide-over-title" role="dialog"
        aria-modal="true">
        <div class="absolute inset-0 overflow-hidden">
            <!-- Background overlay -->
            <div x-show="searchOpen" x-transition.opacity
                class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="searchOpen = false">
            </div>

            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <!-- Drawer panel -->
                <div x-show="searchOpen" x-transition:enter="transform transition ease-in-out duration-300"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-300"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="pointer-events-auto w-screen max-w-md bg-[#222222] shadow-2xl border-l border-zinc-700">

                    <div class="flex h-full flex-col overflow-y-scroll py-8 shadow-xl">
                        <div class="px-6 flex items-center justify-between border-b border-zinc-700 pb-6">
                            <div class="flex items-center space-x-3 text-white">
                                @if(isset($setting) && $setting->logo)
                                    <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="h-10">
                                @else
                                    <div
                                        class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-upi-red font-bold text-lg shadow-inner">
                                        D</div>
                                @endif
                                <div class="flex flex-col">
                                    <span
                                        class="text-lg font-bold tracking-tight leading-none uppercase">{{ $setting?->site_name ?? 'Dewa Motekar' }}</span>
                                </div>
                            </div>
                            <button type="button" @click="searchOpen = false"
                                class="rounded-md text-gray-400 hover:text-white transition focus:outline-none">
                                <span class="sr-only">{{ __('Close panel') }}</span>
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="relative mt-8 flex-1 px-6">
                            <h2 class="text-xl font-bold text-white mb-6">{{ __('Pencarian Dewa Motekar') }}</h2>
                            <form action="#" method="GET" class="space-y-5">
                                <div>
                                    <label for="search" class="sr-only">{{ __('Kata Kunci') }}</label>
                                    <input type="text" name="q" id="search"
                                        placeholder="{{ __('Masukkan kata kunci...') }}"
                                        class="block w-full rounded-md border-0 bg-white py-3.5 px-4 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-upi-red sm:text-sm sm:leading-6">
                                </div>
                                <button type="submit"
                                    class="w-full rounded-md bg-[#990000] hover:bg-red-800 px-4 py-3.5 text-sm font-bold text-white shadow-md transition">{{ __('Cari') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <footer class="bg-black text-gray-400 pt-16 pb-0 transition-colors duration-300 font-sans relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <!-- Left: Logo & Social -->
                <div class="md:col-span-2">
                    <div class="mb-8">
                        @if($setting?->logo)
                            <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="h-14 object-contain">
                        @else
                            <!-- Placeholder Logo -->
                            <div class="flex items-center space-x-3 text-white">
                                <span
                                    class="text-3xl font-bold tracking-tight">{{ $setting?->site_name ?? 'Dewa Motekar' }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex space-x-6 items-center">
                        @if($setting?->facebook_url)
                            <a href="{{ $setting->facebook_url }}" target="_blank"
                                class="text-gray-400 hover:text-white transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z" />
                                </svg>
                            </a>
                        @endif
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                            </svg>
                        </a>
                        @if($setting?->instagram_url)
                            <a href="{{ $setting->instagram_url }}" target="_blank"
                                class="text-gray-400 hover:text-white transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                                </svg>
                            </a>
                        @endif
                        @if($setting?->youtube_url)
                            <a href="{{ $setting->youtube_url }}" target="_blank"
                                class="text-gray-400 hover:text-white transition">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                </svg>
                            </a>
                        @endif
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12.525.02c1.31-.02 2.61-.01 3.91-.01.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 2.78-1.15 5.54-3.33 7.65-2.22 2.15-5.4 3.05-8.3 2.5-2.82-.54-5.33-2.62-6.46-5.3-1.11-2.64-1.01-5.83.6-8.27 1.58-2.38 4.31-3.93 7.15-3.95v4.02c-2.45.15-4.14 2.53-3.8 4.98.28 1.94 1.81 3.66 3.73 4 1.84.33 3.86-.3 4.97-1.78 1.05-1.4 1.22-3.23 1.2-4.94-.01-5.3-.01-10.6-.01-15.9.01-.01.01-.01.01-.02z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Middle: Tautan -->
                <div class="md:col-span-1">
                    <h3 class="text-base font-bold text-white mb-6">{{ __('Tautan') }}</h3>
                    <ul class="space-y-4 text-sm">
                        <li><a href="/" class="hover:text-white transition">{{ __('Beranda') }}</a></li>
                        <li><a href="/#profil" class="hover:text-white transition">{{ __('Profil') }}</a></li>
                        <li><a href="/#acara" class="hover:text-white transition">{{ __('Program dan Agenda') }}</a>
                        </li>
                        <li><a href="/#pelayanan" class="hover:text-white transition">{{ __('Pelayanan') }}</a></li>
                        <li><a href="/#berita" class="hover:text-white transition">{{ __('Berita & Informasi') }}</a>
                        </li>
                    </ul>
                </div>

                <!-- Right: Kontak Kami -->
                <div class="md:col-span-1">
                    <h3 class="text-base font-bold text-white mb-6">{{ __('Kontak Kami') }}</h3>
                    <ul class="space-y-4 text-sm">
                        <li>{{ $setting?->site_name ?? 'Dewa Motekar' }}</li>
                        @if($setting?->address)
                            <li class="leading-relaxed">{{ $setting->address }}</li>
                        @endif
                        @if($setting?->whatsapp_number)
                            <li>{{ __('messages.phone_whatsapp') }}: {{ $setting->whatsapp_number }}</li>
                        @endif
                        @if($setting?->email)
                            <li>{{ __('messages.email') }}: {{ $setting->email }}</li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright & Scroll to Top -->
            <div class="border-t border-gray-800 py-6 flex justify-between items-center relative">
                <p class="text-sm text-gray-400">
                    &copy; {{ date('Y') }} - {{ $setting?->site_name ?? 'Dewa Motekar' }}
                </p>
                <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
                    class="absolute right-0 -top-6 w-10 h-10 bg-yellow-400 hover:bg-yellow-500 rounded-full flex items-center justify-center text-black shadow-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
    </footer>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
