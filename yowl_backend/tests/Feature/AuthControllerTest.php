<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verify if a user can register with valid infos
     *
     * @return void
     */
    public function test_a_user_can_register_successfully(): void
    {
        Notification::fake();

        $userData = [
            'username' => 'testuser',
            'email' => 'test@email.com',
            'birthday' => '2000-01-15',
            'password' => 'password123',
        ];

        $response = $this->postJson('/api/register', $userData);

        $response->assertStatus(201);

        $response->assertJsonStructure([
            'message',
            'token',
            'user' => ['id', 'username', 'email', 'birthday'],
        ]);

        $this->assertDatabaseHas('users', [
            'username' => 'testuser',
            'email' => 'test@email.com',
        ]);

        $user = User::where('email', 'test@email.com')->first();
        Notification::assertSentTo($user, \App\Notifications\VerifyEmailNotification::class);
    }

    /**
     * Verify if it is possible to register with an email already saved
     *
     * @return void
     */
    public function test_cannot_register_with_duplicate_email(): void
    {
        User::factory()->create(['email' => 'thomas@email.com']);

        $userData = [
            'username' => 'newuser',
            'email' => 'thomas@email.com',
            'birthday' => '2000-01-15',
            'password' => 'password123',
        ];

        $response = $this->postJson('/api/register', $userData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    /**
     * Verify if it is possible to register with invalid data
     *
     * @return void
     */
    public function test_registration_fails_with_invalid_data(): void
    {
        $invalidData = [
            'username' => 'ok',
            'email' => 'lorem ipsum',
            'birthday' => 'today',
            'password' => '12345',
        ];

        $response = $this->postJson('/api/register', $invalidData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['username', 'email', 'birthday', 'password']);
    }

    /**
     * Verify if user can login with valid data
     *
     * @return void
     */
    public function test_user_can_login_with_valid_data(): void
    {
        $user = User::factory()->create([
            'email' => 'james@email.com',
            'password' => Hash::make('azerty123'),
        ]);

        $credentials = [
            'email' => 'james@email.com',
            'password' => 'azerty123',
        ];

        $response = $this->postJson('/api/login', $credentials);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'message',
            'token',
            'user' => ['id', 'username', 'email'],
        ]);
    }

    /**
     * Verify if user can login with invalid email
     *
     * @return void
     */
    public function test_login_fails_with_invalid_email(): void
    {
        $credentials = [
            'email' => 'thomas@email.com',
            'password' => 'azerty123',
        ];

        $response = $this->postJson('/api/login', $credentials);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    /**
     * Verify if user can login with invalid password
     *
     * @return void
     */
    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'thomas@email.com',
            'password' => Hash::make('1111111111'),
        ]);

        $credentials = [
            'email' => 'thomas@email.com',
            'password' => '1111111122',
        ];

        $response = $this->postJson('/api/login', $credentials);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    /**
     * Verify if logout is possible when authenticated
     *
     * @return void
     */
    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/logout');

        $response->assertStatus(200);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }

    /**
     * Verify if logout is possible when unauthenticated
     *
     * @return void
     */
    public function test_unauthenticated_user_cannot_logout(): void
    {
        $response = $this->postJson('/api/logout');

        $response->assertStatus(401);
    }

    /**
     * Test if user can login if his is more than 35
     *
     * @return void
     */
    public function test_user_over_35_years_old_cannot_login(): void
    {

        $user = User::factory()->create([
            'email' => 'socrates@email.com',
            'password' => Hash::make('password123'),
            'birthday' => Carbon::now()->subYears(40),
        ]);

        $credentials = [
            'email' => 'socrates@email.com',
            'password' => 'password123',
        ];

        $response = $this->postJson('/api/login', $credentials);
        $response->assertStatus(403);

        $this->assertDatabaseMissing('users', [
            'email' => 'socrates@email.com',
        ]);
    }

}
