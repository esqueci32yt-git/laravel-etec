<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'name' => 'Desenvolvimento de Sistemas',
                'description' => 'Curso técnico em programação e desenvolvimento de software',
                'category' => 'technical',
                'duration' => '2 anos',
                'highlights' => ['Java', 'Python', 'SQL', 'Git'],
            ],
            [
                'name' => 'Logística',
                'description' => 'Curso técnico em gestão de logística e cadeia de suprimentos',
                'category' => 'technical',
                'duration' => '2 anos',
                'highlights' => ['Gestão de Estoque', 'Transportes', 'WMS', 'SAP'],
            ],
            [
                'name' => 'Administração',
                'description' => 'Curso técnico em administração de empresas',
                'category' => 'technical',
                'duration' => '2 anos',
                'highlights' => ['Gestão', 'Contabilidade', 'RH', 'Marketing'],
            ],
            [
                'name' => 'Redes de Computadores',
                'description' => 'Curso técnico em infraestrutura e segurança de redes',
                'category' => 'technical',
                'duration' => '2 anos',
                'highlights' => ['Cisco', 'Linux', 'Segurança', 'Cloud'],
            ],
            [
                'name' => 'Eletrônica',
                'description' => 'Curso técnico em eletrônica industrial',
                'category' => 'technical',
                'duration' => '2 anos',
                'highlights' => ['Circuitos', 'Microcontroladores', 'Arduino', 'IoT'],
            ],
            [
                'name' => 'Mecatrônica',
                'description' => 'Curso técnico em mecatrônica e automação',
                'category' => 'technical',
                'duration' => '2 anos',
                'highlights' => ['Automação', 'Robótica', 'CNC', 'PLC'],
            ],
        ];

        foreach ($courses as $course) {
            Course::create([
                ...$course,
                'slug' => Str::slug($course['name']),
            ]);
        }
    }
}
