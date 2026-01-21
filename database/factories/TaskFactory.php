<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\User;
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
            'project_id' => Project::factory(),
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'phase' => fake()->optional()->randomElement(['Design', 'Development', 'Testing', 'Deployment']),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'status' => fake()->randomElement(['todo', 'doing', 'review', 'done']),
            'assignee_id' => fake()->optional()->randomElement([null, User::factory()]),
            'start_date' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
            'due_date' => fake()->optional()->dateTimeBetween('now', '+2 months'),
            'progress' => fake()->numberBetween(0, 100),
            'notes' => fake()->optional()->paragraph(),
            'is_client_visible' => fake()->boolean(30),
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }

    public function todo(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'todo',
            'progress' => 0,
        ]);
    }

    public function doing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'doing',
            'progress' => fake()->numberBetween(10, 70),
        ]);
    }

    public function review(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'review',
            'progress' => fake()->numberBetween(80, 95),
        ]);
    }

    public function done(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'done',
            'progress' => 100,
        ]);
    }

    public function clientVisible(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_client_visible' => true,
        ]);
    }
}
