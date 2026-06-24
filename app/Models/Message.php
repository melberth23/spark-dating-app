<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A single message within a conversation.
 *
 * @property int                          $id
 * @property int                          $conversation_id
 * @property int                          $user_id
 * @property string                       $body
 * @property \Illuminate\Support\Carbon   $created_at
 * @property-read User                    $sender
 * @property-read Conversation            $conversation
 */
class Message extends Model
{
    /** @use HasFactory<\Database\Factories\MessageFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'body',
        'user_id',
    ];

    /**
     * The conversation this message belongs to.
     *
     * @return BelongsTo<Conversation, $this>
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * The user who sent the message. The foreign key is `user_id`; the relation
     * is named `sender` to read naturally at call sites.
     *
     * @return BelongsTo<User, $this>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
