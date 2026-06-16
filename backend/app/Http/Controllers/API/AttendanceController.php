<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttendanceRequest;
use App\Http\Requests\UpdateAttendanceRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    /**
     * Zona waktu standar absensi (WIB). Waktu selalu diambil dari server
     * sehingga seragam dan tidak bisa dimanipulasi dari sisi klien.
     */
    private const TIMEZONE = 'Asia/Jakarta';

    public function index(Request $request): AnonymousResourceCollection
    {
        // Karyawan hanya melihat absensinya sendiri; admin melihat semua
        // (boleh difilter per karyawan).
        $user = $request->user();
        $isAdmin = $user->hasRole('admin');
        $ownEmployeeId = $user->employee?->id;

        $attendances = Attendance::with(['employee'])
            ->when(! $isAdmin, fn ($q) => $q->where('employee_id', $ownEmployeeId))
            ->when($isAdmin && $request->filled('employee_id'), fn ($q) => $q->where('employee_id', $request->input('employee_id')))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('date', $request->input('date')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('date', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('date', '<=', $request->input('date_to')))
            ->latest('date')
            ->paginate($request->input('per_page', 15));

        return AttendanceResource::collection($attendances);
    }

    /**
     * Absensi hari ini untuk user yang sedang login (self-service).
     */
    public function today(Request $request): JsonResponse
    {
        $employee = $request->user()?->employee;
        if (! $employee) {
            return response()->json(['data' => null]);
        }

        $date = now()->setTimezone(self::TIMEZONE)->format('Y-m-d');
        $attendance = Attendance::with('employee')
            ->where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->first();

        return response()->json([
            'data' => $attendance ? new AttendanceResource($attendance) : null,
        ]);
    }

    /**
     * Check-in: waktu diambil dari server (WIB).
     */
    public function checkIn(Request $request): JsonResponse
    {
        $employee = $request->user()?->employee;
        if (! $employee) {
            return response()->json([
                'message' => 'Akun Anda belum tertaut ke data karyawan.',
            ], 422);
        }

        $wib = now()->setTimezone(self::TIMEZONE);
        $date = $wib->format('Y-m-d');

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->first();

        if ($attendance && $attendance->check_in) {
            return response()->json([
                'message' => 'Anda sudah check-in hari ini.',
            ], 422);
        }

        if (! $attendance) {
            $attendance = new Attendance();
            $attendance->employee_id = $employee->id;
            $attendance->date = $date;
        }

        // Tentukan status otomatis: 'late' jika melewati jam masuk + toleransi
        // sesuai jadwal kerja karyawan. Tanpa jadwal kerja dianggap 'present'.
        $status = 'present';
        $lateMinutes = 0;
        $schedule = $employee->workSchedule;
        if ($schedule && $schedule->start_time) {
            $scheduledStart = Carbon::parse($date.' '.$schedule->start_time, self::TIMEZONE);
            $tolerance = (int) ($schedule->late_tolerance_minutes ?? 0);
            $deadline = $scheduledStart->copy()->addMinutes($tolerance);

            if ($wib->greaterThan($scheduledStart)) {
                $lateMinutes = (int) $scheduledStart->diffInMinutes($wib);
            }
            if ($wib->greaterThan($deadline)) {
                $status = 'late';
            }
        }

        $attendance->check_in = $wib->format('Y-m-d H:i:s');
        $attendance->status = $status;
        $attendance->late_minutes = $lateMinutes;
        $attendance->save();

        return response()->json([
            'message' => 'Check-in tercatat.',
            'data' => new AttendanceResource($attendance->load('employee')),
        ], 201);
    }

    /**
     * Check-out: waktu diambil dari server (WIB).
     */
    public function checkOut(Request $request): JsonResponse
    {
        $employee = $request->user()?->employee;
        if (! $employee) {
            return response()->json([
                'message' => 'Akun Anda belum tertaut ke data karyawan.',
            ], 422);
        }

        $wib = now()->setTimezone(self::TIMEZONE);
        $date = $wib->format('Y-m-d');

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->first();

        if (! $attendance || ! $attendance->check_in) {
            return response()->json([
                'message' => 'Anda belum check-in hari ini.',
            ], 422);
        }

        if ($attendance->check_out) {
            return response()->json([
                'message' => 'Anda sudah check-out hari ini.',
            ], 422);
        }

        $attendance->check_out = $wib->format('Y-m-d H:i:s');
        $attendance->save();

        return response()->json([
            'message' => 'Check-out tercatat.',
            'data' => new AttendanceResource($attendance->load('employee')),
        ]);
    }

    public function store(StoreAttendanceRequest $request): JsonResponse
    {
        $attendance = Attendance::create($request->validated());

        return response()->json([
            'message' => 'Attendance recorded successfully.',
            'data' => new AttendanceResource($attendance->load(['employee'])),
        ], 201);
    }

    public function show(Attendance $attendance): JsonResponse
    {
        return response()->json([
            'data' => new AttendanceResource($attendance->load(['employee'])),
        ]);
    }

    public function update(UpdateAttendanceRequest $request, Attendance $attendance): JsonResponse
    {
        $attendance->update($request->validated());

        return response()->json([
            'message' => 'Attendance updated successfully.',
            'data' => new AttendanceResource($attendance->load(['employee'])),
        ]);
    }

    public function destroy(Attendance $attendance): JsonResponse
    {
        $attendance->delete();

        return response()->json([
            'message' => 'Attendance deleted successfully.',
        ]);
    }
}
