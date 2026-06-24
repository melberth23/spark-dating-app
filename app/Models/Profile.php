<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A user's public dating profile.
 *
 * @property int         $id
 * @property int         $user_id
 * @property int|null    $age
 * @property string|null $gender
 * @property string|null $location
 * @property string|null $bio
 * @property-read User   $user
 */
class Profile extends Model
{
    /** @use HasFactory<\Database\Factories\ProfileFactory> */
    use HasFactory;

    /**
     * Allowed values for the `gender` field. Kept here as the single source of
     * truth shared by validation, the edit form and seed data.
     *
     * @var list<string>
     */
    public const GENDERS = ['Woman', 'Man', 'Non-binary', 'Other'];

    /**
     * Mass-assignable attributes. `user_id` is intentionally excluded so a
     * profile can never be reassigned to another user via request input.
     *
     * @var list<string>
     */
    protected $fillable = [
        'age',
        'gender',
        'location',
        'bio',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'age' => 'integer',
        ];
    }

    /**
     * The user this profile belongs to.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
