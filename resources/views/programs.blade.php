@extends("layouts.frontend")

@section('title', __('Program dan Agenda'))

@section('content')
<!-- Header Program -->
<div class="bg-gray-900 dark:bg-black py-12 md:py-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight uppercase mb-3">{{ __('Program & Agenda') }}</h1>
        <p class="text-base md:text-lg text-gray-400 max-w-2xl mx-auto">{{ __('Informasi program dan kegiatan yang ada di Dewa Motekar.') }}</p>
    </div>
</div>

<div class="bg-gray-50 dark:bg-gray-900 py-12 min-h-screen transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(! empty($search))
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-white dark:bg-gray-800 px-5 py-3.5 border border-gray-100 dark:border-gray-700 shadow-sm">
            <p class="text-sm text-gray-600 dark:text-gray-300">
                {{ __('Hasil pencarian untuk') }}: <span class="font-semibold text-gray-900 dark:text-white">&ldquo;{{ $search }}&rdquo;</span>
            </p>
            <a href="{{ route('programs.index') }}" class="text-xs font-semibold text-upi-red dark:text-gold-light hover:underline">
                {{ __('Reset pencarian') }}
            </a>
        </div>
        @endif

        @if($programs->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($programs as $program)
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col group">
                <div class="h-56 relative overflow-hidden bg-gray-100 dark:bg-gray-700">
                    @if($program->image)
                        <img src="{{ Storage::url($program->image) }}" alt="{{ $program->getTranslation('title') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-200 dark:bg-gray-700">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                    @endif
                </div>

                <div class="p-6 flex flex-col flex-grow">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">{{ $program->getTranslation('title') }}</h3>
                    <div class="prose prose-sm dark:prose-invert text-gray-600 dark:text-gray-400 line-clamp-4">
                        {!! str($program->getTranslation('description') ?? '')->sanitizeHtml() !!}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('Belum ada program') }}</h3>
            <p class="text-gray-500 dark:text-gray-400">{{ __('Data program belum ditambahkan.') }}</p>
        </div>
        @endif
        
    </div>
</div>
@endsection
