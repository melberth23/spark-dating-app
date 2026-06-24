<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Application user / authentication identity.
 *
 * Dating-specific, public-facing attributes live on the related {@see Profile}
 * rather than here, keeping authentication data separate from presentation
 * data.
 *
 * @property-read Profile|null $profile
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * The user's dating profile (age, bio, gender, location).
     *
     * @return HasOne<Profile, $this>
     */
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * Conversations this user participates in.
     *
     * @return BelongsToMany<Conversation, $this>
     */
    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class)
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    /**
     * Whether the user has filled in the minimum profile details required to
     * appear in the browse list and be messaged.
     */
    public function hasCompleteProfile(): bool
    {
        return $this->profile !== null && $this->profile->age !== null;
    }

    /**
     * Number of conversations containing unread messages, for the nav badge.
     *
     * Reuses {@see Conversation::isUnreadFor()} so the "unread" definition
     * stays in one place. Eager-loads the latest message to keep this to two
     * queries regardless of conversation count.
     */
    public function unreadConversationsCount(): int
    {
        return $this->conversations()
            ->with('latestMessage')
            ->get()
            ->filter(fn (Conversation $conversation) => $conversation->isUnreadFor($this))
            ->count();
    }
}
