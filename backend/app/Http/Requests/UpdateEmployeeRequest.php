<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee');

        return [
            'user_id' => ['nullable', 'exists:users,id'],
            'employee_number' => ['required', 'string', 'max:30', Rule::unique('employees')->ignore($employeeId)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('employees')->ignore($employeeId)],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', 'in:male,female'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'national_id' => ['nullable', 'string', 'max:30'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'manager_id' => ['nullable', 'exists:employees,id'],
            'work_schedule_id' => ['nullable', 'exists:work_schedules,id'],
            'employment_status' => ['required', 'in:permanent,contract,intern,probation'],
            'join_date' => ['required', 'date'],
            'resign_date' => ['nullable', 'date'],
            'status' => ['required', 'in:active,inactive,resigned'],
            'basic_salary' => ['nullable', 'numeric', 'min:0'],
            'photo_path' => ['nullable', 'string', 'max:255'],
        ];
    }
}
