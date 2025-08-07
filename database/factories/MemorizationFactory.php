<?php

namespace Database\Factories;

use App\Models\Memorization;
use App\Models\Student;
use App\Models\Surah;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Memorization>
 */
class MemorizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $score = fake()->numberBetween(60, 100);
        $grade = match (true) {
            $score >= 90 => 'sangat_baik',
            $score >= 70 => 'cukup',
            default => 'perlu_perbaikan'
        };

        return [
            'student_id' => Student::factory(),
            'surah_id' => Surah::factory(),
            'juz' => fake()->numberBetween(1, 30),
            'verse_start' => fake()->numberBetween(1, 50),
            'verse_end' => fake()->numberBetween(1, 50),
            'submission_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'score' => $score,
            'grade' => $grade,
            'examiner_id' => User::factory()->teacher(),
            'notes' => fake()->optional()->sentence(),
            'is_murojaah' => fake()->boolean(20), // 20% chance of being murojaah
        ];
    }

    /**
     * Indicate that this is a murojaah record.
     */
    public function murojaah(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_murojaah' => true,
        ]);
    }

    /**
     * Indicate that this is a new memorization record.
     */
    public function newMemorization(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_murojaah' => false,
        ]);
    }

    /**
     * Set a high score for the memorization.
     */
    public function excellentScore(): static
    {
        return $this->state(fn (array $attributes) => [
            'score' => fake()->numberBetween(90, 100),
            'grade' => 'sangat_baik',
        ]);
    }
}