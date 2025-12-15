<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Http\Resources\Api\V1\AuthResource;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\Services\Api\V1\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function register(RegisterRequest $request)
    {
        // Datos ya validados
        $data = $request->validated();

        $user = $this->authService->register($data);
        // Usamos AuthResource para definir el JSON de respuesta
        return response()->json(new UserResource($user), 201);

    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        $result = $this->authService->login($data);
        return response()->json(new AuthResource($result), 200);
    }

    // GET /api/v1/me
    public function me(Request $request)
    {
        // Aquí devolvemos solo el usuario autenticado, formateado por UserResource
        return response()->json(new UserResource($request->user()), 200);
    }

    // POST /api/v1/logout
    public function logout(Request $request)
    {
        $this->authService->logout($request->user());
        return response()->json([
            'message' => 'Sesión cerrada',
        ],200);
    }

    // POST /api/v1/logout-all
    public function logoutAll(Request $request)
    {
        $this->authService->logoutAll($request->user());
        return response()->json([
            'message' => 'Todos los tokens han sido revocados',
        ], 200);
    }
}
