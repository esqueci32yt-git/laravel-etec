<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $news = [
            [
                'title' => 'Abertura de Inscrições para 2024',
                'excerpt' => 'Inscrições abertas para todos os cursos técnicos e integrados',
                'content' => 'A ETEC Zona Leste abre inscrições para o ano letivo de 2024. Confira os cursos disponíveis e faça sua inscrição através do portal de admissão.',
                'author' => 'Administração',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Oportunidades de Estágio',
                'excerpt' => 'Empresas parceiras oferecem vagas de estágio para alunos',
                'content' => 'Grandes empresas da região estão oferecendo oportunidades de estágio para nossos alunos. Confira as vagas disponíveis no mural de oportunidades.',
                'author' => 'Coordenação',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Laboratórios Renovados',
                'excerpt' => 'Novos equipamentos chegam aos laboratórios da escola',
                'content' => 'A ETEC Zona Leste recebeu novos equipamentos para os laboratórios de informática e eletrônica, melhorando ainda mais a qualidade do ensino.',
                'author' => 'Diretoria',
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Projeto de Extensão Comunitária',
                'excerpt' => 'Alunos desenvolvem projetos para comunidade local',
                'content' => 'Nossos alunos estão desenvolvendo projetos de extensão que beneficiam a comunidade local, aplicando os conhecimentos adquiridos em sala de aula.',
                'author' => 'Coordenação Pedagógica',
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'Parcerias Internacionais',
                'excerpt' => 'ETEC estabelece parcerias com instituições internacionais',
                'content' => 'A ETEC Zona Leste estabeleceu novas parcerias com instituições de ensino internacionais, abrindo oportunidades de intercâmbio para alunos.',
                'author' => 'Relações Internacionais',
                'published_at' => now()->subDays(25),
            ],
        ];

        foreach ($news as $item) {
            News::create([
                ...$item,
                'slug' => Str::slug($item['title']),
            ]);
        }
    }
}
