@props(['news'])

<article class="bg-white rounded-lg shadow-md hover:shadow-lg transition overflow-hidden">
    <div class="w-full h-48 bg-gradient-to-br from-secondary-100 to-accent-100 flex items-center justify-center">
        <span class="text-secondary-500 text-4xl">📰</span>
    </div>

    <div class="p-6">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs text-gray-500">
                {{ $news->published_at?->format('d/m/Y') ?? 'Data não definida' }}
            </span>
            @if($news->author)
                <span class="text-xs text-gray-500">Por {{ $news->author }}</span>
            @endif
        </div>

        <h3 class="font-bold text-lg text-gray-900 mb-2">{{ $news->title }}</h3>

        <p class="text-gray-600 text-sm mb-4">{{ $news->excerpt ?? Str::limit($news->content, 100) }}</p>

        <a href="{{ route('news.show', $news) }}" class="inline-block text-primary-500 hover:text-primary-600 font-semibold text-sm">
            Leia Mais →
        </a>
    </div>
</article>
