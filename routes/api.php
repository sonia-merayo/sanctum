<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    //POST /api/v1/register
    Route::post('/register', [AuthController::class, 'register']);
    //POST /api/v1/login
    Route::post('/login', [AuthController::class, 'login']);

    // Rutas protegidas por token
    Route::middleware('auth:sanctum')->group(function () {

        //GET /api/v1/me
        Route::get('/me', [AuthController::class, 'me']);
        //POST /api/v1/logout
        Route::post('/logout', [AuthController::class, 'logout']);
        //POST /api/v1/logout-all
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);

        // Solo admin:
        //GET /api/v1/admin/dashboard
        Route::get('/admin/dashboard', function () {
            return response()->json(['message' => 'Zona admin']);
        })->middleware('role:admin');

        // Admin o teacher:
        //GET /api/v1/teacher-or-admin
        Route::get('/teacher-or-admin', function () {
            return response()->json(['message' => 'Zona admin/teacher']);
        })->middleware('role:admin|teacher');

    });
});
