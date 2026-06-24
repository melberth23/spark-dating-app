<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Lists the current user's conversations, opens a single thread, and starts a
 * new conversation with another member. Posting messages lives in
 * {@see MessageController} to keep each action single-purpose.
 */
class ConversationController extends Controller
{
    /**
     * Inbox: every conversation the user takes part in, most recent first.
     */
    public function index(Request $request): View
    {
        $conversations = $request->user()->conversations()
            // Eager-load only what the list renders to avoid N+1 queries.
            ->with(['participants:id,name', 'latestMessage'])
            ->orderByDesc('last_message_at')
            ->get();

        return view('conversations.index', [
            'conversations' => $conversations,
            'currentUser' => $request->user(),
        ]);
    }

    /**
     * Open a conversation and mark it read for the current user.
     */
    public function show(Request $request, Conversation $conversation): View
    {
        // Only participants may read a thread (ConversationPolicy::view).
        $this->authorize('view', $conversation);

        $conversation->load(['participants:id,name', 'messages.sender:id,name']);

        // Advance this participant's read pointer so the unread badge clears.
        $request->user()->conversations()->updateExistingPivot($conversation->id, [
            'last_read_at' => now(),
        ]);

        return view('conversations.show', [
            'conversation' => $conversation,
            'other' => $conversation->otherParticipant($request->user()),
            'currentUser' => $request->user(),
        ]);
    }

    /**
     * Start (or reopen) a 1:1 conversation with another member, then redirect
     * to it. Idempotent: contacting the same person twice reuses the thread.
     */
    public function store(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot start a conversation with yourself.');
        }

        $user->loadMissing('profile');
        abort_unless($user->hasCompleteProfile(), 404);

        $conversation = Conversation::findOrCreateBetween($request->user(), $user);

        Log::info('Conversation opened', [
            'conversation_id' => $conversation->id,
            'initiator_id' => $request->user()->id,
            'recipient_id' => $user->id,
        ]);

        return redirect()->route('conversations.show', $conversation);
    }
}
