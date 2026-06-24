@php($title = 'Messages')
<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">Messages</h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if ($conversations->isEmpty())
                <div class="bg-white rounded-lg shadow-sm p-10 text-center text-gray-600">
                    <p>You have no conversations yet.</p>
                    <a href="{{ route('browse.index') }}" class="mt-3 inline-block text-rose-600 hover:text-rose-700 font-medium">Browse members &rarr;</a>
                </div>
            @else
                <ul role="list" class="bg-white rounded-lg shadow-sm divide-y divide-gray-100">
                    @foreach ($conversations as $conversation)
                        @php($other = $conversation->otherParticipant($currentUser))
                        @php($unread = $conversation->isUnreadFor($currentUser))
                        <li>
                            <a href="{{ route('conversations.show', $conversation) }}"
                               class="flex items-center justify-between gap-4 px-6 py-4 hover:bg-gray-50 focus:outline-none focus:bg-gray-50">
                                <div class="min-w-0">
                                    <p class="text-gray-900 {{ $unread ? 'font-semibold' : 'font-medium' }}">
                                        {{ $other?->name ?? 'Unknown member' }}
                                    </p>
                                    @if ($conversation->latestMessage)
                                        <p class="mt-0.5 truncate text-sm {{ $unread ? 'text-gray-900' : 'text-gray-500' }}">
                                            {{ Str::limit($conversation->latestMessage->body, 60) }}
                                        </p>
                                    @else
                                        <p class="mt-0.5 text-sm text-gray-400 italic">No messages yet</p>
                                    @endif
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    @if ($conversation->last_message_at)
                                        <time class="text-xs text-gray-400" datetime="{{ $conversation->last_message_at->toIso8601String() }}">
                                            {{ $conversation->last_message_at->diffForHumans() }}
                                        </time>
                                    @endif
                                    @if ($unread)
                                        <span class="h-2.5 w-2.5 rounded-full bg-rose-600" aria-label="Unread"></span>
                                    @endif
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-app-layout>
