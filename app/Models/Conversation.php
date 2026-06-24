<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

/**
 * A conversation between two (or, in future, more) users.
 *
 * Participants are stored in the `conversation_user` pivot, so the data model
 * is not hard-coded to 1:1 messaging.
 *
 * @property int                         $id
 * @property \Illuminate\Support\Carbon|null $last_message_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, User> $participants
 */
class Conversation extends Model
{
    /** @use HasFactory<\Database\Factories\ConversationFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'last_message_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    /**
     * Users taking part in this conversation.
     *
     * @return BelongsToMany<User, $this>
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    /**
     * All messages in the conversation, oldest first.
     *
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->oldest();
    }

    /**
     * The most recent message, for previews in the conversation list.
     *
     * @return HasOne<Message, $this>
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /**
     * Find the existing 1:1 conversation shared by exactly these two users.
     */
    public static function between(User $a, User $b): ?self
    {
        return static::query()
            ->whereHas('participants', fn (Builder $q) => $q->whereKey($a->getKey()))
            ->whereHas('participants', fn (Builder $q) => $q->whereKey($b->getKey()))
            ->has('participants', '=', 2)
            ->first();
    }

    /**
     * Return the conversation between two users, creating it on first contact.
     *
     * Wrapped in a transaction so a conversation is never persisted without its
     * participants attached.
     */
    public static function findOrCreateBetween(User $a, User $b): self
    {
        if ($existing = static::between($a, $b)) {
            return $existing;
        }

        return DB::transaction(function () use ($a, $b) {
            $conversation = static::create();
            $conversation->participants()->attach([$a->getKey(), $b->getKey()]);

            return $conversation;
        });
    }

    /**
     * The participant other than the given user (for 1:1 conversations).
     */
    public function otherParticipant(User $user): ?User
    {
        return $this->participants->firstWhere('id', '!=', $user->getKey());
    }

    /**
     * Whether this conversation has messages the given user has not yet read.
     *
     * Relies only on the already-loaded `latestMessage` relation and the
     * participant pivot, so it adds no queries when used in a list view.
     */
    public function isUnreadFor(User $user): bool
    {
        $message = $this->latestMessage;

        // No messages, or the latest one was sent by the user themselves.
        if ($message === null || $message->user_id === $user->getKey()) {
            return false;
        }

        $lastReadAt = $this->pivot?->last_read_at;

        return $lastReadAt === null || $message->created_at->greaterThan($lastReadAt);
    }
}
