<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bangsal - Kolaborasi Talent & UMKM')</title>


    {{-- SEO Primary --}}
    <meta name="description" content="@yield('meta_description', 'Default description')" />
    <meta name="keywords" content="@yield('meta_keywords', 'default, keywords')" />
    <meta name="author" content="Muhammad Faishal">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('canonical', url()->current())" />

    {{-- Open Graph --}}
    <meta property="og:type" content="website" />
    <meta property="og:title" content="@yield('og_title', 'Default OG Title')" />
    <meta property="og:description" content="@yield('og_description', 'Default OG Description')" />
    <meta property="og:url" content="@yield('og_url', url()->current())" />
    <meta property="og:image" content=" {{ asset('img/loggo.webp') }}" />

    {{-- Twitter / X Card --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('twitter_title', 'Default Twitter Title')" />
    <meta name="twitter:description" content="@yield('twitter_description', 'Default Twitter Description')" />
    <meta name="twitter:image" content="@yield('twitter_image', asset('img/default.webp'))" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('img/loggo.webp') }}">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>

<body class="font-sans antialiased">
    <x-banner />

    <div class="min-h-screen bg-gray-100">
        @livewire('navigation-menu')

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

    @stack('modals')

    @livewireScripts
</body>

</html>
