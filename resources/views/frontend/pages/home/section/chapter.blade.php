@php
    $chapters = $chapters ?? [
        [
            'num' => 1,
            'title' => 'Introduction to RPL',
        ],
        [
            'num' => 2,
            'title' => 'Eligibility and Suitability',
        ],
        [
            'num' => 3,
            'title' => 'Choosing a Qualification',
        ],
        [
            'num' => 4,
            'title' => 'Gathering Evidence',
        ],
        [
            'num' => 5,
            'title' => 'Assessment Process',
        ],
        [
            'num' => 6,
            'title' => 'A Successful Application',
        ],
        [
            'num' => 7,
            'title' => 'Life After RPL',
        ],
        [
            'num' => 8,
            'title' => 'Selecting an RPL Consultant',
        ],
        [
            'num' => 9,
            'title' => 'Why Open School?',
        ],
        [
            'num' => 10,
            'title' => 'Reflecting on Your RPL Skill',
        ],
        [
            'num' => 11,
            'title' => 'Client Testimonials',
        ],
        [
            'num' => 12,
            'title' => 'Starting Your Assessment',
        ],
    ];
@endphp

<section
    class="relative overflow-hidden bg-gradient-to-b from-slate-50 via-white to-slate-50/70 py-20 sm:py-28 border-b border-slate-200/80">

    <!-- Subtle Decorative Background Glow -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-secondary-500/5 blur-3xl"></div>
        <div class="absolute bottom-0 -left-24 h-80 w-80 rounded-full bg-blue-500/5 blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-start">

            <!-- Left 5 Cols: Sticky Editorial Book Showcase & Download CTA -->
            <div class="lg:col-span-5 lg:sticky lg:top-10">
                <div
                    class="group relative rounded-3xl bg-white p-3 sm:p-4 border border-slate-200/90 shadow-[0_20px_50px_-15px_rgba(15,23,42,0.08)] transition-all duration-300 hover:shadow-[0_24px_60px_-15px_rgba(15,23,42,0.12)]">

                    <!-- Cover Visual Container -->
                    <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-slate-900">
                        <img src="{{ asset('/images/chapter.jpg') }}" alt="Transforming Careers: The RPL Way guide"
                            class="w-full h-full object-cover opacity-90 transition-transform duration-700 ease-out group-hover:scale-105">

                        <!-- Subtle Dark Gradient Scrim for Legibility -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-900/20 to-transparent">
                        </div>

                        <!-- Top Floating Badges -->
                        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/95 text-slate-900 shadow-sm backdrop-blur-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Free E-Book
                            </span>
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full font-mono text-[10px] font-semibold uppercase tracking-wider bg-slate-950/60 text-white/90 border border-white/15 backdrop-blur-md">
                                PDF · {{ count($chapters) }} Chapters
                            </span>
                        </div>

                        <!-- Bottom Overlay Caption -->
                        <div class="absolute bottom-3.5 left-4 right-4 flex items-center justify-between text-white">
                            <div>
                                <p class="text-[11px] font-medium uppercase tracking-widest text-white/75">Australian
                                    Qualifications</p>
                                <p class="text-sm font-semibold text-white">2026 Edition Handbook</p>
                            </div>
                            <span
                                class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-white/15 border border-white/20 backdrop-blur-md text-white">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Card Content Body -->
                    <div class="px-3 pt-6 pb-3 sm:px-4 sm:pt-7 sm:pb-4 flex flex-col gap-5">
                        <div class="space-y-2.5">
                            <div class="inline-flex items-center gap-2 text-xs font-semibold text-secondary-600">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2L2 7l10 5 10-5-10-5z" />
                                    <path d="M2 17l10 5 10-5" />
                                    <path d="M2 12l10 5 10-5" />
                                </svg>
                                <span>Step-by-Step Career Roadmap</span>
                            </div>
                            <h3 class="text-2xl sm:text-xl font-extrabold tracking-tight text-slate-900 leading-[1.2]">
                                Transforming Careers: The RPL Way
                            </h3>
                            <p class="text-sm sm:text-sm text-slate-600 leading-relaxed">
                                Master Recognition of Prior Learning with our complete roadmap for advancing in your
                                current field or unlocking new Australian career opportunities.
                            </p>
                        </div>



                        <!-- Primary CTA Button -->
                        <div class="pt-1">
                            <button type="button" @click="ebookOpen = true; ebookSubmitted = false"
                                class="group/btn w-full inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl bg-secondary-600 text-white font-bold text-sm sm:text-[15px] shadow-lg shadow-secondary-600/20 hover:bg-secondary-700 hover:shadow-xl hover:shadow-secondary-600/25 active:scale-[0.99] transition-all duration-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-600 cursor-pointer">
                                <svg class="w-5 h-5 shrink-0 transition-transform duration-200 group-hover/btn:translate-y-0.5"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3v12m-5-5 5 5 5-5" />
                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                                </svg>
                                <span>Download Our Free E-book</span>
                            </button>
                            <p class="mt-3 text-center text-xs text-slate-400 flex items-center justify-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                                <span>Instant PDF access · No classroom study required</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 7 Cols: Clean Two-Column Chapter Sheet Matching Reference UI -->
            <div class="lg:col-span-7 flex flex-col gap-6">

                <!-- Section Intro -->
                <div class="space-y-2">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-50 border border-secondary-200/70">
                        <span class="w-1.5 h-1.5 rounded-full bg-secondary-600"></span>
                        <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-secondary-700">
                            Discover the Full Potential of RPL
                        </span>
                    </div>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-slate-900 leading-[1.15]">
                        Table of Contents Preview
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed">
                        Explore how each chapter walks you through eligibility, evidence gathering, skills assessment,
                        and post-qualification pathways.
                    </p>
                </div>

                <!-- Rounded Light Sheet ("Inside the guide") -->
                <div
                    class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 lg:p-9 shadow-[0_16px_40px_-16px_rgba(15,23,42,0.08)]">

                    <!-- Card Header Row -->
                    <div class="flex items-baseline justify-between gap-4 pb-6">
                        <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">
                            Inside the guide
                        </h3>
                        <span
                            class="font-mono text-[11px] font-bold uppercase tracking-[0.14em] text-secondary-600 shrink-0">
                            {{ count($chapters) }} CHAPTERS
                        </span>
                    </div>

                    <!-- Two-Column Underlined Chapter Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 lg:gap-x-10">
                        @foreach ($chapters as $ch)
                            <div
                                class="flex items-baseline gap-3.5 py-3.5 border-b border-slate-200/80 transition-colors duration-150 hover:border-secondary-300/80">
                                <span class="font-mono text-sm font-bold tabular-nums text-secondary-600 shrink-0">
                                    {{ str_pad($ch['num'], 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-sm sm:text-[15px] font-medium text-slate-800 leading-snug">
                                    {{ $ch['title'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <!-- Key Value Pills -->
                    <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5 mt-4 sm:mt-6">
                        <li
                            class="group/pill flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50/90 border border-slate-200/70 text-xs font-semibold text-slate-700 hover:bg-secondary-50/60 hover:border-secondary-200/80 hover:text-secondary-700 transition-colors duration-200">
                            <span
                                class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-secondary-600/10 text-secondary-600 shrink-0 group-hover/pill:bg-secondary-600 group-hover/pill:text-white transition-colors duration-200">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </span>
                            <span class="leading-tight">Evidence Checklists</span>
                        </li>

                        <li
                            class="group/pill flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50/90 border border-slate-200/70 text-xs font-semibold text-slate-700 hover:bg-secondary-50/60 hover:border-secondary-200/80 hover:text-secondary-700 transition-colors duration-200">
                            <span
                                class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-secondary-600/10 text-secondary-600 shrink-0 group-hover/pill:bg-secondary-600 group-hover/pill:text-white transition-colors duration-200">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </span>
                            <span class="leading-tight">RTO Selection Tips</span>
                        </li>

                        <li
                            class="group/pill flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50/90 border border-slate-200/70 text-xs font-semibold text-slate-700 hover:bg-secondary-50/60 hover:border-secondary-200/80 hover:text-secondary-700 transition-colors duration-200">
                            <span
                                class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-secondary-600/10 text-secondary-600 shrink-0 group-hover/pill:bg-secondary-600 group-hover/pill:text-white transition-colors duration-200">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </span>
                            <span class="leading-tight">100% Free Download</span>
                        </li>
                    </ul>

                </div>
            </div>

        </div>
    </div>
</section>
