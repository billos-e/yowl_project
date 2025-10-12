<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * We can get all user from db
     */
    public function test_can_fetch_all_users()
    {
        User::factory()->count(3)->create();
        $response = $this->getJson('/api/user');
        $response->assertStatus(200)->assertJsonCount(3);
    }

    /**
     * We can fetch a user by id
     */
    public function test_can_fetch_a_user_by_id()
    {
        $user = User::factory()->create();
        $response = $this->getJson("/api/user/{$user->id}/info");
        $response->assertStatus(200)->assertJson(['id' => $user->id, 'email' => $user->email]);
    }

    /**
     * Authenticated user can update his profile
     */
    public function test_authenticated_user_can_update_their_own_profile()
    {
        $user = User::factory()->create();
        $updateData = ['username' => 'Jonas'];

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/user/{$user->id}", $updateData);

        $response->assertStatus(200)->assertJsonFragment(['message' => 'User updated successfully']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'username' => 'Jonas']);
    }

    /**
     * User cannot update another profile
     */
    public function test_user_cannot_update_another_user_profile()
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $updateData = ['username' => 'MaliciousUpdate'];

        $token = $userA->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/user/{$userB->id}", $updateData);

        $response->assertStatus(403);
    }

    /**
     * Authenticated user can delete it's account
     */
    public function test_authenticated_user_can_delete_their_own_account()
    {
        $user = User::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/user/{$user->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /**
     * Admin can delete any user
     */
    public function test_admin_can_delete_any_user_account()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $userToDelete = User::factory()->create();

        $token = $admin->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/user/{$userToDelete->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('users', ['id' => $userToDelete->id]);
    }

    /**
     * Non admin cannot delete another user
     */
    public function test_non_admin_user_cannot_delete_another_user_account()
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $token = $userA->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/user/{$userB->id}");

        $response->assertStatus(403);
    }

    /**
     * Admin can change role
     */
    public function test_admin_can_change_a_user_role()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create(['is_admin' => false]);

        $token = $admin->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/user/{$user->id}/toggle_role", ['is_admin' => true]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'is_admin' => true]);
    }

    /**
     * Non admin cannot change role
     */
    public function test_non_admin_cannot_change_a_user_role()
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $token = $userA->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/user/{$userB->id}/toggle_role", ['is_admin' => true]);

        $response->assertStatus(403);
    }
}
