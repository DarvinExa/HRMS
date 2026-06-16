<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'document_type' => ['required', 'string', 'max:100'],
            'file_path' => ['required', 'string', 'max:255'],
            'expired_at' => ['nullable', 'date'],
        ];
    }
}
