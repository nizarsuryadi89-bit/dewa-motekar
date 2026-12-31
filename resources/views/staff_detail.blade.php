@extends('layouts.frontend')

@section('title', $staff->name.' - '.__('Portofolio Nonoman'))

@section('content')
<style>
    .portfolio-hero {
        background:
            radial-gradient(circle at 18% 20%, rgba(212, 168, 83, 0.22), transparent 45%),
            radial-gradient(circle at 85% 30%, rgba(158, 27, 50, 0.45), transparent 50%),
            linear-gradient(135deg, #24060d 0%, #4d0e1d 48%, #160910 100%);
    }
    .portfolio-gold-ring {
        background: linear-gradient(135deg, #f6e2b3 0%, #c89b3c 50%, #8f6820 100%);
        padding: 4px;
        box-shadow: 0 20px 50px -12px rgba(200, 155, 60, 0.45);
    }
    .portfolio-card {
        border: 1px solid rgba(176, 139, 72, 0.22);
        box-shadow: 0 14px 38px -18px rgba(28, 12, 17, 0.16);
    }
    .dark .portfolio-card {
        border-color: rgba(212, 168, 83, 0.2);
        box-shadow: 0 18px 42px -18px rgba(0, 0, 0, 0.55);
    }
    .portfolio-gold-divider {
        height: 2px;
        background: linear-gradient(90deg, rgba(200, 155, 60, 0.85), rgba(200, 155, 60, 0.15), transparent);
    }
    @media print {
        header, footer, .no-print { display: none !important; }
    }
</style>

<!-- Luxury Hero Banner -->
<section class="portfolio-hero relative overflow-hidden pt-10 pb-24 md:pt-14 md:pb-28 text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Top Action Bar -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-8 no-print">
            <a href="{{ route('staff.sanggar') }}"
               class="inline-flex items-center gap-2 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 px-4 py-2 text-xs sm:text-sm font-medium text-stone-100 backdrop-blur transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                {{ __('Kembali ke Data Nonoman') }}
            </a>

            <div class="flex items-center gap-2" x-data="{ copied: false }">
                <button type="button"
                    @click="if (navigator.share) { navigator.share({ title: @js($staff->name), url: window.location.href }); } else { navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000); }"
                    class="inline-flex items-center gap-2 rounded-full bg-white/10 hover:bg-white/20 border border-gold/30 px-4 py-2 text-xs sm:text-sm font-semibold text-gold-light backdrop-blur transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                    <span x-text="copied ? @js(__('Link Disalin!')) : @js(__('Bagikan Portofolio'))"></span>
                </button>
                <button type="button" onclick="window.print()"
                    class="hidden sm:inline-flex items-center gap-2 rounded-full bg-gold/20 hover:bg-gold/30 border border-gold/40 px-4 py-2 text-xs sm:text-sm font-semibold text-gold-light backdrop-blur transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    {{ __('Cetak') }}
                </button>
            </div>
        </div>

        <!-- Profile Header -->
        <div class="flex flex-col md:flex-row items-center md:items-end gap-7 md:gap-9">
            <div class="portfolio-gold-ring rounded-full shrink-0">
                <div class="w-36 h-36 sm:w-44 sm:h-44 rounded-full overflow-hidden bg-stone-900 border-4 border-[#24060d]">
                    @if($staff->photo)
                        <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-stone-800 to-stone-900 flex flex-col items-center justify-center text-gold-light/80">
                            <span class="font-display text-4xl sm:text-5xl font-bold tracking-wider">
                                {{ collect(explode(' ', $staff->name))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="text-center md:text-left flex-1">
                <div class="inline-flex items-center gap-2 rounded-full bg-gold/15 border border-gold/40 px-3.5 py-1 text-xs font-semibold uppercase tracking-widest text-gold-light mb-3">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <span>{{ __('Portofolio Resmi Nonoman') }}</span>
                </div>

                <h1 class="font-display text-3xl sm:text-4xl md:text-5xl font-bold text-white tracking-tight leading-tight">
                    {{ $staff->name }}
                </h1>

                @if($staff->getTranslation('position'))
                    <p class="mt-2 text-base sm:text-lg text-stone-200/90 font-medium">
                        {{ $staff->getTranslation('position') }}
                    </p>
                @endif

                <div class="mt-4 flex flex-wrap justify-center md:justify-start gap-2.5 text-xs font-medium">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/15 px-3.5 py-1.5 text-stone-100">
                        <span class="w-2 h-2 rounded-full bg-gold-light"></span>
                        {{ __('Angkatan') }}: {{ $angkatan }}
                    </span>
                    @if($staff->class_name)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/15 px-3.5 py-1.5 text-stone-100">
                            {{ __('Kelas') }}: {{ $staff->class_name }}
                        </span>
                    @endif
                    @if($staff->division)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/15 px-3.5 py-1.5 text-stone-100">
                            {{ $staff->division->getTranslation('name') }}
                        </span>
                    @endif
                    @if($staff->school)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/15 px-3.5 py-1.5 text-stone-100">
                            {{ $staff->school }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Portfolio Body -->
<section class="bg-ivory dark:bg-obsidian pb-16 transition-colors duration-300">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20 space-y-8">
        <!-- 4 Highlight Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <div class="portfolio-card bg-white dark:bg-[#1a1116] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-stone-500 dark:text-stone-400">{{ __('Angkatan') }}</span>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 dark:bg-amber-950/50 text-amber-700 dark:text-gold-light flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </span>
                </div>
                <p class="font-display text-3xl font-bold text-stone-900 dark:text-white">{{ $angkatan }}</p>
                <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">{{ __('Anggota Aktif Sanggar') }}</p>
            </div>

            <div class="portfolio-card bg-white dark:bg-[#1a1116] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-stone-500 dark:text-stone-400">{{ __('Jumlah Kehadiran') }}</span>
                    <span class="w-9 h-9 rounded-xl bg-rose-50 dark:bg-rose-950/50 text-upi-red dark:text-gold-light flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </span>
                </div>
                <p class="font-display text-3xl font-bold text-upi-red dark:text-gold-light">{{ $attendanceCount }} {{ __('Kali Hadir') }}</p>
                <div class="mt-2.5">
                    <div class="flex items-center justify-between text-[11px] text-stone-500 dark:text-stone-400 mb-1">
                        <span>{{ __('Tingkat Kehadiran') }}</span>
                        <span class="font-bold text-stone-700 dark:text-stone-200">{{ $attendanceRate }}%</span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-stone-200 dark:bg-stone-800 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-upi-red to-amber-500" style="width: {{ $attendanceRate }}%"></div>
                    </div>
                </div>
            </div>

            <div class="portfolio-card bg-white dark:bg-[#1a1116] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-stone-500 dark:text-stone-400">{{ __('Prestasi yang Pernah Diraih') }}</span>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 21h8m-4-4v4m-4.5-9.5L5 5h14l-2.5 6.5a4.5 4.5 0 01-9 0z"></path></svg>
                    </span>
                </div>
                <p class="font-display text-3xl font-bold text-stone-900 dark:text-white">{{ $staff->achievements->count() }}</p>
                <p class="mt-1 text-xs text-stone-500 dark:text-stone-400">{{ __('Penghargaan & Sertifikat') }}</p>
            </div>

            <div class="portfolio-card bg-white dark:bg-[#1a1116] rounded-2xl p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-stone-500 dark:text-stone-400">{{ __('Kelas Pembinaan') }}</span>
                    <span class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-950/50 text-blue-700 dark:text-blue-300 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                    </span>
                </div>
                <p class="font-display text-xl font-bold text-stone-900 dark:text-white truncate">{{ $staff->class_name ?: __('Sanggar Tari') }}</p>
                <p class="mt-1 text-xs text-stone-500 dark:text-stone-400 truncate">{{ $staff->school ?: __('Dewa Motekar') }}</p>
            </div>
        </div>

        <!-- 2-Column Showcase -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Etalase Prestasi -->
            <div class="lg:col-span-7 portfolio-card bg-white dark:bg-[#1a1116] rounded-3xl p-6 sm:p-8">
                <div class="flex items-center justify-between gap-4 mb-2">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-upi-red dark:text-gold-light">{{ __('Highlight Karya & Juara') }}</span>
                        <h2 class="font-display text-2xl font-bold text-stone-900 dark:text-white mt-0.5">{{ __('Prestasi yang Pernah Diraih') }}</h2>
                    </div>
                </div>
                <div class="portfolio-gold-divider mb-6"></div>

                @if($staff->achievements->count() > 0)
                    <div class="space-y-4">
                        @foreach($staff->achievements as $achievement)
                            <div class="flex flex-col sm:flex-row gap-4 p-4 rounded-2xl bg-ivory/70 dark:bg-white/5 border border-gold/20 hover:border-gold/50 transition">
                                @if($achievement->image)
                                    <img src="{{ Storage::url($achievement->image) }}" alt="{{ $achievement->getTranslation('title') }}" loading="lazy" class="w-full sm:w-24 h-40 sm:h-24 rounded-xl object-cover shrink-0 shadow-sm">
                                @else
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-gradient-to-br from-amber-100 to-amber-200 dark:from-amber-900/50 dark:to-amber-800/40 text-amber-800 dark:text-gold-light flex items-center justify-center shrink-0">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M8 21h8m-4-4v4m-4.5-9.5L5 5h14l-2.5 6.5a4.5 4.5 0 01-9 0z"></path></svg>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 dark:bg-amber-900/60 dark:text-amber-200">
                                            {{ $achievement->year }}
                                        </span>
                                        @if($achievement->getTranslation('organizer'))
                                            <span class="text-xs font-medium text-stone-500 dark:text-stone-400">
                                                {{ $achievement->getTranslation('organizer') }}
                                            </span>
                                        @endif
                                    </div>
                                    <h3 class="text-lg font-bold text-stone-900 dark:text-white">{{ $achievement->getTranslation('title') }}</h3>
                                    @if($achievement->getTranslation('description'))
                                        <div class="mt-1 text-sm text-stone-600 dark:text-stone-300 line-clamp-3">
                                            {!! str($achievement->getTranslation('description'))->sanitizeHtml() !!}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-gold/30 bg-ivory/60 dark:bg-white/5 p-8 text-center">
                        <div class="w-12 h-12 mx-auto rounded-full bg-amber-100 dark:bg-amber-900/40 text-amber-700 dark:text-gold-light flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        </div>
                        <h3 class="text-base font-bold text-stone-800 dark:text-white">{{ __('Belum ada prestasi tercatat.') }}</h3>
                        <p class="mt-1 text-xs sm:text-sm text-stone-500 dark:text-stone-400 max-w-md mx-auto">
                            {{ __('Terus berlatih dengan semangat — setiap langkah latihan di sanggar adalah persiapan menuju panggung prestasi.') }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Jejak Kehadiran Latihan -->
            <div class="lg:col-span-5 portfolio-card bg-white dark:bg-[#1a1116] rounded-3xl p-6 sm:p-8">
                <div class="mb-2">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-upi-red dark:text-gold-light">{{ __('Catatan Latihan') }}</span>
                    <h2 class="font-display text-2xl font-bold text-stone-900 dark:text-white mt-0.5">{{ __('Riwayat Kehadiran') }}</h2>
                </div>
                <div class="portfolio-gold-divider mb-6"></div>

                @if($recentAttendances->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentAttendances as $detail)
                            @php
                                $session = $detail->attendance;
                                $isPresent = $detail->status === 'Hadir';
                                $coachName = $session?->coach?->name ?? $session?->user?->name;
                            @endphp
                            <div class="flex items-center justify-between gap-3 rounded-2xl border border-stone-100 dark:border-white/10 bg-stone-50/80 dark:bg-white/5 px-4 py-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-stone-900 dark:text-white">
                                        {{ $session?->date ? \Illuminate\Support\Carbon::parse($session->date)->locale(app()->getLocale())->translatedFormat('d F Y') : '-' }}
                                    </p>
                                    <p class="text-xs text-stone-500 dark:text-stone-400 truncate">
                                        {{ $session?->class_name ?: ($staff->class_name ?: __('Latihan Sanggar')) }}
                                        @if($coachName)
                                            · {{ $coachName }}
                                        @endif
                                    </p>
                                </div>
                                <span class="shrink-0 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $isPresent ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-200' : 'bg-stone-200 text-stone-700 dark:bg-stone-700 dark:text-stone-300' }}">
                                    {{ $isPresent ? __('Hadir') : __('Tidak Hadir') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-stone-500 dark:text-stone-400">{{ __('Belum ada catatan sesi latihan.') }}</p>
                @endif
            </div>
        </div>

        <!-- Official Verification Footer Strip -->
        <div class="portfolio-card bg-white dark:bg-[#1a1116] rounded-2xl px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-stone-500 dark:text-stone-400">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <span>{{ __('Portofolio Digital Resmi · Sanggar Seni & Budaya Dewa Motekar') }}</span>
            </div>
            <span class="font-medium text-stone-700 dark:text-stone-300">{{ $staff->name }} · {{ $angkatan }}</span>
        </div>
    </div>
</section>
@endsection
