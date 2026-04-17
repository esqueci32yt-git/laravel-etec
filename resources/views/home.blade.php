@extends('layouts.app')

@section('title', 'Home - ETEC Zona Leste')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-[600px] flex items-center justify-center overflow-hidden bg-gradient-to-br from-primary-50 via-white to-secondary-50">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-accent-200 rounded-full blur-3xl opacity-20"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-primary-200 rounded-full blur-3xl opacity-20"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10 py-20">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <div class="space-y-2">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                            Forme seu <span class="text-primary-500">futuro</span> na ETEC Zona Leste
                        </h1>
                        <p class="text-lg text-gray-600">
                            Educação técnica de excelência para profissionais qualificados e preparados para o mercado de trabalho.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('courses.index') }}" class="inline-block px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition font-semibold">
                            Conheça os Cursos →
                        </a>
                        <a href="{{ route('contact') }}" class="inline-block px-6 py-3 border-2 border-primary-500 text-primary-500 rounded-lg hover:bg-primary-50 transition font-semibold">
                            Fale Conosco
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="flex gap-8 pt-8">
                        <div>
                            <p class="text-2xl font-bold text-primary-500">6+</p>
                            <p class="text-sm text-gray-600">Cursos Disponíveis</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-secondary-500">2000+</p>
                            <p class="text-sm text-gray-600">Alunos Formados</p>
                        </div>
                    </div>
                </div>

                <div class="hidden md:flex justify-center">
                    <div class="w-full max-w-md h-96 bg-gradient-to-br from-primary-100 to-secondary-100 rounded-lg flex items-center justify-center">
                        <span class="text-6xl">🎓</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Courses -->
    @if($featuredCourses->count() > 0)
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Cursos em Destaque</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">Conheça alguns de nossos cursos técnicos e integrados mais procurados</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($featuredCourses as $course)
                        <x-course-card :course="$course" />
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('courses.index') }}" class="inline-block px-8 py-3 bg-secondary-500 text-white rounded-lg hover:bg-secondary-600 transition font-semibold">
                        Ver Todos os Cursos
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- Latest News -->
    @if($latestNews->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Últimas Notícias</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">Fique atualizado com os últimos acontecimentos da ETEC</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($latestNews as $news)
                        <x-news-card :news="$news" />
                    @endforeach
                </div>

                <div class="text-center mt-12">
                    <a href="{{ route('news.index') }}" class="inline-block px-8 py-3 bg-accent-500 text-gray-900 rounded-lg hover:bg-accent-600 transition font-semibold">
                        Ver Todas as Notícias
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-primary-500 to-secondary-500 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Pronto para começar sua jornada?</h2>
            <p class="text-lg mb-8 opacity-90">Inscreva-se agora e faça parte da comunidade ETEC Zona Leste</p>
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-primary-500 rounded-lg hover:bg-gray-100 transition font-semibold">
                Entrar em Contato
            </a>
        </div>
    </section>
@endsection
