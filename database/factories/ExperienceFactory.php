<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ExperienceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'role' => fake()->jobTitle(),
            'company' => fake()->company(),
            'period' => fake()->year() . ' - ' . fake()->year(),
            'description' => fake()->sentence(),
        ];
    }
}