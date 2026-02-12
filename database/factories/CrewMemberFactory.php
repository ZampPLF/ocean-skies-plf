<?php

namespace Database\Factories;

use App\Models\CrewMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CrewMember> */
class CrewMemberFactory extends Factory
{
    protected $model = CrewMember::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => fake()->randomElement(['Captain', 'Engineer', 'Deckhand', 'Steward', 'First Mate']),
            'monthly_salary' => fake()->randomFloat(2, 2000, 15000),
            'tax_rate' => fake()->randomFloat(2, 10, 45),
        ];
    }
}
