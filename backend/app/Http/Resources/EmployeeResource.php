<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'employee_number' => $this->employee_number,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'birth_date' => $this->birth_date,
            'address' => $this->address,
            'national_id' => $this->national_id,
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'position' => new PositionResource($this->whenLoaded('position')),
            'manager' => new self($this->whenLoaded('manager')),
            'work_schedule' => new WorkScheduleResource($this->whenLoaded('workSchedule')),
            'employment_status' => $this->employment_status,
            'join_date' => $this->join_date,
            'resign_date' => $this->resign_date,
            'status' => $this->status,
            'basic_salary' => $this->basic_salary,
            'photo_path' => $this->photo_path,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
