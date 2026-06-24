<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Covers starting conversations, sending messages, and the authorisation
 * rules that keep threads private.
 */
class MessagingTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_start_a_conversation_with_another_member(): void
    {
        $me = User::factory()->has(Profile::factory())->create();
        $them = User::factory()->has(Profile::factory())->create();

        $response = $this->actingAs($me)->post(route('conversations.start', $them));

        $conversation = Conversation::first();
        $this->assertNotNull($conversation);
        $response->assertRedirect(route('conversations.show', $conversation));
        $this->assertEqualsCanonicalizing(
            [$me->id, $them->id],
            $conversation->participants->pluck('id')->all(),
        );
    }

    public function test_starting_a_conversation_twice_reuses_the_same_thread(): void
    {
        $me = User::factory()->has(Profile::factory())->create();
        $them = User::factory()->has(Profile::factory())->create();

        $this->actingAs($me)->post(route('conversations.start', $them));
        $this->actingAs($me)->post(route('conversations.start', $them));

        $this->assertDatabaseCount('conversations', 1);
    }

    public function test_a_user_cannot_start_a_conversation_with_themselves(): void
    {
        $me = User::factory()->has(Profile::factory())->create();

        $this->actingAs($me)->post(route('conversations.start', $me));

        $this->assertDatabaseCount('conversations', 0);
    }

    public function test_a_participant_can_send_a_message(): void
    {
        $me = User::factory()->has(Profile::factory())->create();
        $them = User::factory()->has(Profile::factory())->create();
        $conversation = Conversation::findOrCreateBetween($me, $them);

        $this->actingAs($me)->post(route('messages.store', $conversation), [
            'body' => 'Hi there!',
        ])->assertRedirect(route('conversations.show', $conversation));

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'user_id' => $me->id,
            'body' => 'Hi there!',
        ]);
        // Sending bumps the conversation's activity timestamp for inbox ordering.
        $this->assertNotNull($conversation->fresh()->last_message_at);
    }

    public function test_a_non_participant_cannot_view_a_conversation(): void
    {
        $me = User::factory()->has(Profile::factory())->create();
        $them = User::factory()->has(Profile::factory())->create();
        $outsider = User::factory()->has(Profile::factory())->create();
        $conversation = Conversation::findOrCreateBetween($me, $them);

        $this->actingAs($outsider)->get(route('conversations.show', $conversation))->assertForbidden();
    }

    public function test_a_non_participant_cannot_post_a_message(): void
    {
        $me = User::factory()->has(Profile::factory())->create();
        $them = User::factory()->has(Profile::factory())->create();
        $outsider = User::factory()->has(Profile::factory())->create();
        $conversation = Conversation::findOrCreateBetween($me, $them);

        $this->actingAs($outsider)->post(route('messages.store', $conversation), [
            'body' => 'Let me in',
        ])->assertForbidden();

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_an_empty_message_is_rejected(): void
    {
        $me = User::factory()->has(Profile::factory())->create();
        $them = User::factory()->has(Profile::factory())->create();
        $conversation = Conversation::findOrCreateBetween($me, $them);

        $this->actingAs($me)->post(route('messages.store', $conversation), ['body' => ''])
            ->assertSessionHasErrors('body');
    }
}
