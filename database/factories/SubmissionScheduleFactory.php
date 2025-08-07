<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SubmissionSchedule>
 */
class SubmissionScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $frequency = fake()->randomElement(['daily', 'weekly']);
        $daysOfWeek = $frequency === 'weekly' 
            ? json_encode(fake()->randomElements([1, 2, 3, 4, 5, 6, 7], fake()->numberBetween(2, 5)))
            : null;

        return [
            'student_id' => Student::factory(),
            'frequency' => $frequency,
            'days_of_week' => $daysOfWeek,
            'time' => fake()->time('H:i:s'),
            'target_verses_per_session' => fake()->numberBetween(5, 20),
            'total_target_juz' => fake()->numberBetween(10, 30),
            'is_active' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Indicate that the schedule is daily.
     */
    public function daily(): static
    {
        return $this->state(fn (array $attributes) => [
            'frequency' => 'daily',
            'days_of_week' => null,
        ]);
    }

    /**
     * Indicate that the schedule is weekly.
     */
    public function weekly(): static
    {
        return $this->state(fn (array $attributes) => [
            'frequency' => 'weekly',
            'days_of_week' => json_encode(fake()->randomElements([1, 2, 3, 4, 5], 3)),
        ]);
    }
}