<?php

namespace Database\Factories;

use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LabSchedule>
 */
class LabScheduleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('08:00', '14:00');
        $end = (clone $start)->modify('+2 hours');

        return [
            'laboratory_id' => Laboratory::factory(),
            'activity' => fake()->sentence(4),
            'borrower' => fake()->name(),
            'date' => fake()->dateTimeBetween('-3 days', '+10 days')->format('Y-m-d'),
            'start_time' => $start->format('H:i:s'),
            'end_time' => $end->format('H:i:s'),
            'status' => LabSchedule::STATUS_TERJADWAL,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LabSchedule::STATUS_SELESAI,
            'date' => fake()->dateTimeBetween('-20 days', '-1 day')->format('Y-m-d'),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LabSchedule::STATUS_BATAL,
        ]);
    }
}
