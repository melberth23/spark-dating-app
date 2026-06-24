<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- SEO: per-page title/description with sensible fallbacks. Signed-in
             pages are not indexed, to protect member privacy. --}}
        <title>{{ isset($title) ? $title.' · '.config('app.name') : config('app.name') }}</title>
        <meta name="description" content="{{ $description ?? 'Spark — meet people and start meaningful conversations.' }}">
        <meta name="robots" content="noindex, nofollow">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        {{-- Accessibility: let keyboard/screen-reader users skip the nav. --}}
        <a href="#main-content"
           class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:top-2 focus:left-2 focus:rounded-md focus:bg-white focus:px-4 focus:py-2 focus:text-rose-600 focus:shadow">
            Skip to content
        </a>

        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main id="main-content">
                {{-- Global flash messages, announced to assistive tech. Class
                     names are written literally so Tailwind's scanner emits
                     them (interpolated class names are not detected). --}}
                @if (session('error'))
                    <div role="alert" class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                        <div class="rounded-md bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif
                @if (session('success'))
                    <div role="alert" class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
                        <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
