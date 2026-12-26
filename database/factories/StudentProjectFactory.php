<?php

namespace Database\Factories;

use App\Models\StudentProject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudentProject>
 */
class StudentProjectFactory extends Factory
{
    public function definition(): array
    {
        $title = rtrim(fake()->sentence(4), '.');

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 9999999),
            'student_name' => fake()->name(),
            'student_nim' => fake()->numerify('22010200##'),
            'year' => fake()->numberBetween(2020, (int) date('Y')),
            'description' => fake()->paragraphs(2, true),
            'image_path' => 'images/hero-kampus.png',
            'repo_url' => fake()->url(),
            'demo_url' => fake()->url(),
            'status' => 'published',
            'published_at' => now(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'published_at' => null,
        ]);
    }
}
