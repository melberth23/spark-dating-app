@php($title = $other ? 'Chat with '.$other->name : 'Conversation')
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="font-semibold text-xl text-gray-800 leading-tight">
                @if ($other)
                    <a href="{{ route('members.show', $other) }}" class="hover:text-rose-600">{{ $other->name }}</a>
                @else
                    Conversation
                @endif
            </h1>
            <a href="{{ route('conversations.index') }}" class="text-sm text-rose-600 hover:text-rose-700">&larr; All messages</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm flex flex-col" style="height: 70vh;">

                {{-- Message history. aria-live keeps screen readers informed as
                     the thread updates after sending. --}}
                <div class="flex-1 overflow-y-auto p-6 space-y-4" aria-live="polite">
                    @forelse ($conversation->messages as $message)
                        @php($mine = $message->user_id === $currentUser->id)
                        <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[75%]">
                                <div class="rounded-2xl px-4 py-2 text-sm {{ $mine ? 'bg-rose-600 text-white rounded-br-sm' : 'bg-gray-100 text-gray-800 rounded-bl-sm' }}">
                                    {{ $message->body }}
                                </div>
                                <p class="mt-1 text-xs text-gray-400 {{ $mine ? 'text-right' : '' }}">
                                    <span class="sr-only">{{ $mine ? 'You' : $message->sender->name }} at </span>
                                    <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->diffForHumans() }}</time>
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-400 text-sm py-8">No messages yet — say hello!</p>
                    @endforelse
                </div>

                {{-- Composer --}}
                <form method="POST" action="{{ route('messages.store', $conversation) }}" class="border-t border-gray-100 p-4">
                    @csrf
                    <label for="body" class="sr-only">Your message</label>
                    <div class="flex gap-2">
                        <input id="body" name="body" type="text" required maxlength="2000"
                               autocomplete="off" autofocus
                               value="{{ old('body') }}"
                               placeholder="Write a message…"
                               class="flex-1 rounded-md border-gray-300 focus:border-rose-500 focus:ring-rose-500 text-sm"
                               aria-describedby="body-error">
                        <button type="submit"
                                class="rounded-md bg-rose-600 px-5 py-2 text-sm font-medium text-white hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                            Send
                        </button>
                    </div>
                    @error('body')
                        <p id="body-error" class="mt-2 text-sm text-rose-600" role="alert">{{ $message }}</p>
                    @enderror
                </form>
            </div>
        </div>
    </div>

    {{-- Scroll the history to the newest message on load. --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const log = document.querySelector('[aria-live="polite"]');
            if (log) log.scrollTop = log.scrollHeight;
        });
    </script>
</x-app-layout>
