@extends("layouts.frontend")

@section('title', __('Profil Dewa Motekar'))

@section('content')
<!-- Header Profil -->
<div class="bg-gray-900 dark:bg-black pt-24 pb-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight uppercase mb-4">{{ __('messages.company_profile') }}</h1>
        <p class="text-lg text-gray-400 max-w-2xl mx-auto">{{ __('messages.profile_desc') }}</p>
    </div>
</div>

<div class="bg-white dark:bg-gray-900 py-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Bagian Kiri: Sejarah / Tentang Kami -->
            <div class="lg:col-span-2 space-y-12">
                <!-- Sejarah -->
                <section>
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/50 rounded-full flex items-center justify-center text-blue-600 dark:text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white uppercase">{{ __('messages.our_history') }}</h2>
                    </div>
                    <div class="prose prose-blue dark:prose-invert max-w-none text-gray-600 dark:text-gray-300">
                        @if($setting?->getTranslation('about_us'))
                            {!! str($setting->getTranslation('about_us'))->sanitizeHtml() !!}
                        @else
                            <p class="italic text-gray-500">{{ __('messages.profile_not_added') }}</p>
                        @endif
                    </div>
                </section>

                <!-- Visi Misi -->
                <section class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Visi -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-2xl p-8 border border-blue-100 dark:border-blue-800/50 relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 text-blue-100 dark:text-blue-900/30 opacity-50">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-blue-900 dark:text-blue-300 mb-4 uppercase flex items-center relative z-10">
                            {{ __('Visi') }}
                        </h3>
                        <div class="text-blue-800 dark:text-blue-200 leading-relaxed relative z-10">
                            @if($setting?->getTranslation('vision'))
                                {!! nl2br(e($setting->getTranslation('vision'))) !!}
                            @else
                                <p class="italic text-blue-400">{{ __('messages.vision_not_set') }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Misi -->
                    <div class="bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl p-8 border border-indigo-100 dark:border-indigo-800/50 relative overflow-hidden">
                        <div class="absolute -right-4 -top-4 text-indigo-100 dark:text-indigo-900/30 opacity-50">
                            <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A120.1 120.1 0 004.399 0 2.99 2.99 0 001.4 3c0 2.219.4 4.393 1.157 6.452.733 1.996 1.772 3.868 3.076 5.549 1.156 1.493 2.502 2.85 4.015 4.041a1.5 1.5 0 001.815 0c1.513-1.19 2.859-2.548 4.015-4.041 1.304-1.681 2.343-3.553 3.076-5.549.758-2.059 1.157-4.233 1.157-6.452a2.99 2.99 0 00-2.999-3A120.1 120.1 0 0011.3 1.046z" clip-rule="evenodd"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-indigo-900 dark:text-indigo-300 mb-4 uppercase flex items-center relative z-10">
                            {{ __('Misi') }}
                        </h3>
                        <div class="text-indigo-800 dark:text-indigo-200 leading-relaxed relative z-10">
                            @if($setting?->getTranslation('mission'))
                                {!! nl2br(e($setting->getTranslation('mission'))) !!}
                            @else
                                <p class="italic text-indigo-400">{{ __('messages.mission_not_set') }}</p>
                            @endif
                        </div>
                    </div>
                </section>
            </div>

            <!-- Bagian Kanan: Kontak & Sosial Media -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 dark:bg-gray-800 rounded-2xl p-8 border border-gray-100 dark:border-gray-700 sticky top-24 shadow-sm">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 border-b dark:border-gray-700 pb-4 uppercase">{{ __('messages.contact_info') }}</h3>
                    
                    <ul class="space-y-6">
                        <!-- Alamat -->
                        <li class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-200 uppercase tracking-wide">{{ __('messages.physical_address') }}</h4>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 leading-relaxed">{{ $setting?->address ?? __('messages.address_not_set') }}</p>
                            </div>
                        </li>

                        <!-- Email -->
                        <li class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-200 uppercase tracking-wide">{{ __('messages.official_email') }}</h4>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                                    @if($setting?->email)
                                        <a href="mailto:{{ $setting->email }}" class="text-blue-600 hover:underline">{{ $setting->email }}</a>
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </li>

                        <!-- Telepon / WA -->
                        <li class="flex items-start">
                            <div class="flex-shrink-0 mt-1">
                                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-200 uppercase tracking-wide">{{ __('messages.phone_whatsapp') }}</h4>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                                    @if($setting?->whatsapp_number)
                                        @php
                                            $waDigits = preg_replace('/[^0-9]/', '', $setting->whatsapp_number);
                                            if (str_starts_with($waDigits, '0')) {
                                                $waDigits = '62'.substr($waDigits, 1);
                                            }
                                        @endphp
                                        <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline">{{ $setting->whatsapp_number }}</a>
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </li>
                    </ul>

                    <h3 class="text-sm font-bold text-gray-900 dark:text-white mt-10 mb-4 uppercase tracking-wider">{{ __('messages.official_social_media') }}</h3>
                    <div class="flex space-x-3">
                        @if($setting?->facebook_url)
                        <a href="{{ $setting->facebook_url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 hover:bg-blue-600 hover:text-white transition shadow-sm"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z"/></svg></a>
                        @endif
                        @if($setting?->instagram_url)
                        <a href="{{ $setting->instagram_url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-12 h-12 rounded-xl bg-pink-100 dark:bg-pink-900/50 text-pink-600 dark:text-pink-400 hover:bg-pink-600 hover:text-white transition shadow-sm"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>
                        @endif
                        @if($setting?->youtube_url)
                        <a href="{{ $setting->youtube_url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-12 h-12 rounded-xl bg-red-100 dark:bg-red-900/50 text-red-600 dark:text-red-400 hover:bg-red-600 hover:text-white transition shadow-sm"><svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
