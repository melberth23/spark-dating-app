<?php

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the `conversation_user` pivot table.
 *
 * Links users to the conversations they participate in (many-to-many) and
 * tracks each participant's read position via `last_read_at`, which powers the
 * unread-message indicator without a separate reads table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversation_user', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Conversation::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();

            // When this participant last opened the conversation. Messages newer
            // than this timestamp are considered unread for them.
            $table->timestamp('last_read_at')->nullable();

            // created_at / updated_at — populated via the relation's
            // withTimestamps(); records when the user joined the conversation.
            $table->timestamps();

            // A user can only be attached to a conversation once.
            $table->unique(['conversation_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversation_user');
    }
};
