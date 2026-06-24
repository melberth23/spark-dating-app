<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the `profiles` table.
 *
 * A profile holds the dating-specific, public-facing attributes of a user
 * (age, bio, gender, location). It is kept separate from the `users` table so
 * that authentication concerns stay isolated from profile/presentation data
 * and so the relationship can be demonstrated as a clean one-to-one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();

            // One profile per user. Deleting the user removes their profile.
            $table->foreignIdFor(User::class)
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // Dating sites are 18+, enforced again in validation. A tiny int is
            // plenty for an age and keeps the row compact.
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('gender')->nullable();
            $table->string('location')->nullable();
            $table->text('bio')->nullable();

            $table->timestamps();

            // Browsing filters/sorts on these columns; indexing keeps it fast.
            $table->index('gender');
            $table->index('location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
