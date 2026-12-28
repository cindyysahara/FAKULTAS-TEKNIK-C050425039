<?php

namespace Database\Factories;

use App\Models\Laboratory;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Laboratory>
 */
class LaboratoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Lab '.fake()->unique()->words(3, true);

        return [
            'study_program_id' => StudyProgram::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'location' => 'Gedung '.fake()->randomElement(['A', 'B', 'C', 'D']).', Lantai '.fake()->numberBetween(1, 4),
            'head_name' => fake()->name(),
            'capacity' => fake()->numberBetween(16, 60),
            'image' => null,
        ];
    }
}
