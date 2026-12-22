<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function create(): Response
    {
        return response([]);
    }

    public function registration(Request $request): Response
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $readerRole = Role::where('name', Role::READER)->firstOrFail();

        User::create([
            ...$validated,
            'role_id' => $readerRole->id,
        ]);

        return response(['success' => 'Регистрация прошла успешно! Теперь вы можете войти.']);
    }

    public function login(): Response
    {
        return response([]);
    }

    public function authenticate(Request $request): Response
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return response([
                'errors' => ['email' => 'Неверный email или пароль.'],
            ], 401);
        }

        $token = $request->user()->createToken('auth_token');

        return response([
            'success' => 'Вы успешно вошли в систему.',
            'token' => $token->plainTextToken,
        ]);
    }

    public function logout(Request $request): Response
    {
        $currentAccessToken = $request->user()->currentAccessToken();

        if ($currentAccessToken instanceof PersonalAccessToken) {
            $currentAccessToken->delete();
        }

        return response(['success' => 'Вы вышли из системы.']);
    }
}
