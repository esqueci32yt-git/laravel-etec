@extends('layouts.app')

@section('title', $news->title . ' - ETEC Zona Leste')

@section('content')
    <!-- Breadcrumb -->
    <section class="py-4 bg-gray-50 border-b border-gray-200">
        <div class="container mx-auto px-4">
            <a href="{{ route('news.index') }}" class="text-primary-500 hover:text-primary-600">← Voltar às Notícias</a>
        </div>
    </section>

    <!-- Article Header -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $news->title }}</h1>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-gray-600 text-sm mb-8 pb-8 border-b border-gray-200">
                <div class="flex items-center gap-4 mb-4 sm:mb-0">
                    @if($news->author)
                        <span>Por <strong>{{ $news->author }}</strong></span>
                    @endif
                    @if($news->published_at)
                        <span>{{ $news->published_at->format('d/m/Y') }}</span>
                    @endif
                </div>
            </div>

            <div class="prose prose-lg max-w-none text-gray-700 mb-12">
                {!! nl2br(e($news->content)) !!}
            </div>
        </div>
    </section>

    <!-- Related News -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">Outras Notícias</h2>

            @php
                $relatedNews = \App\Models\News::where('id', '!=', $news->id)
                    ->orderBy('published_at', 'desc')
                    ->limit(3)
                    ->get();
            @endphp

            @if($relatedNews->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedNews as $item)
                        <x-news-card :news="$item" />
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-600">Nenhuma outra notícia disponível.</p>
            @endif
        </div>
    </section>
@endsection
