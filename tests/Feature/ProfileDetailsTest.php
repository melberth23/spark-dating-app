<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Covers creating/updating the public dating profile and its validation.
 */
class ProfileDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_save_their_dating_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch('/profile/details', [
            'age' => 30,
            'gender' => 'Woman',
            'location' => 'Austin, TX',
            'bio' => 'Hello there.',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('profiles', [
            'user_id' => $user->id,
            'age' => 30,
            'location' => 'Austin, TX',
        ]);
    }

    public function test_saving_the_profile_again_updates_rather_than_duplicates(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/profile/details', ['age' => 25]);
        $this->actingAs($user)->patch('/profile/details', ['age' => 26]);

        $this->assertDatabaseCount('profiles', 1);
        $this->assertDatabaseHas('profiles', ['user_id' => $user->id, 'age' => 26]);
    }

    public function test_age_must_be_at_least_18(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch('/profile/details', ['age' => 17]);

        $response->assertSessionHasErrors('age');
        $this->assertDatabaseMissing('profiles', ['user_id' => $user->id]);
    }

    public function test_guests_cannot_edit_a_profile(): void
    {
        $this->patch('/profile/details', ['age' => 30])->assertRedirect('/login');
    }
}
