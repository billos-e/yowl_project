<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Illuminate\Auth\Notifications\VerifyEmail;
use Tests\TestCase;

class EmailVerificationControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * User can verify it email with valid link
     */
    public function test_user_can_verify_email_with_valid_link(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->getJson($verificationUrl);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Votre email a été vérifié avec succès !'
        ]);


        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    /**
     * User cannot verify email with a link with invalid signature
     */
    public function test_email_verification_fails_with_invalid_signature(): void
    {
        $user = User::factory()->unverified()->create();


        $invalidUrl = route('verification.verify', [
            'id' => $user->id,
            'hash' => sha1($user->email)
        ]);

        $response = $this->getJson($invalidUrl);

        $response->assertStatus(403);
        $response->assertJson([
            'message' => 'Le lien de vérification est invalide ou a expiré.'
        ]);


        $this->assertNull($user->fresh()->email_verified_at);
    }

    /**
     * User cannot verify email with a link with invalid hash
     */
    public function test_email_verification_fails_with_invalid_hash(): void
    {
        $user = User::factory()->unverified()->create();


        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => 'wrong-hash']
        );

        $response = $this->getJson($verificationUrl);

        $response->assertStatus(403);
        $response->assertJson([
            'message' => 'Le lien de vérification est invalide.'
        ]);

        $this->assertNull($user->fresh()->email_verified_at);
    }

    /**
     * User already verified receive appropriate message
     */
    public function test_already_verified_user_receives_appropriate_message(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $response = $this->getJson($verificationUrl);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Votre email est déjà vérifié.'
        ]);
    }

    /**
     * User can ask for new verification email
     */
    public function test_user_can_resend_verification_email(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create([
            'email' => 'james@email.com'
        ]);

        $response = $this->postJson('/api/email/resend', [
            'email' => 'james@email.com'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Email de vérification renvoyé avec succès.'
        ]);

        Notification::assertSentTo($user, \App\Notifications\VerifyEmailNotification::class);
    }

    /**
     * User cannot get mail if it's email is already verified
     */
    public function test_resend_fails_if_email_already_verified(): void
    {
        $user = User::factory()->create([
            'email' => 'verified@email.com',
            'email_verified_at' => now()
        ]);

        $response = $this->postJson('/api/email/resend', [
            'email' => 'verified@email.com'
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'message' => 'Votre email est déjà vérifié.'
        ]);
    }
}
