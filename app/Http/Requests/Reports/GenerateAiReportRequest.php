<?php

namespace App\Http\Requests\Reports;

use App\Models\AiReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateAiReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'target_type' => ['required', 'string', Rule::in(AiReport::TARGET_TYPES)],
            'target_id' => ['required', 'integer', 'min:1'],
        ];
    }
}
