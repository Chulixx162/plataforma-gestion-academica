<?php

namespace App\Http\Requests\Apprentices;

use Illuminate\Foundation\Http\FormRequest;

class StoreApprenticeDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'document_name' => ['required', 'string', 'max:150'],
            'document_type' => ['required', 'string', 'max:80'],
            'file' => ['required_without:file_path', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
            'file_path' => ['required_without:file', 'string', 'max:255'],
        ];
    }
}
