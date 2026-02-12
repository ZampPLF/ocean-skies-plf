<?php

namespace App\Services;

use App\Models\CrewMember;
use App\Models\PayrollEntry;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    /**
     * Calculate payroll figures for a crew member.
     *
     * @return array{gross_pay: string, tax_amount: string, net_pay: string}
     */
    public function calculate(CrewMember $crewMember): array
    {
        $grossPay = (float) $crewMember->monthly_salary;
        $taxAmount = round($grossPay * ((float) $crewMember->tax_rate / 100), 2);
        $netPay = round($grossPay - $taxAmount, 2);

        return [
            'gross_pay' => number_format($grossPay, 2, '.', ''),
            'tax_amount' => number_format($taxAmount, 2, '.', ''),
            'net_pay' => number_format($netPay, 2, '.', ''),
        ];
    }

    /**
     * Run payroll for all active crew members for a given month.
     *
     * @return Collection<int, PayrollEntry>
     *
     * @throws \InvalidArgumentException
     */
    public function runForMonth(string $month): Collection
    {
        $this->validateMonth($month);

        return DB::transaction(function () use ($month) {
            $crewMembers = CrewMember::all();

            if ($crewMembers->isEmpty()) {
                throw new \RuntimeException('No active crew members found.');
            }

            $entries = new Collection();

            foreach ($crewMembers as $crewMember) {
                $exists = PayrollEntry::where('crew_member_id', $crewMember->id)
                    ->where('month', $month)
                    ->exists();

                if ($exists) {
                    throw new \InvalidArgumentException(
                        "Payroll has already been run for {$crewMember->name} (ID: {$crewMember->id}) for month {$month}."
                    );
                }

                $figures = $this->calculate($crewMember);

                $entries->push(
                    PayrollEntry::create([
                        'crew_member_id' => $crewMember->id,
                        'month' => $month,
                        ...$figures,
                    ])
                );
            }

            return $entries;
        });
    }

    /**
     * Validate that the month string is in YYYY-MM format.
     */
    private function validateMonth(string $month): void
    {
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            throw new \InvalidArgumentException("Invalid month format: {$month}. Expected YYYY-MM.");
        }
    }
}
