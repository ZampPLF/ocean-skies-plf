<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PayrollEntryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'crew_member_id' => $this->crew_member_id,
            'crew_member' => new CrewMemberResource($this->whenLoaded('crewMember')),
            'month' => $this->month,
            'gross_pay' => $this->gross_pay,
            'tax_amount' => $this->tax_amount,
            'net_pay' => $this->net_pay,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
