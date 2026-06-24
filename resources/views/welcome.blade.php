<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- This is the only public, indexable page, so it carries full SEO. --}}
        <title>{{ config('app.name') }} — Meet people, start conversations</title>
        <meta name="description" content="Spark is a simple, friendly place to create a profile, browse members, and start meaningful conversations.">
        <link rel="canonical" href="{{ url('/') }}">
        <meta property="og:title" content="{{ config('app.name') }} — Meet people, start conversations">
        <meta property="og:description" content="Create a profile, browse members, and start meaningful conversations.">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url('/') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-b from-rose-50 to-white text-gray-800">
        <div class="min-h-screen flex flex-col">
            <header class="w-full">
                <nav class="max-w-5xl mx-auto flex items-center justify-between px-6 py-5" aria-label="Primary">
                    <span class="flex items-center gap-2 text-2xl font-semibold text-rose-600">
                        <span aria-hidden="true">✦</span> {{ config('app.name') }}
                    </span>
                    <div class="flex items-center gap-4 text-sm font-medium">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-md bg-rose-600 px-4 py-2 text-white hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">Open app</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-rose-600">Log in</a>
                            <a href="{{ route('register') }}" class="rounded-md bg-rose-600 px-4 py-2 text-white hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">Sign up</a>
                        @endauth
                    </div>
                </nav>
            </header>

            <main class="flex-1 flex items-center">
                <div class="max-w-3xl mx-auto px-6 py-20 text-center">
                    <h1 class="text-4xl sm:text-5xl font-semibold tracking-tight text-gray-900">
                        Meet people. Start conversations.
                    </h1>
                    <p class="mt-6 text-lg text-gray-600">
                        {{ config('app.name') }} is a simple, friendly place to share who you are,
                        browse other members, and message the ones you click with.
                    </p>
                    <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                        @auth
                            <a href="{{ route('browse.index') }}" class="w-full sm:w-auto rounded-md bg-rose-600 px-6 py-3 text-base font-medium text-white hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                Browse members
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="w-full sm:w-auto rounded-md bg-rose-600 px-6 py-3 text-base font-medium text-white hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                Create your profile
                            </a>
                            <a href="{{ route('login') }}" class="w-full sm:w-auto rounded-md border border-gray-300 bg-white px-6 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                                I already have an account
                            </a>
                        @endauth
                    </div>
                </div>
            </main>

            <footer class="py-8 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} {{ config('app.name') }}. Built with Laravel.
            </footer>
        </div>
    </body>
</html>
