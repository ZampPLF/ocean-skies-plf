<?php

namespace Database\Factories;

use App\Models\CrewMember;
use App\Models\PayrollEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PayrollEntry> */
class PayrollEntryFactory extends Factory
{
    protected $model = PayrollEntry::class;

    public function definition(): array
    {
        $grossPay = fake()->randomFloat(2, 2000, 15000);
        $taxRate = fake()->randomFloat(2, 10, 45);
        $taxAmount = round($grossPay * ($taxRate / 100), 2);

        return [
            'crew_member_id' => CrewMember::factory(),
            'month' => now()->format('Y-m'),
            'gross_pay' => $grossPay,
            'tax_amount' => $taxAmount,
            'net_pay' => round($grossPay - $taxAmount, 2),
        ];
    }
}
