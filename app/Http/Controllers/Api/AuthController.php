<?php

namespace App\Http\Controllers\Api;

use App\Enums\EmployeeStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Services\AuditService;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected AuthService $authService,
    ) {}

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        if (! $this->authService->attempt($request->input('login'), $request->input('password'))) {
            throw ValidationException::withMessages([
                'login' => ['Invalid credentials.'],
            ]);
        }

        $user = Auth::user();

        if ($user->employee_status === EmployeeStatus::Inactive) {
            Auth::logout();
            throw ValidationException::withMessages([
                'login' => ['Your account is inactive.'],
            ]);
        }

        $token = $user->createToken('spa')->plainTextToken;
        $this->auditService->logLogin($user->id);

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user->load(['region', 'zone', 'district'])),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->auditService->logLogout();
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logged out']);
    }

    public function user(Request $request): UserResource
    {
        return new UserResource($request->user()->load(['region', 'zone', 'district']));
    }
}
