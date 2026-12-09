<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Dra. '.fake()->firstNameFemale().' '.fake()->lastName(),
            'bio' => 'Advogada atuante em Direito Previdenciário.',
            'oab' => 'OAB/SP '.fake()->numerify('###.###'),
            'sort' => 1,
            'is_active' => true,
        ];
    }
}
