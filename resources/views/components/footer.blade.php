<footer class="bg-gray-900 text-white py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <!-- About -->
            <div>
                <h3 class="font-bold text-lg mb-4">ETEC Zona Leste</h3>
                <p class="text-gray-400 text-sm">
                    Educação técnica de excelência para profissionais qualificados e preparados para o mercado de trabalho.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-bold mb-4">Links Rápidos</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                    <li><a href="{{ route('courses.index') }}" class="hover:text-white transition">Cursos</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Notícias</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contato</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="font-bold mb-4">Contato</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>📞 (11) 3000-0000</li>
                    <li>📧 contato@eteczl.edu.br</li>
                    <li>📍 São Paulo, SP</li>
                </ul>
            </div>

            <!-- Social Media -->
            <div>
                <h4 class="font-bold mb-4">Redes Sociais</h4>
                <div class="flex gap-4">
                    <a href="#" class="text-gray-400 hover:text-white transition">Facebook</a>
                    <a href="#" class="text-gray-400 hover:text-white transition">Instagram</a>
                    <a href="#" class="text-gray-400 hover:text-white transition">LinkedIn</a>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-800 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                <p>&copy; 2024 ETEC Zona Leste. Todos os direitos reservados.</p>
                <div class="flex gap-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition">Privacidade</a>
                    <a href="#" class="hover:text-white transition">Termos de Uso</a>
                </div>
            </div>
        </div>
    </div>
</footer>
