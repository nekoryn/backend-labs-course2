<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function create()
    {
        return view('pages.auth.signin');
    }

    public function registration(Request $request)
    {
        $validate_data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create($validate_data);

        return response()->json([
            'message' => 'Регистрация прошла успешно!',
            'user' => $user,
        ], 201);
    }
}
