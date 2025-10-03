<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthUserRequest;
use App\Http\Requests\LoginUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use function PHPUnit\Framework\throwException;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(LoginUserRequest $request) {
        $request->validated($request->all());

        $user = User::where('email', $request->email)->first();

        if(Hash::check($request->password, $user->password)) {
            return response()->json([
            'token' => $user->createToken(time())->plainTextToken
            ]);
        }

        throw ValidationException::withMessages([
            'email' => 'Email ou mot de passe incorrect'
        ]);
    }

    public function register(AuthUserRequest $request) {
        $request->validated($request->all());

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'success' => true
        ], 200);

        throw ValidationException::withMessages([
            'email' => 'Email ou mot de passe incorrect'
        ]);
    }

    public function logout(Request $request) {
        $request->user()->currentAcessToken()->delete();
        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }
}
