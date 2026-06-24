<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Handles posting messages into an existing conversation.
 */
class MessageController extends Controller
{
    /**
     * Persist a new message.
     *
     * Authorisation (the sender must be a participant) is enforced by
     * {@see StoreMessageRequest::authorize()}. The insert and the
     * conversation's `last_message_at` bump are wrapped in a transaction so the
     * inbox ordering can never drift out of sync with the messages table.
     */
    public function store(StoreMessageRequest $request, Conversation $conversation): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request, $conversation): void {
                /** @var Message $message */
                $message = $conversation->messages()->create([
                    'user_id' => $request->user()->id,
                    'body' => $request->validated('body'),
                ]);

                $conversation->forceFill(['last_message_at' => $message->created_at])->save();

                // The sender has, by definition, "read" up to their own message.
                $request->user()->conversations()->updateExistingPivot($conversation->id, [
                    'last_read_at' => $message->created_at,
                ]);
            });
        } catch (\Throwable $e) {
            // Log with context but never leak internals to the user.
            Log::error('Failed to send message', [
                'conversation_id' => $conversation->id,
                'user_id' => $request->user()->id,
                'exception' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Your message could not be sent. Please try again.');
        }

        return redirect()->route('conversations.show', $conversation);
    }
}
