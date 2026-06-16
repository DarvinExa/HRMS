<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $candidateId = $this->route('candidate');

        return [
            'full_name' => ['required', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:255', Rule::unique('candidates')->ignore($candidateId)],
            'phone' => ['nullable', 'string', 'max:20'],
            'resume_path' => ['nullable', 'string', 'max:255'],
            'current_company' => ['nullable', 'string', 'max:150'],
        ];
    }
}
