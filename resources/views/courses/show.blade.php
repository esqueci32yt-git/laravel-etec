@extends('layouts.app')

@section('title', $course->name . ' - ETEC Zona Leste')

@section('content')
    <!-- Breadcrumb -->
    <section class="py-4 bg-gray-50 border-b border-gray-200">
        <div class="container mx-auto px-4">
            <a href="{{ route('courses.index') }}" class="text-primary-500 hover:text-primary-600">← Voltar aos Cursos</a>
        </div>
    </section>

    <!-- Course Header -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <!-- Image -->
                <div>
                    <div class="w-full aspect-square bg-gradient-to-br from-primary-100 to-secondary-100 rounded-lg flex items-center justify-center">
                        <span class="text-6xl">📚</span>
                    </div>
                </div>

                <!-- Details -->
                <div class="md:col-span-2">
                    <div class="flex items-center justify-between mb-4">
                        <h1 class="text-4xl font-bold text-gray-900">{{ $course->name }}</h1>
                        <span class="text-sm bg-accent-100 text-accent-700 px-4 py-2 rounded-full font-semibold">
                            {{ $course->category === 'technical' ? 'Curso Técnico' : 'Curso Integrado' }}
                        </span>
                    </div>

                    <p class="text-lg text-gray-600 mb-8">{{ $course->description }}</p>

                    @if($course->duration)
                        <div class="mb-6">
                            <h3 class="font-bold text-gray-900 mb-2">⏱️ Duração</h3>
                            <p class="text-gray-600">{{ $course->duration }}</p>
                        </div>
                    @endif

                    @if($course->highlights)
                        <div class="mb-8">
                            <h3 class="font-bold text-gray-900 mb-4">📌 Disciplinas e Tecnologias</h3>
                            <div class="flex flex-wrap gap-3">
                                @foreach($course->highlights as $highlight)
                                    <span class="bg-primary-100 text-primary-700 px-4 py-2 rounded-lg font-semibold">{{ $highlight }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition font-semibold">
                        Inscrever-se Agora
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Benefits -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">Benefícios do Curso</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <div class="text-4xl mb-4">💼</div>
                    <h3 class="font-bold mb-2">Oportunidades de Emprego</h3>
                    <p class="text-gray-600 text-sm">Acesso a vagas de estágio e emprego com empresas parceiras</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <div class="text-4xl mb-4">🎓</div>
                    <h3 class="font-bold mb-2">Certificação Profissional</h3>
                    <p class="text-gray-600 text-sm">Diploma reconhecido pelo mercado de trabalho</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <div class="text-4xl mb-4">🔧</div>
                    <h3 class="font-bold mb-2">Prática Profissional</h3>
                    <p class="text-gray-600 text-sm">Aulas práticas em laboratórios modernos</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <div class="text-4xl mb-4">🌐</div>
                    <h3 class="font-bold mb-2">Networking</h3>
                    <p class="text-gray-600 text-sm">Conexão com profissionais e empresas da área</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-16 bg-gradient-to-r from-primary-500 to-secondary-500 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Pronto para começar?</h2>
            <p class="text-lg mb-8 opacity-90">Entre em contato conosco para mais informações</p>
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-white text-primary-500 rounded-lg hover:bg-gray-100 transition font-semibold">
                Fale Conosco
            </a>
        </div>
    </section>
@endsection
