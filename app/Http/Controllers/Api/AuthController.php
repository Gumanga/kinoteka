<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\RegistrationRequest;
use App\Http\Requests\TokenRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController
{
    public function register(RegistrationRequest $request)
    {
        $user = User::create($request->validated());

        return response()->json(['user' => $user, 'token' => $user->createToken('client')->plainTextToken], 201);
    }

    public function login(TokenRequest $request)
    {
        $data = $request->validated();
        $user = User::whereEmail($data['email'])->first();
        abort_unless($user && Hash::check($data['password'], $user->password), 401, 'Неверный email или пароль');
        abort_if($user->is_blocked, 403);

        return ['user' => $user, 'token' => $user->createToken('client')->plainTextToken];
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return ['message' => 'OK'];
    }
}
