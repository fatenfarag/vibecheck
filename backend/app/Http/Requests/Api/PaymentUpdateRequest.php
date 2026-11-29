<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class PaymentUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'exists:Orders,id'],
            'gateway' => ['required', 'string', 'max:100'],
            'environment' => ['required', 'in:test'],
            'gateway_payment_id' => ['nullable', 'string', 'max:255'],
            'gateway_event_id' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:pending,succeeded,failed,expired'],
            'amount' => ['required', 'numeric', 'between:-9999999999.99,9999999999.99'],
            'currency' => ['required', 'string', 'max:3'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'failure_code' => ['nullable', 'string', 'max:100'],
            'failure_message' => ['nullable', 'string', 'max:500'],
            'paid_at' => ['nullable'],
        ];
    }
}
