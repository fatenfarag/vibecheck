<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class OrderItemUpdateRequest extends FormRequest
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
            'ticket_type_id' => ['required', 'integer', 'exists:TicketTypes,id'],
            'quantity' => ['required', 'integer', 'gt:0'],
            'unit_price' => ['required', 'numeric', 'between:-9999999999.99,9999999999.99'],
            'line_total' => ['required', 'numeric', 'between:-9999999999.99,9999999999.99'],
        ];
    }
}
