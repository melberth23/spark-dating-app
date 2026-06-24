<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

/**
 * Authorisation rules for conversations.
 *
 * The core rule: a user may only view a conversation — and post messages to
 * it — if they are one of its participants. This is the primary safeguard
 * against users reading or writing to other people's private threads.
 */
class ConversationPolicy
{
    /**
     * Determine whether the user can view the conversation.
     */
    public function view(User $user, Conversation $conversation): bool
    {
        return $this->participates($user, $conversation);
    }

    /**
     * Determine whether the user can post a message to the conversation.
     */
    public function reply(User $user, Conversation $conversation): bool
    {
        return $this->participates($user, $conversation);
    }

    /**
     * Whether the user is a participant of the conversation.
     *
     * Uses an exists() query rather than loading the relation so the check
     * stays cheap regardless of how the conversation was retrieved.
     */
    private function participates(User $user, Conversation $conversation): bool
    {
        return $conversation->participants()
            ->whereKey($user->getKey())
            ->exists();
    }
}
