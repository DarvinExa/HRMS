<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeaveRequestResource;
use App\Models\LeaveRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Carbon;

class LeaveRequestController extends Controller
{
    /**
     * Daftar pengajuan cuti.
     * - Admin: melihat semua pengajuan (boleh difilter per karyawan).
     * - Karyawan: hanya melihat pengajuan cutinya sendiri.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('admin');
        $ownEmployeeId = $user->employee?->id;

        $leaveRequests = LeaveRequest::with(['employee', 'leaveType', 'approver'])
            ->when(! $isAdmin, fn ($q) => $q->where('employee_id', $ownEmployeeId))
            ->when($isAdmin && $request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->input('employee_id')))
            ->when($request->filled('leave_type_id'), fn ($q) => $q->where('leave_type_id', $request->input('leave_type_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('start_date', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('end_date', '<=', $request->input('date_to')))
            ->latest()
            ->paginate($request->input('per_page', 15));

        return LeaveRequestResource::collection($leaveRequests);
    }

    /**
     * Karyawan mengajukan cuti untuk dirinya sendiri.
     * employee_id, total_days, dan status ditentukan oleh server (bukan dari klien),
     * sehingga form cukup mengirim leave_type_id, start_date, end_date, dan reason.
     */
    public function store(Request $request): JsonResponse
    {
        $employee = $request->user()?->employee;
        if (! $employee) {
            return response()->json([
                'message' => 'Akun Anda belum tertaut ke data karyawan.',
            ], 422);
        }

        $validated = $request->validate([
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string'],
        ]);

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $totalDays = (int) $start->diffInDays($end) + 1;

        $leaveRequest = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type_id' => $validated['leave_type_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'total_days' => $totalDays,
            'reason' => $validated['reason'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Leave request created successfully.',
            'data' => new LeaveRequestResource($leaveRequest->load(['employee', 'leaveType'])),
        ], 201);
    }

    public function show(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $user = $request->user();
        if (! $user->hasRole('admin') && $leaveRequest->employee_id !== $user->employee?->id) {
            return response()->json(['message' => 'Tidak diizinkan.'], 403);
        }

        return response()->json([
            'data' => new LeaveRequestResource($leaveRequest->load(['employee', 'leaveType', 'approver'])),
        ]);
    }

    /**
     * Persetujuan / penolakan cuti — hanya admin (route dilindungi middleware admin).
     */
    public function update(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,cancelled'],
            'rejection_reason' => ['nullable', 'string'],
        ]);

        $data = ['status' => $validated['status']];

        if ($validated['status'] === 'approved') {
            $data['approved_by'] = $request->user()->employee?->id;
            $data['approved_at'] = now();
            $data['rejection_reason'] = null;
        }

        if ($validated['status'] === 'rejected') {
            $data['rejection_reason'] = $validated['rejection_reason'] ?? null;
            $data['approved_by'] = null;
            $data['approved_at'] = null;
        }

        $leaveRequest->update($data);

        return response()->json([
            'message' => 'Leave request updated successfully.',
            'data' => new LeaveRequestResource($leaveRequest->load(['employee', 'leaveType', 'approver'])),
        ]);
    }

    public function destroy(LeaveRequest $leaveRequest): JsonResponse
    {
        $leaveRequest->delete();

        return response()->json([
            'message' => 'Leave request deleted successfully.',
        ]);
    }
}
