# ETEC Zona Leste - Site Institucional

Site institucional completo da ETEC Zona Leste desenvolvido com **Laravel 11**, **Tailwind CSS** e **Blade Components**.

## 📋 Características

- ✅ **5 Páginas Principais**: Home, Sobre, Cursos, Notícias, Contato
- ✅ **Portal do Aluno**: Login e Dashboard com autenticação
- ✅ **Banco de Dados**: Cursos e Notícias com Eloquent ORM
- ✅ **Blade Components**: Header, Footer, Cards reutilizáveis
- ✅ **Design Responsivo**: Mobile, Tablet e Desktop
- ✅ **Tailwind CSS**: Paleta de cores (Azul, Vermelho, Amarelo)
- ✅ **Google Maps**: Integrado na página de Contato
- ✅ **Formulário de Contato**: Funcional com validação
- ✅ **Seeders**: Dados de exemplo pré-populados

## 🚀 Instalação e Configuração

### Pré-requisitos

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+

### Passos de Instalação

1. **Clone o repositório**
   ```bash
   git clone <seu-repositorio>
   cd etec-zona-leste
   ```

2. **Instale as dependências do PHP**
   ```bash
   composer install
   ```

3. **Instale as dependências do Node.js**
   ```bash
   npm install
   ```

4. **Configure o arquivo .env**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure o banco de dados** (edite `.env`)
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=etec_zona_leste
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Execute as migrations**
   ```bash
   php artisan migrate
   ```

7. **Execute os seeders** (popula com dados de exemplo)
   ```bash
   php artisan db:seed
   ```

8. **Compile os assets**
   ```bash
   npm run dev
   ```

9. **Inicie o servidor**
   ```bash
   php artisan serve
   ```

   Acesse: `http://localhost:8000`

## 📁 Estrutura de Pastas

```
etec-zona-leste/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── AboutController.php
│   │   │   ├── CourseController.php
│   │   │   ├── NewsController.php
│   │   │   ├── ContactController.php
│   │   │   └── StudentController.php
│   │   └── Middleware/
│   └── Models/
│       ├── Course.php
│       └── News.php
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   │   ├── create_courses_table.php
│   │   └── create_news_table.php
│   └── seeders/
│       ├── CourseSeeder.php
│       ├── NewsSeeder.php
│       └── DatabaseSeeder.php
├── public/
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/
│       ├── components/
│       │   ├── header.blade.php
│       │   ├── footer.blade.php
│       │   ├── course-card.blade.php
│       │   └── news-card.blade.php
│       ├── layouts/
│       │   └── app.blade.php
│       ├── courses/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── news/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── student/
│       │   ├── dashboard.blade.php
│       │   └── profile.blade.php
│       ├── home.blade.php
│       ├── about.blade.php
│       └── contact.blade.php
├── routes/
│   ├── web.php
│   └── auth.php
├── storage/
├── tests/
├── .env.example
├── .gitignore
├── composer.json
├── package.json
├── tailwind.config.js
├── vite.config.js
└── README.md
```

## 🛣️ Rotas Disponíveis

### Páginas Públicas

| Rota | Descrição |
|------|-----------|
| `/` | Home |
| `/sobre` | Sobre a ETEC |
| `/cursos` | Listagem de Cursos |
| `/cursos/{slug}` | Detalhes do Curso |
| `/noticias` | Listagem de Notícias |
| `/noticias/{slug}` | Detalhes da Notícia |
| `/contato` | Página de Contato |

### Portal do Aluno (Autenticado)

| Rota | Descrição |
|------|-----------|
| `/aluno/dashboard` | Dashboard do Aluno |
| `/aluno/perfil` | Perfil do Aluno |
| `/login` | Login |
| `/register` | Registro |

## 🎨 Paleta de Cores

- **Primário (Azul)**: `#0066CC`
- **Secundário (Vermelho)**: `#CC0000`
- **Accent (Amarelo)**: `#FFCC00`
- **Branco**: `#FFFFFF`
- **Cinza**: `#F3F4F6` a `#111827`

## 🔧 Configurações Importantes

### Google Maps API

Para ativar o mapa na página de contato, adicione sua chave de API no `.env`:

```env
GOOGLE_MAPS_API_KEY=YOUR_API_KEY_HERE
```

### Email (Formulário de Contato)

Configure o driver de email no `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=seu_username
MAIL_PASSWORD=sua_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@eteczl.edu.br
```

## 📦 Dependências Principais

- **Laravel 11**: Framework PHP
- **Tailwind CSS 3**: Utility-first CSS
- **Vite**: Build tool moderno
- **Blade**: Template engine do Laravel
- **Eloquent ORM**: Manipulação de dados

## 🧪 Executando Testes

```bash
php artisan test
```

## 🚢 Deployment

### Usando Laravel Sail (Docker)

```bash
./vendor/bin/sail up -d
```

### Usando Heroku

1. Instale o Heroku CLI
2. Configure o Procfile
3. Deploy:
   ```bash
   heroku create seu-app-name
   git push heroku main
   ```

### Usando Vercel/Netlify

Não recomendado para aplicações Laravel com banco de dados. Use serviços como Heroku, Railway ou DigitalOcean.

## 📝 Comandos Úteis

```bash
# Criar novo Controller
php artisan make:controller NomeController

# Criar novo Model com Migration
php artisan make:model Nome -m

# Criar novo Seeder
php artisan make:seeder NomeSeeder

# Limpar cache
php artisan cache:clear

# Otimizar aplicação
php artisan optimize

# Compilar assets para produção
npm run build
```

## 🐛 Troubleshooting

### Erro: "No application encryption key has been generated"
```bash
php artisan key:generate
```

### Erro: "SQLSTATE[HY000]: General error: 1030"
Verifique as permissões do banco de dados e execute:
```bash
php artisan migrate:fresh --seed
```

### Erro: "npm ERR! code ERESOLVE"
```bash
npm install --legacy-peer-deps
```

## 📞 Suporte e Contato

- **Email**: contato@eteczl.edu.br
- **Telefone**: (11) 3000-0000
- **Endereço**: Rua Exemplo, 123 - São Paulo, SP

## 📄 Licença

Este projeto está licenciado sob a MIT License - veja o arquivo LICENSE para detalhes.

## 👨‍💻 Desenvolvedor

Desenvolvido com ❤️ para a ETEC Zona Leste

---

**Última atualização**: Abril de 2024
