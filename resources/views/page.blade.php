@extends('layouts.frontend')

@section('title', $title)

@section('content')
<div class="bg-white dark:bg-gray-900 py-16 transition-colors duration-300 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Left: Image (like the building in reference) -->
            <div class="lg:col-span-5 relative">
                <!-- Decorative Top Waves (SVG Pattern) -->
                <div class="absolute -top-6 left-0 w-full h-12 z-10 opacity-20 pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\'100%25\' height=\'100%25\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M0 20 Q 25 0 50 20 T 100 20\' fill=\'none\' stroke=\'%23000\' stroke-width=\'2\'/%3E%3C/svg%3E'); background-repeat: repeat-x;"></div>
                
                @if(isset($image) && $image)
                    @php
                        $imageUrl = str_starts_with($image, 'http://') || str_starts_with($image, 'https://')
                            ? $image
                            : Storage::url($image);
                    @endphp
                    <img src="{{ $imageUrl }}" alt="{{ $title }}" class="w-full h-auto object-cover rounded-t-[5rem] rounded-b-lg shadow-lg relative z-0">
                @else
                    <!-- Default Image for Visi Misi / Pages without explicit images -->
                    <img src="https://images.unsplash.com/photo-1604928141064-207cea6f5822?q=80&w=2070&auto=format&fit=crop" alt="{{ $title }}" class="w-full h-[600px] object-cover rounded-t-[5rem] rounded-b-lg shadow-lg relative z-0">
                @endif
            </div>

            <!-- Right: Content -->
            <div class="lg:col-span-7 prose prose-lg prose-red dark:prose-invert text-gray-800 dark:text-gray-200">
                <h1 class="font-display text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-6">{{ $title }}</h1>
                {!! str_replace(['<h3>', '<li>'], ['<h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-8 mb-4">', '<li class="mb-4 flex items-start">'], (string) str($content ?? '')->sanitizeHtml()) !!}
            </div>

        </div>
    </div>
</div>
@endsection
