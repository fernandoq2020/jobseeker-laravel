<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employer_id' => Employer::factory(),
            'title'=> fake()->jobTitle,
            'salary' => fake()->randomElement(['$50,000 AUD', '$45,000 AUD', '$75,000 AUD']),
            'location' => 'remote',
            'schedule' => 'Full Time',
            'url' => fake()->url,
            'featured' => false
        ];
    }
}
