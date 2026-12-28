<?php

namespace Database\Factories;

use App\Models\SiteProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteProfile>
 */
class SiteProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'dean_name' => fake()->name(),
            'dean_photo' => null,
            'greeting' => fake()->paragraphs(2, true),
            'vision' => fake()->sentence(16),
            'mission' => implode("\n", fake()->sentences(3)),
        ];
    }
}
