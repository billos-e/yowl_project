<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    /**
     * Envoyer le lien de réinitialisation
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // si email non verifié, renvoi
        if(!$user->email_verified_at) {
            return response()->json([
                'message' => 'Vous n\'aviez pas verifié votre mail'
            ], 403);
        }

        // suppresion des anciennes demandes
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        $token = Str::random(64);

        // creation d'une nouvelle demaunde avec le token
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($token),
            'created_at' => Carbon::now()
        ]);

        // envoi email
        $user->notify(new ResetPasswordNotification($token));

        return response()->json([
            'message' => 'Un email de réinitialisation a été envoyé à votre adresse.'
        ], 200);
    }

    /**
     * Réinitialiser le mot de passe
     */
    public function reset(Request $request)
    {
        // bon

        // validation
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // recuperation de la demande de reset
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$passwordReset) {
            return response()->json([
                'message' => 'Ce lien de réinitialisation est invalide.'
            ], 400);
        }

        $tokenAge = Carbon::parse($passwordReset->created_at)->diffInMinutes(Carbon::now());

        // si requete expirée, suppresion de la demande
        if ($tokenAge > 60) {
            DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->delete();

            return response()->json([
                'message' => 'Ce lien de réinitialisation a expiré.'
            ], 400);
        }

        // verification de la conformité
        if (!Hash::check($request->token, $passwordReset->token)) {
            return response()->json([
                'message' => 'Ce lien de réinitialisation est invalide.'
            ], 400);
        }

        // recuperation de l'user
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // mise a jour mdp
        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        // on deconnecte l'user partout
        $user->tokens()->delete();

        return response()->json([
            'message' => 'Votre mot de passe a été réinitialisé avec succès.'
        ], 200);
    }
}
