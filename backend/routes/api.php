<?php

use App\Http\Controllers\API\ApplicationController;
use App\Http\Controllers\API\AttendanceController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CandidateController;
use App\Http\Controllers\API\DepartmentController;
use App\Http\Controllers\API\EmployeeController;
use App\Http\Controllers\API\EmployeeDocumentController;
use App\Http\Controllers\API\InterviewController;
use App\Http\Controllers\API\JobPostingController;
use App\Http\Controllers\API\LeaveBalanceController;
use App\Http\Controllers\API\LeaveRequestController;
use App\Http\Controllers\API\LeaveTypeController;
use App\Http\Controllers\API\PayrollController;
use App\Http\Controllers\API\PositionController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public auth routes
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);

    // Protected auth routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);
    });

    // Self-service: semua user terautentikasi
    Route::middleware('auth:sanctum')->group(function () {
        // Absensi sendiri
        Route::get('attendances/today', [AttendanceController::class, 'today']);
        Route::post('attendances/check-in', [AttendanceController::class, 'checkIn']);
        Route::post('attendances/check-out', [AttendanceController::class, 'checkOut']);
        Route::apiResource('attendances', AttendanceController::class);

        // Cuti: karyawan boleh melihat & mengajukan cuti sendiri
        Route::get('leave-types', [LeaveTypeController::class, 'index']);
        Route::get('leave-requests', [LeaveRequestController::class, 'index']);
        Route::post('leave-requests', [LeaveRequestController::class, 'store']);
        Route::get('leave-requests/{leaveRequest}', [LeaveRequestController::class, 'show']);

        // Penggajian: karyawan boleh melihat slip gajinya sendiri (read-only)
        Route::get('payrolls', [PayrollController::class, 'index']);
    });

    // Admin-only: manajemen data karyawan & HR
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::apiResource('employees', EmployeeController::class);
        Route::apiResource('departments', DepartmentController::class);
        Route::apiResource('positions', PositionController::class);
        Route::apiResource('employee-documents', EmployeeDocumentController::class);
        Route::apiResource('leave-balances', LeaveBalanceController::class);

        // Persetujuan / penolakan & penghapusan cuti (hanya admin)
        Route::match(['put', 'patch'], 'leave-requests/{leaveRequest}', [LeaveRequestController::class, 'update']);
        Route::delete('leave-requests/{leaveRequest}', [LeaveRequestController::class, 'destroy']);

        // Pemrosesan payroll (hanya admin)
        Route::get('payrolls/{payroll}', [PayrollController::class, 'show']);
        Route::post('payrolls', [PayrollController::class, 'store']);
        Route::match(['put', 'patch'], 'payrolls/{payroll}', [PayrollController::class, 'update']);
        Route::delete('payrolls/{payroll}', [PayrollController::class, 'destroy']);

        Route::apiResource('job-postings', JobPostingController::class);
        Route::apiResource('applications', ApplicationController::class);
        Route::apiResource('interviews', InterviewController::class);
        Route::apiResource('candidates', CandidateController::class);
    });
});
