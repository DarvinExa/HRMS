<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
            ]);

            // Role default untuk pendaftar baru
            $user->assignRole('employee');

            // Buat data Karyawan tertaut agar akun baru muncul di daftar Karyawan
            $parts = preg_split('/\s+/', trim((string) $request->input('name')), 2);
            Employee::create([
                'user_id' => $user->id,
                'employee_number' => 'EMP'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
                'first_name' => $parts[0] ?? $request->input('name'),
                'last_name' => $parts[1] ?? null,
                'email' => $user->email,
                'employment_status' => 'permanent',
                'join_date' => now()->toDateString(),
                'status' => 'active',
            ]);

            return $user;
        });

        $user->refresh();
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully.',
            'data' => [
                'user' => new UserResource($user->load('employee')),
                'token' => $token,
            ],
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account is inactive.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'data' => [
                'user' => new UserResource($user->load('employee')),
                'token' => $token,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('employee');

        return response()->json([
            'message' => 'User profile retrieved successfully.',
            'data' => new UserResource($user),
        ]);
    }
}
