<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'nis' => 'TH' . date('Y') . str_pad((string) fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'enrollment_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'class' => fake()->randomElement(['Kelas 1A', 'Kelas 1B', 'Kelas 2A', 'Kelas 2B', 'Kelas 3A']),
            'guardian_name' => 'Bapak/Ibu ' . fake()->lastName(),
            'guardian_phone' => '+628' . fake()->numberBetween(1000000000, 9999999999),
            'notes' => fake()->optional()->sentence(),
            'status' => fake()->randomElement(['active', 'inactive']),
            'assigned_teacher_id' => User::factory()->teacher(),
        ];
    }

    /**
     * Indicate that the student is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * Indicate that the student is graduated.
     */
    public function graduated(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'graduated',
        ]);
    }
}