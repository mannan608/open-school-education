  <!-- SECTION 4: VIDEO / STORY -->
        <section class="surface-hero text-white py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                    <!-- Left 7 Cols: Cinematic Story Frame -->
                    <div class="lg:col-span-7">
                        <div class="relative rounded-md overflow-hidden border border-brand-800 bg-brand-900 group">
                            <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=1600&auto=format&fit=crop"
                                alt="Skilled Australian craftsman working in a sunlit timber workshop"
                                class="w-full aspect-[16/9] object-cover">
                            <div class="absolute inset-0 bg-brand-950/40 flex items-center justify-center">
                                <!-- COMPONENT: button-icon -->
                                <button data-component-id="button-icon" data-component-type="button"
                                    data-component-variant="icon" type="button" @click="storyOpen = true"
                                    aria-label="Play story video: Don&#39;t Let Your Story Go Unnoticed"
                                    class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white text-brand-700 hover:bg-secondary-500 hover:text-white transition-colors duration-200 ease-out focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                    <svg class="w-8 h-8 ml-0.5" viewBox="0 0 24 24" fill="currentColor"
                                        aria-hidden="true">
                                        <path
                                            d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14Z" />
                                    </svg>
                                </button>
                            </div>
                            <div class="p-4 sm:p-5 bg-brand-900 flex items-center justify-between gap-4">
                                <span class="text-[11px] font-bold uppercase tracking-widest text-brand-100">
                                    WATCH CLIENT STORY · 2 MIN
                                </span>
                                <span class="font-mono text-[11px] text-amber-300">
                                    Open School AUSTRALIA
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Right 5 Cols: Narrative & CTA -->
                    <div class="lg:col-span-5 flex flex-col gap-6">
                        <span class="text-[11px] font-bold uppercase tracking-widest text-amber-300">
                            Earn Nationally Recognized Qualifications
                        </span>
                        <h2 class="text-3xl md:text-[40px] font-extrabold text-white text-balance">
                            Don’t Let Your Story Go Unnoticed
                        </h2>
                        <p class="text-[16px] text-brand-100 text-pretty">
                            RPL allows you to obtain a nationally recognized qualification faster by leveraging evidence
                            from
                            your previous work—acquired on the job, through self-study, or volunteer experience.
                        </p>

                        <ul class="flex flex-col gap-3 border-y border-brand-800 py-5">
                            <li class="flex items-center gap-3 text-[14px] text-white">
                                <svg class="w-6 h-6 shrink-0 text-amber-300" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" />
                                </svg>
                                <span>No repeat classroom training required</span>
                            </li>
                            <li class="flex items-center gap-3 text-[14px] text-white">
                                <svg class="w-6 h-6 shrink-0 text-amber-300" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" />
                                </svg>
                                <span>Best price guaranteed · Transparent fees</span>
                            </li>
                            <li class="flex items-center gap-3 text-[14px] text-white">
                                <svg class="w-6 h-6 shrink-0 text-amber-300" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" />
                                </svg>
                                <span>Fast, guided, and compliant RPL process</span>
                            </li>
                        </ul>

                        <div>
                            <button type="button"
                                @click="assessmentOpen = true; assessmentStep = 1; assessmentProgram = ''"
                                class="inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded bg-secondary-600 text-white font-bold text-sm hover:bg-secondary-700 transition-colors duration-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <span>Free 40 Sec. RPL Skill Assessment</span>
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>