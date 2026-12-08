<section class="relative overflow-hidden bg-gradient-to-b from-slate-50 via-white to-slate-50/70 py-20 sm:py-28 ">

    <!-- Subtle Decorative Background Accent -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-orange-500/[0.04] blur-3xl"></div>
        <div class="absolute bottom-0 -right-24 h-96 w-96 rounded-full bg-amber-500/[0.04] blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">

        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 pb-8 sm:pb-10">
            <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 border border-orange-200/70">
                    <span class="w-1.5 h-1.5 rounded-full bg-orange-600"></span>
                    <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-orange-700">
                        RPL Advisory &amp; Briefings
                    </span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900 leading-[1.15]">
                    Latest Career &amp; Licensing Briefings
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Practical insights, qualification pathways, and policy updates to turn your workplace experience into accredited credentials.
                </p>
            </div>

            <a href="#all-briefings"
                class="hidden sm:inline-flex group/link self-start sm:self-end  items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 text-sm font-semibold text-slate-700 shadow-2xs hover:text-orange-600 hover:border-orange-200 hover:bg-orange-50/40 transition-all duration-200 shrink-0">
                <span>View all briefings</span>
                <svg class="w-4 h-4 transition-transform duration-200 group-hover/link:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>
        </div>

        <!-- Editorial Bento Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 lg:gap-8 items-stretch">

            <!-- Featured Left Article (6 Cols) -->
            <article
                class="group lg:col-span-6 flex flex-col rounded-3xl overflow-hidden border border-slate-200/90 bg-white shadow-[0_20px_50px_-15px_rgba(15,23,42,0.07)] hover:shadow-[0_24px_60px_-15px_rgba(15,23,42,0.12)] hover:border-orange-200/80 transition-all duration-300">

                <!-- Cover Image -->
                <div class="relative overflow-hidden  aspect-[16/10] bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1200&auto=format&fit=crop"
                        alt="Community services leaders collaborating"
                        class="w-full h-full object-cover opacity-95 group-hover:scale-105 transition-transform duration-700 ease-out">

                    <!-- Subtle Gradient Scrim -->
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-slate-900/10 to-transparent"></div>

                    <!-- Top Floating Badges -->
                    <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/95 text-slate-900 shadow-sm backdrop-blur-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                            Featured Guide
                        </span>
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full font-mono text-[11px] font-semibold bg-slate-950/60 text-white/95 border border-white/15 backdrop-blur-md">
                            5 MIN READ
                        </span>
                    </div>

                    <!-- Bottom Code Pill -->
                    <div class="absolute bottom-4 left-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg font-mono text-[11px] font-bold tracking-wider bg-orange-600 text-white shadow-sm">
                            CHC62015 · ADVANCED DIPLOMA
                        </span>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-4 sm:p-6  flex flex-col flex-1 justify-between gap-4">
                    <div class="space-y-3.5">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider text-orange-600">
                            <span>Leadership</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-slate-500">Community Sector</span>
                        </div>

                        <h3
                            class="text-base sm:text-xl lg:text-2xl line-clamp-2 font-extrabold tracking-tight text-slate-900 group-hover:text-orange-600 transition-colors leading-[1.25]">
                            Can Senior Community Services Leaders Get Their Advanced Diploma Through RPL?
                        </h3>

                        <p class="text-sm sm:text-sm text-slate-600 leading-relaxed">
                            Explore how program coordinators, case managers, and team leads convert existing operational oversight into a nationally recognised CHC62015 qualification without classroom attendance.
                        </p>
                    </div>

                    <!-- Card Footer Action -->
                    <div class="pt-5 border-t border-slate-100 flex items-center justify-between gap-2 sm:gap-4">
                        <button type="button" @click="openAssessment('CHC62015 Advanced Diploma')"
                            class="inline-flex items-center gap-2 text-sm font-bold text-orange-600 hover:text-orange-700 transition-colors cursor-pointer">
                            <span>Read Full Briefing</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-200"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </button>

                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-400">
                            <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            </svg>
                            <span>Nationally Recognised</span>
                        </span>
                    </div>
                </div>
            </article>

            <!-- Stacked Right Cards (6 Cols) -->
            <div class="lg:col-span-6 flex flex-col justify-between gap-3">

                <!-- Item 1: Highlighted Seasonal Offer Card -->
                <article
                    class="group relative rounded-2xl p-4 sm:p-5 bg-gradient-to-r from-orange-50/70 via-white to-white border border-orange-200/80 shadow-xs hover:shadow-md hover:border-orange-300 transition-all duration-300 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div
                        class="relative w-full sm:w-36 h-44 sm:h-32 shrink-0 rounded-xl overflow-hidden bg-slate-100 border border-orange-200/50">
                        <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=600&auto=format&fit=crop"
                            alt="Supervisor reviewing accreditation documents"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                        <span class="sm:hidden absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-orange-600 text-white">
                            Limited Offer
                        </span>
                    </div>

                    <div class="flex flex-col gap-2 flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-orange-100/80 font-mono text-[11px] font-bold uppercase tracking-wider text-orange-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-orange-600 animate-pulse"></span>
                                Seasonal Offer · RPL
                            </span>
                            <span class="text-[11px] font-mono text-slate-400">3 MIN READ</span>
                        </div>

                        <h3
                            class="text-base sm:text-lg font-extrabold tracking-tight text-slate-900 group-hover:text-orange-600 transition-colors leading-snug">
                            Save up to $200 on Your Accredited Qualification This Month
                        </h3>

                        <p class="text-xs sm:text-[13px] text-slate-600 line-clamp-2 leading-relaxed">
                            Fast-track your skills assessment before the end-of-month intake closes across trade and community qualifications.
                        </p>

                        <button type="button" @click="openAssessment('Seasonal RPL Offer')"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-orange-600 hover:text-orange-700 pt-1 w-fit cursor-pointer">
                            <span>Claim Assessment Offer</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-200"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </article>

                <!-- Item 2: Diploma Card -->
                <article
                    class="group rounded-2xl p-4 sm:p-5 bg-white border border-slate-200/85 shadow-2xs hover:shadow-md hover:border-orange-200/80 transition-all duration-300 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div
                        class="w-full sm:w-36 h-44 sm:h-32 shrink-0 rounded-xl overflow-hidden bg-slate-100 border border-slate-200/60">
                        <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?q=80&w=600&auto=format&fit=crop"
                            alt="Community support coordinator"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                    </div>

                    <div class="flex flex-col gap-2 flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                Career Pathways · <span class="text-slate-700 font-bold">CHC52021</span>
                            </span>
                            <span class="text-[11px] font-mono text-slate-400">4 MIN READ</span>
                        </div>

                        <h3
                            class="text-base sm:text-lg font-extrabold tracking-tight text-slate-900 group-hover:text-orange-600 transition-colors leading-snug">
                            Diploma of Community Services Through RPL Without Going Back to Study
                        </h3>

                        <p class="text-xs sm:text-[13px] text-slate-600 line-clamp-2 leading-relaxed">
                            Learn what workplace evidence, case notes, and supervisor references are required for CHC52021 certification.
                        </p>

                        <button type="button" @click="openAssessment('CHC52021 Diploma')"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-orange-600 hover:text-orange-700 pt-1 w-fit cursor-pointer">
                            <span>Read Briefing</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-200"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </article>

                <!-- Item 3: Aged Care Card -->
                <article
                    class="group rounded-2xl p-4 sm:p-5 bg-white border border-slate-200/85 shadow-2xs hover:shadow-md hover:border-orange-200/80 transition-all duration-300 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                    <div
                        class="w-full sm:w-36 h-44 sm:h-32 shrink-0 rounded-xl overflow-hidden bg-slate-100 border border-slate-200/60">
                        <img src="https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?q=80&w=600&auto=format&fit=crop"
                            alt="Aged care specialist assisting senior resident"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                    </div>

                    <div class="flex flex-col gap-2 flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                Aged Care · <span class="text-slate-700 font-bold">CHC43015</span>
                            </span>
                            <span class="text-[11px] font-mono text-slate-400">4 MIN READ</span>
                        </div>

                        <h3
                            class="text-base sm:text-lg font-extrabold tracking-tight text-slate-900 group-hover:text-orange-600 transition-colors leading-snug">
                            How Aged Care Workers Upgrade to Certificate IV Through Prior Learning
                        </h3>

                        <p class="text-xs sm:text-[13px] text-slate-600 line-clamp-2 leading-relaxed">
                            Step into team leader and senior support roles by mapping your hands-on care hours to CHC43015 units.
                        </p>

                        <button type="button" @click="openAssessment('CHC43015 Certificate IV')"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-orange-600 hover:text-orange-700 pt-1 w-fit cursor-pointer">
                            <span>Read Briefing</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform duration-200"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </article>

            </div>
        </div>
        <div class="mt-6 flex justify-center items-center">
        <a href="#all-briefings"
                class="sm:hidden group/link self-start sm:self-end inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 text-sm font-semibold text-slate-700 shadow-2xs hover:text-orange-600 hover:border-orange-200 hover:bg-orange-50/40 transition-all duration-200 shrink-0">
                <span>View all briefings</span>
                <svg class="w-4 h-4 transition-transform duration-200 group-hover/link:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>
            </div>
    </div>
</section>