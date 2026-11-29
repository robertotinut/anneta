<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? __('landing.meta.title') }}</title>
    <meta name="description" content="{{ $description ?? __('landing.meta.description') }}">
    <meta name="keywords" content="{{ app()->getLocale() === 'id' ? 'software kustom, jasa pembuatan web enterprise, sistem inventaris pergudangan wms, erp pengadaan purchasing rfq, hrms payroll indonesia, aplikasi kasir pos multi outlet, booking lapangan, annetas technologies' : 'custom enterprise software, bespoke web application development, multi-warehouse wms, procurement purchasing erp, hrms payroll software, multi-outlet pos, facility booking engine, anneta technologies' }}">
    <meta name="author" content="ANNETA Technologies">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <!-- Canonical & Multilingual Hreflang Alternates -->
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="id" href="{{ route('locale.switch', 'id') }}">
    <link rel="alternate" hreflang="en" href="{{ route('locale.switch', 'en') }}">
    <link rel="alternate" hreflang="x-default" href="{{ url('/') }}">

    <!-- Open Graph / Facebook / LinkedIn / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? __('landing.meta.title') }}">
    <meta property="og:description" content="{{ $description ?? __('landing.hero.description') }}">
    <meta property="og:site_name" content="ANNETA Technologies">
    <meta property="og:locale" content="{{ app()->getLocale() === 'id' ? 'id_ID' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ app()->getLocale() === 'id' ? 'en_US' : 'id_ID' }}">
    <meta property="og:image" content="{{ asset('og-image.jpg') }}">
    <meta property="og:image:secure_url" content="{{ asset('og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:alt" content="ANNETA Technologies · Engineering Better Business">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $title ?? __('landing.meta.title') }}">
    <meta name="twitter:description" content="{{ $description ?? __('landing.hero.description') }}">
    <meta name="twitter:image" content="{{ asset('og-image.jpg') }}">
    <meta name="twitter:image:alt" content="ANNETA Technologies · Enterprise Software Solutions">

    <x-favicon />

    <!-- Schema.org Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@graph": [
            {
                "@@type": "Organization",
                "@@id": "https://anneta.cloud/#organization",
                "name": "ANNETA Technologies",
                "legalName": "ANNETA Technologies",
                "url": "https://anneta.cloud",
                "logo": {
                    "@@type": "ImageObject",
                    "url": "{{ asset('android-chrome-512x512.png') }}",
                    "width": 512,
                    "height": 512
                },
                "image": "{{ asset('og-image.jpg') }}",
                "description": "{{ __('landing.meta.description') }}",
                "email": "{{ \App\Support\Anneta::email() }}",
                "telephone": "+62-858-5454-3488",
                "contactPoint": [
                    {
                        "@@type": "ContactPoint",
                        "telephone": "+62-858-5454-3488",
                        "contactType": "sales",
                        "availableLanguage": ["Indonesian", "English"]
                    }
                ]
            },
            {
                "@@type": "ProfessionalService",
                "@@id": "https://anneta.cloud/#service",
                "name": "ANNETA Technologies",
                "url": "https://anneta.cloud",
                "image": "{{ asset('og-image.jpg') }}",
                "priceRange": "$$",
                "telephone": "+62-858-5454-3488",
                "serviceType": [
                    "Custom Enterprise Software Development",
                    "Multi-Warehouse Inventory & Logistics Management (WMS)",
                    "Procurement Lifecycle & RFQ Approval ERP",
                    "HRMS & Automated Geofence Payroll",
                    "Multi-Outlet Retail Point of Sale (POS)",
                    "Online Facility & Sports Arena Booking Engine"
                ],
                "areaServed": "ID"
            },
            {
                "@@type": "WebSite",
                "@@id": "https://anneta.cloud/#website",
                "url": "https://anneta.cloud",
                "name": "ANNETA Technologies",
                "description": "Engineering Better Business.",
                "publisher": {
                    "@@id": "https://anneta.cloud/#organization"
                },
                "inLanguage": ["id", "en"]
            }
        ]
    }
    </script>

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