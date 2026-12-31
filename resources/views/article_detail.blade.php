@extends("layouts.frontend")

@section('title', $article->getTranslation('title'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-gray-500 dark:text-gray-400 mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="/" class="hover:text-blue-600 dark:hover:text-blue-400 transition">{{ __('messages.home') }}</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <a href="/#berita" class="ml-1 hover:text-blue-600 dark:hover:text-blue-400 transition md:ml-2">{{ __('messages.news') }}</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                    <span class="ml-1 text-gray-400 dark:text-gray-500 md:ml-2 line-clamp-1">{{ $article->getTranslation('title') }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <article class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        @if($article->thumbnail)
        <div class="w-full h-[300px] md:h-[450px] relative">
            <img src="{{ Storage::url($article->thumbnail) }}" alt="{{ $article->getTranslation('title') }}" class="w-full h-full object-cover">
        </div>
        @endif
        
        <div class="p-8 md:p-12">
            <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400 mb-6">
                <span class="font-semibold text-blue-600 dark:text-blue-400">{{ \Carbon\Carbon::parse($article->published_at)->locale(app()->getLocale())->translatedFormat('d F Y') }}</span>
                <span>&bull;</span>
                <span>Dewa Motekar</span>
            </div>
            
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-8 leading-tight">{{ $article->getTranslation('title') }}</h1>
            
            <div class="prose prose-lg prose-blue dark:prose-invert max-w-none">
                {!! str($article->getTranslation('content') ?? '')->sanitizeHtml() !!}
            </div>
        </div>
    </article>
</div>
@endsection
