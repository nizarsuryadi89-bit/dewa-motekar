@extends('layouts.frontend')

@section('title', $staff->name.' - '.__('Data Nonoman'))

@section('content')
<div class="bg-gray-900 dark:bg-black py-10 md:py-14 transition-colors duration-300">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('staff.sanggar') }}" class="inline-flex items-center gap-2 text-sm text-gray-300 hover:text-gold-light transition mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            {{ __('Kembali ke Data Nonoman') }}
        </a>
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
            <div class="w-32 h-32 sm:w-36 sm:h-36 rounded-full overflow-hidden border-4 border-gold/40 bg-gray-800 shrink-0 shadow-xl">
                @if($staff->photo)
                    <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gray-700 flex items-center justify-center text-gray-400">
                        <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                @endif
            </div>

            <div class="text-center sm:text-left">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-900/60 text-blue-200 mb-3">
                    {{ __('Sanggar') }}
                </span>
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight">{{ $staff->name }}</h1>
                @if($staff->getTranslation('position'))
                    <p class="mt-2 text-base text-gray-300">{{ $staff->getTranslation('position') }}</p>
                @endif
                <div class="mt-3 flex flex-wrap justify-center sm:justify-start gap-3 text-xs text-gray-300">
                    @if($staff->class_name)
                        <span class="px-3 py-1 rounded-full bg-white/10">{{ __('Kelas') }}: {{ $staff->class_name }}</span>
                    @endif
                    @if($staff->division)
                        <span class="px-3 py-1 rounded-full bg-white/10">{{ $staff->division->getTranslation('name') }}</span>
                    @endif
                    @if($staff->school)
                        <span class="px-3 py-1 rounded-full bg-white/10">{{ $staff->school }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-gray-50 dark:bg-gray-900 py-12 min-h-[60vh] transition-colors duration-300">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Ringkasan Profil Nonoman -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Angkatan') }}</p>
                <p class="mt-2 text-2xl font-extrabold text-gray-900 dark:text-white">{{ $angkatan }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Jumlah Kehadiran') }}</p>
                <p class="mt-2 text-2xl font-extrabold text-upi-red dark:text-gold-light">{{ $attendanceCount }} {{ __('Kali Hadir') }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Prestasi yang Pernah Diraih') }}</p>
                <p class="mt-2 text-2xl font-extrabold text-gray-900 dark:text-white">{{ $staff->achievements->count() }}</p>
            </div>
        </div>

        <!-- Daftar Prestasi -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">{{ __('Prestasi yang Pernah Diraih') }}</h2>

            @if($staff->achievements->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($staff->achievements as $achievement)
                        <div class="flex gap-4 p-4 rounded-xl bg-gray-50 dark:bg-gray-900/60 border border-gray-100 dark:border-gray-700">
                            @if($achievement->image)
                                <img src="{{ Storage::url($achievement->image) }}" alt="{{ $achievement->getTranslation('title') }}" loading="lazy" class="w-20 h-20 rounded-xl object-cover shrink-0">
                            @else
                                <div class="w-20 h-20 rounded-xl bg-upi-red/10 text-upi-red flex items-center justify-center shrink-0">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 21h8m-4-4v4m-4.5-9.5L5 5h14l-2.5 6.5a4.5 4.5 0 01-9 0z"></path></svg>
                                </div>
                            @endif
                            <div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200">
                                    {{ $achievement->year }}
                                </span>
                                <h3 class="mt-1.5 text-base font-bold text-gray-900 dark:text-white">{{ $achievement->getTranslation('title') }}</h3>
                                @if($achievement->getTranslation('organizer'))
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $achievement->getTranslation('organizer') }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Belum ada prestasi tercatat.') }}</p>
            @endif
        </div>
    </div>
</div>
@endsection
