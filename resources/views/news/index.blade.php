@extends('layouts.app')

@section('title', 'Notícias - ETEC Zona Leste')

@section('content')
    <!-- Hero Section -->
    <section class="py-16 bg-gradient-to-br from-primary-50 to-secondary-50">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Notícias e Eventos</h1>
            <p class="text-lg text-gray-600 max-w-3xl">Fique atualizado com as últimas novidades da ETEC Zona Leste</p>
        </div>
    </section>

    <!-- News Grid -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            @if($news->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    @foreach($news as $item)
                        <x-news-card :news="$item" />
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center mt-12">
                    {{ $news->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <p class="text-lg text-gray-600">Nenhuma notícia disponível no momento.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Receba as Últimas Notícias</h2>
                <p class="text-gray-600 mb-8">Inscreva-se em nossa newsletter para receber atualizações sobre cursos, eventos e oportunidades</p>

                <form class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="email"
                        placeholder="Seu email"
                        class="flex-1 px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500"
                        required
                    >
                    <button
                        type="submit"
                        class="px-6 py-3 rounded-lg bg-primary-500 hover:bg-primary-600 text-white font-semibold transition"
                    >
                        Inscrever
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
