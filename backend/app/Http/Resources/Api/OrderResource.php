<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'attendee_user_id' => $this->attendee_user_id,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'total_amount' => $this->total_amount,
            'reservation_expires_at' => $this->reservation_expires_at,
            'idempotency_key' => $this->idempotency_key,
            'paid_at' => $this->paid_at,
            'payments' => PaymentCollection::make($this->whenLoaded('payments')),
        ];
    }
}
