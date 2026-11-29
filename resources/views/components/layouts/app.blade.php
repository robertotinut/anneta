<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? __('landing.meta.title') }}</title>
    <meta name="description" content="{{ $description ?? __('landing.meta.description') }}">

    <!-- Open Graph / Meta -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://anneta.cloud/">
    <meta property="og:title" content="{{ $title ?? __('landing.meta.title') }}">
    <meta property="og:description" content="{{ $description ?? __('landing.hero.description') }}">
    <meta property="og:site_name" content="ANNETA Technologies">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? __('landing.meta.title') }}">
    <meta name="twitter:description" content="{{ $description ?? __('landing.hero.description') }}">

    <link rel="canonical" href="https://anneta.cloud/">

    <x-favicon />

    <!-- Editorial Serif & Sans Typography -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,600i,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F6F4EF] text-[#102A43] font-sans antialiased selection:bg-champagne-gold/30">
    <!-- Main Sticky Navigation -->
    <x-navbar />

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Global Footer -->
    <x-footer />
</body>
</html>