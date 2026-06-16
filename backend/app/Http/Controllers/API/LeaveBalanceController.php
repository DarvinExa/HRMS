<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeaveBalanceRequest;
use App\Http\Requests\UpdateLeaveBalanceRequest;
use App\Http\Resources\LeaveBalanceResource;
use App\Models\LeaveBalance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LeaveBalanceController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $leaveBalances = LeaveBalance::with(['employee', 'leaveType'])
            ->when($request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->input('employee_id')))
            ->when($request->filled('year'), fn ($q) => $q->where('year', $request->input('year')))
            ->when($request->filled('leave_type_id'), fn ($q) => $q->where('leave_type_id', $request->input('leave_type_id')))
            ->latest()
            ->paginate($request->input('per_page', 15));

        return LeaveBalanceResource::collection($leaveBalances);
    }

    public function store(StoreLeaveBalanceRequest $request): JsonResponse
    {
        $leaveBalance = LeaveBalance::create($request->validated());

        return response()->json([
            'message' => 'Leave balance created successfully.',
            'data' => new LeaveBalanceResource($leaveBalance->load(['employee', 'leaveType'])),
        ], 201);
    }

    public function show(LeaveBalance $leaveBalance): JsonResponse
    {
        return response()->json([
            'data' => new LeaveBalanceResource($leaveBalance->load(['employee', 'leaveType'])),
        ]);
    }

    public function update(UpdateLeaveBalanceRequest $request, LeaveBalance $leaveBalance): JsonResponse
    {
        $leaveBalance->update($request->validated());

        return response()->json([
            'message' => 'Leave balance updated successfully.',
            'data' => new LeaveBalanceResource($leaveBalance->load(['employee', 'leaveType'])),
        ]);
    }

    public function destroy(LeaveBalance $leaveBalance): JsonResponse
    {
        $leaveBalance->delete();

        return response()->json([
            'message' => 'Leave balance deleted successfully.',
        ]);
    }
}
