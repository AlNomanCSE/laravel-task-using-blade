<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'           => fake()->sentence(4),
            'descritption'    => fake()->paragraph(1),
            'long_descritption' => fake()->paragraphs(3, true),
            'completed'       => fake()->boolean(20),
        ];
    }
}
