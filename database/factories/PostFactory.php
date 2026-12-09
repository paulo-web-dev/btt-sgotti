<?php

namespace Database\Factories;

use App\Enums\PostStatus;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->unique()->sentence(5), '.'),
            'body' => '<p>'.fake()->paragraph().'</p>',
            'category_id' => Category::factory(),
            'status' => PostStatus::Published,
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['status' => PostStatus::Draft, 'published_at' => null]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes) => ['status' => PostStatus::Archived]);
    }
}
