<?php

namespace Database\Factories;

use App\Models\Slide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Slide>
 */
class SlideFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'eyebrow' => 'Direito Previdenciário · INSS',
            'title' => rtrim(fake()->sentence(3), '.'),
            'subtitle' => fake()->sentence(12),
            'illustration' => 'livro',
            'primary_label' => 'Saiba mais',
            'primary_url' => '/contato',
            'whatsapp_message' => 'Olá! Mensagem do slide.',
            'sort' => 1,
            'is_active' => true,
        ];
    }
}
