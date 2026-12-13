<?php

namespace App\Http\Requests\Apprentices;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApprenticeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $apprenticeId = $this->route('apprentice')?->id;

        return [
            'document_type' => ['sometimes', 'required', 'string', 'max:20'],
            'document_number' => ['sometimes', 'required', 'string', 'max:30', Rule::unique('users', 'document_number')->ignore($apprenticeId)],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($apprenticeId)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'string', Rule::in(User::STATUSES)],
        ];
    }
}
