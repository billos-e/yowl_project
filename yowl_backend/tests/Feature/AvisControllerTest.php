<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Avis;

class AvisControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * We can fetch all avis
     */
    public function test_can_fetch_all_avis()
    {
        Avis::factory()->count(5)->create();
        $response = $this->getJson('/api/avis');
        $response->assertStatus(200)->assertJsonCount(5);
    }

    /**
     * Check if search work properly
     */
    public function test_can_filter_avis_by_a_search_term()
    {
        Avis::factory()->create(['title' => 'Avis sur Laravel', 'content' => 'Ceci est un test']);
        Avis::factory()->create(['title' => 'Avis sur VueJS', 'content' => 'Une autre avis']);
        $response = $this->getJson('/api/avis?search=Laravel');
        $response->assertStatus(200)->assertJsonCount(1)->assertJsonFragment(['title' => 'Avis sur Laravel']);
    }

    /**
     * Check if order filter work properly
     */
    public function test_can_order_avis_by_title_ascending()
    {
        Avis::factory()->create(['title' => 'Z-Titre']);
        Avis::factory()->create(['title' => 'A-Titre']);
        $response = $this->getJson('/api/avis?order=1');
        $response->assertStatus(200);
        $this->assertEquals('A-Titre', $response->json()[0]['title']);
    }

    /**
     * Authenticaticated user can create avis
     */
    public function test_authenticated_user_can_create_a_avis()
    {
        $user = User::factory()->create();
        $avisData = ['title' => 'Mon nouvel avis', 'content' => 'Contenu très intéressant.'];

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/avis', $avisData);

        $response->assertStatus(201)->assertJsonFragment(['title' => 'Mon nouvel avis']);
        $this->assertDatabaseHas('avis', ['title' => 'Mon nouvel avis']);
    }

    /**
     * Unauthenticaticated user cannot create avis
     */
    public function test_unauthenticated_users_create_an_avis()
    {
        $avisData = ['title' => 'Titre fantôme', 'content' => 'Contenu...'];
        $response = $this->postJson('/api/avis', $avisData);
        $response->assertStatus(401);
    }

    /**
     * User can update it's avis
     */
    public function test_user_can_update_their_own_avis()
    {
        $user = User::factory()->create();
        $avis = Avis::factory()->create(['user_id' => $user->id]);
        $updateData = ['content' => 'Contenu mis à jour.'];

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/avis/{$avis->id}", $updateData);

        $response->assertStatus(200);
        $this->assertDatabaseHas('avis', ['id' => $avis->id, 'content' => 'Contenu mis à jour.']);
    }

    /**
     * User cannot update another user avis
     */
    public function test_user_cannot_update_another_user_avis()
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $avis = Avis::factory()->create(['user_id' => $userB->id]);
        $updateData = ['content' => 'Tentative de mise à jour'];

        $token = $userA->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson("/api/avis/{$avis->id}", $updateData);

        $response->assertStatus(403);
    }

    /**
     * User can delete it's avis
     */
    public function test_user_can_delete_their_own_avis()
    {
        $user = User::factory()->create();
        $avis = Avis::factory()->create(['user_id' => $user->id]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/avis/{$avis->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('avis', ['id' => $avis->id]);
    }

    /**
     * Admin can delete any avis
     */
    public function test_admin_can_delete_any_avis()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $avis = Avis::factory()->create(['user_id' => $user->id]);

        $token = $admin->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/avis/{$avis->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('avis', ['id' => $avis->id]);
    }

    /**
     * User cannot delete another user avis
     */
    public function test_user_cannot_delete_another_user_avis()
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $avis = Avis::factory()->create(['user_id' => $userB->id]);

        $token = $userA->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson("/api/avis/{$avis->id}");

        $response->assertStatus(403);
    }

    /**
     * We can get all avis from a user
     */
    public function test_can_get_all_avis_of_a_user()
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        Avis::factory()->count(2)->create(['user_id' => $userA->id]);
        Avis::factory()->count(3)->create(['user_id' => $userB->id]);

        $token = $userA->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson("/api/user/{$userB->id}");

        $response = $this->actingAs($userA)->getJson("/api/user/{$userB->id}");
        $response->assertStatus(201)->assertJsonCount(3);
    }
}
