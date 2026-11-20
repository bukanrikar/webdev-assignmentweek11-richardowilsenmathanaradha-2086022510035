<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['laravel', 'php', 'tailwind', 'javascript', 'mysql']),
            'category' => fake()->randomElement(['backend', 'frontend', 'database']),
            'proficiency' => fake()->numberBetween(50, 100),
        ];
    }
}