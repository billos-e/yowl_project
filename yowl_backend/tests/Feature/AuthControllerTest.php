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

}
