<?php

namespace App\Services\Api\V1;

use App\Models\User;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    public function register(array $data): array
    {
        $salt = App::environment('DB_PASSWORD_SALT');
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($salt.$data['password']),
        ]);

        // Rol por defecto
        $user->assignRole('teacher');
        return  [$user];
    }
    public function login(array $data): array
    {
        $salt = App::environment('DB_PASSWORD_SALT');
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($salt . $data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales no son correctas.'],
            ]);
        }
        $token = $user->createToken('api-token-v1')->plainTextToken;
        return [
            'user' => $user,
            'token' => $token,
        ];
    }
    /**
     * Logout del token actual.
     */
    public function logout(User $user): void
    {
        /** @var PersonalAccessToken|null $token */
        $token = $user->currentAccessToken();
        if ($token) {
            $token->delete();
        }
    }
    /**
     * Logout de todos los tokens del usuario.
     */
    public function logoutAll(User $user): void
    {
        $user->tokens()->delete();
    }
}
