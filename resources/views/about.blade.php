@extends('layouts.app')

@section('title', 'Sobre - ETEC Zona Leste')

@section('content')
    <!-- Hero Section -->
    <section class="py-16 bg-gradient-to-br from-primary-50 to-secondary-50">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Sobre a ETEC Zona Leste</h1>
            <p class="text-lg text-gray-600 max-w-3xl">Conheça nossa história, missão, visão e valores que nos guiam</p>
        </div>
    </section>

    <!-- History -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Nossa História</h2>
                    <p class="text-gray-600 mb-4">
                        A ETEC Zona Leste foi fundada com o objetivo de oferecer educação técnica de qualidade para a comunidade da zona leste de São Paulo. Ao longo dos anos, consolidou-se como uma instituição de referência no ensino profissionalizante.
                    </p>
                    <p class="text-gray-600 mb-4">
                        Com mais de 20 anos de experiência, formamos milhares de profissionais qualificados que atuam com sucesso no mercado de trabalho, contribuindo para o desenvolvimento econômico e social da região.
                    </p>
                    <p class="text-gray-600">
                        Nosso compromisso permanece o mesmo: oferecer uma educação técnica de excelência, preparando nossos alunos para os desafios do mercado profissional moderno.
                    </p>
                </div>
                <div class="bg-gradient-to-br from-primary-100 to-secondary-100 rounded-lg p-8 flex items-center justify-center min-h-[400px]">
                    <span class="text-6xl">🏫</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission, Vision, Values -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Mission -->
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="text-4xl mb-4">🎯</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Missão</h3>
                    <p class="text-gray-600">
                        Oferecer educação técnica de qualidade, formando profissionais competentes, éticos e preparados para atuar com sucesso no mercado de trabalho, contribuindo para o desenvolvimento sustentável da sociedade.
                    </p>
                </div>

                <!-- Vision -->
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="text-4xl mb-4">🔭</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Visão</h3>
                    <p class="text-gray-600">
                        Ser reconhecida como uma instituição de excelência em educação técnica, inovadora e comprometida com a formação de profissionais que transformam a realidade social e econômica de suas comunidades.
                    </p>
                </div>

                <!-- Values -->
                <div class="bg-white p-8 rounded-lg shadow-md">
                    <div class="text-4xl mb-4">💎</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Valores</h3>
                    <ul class="text-gray-600 space-y-2">
                        <li>✓ Excelência na educação</li>
                        <li>✓ Ética e integridade</li>
                        <li>✓ Inovação e criatividade</li>
                        <li>✓ Responsabilidade social</li>
                        <li>✓ Inclusão e diversidade</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Highlights -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">Por Que Escolher a ETEC Zona Leste?</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="text-5xl mb-4">👨‍🏫</div>
                    <h3 class="font-bold text-lg mb-2">Professores Qualificados</h3>
                    <p class="text-gray-600 text-sm">Corpo docente experiente e atualizado com as tendências do mercado</p>
                </div>

                <div class="text-center">
                    <div class="text-5xl mb-4">🔬</div>
                    <h3 class="font-bold text-lg mb-2">Infraestrutura Moderna</h3>
                    <p class="text-gray-600 text-sm">Laboratórios e salas de aula equipados com tecnologia de ponta</p>
                </div>

                <div class="text-center">
                    <div class="text-5xl mb-4">🤝</div>
                    <h3 class="font-bold text-lg mb-2">Parcerias Empresariais</h3>
                    <p class="text-gray-600 text-sm">Convênios com empresas para estágios e oportunidades profissionais</p>
                </div>

                <div class="text-center">
                    <div class="text-5xl mb-4">📈</div>
                    <h3 class="font-bold text-lg mb-2">Taxa de Empregabilidade</h3>
                    <p class="text-gray-600 text-sm">Mais de 85% de nossos alunos conseguem emprego em até 6 meses</p>
                </div>
            </div>
        </div>
    </section>
@endsection
