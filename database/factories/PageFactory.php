<?php

namespace Database\Factories;

use App\Enums\MenuGroup;
use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(4), '.');

        return [
            'slug' => Str::slug($title),
            'title' => $title,
            'eyebrow' => 'Direito Previdenciário · INSS',
            'intro' => fake()->paragraph(),
            'blocks' => [
                ['type' => 'lista', 'data' => ['titulo' => 'Quem pode ter direito', 'intro' => null, 'itens' => ['Item um', 'Item dois']]],
            ],
            'cta_label' => 'Falar pelo WhatsApp',
            'whatsapp_message' => 'Olá! Mensagem de teste.',
            'menu_group' => MenuGroup::Previdenciario,
            'sort' => 1,
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => false]);
    }
}
