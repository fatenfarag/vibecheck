<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'gateway' => $this->gateway,
            'environment' => $this->environment,
            'gateway_payment_id' => $this->gateway_payment_id,
            'gateway_event_id' => $this->gateway_event_id,
            'status' => $this->status,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'idempotency_key' => $this->idempotency_key,
            'failure_code' => $this->failure_code,
            'failure_message' => $this->failure_message,
            'paid_at' => $this->paid_at,
        ];
    }
}
