@extends('layouts.app')

@section('title', 'Meu Perfil - Portal do Aluno')

@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-500 to-secondary-500 text-white py-12">
            <div class="container mx-auto px-4">
                <a href="{{ route('student.dashboard') }}" class="text-white opacity-75 hover:opacity-100 mb-4 inline-block">
                    ← Voltar ao Dashboard
                </a>
                <h1 class="text-4xl font-bold">Meu Perfil</h1>
            </div>
        </div>

        <!-- Profile Content -->
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white p-8 rounded-lg shadow-md text-center">
                        <div class="w-24 h-24 bg-gradient-to-br from-primary-100 to-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-4xl">👤</span>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ auth()->user()->name }}</h2>
                        <p class="text-gray-600 mb-6">{{ auth()->user()->email }}</p>

                        <div class="space-y-2 text-sm text-gray-600 mb-6">
                            <p>Membro desde {{ auth()->user()->created_at->format('d/m/Y') }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-semibold">
                                Sair
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white p-8 rounded-lg shadow-md">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Editar Perfil</h3>

                        @if ($errors->any())
                            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                                <h4 class="font-bold text-red-700 mb-2">Erros:</h4>
                                <ul class="text-red-600 text-sm space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                                <p class="text-green-700 font-semibold">{{ session('success') }}</p>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('student.profile.update') }}" class="space-y-6">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="name" class="block font-semibold text-gray-900 mb-2">Nome Completo</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', auth()->user()->name) }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 @error('name') border-red-500 @enderror"
                                    required
                                >
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block font-semibold text-gray-900 mb-2">Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', auth()->user()->email) }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 @error('email') border-red-500 @enderror"
                                    required
                                >
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block font-semibold text-gray-900 mb-2">Telefone</label>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', auth()->user()->phone ?? '') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 @error('phone') border-red-500 @enderror"
                                >
                                @error('phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="border-t border-gray-200 pt-6">
                                <button
                                    type="submit"
                                    class="px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition font-semibold"
                                >
                                    Salvar Alterações
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Additional Info -->
                    <div class="bg-white p-8 rounded-lg shadow-md mt-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Informações da Conta</h3>

                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-4 border-b border-gray-200">
                                <span class="text-gray-600">Membro desde:</span>
                                <span class="font-semibold text-gray-900">{{ auth()->user()->created_at->format('d/m/Y') }}</span>
                            </div>

                            <div class="flex justify-between items-center py-4 border-b border-gray-200">
                                <span class="text-gray-600">Última atualização:</span>
                                <span class="font-semibold text-gray-900">{{ auth()->user()->updated_at->format('d/m/Y H:i') }}</span>
                            </div>

                            <div class="flex justify-between items-center py-4">
                                <span class="text-gray-600">Status:</span>
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">Ativo</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
