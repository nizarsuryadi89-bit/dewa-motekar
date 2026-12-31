@extends("layouts.frontend")

@section('title', __('Pelayanan'))

@section('content')
<!-- Header Pelayanan -->
<div class="bg-gray-900 dark:bg-black py-12 md:py-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight uppercase mb-3">{{ __('Pelayanan') }}</h1>
        <p class="text-base md:text-lg text-gray-400 max-w-2xl mx-auto">{{ __('Layanan profesional dari Dewa Motekar.') }}</p>
    </div>
</div>

<div class="bg-gray-50 dark:bg-gray-900 py-12 min-h-screen transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($services->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col group">
                <div class="h-56 relative overflow-hidden bg-gray-100 dark:bg-gray-700">
                    @if($service->image)
                        <img src="{{ Storage::url($service->image) }}" alt="{{ $service->getTranslation('name') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-200 dark:bg-gray-700">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                </div>

                <div class="p-6 flex flex-col flex-grow">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $service->getTranslation('name') }}</h3>
                    <div class="prose prose-sm dark:prose-invert text-gray-600 dark:text-gray-400 line-clamp-4 mb-4">
                        {!! str($service->getTranslation('description') ?? '')->sanitizeHtml() !!}
                    </div>
                    
                    <div class="mt-auto">
                        @if($service->price)
                            <div class="text-lg font-bold text-blue-600 dark:text-blue-400 mb-3">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('Belum ada pelayanan') }}</h3>
            <p class="text-gray-500 dark:text-gray-400">{{ __('Data pelayanan belum ditambahkan.') }}</p>
        </div>
        @endif
        
    </div>
</div>
@endsection
