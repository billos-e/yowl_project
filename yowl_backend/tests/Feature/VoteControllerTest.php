<?php

namespace Tests\Feature\Http\Controllers;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Avis;
use App\Models\Vote;

class VoteControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Unauthenticated user cannot vote
     */
    public function test_unauthenticated_user_cannot_vote(): void
    {
        $avis = Avis::factory()->create();

        $response = $this->postJson("/api/avis/{$avis->id}/vote", [
            'vote' => 'like',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Authenticated user can like an avis
     */
    public function test_authenticated_user_can_like_an_avis(): void
    {
        $user = User::factory()->create();
        $avis = Avis::factory()->create();

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson("/api/avis/{$avis->id}/vote", [
            'vote' => 'like',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('votes', [
            'user_id' => $user->id,
            'avis_id' => $avis->id,
            'vote' => 'like',
        ]);

        $response->assertJson([
            'like' => 1,
            'dislike' => 0,
        ]);
    }

    /**
     * Authenticated user can dislike an avis
     */
    public function test_authenticated_user_can_dislike_an_avis(): void
    {
        $user = User::factory()->create();
        $avis = Avis::factory()->create();

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson("/api/avis/{$avis->id}/vote", [
            'vote' => 'dislike',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('votes', [
            'user_id' => $user->id,
            'avis_id' => $avis->id,
            'vote' => 'dislike',
        ]);
    }

    /**
     * Authenticated user can change vote from like to dislike
     */
    public function test_authenticated_user_can_change_vote_from_like_to_dislike(): void
    {
        $user = User::factory()->create();
        $avis = Avis::factory()->create();

        // Crée un vote initial "like"
        Vote::factory()->create([
            'user_id' => $user->id,
            'avis_id' => $avis->id,
            'vote' => 'like',
        ]);

        $this->actingAs($user, 'sanctum');

        // Change pour "dislike"
        $response = $this->postJson("/api/avis/{$avis->id}/vote", [
            'vote' => 'dislike',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('votes', [
            'user_id' => $user->id,
            'avis_id' => $avis->id,
            'vote' => 'dislike',
        ]);

        $response->assertJson([
            'like' => 0,
            'dislike' => 1,
        ]);
    }

    /**
     * User can get vote counts for an avis
     */
    public function test_user_can_get_vote_counts_for_an_avis(): void
    {
        $avis = Avis::factory()->create();

        Vote::factory()->create(['avis_id' => $avis->id, 'vote' => 'like']);
        Vote::factory()->create(['avis_id' => $avis->id, 'vote' => 'dislike']);
        Vote::factory()->create(['avis_id' => $avis->id, 'vote' => 'like']);

        $response = $this->getJson("/api/avis/{$avis->id}/vote");

        $response->assertStatus(200);
        $response->assertJson([
            'like' => 2,
            'dislike' => 1,
        ]);
    }

    /**
     * Authenticated user can get all votes count
     */
    public function test_authenticated_user_can_get_all_votes_count(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        Vote::factory()->count(5)->create();

        $response = $this->getJson('/api/allVotes');

        $response->assertStatus(200);
        $this->assertEquals(5, $response->json());
    }

    /**
     * Authenticated user can get votes by user
     */
    public function test_authenticated_user_can_get_votes_by_user(): void
    {
        $user = User::factory()->create();
        $avis1 = Avis::factory()->create();
        $avis2 = Avis::factory()->create();

        Vote::factory()->create(['user_id' => $user->id, 'avis_id' => $avis1->id, 'vote' => 'like']);
        Vote::factory()->create(['user_id' => $user->id, 'avis_id' => $avis2->id, 'vote' => 'dislike']);

        $this->actingAs($user, 'sanctum');

        $response = $this->getJson("/api/userVote/{$user->id}");

        $response->assertStatus(201);
        $response->assertJsonCount(2);
    }
}
