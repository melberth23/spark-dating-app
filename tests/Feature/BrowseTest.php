<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Covers the browse grid and single-profile pages.
 */
class BrowseTest extends TestCase
{
    use RefreshDatabase;

    public function test_browsing_requires_authentication(): void
    {
        $this->get('/browse')->assertRedirect('/login');
    }

    public function test_browse_lists_other_members_but_not_the_viewer(): void
    {
        $viewer = User::factory()->has(Profile::factory())->create(['name' => 'Viewer']);
        $other = User::factory()->has(Profile::factory())->create(['name' => 'Someone Else']);

        $response = $this->actingAs($viewer)->get('/browse');

        $response->assertOk();
        $response->assertSee('Someone Else');
        // The viewer's own name shows in the nav, so assert exclusion via the
        // absence of a profile card linking to their member page instead.
        $response->assertDontSee(route('members.show', $viewer));
    }

    public function test_members_without_a_completed_profile_are_not_shown(): void
    {
        $viewer = User::factory()->has(Profile::factory())->create();
        $incomplete = User::factory()->create(['name' => 'No Profile Yet']);

        $this->actingAs($viewer)->get('/browse')->assertDontSee('No Profile Yet');
    }

    public function test_viewing_a_member_without_a_profile_returns_404(): void
    {
        $viewer = User::factory()->has(Profile::factory())->create();
        $incomplete = User::factory()->create();

        $this->actingAs($viewer)->get(route('members.show', $incomplete))->assertNotFound();
    }
}
