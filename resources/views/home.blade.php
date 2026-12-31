@extends('layouts.frontend')

@section('content')
    <!-- Hero Slider Section -->
    @if($sliders->count() > 0)
        <section class="relative w-full overflow-hidden bg-crimson-deep">
            <div class="swiper heroSwiper w-full h-[86vh] min-h-[580px] md:h-screen !static">
                <div class="swiper-wrapper">
                    @foreach($sliders as $slider)
                        <div class="swiper-slide w-full h-full bg-crimson-deep">
                            <div class="w-full h-full relative overflow-hidden">
                                <!-- Background Photography -->
                                <img src="{{ Storage::url($slider->image) }}"
                                    class="hero-slide-image absolute inset-0 w-full h-full object-cover"
                                    alt="{{ $slider->getTranslation('title') }}">

                                <!-- Layered Editorial Vignette -->
                                <div class="absolute inset-0 bg-gradient-to-r from-[#17070c]/90 via-[#2a0c16]/60 to-black/25"></div>
                                <div class="absolute inset-0 bg-gradient-to-t from-[#16070c]/85 via-transparent to-[#16070c]/45"></div>

                                <!-- Hero Editorial Copy -->
                                <div class="absolute inset-0 flex items-center pt-24 pb-24 md:pt-28 md:pb-28">
                                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full z-10">
                                        <div class="max-w-2xl">
                                            <div class="editorial-eyebrow text-gold-light mb-5">
                                                <span>{{ __('messages.cultural_arts_studio') }}</span>
                                            </div>

                                            @if($slider->getTranslation('title'))
                                                @if($loop->first)
                                                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-5 leading-[1.12] tracking-tight drop-shadow-sm">
                                                        {{ $slider->getTranslation('title') }}
                                                    </h1>
                                                @else
                                                    <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-5 leading-[1.12] tracking-tight drop-shadow-sm">
                                                        {{ $slider->getTranslation('title') }}
                                                    </h2>
                                                @endif
                                            @elseif($loop->first)
                                                <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-5 leading-[1.12] tracking-tight drop-shadow-sm">
                                                    {{ $setting?->site_name ?? 'Dewa Motekar' }}
                                                </h1>
                                            @endif

                                            @if($slider->getTranslation('subtitle'))
                                                <p class="text-base sm:text-lg md:text-xl text-stone-200/90 mb-9 leading-relaxed max-w-xl font-normal">
                                                    {{ $slider->getTranslation('subtitle') }}
                                                </p>
                                            @endif

                                            <div class="flex flex-wrap items-center gap-3.5">
                                                <a href="{{ route('profile.index') }}" class="site-button site-button--light px-7 py-3.5 text-sm">
                                                    <span>{{ __('Lihat Selengkapnya') }}</span>
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                    </svg>
                                                </a>
                                                <a href="{{ route('registration.create') }}" class="site-button site-button--glass px-7 py-3.5 text-sm">
                                                    <span>{{ __('Daftar Member') }}</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Hero Bottom Controls Bar -->
                <div class="absolute inset-x-0 bottom-20 sm:bottom-24 lg:bottom-28 z-20 pointer-events-none">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                        <!-- Pagination Bullets -->
                        <div class="swiper-pagination-hero flex items-center pointer-events-auto"></div>

                        <!-- Navigation Arrows -->
                        @if($sliders->count() > 1)
                            <div class="flex items-center gap-2.5 pointer-events-auto">
                                <button type="button" aria-label="{{ __('Slide sebelumnya') }}"
                                    class="hero-prev site-slider-control w-11 h-11 flex items-center justify-center rounded-full">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <button type="button" aria-label="{{ __('Slide berikutnya') }}"
                                    class="hero-next site-slider-control w-11 h-11 flex items-center justify-center rounded-full">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @else
        <!-- Fallback Editorial Hero -->
        <section class="site-news relative pt-44 pb-36 md:pt-52 md:pb-44 text-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="max-w-2xl">
                    <div class="editorial-eyebrow text-gold-light mb-5">
                        <span>{{ __('messages.cultural_arts_studio') }}</span>
                    </div>
                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                        {{ $setting?->site_name ?? 'Dewa Motekar' }}
                    </h1>
                    <p class="text-base sm:text-lg text-stone-200/90 leading-relaxed mb-9">
                        {{ $setting?->getTranslation('motto') ?: __('Melestarikan kearifan lokal melalui seni dan budaya, serta membangun generasi yang kreatif dan inovatif dalam menjawab tantangan global.') }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3.5">
                        <a href="{{ route('profile.index') }}" class="site-button site-button--light px-7 py-3.5 text-sm">
                            {{ __('Lihat Selengkapnya') }}
                        </a>
                        <a href="{{ route('registration.create') }}" class="site-button site-button--glass px-7 py-3.5 text-sm">
                            {{ __('Daftar Member') }}
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Floating Editorial Pillars & Motto -->
    <section class="relative z-30 -mt-14 sm:-mt-20 lg:-mt-24 mb-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-stretch">
                <!-- Left Pillar: Pelatihan -->
                <a href="{{ route('programs.index') }}"
                    class="site-feature-card group rounded-3xl p-7 sm:p-8 lg:col-span-3 flex flex-col justify-between min-h-[210px]">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-11 h-11 rounded-2xl bg-gold-light/15 border border-gold-light/30 flex items-center justify-center text-gold-light">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <span class="text-xs font-bold tracking-[0.2em] text-gold-light/60">01</span>
                    </div>
                    <div>
                        <h2 class="font-display text-2xl font-bold text-white mb-2 tracking-wide group-hover:text-gold-light transition-colors">
                            {{ __('Pelatihan') }}
                        </h2>
                        <p class="text-xs sm:text-sm text-stone-200/80 leading-relaxed mb-5">
                            {{ __('Pembinaan teknik tari, musik tradisional, dan olah rasa bersama pelatih berpengalaman.') }}
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-widest text-gold-light">
                            <span>{{ __('Jelajahi Program') }}</span>
                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </span>
                    </div>
                </a>

                <!-- Center Featured Card: Motto Yayasan -->
                <div class="site-feature-card site-feature-card--featured rounded-3xl p-8 sm:p-10 lg:col-span-6 flex flex-col items-center justify-center text-center min-h-[210px]">
                    <div class="editorial-eyebrow text-gold-light mb-4">
                        <span>{{ __('Moto Yayasan') }}</span>
                    </div>
                    <p class="font-display italic text-lg sm:text-xl md:text-2xl text-white leading-relaxed font-medium max-w-xl">
                        &ldquo;{{ $setting?->getTranslation('motto') ?: __('Melestarikan kearifan lokal melalui seni dan budaya, serta membangun generasi yang kreatif dan inovatif dalam menjawab tantangan global.') }}&rdquo;
                    </p>
                    <div aria-hidden="true" class="gold-divider w-24 mt-6"></div>
                </div>

                <!-- Right Pillar: Pertunjukan -->
                <a href="{{ route('services.index') }}"
                    class="site-feature-card group rounded-3xl p-7 sm:p-8 lg:col-span-3 flex flex-col justify-between min-h-[210px]">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-11 h-11 rounded-2xl bg-gold-light/15 border border-gold-light/30 flex items-center justify-center text-gold-light">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                        <span class="text-xs font-bold tracking-[0.2em] text-gold-light/60">02</span>
                    </div>
                    <div>
                        <h2 class="font-display text-2xl font-bold text-white mb-2 tracking-wide group-hover:text-gold-light transition-colors">
                            {{ __('Pertunjukan') }}
                        </h2>
                        <p class="text-xs sm:text-sm text-stone-200/80 leading-relaxed mb-5">
                            {{ __('Pementasan seni tradisi dan kreasi untuk upacara adat, festival, dan acara kehormatan.') }}
                        </p>
                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-widest text-gold-light">
                            <span>{{ __('Lihat Layanan') }}</span>
                            <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Divisi Seni Section -->
    @if(isset($divisions) && $divisions->count() > 0)
        <section id="divisi" class="py-12 md:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="reveal-up flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div>
                        <div class="editorial-eyebrow text-gold mb-3">
                            <span>{{ __('messages.division') }}</span>
                        </div>
                        <h2 class="font-display text-3xl md:text-4xl font-bold text-stone-900 dark:text-white tracking-tight">
                            {{ __('messages.division_profile') }}
                        </h2>
                    </div>
                    <p class="text-stone-600 dark:text-stone-400 max-w-md text-sm sm:text-base leading-relaxed">
                        {{ __('messages.division_desc') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($divisions as $division)
                        <div class="reveal-up editorial-card rounded-3xl overflow-hidden group flex flex-col">
                            @if($division->image)
                                <div class="aspect-[16/10] bg-stone-200 dark:bg-stone-800 overflow-hidden relative">
                                    <img src="{{ Storage::url($division->image) }}"
                                        alt="{{ $division->getTranslation('name') }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                                </div>
                            @endif
                            <div class="p-6 sm:p-7 flex-1 flex flex-col">
                                <div class="flex items-center justify-between gap-3 mb-3">
                                    <h3 class="font-display text-xl font-bold text-stone-900 dark:text-white group-hover:text-upi-red dark:group-hover:text-gold-light transition-colors">
                                        {{ $division->getTranslation('name') }}
                                    </h3>
                                    <span class="w-8 h-8 rounded-full bg-upi-red/10 dark:bg-gold-light/10 text-upi-red dark:text-gold-light flex items-center justify-center shrink-0 text-xs font-bold">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>
                                @if($division->getTranslation('description'))
                                    <p class="text-sm text-stone-600 dark:text-stone-400 leading-relaxed line-clamp-3 flex-1">
                                        {{ strip_tags($division->getTranslation('description')) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Berita Terbaru Section -->
    @if($articles->count() > 0)
        <section id="berita" class="site-news relative overflow-hidden border-y border-gold/20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
                <!-- Section Header -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-12">
                    <div>
                        <div class="editorial-eyebrow text-gold-light mb-3">
                            <span>{{ __('Berita & Informasi') }}</span>
                        </div>
                        <h2 class="font-display text-3xl md:text-4xl font-bold text-white tracking-tight">
                            {{ __('messages.latest_news') }}
                        </h2>
                    </div>

                    @if($articles->count() > 1)
                        <div class="flex items-center gap-2.5">
                            <button type="button" aria-label="{{ __('Slide sebelumnya') }}"
                                class="berita-prev site-slider-control w-11 h-11 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button type="button" aria-label="{{ __('Slide berikutnya') }}"
                                class="berita-next site-slider-control w-11 h-11 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>

                <!-- News Carousel -->
                <div class="swiper beritaSwiper">
                    <div class="swiper-wrapper">
                        @foreach($articles as $article)
                            <div class="swiper-slide bg-transparent">
                                <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-10 lg:gap-14">
                                    <!-- Content -->
                                    <div class="lg:col-span-6 order-2 lg:order-1 flex flex-col justify-center">
                                        @if($article->published_at)
                                            <div class="inline-flex items-center gap-2 self-start px-3.5 py-1 rounded-full bg-white/10 border border-gold-light/25 text-gold-light text-xs font-semibold mb-5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span>{{ \Carbon\Carbon::parse($article->published_at)->locale(app()->getLocale())->translatedFormat('d F Y') }}</span>
                                            </div>
                                        @endif

                                        <h3 class="font-display text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-5 leading-tight">
                                            {{ $article->getTranslation('title') }}
                                        </h3>

                                        @if($article->getTranslation('content'))
                                            <p class="text-stone-200/85 text-sm sm:text-base md:text-lg mb-8 line-clamp-3 leading-relaxed">
                                                {{ strip_tags($article->getTranslation('content')) }}
                                            </p>
                                        @endif

                                        <div>
                                            <a href="{{ route('article.show', $article->slug) }}"
                                                class="site-button site-button--gold py-3 px-7 text-sm">
                                                <span>{{ __('Selengkapnya') }}</span>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Editorial Framed Image -->
                                    <div class="lg:col-span-6 order-1 lg:order-2">
                                        <div class="relative p-2 rounded-[2rem] bg-gradient-to-br from-gold-light/30 via-white/5 to-transparent">
                                            <div class="w-full aspect-[4/3] rounded-[1.6rem] overflow-hidden shadow-2xl bg-crimson-deep relative">
                                                @if($article->thumbnail)
                                                    <img src="{{ Storage::url($article->thumbnail) }}"
                                                        class="w-full h-full object-cover"
                                                        alt="{{ $article->getTranslation('title') }}">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-stone-300 font-medium bg-crimson-deep/80">
                                                        {{ __('messages.no_image') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="swiper-pagination-berita text-center mt-12 flex justify-center items-center"></div>
                </div>
            </div>
        </section>
    @endif

    <!-- Agenda & Jadwal Latihan Section -->
    <section id="acara" class="py-20 md:py-28 bg-ivory dark:bg-obsidian transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start">

                <!-- Left Column: Agenda Acara -->
                <div class="lg:col-span-5 reveal-up">
                    <div class="editorial-eyebrow text-gold mb-3">
                        <span>{{ __('messages.event') }}</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-stone-900 dark:text-white mb-4 tracking-tight">
                        {{ __('messages.event_agenda') }}
                    </h2>
                    <div aria-hidden="true" class="gold-divider-left w-24 mb-8"></div>

                    <div class="space-y-4 mb-8">
                        @if(isset($events) && $events->count() > 0)
                            @foreach($events->take(4) as $event)
                                @php
                                    $eventDate = \Carbon\Carbon::parse($event->event_date)->locale(app()->getLocale());
                                @endphp
                                <a href="{{ route('programs.agenda') }}"
                                    class="editorial-card rounded-2xl p-4 sm:p-5 flex items-start gap-4 group block">
                                    <!-- Date Tile -->
                                    <div class="w-16 shrink-0 rounded-xl bg-gradient-to-b from-upi-red to-upi-red-dark text-white text-center py-2.5 px-2 shadow-sm border border-gold-light/20">
                                        <div class="font-display text-2xl font-bold leading-none">{{ $eventDate->format('d') }}</div>
                                        <div class="text-[10px] font-semibold uppercase tracking-wider text-gold-light mt-1">
                                            {{ $eventDate->translatedFormat('M Y') }}
                                        </div>
                                    </div>

                                    <!-- Event Info -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-semibold text-base text-stone-900 dark:text-white group-hover:text-upi-red dark:group-hover:text-gold-light transition-colors leading-snug mb-1.5">
                                            {{ $event->getTranslation('name') }}
                                        </h3>
                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-stone-500 dark:text-stone-400">
                                            <span>{{ $eventDate->translatedFormat('d F Y') }}</span>
                                            @if($event->location)
                                                <span class="inline-flex items-center gap-1 truncate">
                                                    <svg class="w-3.5 h-3.5 text-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    </svg>
                                                    <span class="truncate">{{ $event->getTranslation('location') }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        @else
                            <div class="editorial-card rounded-2xl p-6 text-center text-sm text-stone-500 dark:text-stone-400">
                                {{ __('Belum ada agenda mendatang.') }}
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('programs.agenda') }}" class="site-button site-button--wine py-3 px-7 text-sm">
                        <span>{{ __('Lihat Semua Agenda') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <!-- Right Column: Pengumuman & Jadwal Latihan -->
                <div class="lg:col-span-7 reveal-up">
                    <div class="editorial-eyebrow text-gold mb-3">
                        <span>{{ __('messages.training_schedule') }}</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-stone-900 dark:text-white mb-4 tracking-tight">
                        {{ __('Pengumuman & Jadwal Latihan') }}
                    </h2>
                    <div aria-hidden="true" class="gold-divider-left w-24 mb-8"></div>

                    <div class="space-y-6">
                        @if($setting?->getTranslation('announcement'))
                            <div class="rounded-2xl p-5 bg-gradient-to-r from-upi-red/10 via-gold-light/15 to-transparent dark:from-upi-red/25 dark:via-gold/10 border border-upi-red/20 dark:border-gold-light/20 flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-upi-red text-gold-light flex items-center justify-center shrink-0 shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-upi-red dark:text-gold-light mb-1">{{ __('Pengumuman') }}</p>
                                    <p class="text-stone-700 dark:text-stone-200 text-sm font-medium leading-relaxed">
                                        {{ $setting->getTranslation('announcement') }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if(isset($schedules) && $schedules->count() > 0)
                            <div class="editorial-card rounded-3xl overflow-hidden">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-left border-collapse text-xs sm:text-sm">
                                        <thead>
                                            <tr class="bg-gradient-to-r from-crimson-deep to-upi-red text-white">
                                                <th class="py-3.5 px-5 font-semibold uppercase tracking-wider text-[11px]">{{ __('messages.day') }}</th>
                                                <th class="py-3.5 px-5 font-semibold uppercase tracking-wider text-[11px]">{{ __('messages.time') }}</th>
                                                <th class="py-3.5 px-5 font-semibold uppercase tracking-wider text-[11px]">{{ __('messages.activity') }}</th>
                                                <th class="py-3.5 px-5 font-semibold uppercase tracking-wider text-[11px]">{{ __('messages.location') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-100 dark:divide-white/10 text-stone-700 dark:text-stone-300">
                                            @foreach($schedules as $schedule)
                                                <tr class="hover:bg-ivory dark:hover:bg-white/5 transition-colors">
                                                    <td class="py-4 px-5 whitespace-nowrap">
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-upi-red/10 dark:bg-gold-light/15 text-upi-red dark:text-gold-light">
                                                            {{ __($schedule->day) }}
                                                        </span>
                                                    </td>
                                                    <td class="py-4 px-5 whitespace-nowrap font-mono text-xs text-stone-600 dark:text-stone-300">
                                                        {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} &ndash; {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                                    </td>
                                                    <td class="py-4 px-5 font-semibold text-stone-900 dark:text-white">
                                                        {{ $schedule->getTranslation('activity') }}
                                                    </td>
                                                    <td class="py-4 px-5 text-stone-500 dark:text-stone-400">
                                                        {{ $schedule->getTranslation('location') ?: '-' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @else
                            <div class="editorial-card rounded-2xl p-6 text-center text-sm text-stone-500 dark:text-stone-400">
                                {{ __('Jadwal latihan belum tersedia.') }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Prestasi Section -->
    @if(isset($achievements) && $achievements->count() > 0)
        <section id="prestasi" class="py-20 md:py-28 bg-sand/65 dark:bg-[#181015] border-y border-gold/20 transition-colors duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="reveal-up text-center max-w-2xl mx-auto mb-14">
                    <div class="editorial-eyebrow text-gold justify-center mb-3">
                        <span>{{ __('messages.achievement') }}</span>
                    </div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-stone-900 dark:text-white tracking-tight">
                        {{ __('messages.achievement_award') }}
                    </h2>
                    <div aria-hidden="true" class="gold-divider w-24 mx-auto my-5"></div>
                    <p class="text-sm sm:text-base text-stone-600 dark:text-stone-400 leading-relaxed">
                        {{ __('messages.achievement_desc') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($achievements as $achievement)
                        <article class="reveal-up editorial-card rounded-3xl overflow-hidden group flex flex-col">
                            <div class="aspect-[4/3] bg-stone-200 dark:bg-stone-800 relative overflow-hidden shrink-0">
                                @if($achievement->image)
                                    <img src="{{ Storage::url($achievement->image) }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        alt="{{ $achievement->getTranslation('title') }}">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-crimson-deep to-upi-red text-gold-light">
                                        <svg class="w-14 h-14 mb-2 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4"
                                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                        </svg>
                                        <span class="text-[11px] font-semibold uppercase tracking-[0.2em]">{{ __('messages.award') }}</span>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent"></div>
                                <span class="absolute top-3.5 right-3.5 bg-gold-light text-crimson-deep text-xs font-bold px-3 py-1 rounded-full shadow-md">
                                    {{ $achievement->year }}
                                </span>
                            </div>

                            <div class="p-6 flex-1 flex flex-col">
                                @if($achievement->getTranslation('organizer'))
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-upi-red dark:text-gold-light mb-2">
                                        {{ $achievement->getTranslation('organizer') }}
                                    </div>
                                @endif
                                <h3 class="font-display text-lg font-bold text-stone-900 dark:text-white mb-2.5 leading-snug">
                                    {{ $achievement->getTranslation('title') }}
                                </h3>
                                @if($achievement->getTranslation('description'))
                                    <p class="text-xs sm:text-sm text-stone-600 dark:text-stone-400 line-clamp-3 leading-relaxed flex-1">
                                        {{ strip_tags($achievement->getTranslation('description')) }}
                                    </p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Galeri Kegiatan Section with Interactive Lightbox -->
    @if($galleries->count() > 0)
        <section id="galeri" class="py-20 md:py-28 bg-ivory dark:bg-obsidian transition-colors duration-300"
            x-data="{
                lightboxOpen: false,
                lightboxType: 'photo',
                lightboxSrc: '',
                lightboxTitle: '',
                openLightbox(type, src, title) {
                    this.lightboxType = type;
                    this.lightboxSrc = src;
                    this.lightboxTitle = title;
                    this.lightboxOpen = true;
                },
                closeLightbox() {
                    this.lightboxOpen = false;
                    this.lightboxSrc = '';
                }
            }"
            @keydown.escape.window="closeLightbox()">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="reveal-up flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div>
                        <div class="editorial-eyebrow text-gold mb-3">
                            <span>{{ __('messages.gallery') }}</span>
                        </div>
                        <h2 class="font-display text-3xl md:text-4xl font-bold text-stone-900 dark:text-white tracking-tight">
                            {{ __('messages.activity_gallery') }}
                        </h2>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                        <p class="text-sm sm:text-base text-stone-600 dark:text-stone-400 max-w-md leading-relaxed">
                            {{ __('Dokumentasi momen pementasan, latihan, dan karya seni terbaik Dewa Motekar.') }}
                        </p>
                        <a href="{{ $setting?->youtube_url ?: 'https://www.youtube.com/@DewaMotekar_pro' }}" target="_blank" rel="noopener noreferrer"
                           class="site-button site-button--wine px-4 py-2.5 text-xs sm:text-sm whitespace-nowrap shrink-0">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            {{ __('Kunjungi Channel YouTube') }}
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($galleries as $gallery)
                        @php
                            $galleryTitle = $gallery->getTranslation('title') ?? '';
                            $youtubeId = null;
                            if ($gallery->type == 'video' && $gallery->youtube_url) {
                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?|shorts)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $gallery->youtube_url, $match);
                                $youtubeId = $match[1] ?? null;
                            }
                            $photoUrl = ($gallery->type == 'photo' && $gallery->image) ? Storage::url($gallery->image) : null;
                        @endphp

                        @if($photoUrl || $youtubeId)
                            <button type="button"
                                @click="openLightbox({{ \Illuminate\Support\Js::from($youtubeId ? 'video' : 'photo') }}, {{ \Illuminate\Support\Js::from($youtubeId ? 'https://www.youtube.com/embed/'.$youtubeId.'?autoplay=1' : $photoUrl) }}, {{ \Illuminate\Support\Js::from($galleryTitle) }})"
                                class="reveal-up group relative aspect-[4/3] w-full rounded-3xl overflow-hidden bg-stone-900 border border-gold/20 shadow-md hover:shadow-2xl transition-all duration-300 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-gold">
                                @if($photoUrl)
                                    <img src="{{ $photoUrl }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        alt="{{ $galleryTitle }}">
                                @elseif($youtubeId)
                                    <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        alt="{{ $galleryTitle }}">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <span class="w-14 h-14 rounded-full bg-crimson-deep/85 text-gold-light border border-gold-light/50 backdrop-blur-sm flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform">
                                            <svg class="w-6 h-6 ml-0.5 fill-current" viewBox="0 0 24 24">
                                                <path d="M8 5v14l11-7z" />
                                            </svg>
                                        </span>
                                    </div>
                                @endif

                                <!-- Gradient Caption Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-transparent opacity-85 group-hover:opacity-100 transition-opacity"></div>
                                <div class="absolute inset-x-0 bottom-0 p-5 flex items-end justify-between gap-3">
                                    <div>
                                        <span class="inline-block text-[10px] font-bold uppercase tracking-[0.2em] text-gold-light mb-1">
                                            {{ $youtubeId ? __('Tonton Video') : __('Lihat Foto') }}
                                        </span>
                                        <h3 class="font-display text-lg font-semibold text-white leading-snug line-clamp-2">
                                            {{ $galleryTitle }}
                                        </h3>
                                    </div>
                                    <span class="w-9 h-9 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-white flex items-center justify-center shrink-0 group-hover:bg-gold-light group-hover:text-crimson-deep transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                        </svg>
                                    </span>
                                </div>
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Lightbox Modal -->
            <div x-show="lightboxOpen" x-cloak
                x-transition.opacity
                class="fixed inset-0 z-[110] flex items-center justify-center p-4 sm:p-6 bg-black/85 backdrop-blur-md"
                @click.self="closeLightbox()">
                <div class="relative w-full max-w-4xl">
                    <button type="button" @click="closeLightbox()"
                        aria-label="{{ __('Tutup pratinjau') }}"
                        class="absolute -top-12 right-0 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <div class="rounded-3xl overflow-hidden bg-obsidian border border-gold-light/25 shadow-2xl">
                        <template x-if="lightboxType === 'photo'">
                            <img :src="lightboxSrc" :alt="lightboxTitle" class="w-full max-h-[75vh] object-contain bg-black">
                        </template>
                        <template x-if="lightboxType === 'video'">
                            <div class="aspect-video w-full bg-black">
                                <iframe :src="lightboxSrc" class="w-full h-full" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                            </div>
                        </template>
                        <div class="px-6 py-4 flex items-center justify-between border-t border-white/10">
                            <p x-text="lightboxTitle" class="font-display text-lg text-white font-semibold"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Closing Editorial CTA -->
    <section class="pb-20 md:pb-24 px-4 sm:px-6 lg:px-8 bg-ivory dark:bg-obsidian transition-colors duration-300">
        <div class="max-w-7xl mx-auto">
            <div class="reveal-up site-cta rounded-[2rem] p-10 sm:p-14 md:p-16 text-center text-white relative overflow-hidden border border-gold-light/25 shadow-2xl">
                <div class="max-w-2xl mx-auto relative z-10">
                    <div class="editorial-eyebrow text-gold-light justify-center mb-4">
                        <span>{{ $setting?->site_name ?? 'Dewa Motekar' }}</span>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl md:text-5xl font-bold leading-tight mb-5">
                        {{ __('Mari Lestarikan Seni & Budaya Bersama') }}
                    </h2>
                    <p class="text-sm sm:text-base md:text-lg text-stone-200/85 leading-relaxed mb-9">
                        {{ __('Bergabunglah sebagai anggota sanggar atau hadirkan pesona seni tradisional Dewa Motekar di acara istimewa Anda.') }}
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-4">
                        <a href="{{ route('registration.create') }}" class="site-button site-button--gold px-8 py-3.5 text-sm">
                            <span>{{ __('Daftar Member') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                        <a href="{{ route('services.index') }}" class="site-button site-button--glass px-8 py-3.5 text-sm">
                            {{ __('Lihat Layanan') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('json_ld')
@php
    $homeJsonLdNodes = [];
    $orgId = rtrim(url('/'), '/').'#organization';

    $homeJsonLdNodes[] = [
        '@type' => 'Service',
        'name' => 'Sanggar Tari & Pertunjukan Seni Budaya',
        'serviceType' => 'Cultural Arts Training, Traditional Ceremonies & Costume Rental',
        'provider' => ['@id' => $orgId],
        'areaServed' => 'Indonesia',
        'url' => route('services.index'),
    ];

    foreach ($events->take(4) as $event) {
        $homeJsonLdNodes[] = [
            '@type' => 'Event',
            'name' => $event->getTranslation('name'),
            'startDate' => $event->event_date,
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'eventStatus' => 'https://schema.org/EventScheduled',
            'location' => [
                '@type' => 'Place',
                'name' => $event->getTranslation('location') ?: ($setting?->address ?: 'Tasikmalaya'),
            ],
            'organizer' => ['@id' => $orgId],
            'url' => route('programs.agenda'),
        ];
    }

    foreach ($articles->take(4) as $article) {
        $homeJsonLdNodes[] = [
            '@type' => 'Article',
            'headline' => $article->getTranslation('title'),
            'datePublished' => $article->published_at ? \Illuminate\Support\Carbon::parse($article->published_at)->toAtomString() : null,
            'publisher' => ['@id' => $orgId],
            'url' => route('article.show', $article->slug),
            'image' => $article->thumbnail ? url(Storage::url($article->thumbnail)) : null,
        ];
    }

    $homeJsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => array_map(fn (array $node) => array_filter($node, fn ($v) => $v !== null && $v !== ''), $homeJsonLdNodes),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($homeJsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (document.querySelector('.heroSwiper')) {
            new Swiper('.heroSwiper', {
                effect: 'fade',
                fadeEffect: {
                    crossFade: true,
                },
                speed: 900,
                loop: {{ $sliders->count() > 1 ? 'true' : 'false' }},
                autoplay: {{ $sliders->count() > 1 ? '{ delay: 5500, disableOnInteraction: false }' : 'false' }},
                pagination: {
                    el: '.swiper-pagination-hero',
                    clickable: true,
                    bulletClass: 'swiper-bullet-hero',
                    bulletActiveClass: 'swiper-bullet-hero-active',
                    renderBullet: function (index, className) {
                        return '<span class="' + className + '"></span>';
                    },
                },
                navigation: {
                    nextEl: '.hero-next',
                    prevEl: '.hero-prev',
                },
            });
        }

        if (document.querySelector('.beritaSwiper')) {
            new Swiper('.beritaSwiper', {
                speed: 700,
                loop: {{ $articles->count() > 1 ? 'true' : 'false' }},
                autoplay: {{ $articles->count() > 1 ? '{ delay: 6500, disableOnInteraction: false }' : 'false' }},
                pagination: {
                    el: '.swiper-pagination-berita',
                    clickable: true,
                    bulletClass: 'swiper-bullet-berita',
                    bulletActiveClass: 'swiper-bullet-berita-active',
                    renderBullet: function (index, className) {
                        return '<span class="' + className + '"></span>';
                    },
                },
                navigation: {
                    nextEl: '.berita-next',
                    prevEl: '.berita-prev',
                },
            });
        }
    });
</script>
@endpush
