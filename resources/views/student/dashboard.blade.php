@extends('layouts.app')

@section('title', 'Dashboard - Portal do Aluno')

@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-500 to-secondary-500 text-white py-12">
            <div class="container mx-auto px-4">
                <h1 class="text-4xl font-bold mb-2">Bem-vindo, {{ auth()->user()->name }}!</h1>
                <p class="text-lg opacity-90">Portal do Aluno - ETEC Zona Leste</p>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
                <!-- Card 1 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-4xl mb-4">📚</div>
                    <h3 class="font-bold text-lg mb-2">Meus Cursos</h3>
                    <p class="text-gray-600 text-sm">Acesse seus cursos e materiais</p>
                    <a href="#" class="text-primary-500 hover:text-primary-600 font-semibold text-sm mt-4 inline-block">
                        Acessar →
                    </a>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-4xl mb-4">📝</div>
                    <h3 class="font-bold text-lg mb-2">Atividades</h3>
                    <p class="text-gray-600 text-sm">Acompanhe suas atividades</p>
                    <a href="#" class="text-primary-500 hover:text-primary-600 font-semibold text-sm mt-4 inline-block">
                        Acessar →
                    </a>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-4xl mb-4">📊</div>
                    <h3 class="font-bold text-lg mb-2">Notas</h3>
                    <p class="text-gray-600 text-sm">Consulte suas notas</p>
                    <a href="#" class="text-primary-500 hover:text-primary-600 font-semibold text-sm mt-4 inline-block">
                        Acessar →
                    </a>
                </div>

                <!-- Card 4 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-4xl mb-4">👤</div>
                    <h3 class="font-bold text-lg mb-2">Meu Perfil</h3>
                    <p class="text-gray-600 text-sm">Edite suas informações</p>
                    <a href="{{ route('student.profile') }}" class="text-primary-500 hover:text-primary-600 font-semibold text-sm mt-4 inline-block">
                        Acessar →
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Acesso Rápido</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="#" class="p-4 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition">
                        <h3 class="font-semibold text-gray-900 mb-1">📖 Material Didático</h3>
                        <p class="text-sm text-gray-600">Acesse os materiais de aula</p>
                    </a>

                    <a href="#" class="p-4 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition">
                        <h3 class="font-semibold text-gray-900 mb-1">📅 Calendário</h3>
                        <p class="text-sm text-gray-600">Veja datas importantes</p>
                    </a>

                    <a href="#" class="p-4 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition">
                        <h3 class="font-semibold text-gray-900 mb-1">💬 Mensagens</h3>
                        <p class="text-sm text-gray-600">Comunique-se com professores</p>
                    </a>

                    <a href="#" class="p-4 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition">
                        <h3 class="font-semibold text-gray-900 mb-1">📋 Documentos</h3>
                        <p class="text-sm text-gray-600">Baixe seus documentos</p>
                    </a>

                    <a href="#" class="p-4 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition">
                        <h3 class="font-semibold text-gray-900 mb-1">🎓 Certificados</h3>
                        <p class="text-sm text-gray-600">Acesse seus certificados</p>
                    </a>

                    <a href="#" class="p-4 border border-gray-200 rounded-lg hover:border-primary-500 hover:bg-primary-50 transition">
                        <h3 class="font-semibold text-gray-900 mb-1">❓ Suporte</h3>
                        <p class="text-sm text-gray-600">Fale com o suporte</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
