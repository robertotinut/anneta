<div class="w-full rounded-lg border border-white/15 bg-[#0F243C] shadow-[0_24px_60px_rgba(0,0,0,0.45)] overflow-hidden">
    <!-- Top Application Window Bar -->
    <div class="flex items-center justify-between px-4 py-2.5 bg-[#081728] border-b border-white/10 gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <div class="flex items-center gap-1.5 shrink-0">
                <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-slate-600"></span>
            </div>
            <span class="text-[11px] font-medium text-slate-300 truncate">
                {{ __('landing.hero.mockup.app_title') }}
            </span>
        </div>
        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-emerald-500/10 border border-emerald-400/25 text-[10px] font-medium text-emerald-300 shrink-0">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            <span>{{ __('landing.hero.mockup.status') }}</span>
        </div>
    </div>

    <!-- Workspace Layout -->
    <div class="grid grid-cols-12 text-xs font-sans">

        <!-- Compact Dark Sidebar (3 Cols on sm+, hidden on ultra-narrow or icon-compact) -->
        <div class="col-span-3 bg-[#0A1C30] border-r border-white/10 p-3 sm:p-4 flex flex-col justify-between">
            <div class="space-y-4">
                <!-- App Identity -->
                <div class="flex items-center gap-2 pb-3 border-b border-white/10">
                    <span class="w-4 h-4 shrink-0">
                        <svg viewBox="0 0 44 44" fill="none" class="w-full h-full">
                            <path d="M7 36L21 6H26L12 36H7Z" fill="#E8C477" />
                            <path d="M22 6L37 36H31.5L19 12L22 6Z" fill="#D5A441" />
                        </svg>
                    </span>
                    <span class="text-[11px] font-bold tracking-wider text-white hidden sm:inline">ANNETA</span>
                </div>

                <!-- Sidebar Nav -->
                <div class="space-y-1">
                    <div class="flex items-center gap-2 px-2 py-1.5 rounded bg-white/10 text-soft-gold font-semibold">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span class="text-[11px] hidden sm:inline">{{ __('landing.hero.mockup.dashboard') }}</span>
                    </div>
                    <div class="flex items-center gap-2 px-2 py-1.5 rounded text-slate-400">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span class="text-[11px] hidden sm:inline">{{ __('landing.hero.mockup.inventory') }}</span>
                    </div>
                    <div class="flex items-center gap-2 px-2 py-1.5 rounded text-slate-400">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span class="text-[11px] hidden sm:inline">{{ __('landing.hero.mockup.purchasing') }}</span>
                    </div>
                    <div class="flex items-center gap-2 px-2 py-1.5 rounded text-slate-400">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                        <span class="text-[11px] hidden sm:inline">{{ __('landing.hero.mockup.production') }}</span>
                    </div>
                    <div class="flex items-center gap-2 px-2 py-1.5 rounded text-slate-400">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="text-[11px] hidden sm:inline">{{ __('landing.hero.mockup.reports') }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-white/10 hidden sm:block">
                <span class="text-[9px] uppercase tracking-wider text-slate-400 block">{{ __('landing.hero.mockup.workspace_label') }}</span>
                <span class="text-[10px] font-medium text-slate-200">{{ __('landing.hero.mockup.workspace_name') }}</span>
            </div>
        </div>

        <!-- Clean Light Main Canvas (9 Cols) -->
        <div class="col-span-9 bg-[#F8FAFC] p-4 sm:p-5 text-slate-800 space-y-3.5">

            <!-- Top Header -->
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-200">
                <div>
                    <h3 class="text-sm font-bold text-deep-navy leading-tight">{{ __('landing.hero.mockup.overview_title') }}</h3>
                    <p class="text-[10px] text-slate-500">{{ __('landing.hero.mockup.overview_desc') }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-1 rounded bg-white border border-slate-200 text-[10px] font-semibold text-slate-600">
                        {{ __('landing.hero.mockup.period') }}
                    </span>
                    <span class="px-2.5 py-1 rounded bg-deep-navy text-white text-[10px] font-semibold">
                        {{ __('landing.hero.mockup.export_btn') }}
                    </span>
                </div>
            </div>

            <!-- 3 KPI Cards -->
            <div class="grid grid-cols-3 gap-2.5">
                <div class="bg-white p-2.5 sm:p-3 rounded-md border border-slate-200/90">
                    <span class="text-[9px] font-semibold text-slate-500 uppercase tracking-wider block">{{ __('landing.hero.mockup.kpi_total_inventory') }}</span>
                    <div class="text-sm sm:text-base font-extrabold text-deep-navy mt-0.5">24,580</div>
                    <span class="text-[9px] font-medium text-emerald-700 block mt-0.5">+4.2% vs last month</span>
                </div>

                <div class="bg-white p-2.5 sm:p-3 rounded-md border border-slate-200/90">
                    <span class="text-[9px] font-semibold text-slate-500 uppercase tracking-wider block truncate">{{ __('landing.hero.mockup.kpi_open_po') }}</span>
                    <div class="text-sm sm:text-base font-extrabold text-deep-navy mt-0.5">12</div>
                    <span class="text-[9px] font-medium text-amber-700 block mt-0.5">3 pending approval</span>
                </div>

                <div class="bg-white p-2.5 sm:p-3 rounded-md border border-slate-200/90">
                    <span class="text-[9px] font-semibold text-slate-500 uppercase tracking-wider block truncate">{{ __('landing.hero.mockup.kpi_prod_orders') }}</span>
                    <div class="text-sm sm:text-base font-extrabold text-deep-navy mt-0.5">8</div>
                    <span class="text-[9px] font-medium text-sky-700 block mt-0.5">94% on schedule</span>
                </div>
            </div>

            <!-- Visual Charts Row -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                <!-- Left 7 Cols: Inventory Movement Bar Chart (Jul-Dec) -->
                <div class="sm:col-span-7 bg-white p-3 rounded-md border border-slate-200/90 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold text-deep-navy">{{ __('landing.hero.mockup.chart_movement') }}</span>
                        <div class="flex items-center gap-2 text-[9px] text-slate-500">
                            <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 bg-deep-navy inline-block"></span>Inbound</span>
                            <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 bg-champagne-gold inline-block"></span>Outbound</span>
                        </div>
                    </div>

                    <div class="h-20 flex items-end justify-between gap-2 pt-2 border-b border-slate-100 pb-1">
                        <div class="flex-1 flex items-end justify-center gap-0.5 h-full">
                            <div class="w-2 bg-deep-navy h-[48%]"></div>
                            <div class="w-2 bg-champagne-gold h-[38%]"></div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-0.5 h-full">
                            <div class="w-2 bg-deep-navy h-[62%]"></div>
                            <div class="w-2 bg-champagne-gold h-[50%]"></div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-0.5 h-full">
                            <div class="w-2 bg-deep-navy h-[55%]"></div>
                            <div class="w-2 bg-champagne-gold h-[45%]"></div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-0.5 h-full">
                            <div class="w-2 bg-deep-navy h-[78%]"></div>
                            <div class="w-2 bg-champagne-gold h-[66%]"></div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-0.5 h-full">
                            <div class="w-2 bg-deep-navy h-[70%]"></div>
                            <div class="w-2 bg-champagne-gold h-[60%]"></div>
                        </div>
                        <div class="flex-1 flex items-end justify-center gap-0.5 h-full">
                            <div class="w-2 bg-deep-navy h-[92%]"></div>
                            <div class="w-2 bg-champagne-gold h-[80%]"></div>
                        </div>
                    </div>

                    <div class="flex justify-between text-[8px] text-slate-400 pt-1.5 px-1">
                        <span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span>
                    </div>
                </div>

                <!-- Right 5 Cols: Order Fulfillment Summary Card -->
                <div class="sm:col-span-5 bg-white p-3 rounded-md border border-slate-200/90 flex flex-col justify-between space-y-2.5">
                    <div>
                        <span class="text-[11px] font-bold text-deep-navy block">Order Fulfillment</span>
                        <div class="text-xl font-extrabold text-deep-navy mt-1">98.4%</div>
                        <span class="text-[9px] text-slate-500">Fulfillment accuracy rate</span>
                    </div>

                    <div class="space-y-2 pt-1">
                        <div>
                            <div class="flex items-center justify-between text-[9px] mb-1">
                                <span class="font-medium text-slate-600">Warehouse Sync</span>
                                <span class="font-bold text-deep-navy">99%</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 overflow-hidden">
                                <div class="h-full bg-deep-navy w-[99%]"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between text-[9px] mb-1">
                                <span class="font-medium text-slate-600">PO Processing</span>
                                <span class="font-bold text-deep-navy">94%</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-100 overflow-hidden">
                                <div class="h-full bg-champagne-gold w-[94%]"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Compact Live Operations Table -->
            <div class="bg-white rounded-md border border-slate-200/90 overflow-hidden">
                <div class="px-3 py-1.5 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between">
                    <span class="text-[9px] font-bold text-deep-navy uppercase tracking-wider">Live Operations</span>
                    <span class="text-[9px] text-slate-400">Updated now</span>
                </div>
                <div class="divide-y divide-slate-100 text-[10px]">
                    <div class="px-3 py-2 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-semibold text-deep-navy block truncate">SKU-4012 · Industrial Packaging Roll</span>
                            <span class="text-[9px] text-slate-400 block">WH-Central · Rack A-12</span>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold shrink-0">Optimal</span>
                    </div>
                    <div class="px-3 py-2 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-semibold text-deep-navy block truncate">PO-2025-104 · PT Nusantara Steel</span>
                            <span class="text-[9px] text-slate-400 block">Procurement Division</span>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-sky-50 text-sky-700 font-semibold shrink-0">Approved</span>
                    </div>
                    <div class="px-3 py-2 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-semibold text-deep-navy block truncate">WO-8821 · Modular Assembly Line A</span>
                            <span class="text-[9px] text-slate-400 block">Production Floor</span>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-semibold shrink-0">In Progress</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>