@php($title = 'Browse members')
<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">Browse members</h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($profiles->isEmpty())
                <div class="bg-white rounded-lg shadow-sm p-10 text-center text-gray-600">
                    No members to show yet. Check back soon!
                </div>
            @else
                {{-- A semantic list of member cards; one <li> per profile. --}}
                <ul role="list" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 px-4 sm:px-0">
                    @foreach ($profiles as $profile)
                        <li class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
                            <div class="p-6 flex-1">
                                <h2 class="text-lg font-semibold text-gray-900">
                                    {{ $profile->user->name }}@if ($profile->age), {{ $profile->age }}@endif
                                </h2>
                                @if ($profile->location)
                                    <p class="mt-1 text-sm text-gray-500">{{ $profile->location }}</p>
                                @endif
                                @if ($profile->bio)
                                    <p class="mt-3 text-sm text-gray-700">{{ Str::limit($profile->bio, 120) }}</p>
                                @endif
                            </div>
                            <div class="px-6 pb-6">
                                <a href="{{ route('members.show', $profile->user) }}"
                                   class="inline-block w-full text-center rounded-md border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-medium text-rose-700 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                    View profile<span class="sr-only"> of {{ $profile->user->name }}</span>
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-8 px-4 sm:px-0">
                    {{ $profiles->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
