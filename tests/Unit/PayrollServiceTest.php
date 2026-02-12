<?php

use App\Models\CrewMember;
use App\Services\PayrollService;

it('calculates gross pay equal to monthly salary', function () {
    $crew = new CrewMember([
        'monthly_salary' => 10000.00,
        'tax_rate' => 20.00,
    ]);

    $service = new PayrollService();
    $result = $service->calculate($crew);

    expect($result['gross_pay'])->toBe('10000.00');
});

it('calculates tax amount correctly', function () {
    $crew = new CrewMember([
        'monthly_salary' => 10000.00,
        'tax_rate' => 20.00,
    ]);

    $service = new PayrollService();
    $result = $service->calculate($crew);

    expect($result['tax_amount'])->toBe('2000.00');
});

it('calculates net pay as gross minus tax', function () {
    $crew = new CrewMember([
        'monthly_salary' => 10000.00,
        'tax_rate' => 20.00,
    ]);

    $service = new PayrollService();
    $result = $service->calculate($crew);

    expect($result['net_pay'])->toBe('8000.00');
});

it('handles zero tax rate', function () {
    $crew = new CrewMember([
        'monthly_salary' => 5000.00,
        'tax_rate' => 0.00,
    ]);

    $service = new PayrollService();
    $result = $service->calculate($crew);

    expect($result['gross_pay'])->toBe('5000.00')
        ->and($result['tax_amount'])->toBe('0.00')
        ->and($result['net_pay'])->toBe('5000.00');
});

it('handles 100 percent tax rate', function () {
    $crew = new CrewMember([
        'monthly_salary' => 5000.00,
        'tax_rate' => 100.00,
    ]);

    $service = new PayrollService();
    $result = $service->calculate($crew);

    expect($result['gross_pay'])->toBe('5000.00')
        ->and($result['tax_amount'])->toBe('5000.00')
        ->and($result['net_pay'])->toBe('0.00');
});

it('rounds tax to two decimal places', function () {
    $crew = new CrewMember([
        'monthly_salary' => 3333.33,
        'tax_rate' => 33.33,
    ]);

    $service = new PayrollService();
    $result = $service->calculate($crew);

    $expectedTax = round(3333.33 * (33.33 / 100), 2);
    $expectedNet = round(3333.33 - $expectedTax, 2);

    expect($result['tax_amount'])->toBe(number_format($expectedTax, 2, '.', ''))
        ->and($result['net_pay'])->toBe(number_format($expectedNet, 2, '.', ''));
});
