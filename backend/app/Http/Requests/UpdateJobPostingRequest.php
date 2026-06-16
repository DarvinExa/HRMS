<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJobPostingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'employment_type' => ['required', 'in:full_time,part_time,contract,intern'],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:open,closed,draft'],
            'posted_at' => ['nullable', 'date'],
            'closed_at' => ['nullable', 'date', 'after_or_equal:posted_at'],
        ];
    }
}
