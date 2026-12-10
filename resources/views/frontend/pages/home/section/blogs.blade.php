<section class="relative overflow-hidden bg-gradient-to-b from-brand-25 via-white to-slate-50/70 py-20 sm:py-28">

    <!-- Subtle Brand-Tinted Ambient Glows -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-32 -left-32 h-[28rem] w-[28rem] rounded-full bg-brand-500/[0.045] blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 h-[28rem] w-[28rem] rounded-full bg-secondary-500/[0.05] blur-3xl">
        </div>
    </div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="flex flex-col justify-between gap-6 pb-10 sm:flex-row sm:items-end sm:pb-12">
            <div class="max-w-2xl space-y-3.5">
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-brand-200/80 bg-brand-50/90 px-3.5 py-1.5 shadow-2xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary-500"></span>
                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-700">
                        RPL Advisory &amp; Briefings
                    </span>
                </div>
                <h2
                    class="text-2xl font-extrabold leading-[1.15] tracking-tight text-brand-950 sm:text-3xl lg:text-4xl">
                    Latest Career &amp; Licensing Briefings
                </h2>
                <p class="text-sm leading-relaxed text-slate-600 sm:text-base">
                    Practical insights, qualification pathways, and policy updates to turn your workplace experience
                    into accredited credentials.
                </p>
            </div>

            <a href="#all-briefings"
                class="group/link hidden shrink-0 items-center gap-2 self-start rounded-xl border border-brand-200/80 bg-white px-4.5 py-2.5 text-sm font-semibold text-brand-800 shadow-2xs transition-all duration-200 hover:border-brand-400 hover:bg-brand-50/60 hover:text-brand-600 sm:inline-flex sm:self-end">
                <span>View all briefings</span>
                <svg class="h-4 w-4 transition-transform duration-200 group-hover/link:translate-x-0.5"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>
        </div>

        <!-- Editorial Bento Grid -->
        <div class="grid grid-cols-1 items-stretch gap-5 sm:gap-6 lg:grid-cols-12 lg:gap-8">

            <!-- Featured Left Article (6 Cols) -->
            <article
                class="group relative flex flex-col overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-[0_20px_50px_-15px_rgba(2,17,38,0.08)] transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-[0_24px_60px_-15px_rgba(11,67,148,0.14)] lg:col-span-6">

                <!-- Cover Image -->
                <div class="relative aspect-[16/10] overflow-hidden bg-brand-950">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1200&auto=format&fit=crop"
                        alt="Community services leaders collaborating"
                        class="h-full w-full object-cover opacity-95 transition-transform duration-700 ease-out group-hover:scale-105">

                    <!-- Deep Navy Editorial Scrim -->
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-950/75 via-brand-950/15 to-transparent">
                    </div>

                    <!-- Top Floating Badges -->
                    <div class="absolute top-4 right-4 left-4 flex items-center justify-between gap-2">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-brand-950 shadow-sm backdrop-blur-md">
                            <span class="h-1.5 w-1.5 rounded-full bg-secondary-500"></span>
                            Featured Guide
                        </span>
                        <span
                            class="inline-flex items-center rounded-full border border-white/20 bg-brand-950/70 px-2.5 py-1 font-mono text-[11px] font-semibold text-white/95 backdrop-blur-md">
                            5 MIN READ
                        </span>
                    </div>

                    <!-- Bottom Qualification Code Pill -->
                    <div class="absolute bottom-4 left-4">
                        <span
                            class="inline-flex items-center rounded-lg border border-brand-400/30 bg-brand-600/95 px-3 py-1 font-mono text-[11px] font-bold tracking-wider text-white shadow-sm backdrop-blur-sm">
                            CHC62015 · ADVANCED DIPLOMA
                        </span>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="flex flex-1 flex-col justify-between gap-6 p-5 sm:p-7">
                    <div class="space-y-3.5">
                        <div
                            class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-600">
                            <span>Leadership</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-slate-500">Community Sector</span>
                        </div>

                        <h3
                            class="line-clamp-2 text-lg font-extrabold leading-[1.25] tracking-tight text-brand-950 transition-colors group-hover:text-brand-600 sm:text-xl lg:text-2xl">
                            <button type="button" @click="openAssessment('CHC62015 Advanced Diploma')"
                                class="text-left focus:outline-none">
                                <span class="absolute inset-0 z-10" aria-hidden="true"></span>
                                Can Senior Community Services Leaders Get Their Advanced Diploma Through RPL?
                            </button>
                        </h3>

                        <p class="text-sm leading-relaxed text-slate-600">
                            Explore how program coordinators, case managers, and team leads convert existing operational
                            oversight into a nationally recognised CHC62015 qualification without classroom attendance.
                        </p>
                    </div>

                    <!-- Card Footer Action -->
                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-5">
                        <span
                            class="inline-flex items-center gap-2 text-sm font-bold text-brand-600 transition-colors group-hover:text-brand-700">
                            <span>Read Full Briefing</span>
                            <svg class="h-4 w-4 transform transition-transform duration-200 group-hover:translate-x-1"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </span>

                        <span
                            class="inline-flex items-center gap-1.5 rounded-md bg-brand-25 px-2.5 py-1 text-xs font-semibold text-brand-800">
                            <svg class="h-3.5 w-3.5 text-secondary-600" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            </svg>
                            <span>Nationally Recognised</span>
                        </span>
                    </div>
                </div>
            </article>

            <!-- Stacked Right Cards (6 Cols) -->
            <div class="flex flex-col justify-between gap-4 lg:col-span-6">

                <!-- Item 1: Highlighted Seasonal Offer Card -->
                <article
                    class="group relative flex flex-col items-start gap-4 rounded-2xl border border-brand-200/90 bg-gradient-to-r from-brand-50/90 via-secondary-25/50 to-white p-4 shadow-xs transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-400 hover:shadow-[0_12px_30px_-10px_rgba(11,67,148,0.14)] sm:flex-row sm:items-center sm:gap-5 sm:p-5">
                    <div
                        class="relative h-44 w-full shrink-0 overflow-hidden rounded-xl border border-brand-200/70 bg-brand-950 sm:h-36 sm:w-40">
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=600&auto=format&fit=crop"
                            alt="Supervisor reviewing accreditation documents"
                            class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        <span
                            class="absolute top-2.5 left-2.5 rounded-full bg-brand-600 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-sm sm:hidden">
                            Limited Offer
                        </span>
                    </div>

                    <div class="flex min-w-0 flex-1 flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-md border border-secondary-200 bg-secondary-50 px-2.5 py-0.5 font-mono text-[11px] font-bold uppercase tracking-wider text-brand-700">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-secondary-500"></span>
                                Seasonal Offer · RPL
                            </span>
                            <span class="font-mono text-[11px] font-medium text-slate-400">3 MIN READ</span>
                        </div>

                        <h3
                            class="text-base font-extrabold leading-snug tracking-tight text-brand-950 transition-colors group-hover:text-brand-600 sm:text-lg">
                            <button type="button" @click="openAssessment('Seasonal RPL Offer')"
                                class="text-left focus:outline-none">
                                <span class="absolute inset-0 z-10" aria-hidden="true"></span>
                                Save up to $200 on Your Accredited Qualification This Month
                            </button>
                        </h3>

                        <p class="line-clamp-2 text-xs leading-relaxed text-slate-600 sm:text-[13px]">
                            Fast-track your skills assessment before the end-of-month intake closes across trade and
                            community qualifications.
                        </p>

                        <span
                            class="inline-flex w-fit items-center gap-1.5 pt-1 text-xs font-bold text-brand-600 transition-colors group-hover:text-brand-700 sm:text-sm">
                            <span>Claim Assessment Offer</span>
                            <svg class="h-4 w-4 transform transition-transform duration-200 group-hover:translate-x-1"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </span>
                    </div>
                </article>

                <!-- Item 2: Diploma Card -->
                <article
                    class="group relative flex flex-col items-start gap-4 rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-[0_12px_30px_-10px_rgba(2,17,38,0.09)] sm:flex-row sm:items-center sm:gap-5 sm:p-5">
                    <div
                        class="h-44 w-full shrink-0 overflow-hidden rounded-xl border border-slate-200/70 bg-brand-950 sm:h-36 sm:w-40">
                        <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?q=80&w=600&auto=format&fit=crop"
                            alt="Community support coordinator"
                            class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                    </div>

                    <div class="flex min-w-0 flex-1 flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                Career Pathways · <span class="font-bold text-brand-700">CHC52021</span>
                            </span>
                            <span class="font-mono text-[11px] font-medium text-slate-400">4 MIN READ</span>
                        </div>

                        <h3
                            class="text-base font-extrabold leading-snug tracking-tight text-brand-950 transition-colors group-hover:text-brand-600 sm:text-lg">
                            <button type="button" @click="openAssessment('CHC52021 Diploma')"
                                class="text-left focus:outline-none">
                                <span class="absolute inset-0 z-10" aria-hidden="true"></span>
                                Diploma of Community Services Through RPL Without Going Back to Study
                            </button>
                        </h3>

                        <p class="line-clamp-2 text-xs leading-relaxed text-slate-600 sm:text-[13px]">
                            Learn what workplace evidence, case notes, and supervisor references are required for
                            CHC52021 certification.
                        </p>

                        <span
                            class="inline-flex w-fit items-center gap-1.5 pt-1 text-xs font-bold text-brand-600 transition-colors group-hover:text-brand-700 sm:text-sm">
                            <span>Read Briefing</span>
                            <svg class="h-4 w-4 transform transition-transform duration-200 group-hover:translate-x-1"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </span>
                    </div>
                </article>

                <!-- Item 3: Aged Care Card -->
                <article
                    class="group relative flex flex-col items-start gap-4 rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs transition-all duration-300 hover:-translate-y-0.5 hover:border-brand-300 hover:shadow-[0_12px_30px_-10px_rgba(2,17,38,0.09)] sm:flex-row sm:items-center sm:gap-5 sm:p-5">
                    <div
                        class="h-44 w-full shrink-0 overflow-hidden rounded-xl border border-slate-200/70 bg-brand-950 sm:h-36 sm:w-40">
                        <img src="https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?q=80&w=600&auto=format&fit=crop"
                            alt="Aged care specialist assisting senior resident"
                            class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                    </div>

                    <div class="flex min-w-0 flex-1 flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                Aged Care · <span class="font-bold text-brand-700">CHC43015</span>
                            </span>
                            <span class="font-mono text-[11px] font-medium text-slate-400">4 MIN READ</span>
                        </div>

                        <h3
                            class="text-base font-extrabold leading-snug tracking-tight text-brand-950 transition-colors group-hover:text-brand-600 sm:text-lg">
                            <button type="button" @click="openAssessment('CHC43015 Certificate IV')"
                                class="text-left focus:outline-none">
                                <span class="absolute inset-0 z-10" aria-hidden="true"></span>
                                How Aged Care Workers Upgrade to Certificate IV Through Prior Learning
                            </button>
                        </h3>

                        <p class="line-clamp-2 text-xs leading-relaxed text-slate-600 sm:text-[13px]">
                            Step into team leader and senior support roles by mapping your hands-on care hours to
                            CHC43015 units.
                        </p>

                        <span
                            class="inline-flex w-fit items-center gap-1.5 pt-1 text-xs font-bold text-brand-600 transition-colors group-hover:text-brand-700 sm:text-sm">
                            <span>Read Briefing</span>
                            <svg class="h-4 w-4 transform transition-transform duration-200 group-hover:translate-x-1"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </span>
                    </div>
                </article>

            </div>
        </div>

        <!-- Mobile Bottom CTA -->
        <div class="mt-8 flex items-center justify-center sm:hidden">
            <a href="#all-briefings"
                class="group/link inline-flex w-full items-center justify-center gap-2 rounded-xl border border-brand-200/80 bg-white px-5 py-3 text-sm font-semibold text-brand-800 shadow-2xs transition-all duration-200 hover:border-brand-400 hover:bg-brand-50/60 hover:text-brand-600">
                <span>View all briefings</span>
                <svg class="h-4 w-4 transition-transform duration-200 group-hover/link:translate-x-0.5"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>
        </div>

    </div>
</section>
