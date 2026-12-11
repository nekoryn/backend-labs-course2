<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('pages.auth.signin');
    }

    public function registration(Request $request): RedirectResponse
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

        return redirect()->route('login')
            ->with('success', 'Регистрация прошла успешно! Теперь вы можете войти.');
    }

    public function login(): View
    {
        return view('pages.auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Неверный email или пароль.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $token = $request->user()->createToken('auth_token');
        $request->session()->put('sanctum_token_id', $token->accessToken->getKey());

        return redirect()->route('home')
            ->with('success', 'Вы успешно вошли в систему.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $currentAccessToken = $request->user()->currentAccessToken();

        if ($currentAccessToken instanceof PersonalAccessToken) {
            $currentAccessToken->delete();
        } else {
            $request->user()->tokens()
                ->whereKey($request->session()->get('sanctum_token_id'))
                ->delete();
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Вы вышли из системы.');
    }
}
