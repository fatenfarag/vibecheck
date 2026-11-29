<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class AuditLogUpdateRequest extends FormRequest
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
            'actor_user_id' => ['nullable', 'integer', 'exists:Users,id'],
            'action' => ['required', 'string', 'max:150'],
            'subject_type' => ['nullable', 'string', 'max:255'],
            'subject_id' => ['nullable', 'integer', 'gt:0'],
            'metadata' => ['nullable', 'json'],
            'created_at' => ['required'],
        ];
    }
}
