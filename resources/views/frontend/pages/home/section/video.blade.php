<!-- SECTION 4: VIDEO / STORY -->
<section aria-label="Client Story and RPL Overview" class="relative overflow-hidden bg-white py-16 sm:py-24">

    <!-- Left Architectural Brand Color Block (Mirrors the Reference Layout) -->
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-y-0 left-0 hidden w-[42%] bg-brand-800 lg:block">
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">

            <!-- Left 6 Cols: Clean Overlapping Video Card -->
            <div class="lg:col-span-6">
                <div
                    class="group relative overflow-hidden rounded-2xl bg-[#021126] shadow-[0_20px_50px_rgba(2,17,38,0.22)] ring-1 ring-black/10">

                    <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=1600&auto=format&fit=crop"
                        alt="Skilled Australian craftsman working in a sunlit timber workshop"
                        class="aspect-[16/10] w-full object-cover opacity-85 transition-transform duration-500 group-hover:scale-[1.03]">

                    <!-- Natural Dark Scrim for Text & Play Button Readability -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#021126]/90 via-[#021126]/40 to-[#021126]/20"></div>

                    <!-- Center Ring Play Button (Matches Reference) -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <button data-component-id="button-icon" data-component-type="button"
                            data-component-variant="icon" type="button" @click="storyOpen = true"
                            aria-label="Play story video: Don't Let Your Story Go Unnoticed"
                            class="inline-flex h-16 w-16 items-center justify-center rounded-full border-2 border-white bg-[#021126]/45 text-white backdrop-blur-xs transition-all duration-200 hover:scale-105 hover:border-[#22b5ff] hover:bg-brand-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:h-[72px] sm:w-[72px]">
                            <svg class="ml-1 h-7 w-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14Z" />
                            </svg>
                        </button>
                    </div>

                    <!-- Bottom-Left Editorial Overlay Copy (Matches Reference) -->
                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#84d5fc]">
                            Open School Australia · 2 Min Story
                        </p>
                        <p class="mt-1.5 text-xl font-extrabold uppercase leading-tight tracking-tight text-white sm:text-2xl">
                            Don’t Let Your<br>
                            Story Go Unnoticed
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right 6 Cols: Crisp Editorial Narrative & CTA -->
            <div class="flex flex-col gap-4 lg:col-span-6 lg:pl-4">
                <h2 class="text-3xl font-extrabold leading-[1.2] tracking-tight text-[#021126] sm:text-4xl">
                    Earn Nationally Recognized Qualifications With
                    <span class="text-brand-600">RPL</span> Today!
                </h2>

                <p class="text-sm font-bold text-[#062656] sm:text-[15px]">
                    Fast, Affordable RPL: Convert Your Skills and Work Experience into Certifications.
                </p>

                <p class="text-sm leading-6 text-slate-600 sm:text-[15px]">
                    RPL allows you to obtain a nationally recognized qualification faster by leveraging evidence from
                    your previous work—whether acquired on the job, through self-study, or in some cases
                    volunteer and personal experiences.
                </p>

                <!-- Clean Vertical-Accent List (Matches Reference) -->
                 <ul class="mt-4 space-y-2">
                        <li class="flex items-start gap-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#edf4fd] text-brand-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-[#021126]">No Repeat Classroom Training</p>
                              
                            </div>
                        </li>

                        <li class="flex items-start gap-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#effaff] text-[#0284c7]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-[#021126]">Best Price Guaranteed</p>
                               
                            </div>
                        </li>

                        <li class="flex items-start gap-3.5">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#edf4fd] text-brand-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-[#021126]">Fast, Guided &amp; Compliant</p>
                            </div>
                        </li>
                    </ul>

                <p class="text-xs font-medium text-slate-500">
                    Reach your full potential with RPL. Take the first step now.
                </p>

                <!-- Pill CTA Button -->
                <div class="pt-1">
                    <a href="{{ route('eligibility.show') }}"
                        class="inline-flex items-center justify-center gap-2.5 rounded-full bg-brand-600 px-7 py-3.5 text-sm font-bold text-white shadow-md shadow-brand-600/20 transition-colors duration-200 hover:bg-[#0b4394] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                        <svg class="h-4 w-4 text-[#84d5fc]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span>Free 40 Sec. RPL Skill Assessment</span>
                    </a>
                </div>
                
            </div>

        </div>
    </div>
</section>
