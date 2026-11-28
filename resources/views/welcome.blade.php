<x-layouts.app>

    <!-- =========================================================================
         SECTION A: HERO SECTION
         ========================================================================= -->
    <section id="hero" class="relative bg-[#0B1F33] text-white pt-32 pb-20 lg:pt-40 lg:pb-28 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <!-- Left Column: Brand Positioning & CTA (6 Cols) -->
                <div class="lg:col-span-6 space-y-6">
                    <!-- Eyebrow Text with Clean Gold Accent Line -->
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-px bg-champagne-gold shrink-0"></span>
                        <span class="text-xs font-semibold tracking-[0.2em] text-champagne-gold uppercase">
                            {{ __('landing.hero.eyebrow') }}
                        </span>
                    </div>

                    <!-- Main Headline -->
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-[3.75rem] font-semibold text-white tracking-tight leading-[1.12]">
                        {{ __('landing.hero.title_line1') }}<br>
                        <span class="text-soft-gold">{{ __('landing.hero.title_line2') }}</span>
                    </h1>

                    <!-- Supporting Description -->
                    <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-xl">
                        {{ __('landing.hero.description') }}
                    </p>

                    <!-- Clean CTA Buttons -->
                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <a href="#solutions"
                           class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-md text-sm font-bold text-dark-navy bg-champagne-gold hover:bg-soft-gold transition-colors">
                            <span>{{ __('landing.hero.btn_solutions') }}</span>
                            <span aria-hidden="true">→</span>
                        </a>

                        <a href="#contact"
                           class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-md text-sm font-semibold text-white bg-white/[0.06] hover:bg-white/10 border border-white/20 transition-colors">
                            <span>{{ __('landing.hero.btn_contact') }}</span>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Business Software Interface Showcase (6 Cols) -->
                <div class="lg:col-span-6">
                    <x-hero-laptop />
                </div>

            </div>
        </div>
    </section>


    <!-- =========================================================================
         SECTION B: BUSINESS CHALLENGES (Editorial Split Ledger)
         ========================================================================= -->
    <section id="challenges" class="relative bg-[#F6F4EF] py-24 lg:py-32 border-b border-stone-300/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

                <!-- Left Sticky Editorial Column (5 Cols) -->
                <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-6">
                    <div>
                        <span class="text-[11px] font-semibold tracking-[0.22em] text-champagne-gold uppercase block mb-3">
                            {{ __('landing.challenges.badge') }}
                        </span>
                        <h2 class="font-serif text-4xl sm:text-5xl font-semibold text-deep-navy tracking-tight leading-[1.08]">
                            {{ __('landing.challenges.title') }}
                        </h2>
                        <div class="w-14 h-px bg-champagne-gold mt-6"></div>
                    </div>

                    <p class="text-sm sm:text-base text-slate-gray leading-relaxed max-w-md">
                        {{ __('landing.challenges.subtitle') }}
                    </p>
                </div>

                <!-- Right Borderless Typographic Vertical Ledger (7 Cols) -->
                <div class="lg:col-span-7 divide-y divide-stone-300/80 border-y border-stone-300/80">

                    <!-- Row I -->
                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">I</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-1.5">{{ __('landing.challenges.c1_title') }}</h3>
                            <p class="text-sm text-slate-gray leading-relaxed">
                                {{ __('landing.challenges.c1_desc') }}
                            </p>
                        </div>
                    </div>

                    <!-- Row II -->
                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">II</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-1.5">{{ __('landing.challenges.c2_title') }}</h3>
                            <p class="text-sm text-slate-gray leading-relaxed">
                                {{ __('landing.challenges.c2_desc') }}
                            </p>
                        </div>
                    </div>

                    <!-- Row III -->
                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">III</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-1.5">{{ __('landing.challenges.c3_title') }}</h3>
                            <p class="text-sm text-slate-gray leading-relaxed">
                                {{ __('landing.challenges.c3_desc') }}
                            </p>
                        </div>
                    </div>

                    <!-- Row IV -->
                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">IV</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-1.5">{{ __('landing.challenges.c4_title') }}</h3>
                            <p class="text-sm text-slate-gray leading-relaxed">
                                {{ __('landing.challenges.c4_desc') }}
                            </p>
                        </div>
                    </div>

                    <!-- Row V -->
                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">V</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-1.5">{{ __('landing.challenges.c5_title') }}</h3>
                            <p class="text-sm text-slate-gray leading-relaxed">
                                {{ __('landing.challenges.c5_desc') }}
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>


    <!-- =========================================================================
         SECTION C: OUR SERVICES (Asymmetric Editorial Directory)
         ========================================================================= -->
    <section id="services" class="relative bg-white py-24 lg:py-32 border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

                <!-- Left Practice Areas Intro (4 Cols) -->
                <div class="lg:col-span-4 space-y-6">
                    <div>
                        <span class="text-[11px] font-semibold tracking-[0.22em] text-champagne-gold uppercase block mb-3">
                            {{ __('landing.services.badge') }}
                        </span>
                        <h2 class="font-serif text-4xl sm:text-[2.75rem] font-semibold text-deep-navy tracking-tight leading-[1.08]">
                            {{ __('landing.services.title') }}
                        </h2>
                        <div class="w-14 h-px bg-champagne-gold mt-6"></div>
                    </div>

                    <p class="text-sm sm:text-base text-slate-gray leading-relaxed">
                        {{ __('landing.services.subtitle') }}
                    </p>

                    <div class="pt-6 border-t border-stone-200">
                        <span class="text-[10px] font-semibold tracking-[0.18em] uppercase text-slate-400 block mb-1.5">
                            {{ __('landing.services.note_label') }}
                        </span>
                        <p class="text-xs text-slate-gray leading-relaxed">
                            {{ __('landing.services.note_text') }}
                        </p>
                    </div>
                </div>

                <!-- Right Architectural Hairline Matrix (8 Cols) -->
                <div class="lg:col-span-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 border-t border-stone-200">

                        <!-- Service 01: Custom Software Development -->
                        <div class="py-8 md:pr-8 border-b border-stone-200 md:border-r flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <span class="font-serif italic text-xl text-champagne-gold">01</span>
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-deep-navy transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-2">{{ __('landing.services.s1_title') }}</h3>
                                <p class="text-sm text-slate-gray leading-relaxed">
                                    {{ __('landing.services.s1_desc') }}
                                </p>
                            </div>
                        </div>

                        <!-- Service 02: Inventory & Warehouse Management -->
                        <div class="py-8 md:pl-8 border-b border-stone-200 flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <span class="font-serif italic text-xl text-champagne-gold">02</span>
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-deep-navy transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-2">{{ __('landing.services.s2_title') }}</h3>
                                <p class="text-sm text-slate-gray leading-relaxed">
                                    {{ __('landing.services.s2_desc') }}
                                </p>
                            </div>
                        </div>

                        <!-- Service 03: Purchasing Management Systems -->
                        <div class="py-8 md:pr-8 border-b border-stone-200 md:border-r flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <span class="font-serif italic text-xl text-champagne-gold">03</span>
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-deep-navy transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-2">{{ __('landing.services.s3_title') }}</h3>
                                <p class="text-sm text-slate-gray leading-relaxed">
                                    {{ __('landing.services.s3_desc') }}
                                </p>
                            </div>
                        </div>

                        <!-- Service 04: Production Management Systems -->
                        <div class="py-8 md:pl-8 border-b border-stone-200 flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <span class="font-serif italic text-xl text-champagne-gold">04</span>
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-deep-navy transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-2">{{ __('landing.services.s4_title') }}</h3>
                                <p class="text-sm text-slate-gray leading-relaxed">
                                    {{ __('landing.services.s4_desc') }}
                                </p>
                            </div>
                        </div>

                        <!-- Service 05: Business Process Automation -->
                        <div class="py-8 md:pr-8 border-b border-stone-200 md:border-r flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <span class="font-serif italic text-xl text-champagne-gold">05</span>
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-deep-navy transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-2">{{ __('landing.services.s5_title') }}</h3>
                                <p class="text-sm text-slate-gray leading-relaxed">
                                    {{ __('landing.services.s5_desc') }}
                                </p>
                            </div>
                        </div>

                        <!-- Service 06: Web Application Development -->
                        <div class="py-8 md:pl-8 border-b border-stone-200 flex flex-col justify-between group">
                            <div>
                                <div class="flex items-center justify-between mb-5">
                                    <span class="font-serif italic text-xl text-champagne-gold">06</span>
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-deep-navy transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-deep-navy mb-2">{{ __('landing.services.s6_title') }}</h3>
                                <p class="text-sm text-slate-gray leading-relaxed">
                                    {{ __('landing.services.s6_desc') }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- =========================================================================
         SECTION D: FEATURED SOLUTIONS (Single Prominent Realistic Showcase)
         ========================================================================= -->
    <section id="solutions" class="relative bg-[#F6F4EF] py-24 lg:py-32 border-b border-stone-300/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Editorial Header -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end mb-12 lg:mb-14">
                <div class="lg:col-span-7">
                    <span class="text-[11px] font-semibold tracking-[0.22em] text-champagne-gold uppercase block mb-3">
                        {{ __('landing.solutions.badge') }}
                    </span>
                    <h2 class="font-serif text-4xl sm:text-5xl font-semibold text-deep-navy tracking-tight leading-[1.08]">
                        {{ __('landing.solutions.title') }}
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-sm sm:text-base text-slate-gray leading-relaxed">
                        {{ __('landing.solutions.subtitle') }}
                    </p>
                </div>
            </div>

            <!-- Prominent Dashboard Showcase -->
            <x-solutions-preview />

            <!-- Interactive Catalog Invitation Banner -->
            <div class="mt-12 rounded-xl bg-[#0B1F33] text-white p-7 sm:p-9 border border-white/10 shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold text-champagne-gold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-champagne-gold animate-pulse"></span>
                        <span>{{ app()->getLocale() === 'id' ? 'Katalog Sistem Lengkap' : 'Full System Catalog' }}</span>
                    </div>
                    <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-white">
                        {{ app()->getLocale() === 'id' ? 'Ingin mencoba demo sistem kustom lainnya?' : 'Looking to explore more operational system prototypes?' }}
                    </h3>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        {{ app()->getLocale() === 'id' ? 'Kunjungi katalog interaktif kami untuk melihat arsitektur & simulasi alur Multi-Gudang (WMS), Pengadaan (Purchasing & RFQ), HR & Geofence Payroll, POS Apotek & Kasir Retail, hingga Booking Lapangan.' : 'Browse our interactive catalog featuring live workflows for Multi-Warehouse WMS, Procurement & RFQ, HR & Geofence Payroll, Pharmacy & Multi-Outlet POS, and Sports Facility Booking Engines.' }}
                    </p>
                </div>
                <a href="{{ route('demo') }}"
                   class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-md text-sm font-bold text-dark-navy bg-champagne-gold hover:bg-soft-gold shrink-0 transition-colors shadow-md">
                    <span>{{ app()->getLocale() === 'id' ? 'Buka Katalog & Live Demo' : 'Explore System Catalog' }}</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>

        </div>
    </section>


    <!-- =========================================================================
         SECTION E: WHY ANNETA (Deep Navy Editorial Monograph)
         ========================================================================= -->
    <section id="about" class="relative bg-[#0B1F33] text-white py-24 lg:py-32 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

                <!-- Left Editorial Narrative (5 Cols) -->
                <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-6">
                    <div>
                        <span class="text-[11px] font-semibold tracking-[0.22em] text-champagne-gold uppercase block mb-3">
                            {{ __('landing.why.badge') }}
                        </span>
                        <h2 class="font-serif text-4xl sm:text-5xl font-semibold text-white tracking-tight leading-[1.08]">
                            {{ __('landing.why.title') }}
                        </h2>
                        <div class="w-14 h-px bg-champagne-gold mt-6"></div>
                    </div>

                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-md">
                        {{ __('landing.why.subtitle') }}
                    </p>
                </div>

                <!-- Right Borderless Horizontal Hairline Rows (7 Cols) -->
                <div class="lg:col-span-7 divide-y divide-white/15 border-y border-white/15">

                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">01</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-white mb-1.5">{{ __('landing.why.p1_title') }}</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">
                                {{ __('landing.why.p1_desc') }}
                            </p>
                        </div>
                    </div>

                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">02</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-white mb-1.5">{{ __('landing.why.p2_title') }}</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">
                                {{ __('landing.why.p2_desc') }}
                            </p>
                        </div>
                    </div>

                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">03</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-white mb-1.5">{{ __('landing.why.p3_title') }}</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">
                                {{ __('landing.why.p3_desc') }}
                            </p>
                        </div>
                    </div>

                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">04</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-white mb-1.5">{{ __('landing.why.p4_title') }}</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">
                                {{ __('landing.why.p4_desc') }}
                            </p>
                        </div>
                    </div>

                    <div class="py-7 flex items-start gap-6 sm:gap-8">
                        <span class="font-serif italic text-2xl text-champagne-gold w-8 shrink-0 pt-0.5">05</span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-white mb-1.5">{{ __('landing.why.p5_title') }}</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">
                                {{ __('landing.why.p5_desc') }}
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>


    <!-- =========================================================================
         SECTION F: OUR PROCESS (Minimalist Horizontal Timeline)
         ========================================================================= -->
    <section id="process" class="relative bg-[#F6F4EF] py-24 lg:py-32 border-b border-stone-300/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Editorial Header -->
            <div class="max-w-2xl mb-16">
                <span class="text-[11px] font-semibold tracking-[0.22em] text-champagne-gold uppercase block mb-3">
                    {{ __('landing.process.badge') }}
                </span>
                <h2 class="font-serif text-4xl sm:text-5xl font-semibold text-deep-navy tracking-tight">
                    {{ __('landing.process.title') }}
                </h2>
                <p class="text-sm sm:text-base text-slate-gray mt-3 leading-relaxed">
                    {{ __('landing.process.subtitle') }}
                </p>
            </div>

            <!-- Minimalist 4-Column Horizontal Timeline (No Cards) -->
            <div class="border-t border-stone-400 pt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

                <!-- Step 01: Discovery -->
                <div class="relative pt-2">
                    <div class="hidden lg:block absolute -top-[45px] left-0 w-2.5 h-2.5 bg-champagne-gold"></div>
                    <span class="font-serif text-5xl font-light text-champagne-gold block leading-none mb-5">01</span>
                    <h3 class="text-lg font-bold text-deep-navy mb-2">{{ __('landing.process.s1_title') }}</h3>
                    <p class="text-sm text-slate-gray leading-relaxed">
                        {{ __('landing.process.s1_desc') }}
                    </p>
                </div>

                <!-- Step 02: Planning -->
                <div class="relative pt-2">
                    <div class="hidden lg:block absolute -top-[45px] left-0 w-2.5 h-2.5 bg-champagne-gold"></div>
                    <span class="font-serif text-5xl font-light text-champagne-gold block leading-none mb-5">02</span>
                    <h3 class="text-lg font-bold text-deep-navy mb-2">{{ __('landing.process.s2_title') }}</h3>
                    <p class="text-sm text-slate-gray leading-relaxed">
                        {{ __('landing.process.s2_desc') }}
                    </p>
                </div>

                <!-- Step 03: Development -->
                <div class="relative pt-2">
                    <div class="hidden lg:block absolute -top-[45px] left-0 w-2.5 h-2.5 bg-champagne-gold"></div>
                    <span class="font-serif text-5xl font-light text-champagne-gold block leading-none mb-5">03</span>
                    <h3 class="text-lg font-bold text-deep-navy mb-2">{{ __('landing.process.s3_title') }}</h3>
                    <p class="text-sm text-slate-gray leading-relaxed">
                        {{ __('landing.process.s3_desc') }}
                    </p>
                </div>

                <!-- Step 04: Deployment & Support -->
                <div class="relative pt-2">
                    <div class="hidden lg:block absolute -top-[45px] left-0 w-2.5 h-2.5 bg-champagne-gold"></div>
                    <span class="font-serif text-5xl font-light text-champagne-gold block leading-none mb-5">04</span>
                    <h3 class="text-lg font-bold text-deep-navy mb-2">{{ __('landing.process.s4_title') }}</h3>
                    <p class="text-sm text-slate-gray leading-relaxed">
                        {{ __('landing.process.s4_desc') }}
                    </p>
                </div>

            </div>

        </div>
    </section>


    <!-- =========================================================================
         SECTION G: CONTACT & CONSULTATION
         ========================================================================= -->
    <section id="contact" class="relative bg-white py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

                <!-- Left Editorial CTA & Direct Channels (5 Cols) -->
                <div class="lg:col-span-5 space-y-8">
                    <div>
                        <span class="text-[11px] font-semibold tracking-[0.22em] text-champagne-gold uppercase block mb-3">
                            {{ __('landing.contact.badge') }}
                        </span>
                        <h2 class="font-serif text-4xl sm:text-5xl font-semibold text-deep-navy tracking-tight leading-[1.08]">
                            {{ __('landing.contact.title_main') }} <span class="italic font-normal text-champagne-gold">{{ __('landing.contact.title_italic') }}</span>
                        </h2>
                        <div class="w-14 h-px bg-champagne-gold mt-6"></div>
                    </div>

                    <p class="text-sm sm:text-base text-slate-gray leading-relaxed">
                        {{ __('landing.contact.subtitle') }}
                    </p>

                    <!-- Primary WhatsApp CTA -->
                    <div>
                        <a href="{{ \App\Support\Anneta::whatsappUrl() }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-3 px-7 py-4 bg-[#0B1F33] hover:bg-deep-navy text-white border border-[#0B1F33] text-xs font-bold uppercase tracking-[0.16em] transition-colors">
                            <svg class="w-4 h-4 fill-champagne-gold shrink-0" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.974.55 1.776.812 2.796.812 3.179 0 5.767-2.587 5.768-5.766 0-3.18-2.588-5.799-5.768-5.799zm3.387 8.24c-.144.405-.837.774-1.17.822-.312.043-.687.067-2.128-.535-1.716-.717-2.825-2.455-2.91-2.57-.087-.114-.694-.925-.694-1.765 0-.84.44-1.253.597-1.425.158-.173.345-.216.46-.216.115 0 .23 0 .33.006.107.006.25.04.388.373.144.346.49 1.199.533 1.286.044.086.072.187.015.301-.058.115-.087.187-.173.287-.087.1-.184.223-.263.298-.09.086-.184.18-.079.36.105.18.468.772 1.004 1.25.69.615 1.272.805 1.452.894.18.087.288.072.396-.057.108-.13.46-.535.584-.722.122-.187.245-.158.41-.097.166.06.994.469 1.165.556.172.086.287.13.33.202.043.072.043.418-.101.823z" />
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 1.891.523 3.662 1.433 5.178L2 22l4.981-1.399C8.423 21.493 10.154 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.636 0-3.15-.49-4.417-1.332l-.317-.21-2.966.833.847-2.893-.231-.334C4.043 14.807 3.5 13.456 3.5 12c0-4.687 3.813-8.5 8.5-8.5s8.5 3.813 8.5 8.5-3.813 8.5-8.5 8.5z" />
                            </svg>
                            <span>{{ __('landing.contact.wa_cta') }}</span>
                        </a>
                    </div>

                    <!-- Hairline-Separated Direct Contact Directory -->
                    <div class="border-t border-stone-200 divide-y divide-stone-200 pt-2">
                        <div class="py-4 flex items-center justify-between gap-4">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">WhatsApp</span>
                            <a href="{{ \App\Support\Anneta::whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-deep-navy hover:text-champagne-gold transition-colors">
                                {{ \App\Support\Anneta::phoneDisplay() }}
                            </a>
                        </div>
                        <div class="py-4 flex items-center justify-between gap-4">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">Email</span>
                            <a href="mailto:{{ \App\Support\Anneta::email() }}" class="text-sm font-semibold text-deep-navy hover:text-champagne-gold transition-colors">
                                {{ \App\Support\Anneta::email() }}
                            </a>
                        </div>
                        <div class="py-4 flex items-center justify-between gap-4">
                            <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">Website</span>
                            <span class="text-sm font-semibold text-deep-navy">{{ \App\Support\Anneta::website() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right Clean Architectural Consultation Form (7 Cols) -->
                <div class="lg:col-span-7 bg-[#F6F4EF] border border-stone-300/90 p-8 sm:p-12">

                    @if (session('inquiry_success'))
                        <div class="mb-7 p-5 bg-white border-l-4 border-l-emerald-700 border border-stone-200">
                            <h4 class="font-bold text-sm text-deep-navy">{{ __('landing.contact.success_title') }}</h4>
                            <p class="text-xs text-slate-gray mt-1">{{ session('inquiry_success') }}</p>
                            @if (session('inquiry_whatsapp_url'))
                                <a href="{{ session('inquiry_whatsapp_url') }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 mt-3 text-xs font-bold text-deep-navy underline hover:text-champagne-gold">
                                    <span>{{ __('landing.contact.success_wa_btn') }}</span>
                                </a>
                            @endif
                        </div>
                    @endif

                    <div class="mb-8 pb-5 border-b border-stone-300">
                        <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-deep-navy">{{ __('landing.contact.form_title') }}</h3>
                        <p class="text-xs sm:text-sm text-slate-gray mt-1.5">
                            {{ __('landing.contact.form_desc') }}
                        </p>
                    </div>

                    <form action="{{ route('inquiry.store') }}" method="POST" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-[10px] font-bold uppercase tracking-[0.16em] text-deep-navy mb-2">{{ __('landing.contact.field_name') }}</label>
                                <input type="text" id="name" name="name" required placeholder="{{ __('landing.contact.placeholder_name') }}"
                                       value="{{ old('name') }}"
                                       class="w-full px-4 py-3 bg-white border border-stone-300 text-sm text-deep-navy placeholder-slate-400 focus:outline-none focus:border-deep-navy transition-colors">
                                @error('name')
                                    <span class="text-xs text-red-600 mt-1.5 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="company" class="block text-[10px] font-bold uppercase tracking-[0.16em] text-deep-navy mb-2">{{ __('landing.contact.field_company') }}</label>
                                <input type="text" id="company" name="company" placeholder="{{ __('landing.contact.placeholder_company') }}"
                                       value="{{ old('company') }}"
                                       class="w-full px-4 py-3 bg-white border border-stone-300 text-sm text-deep-navy placeholder-slate-400 focus:outline-none focus:border-deep-navy transition-colors">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="whatsapp" class="block text-[10px] font-bold uppercase tracking-[0.16em] text-deep-navy mb-2">{{ __('landing.contact.field_phone') }}</label>
                                <input type="tel" id="whatsapp" name="whatsapp" required placeholder="{{ __('landing.contact.placeholder_phone') }}"
                                       value="{{ old('whatsapp') }}"
                                       class="w-full px-4 py-3 bg-white border border-stone-300 text-sm text-deep-navy placeholder-slate-400 focus:outline-none focus:border-deep-navy transition-colors">
                                @error('whatsapp')
                                    <span class="text-xs text-red-600 mt-1.5 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="service" class="block text-[10px] font-bold uppercase tracking-[0.16em] text-deep-navy mb-2">{{ __('landing.contact.field_service') }}</label>
                                <select id="service" name="service"
                                        class="w-full px-4 py-3 bg-white border border-stone-300 text-sm text-deep-navy focus:outline-none focus:border-deep-navy transition-colors">
                                    @foreach(__('landing.contact.services_options') as $valKey => $optLabel)
                                        <option value="{{ $valKey }}" @selected(old('service') === $valKey)>{{ $optLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="budget" class="block text-[10px] font-bold uppercase tracking-[0.16em] text-deep-navy mb-2">{{ __('landing.contact.field_timeline') }}</label>
                            <select id="budget" name="budget"
                                    class="w-full px-4 py-3 bg-white border border-stone-300 text-sm text-deep-navy focus:outline-none focus:border-deep-navy transition-colors">
                                @foreach(__('landing.contact.timeline_options') as $timeVal => $timeLabel)
                                    <option value="{{ $timeVal }}" @selected(old('budget', '1 - 3 Months') === $timeVal)>{{ $timeLabel }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-[10px] font-bold uppercase tracking-[0.16em] text-deep-navy mb-2">{{ __('landing.contact.field_message') }}</label>
                            <textarea id="message" name="message" rows="4" required
                                      placeholder="{{ __('landing.contact.placeholder_message') }}"
                                      class="w-full px-4 py-3 bg-white border border-stone-300 text-sm text-deep-navy placeholder-slate-400 focus:outline-none focus:border-deep-navy transition-colors">{{ old('message') }}</textarea>
                            @error('message')
                                <span class="text-xs text-red-600 mt-1.5 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <button type="submit"
                                    class="px-8 py-3.5 bg-champagne-gold hover:bg-soft-gold text-dark-navy text-xs font-bold uppercase tracking-[0.16em] transition-colors cursor-pointer">
                                {{ __('landing.contact.submit_btn') }}
                            </button>
                            <span class="text-[11px] text-slate-gray">
                                {{ __('landing.contact.confidential') }}
                            </span>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

</x-layouts.app>
