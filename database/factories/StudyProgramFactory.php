<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $baseName = fake()->randomElement([
            'Teknik Informatika',
            'Teknik Elektro',
            'Teknik Sipil',
            'Teknik Mesin',
            'Teknik Industri',
            'Arsitektur',
        ]);
        $name = $baseName.' '.fake()->unique()->numberBetween(1, 999999);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'degree' => 'S1',
            'description' => fake()->paragraph(),
            'image' => null,
        ];
    }
}
