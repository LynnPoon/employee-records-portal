<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'position' => fake()->jobTitle(),
            'department_id' => \App\Models\Department::inRandomOrder()->first()->id ?? \App\Models\Department::factory(),
            'employment_type' => fake()->randomElement(['Full-Time', 'Part-Time']),
            'contract_type' => fake()->randomElement(['Permanent', 'Contract', 'Intern']),
            'status' => fake()->randomElement(['Active', 'On-Leave', 'Terminated']),
            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'date_of_employment' => fake()->dateTimeBetween('-10 years', 'now')->format('Y-m-d'),
            'salary' => fake()->randomFloat(2, 30000, 120000),
            'phone' => '+1 (' . fake()->numerify('###') . ') ' . fake()->numerify('###') . '-' . fake()->numerify('####'),
            'user_id' => null,
        ];
    }
}
