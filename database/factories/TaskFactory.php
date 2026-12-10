<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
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
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'priority' => fake()->randomElement(['baixa', 'media', 'alta']),
            'status' => fake()->randomElement(['a_fazer', 'em_andamento', 'concluida']),
            'due_date' => fake()->optional()->date(),
            'attachment' => null,
        ];
    }
}
