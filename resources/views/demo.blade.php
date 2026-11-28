<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ app()->getLocale() === 'id' ? 'Live Demo Sistem Operasional · ANNETA Technologies' : 'Live Interactive Demo · ANNETA Technologies' }}</title>
    <meta name="description" content="Simulasi interaktif modul aplikasi bisnis kustom ANNETA Technologies: Inventaris & Pergudangan, Pengadaan & Purchasing, serta Manajemen Operasional Produksi.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:600,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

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
                        <span>Interactive Prototype</span>
                    </span>
                    <span class="text-xs text-slate-400">v2.4 Enterprise</span>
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
                    <span>← {{ app()->getLocale() === 'id' ? 'Kembali ke Web' : 'Back to Website' }}</span>
                </a>

                <a href="{{ \App\Support\Anneta::whatsappUrl(app()->getLocale() === 'id' ? 'Halo ANNETA Technologies, saya telah mencoba Live Demo dan ingin konsultasi sistem kustom untuk bisnis saya.' : 'Hello ANNETA Technologies, I tested your Live Demo and would like to discuss custom system development.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-4 py-2 sm:px-5 sm:py-2.5 rounded-md text-xs sm:text-sm font-bold text-dark-navy bg-champagne-gold hover:bg-soft-gold transition-colors">
                    <span>{{ app()->getLocale() === 'id' ? 'Konsultasi Kustom' : 'Discuss Your Custom System' }}</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Top Demo Orientation Notice -->
    <div class="bg-[#081728] text-slate-300 py-3 px-4 border-b border-white/10 text-xs">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-champagne-gold shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>
                    @if(app()->getLocale() === 'id')
                        <strong>Simulasi Demo Interaktif:</strong> Jelajahi fungsionalitas modul operasional di bawah ini. Anda dapat berpindah tab modul, melihat ringkasan metrik, dan menekan tombol simulasi aksi.
                    @else
                        <strong>Interactive Demo Environment:</strong> Explore real-world operational workflows below. Switch modules, examine key performance indicators, and trigger simulated enterprise actions.
                    @endif
                </span>
            </div>
            <div class="flex items-center gap-2 text-[11px] text-slate-400">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Sandbox Mode · Sample Data Set</span>
            </div>
        </div>
    </div>

    <!-- Main Workspace Canvas -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

        <!-- Header Title Banner -->
        <div class="bg-white border border-stone-300 p-6 sm:p-8 rounded-lg shadow-sm">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                <div class="lg:col-span-8 space-y-2">
                    <span class="text-[11px] font-semibold tracking-[0.22em] text-champagne-gold uppercase block">
                        ANNETA OPERATIONAL SUITE · LIVE DEMO
                    </span>
                    <h1 class="font-serif text-3xl sm:text-4xl lg:text-[2.6rem] font-bold text-deep-navy tracking-tight leading-tight">
                        @if(app()->getLocale() === 'id')
                            Simulasi Software Bisnis &amp; Operasional Terpadu
                        @else
                            Applied Enterprise Operations &amp; Systems Showcase
                        @endif
                    </h1>
                    <p class="text-sm text-slate-600 leading-relaxed max-w-2xl pt-1">
                        @if(app()->getLocale() === 'id')
                            Platform software kustom yang menghubungkan lantai gudang, divisi purchasing, dan kontrol produksi ke dalam satu visibilitas terpusat tanpa hambatan rekonsiliasi manual.
                        @else
                            Custom business software connecting warehouse floors, procurement teams, and shop-floor execution into unified, reliable visibility.
                        @endif
                    </p>
                </div>

                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 justify-end">
                    <div class="p-3 bg-slate-50 border border-stone-200 rounded text-xs space-y-1">
                        <div class="flex justify-between text-slate-500">
                            <span>Status Server:</span>
                            <span class="text-emerald-700 font-bold">Online · 99.98%</span>
                        </div>
                        <div class="flex justify-between text-slate-500">
                            <span>Database:</span>
                            <span class="text-deep-navy font-semibold">MySQL Enterprise</span>
                        </div>
                        <div class="flex justify-between text-slate-500">
                            <span>Arsitektur:</span>
                            <span class="text-deep-navy font-semibold">Dedicated Isolated</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Interactive Module Showcase -->
        <div>
            <x-solutions-preview />
        </div>

        <!-- Demonstration Action Toast Notification -->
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

        <!-- Bottom Consultation CTA Callout -->
        <div class="bg-[#0B1F33] text-white rounded-lg p-8 sm:p-12 border border-white/10 shadow-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <span class="text-[11px] font-semibold tracking-[0.2em] text-champagne-gold uppercase block">
                        TAILORED ENTERPRISE ARCHITECTURE
                    </span>
                    <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-white">
                        @if(app()->getLocale() === 'id')
                            Ingin Mengembangkan Sistem Serupa Sesuai Alur Bisnis Anda?
                        @else
                            Ready to Build a Tailored System for Your Exact Workflows?
                        @endif
                    </h3>
                    <p class="text-sm text-slate-300 leading-relaxed max-w-2xl">
                        @if(app()->getLocale() === 'id')
                            Setiap perusahaan memiliki alur approval, formulir, dan pelaporan yang berbeda. ANNETA Technologies merancang dan membangun sistem perangkat lunak yang presisi mengikuti kebutuhan spesifik Anda.
                        @else
                            Every enterprise maintains unique approval matrices, inventory rules, and reporting pipelines. ANNETA Technologies crafts custom software precisely mapped to your operational reality.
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
                <a href="{{ route('home') }}#solutions" class="hover:text-champagne-gold transition-colors">{{ app()->getLocale() === 'id' ? 'Solusi' : 'Solutions' }}</a>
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

        // Attach simulated interactive click triggers to demo buttons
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
