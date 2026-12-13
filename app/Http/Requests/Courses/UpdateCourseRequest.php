<?php

namespace App\Http\Requests\Courses;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $courseId = $this->route('course')?->id;

        return [
            'training_program_id' => ['sometimes', 'required', 'integer', 'exists:training_programs,id'],
            'instructor_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
            'code' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('courses', 'code')->ignore($courseId)],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'competencies' => ['nullable', 'string'],
            'max_capacity' => ['sometimes', 'required', 'integer', 'min:1', 'max:500'],
            'start_date' => ['sometimes', 'required', 'date'],
            'end_date' => ['sometimes', 'required', 'date', 'after:start_date'],
            'status' => ['sometimes', 'string', Rule::in(Course::STATUSES)],
        ];
    }
}
