@php($title = $user->name)
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="font-semibold text-xl text-gray-800 leading-tight">{{ $user->name }}'s profile</h1>
            <a href="{{ route('browse.index') }}" class="text-sm text-rose-600 hover:text-rose-700">&larr; Back to browse</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <article class="bg-white rounded-lg shadow-sm p-8">
                <header>
                    <h2 class="text-2xl font-semibold text-gray-900">
                        {{ $user->name }}@if ($user->profile->age), {{ $user->profile->age }}@endif
                    </h2>
                    <dl class="mt-2 space-y-1 text-sm text-gray-500">
                        @if ($user->profile->gender)
                            <div class="flex gap-2"><dt class="font-medium text-gray-600">Gender:</dt><dd>{{ $user->profile->gender }}</dd></div>
                        @endif
                        @if ($user->profile->location)
                            <div class="flex gap-2"><dt class="font-medium text-gray-600">Location:</dt><dd>{{ $user->profile->location }}</dd></div>
                        @endif
                    </dl>
                </header>

                @if ($user->profile->bio)
                    <div class="mt-6">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">About</h3>
                        {{-- nl2br + e() keeps line breaks while escaping any HTML in user input. --}}
                        <p class="mt-2 text-gray-800 leading-relaxed">{!! nl2br(e($user->profile->bio)) !!}</p>
                    </div>
                @endif

                @unless ($isSelf)
                    <div class="mt-8 border-t border-gray-100 pt-6">
                        <form method="POST" action="{{ route('conversations.start', $user) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-md bg-rose-600 px-4 py-3 text-sm font-medium text-white hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                Message {{ $user->name }}
                            </button>
                        </form>
                    </div>
                @else
                    <div class="mt-8 border-t border-gray-100 pt-6">
                        <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-rose-600 hover:text-rose-700">Edit your profile &rarr;</a>
                    </div>
                @endunless
            </article>
        </div>
    </div>
</x-app-layout>
