@extends('layouts.frontend')

@section('content')
    <!-- Hero Slider Section -->
    @if($sliders->count() > 0)
    <div class="w-full mb-10">
        <div class="relative w-full overflow-hidden bg-upi-red">
            <div class="swiper heroSwiper w-full h-[80vh] md:h-screen !static">
                <div class="swiper-wrapper">
                    @foreach($sliders as $slider)
                    <div class="swiper-slide w-full h-full bg-transparent">
                        <div class="w-full h-full relative">
                            <!-- Image Background -->
                            <img src="{{ Storage::url($slider->image) }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $slider->getTranslation('title') }}">
                            <!-- Gradient Overlay (Darker on the left) -->
                            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-black/10 mix-blend-multiply"></div>
                            <div class="absolute inset-0 bg-upi-red/40 mix-blend-overlay"></div>
                            
                            <!-- Content (Left aligned) -->
                            <div class="absolute inset-0 flex items-center">
                                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full z-10">
                                    <div class="w-full md:w-[60%] lg:w-[50%]">
                                        @if($slider->getTranslation('title'))
                                        <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4 leading-tight tracking-tight">{{ $slider->getTranslation('title') }}</h2>
                                        @endif
                                        @if($slider->getTranslation('subtitle'))
                                        <p class="text-base md:text-xl text-gray-100 mb-8 leading-relaxed">{{ $slider->getTranslation('subtitle') }}</p>
                                        @endif
                                        
                                        <div class="flex space-x-4">
                                            <a href="#" class="inline-flex items-center justify-center px-6 py-3 bg-white text-upi-red font-bold rounded shadow-md hover:bg-gray-100 transition duration-300">
                                                {{ __('Lihat Selengkapnya') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Custom Navigation Buttons (Left and Right Edges) -->
                <div class="absolute inset-y-0 left-0 right-0 z-20 flex items-center justify-between px-4 md:px-8 pointer-events-none">
                    <button class="hero-prev w-12 h-12 flex items-center justify-center rounded-full bg-black/20 hover:bg-black/50 text-white transition focus:outline-none pointer-events-auto backdrop-blur-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button class="hero-next w-12 h-12 flex items-center justify-center rounded-full bg-black/20 hover:bg-black/50 text-white transition focus:outline-none pointer-events-auto backdrop-blur-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Pagination -->
            <div class="swiper-pagination md:hidden !bottom-4"></div>
        </div>
    </div>
    @endif

    <!-- Motto Yayasan Section (Floating) -->
    <div class="relative z-30 -mt-16 sm:-mt-24 mb-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Left Box -->
                <div class="bg-[#990000] rounded-2xl flex items-center justify-center p-8 sm:p-12 shadow-xl hover:bg-red-900 transition duration-300 transform hover:-translate-y-1 min-h-[160px] md:min-h-[220px]">
                    <h3 class="text-xl md:text-3xl font-bold text-white text-center uppercase tracking-widest">{{ __("Pelatihan") }}</h3>
                </div>
                
                <!-- Middle Box (Motto) -->
                <div class="bg-[#990000] rounded-2xl flex items-center justify-center p-6 sm:p-10 shadow-xl text-center hover:bg-red-900 transition duration-300 transform hover:-translate-y-1 min-h-[160px] md:min-h-[220px]">
                    <p class="text-white text-sm md:text-lg leading-relaxed font-medium">
                        {{ $setting?->getTranslation('motto') ?: __('Melestarikan kearifan lokal melalui seni dan budaya, serta membangun generasi yang kreatif dan inovatif dalam menjawab tantangan global.') }}
                    </p>
                </div>
                
                <!-- Right Box -->
                <div class="bg-[#990000] rounded-2xl flex items-center justify-center p-8 sm:p-12 shadow-xl hover:bg-red-900 transition duration-300 transform hover:-translate-y-1 min-h-[160px] md:min-h-[220px]">
                    <h3 class="text-xl md:text-3xl font-bold text-white text-center uppercase tracking-widest">{{ __("Pertunjukan") }}</h3>
                </div>
            </div>
        </div>
    </div>
    <!-- Berita Section -->
    @if($articles->count() > 0)
    <section id="berita" class="relative bg-[#8c0000] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <div class="swiper beritaSwiper">
                <div class="swiper-wrapper">
                    @foreach($articles as $article)
                    <div class="swiper-slide bg-transparent">
                        <div class="flex flex-col-reverse md:flex-row items-center md:items-stretch justify-between gap-8 md:gap-16">
                            <!-- Left: Content -->
                            <div class="w-full md:w-1/2 flex flex-col justify-center">
                                <h4 class="text-yellow-400 text-xl font-bold mb-4 md:mb-6">{{ __('messages.latest_news') ?? 'Berita Terbaru' }}</h4>
                                <h2 class="text-3xl md:text-5xl font-bold text-white mb-4 md:mb-6 leading-tight">{{ $article->getTranslation('title') }}</h2>
                                
                                @if($article->getTranslation('content'))
                                <div class="text-white text-base md:text-lg mb-8 line-clamp-3 leading-relaxed">
                                    {!! strip_tags($article->getTranslation('content')) !!}
                                </div>
                                @endif
                                
                                <div>
                                    <a href="{{ route('article.show', $article->slug) }}" class="inline-block bg-[#aa0000] hover:bg-red-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-300">
                                        {{ __('Selengkapnya') }}
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Right: Image -->
                            <div class="w-full md:w-1/2">
                                <div class="w-full aspect-[4/3] rounded-[2rem] overflow-hidden shadow-2xl bg-gray-200 relative">
                                    @if($article->thumbnail)
                                        <img src="{{ Storage::url($article->thumbnail) }}" class="w-full h-full object-cover" alt="{{ $article->getTranslation('title') }}">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-500 font-medium bg-gray-100">
                                            {{ __('messages.no_image') ?? 'Tidak Ada Gambar' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="swiper-pagination-berita text-center mt-12 flex justify-center space-x-2"></div>
            </div>
        </div>
    </section>
    @endif




    <!-- Agenda & Pengumuman Section -->
    <section id="acara" class="py-16 md:py-24 bg-white transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-24">
                
                <!-- Agenda UPI -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <h2 class="text-2xl font-bold text-gray-900">{{ __('messages.event_agenda') ?? 'Agenda UPI' }}</h2>
                    </div>
                    
                    <div class="space-y-4 mb-8 min-h-[60px]">
                        @if(isset($events) && $events->count() > 0)
                            @foreach($events->take(3) as $event)
                            <div class="border-b border-gray-100 pb-3">
                                <p class="text-sm text-upi-red font-semibold">{{ \Carbon\Carbon::parse($event->event_date)->locale(app()->getLocale())->translatedFormat('d F Y') }}</p>
                                <a href="#" class="text-gray-800 font-medium hover:text-upi-red transition">{{ $event->getTranslation('name') }}</a>
                            </div>
                            @endforeach
                        @endif
                    </div>
                    
                    <a href="#" class="inline-block bg-[#990000] hover:bg-red-800 text-white font-bold py-2.5 px-6 rounded-lg text-sm transition duration-300 shadow-md">{{ __('Lihat Semua Agenda') }}</a>
                </div>

                <!-- Pengumuman & Jadwal Latihan -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                        <h2 class="text-2xl font-bold text-gray-900">{{ __('Pengumuman & Jadwal Latihan') }}</h2>
                    </div>
                    
                    <div class="w-full h-[2px] bg-[#990000] mb-8"></div>
                    
                    <div class="space-y-6 mb-8 min-h-[60px]">
                        @if($setting?->getTranslation('announcement'))
                            <div class="p-4 bg-red-50 border-l-4 border-upi-red rounded-r-lg">
                                <p class="text-gray-700 text-sm font-medium">{{ $setting->getTranslation('announcement') }}</p>
                            </div>
                        @endif

                        @if(isset($schedules) && $schedules->count() > 0)
                            <div class="overflow-x-auto rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                                <table class="min-w-full bg-white dark:bg-gray-800 text-left border-collapse text-xs lg:text-sm">
                                    <thead class="bg-upi-red text-white">
                                        <tr>
                                            <th class="py-3 px-4 font-semibold uppercase tracking-wider">{{ __('messages.day') }}</th>
                                            <th class="py-3 px-4 font-semibold uppercase tracking-wider">{{ __('messages.time') }}</th>
                                            <th class="py-3 px-4 font-semibold uppercase tracking-wider">{{ __('messages.activity') }}</th>
                                            <th class="py-3 px-4 font-semibold uppercase tracking-wider">{{ __('messages.location') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-gray-700 dark:text-gray-300">
                                        @foreach($schedules as $schedule)
                                        <tr class="hover:bg-red-50 dark:hover:bg-gray-700 transition">
                                            <td class="py-3 px-4 font-bold text-gray-900 dark:text-white whitespace-nowrap">{{ __($schedule->day) }}</td>
                                            <td class="py-3 px-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $schedule->getTranslation('activity') }}</td>
                                            <td class="py-3 px-4 text-gray-500 dark:text-gray-400">{{ $schedule->getTranslation('location') ?: '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Prestasi Section -->
    @if(isset($achievements) && $achievements->count() > 0)
    <section id="prestasi" class="py-16 bg-red-50 dark:bg-gray-800 border-t border-b border-red-100 dark:border-gray-700 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 dark:text-white uppercase">{{ __('messages.achievement_award') }}</h2>
                <p class="mt-4 max-w-2xl text-lg text-gray-600 dark:text-gray-400 mx-auto">{{ __('messages.achievement_desc') }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($achievements as $achievement)
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-md overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl transition duration-300 group flex flex-col">
                    <div class="h-48 bg-gray-200 relative overflow-hidden shrink-0">
                        @if($achievement->image)
                            <img src="{{ Storage::url($achievement->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="{{ $achievement->getTranslation('title') }}">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-yellow-500 bg-yellow-50">
                                <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                                <span class="text-xs font-semibold text-yellow-600 uppercase tracking-widest">{{ __('messages.award') }}</span>
                            </div>
                        @endif
                        <div class="absolute top-4 right-4 bg-yellow-400 text-yellow-900 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                            {{ $achievement->year }}
                        </div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 leading-snug">{{ $achievement->getTranslation('title') }}</h3>
                        @if($achievement->getTranslation('organizer'))
                        <div class="text-sm font-semibold text-upi-red dark:text-red-400 mb-3">{{ $achievement->getTranslation('organizer') }}</div>
                        @endif
                        @if($achievement->getTranslation('description'))
                        <div class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3 prose-sm flex-1">{!! strip_tags($achievement->getTranslation('description')) !!}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Galeri Section (Horizontal Banner Style) -->
    @if($galleries->count() > 0)
    <section id="galeri" class="py-12 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-4 md:gap-6">
                @foreach($galleries as $gallery)
                <div class="group relative flex flex-col items-center">
                    <!-- Rectangular box with red border like in screenshot -->
                    <div class="w-32 h-16 md:w-40 md:h-20 bg-white border border-red-500 hover:border-red-700 transition-colors duration-300 flex items-center justify-center p-2 cursor-pointer shadow-sm">
                        @if($gallery->type == 'photo' && $gallery->image)
                            <img src="{{ Storage::url($gallery->image) }}" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300" alt="{{ $gallery->getTranslation('title') }}">
                        @elseif($gallery->type == 'video' && $gallery->youtube_url)
                            @php
                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $gallery->youtube_url, $match);
                                $youtubeId = $match[1] ?? null;
                            @endphp
                            @if($youtubeId)
                                <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $gallery->getTranslation('title') }}">
                            @endif
                        @endif
                    </div>
                    
                    <!-- Tooltip -->
                    <div class="absolute -bottom-10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none z-20 flex justify-center w-full min-w-[120px]">
                        <div class="bg-gray-900 dark:bg-black text-white text-xs px-3 py-1.5 rounded shadow-lg text-center truncate max-w-[150px]">
                            {{ $gallery->getTranslation('title') }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swiper = new Swiper('.heroSwiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.hero-next',
                prevEl: '.hero-prev',
            },
        });

        const beritaSwiper = new Swiper('.beritaSwiper', {
            loop: true,
            autoplay: {
                delay: 6000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination-berita',
                clickable: true,
                bulletClass: 'swiper-bullet-berita',
                bulletActiveClass: 'swiper-bullet-berita-active',
                renderBullet: function (index, className) {
                    return '<span class="' + className + ' inline-block w-3 h-3 rounded-full bg-red-900 mx-1 cursor-pointer transition-all duration-300"></span>';
                }
            },
        });
        
        // Add specific style for the active bullet
        const style = document.createElement('style');
        style.innerHTML = `
            .swiper-bullet-berita-active {
                background-color: #3b82f6 !important; /* Blue active dot like in reference */
                transform: scale(1.2);
            }
        `;
        document.head.appendChild(style);
    });
</script>
@endpush
