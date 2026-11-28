<header id="main-navbar" class="fixed inset-x-0 top-0 z-50 transition-all duration-300 bg-[#0B1F33]/95 backdrop-blur-md border-b border-white/10">
    <nav class="max-w-7xl mx-auto flex h-20 items-center justify-between px-4 sm:px-6 lg:px-8" aria-label="Main Navigation">
        <!-- Brand Logo on Left -->
        <a href="#hero" class="flex items-center focus:outline-none focus:ring-1 focus:ring-champagne-gold/50 rounded-md py-1">
            <x-logo theme="dark" size="md" />
        </a>

        <!-- Desktop Navigation Links -->
        <ul class="hidden md:flex items-center gap-8">
            <li>
                <a href="#hero" class="text-sm font-medium text-white hover:text-champagne-gold transition-colors py-2">Home</a>
            </li>
            <li>
                <a href="#services" class="text-sm font-medium text-slate-300 hover:text-white transition-colors py-2">Services</a>
            </li>
            <li>
                <a href="#solutions" class="text-sm font-medium text-slate-300 hover:text-white transition-colors py-2">Solutions</a>
            </li>
            <li>
                <a href="#about" class="text-sm font-medium text-slate-300 hover:text-white transition-colors py-2">About</a>
            </li>
            <li>
                <a href="#contact" class="text-sm font-medium text-slate-300 hover:text-white transition-colors py-2">Contact</a>
            </li>
        </ul>

        <!-- Primary CTA Button -->
        <div class="hidden md:flex items-center">
            <a href="{{ \App\Support\Anneta::whatsappUrl("Hello ANNETA Technologies, I would like to consult on software solutions for my business.") }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md text-sm font-bold text-dark-navy bg-champagne-gold hover:bg-soft-gold transition-colors">
                <span>Let's Talk</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <!-- Mobile Menu Toggle Button -->
        <button type="button"
                id="mobile-nav-toggle"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Toggle navigation menu"
                class="p-2 text-slate-300 hover:text-white hover:bg-white/10 rounded-md md:hidden">
            <svg id="hamburger-icon" class="w-6 h-6 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="close-icon" class="w-6 h-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-[#0B1F33] border-b border-white/10 px-5 pt-3 pb-6 space-y-1">
        <a href="#hero" class="mobile-nav-link block px-3 py-2.5 text-sm font-medium text-white hover:text-champagne-gold border-b border-white/5">Home</a>
        <a href="#services" class="mobile-nav-link block px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-champagne-gold border-b border-white/5">Services</a>
        <a href="#solutions" class="mobile-nav-link block px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-champagne-gold border-b border-white/5">Solutions</a>
        <a href="#about" class="mobile-nav-link block px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-champagne-gold border-b border-white/5">About</a>
        <a href="#contact" class="mobile-nav-link block px-3 py-2.5 text-sm font-medium text-slate-300 hover:text-champagne-gold">Contact</a>
        <div class="pt-4">
            <a href="{{ \App\Support\Anneta::whatsappUrl("Hello ANNETA Technologies, I would like to consult on software solutions for my business.") }}"
               target="_blank"
               rel="noopener noreferrer"
               class="w-full flex items-center justify-center gap-2 px-5 py-3 rounded-md text-sm font-bold text-dark-navy bg-champagne-gold hover:bg-soft-gold transition-colors">
                <span>Let's Talk</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</header>