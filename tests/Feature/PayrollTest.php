<?php

use App\Models\CrewMember;
use App\Models\PayrollEntry;
use App\Models\User;

it('requires authentication to access crew endpoints', function () {
    $this->getJson('/api/crew')->assertStatus(401);
    $this->postJson('/api/crew')->assertStatus(401);
});

it('requires authentication to access payroll endpoints', function () {
    $this->postJson('/api/payroll/run')->assertStatus(401);
    $this->getJson('/api/payroll/2025-06')->assertStatus(401);
});

it('can list active crew members', function () {
    $user = User::factory()->create();
    CrewMember::factory()->count(3)->create();
    CrewMember::factory()->create(['deleted_at' => now()]);

    $response = $this->actingAs($user)
        ->getJson('/api/crew');

    $response->assertOk()
        ->assertJsonCount(3, 'data');
});

it('can create a new crew member', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->postJson('/api/crew', [
            'name' => 'James Walker',
            'role' => 'Captain',
            'monthly_salary' => 12000.00,
            'tax_rate' => 30.00,
        ]);

    $response->assertStatus(201)
        ->assertJsonPath('data.name', 'James Walker')
        ->assertJsonPath('data.role', 'Captain');

    $this->assertDatabaseHas('crew_members', [
        'name' => 'James Walker',
        'role' => 'Captain',
    ]);
});

it('validates crew member creation input', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/crew', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'role', 'monthly_salary', 'tax_rate']);
});

it('validates tax rate is between 0 and 100', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/crew', [
            'name' => 'Test',
            'role' => 'Deckhand',
            'monthly_salary' => 5000,
            'tax_rate' => 150,
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['tax_rate']);
});

it('can run payroll for a given month', function () {
    $user = User::factory()->create();
    CrewMember::factory()->create([
        'name' => 'Captain Test',
        'monthly_salary' => 10000.00,
        'tax_rate' => 20.00,
    ]);

    $response = $this->actingAs($user)
        ->postJson('/api/payroll/run', ['month' => '2025-06']);

    $response->assertStatus(201)
        ->assertJsonPath('message', 'Payroll run successfully.');

    $this->assertDatabaseHas('payroll_entries', [
        'month' => '2025-06',
        'gross_pay' => 10000.00,
        'tax_amount' => 2000.00,
        'net_pay' => 8000.00,
    ]);
});

it('prevents duplicate payroll run for the same month', function () {
    $user = User::factory()->create();
    $crew = CrewMember::factory()->create();

    PayrollEntry::factory()->create([
        'crew_member_id' => $crew->id,
        'month' => '2025-06',
    ]);

    $response = $this->actingAs($user)
        ->postJson('/api/payroll/run', ['month' => '2025-06']);

    $response->assertStatus(422)
        ->assertJsonPath('message', "Payroll has already been run for {$crew->name} (ID: {$crew->id}) for month 2025-06.");
});

it('validates month format when running payroll', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->postJson('/api/payroll/run', ['month' => '2025-13'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['month']);

    $this->actingAs($user)
        ->postJson('/api/payroll/run', ['month' => 'invalid'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['month']);
});

it('can retrieve payroll entries for a specific month', function () {
    $user = User::factory()->create();
    $crew = CrewMember::factory()->create();

    PayrollEntry::factory()->create([
        'crew_member_id' => $crew->id,
        'month' => '2025-06',
    ]);

    PayrollEntry::factory()->create([
        'crew_member_id' => $crew->id,
        'month' => '2025-07',
    ]);

    $response = $this->actingAs($user)
        ->getJson('/api/payroll/2025-06');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.month', '2025-06');
});

it('returns empty collection for a month with no payroll', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->getJson('/api/payroll/2025-01');

    $response->assertOk()
        ->assertJsonCount(0, 'data');
});
