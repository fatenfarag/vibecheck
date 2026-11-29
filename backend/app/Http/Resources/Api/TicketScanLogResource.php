<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketScanLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'event_id' => $this->event_id,
            'ticket_id' => $this->ticket_id,
            'gate_staff_user_id' => $this->gate_staff_user_id,
            'outcome' => $this->outcome,
            'failure_reason' => $this->failure_reason,
            'scanned_at' => $this->scanned_at,
        ];
    }
}
