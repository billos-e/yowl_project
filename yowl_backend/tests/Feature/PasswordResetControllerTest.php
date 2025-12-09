<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Tests\TestCase;

class PasswordResetControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * User can reset password if it's email is verified
     */
    public function test_user_with_verified_email_can_request_password_reset(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'thomas@email.com',
            'email_verified_at' => now(),
        ]);

        $response = $this->postJson('/api/password/forgot', [
            'email' => 'thomas@email.com'
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Un email de réinitialisation a été envoyé à votre adresse.'
        ]);


        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'thomas@email.com'
        ]);


        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    /**
     * Cannot reset password if email vwas not verified
     */
    public function test_password_reset_fails_if_email_not_verified(): void
    {
        $user = User::factory()->unverified()->create([
            'email' => 'barnabe@email.com'
        ]);

        $response = $this->postJson('/api/password/forgot', [
            'email' => 'barnabe@email.com'
        ]);

        $response->assertStatus(403);
        $response->assertJson([
            'message' => 'Vous n\'aviez pas verifié votre mail'
        ]);


        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'barnabe@email.com'
        ]);
    }

    /**
     * Can reset âssword if token valid
     */
    public function test_user_can_reset_password_with_valid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'thomas@email.com',
            'email_verified_at' => now(),
            'password' => Hash::make('oldpassword'),
        ]);


        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'thomas@email.com',
            'token' => Hash::make($token),
            'created_at' => Carbon::now()
        ]);


        $user->createToken('test-token');

        $response = $this->postJson('/api/password/reset', [
            'email' => 'thomas@email.com',
            'token' => $token,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Votre mot de passe a été réinitialisé avec succès.'
        ]);


        $user = $user->fresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));


        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'user@email.com'
        ]);


        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }

    /**
     * Cannot reset password if invalid token
     */
    public function test_password_reset_fails_with_invalid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'barnabe@email.com',
            'email_verified_at' => now(),
        ]);


        $validToken = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'barnabe@email.com',
            'token' => Hash::make($validToken),
            'created_at' => Carbon::now()
        ]);


        $response = $this->postJson('/api/password/reset', [
            'email' => 'barnabe@email.com',
            'token' => 'wrong-token',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'message' => 'Ce lien de réinitialisation est invalide.'
        ]);
    }

    /**
     * Cannot reset password if token expire
     */
    public function test_password_reset_fails_with_expired_token(): void
    {
        $user = User::factory()->create([
            'email' => 'barnabe@email.com',
            'email_verified_at' => now(),
        ]);


        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => 'barnabe@email.com',
            'token' => Hash::make($token),
            'created_at' => Carbon::now()->subMinutes(61)
        ]);

        $response = $this->postJson('/api/password/reset', [
            'email' => 'barnabe@email.com',
            'token' => $token,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'message' => 'Ce lien de réinitialisation a expiré.'
        ]);


        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'barnabe@email.com'
        ]);
    }

    /**
     * Cannot reset password if no request was made
     */
    public function test_password_reset_fails_if_no_request_exists(): void
    {
        $user = User::factory()->create([
            'email' => 'barnabe@email.com',
            'email_verified_at' => now(),
        ]);

        $response = $this->postJson('/api/password/reset', [
            'email' => 'barnabe@email.com',
            'token' => 'some-token',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'message' => 'Ce lien de réinitialisation est invalide.'
        ]);
    }

    /**
     * Old request are deleted on new request
     */
    public function test_old_reset_requests_are_deleted_on_new_request(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'thomas@email.com',
            'email_verified_at' => now(),
        ]);


        DB::table('password_reset_tokens')->insert([
            'email' => 'thomas@email.com',
            'token' => Hash::make('old-token'),
            'created_at' => Carbon::now()->subMinutes(10)
        ]);


        $this->postJson('/api/password/forgot', [
            'email' => 'thomas@email.com'
        ]);


        $this->assertEquals(1, DB::table('password_reset_tokens')
            ->where('email', 'thomas@email.com')
            ->count());
    }
}
