<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_posting_id' => ['required', 'exists:job_postings,id'],
            'candidate_id' => ['required', 'exists:candidates,id'],
            'stage' => ['required', 'in:applied,screening,interview,offer,hired,rejected'],
            'applied_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
