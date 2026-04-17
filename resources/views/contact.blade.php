@extends('layouts.app')

@section('title', 'Contato - ETEC Zona Leste')

@section('content')
    <!-- Hero Section -->
    <section class="py-16 bg-gradient-to-br from-primary-50 to-secondary-50">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Entre em Contato</h1>
            <p class="text-lg text-gray-600 max-w-3xl">Tire suas dúvidas e saiba mais sobre nossos cursos</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-16">
                <!-- Contact Info -->
                <div class="space-y-8">
                    <div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2">📍 Endereço</h3>
                        <p class="text-gray-600">
                            Rua Exemplo, 123<br>
                            São Paulo, SP 00000-000<br>
                            Brasil
                        </p>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2">📞 Telefone</h3>
                        <p class="text-gray-600">
                            (11) 3000-0000<br>
                            (11) 3000-0001
                        </p>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2">📧 Email</h3>
                        <p class="text-gray-600">
                            contato@eteczl.edu.br<br>
                            admissao@eteczl.edu.br
                        </p>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2">🕐 Horário de Funcionamento</h3>
                        <p class="text-gray-600">
                            Segunda a Sexta: 7h às 22h<br>
                            Sábado: 8h às 12h
                        </p>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                            <h3 class="font-bold text-red-700 mb-2">Erros no formulário:</h3>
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

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="name" class="block font-semibold text-gray-900 mb-2">Nome Completo *</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 @error('name') border-red-500 @enderror"
                                required
                            >
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block font-semibold text-gray-900 mb-2">Email *</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 @error('email') border-red-500 @enderror"
                                    required
                                >
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block font-semibold text-gray-900 mb-2">Telefone *</label>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 @error('phone') border-red-500 @enderror"
                                    required
                                >
                                @error('phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block font-semibold text-gray-900 mb-2">Assunto *</label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 @error('subject') border-red-500 @enderror"
                                required
                            >
                            @error('subject')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block font-semibold text-gray-900 mb-2">Mensagem *</label>
                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 @error('message') border-red-500 @enderror"
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="w-full px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition font-semibold"
                        >
                            Enviar Mensagem
                        </button>
                    </form>
                </div>
            </div>

            <!-- Map Section -->
            <div class="border-t border-gray-200 pt-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">Localização</h2>
                <div class="w-full h-96 bg-gray-200 rounded-lg overflow-hidden">
                    <iframe
                        width="100%"
                        height="100%"
                        style="border:0"
                        loading="lazy"
                        allowfullscreen=""
                        referrerpolicy="no-referrer-when-downgrade"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3656.0859396652473!2d-46.47854!3d-23.5505!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce5e0c0c0c0c0d%3A0x0!2sETEC%20Zona%20Leste!5e0!3m2!1spt-BR!2sbr!4v1234567890"
                    ></iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
