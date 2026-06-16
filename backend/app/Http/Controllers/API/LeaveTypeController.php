<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\LeaveType;
use Illuminate\Http\JsonResponse;

class LeaveTypeController extends Controller
{
    /**
     * Daftar jenis cuti untuk mengisi pilihan pada form pengajuan cuti.
     * Read-only dan boleh diakses semua user terautentikasi.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => LeaveType::orderBy('name')->get(['id', 'name', 'default_quota', 'is_paid']),
        ]);
    }
}
