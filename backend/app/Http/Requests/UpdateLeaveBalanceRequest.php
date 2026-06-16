<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeaveBalanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'year' => ['required', 'integer', 'min:2000', 'max:2099'],
            'quota' => ['required', 'integer', 'min:0'],
            'used' => ['nullable', 'integer', 'min:0'],
            'remaining' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
