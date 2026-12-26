<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Program Studi '.fake()->unique()->words(2, true),
            'level' => fake()->randomElement(['D3', 'D4', 'S1', 'S2']),
            'description' => fake()->paragraph(),
        ];
    }
}
