<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return User::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|min:3|max:20',
            'email' => 'required|email|unique:users,email',
            'birthday' => 'required|date',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'birthday' => $request->birthday,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = User::find($id);
        if(!$user) return response()->json(['message' => 'User not found'], 404);

        return $user;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if(!$user) return response()->json(['message' => 'User not found'], 404);

        if($user->id !== Auth::id()) return response()->json(['message' => 'Your are not allowed to do this action'], 403);

        $validatedData = $request->validate([
            'username' => 'string|min:3|max:20',
            'email' => 'email|unique:users,email',
            'birthday' => 'date',
        ]);

        if ($request->filled('email')) {
            $user->email_verified_at = NULL;
        };


        $user->update($validatedData);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user,
        ], 200);
    }

     /**
     * Update the user password in storage.
     */
    public function change_password(Request $request, $id)
    {
        $user = User::find($id);
        if(!$user) return response()->json(['message' => 'User not found'], 404);

        if($user->id !== Auth::id()) return response()->json(['message' => 'Your are not allowed to do this action'], 403);

        $validatedData = $request->validate([
            'password' => 'required|string|min:6',
        ]);

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Provided password is invalid.'], 403);
        }

        $validatedData['password'] = Hash::make($request->newpassword);
        $user->update($validatedData);

        return response()->json([
            'message' => 'Password successfully changed',
        ], 200);
    }

    /**
     * Change the user role to admin.
     */
    public function toggle_role(Request $request, $id)
    {
        $user = User::find($id);
        if(!$user) return response()->json(['message' => 'User not found'], 404);

        if(!boolval(Auth::user()->is_admin)) return response()->json(['message' => 'Your are not allowed to do this action'], 403);

        $user->is_admin = $request->boolean('is_admin');
        $user->save();

        return response()->json([
            'message' => "User {$user->username} role changed",
            'user' => $user,
        ], 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::find($id);
        if(!$user) return response()->json(['message' => 'User not found'], 404);

        if($user->id !== Auth::id() and !boolval(Auth::user()->is_admin)) return response()->json(['message' => 'Your are not allowed to do this action'], 403);


        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ], 200);
    }
}
