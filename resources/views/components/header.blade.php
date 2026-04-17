<header class="bg-white shadow-sm sticky top-0 z-50">
    <nav class="container mx-auto px-4 py-4 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <span class="font-bold text-lg text-gray-900">ETEC Zona Leste</span>
        </a>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-500 transition">Home</a>
            <a href="{{ route('about') }}" class="text-gray-700 hover:text-primary-500 transition">Sobre</a>
            <a href="{{ route('courses.index') }}" class="text-gray-700 hover:text-primary-500 transition">Cursos</a>
            <a href="{{ route('news.index') }}" class="text-gray-700 hover:text-primary-500 transition">Notícias</a>
            <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary-500 transition">Contato</a>
        </div>

        <!-- Auth Links -->
        <div class="flex items-center gap-4">
            @auth
                <span class="text-sm text-gray-700">{{ auth()->user()->name }}</span>
                <a href="{{ route('student.dashboard') }}" class="px-4 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition">
                    Portal do Aluno
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-700 hover:text-red-500 transition">Sair</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition">
                    Portal do Aluno
                </a>
            @endauth
        </div>

        <!-- Mobile Menu Button -->
        <button id="mobile-menu-btn" class="md:hidden text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
        <div class="container mx-auto px-4 py-4 space-y-4">
            <a href="{{ route('home') }}" class="block text-gray-700 hover:text-primary-500">Home</a>
            <a href="{{ route('about') }}" class="block text-gray-700 hover:text-primary-500">Sobre</a>
            <a href="{{ route('courses.index') }}" class="block text-gray-700 hover:text-primary-500">Cursos</a>
            <a href="{{ route('news.index') }}" class="block text-gray-700 hover:text-primary-500">Notícias</a>
            <a href="{{ route('contact') }}" class="block text-gray-700 hover:text-primary-500">Contato</a>
        </div>
    </div>
</header>

<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
