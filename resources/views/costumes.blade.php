@extends("layouts.frontend")

@section('title', __('Penyewaan Kostum'))

@section('content')
<!-- Header Sewa Kostum -->
<div class="bg-gray-900 dark:bg-black py-12 md:py-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight uppercase mb-3">{{ __('messages.costume_rental') ?? 'Sewa Baju & Kostum' }}</h1>
        <p class="text-base md:text-lg text-gray-400 max-w-2xl mx-auto">{{ __('messages.costume_rental_desc') ?? 'Temukan berbagai koleksi kostum tradisional dan modern terbaik untuk keperluan acara Anda.' }}</p>
    </div>
</div>

<div class="bg-gray-50 dark:bg-gray-900 py-12 min-h-screen transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($costumes->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($costumes as $costume)
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col group">
                <!-- Image -->
                <div class="h-64 sm:h-72 relative overflow-hidden bg-gray-100 dark:bg-gray-700">
                    @if($costume->image)
                        <img src="{{ Storage::url($costume->image) }}" alt="{{ $costume->getTranslation('name') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                    
                    <!-- Badges -->
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        @if($costume->is_available && $costume->stock > 0)
                            <span class="bg-green-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">{{ __('messages.available') ?? 'Tersedia' }}</span>
                        @else
                            <span class="bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">{{ __('messages.out_of_stock') ?? 'Habis Dipinjam' }}</span>
                        @endif
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white line-clamp-1">{{ $costume->getTranslation('name') }}</h3>
                        <span class="text-lg font-extrabold text-blue-600 dark:text-blue-400 whitespace-nowrap ml-4">Rp {{ number_format($costume->price, 0, ',', '.') }}<span class="text-xs text-gray-500 dark:text-gray-400 font-normal">/{{ __('hari') }}</span></span>
                    </div>
                    
                    @if($costume->size)
                    <div class="mb-4">
                        <span class="inline-flex items-center text-xs font-semibold px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                            {{ __('Ukuran') }}: {{ $costume->size }}
                        </span>
                    </div>
                    @endif

                    <div class="prose prose-sm prose-blue dark:prose-invert text-gray-600 dark:text-gray-400 line-clamp-3 mb-6 flex-grow">
                        {{ strip_tags($costume->getTranslation('description') ?? '') }}
                    </div>

                    <!-- Action Button -->
                    @php
                        $waNumber = $setting?->whatsapp_number ?? '';
                        $waNumber = preg_replace('/[^0-9]/', '', $waNumber);
                        if (substr($waNumber, 0, 1) == '0') {
                            $waNumber = '62' . substr($waNumber, 1);
                        }
                        $message = __('messages.costume_inquiry', ['costume' => $costume->getTranslation('name')]);
                        $waLink = "https://wa.me/{$waNumber}?text=" . urlencode($message);
                    @endphp

                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" 
                       aria-disabled="{{ ($costume->is_available && $costume->stock > 0) ? 'false' : 'true' }}"
                       class="site-button w-full px-4 py-3 text-sm {{ ($costume->is_available && $costume->stock > 0) ? 'site-button--wine' : 'site-button--muted cursor-not-allowed pointer-events-none' }}">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        {{ ($costume->is_available && $costume->stock > 0) ? __('Sewa via WhatsApp') : __('Sedang Kosong') }}
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ __('Belum ada kostum') }}</h3>
            <p class="text-gray-500 dark:text-gray-400">{{ __('Koleksi kostum saat ini sedang kosong atau belum ditambahkan.') }}</p>
        </div>
        @endif
        
    </div>
</div>
@endsection
