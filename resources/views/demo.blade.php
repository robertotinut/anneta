<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ app()->getLocale() === 'id' ? 'Katalog Sistem & Live Demo Interaktif · ANNETA Technologies' : 'Interactive Demo & Enterprise System Catalog · ANNETA Technologies' }}</title>
    <meta name="description" content="Eksplorasi katalog sistem software kustom ANNETA Technologies: Inventaris Multi-Gudang, Pengadaan & Purchasing, HR & Payroll, Farmasi Apotek, Kasir Multi-Outlet, dan Booking Fasilitas.">
    <meta name="keywords" content="demo aplikasi bisnis, demo software inventaris wms, sistem pengadaan rfq online, hrms payroll indonesia demo, kasir retail multi cabang, booking lapangan online">
    <meta name="author" content="ANNETA Technologies">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">

    <!-- Canonical & Multilingual Hreflang Alternates -->
    <link rel="canonical" href="https://anneta.cloud/demo">
    <link rel="alternate" hreflang="id" href="{{ route('locale.switch', 'id') }}">
    <link rel="alternate" hreflang="en" href="{{ route('locale.switch', 'en') }}">
    <link rel="alternate" hreflang="x-default" href="https://anneta.cloud/demo">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ app()->getLocale() === 'id' ? 'Katalog Sistem & Live Demo Interaktif · ANNETA Technologies' : 'Interactive Demo & Enterprise System Catalog · ANNETA Technologies' }}">
    <meta property="og:description" content="Eksplorasi 6 arsitektur sistem nyata dari ANNETA: Stockora WMS, Purchasely Enterprise, SmartHR Payroll, ApotekPro, SiKasirPro, dan VenueKita.">
    <meta property="og:site_name" content="ANNETA Technologies">
    <meta property="og:locale" content="{{ app()->getLocale() === 'id' ? 'id_ID' : 'en_US' }}">
    <meta property="og:image" content="{{ asset('og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ app()->getLocale() === 'id' ? 'Katalog Sistem & Live Demo Interaktif · ANNETA Technologies' : 'Interactive Demo & Enterprise System Catalog · ANNETA Technologies' }}">
    <meta name="twitter:description" content="Eksplorasi 6 arsitektur sistem nyata: WMS Pergudangan, Pengadaan RFQ, HR Payroll, POS Kasir, dan Booking Fasilitas.">
    <meta name="twitter:image" content="{{ asset('og-image.jpg') }}">

    <x-favicon />

    <!-- Schema.org Catalog ItemList JSON-LD -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "ItemList",
        "name": "ANNETA Technologies Enterprise Systems Catalog",
        "description": "Curated collection of production-grade business software architectures.",
        "itemListElement": [
            {
                "@@type": "SoftwareApplication",
                "position": 1,
                "name": "Stockora & InventPro",
                "applicationCategory": "BusinessApplication",
                "operatingSystem": "Web, Cloud, Self-Hosted",
                "description": "Multi-warehouse inventory management with bin rack tracking, barcode scanning, and stock opname audit trail."
            },
            {
                "@@type": "SoftwareApplication",
                "position": 2,
                "name": "Purchasely Enterprise",
                "applicationCategory": "BusinessApplication",
                "operatingSystem": "Web, Cloud, Self-Hosted",
                "description": "Procurement lifecycle automation, multi-tier budget approvals, and RFQ vendor comparison."
            },
            {
                "@@type": "SoftwareApplication",
                "position": 3,
                "name": "SmartHR Enterprise",
                "applicationCategory": "BusinessApplication",
                "operatingSystem": "Web, Cloud, Self-Hosted",
                "description": "Human resources management system with geofence GPS attendance, leave approval matrices, and automated payroll."
            },
            {
                "@@type": "SoftwareApplication",
                "position": 4,
                "name": "ApotekPro Medical",
                "applicationCategory": "BusinessApplication",
                "operatingSystem": "Web, Cloud, Self-Hosted",
                "description": "Healthcare & pharmacy retail POS with batch FEFO/FIFO expiry tracking and prescription compounding."
            },
            {
                "@@type": "SoftwareApplication",
                "position": 5,
                "name": "SiKasirPro Retail Suite",
                "applicationCategory": "BusinessApplication",
                "operatingSystem": "Web, Cloud, Self-Hosted",
                "description": "Multi-outlet point of sale retail suite with thermal receipt printing and shift cash reconciliation."
            },
            {
                "@@type": "SoftwareApplication",
                "position": 6,
                "name": "VenueKita Booking Engine",
                "applicationCategory": "BusinessApplication",
                "operatingSystem": "Web, Cloud, Self-Hosted",
                "description": "Real-time sports arena and facility scheduling with hourly slot booking and deposit tracking."
            }
        ]
    }
    </script>

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F2EC] text-[#102A43] font-sans antialiased selection:bg-champagne-gold/30 min-h-screen flex flex-col">

    <!-- Demo Navigation Bar -->
    <header class="bg-[#0B1F33] text-white border-b border-white/10 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4 sm:gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <x-logo theme="dark" size="md" />
                </a>

                <div class="hidden sm:flex items-center gap-2 border-l border-white/20 pl-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-champagne-gold/15 text-soft-gold text-[10px] font-bold uppercase tracking-wider border border-champagne-gold/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-champagne-gold animate-pulse"></span>
                        <span>{{ app()->getLocale() === 'id' ? 'Katalog & Live Demo' : 'Live Catalog & Demos' }}</span>
                    </span>
                    <span class="text-xs text-slate-400">Enterprise Systems</span>
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-5">
                <!-- Language Switcher Pill -->
                <div class="inline-flex items-center rounded border border-white/20 bg-white/5 p-0.5 text-xs font-semibold">
                    <a href="{{ route('locale.switch', 'id') }}"
                       class="px-2 py-0.5 rounded transition-colors {{ app()->getLocale() === 'id' ? 'bg-champagne-gold text-dark-navy font-bold' : 'text-slate-300 hover:text-white' }}">
                        ID
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="px-2 py-0.5 rounded transition-colors {{ app()->getLocale() === 'en' ? 'bg-champagne-gold text-dark-navy font-bold' : 'text-slate-300 hover:text-white' }}">
                        EN
                    </a>
                </div>

                <a href="{{ route('home') }}"
                   class="hidden md:inline-flex items-center gap-1.5 text-xs font-semibold text-slate-300 hover:text-white transition-colors">
                    <span>← {{ app()->getLocale() === 'id' ? 'Kembali ke Beranda' : 'Back to Home' }}</span>
                </a>

                <a href="{{ \App\Support\Anneta::whatsappUrl(app()->getLocale() === 'id' ? 'Halo ANNETA Technologies, saya telah melihat katalog demo sistem dan ingin berkonsultasi mengenai solusi yang sesuai untuk bisnis saya.' : 'Hello ANNETA Technologies, I explored your demo catalog and would like to discuss custom system development.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-4 py-2 sm:px-5 sm:py-2.5 rounded-md text-xs sm:text-sm font-bold text-dark-navy bg-champagne-gold hover:bg-soft-gold transition-colors">
                    <span>{{ app()->getLocale() === 'id' ? 'Konsultasi Proyek' : 'Discuss Your Project' }}</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Top Sandbox Orientation Banner -->
    <div class="bg-[#081728] text-slate-300 py-3 px-4 border-b border-white/10 text-xs">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-champagne-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>
                    @if(app()->getLocale() === 'id')
                        <strong>Eksplorasi Sistem &amp; Portofolio:</strong> Di halaman ini Anda dapat melihat arsitektur sistem nyata yang kami bangun. Seluruh modul dapat disesuaikan 100% mengikuti SOP dan alur kerja unik perusahaan Anda.
                    @else
                        <strong>Interactive System Catalog:</strong> Explore real production-grade architectures built by ANNETA. Every workflow and rule can be tailored 100% to your specific company operations.
                    @endif
                </span>
            </div>
            <div class="flex items-center gap-2 text-[11px] text-slate-400">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Active Demonstrations · 6 Core Systems</span>
            </div>
        </div>
    </div>

    <!-- Main Workspace -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-12">

        <!-- Header Title Banner -->
        <div class="bg-white border border-stone-300 p-6 sm:p-10 rounded-lg shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                <div class="lg:col-span-8 space-y-3">
                    <span class="text-[11px] font-semibold tracking-[0.22em] text-champagne-gold uppercase block">
                        ANNETA PORTFOLIO &amp; DEMONSTRATION HUB
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-deep-navy tracking-tight leading-[1.12]">
                        @if(app()->getLocale() === 'id')
                            Katalog Sistem Teruji &amp; Demo Interaktif
                        @else
                            Enterprise System Catalog &amp; Interactive Demos
                        @endif
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl pt-1">
                        @if(app()->getLocale() === 'id')
                            Pilihan arsitektur aplikasi bisnis yang telah kami bangun dan implementasikan. Dari logistik multi-gudang dan pengadaan berjenjang, hingga HR payroll dan kasir multi-cabang.
                        @else
                            A curated collection of operational software architectures engineered for business efficiency. From multi-warehouse logistics and procurement to HR payroll and multi-outlet retail.
                        @endif
                    </p>
                </div>

                <div class="lg:col-span-4 flex flex-col justify-end space-y-2">
                    <div class="p-4 bg-[#FAF9F6] border border-stone-200 rounded text-xs space-y-2">
                        <div class="flex items-center justify-between text-slate-500">
                            <span class="font-medium">Total Sistem Katalog:</span>
                            <span class="text-deep-navy font-bold">6 Solusi Terapan</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-500">
                            <span class="font-medium">Kustomisasi Source Code:</span>
                            <span class="text-emerald-700 font-bold">100% Hak Milik Klien</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-500">
                            <span class="font-medium">Biaya Bulanan Pihak Ketiga:</span>
                            <span class="text-deep-navy font-bold">Rp 0 (Mandiri di Server Anda)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- =====================================================================
             SECTION 1: SYSTEM CATALOG DIRECTORY (The 6 Curated Systems)
             ===================================================================== -->
        <section class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-stone-300">
                <div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-deep-navy">
                        {{ app()->getLocale() === 'id' ? 'Daftar Sistem Contoh Siap Kustomisasi' : 'Featured Production Architectures' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        {{ app()->getLocale() === 'id' ? 'Pilih sistem untuk mempelajari cakupan modul atau langsung konsultasikan kustomisasi.' : 'Browse existing systems to envision how similar modules can be implemented for your company.' }}
                    </p>
                </div>

                <!-- Category Filter Pills -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
                    <a href="{{ route('demo', ['category' => 'all']) }}"
                       class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $selectedCategory === 'all' ? 'bg-[#0B1F33] text-white' : 'bg-white border border-stone-200 text-slate-600 hover:bg-slate-100' }}">
                        {{ app()->getLocale() === 'id' ? 'Semua (6)' : 'All Systems (6)' }}
                    </a>
                    <a href="{{ route('demo', ['category' => 'inventory']) }}"
                       class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $selectedCategory === 'inventory' ? 'bg-[#0B1F33] text-white' : 'bg-white border border-stone-200 text-slate-600 hover:bg-slate-100' }}">
                        {{ app()->getLocale() === 'id' ? 'Gudang & Stok' : 'Warehouse & Stock' }}
                    </a>
                    <a href="{{ route('demo', ['category' => 'purchasing']) }}"
                       class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $selectedCategory === 'purchasing' ? 'bg-[#0B1F33] text-white' : 'bg-white border border-stone-200 text-slate-600 hover:bg-slate-100' }}">
                        {{ app()->getLocale() === 'id' ? 'Pengadaan / Purchasing' : 'Purchasing' }}
                    </a>
                    <a href="{{ route('demo', ['category' => 'hr']) }}"
                       class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $selectedCategory === 'hr' ? 'bg-[#0B1F33] text-white' : 'bg-white border border-stone-200 text-slate-600 hover:bg-slate-100' }}">
                        {{ app()->getLocale() === 'id' ? 'SDM & Payroll' : 'HR & Payroll' }}
                    </a>
                    <a href="{{ route('demo', ['category' => 'retail']) }}"
                       class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $selectedCategory === 'retail' ? 'bg-[#0B1F33] text-white' : 'bg-white border border-stone-200 text-slate-600 hover:bg-slate-100' }}">
                        {{ app()->getLocale() === 'id' ? 'Retail & Kasir' : 'Retail & POS' }}
                    </a>
                    <a href="{{ route('demo', ['category' => 'facility']) }}"
                       class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $selectedCategory === 'facility' ? 'bg-[#0B1F33] text-white' : 'bg-white border border-stone-200 text-slate-600 hover:bg-slate-100' }}">
                        {{ app()->getLocale() === 'id' ? 'Booking Fasilitas' : 'Facility Scheduling' }}
                    </a>
                </div>
            </div>

            <!-- Grid of System Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($systems as $system)
                    <div class="bg-white border border-stone-300 rounded-lg p-6 flex flex-col justify-between shadow-sm hover:border-champagne-gold transition-all duration-200 group">
                        <div class="space-y-4">
                            <!-- Category Badge & Header -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $system['badge'] }}
                                </span>
                                <span class="text-[11px] font-semibold text-champagne-gold">
                                    {{ app()->getLocale() === 'id' ? $system['category_label_id'] : $system['category_label_en'] }}
                                </span>
                            </div>

                            <div>
                                <h3 class="font-serif text-2xl font-bold text-deep-navy group-hover:text-amber-800 transition-colors">
                                    {{ $system['name'] }}
                                </h3>
                                <p class="text-xs font-semibold text-slate-500 mt-1">
                                    {{ app()->getLocale() === 'id' ? $system['tagline_id'] : $system['tagline_en'] }}
                                </p>
                            </div>

                            <p class="text-xs text-slate-600 leading-relaxed border-t border-stone-100 pt-3">
                                {{ app()->getLocale() === 'id' ? $system['description_id'] : $system['description_en'] }}
                            </p>

                            <!-- Key Modules Checklist -->
                            <div class="space-y-2 pt-2 border-t border-stone-100">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">
                                    {{ app()->getLocale() === 'id' ? 'Modul Inti Unggulan:' : 'Core Operational Modules:' }}
                                </span>
                                <ul class="space-y-1.5 text-xs text-slate-700">
                                    @foreach(app()->getLocale() === 'id' ? $system['features_id'] : $system['features_en'] as $feat)
                                        <li class="flex items-start gap-2">
                                            <span class="text-champagne-gold font-bold shrink-0">✓</span>
                                            <span>{{ $feat }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- KPIs Strip -->
                            <div class="grid grid-cols-3 gap-2 p-3 bg-slate-50 rounded border border-stone-200 text-center text-xs">
                                @foreach($system['kpis'] as $kpi)
                                    <div>
                                        <span class="text-[9px] text-slate-500 uppercase block font-semibold truncate">{{ app()->getLocale() === 'id' ? $kpi['label_id'] : $kpi['label_en'] }}</span>
                                        <span class="font-bold text-deep-navy block mt-0.5 text-xs truncate">{{ $kpi['val'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Card Bottom Actions -->
                        <div class="pt-5 mt-5 border-t border-stone-200 flex flex-col gap-2.5">
                            <a href="{{ \App\Support\Anneta::whatsappUrl(app()->getLocale() === 'id' ? "Halo ANNETA Technologies, saya tertarik dengan sistem '{$system['name']}' di katalog demo. Ingin konsultasi kebutuhan kustom untuk perusahaan saya." : "Hello ANNETA Technologies, I am interested in the '{$system['name']}' system from your demo catalog. I would like to consult custom implementation.") }}"
                               target="_blank" rel="noopener noreferrer"
                               class="w-full py-2.5 px-4 text-center rounded bg-deep-navy hover:bg-dark-navy text-white text-xs font-bold uppercase tracking-wider transition-colors flex items-center justify-center gap-2">
                                <span>{{ app()->getLocale() === 'id' ? 'Konsultasikan Sistem Ini' : 'Customize This System' }}</span>
                                <span>→</span>
                            </a>

                            <a href="#interactive-suite"
                               class="w-full py-2 px-3 text-center rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                                {{ app()->getLocale() === 'id' ? 'Buka Simulasi Live Demo ↓' : 'View Live Interactive Simulation ↓' }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>


        <!-- =====================================================================
             SECTION 2: PROMINENT INTERACTIVE OPERATIONAL SUITE
             ===================================================================== -->
        <section id="interactive-suite" class="space-y-4 pt-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2 border-b border-stone-300">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-champagne-gold block">
                        HANDS-ON SIMULATOR
                    </span>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-deep-navy">
                        {{ app()->getLocale() === 'id' ? 'Simulasi Langsung Dashboard Operasional' : 'Live Operational Suite Showcase' }}
                    </h2>
                </div>
                <div class="text-xs text-slate-500">
                    {{ app()->getLocale() === 'id' ? 'Klik tombol dan tab di bawah untuk berinteraksi secara realtime' : 'Click tabs and actions below to test interactive responses' }}
                </div>
            </div>

            <div class="pt-2">
                <x-solutions-preview />
            </div>
        </section>


        <!-- Toast Notification Container -->
        <div id="demo-toast"
             class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none max-w-md w-full bg-[#0B1F33] text-white p-4 rounded-lg shadow-2xl border border-champagne-gold/40 flex items-start gap-3">
            <div class="w-6 h-6 rounded-full bg-champagne-gold text-dark-navy flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                ✓
            </div>
            <div class="flex-1">
                <h4 class="text-xs font-bold text-soft-gold" id="demo-toast-title">Aksi Simulasi Berhasil</h4>
                <p class="text-xs text-slate-300 mt-0.5" id="demo-toast-body">Perintah operasional telah disimulasikan pada lingkungan sandbox.</p>
            </div>
            <button type="button" onclick="hideToast()" class="text-slate-400 hover:text-white pointer-events-auto text-xs">✕</button>
        </div>


        <!-- =====================================================================
             SECTION 3: WHY CHOOSE ANNETA FOR CUSTOM SOFTWARE
             ===================================================================== -->
        <div class="bg-white border border-stone-300 rounded-lg p-8 sm:p-10 shadow-sm">
            <div class="max-w-3xl mb-8">
                <span class="text-[11px] font-semibold tracking-[0.2em] text-champagne-gold uppercase block mb-2">
                    THE ANNETA ADVANTAGE
                </span>
                <h3 class="font-serif text-3xl font-bold text-deep-navy">
                    {{ app()->getLocale() === 'id' ? 'Mengapa Memilih Custom Software Dibanding Aplikasi Jadi?' : 'Why Custom Architecture Beats Generic Pre-Packaged Tools' }}
                </h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    {{ app()->getLocale() === 'id' ? 'Aplikasi template di pasaran kerap memaksa bisnis Anda menyesuaikan SOP mereka, mengenakan biaya langganan per-user yang membengkak, dan membatasi integrasi.' : 'Off-the-shelf software forces your operations into rigid boxes, charges recurring per-user fees, and creates data silos.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 border-t border-stone-200 pt-8 text-xs text-slate-700">
                <div class="space-y-2">
                    <span class="font-serif italic text-2xl text-champagne-gold block">01</span>
                    <h4 class="font-bold text-deep-navy text-sm">{{ app()->getLocale() === 'id' ? '100% Hak Milik Source Code' : '100% Code Ownership' }}</h4>
                    <p class="text-slate-500 leading-relaxed">
                        {{ app()->getLocale() === 'id' ? 'Aplikasi dan database sepenuhnya milik perusahaan Anda tanpa ketergantungan biaya lisensi bulanan pihak ketiga.' : 'You own your code, database, and business logic without mandatory recurring subscription fees.' }}
                    </p>
                </div>

                <div class="space-y-2">
                    <span class="font-serif italic text-2xl text-champagne-gold block">02</span>
                    <h4 class="font-bold text-deep-navy text-sm">{{ app()->getLocale() === 'id' ? 'Sesuai SOP & Alur Eksisting' : 'Preserves Your Exact SOPs' }}</h4>
                    <p class="text-slate-500 leading-relaxed">
                        {{ app()->getLocale() === 'id' ? 'Kami memetakan formulir, hierarki persetujuan bertingkat, dan aturan stok persis seperti cara kerja tim Anda di lapangan.' : 'We map forms, validation rules, and approval hierarchies directly to your verified internal workflows.' }}
                    </p>
                </div>

                <div class="space-y-2">
                    <span class="font-serif italic text-2xl text-champagne-gold block">03</span>
                    <h4 class="font-bold text-deep-navy text-sm">{{ app()->getLocale() === 'id' ? 'Privasi & Kedaulatan Data' : 'Dedicated Data Sovereignty' }}</h4>
                    <p class="text-slate-500 leading-relaxed">
                        {{ app()->getLocale() === 'id' ? 'Data operasional Anda berada di server privat Anda sendiri dengan jaminan Zero Third-Party Sharing.' : 'Your trade secrets and operational metrics remain isolated on private infrastructure.' }}
                    </p>
                </div>
            </div>
        </div>


        <!-- Bottom Consultation CTA Callout -->
        <div class="bg-[#0B1F33] text-white rounded-lg p-8 sm:p-12 border border-white/10 shadow-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <span class="text-[11px] font-semibold tracking-[0.2em] text-champagne-gold uppercase block">
                        DISCUSS YOUR REQUIREMENTS
                    </span>
                    <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-white">
                        @if(app()->getLocale() === 'id')
                            Ingin Membangun Solusi yang Dirancang Khusus untuk Bisnis Anda?
                        @else
                            Ready to Engineer a Tailored System for Your Enterprise?
                        @endif
                    </h3>
                    <p class="text-sm text-slate-300 leading-relaxed max-w-2xl">
                        @if(app()->getLocale() === 'id')
                            Diskusikan kendala operasional Anda bersama tim ANNETA Technologies. Kami akan membantu merumuskan arsitektur sistem, modul, dan estimasi waktu pengembangan.
                        @else
                            Consult your operational bottlenecks directly with the ANNETA Technologies engineering team. We will outline the exact system architecture, required modules, and timeline.
                        @endif
                    </p>
                </div>

                <div class="lg:col-span-4 flex flex-col gap-3">
                    <a href="{{ \App\Support\Anneta::whatsappUrl(app()->getLocale() === 'id' ? 'Halo ANNETA Technologies, saya ingin konsultasi mengenai implementasi sistem kustom untuk bisnis saya.' : 'Hello ANNETA Technologies, I would like to schedule a consultation for custom software development.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="w-full text-center py-3.5 px-6 rounded bg-champagne-gold hover:bg-soft-gold text-dark-navy text-xs font-bold uppercase tracking-wider transition-colors shadow">
                        {{ app()->getLocale() === 'id' ? 'Konsultasikan Kebutuhan Anda →' : 'Initiate Project Dialogue →' }}
                    </a>
                    <a href="{{ route('home') }}#contact"
                       class="w-full text-center py-3.5 px-6 rounded bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition-colors border border-white/20">
                        {{ app()->getLocale() === 'id' ? 'Isi Formulir Penjajakan Proyek' : 'Submit Project Inquiry' }}
                    </a>
                </div>
            </div>
        </div>

    </main>

    <!-- Global Footer -->
    <footer class="bg-[#0B1F33] border-t border-white/10 text-slate-400 py-6 text-xs text-center mt-auto">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div>
                &copy; {{ date('Y') }} ANNETA Technologies. {{ app()->getLocale() === 'id' ? 'Hak cipta dilindungi.' : 'All rights reserved.' }}
            </div>
            <div class="flex items-center gap-4 text-slate-300">
                <a href="{{ route('home') }}" class="hover:text-champagne-gold transition-colors">{{ app()->getLocale() === 'id' ? 'Halaman Utama' : 'Homepage' }}</a>
                <span>·</span>
                <a href="{{ route('demo') }}" class="hover:text-champagne-gold transition-colors">{{ app()->getLocale() === 'id' ? 'Katalog Demo' : 'Demo Catalog' }}</a>
                <span>·</span>
                <a href="{{ route('home') }}#contact" class="hover:text-champagne-gold transition-colors">{{ app()->getLocale() === 'id' ? 'Kontak' : 'Contact' }}</a>
            </div>
        </div>
    </footer>

    <!-- Interactive Demo Helper Script -->
    <script>
        var toastTimeout;

        function showDemoActionToast(title, message) {
            var toast = document.getElementById('demo-toast');
            var toastTitle = document.getElementById('demo-toast-title');
            var toastBody = document.getElementById('demo-toast-body');

            if (!toast) return;

            if (title) toastTitle.textContent = title;
            if (message) toastBody.textContent = message;

            toast.classList.remove('translate-y-24', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');

            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(function () {
                hideToast();
            }, 4000);
        }

        function hideToast() {
            var toast = document.getElementById('demo-toast');
            if (!toast) return;
            toast.classList.remove('translate-y-0', 'opacity-100');
            toast.classList.add('translate-y-24', 'opacity-0');
        }

        document.addEventListener('DOMContentLoaded', function () {
            var actionButtons = document.querySelectorAll('#solutions-interactive-container button');
            actionButtons.forEach(function (btn) {
                if (btn.classList.contains('solution-tab-btn')) return;

                btn.addEventListener('click', function (e) {
                    var text = btn.textContent.trim();
                    var isId = document.documentElement.lang === 'id';
                    var title = isId ? 'Aksi Simulasi Berhasil' : 'Simulated Action Executed';
                    var msg = isId
                        ? 'Fitur "' + text + '" berhasil disimulasikan pada lingkungan sandbox.'
                        : 'Action "' + text + '" was simulated in the sandbox environment.';

                    showDemoActionToast(title, msg);
                });
            });
        });
    </script>
</body>
</html>
