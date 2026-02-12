<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'crew_member_id',
        'month',
        'gross_pay',
        'tax_amount',
        'net_pay',
    ];

    protected function casts(): array
    {
        return [
            'gross_pay' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'net_pay' => 'decimal:2',
        ];
    }

    public function crewMember(): BelongsTo
    {
        return $this->belongsTo(CrewMember::class);
    }
}
