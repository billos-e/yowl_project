<?php

namespace Tests\Feature\Http\Controllers;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FollowControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Unauthenticated user cannot follow
     */
    public function test_unauthenticated_user_cannot_follow(): void
    {
        $target = User::factory()->create();

        $response = $this->postJson("/api/users/{$target->id}/follow");

        $response->assertStatus(401);
    }

    /**
     * Authenticated user can follow another user
     */
    public function test_authenticated_user_can_follow_another_user(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create();

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson("/api/users/{$target->id}/follow");

        $response->assertStatus(200);
        $this->assertDatabaseHas('follows', [
            'follower_id' => $user->id,
            'followed_id' => $target->id,
        ]);
    }

    /**
     * User cannot follow themselves
     */
    public function test_user_cannot_follow_themselves(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson("/api/users/{$user->id}/follow");


        $response->assertStatus(400);
    }

    /**
     * Authenticated user can unfollow
     */
    public function test_authenticated_user_can_unfollow(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create();


        DB::table('follows')->insert([
            'follower_id' => $user->id,
            'followed_id' => $target->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user, 'sanctum');

        $response = $this->deleteJson("/api/users/{$target->id}/unfollow");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('follows', [
            'follower_id' => $user->id,
            'followed_id' => $target->id,
        ]);
    }

    /**
     * Is following returns true when follow exists
     */
    public function test_is_following_returns_true_when_follow_exists(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create();

        DB::table('follows')->insert([
            'follower_id' => $user->id,
            'followed_id' => $target->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user, 'sanctum');

        $response = $this->getJson("/api/is-following/{$target->id}");

        $response->assertStatus(200);
        $response->assertJson(['is_following' => true]);
    }

    /**
     * Followers and followings endpoints return lists
     */
    public function test_followers_and_followings_endpoints_return_lists(): void
    {
        $user = User::factory()->create();
        $f1 = User::factory()->create();
        $f2 = User::factory()->create();

        DB::table('follows')->insert([
            ['follower_id' => $f1->id, 'followed_id' => $user->id, 'created_at' => now(), 'updated_at' => now()],
            ['follower_id' => $f2->id, 'followed_id' => $user->id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->actingAs($user, 'sanctum');

        $respFollowers = $this->getJson("/api/users/{$user->id}/followers");
        $respFollowers->assertStatus(200);
        $respFollowers->assertJsonCount(2);

        
        $other1 = User::factory()->create();
        $other2 = User::factory()->create();
        DB::table('follows')->insert([
            ['follower_id' => $user->id, 'followed_id' => $other1->id, 'created_at' => now(), 'updated_at' => now()],
            ['follower_id' => $user->id, 'followed_id' => $other2->id, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $respFollowings = $this->getJson("/api/users/{$user->id}/followings");
        $respFollowings->assertStatus(200);
        $respFollowings->assertJsonCount(2);
    }
}
