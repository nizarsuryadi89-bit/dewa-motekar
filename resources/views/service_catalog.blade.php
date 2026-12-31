@extends('layouts.frontend')

@section('title', $title)

@section('content')
<div class="bg-gray-900 dark:bg-black py-12 md:py-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight uppercase mb-3">{{ $title }}</h1>
        <p class="text-base md:text-lg text-gray-300 max-w-2xl mx-auto">{{ __('Pilihan paket dan katalog layanan resmi Sanggar Dewa Motekar.') }}</p>
    </div>
</div>

<div class="bg-gray-50 dark:bg-gray-900 py-12 min-h-screen transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Ringkasan Layanan -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5">
                @php
                    $imageUrl = str_starts_with((string) $image, 'http://') || str_starts_with((string) $image, 'https://')
                        ? $image
                        : Storage::url($image);
                @endphp
                <img src="{{ $imageUrl }}" alt="{{ $title }}" class="w-full h-64 sm:h-72 object-cover rounded-2xl shadow-md">
            </div>
            <div class="lg:col-span-7 prose prose-red dark:prose-invert max-w-none text-gray-700 dark:text-gray-200">
                {!! str($content ?? '')->sanitizeHtml() !!}
            </div>
        </div>

        <!-- Katalog Paket Layanan -->
        @if($items->count() > 0)
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">{{ __('Katalog Paket') }} {{ $title }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($items as $item)
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col">
                            <div class="h-56 relative overflow-hidden bg-gray-100 dark:bg-gray-700">
                                @if($item->image)
                                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->getTranslation('name') }}" loading="lazy" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $item->is_available ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                        {{ $item->is_available ? __('Tersedia') : __('Tidak Tersedia') }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 flex flex-col flex-grow">
                                <div class="flex items-start justify-between gap-3 mb-2">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $item->getTranslation('name') }}</h3>
                                    @if($item->price)
                                        <span class="text-sm font-extrabold text-upi-red dark:text-gold-light whitespace-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                                @if($item->getTranslation('description'))
                                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-6 flex-grow">{{ $item->getTranslation('description') }}</p>
                                @else
                                    <div class="flex-grow"></div>
                                @endif

                                @php
                                    $waNumber = preg_replace('/[^0-9]/', '', $setting?->whatsapp_number ?? '6281224632720');
                                    if (str_starts_with($waNumber, '0')) {
                                        $waNumber = '62'.substr($waNumber, 1);
                                    }
                                    $waText = "Halo Dewa Motekar, saya tertarik memesan layanan {$title} - {$item->getTranslation('name')}.";
                                    $waLink = "https://wa.me/{$waNumber}?text=".urlencode($waText);
                                @endphp

                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                                   class="site-button w-full px-4 py-2.5 text-sm {{ $item->is_available ? 'site-button--wine' : 'site-button--muted cursor-not-allowed pointer-events-none' }}">
                                    {{ $item->is_available ? __('Pesan via WhatsApp') : __('Tidak Tersedia') }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
