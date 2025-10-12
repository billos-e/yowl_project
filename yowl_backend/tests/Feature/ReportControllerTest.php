<?php

namespace Tests\Feature\Http\Controllers;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Avis;
use App\Models\Report;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Unauthenticated user cannot report
     */
    public function test_unauthenticated_user_cannot_report(): void
    {
        $avis = Avis::factory()->create();

        $response = $this->postJson("/api/avis/{$avis->id}/report");

        $response->assertStatus(401);
    }

    /**
     * Authenticated user can report an avis
     */
    public function test_authenticated_user_can_report_an_avis(): void
    {
        $user = User::factory()->create();
        $avis = Avis::factory()->create();

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson("/api/avis/{$avis->id}/report");


        $response->assertStatus(200);
        $this->assertDatabaseHas('reports', [
            'user_id' => $user->id,
            'avis_id' => $avis->id,
        ]);
    }

    /**
     * User cannot report same avis twice
     */
    public function test_user_cannot_report_same_avis_twice(): void
    {
        $user = User::factory()->create();
        $avis = Avis::factory()->create();

        Report::factory()->create(['user_id' => $user->id, 'avis_id' => $avis->id]);

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson("/api/avis/{$avis->id}/report");


        $response->assertStatus(400);
    }

    /**
     * Has reported endpoint returns boolean
     */
    public function test_has_reported_endpoint_returns_boolean(): void
    {
        $user = User::factory()->create();
        $avis = Avis::factory()->create();

        $this->actingAs($user, 'sanctum');


        $resp1 = $this->getJson("/api/avis/{$avis->id}/has-reported");
        $resp1->assertStatus(200);
        $resp1->assertJson(['has_reported' => false]);


        Report::factory()->create(['user_id' => $user->id, 'avis_id' => $avis->id]);

        $resp2 = $this->getJson("/api/avis/{$avis->id}/has-reported");
        $resp2->assertStatus(200);
        $resp2->assertJson(['has_reported' => true]);
    }

    /**
     * Authenticated user can access reports index
     */
    public function test_authenticated_user_can_access_reports_index(): void
    {

        $user = User::factory()->create();
        Report::factory()->count(3)->create();

        $this->actingAs($user, 'sanctum');

        $response = $this->getJson('/api/reports');

        $response->assertStatus(200);

        $this->assertCount(3, $response->json());
    }
}
