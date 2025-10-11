<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use App\Models\User;

class EmailVerificationController extends Controller
{
    /**
     * Verifying email with signed URL |Vérifier l'email avec l'URL signée
     */
    public function verify(Request $request, $id, $hash)
    {
        // on va vérifier si l'URL est valide et signée
        if (!URL::hasValidSignature($request)) {
            return response()->json([
                'message' => 'Le lien de vérification est invalide ou a expiré.'
            ], 403);
        }

        // recuperation de l'utilisateur ou renvoi
        $user = User::find($id);
        if(!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // verification du hash
        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return response()->json([
                'message' => 'Le lien de vérification est invalide.'
            ], 403);
        }

        // si email déjà vérifié, renvoi
        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Votre email est déjà vérifié.'
            ], 200);
        }

        // Marquer l'email comme vérifié
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return response()->json([
            'message' => 'Votre email a été vérifié avec succès !'
        ], 200);
    }

    /**
     * Renvoyer l'email de vérification
     */
    public function resend(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Votre email est déjà vérifié.'
            ], 400);
        }

        $user->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Email de vérification renvoyé avec succès.'
        ], 200);
    }
}
