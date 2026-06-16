<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePayrollRequest;
use App\Http\Requests\UpdatePayrollRequest;
use App\Http\Resources\PayrollResource;
use App\Models\Payroll;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PayrollController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        // Karyawan hanya melihat slip gajinya sendiri; admin melihat semua.
        $user = $request->user();
        $isAdmin = $user->hasRole('admin');
        $ownEmployeeId = $user->employee?->id;

        $payrolls = Payroll::with(['employee'])
            ->when(! $isAdmin, fn ($q) => $q->where('employee_id', $ownEmployeeId))
            ->when($isAdmin && $request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->input('employee_id')))
            ->when($request->filled('period_month'), fn ($q) => $q->where('period_month', $request->input('period_month')))
            ->when($request->filled('period_year'), fn ($q) => $q->where('period_year', $request->input('period_year')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest()
            ->paginate($request->input('per_page', 15));

        return PayrollResource::collection($payrolls);
    }

    public function store(StorePayrollRequest $request): JsonResponse
    {
        $payroll = Payroll::create($request->validated());

        return response()->json([
            'message' => 'Payroll created successfully.',
            'data' => new PayrollResource($payroll->load(['employee'])),
        ], 201);
    }

    public function show(Payroll $payroll): JsonResponse
    {
        return response()->json([
            'data' => new PayrollResource($payroll->load(['employee', 'details'])),
        ]);
    }

    public function update(Request $request, Payroll $payroll): JsonResponse
    {
        // Izinkan update sebagian (mis. hanya 'status' dari tombol slip),
        // sehingga tidak perlu mengirim ulang seluruh field payroll.
        $validated = $request->validate([
            'employee_id' => ['sometimes', 'exists:employees,id'],
            'period_month' => ['sometimes', 'integer', 'min:1', 'max:12'],
            'period_year' => ['sometimes', 'integer', 'min:2000', 'max:2099'],
            'basic_salary' => ['sometimes', 'numeric', 'min:0'],
            'total_earnings' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'total_deductions' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'overtime_pay' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'gross_salary' => ['sometimes', 'numeric', 'min:0'],
            'net_salary' => ['sometimes', 'numeric', 'min:0'],
            'status' => ['sometimes', 'in:draft,processed,paid'],
            'paid_at' => ['nullable', 'date'],
            'payslip_path' => ['nullable', 'string', 'max:255'],
        ]);

        // Saat ditandai 'paid', isi paid_at otomatis bila belum ada.
        if (($validated['status'] ?? null) === 'paid' && empty($validated['paid_at']) && ! $payroll->paid_at) {
            $validated['paid_at'] = now();
        }

        $payroll->update($validated);

        return response()->json([
            'message' => 'Payroll updated successfully.',
            'data' => new PayrollResource($payroll->load(['employee', 'details'])),
        ]);
    }

    public function destroy(Payroll $payroll): JsonResponse
    {
        $payroll->delete();

        return response()->json([
            'message' => 'Payroll deleted successfully.',
        ]);
    }
}
