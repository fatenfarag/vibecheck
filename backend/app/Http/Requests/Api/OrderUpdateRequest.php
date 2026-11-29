<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class OrderUpdateRequest extends FormRequest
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
            'attendee_user_id' => ['required', 'integer', 'exists:Users,id'],
            'order_number' => ['required', 'string', 'max:40', 'unique:orders,order_number'],
            'status' => ['required', 'in:pending,paid,failed,expired'],
            'total_amount' => ['required', 'numeric', 'between:-9999999999.99,9999999999.99'],
            'reservation_expires_at' => ['nullable'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'paid_at' => ['nullable'],
        ];
    }
}
