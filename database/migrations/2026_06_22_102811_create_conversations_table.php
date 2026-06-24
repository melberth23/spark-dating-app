<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the `conversations` table.
 *
 * A conversation is a container for messages exchanged between participants.
 * Participants are stored in the `conversation_user` pivot, which keeps the
 * model flexible (1:1 today, group chats later) without schema changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // Denormalised "last activity" timestamp so the conversation list
            // can be ordered without an aggregate join over `messages`.
            $table->timestamp('last_message_at')->nullable()->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
