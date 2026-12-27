<?php

namespace App\Http\Requests\TrainingPrograms;

use App\Models\TrainingProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTrainingProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $programId = $this->route('trainingProgram')?->id;

        return [
            'code' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('training_programs', 'code')->ignore($programId)],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'level' => ['sometimes', 'required', 'string', Rule::in(TrainingProgram::LEVELS)],
            'duration_months' => ['sometimes', 'required', 'integer', 'min:1', 'max:120'],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
