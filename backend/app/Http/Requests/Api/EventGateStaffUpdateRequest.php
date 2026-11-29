<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class EventGateStaffUpdateRequest extends FormRequest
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
            'user_id' => ['required', 'integer', 'exists:Users,id'],
            'assigned_by_user_id' => ['nullable', 'integer', 'exists:Users,id'],
            'created_at' => ['required'],
        ];
    }
}
