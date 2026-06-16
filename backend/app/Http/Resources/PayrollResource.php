<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PayrollResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employee' => new EmployeeResource($this->whenLoaded('employee')),
            'period_month' => $this->period_month,
            'period_year' => $this->period_year,
            'basic_salary' => $this->basic_salary,
            'total_earnings' => $this->total_earnings,
            'total_deductions' => $this->total_deductions,
            'overtime_pay' => $this->overtime_pay,
            'gross_salary' => $this->gross_salary,
            'net_salary' => $this->net_salary,
            'status' => $this->status,
            'paid_at' => $this->paid_at,
            'payslip_path' => $this->payslip_path,
            'details' => PayrollDetailResource::collection($this->whenLoaded('details')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
