<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'ANNETA Technologies | Engineering Better Business.' }}</title>
    <meta name="description" content="{{ $description ?? 'ANNETA Technologies builds custom business applications, inventory & warehouse systems, purchasing workflows, and production management software that simplify operations and improve efficiency.' }}">

    <!-- Open Graph / Meta -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://anneta.cloud/">
    <meta property="og:title" content="{{ $title ?? 'ANNETA Technologies | Engineering Better Business.' }}">
    <meta property="og:description" content="Custom software solutions designed to simplify operations, improve productivity, and move your business forward.">
    <meta property="og:site_name" content="ANNETA Technologies">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'ANNETA Technologies | Engineering Better Business.' }}">
    <meta name="twitter:description" content="Custom software solutions designed to simplify operations, improve productivity, and move your business forward.">

    <link rel="canonical" href="https://anneta.cloud/">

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