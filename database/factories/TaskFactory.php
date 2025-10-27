<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class TaskFactory extends Factory
{
    public function definition(): array
    {
        $statuses = ['pending', 'in_progress', 'done'];
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->optional()->paragraph(),
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}
