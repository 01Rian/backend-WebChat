<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Ana Silva',
                'role' => 'Designer',
                'quote' => 'A melhor experiência de chat que já tive. Interface limpa e muito intuitiva.',
                'rating' => 5,
            ],
            [
                'name' => 'Carlos Santos',
                'role' => 'Desenvolvedor',
                'quote' => 'Perfeito para nossa equipe. As funcionalidades são exatamente o que precisávamos.',
                'rating' => 5,
            ],
            [
                'name' => 'Maria Costa',
                'role' => 'Gerente',
                'quote' => 'Revolucionou nossa comunicação interna. Recomendo para qualquer empresa.',
                'rating' => 5,
            ],
        ];

        foreach ($testimonials as $data) {
            Testimonial::firstOrCreate(
                ['name' => $data['name'], 'quote' => $data['quote']],
                $data
            );
        }
    }
}
