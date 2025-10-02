<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use function PHPUnit\Framework\throwException;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // public function login(Request $request) {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required|string'
    //     ]);

    //     if(Auth::attempt($request->only('email', 'password'))) {
    //         //regénérer id de la session (bonne pratique de sécurité)
    //         $request->session()->regenerate();

    //         return response()->json(['succes' => true], 200);
    //     }
    //     throw ValidationException::withMessages([
    //         'email' => 'Email ou mot de passe incorrect'
    //     ]);
    // }

    public function login(Request $request) {
        $user = User::where('email', $request->email)->first();
        if(Hash::check($request->password, $user->password)) {
            return response()->json([
            'token' => $user->createToken(time())->plainTextToken
            ], ['succes' => true]);
        }
        throw ValidationException::withMessages([
            'email' => 'Email ou mot de passe incorrect'
        ]);
    }

    public function register(Request $request) {
        $request->validate($request->all());
            // 'username' => 'required|string|max:50',
            // 'email' => 'required|email|unique:users,email',
            // 'password' => 'required|string|min:6|confirmed'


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

    public function logout() {
        Auth::logout();
    }
}
