<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Services\AuthService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use ApiResponseTrait;

    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * POST /api/auth/login
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login(
            $request->email,
            $request->password
        );

        return response()->json($result, $result['success'] ? 200 : 401);
    }

    /**
     * POST /api/auth/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $result = $this->authService->logout($request->user());

        return response()->json($result);
    }

    /**
     * GET /api/auth/me
     * Returns fields matching Flutter's UserModel:
     * id, name, email, phone, role, avatar, position, department, join_date, rating
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return $this->success([
            'id'         => $user->id,
            'name'       => $user->name,
            'email'      => $user->email,
            'phone'      => $user->phone,
            'role'       => $user->role,
            'avatar'     => $user->avatar
                                ? asset('storage/' . $user->avatar)
                                : null,
            'position'   => $user->position,   // uses accessor: falls back to jabatan
            'department' => $user->department,
            'join_date'  => $user->join_date?->toDateString(),
            'rating'     => $user->rating ?? 5.0,
            'status'     => $user->status,
            'no_rekening'=> $user->no_rekening,
            'bank_name'  => $user->bank_name,
        ], 'Data user berhasil diambil.');
    }

    /**
     * PUT /api/auth/profile
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $result = $this->authService->updateProfile(
            $request->user(),
            $request->validated()
        );

        return response()->json($result);
    }

    /**
     * PUT /api/auth/change-password
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $result = $this->authService->changePassword(
            $request->user(),
            $request->current_password,
            $request->new_password
        );

        return response()->json($result, $result['success'] ? 200 : 400);
    }
}
