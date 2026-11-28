<div class="w-full" id="solutions-interactive-container">
    <!-- Top Editorial Module Switcher Bar (Borderless Hairline Tabs) -->
    <div class="grid grid-cols-1 md:grid-cols-3 border-t border-x border-stone-300 bg-[#ECE9E1] divide-y md:divide-y-0 md:divide-x divide-stone-300">
        <!-- Tab Button 1: Inventory & Warehouse Systems -->
        <button type="button"
                onclick="switchSolutionTab('inventory')"
                id="solution-btn-inventory"
                class="solution-tab-btn group text-left px-6 py-5 bg-white border-t-2 border-t-champagne-gold transition-colors cursor-pointer">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="solution-num font-serif italic text-base text-champagne-gold block mb-1">01</span>
                    <h3 class="text-sm sm:text-base font-bold text-deep-navy">{{ __('landing.solutions.tab1.title') }}</h3>
                    <p class="text-xs text-slate-gray mt-1">{{ __('landing.solutions.tab1.desc') }}</p>
                </div>
                <span class="solution-arrow text-champagne-gold text-sm font-bold transition-transform group-hover:translate-x-1 mt-1">→</span>
            </div>
        </button>

        <!-- Tab Button 2: Purchasing & Procurement Systems -->
        <button type="button"
                onclick="switchSolutionTab('purchasing')"
                id="solution-btn-purchasing"
                class="solution-tab-btn group text-left px-6 py-5 bg-[#ECE9E1] hover:bg-[#F6F4EF] border-t-2 border-t-transparent transition-colors cursor-pointer">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="solution-num font-serif italic text-base text-slate-400 block mb-1">02</span>
                    <h3 class="text-sm sm:text-base font-bold text-deep-navy">{{ __('landing.solutions.tab2.title') }}</h3>
                    <p class="text-xs text-slate-gray mt-1">{{ __('landing.solutions.tab2.desc') }}</p>
                </div>
                <span class="solution-arrow text-slate-400 group-hover:text-champagne-gold text-sm font-bold transition-transform group-hover:translate-x-1 mt-1">→</span>
            </div>
        </button>

        <!-- Tab Button 3: Production & Operational Systems -->
        <button type="button"
                onclick="switchSolutionTab('production')"
                id="solution-btn-production"
                class="solution-tab-btn group text-left px-6 py-5 bg-[#ECE9E1] hover:bg-[#F6F4EF] border-t-2 border-t-transparent transition-colors cursor-pointer">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="solution-num font-serif italic text-base text-slate-400 block mb-1">03</span>
                    <h3 class="text-sm sm:text-base font-bold text-deep-navy">{{ __('landing.solutions.tab3.title') }}</h3>
                    <p class="text-xs text-slate-gray mt-1">{{ __('landing.solutions.tab3.desc') }}</p>
                </div>
                <span class="solution-arrow text-slate-400 group-hover:text-champagne-gold text-sm font-bold transition-transform group-hover:translate-x-1 mt-1">→</span>
            </div>
        </button>
    </div>

    <!-- Prominent Full-Width Architectural Software Showcase Window -->
    <div class="border border-stone-300 bg-white shadow-[0_24px_60px_rgba(11,31,51,0.07)] overflow-hidden">

        <!-- Shared Realistic Top Application Bar -->
        <div class="px-5 sm:px-7 py-3.5 bg-[#0B1F33] text-white flex flex-wrap items-center justify-between gap-3 border-b border-white/10">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 bg-champagne-gold"></span>
                    <span class="text-xs font-semibold tracking-wider uppercase text-white">{{ __('landing.solutions.suite_title') }}</span>
                </div>
                <span class="hidden sm:inline text-white/25">|</span>
                <span id="solution-breadcrumb" class="hidden sm:inline text-[11px] tracking-wider uppercase text-slate-300">
                    {{ __('landing.solutions.tab1.breadcrumb') }}
                </span>
            </div>
            <div class="flex items-center gap-3 text-[11px]">
                <span class="hidden md:inline text-slate-400">System Showcase View</span>
                <span class="px-2.5 py-1 border border-white/15 bg-white/[0.05] text-slate-200 tracking-wide">
                    {{ __('landing.solutions.all_divisions') }}
                </span>
                <span class="px-2.5 py-1 bg-champagne-gold text-dark-navy font-bold tracking-wide">
                    {{ __('landing.solutions.export_csv') }}
                </span>
            </div>
        </div>

        <!-- =====================================================================
             TAB 1: INVENTORY & WAREHOUSE SYSTEMS
             ===================================================================== -->
        <div id="solution-panel-inventory" class="solution-panel block">
            <!-- 4-Column Top Metric Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 sm:divide-x divide-stone-200 border-b border-stone-200 bg-[#FAF9F6]">
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Total Active SKUs</span>
                    <span class="font-serif text-3xl font-semibold text-deep-navy mt-1 block">24,580</span>
                </div>
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Inbound Receipts</span>
                    <span class="font-serif text-3xl font-semibold text-deep-navy mt-1 block">3,240 <span class="font-sans text-xs font-medium text-slate-500">units</span></span>
                </div>
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Outbound Dispatch</span>
                    <span class="font-serif text-3xl font-semibold text-deep-navy mt-1 block">2,890 <span class="font-sans text-xs font-medium text-slate-500">units</span></span>
                </div>
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Stock Accuracy</span>
                    <span class="font-serif text-3xl font-semibold text-champagne-gold mt-1 block">99.4%</span>
                </div>
            </div>

            <!-- Main Split Workspace (8 Cols Table + 4 Cols Summary) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-stone-200">
                <!-- Left 8 Cols: Multi-Warehouse Stock & Bin Ledger Table -->
                <div class="lg:col-span-8 p-5 sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div>
                            <h4 class="text-sm font-bold text-deep-navy">Multi-Warehouse Stock &amp; Bin Ledger</h4>
                            <p class="text-xs text-slate-gray">Real-time item balances across regional facilities and rack locations</p>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500 border border-stone-200 px-2.5 py-1 bg-[#FAF9F6]">
                            Live Synchronization
                        </span>
                    </div>

                    <div class="overflow-x-auto border border-stone-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#F6F4EF] border-b border-stone-200 text-[10px] uppercase tracking-[0.14em] text-slate-600">
                                <tr>
                                    <th class="py-3 px-4 font-semibold">SKU &amp; Item Description</th>
                                    <th class="py-3 px-4 font-semibold">Warehouse &amp; Bin</th>
                                    <th class="py-3 px-4 font-semibold">Stock Allocation</th>
                                    <th class="py-3 px-4 font-semibold text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 bg-white">
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">SKU-IND-4012</span>
                                        <span class="text-[11px] text-slate-gray">Industrial Packaging Roll 45cm</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">
                                        WH-Central · Rack A-12
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-24 h-1.5 bg-stone-200 overflow-hidden">
                                                <div class="h-full bg-deep-navy w-[86%]"></div>
                                            </div>
                                            <span class="font-semibold text-deep-navy">1,420</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Optimal
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">SKU-ALM-1180</span>
                                        <span class="text-[11px] text-slate-gray">Anodized Frame Profile 3m</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">
                                        WH-East · Rack B-04
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-24 h-1.5 bg-stone-200 overflow-hidden">
                                                <div class="h-full bg-champagne-gold w-[64%]"></div>
                                            </div>
                                            <span class="font-semibold text-deep-navy">680</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-sky-50 text-sky-800 border border-sky-200">
                                            Transferring
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">SKU-PKG-0924</span>
                                        <span class="text-[11px] text-slate-gray">Thermal Barcode Label Box</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">
                                        WH-Surabaya · Zone C
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-24 h-1.5 bg-stone-200 overflow-hidden">
                                                <div class="h-full bg-amber-600 w-[22%]"></div>
                                            </div>
                                            <span class="font-semibold text-deep-navy">45</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            Reorder Triggered
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">SKU-VAL-3310</span>
                                        <span class="text-[11px] text-slate-gray">Brass Control Valve Assembly</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">
                                        WH-Central · Rack D-02
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-24 h-1.5 bg-stone-200 overflow-hidden">
                                                <div class="h-full bg-deep-navy w-[92%]"></div>
                                            </div>
                                            <span class="font-semibold text-deep-navy">910</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Optimal
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right 4 Cols: Warehouse Movement & Capabilities -->
                <div class="lg:col-span-4 p-5 sm:p-7 bg-[#FAF9F6] flex flex-col justify-between space-y-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-champagne-gold block mb-1">
                            STOCK FLOW OVERVIEW
                        </span>
                        <h4 class="text-sm font-bold text-deep-navy mb-4">Warehouse Movement &amp; Allocation</h4>

                        <!-- Monthly Flow Bars -->
                        <div class="bg-white border border-stone-200 p-4 space-y-3">
                            <div class="flex items-end justify-between gap-2 h-24 pt-2 border-b border-stone-100 pb-1">
                                <div class="flex-1 flex flex-col items-center gap-1 h-full justify-end">
                                    <div class="w-full max-w-[18px] bg-deep-navy h-[52%]"></div>
                                    <span class="text-[9px] text-slate-gray">Jul</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-1 h-full justify-end">
                                    <div class="w-full max-w-[18px] bg-deep-navy h-[68%]"></div>
                                    <span class="text-[9px] text-slate-gray">Aug</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-1 h-full justify-end">
                                    <div class="w-full max-w-[18px] bg-deep-navy h-[60%]"></div>
                                    <span class="text-[9px] text-slate-gray">Sep</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-1 h-full justify-end">
                                    <div class="w-full max-w-[18px] bg-deep-navy h-[82%]"></div>
                                    <span class="text-[9px] text-slate-gray">Oct</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-1 h-full justify-end">
                                    <div class="w-full max-w-[18px] bg-champagne-gold h-[94%]"></div>
                                    <span class="text-[9px] font-bold text-deep-navy">Nov</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-gray">
                                <span>Turnover Balance</span>
                                <span class="font-semibold text-deep-navy">Synchronized</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-stone-200">
                        <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500 block">
                            Core Capabilities
                        </span>
                        <ul class="space-y-2.5 text-xs text-deep-navy">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 bg-champagne-gold mt-1.5 shrink-0"></span>
                                <span><strong>Multi-Warehouse Synchronization:</strong> Unified stock balances across all depots.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 bg-champagne-gold mt-1.5 shrink-0"></span>
                                <span><strong>Bin &amp; Lot Traceability:</strong> Exact shelf coordinates and batch audit trails.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 bg-champagne-gold mt-1.5 shrink-0"></span>
                                <span><strong>Automated Reorder Thresholds:</strong> Alerts triggered before safety limits dip.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- =====================================================================
             TAB 2: PURCHASING & PROCUREMENT SYSTEMS
             ===================================================================== -->
        <div id="solution-panel-purchasing" class="solution-panel hidden">
            <!-- 4-Column Top Metric Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 sm:divide-x divide-stone-200 border-b border-stone-200 bg-[#FAF9F6]">
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Open Requisitions</span>
                    <span class="font-serif text-3xl font-semibold text-deep-navy mt-1 block">14</span>
                </div>
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Active Purchase Orders</span>
                    <span class="font-serif text-3xl font-semibold text-deep-navy mt-1 block">18</span>
                </div>
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Awaiting Sign-Off</span>
                    <span class="font-serif text-3xl font-semibold text-amber-700 mt-1 block">3</span>
                </div>
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Vendor On-Time SLA</span>
                    <span class="font-serif text-3xl font-semibold text-champagne-gold mt-1 block">96.4%</span>
                </div>
            </div>

            <!-- Main Split Workspace -->
            <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-stone-200">
                <div class="lg:col-span-8 p-5 sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div>
                            <h4 class="text-sm font-bold text-deep-navy">Purchase Order &amp; Multi-Tier Approval Ledger</h4>
                            <p class="text-xs text-slate-gray">Controlled authorization steps from department requisition to supplier issuance</p>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500 border border-stone-200 px-2.5 py-1 bg-[#FAF9F6]">
                            3-Way Match Ready
                        </span>
                    </div>

                    <div class="overflow-x-auto border border-stone-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#F6F4EF] border-b border-stone-200 text-[10px] uppercase tracking-[0.14em] text-slate-600">
                                <tr>
                                    <th class="py-3 px-4 font-semibold">PO &amp; Supplier</th>
                                    <th class="py-3 px-4 font-semibold">Division</th>
                                    <th class="py-3 px-4 font-semibold">Approval Chain</th>
                                    <th class="py-3 px-4 font-semibold">Valuation</th>
                                    <th class="py-3 px-4 font-semibold text-right">Fulfillment</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 bg-white">
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">PO-2025-104</span>
                                        <span class="text-[11px] text-slate-gray">PT Nusantara Baja Mandiri</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">Production</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-1 text-[10px] font-semibold">
                                            <span class="px-1.5 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200">Dept Head ✓</span>
                                            <span class="text-slate-300">→</span>
                                            <span class="px-1.5 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200">Finance ✓</span>
                                            <span class="text-slate-300">→</span>
                                            <span class="px-1.5 py-0.5 bg-deep-navy text-white">Issued</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-deep-navy">Rp 84.500.000</td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Dispatched
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">PO-2025-105</span>
                                        <span class="text-[11px] text-slate-gray">CV Prima Kemas Utama</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">Warehouse</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-1 text-[10px] font-semibold">
                                            <span class="px-1.5 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200">Dept Head ✓</span>
                                            <span class="text-slate-300">→</span>
                                            <span class="px-1.5 py-0.5 bg-amber-50 text-amber-800 border border-amber-200">Finance</span>
                                            <span class="text-slate-300">→</span>
                                            <span class="px-1.5 py-0.5 bg-stone-100 text-slate-400">Issued</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-deep-navy">Rp 26.200.000</td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            Pending Review
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">PO-2025-106</span>
                                        <span class="text-[11px] text-slate-gray">PT Mitra Komponen Teknik</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">Operations</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-1 text-[10px] font-semibold">
                                            <span class="px-1.5 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200">Dept Head ✓</span>
                                            <span class="text-slate-300">→</span>
                                            <span class="px-1.5 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200">Finance ✓</span>
                                            <span class="text-slate-300">→</span>
                                            <span class="px-1.5 py-0.5 bg-deep-navy text-white">Issued</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-deep-navy">Rp 41.800.000</td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-sky-50 text-sky-800 border border-sky-200">
                                            Goods Received
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right 4 Cols: Procurement Governance Summary -->
                <div class="lg:col-span-4 p-5 sm:p-7 bg-[#FAF9F6] flex flex-col justify-between space-y-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-champagne-gold block mb-1">
                            PROCUREMENT GOVERNANCE
                        </span>
                        <h4 class="text-sm font-bold text-deep-navy mb-3">Controlled Purchasing Accountability</h4>
                        <p class="text-xs text-slate-gray leading-relaxed bg-white border border-stone-200 p-4">
                            Every purchase request follows pre-defined budget rules and managerial approval thresholds before becoming a vendor order—eliminating unapproved spend and scattered chat approvals.
                        </p>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-stone-200">
                        <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500 block">
                            Core Capabilities
                        </span>
                        <ul class="space-y-2.5 text-xs text-deep-navy">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 bg-champagne-gold mt-1.5 shrink-0"></span>
                                <span><strong>Approval Hierarchy Matrix:</strong> Role-based authorization limits by value and division.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 bg-champagne-gold mt-1.5 shrink-0"></span>
                                <span><strong>Automated PO Generation:</strong> Approved requests convert cleanly into supplier orders.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 bg-champagne-gold mt-1.5 shrink-0"></span>
                                <span><strong>Goods Receipt Verification:</strong> Direct comparison against warehouse delivery notes.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- =====================================================================
             TAB 3: PRODUCTION & OPERATIONAL SYSTEMS
             ===================================================================== -->
        <div id="solution-panel-production" class="solution-panel hidden">
            <!-- 4-Column Top Metric Strip -->
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 sm:divide-x divide-stone-200 border-b border-stone-200 bg-[#FAF9F6]">
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Active Work Orders</span>
                    <span class="font-serif text-3xl font-semibold text-deep-navy mt-1 block">8</span>
                </div>
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Floor Utilization</span>
                    <span class="font-serif text-3xl font-semibold text-deep-navy mt-1 block">94.2%</span>
                </div>
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Completed Output</span>
                    <span class="font-serif text-3xl font-semibold text-deep-navy mt-1 block">1,450 <span class="font-sans text-xs font-medium text-slate-500">pcs</span></span>
                </div>
                <div class="p-5 sm:px-7">
                    <span class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-gray block">Material Variance</span>
                    <span class="font-serif text-3xl font-semibold text-champagne-gold mt-1 block">0.4%</span>
                </div>
            </div>

            <!-- Main Split Workspace -->
            <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-stone-200">
                <div class="lg:col-span-8 p-5 sm:p-7">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div>
                            <h4 class="text-sm font-bold text-deep-navy">Shop-Floor Work Order &amp; BOM Execution Board</h4>
                            <p class="text-xs text-slate-gray">Live visibility into assembly stages, batch completion, and raw material readiness</p>
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500 border border-stone-200 px-2.5 py-1 bg-[#FAF9F6]">
                            BOM Linked
                        </span>
                    </div>

                    <div class="overflow-x-auto border border-stone-200">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-[#F6F4EF] border-b border-stone-200 text-[10px] uppercase tracking-[0.14em] text-slate-600">
                                <tr>
                                    <th class="py-3 px-4 font-semibold">Work Order &amp; Product Line</th>
                                    <th class="py-3 px-4 font-semibold">Current Stage</th>
                                    <th class="py-3 px-4 font-semibold">Batch Completion</th>
                                    <th class="py-3 px-4 font-semibold text-right">BOM Allocation</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 bg-white">
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">WO-8821</span>
                                        <span class="text-[11px] text-slate-gray">Modular Cabinet Series A</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">Final Assembly</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-28 h-1.5 bg-stone-200 overflow-hidden">
                                                <div class="h-full bg-champagne-gold w-[72%]"></div>
                                            </div>
                                            <span class="font-bold text-deep-navy">72%</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Allocated
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">WO-8822</span>
                                        <span class="text-[11px] text-slate-gray">Steel Enclosure Unit X2</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">Quality Control</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-28 h-1.5 bg-stone-200 overflow-hidden">
                                                <div class="h-full bg-emerald-600 w-[94%]"></div>
                                            </div>
                                            <span class="font-bold text-deep-navy">94%</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Allocated
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-[#FAF9F6] transition-colors">
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-deep-navy block">WO-8823</span>
                                        <span class="text-[11px] text-slate-gray">Custom Panel Housing</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-deep-navy font-medium">CNC Cutting</td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-28 h-1.5 bg-stone-200 overflow-hidden">
                                                <div class="h-full bg-deep-navy w-[38%]"></div>
                                            </div>
                                            <span class="font-bold text-deep-navy">38%</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <span class="inline-block px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Allocated
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right 4 Cols: Production Control Summary -->
                <div class="lg:col-span-4 p-5 sm:p-7 bg-[#FAF9F6] flex flex-col justify-between space-y-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-champagne-gold block mb-1">
                            PRODUCTION CONTROL
                        </span>
                        <h4 class="text-sm font-bold text-deep-navy mb-3">Connected Shop-Floor Execution</h4>
                        <p class="text-xs text-slate-gray leading-relaxed bg-white border border-stone-200 p-4">
                            Directly link warehouse raw materials to daily work orders. Track material consumption, assembly milestones, and finished goods handoff without clipboard delays.
                        </p>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-stone-200">
                        <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500 block">
                            Core Capabilities
                        </span>
                        <ul class="space-y-2.5 text-xs text-deep-navy">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 bg-champagne-gold mt-1.5 shrink-0"></span>
                                <span><strong>Bill of Materials (BOM):</strong> Automatic raw material reservation per batch.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 bg-champagne-gold mt-1.5 shrink-0"></span>
                                <span><strong>Stage-by-Stage Routing:</strong> Clear progress tracking from prep to QC sign-off.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 bg-champagne-gold mt-1.5 shrink-0"></span>
                                <span><strong>Yield &amp; Variance Tracking:</strong> Monitor actual usage against standard formulas.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function switchSolutionTab(tabName) {
    var breadcrumbs = {
        inventory: "{{ __('landing.solutions.tab1.breadcrumb') }}",
        purchasing: "{{ __('landing.solutions.tab2.breadcrumb') }}",
        production: "{{ __('landing.solutions.tab3.breadcrumb') }}"
    };

    var breadcrumbEl = document.getElementById('solution-breadcrumb');
    if (breadcrumbEl && breadcrumbs[tabName]) {
        breadcrumbEl.textContent = breadcrumbs[tabName];
    }

    document.querySelectorAll('.solution-panel').forEach(function (panel) {
        panel.classList.add('hidden');
        panel.classList.remove('block');
    });

    var activePanel = document.getElementById('solution-panel-' + tabName);
    if (activePanel) {
        activePanel.classList.remove('hidden');
        activePanel.classList.add('block');
    }

    document.querySelectorAll('.solution-tab-btn').forEach(function (btn) {
        btn.classList.remove('bg-white', 'border-t-champagne-gold');
        btn.classList.add('bg-[#ECE9E1]', 'border-t-transparent');

        var num = btn.querySelector('.solution-num');
        if (num) {
            num.classList.remove('text-champagne-gold');
            num.classList.add('text-slate-400');
        }

        var arrow = btn.querySelector('.solution-arrow');
        if (arrow) {
            arrow.classList.remove('text-champagne-gold');
            arrow.classList.add('text-slate-400');
        }
    });

    var activeBtn = document.getElementById('solution-btn-' + tabName);
    if (activeBtn) {
        activeBtn.classList.add('bg-white', 'border-t-champagne-gold');
        activeBtn.classList.remove('bg-[#ECE9E1]', 'border-t-transparent');

        var activeNum = activeBtn.querySelector('.solution-num');
        if (activeNum) {
            activeNum.classList.remove('text-slate-400');
            activeNum.classList.add('text-champagne-gold');
        }

        var activeArrow = activeBtn.querySelector('.solution-arrow');
        if (activeArrow) {
            activeArrow.classList.remove('text-slate-400');
            activeArrow.classList.add('text-champagne-gold');
        }
    }
}
</script>