<?php

namespace Database\Seeders;

use App\Models\CrewMember;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        CrewMember::factory()->create([
            'name' => 'James Walker',
            'role' => 'Captain',
            'monthly_salary' => 12000.00,
            'tax_rate' => 30.00,
        ]);

        CrewMember::factory()->create([
            'name' => 'Laura Ware',
            'role' => 'Engineer',
            'monthly_salary' => 8500.00,
            'tax_rate' => 25.00,
        ]);

        CrewMember::factory()->create([
            'name' => 'Kevin Hubble',
            'role' => 'Deckhand',
            'monthly_salary' => 4000.00,
            'tax_rate' => 15.00,
        ]);
    }
}
