<footer class="bg-[#0B1F33] border-t border-white/10 text-slate-300 font-sans pt-20 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-14 border-b border-white/10">

            <!-- Col 1: Brand & Editorial Bio (4 Cols) -->
            <div class="lg:col-span-4 space-y-5">
                <a href="#hero" class="inline-block">
                    <x-logo theme="dark" size="md" />
                </a>
                <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                    A software development company that helps businesses improve their operations through custom software and digital solutions.
                </p>
                <div class="pt-1 flex items-center gap-3">
                    <span class="w-6 h-px bg-champagne-gold"></span>
                    <span class="font-serif italic text-base text-soft-gold">Engineering Better Business.</span>
                </div>
            </div>

            <!-- Col 2: Navigation (2 Cols) -->
            <div class="lg:col-span-2 space-y-4">
                <h4 class="text-[11px] font-semibold text-champagne-gold uppercase tracking-[0.2em]">Company</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#hero" class="text-slate-300 hover:text-white transition-colors">Home</a></li>
                    <li><a href="#services" class="text-slate-300 hover:text-white transition-colors">Services</a></li>
                    <li><a href="#solutions" class="text-slate-300 hover:text-white transition-colors">Solutions</a></li>
                    <li><a href="#about" class="text-slate-300 hover:text-white transition-colors">About</a></li>
                    <li><a href="#contact" class="text-slate-300 hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>

            <!-- Col 3: Services (3 Cols) -->
            <div class="lg:col-span-3 space-y-4">
                <h4 class="text-[11px] font-semibold text-champagne-gold uppercase tracking-[0.2em]">Services</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#services" class="text-slate-300 hover:text-white transition-colors">Custom Software Development</a></li>
                    <li><a href="#services" class="text-slate-300 hover:text-white transition-colors">Inventory &amp; Warehouse Management</a></li>
                    <li><a href="#services" class="text-slate-300 hover:text-white transition-colors">Purchasing Management Systems</a></li>
                    <li><a href="#services" class="text-slate-300 hover:text-white transition-colors">Production Management Systems</a></li>
                    <li><a href="#services" class="text-slate-300 hover:text-white transition-colors">Business Process Automation</a></li>
                    <li><a href="#services" class="text-slate-300 hover:text-white transition-colors">Web Application Development</a></li>
                </ul>
            </div>

            <!-- Col 4: Contact & Solutions (3 Cols) -->
            <div class="lg:col-span-3 space-y-6">
                <div>
                    <h4 class="text-[11px] font-semibold text-champagne-gold uppercase tracking-[0.2em] mb-4">Solutions</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#solutions" class="text-slate-300 hover:text-white transition-colors">Inventory &amp; Warehouse Systems</a></li>
                        <li><a href="#solutions" class="text-slate-300 hover:text-white transition-colors">Purchasing &amp; Procurement Systems</a></li>
                        <li><a href="#solutions" class="text-slate-300 hover:text-white transition-colors">Production &amp; Operational Systems</a></li>
                    </ul>
                </div>

                <div class="pt-4 border-t border-white/10">
                    <h4 class="text-[11px] font-semibold text-champagne-gold uppercase tracking-[0.2em] mb-3">Get in Touch</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li>
                            <a href="{{ \App\Support\Anneta::whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">
                                {{ \App\Support\Anneta::phoneDisplay() }}
                            </a>
                        </li>
                        <li>
                            <a href="mailto:{{ \App\Support\Anneta::email() }}" class="hover:text-white transition-colors">
                                {{ \App\Support\Anneta::email() }}
                            </a>
                        </li>
                        <li class="text-slate-300">{{ \App\Support\Anneta::website() }}</li>
                    </ul>
                </div>
            </div>

        </div>

        <!-- Bottom Editorial Copyright Bar -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} ANNETA Technologies. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <a href="#contact" class="hover:text-slate-300 transition-colors">Consultation</a>
                <span class="text-white/15">|</span>
                <span class="text-slate-400">{{ \App\Support\Anneta::website() }}</span>
            </div>
        </div>
    </div>
</footer>