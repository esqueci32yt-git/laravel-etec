@extends('layouts.app')

@section('title', 'Cursos - ETEC Zona Leste')

@section('content')
    <!-- Hero Section -->
    <section class="py-16 bg-gradient-to-br from-primary-50 to-secondary-50">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Nossos Cursos</h1>
            <p class="text-lg text-gray-600 max-w-3xl">Conheça nossa oferta de cursos técnicos e integrados</p>
        </div>
    </section>

    <!-- Courses Grid -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            @if($courses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    @foreach($courses as $course)
                        <x-course-card :course="$course" />
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center mt-12">
                    {{ $courses->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <p class="text-lg text-gray-600">Nenhum curso disponível no momento.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-primary-500 to-secondary-500 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Interessado em um de nossos cursos?</h2>
            <p class="text-lg mb-8 opacity-90">Entre em contato conosco para tirar dúvidas e conhecer mais sobre o processo de inscrição</p>
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-primary-500 rounded-lg hover:bg-gray-100 transition font-semibold">
                Fale Conosco
            </a>
        </div>
    </section>
@endsection
