<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Recipe;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'UserID' => $this->faker->numberBetween(1, 5),
            'Country' => $this->faker->country,
            'Name' => $this->faker->sentence(3),
            'Instructions' => $this->faker->paragraphs(3, true),
            'Time' => $this->faker->numberBetween(10, 120), // Time in minutes
            'Difficulty' => $this->faker->numberBetween(1, 5), // Difficulty level (assuming 1 to 5)
            'Picture' => $this->faker->imageUrl(), // Placeholder for picture URL
        ];
    }
}
