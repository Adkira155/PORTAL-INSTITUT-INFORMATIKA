<?php

namespace Database\Factories;

use App\Models\SiteProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteProfile>
 */
class SiteProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'hero_title' => 'Institut Informatika',
            'hero_tagline' => fake()->sentence(10),
            'welcome_name' => fake()->name(),
            'welcome_message' => fake()->paragraphs(2, true),
            'vision' => fake()->paragraph(),
            'mission' => fake()->paragraphs(3, true),
        ];
    }
}
