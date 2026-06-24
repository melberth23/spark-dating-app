@php($title = 'Dashboard')
<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">
            Welcome back, {{ Auth::user()->name }}
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Prompt to complete the profile until the user has done so. --}}
            @unless (Auth::user()->hasCompleteProfile())
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-6" role="status">
                    <h2 class="font-semibold text-amber-900">Finish setting up your profile</h2>
                    <p class="mt-1 text-sm text-amber-800">
                        Add your age and a short bio so other members can find you and say hello.
                    </p>
                    <a href="{{ route('profile.edit') }}"
                       class="mt-3 inline-block rounded-md bg-amber-600 px-4 py-2 text-sm font-medium text-white hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                        Complete profile
                    </a>
                </div>
            @endunless

            <div class="grid gap-6 sm:grid-cols-2">
                <a href="{{ route('browse.index') }}"
                   class="block bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition focus:outline-none focus:ring-2 focus:ring-rose-500">
                    <h2 class="font-semibold text-lg text-gray-900">Browse members</h2>
                    <p class="mt-1 text-sm text-gray-600">Discover people and view their profiles.</p>
                </a>

                <a href="{{ route('conversations.index') }}"
                   class="block bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition focus:outline-none focus:ring-2 focus:ring-rose-500">
                    <h2 class="font-semibold text-lg text-gray-900">Messages</h2>
                    <p class="mt-1 text-sm text-gray-600">Read and reply to your conversations.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
