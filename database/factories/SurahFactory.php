<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Surah>
 */
class SurahFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => fake()->unique()->numberBetween(1, 114),
            'name_arabic' => fake()->word(),
            'name_latin' => fake()->word(),
            'name_english' => fake()->words(2, true),
            'total_verses' => fake()->numberBetween(3, 286),
            'juz_start' => fake()->numberBetween(1, 30),
            'juz_end' => fake()->numberBetween(1, 30),
        ];
    }
}