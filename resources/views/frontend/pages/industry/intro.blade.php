<section
    x-data="{
        selectedQualification: 'AUR32120',
        qualifications: [
            { code: 'AUR32120', title: 'Certificate III in Automotive Body Repair Technology' },
            { code: 'AUR30620', title: 'Certificate III in Light Vehicle Mechanical Technology' },
            { code: 'AUR32420', title: 'Certificate III in Automotive Refinishing Technology' },
        ]
    }"
    class="bg-brand-50 py-10 md:py-14"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">      

        {{-- Main Two-Column Layout --}}
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">

            {{-- Left Column: Title, Notice & Visual --}}
            <div class="space-y-6 lg:col-span-7">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                       Automotive Body Repair Technology
                    </h1>

                    <p class="mt-2.5 text-base text-slate-600">
                        Trade qualification for panel beaters and vehicle structural repairers.
                        Trade qualification for panel beaters and vehicle structural repairers.
                    </p>
                </div>
                {{-- Hero Image --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs">
                    <div class="relative aspect-16/10 w-full overflow-hidden bg-slate-100">
                        <img
                            src="{{ asset('images/qualification/AUR32120.jpg') }}"
                            alt="Technician sanding vehicle panel in automotive workshop"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/55 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-xs font-medium text-white/95">
                            <span class="rounded-lg bg-slate-950/65 px-3 py-1.5 backdrop-blur-xs">
                                Automotive Body & Structural Repair
                            </span>
                            <span class="rounded-lg bg-slate-950/65 px-3 py-1.5 font-mono backdrop-blur-xs">
                                AQF Level 3
                            </span>
                        </div>
                    </div>
                </div>
                {{-- Nationally Accredited Trust Callout (from screenshot) --}}
                <div class="flex items-start gap-3.5 -mt-2 rounded-2xl border border-slate-200/80 bg-white px-5 py-4 shadow-2xs">
                    <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <iconify-icon icon="lucide:shield-check" class="text-xl"></iconify-icon>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-brand-700">
                            100% Nationally Accredited Australian Framework
                        </h3>
                        <p class="mt-0.5 text-xs text-slate-500">
                            Issued exclusively by Registered Training Organisations (RTOs)
                        </p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Sticky "At a Glance" Summary Card --}}
            <aside class="lg:sticky lg:top-6 lg:col-span-5">
                <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-7">

                    {{-- Card Header --}}
                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-5">
                        <div>
                            <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-brand-600">
                                AUR32120 · Certificate III · At a Glance
                            </p>
                            <h2 class="mt-1 text-xl font-extrabold leading-snug text-slate-900">
                               Qualification Fast Facts
                            </h2>
                        </div>
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>

                    {{-- 3 Highlight Pills --}}
                    <div class="mt-5 grid grid-cols-3 gap-2.5">
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/80 p-3 text-center">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Level</span>
                            <span class="mt-1 block text-sm font-bold text-slate-900">AQF 3</span>
                        </div>

                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/80 p-3 text-center">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Units</span>
                            <span class="mt-1 block text-xs font-bold leading-tight text-slate-900">RTO confirmed</span>
                        </div>

                        <div class="rounded-xl border border-amber-200/80 bg-amber-50/70 p-3 text-center">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-amber-700/80">Status</span>
                            <span class="mt-1 block text-sm font-bold text-amber-800">Interest</span>
                        </div>
                    </div>

                    {{-- Key-Value Details --}}
                    <dl class="mt-5 divide-y divide-slate-100 text-sm">
                        <div class="flex items-start justify-between gap-4 py-3">
                            <dt class="font-medium text-slate-500">Training package</dt>
                            <dd class="max-w-[60%] text-right font-semibold text-slate-800">
                                AUR: Automotive Retail, Service and Repair Training Package
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-medium text-slate-500">Unit structure</dt>
                            <dd>
                                <a href="https://training.gov.au" target="_blank" rel="noopener noreferrer"
                                   class="font-semibold text-brand-600 hover:text-brand-700 hover:underline">
                                    See training.gov.au
                                </a>
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-medium text-slate-500">Delivering RTO</dt>
                            <dd class="text-right font-semibold text-slate-800">
                                Partner confirmed before enrolment
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-medium text-slate-500">Timeframe</dt>
                            <dd class="text-right font-semibold text-slate-800">
                                4–6 weeks (indicative)
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-medium text-slate-500">Fees</dt>
                            <dd class="text-right font-semibold text-slate-800">
                                Personalised quote before enrolment
                            </dd>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-medium text-slate-500">Status</dt>
                            <dd class="text-right font-bold text-amber-700">
                                Expressions of Interest Open
                            </dd>
                        </div>
                    </dl>

                    {{-- Actions --}}
                    <div class="mt-6 space-y-3">
                        <a
                            href="#register-interest"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3.5 text-sm font-bold text-white shadow-sm transition-all hover:bg-brand-700 focus:ring-4 focus:ring-brand-500/20 focus:outline-hidden"
                        >
                            <span>Register Your Interest</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>

                        <a
                            href="https://training.gov.au"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex w-full items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                            <span>View on training.gov.au</span>
                            <span>→</span>
                        </a>
                    </div>

                </div>
            </aside>

        </div>
    </div>
</section>