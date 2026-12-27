<?php

namespace App\Http\Requests\Evaluations;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'weight_percentage' => ['required', 'numeric', 'min:0.01', 'max:100'],
            'max_score' => ['sometimes', 'numeric', 'min:1', 'max:5'],
            'evaluation_date' => ['required', 'date'],
        ];
    }
}
