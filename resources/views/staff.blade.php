@extends("layouts.frontend")

@section('title', $pageHeading ?? __('Data Nonoman'))

@section('content')
<!-- Header Nonoman -->
<div class="bg-gray-900 dark:bg-black py-12 md:py-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight uppercase mb-3">{{ $pageHeading ?? __('Data Nonoman') }}</h1>
        <p class="text-base md:text-lg text-gray-400 max-w-2xl mx-auto">{{ __('Tim di balik Dewa Motekar.') }}</p>
    </div>
</div>

<div class="bg-gray-50 dark:bg-gray-900 py-12 min-h-screen transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('staff.index') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition {{ !$category ? 'bg-upi-red text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:border-upi-red' }}">
                    {{ __('Semua') }}
                </a>
                <a href="{{ route('staff.sanggar') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition {{ $category === 'sanggar' ? 'bg-upi-red text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:border-upi-red' }}">
                    {{ __('Sanggar') }}
                </a>
                <a href="{{ route('staff.pelatih') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition {{ $category === 'pelatih' ? 'bg-upi-red text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:border-upi-red' }}">
                    {{ __('Pelatih') }}
                </a>
                <a href="{{ route('staff.manajemen') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition {{ $category === 'manajemen' ? 'bg-upi-red text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:border-upi-red' }}">
                    {{ __('Manajemen') }}
                </a>
                <a href="{{ route('staff.karyawan') }}"
                   class="px-4 py-2 rounded-full text-sm font-semibold transition {{ $category === 'karyawan' ? 'bg-upi-red text-white shadow-sm' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:border-upi-red' }}">
                    {{ __('Karyawan') }}
                </a>
            </div>

            <form method="GET" action="{{ url()->current() }}" class="w-full md:w-72">
                <input
                    type="search"
                    name="q"
                    value="{{ $search ?? '' }}"
                    placeholder="{{ __('Cari nama atau kelas...') }}"
                    class="w-full rounded-full border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-4 py-2 text-sm text-gray-900 dark:text-white focus:border-upi-red focus:outline-none"
                >
            </form>
        </div>

        @if($staffs->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($staffs as $staff)
            @php
                $badgeCategory = $staff->category ?? $staff->role_type ?? 'sanggar';
                $isNonoman = $badgeCategory === 'sanggar';
            @endphp
            @if($isNonoman)
                <a href="{{ route('staff.show', $staff) }}" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col items-center p-6 text-center group">
            @else
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col items-center p-6 text-center group">
            @endif
                <div class="w-32 h-32 rounded-full overflow-hidden mb-4 border-4 border-gray-100 dark:border-gray-700 group-hover:border-upi-red transition duration-300">
                    @if($staff->photo)
                        <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" loading="lazy" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center text-gray-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                    @endif
                </div>

                <h3 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-upi-red transition-colors">{{ $staff->name }}</h3>
                @if($staff->getTranslation('position'))
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $staff->getTranslation('position') }}</p>
                @endif
                <span class="mt-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    {{ $badgeCategory == 'sanggar' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' : '' }}
                    {{ $badgeCategory == 'pelatih' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' : '' }}
                    {{ $badgeCategory == 'manajemen' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : '' }}
                    {{ $badgeCategory == 'karyawan' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' : '' }}
                ">
                    {{ __(ucfirst($badgeCategory)) }}
                </span>
                @if($isNonoman)
                    <span class="mt-2 text-xs font-semibold text-upi-red dark:text-gold-light opacity-0 group-hover:opacity-100 transition-opacity">{{ __('Lihat Detail') }} &rarr;</span>
                @endif
            @if($isNonoman)
                </a>
            @else
                </div>
            @endif
            @endforeach
        </div>

        @if($staffs->hasPages())
        <div class="mt-10">
            {{ $staffs->links() }}
        </div>
        @endif
        @else
        <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('Belum ada data') }}</h3>
            <p class="text-gray-500 dark:text-gray-400">{{ __('Data staff / nonoman belum ditambahkan.') }}</p>
        </div>
        @endif

    </div>
</div>
@endsection
