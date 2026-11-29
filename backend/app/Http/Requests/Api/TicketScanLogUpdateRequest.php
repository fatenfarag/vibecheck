<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class TicketScanLogUpdateRequest extends FormRequest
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
            'event_id' => ['required', 'integer', 'exists:Events,id'],
            'ticket_id' => ['nullable', 'integer', 'exists:Tickets,id'],
            'gate_staff_user_id' => ['required', 'integer', 'exists:Users,id'],
            'outcome' => ['required', 'in:valid,invalid,used'],
            'failure_reason' => ['nullable', 'string', 'max:100'],
            'scanned_at' => ['required'],
        ];
    }
}
