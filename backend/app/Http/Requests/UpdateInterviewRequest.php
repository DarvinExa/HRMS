<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'application_id' => ['required', 'exists:applications,id'],
            'interviewer_id' => ['nullable', 'exists:employees,id'],
            'scheduled_at' => ['required', 'date'],
            'type' => ['required', 'in:hr,technical,user,final'],
            'result' => ['required', 'in:pending,passed,failed'],
            'feedback' => ['nullable', 'string'],
        ];
    }
}
