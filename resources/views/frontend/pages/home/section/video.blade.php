<!-- SECTION 4: VIDEO / STORY -->
<section aria-label="Client Story and RPL Overview" class="relative overflow-hidden  py-16 sm:py-24">

    <!-- Left Architectural Brand Color Block (Mirrors the Reference Layout) -->
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-y-0 left-0 hidden w-[42%] bg-brand-800 lg:block">
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">

            <!-- Left 6 Cols: YouTube Thumbnail with Custom Play Overlay -->
            <!-- Ensure Alpine.js is loaded in your <head> -->
<!-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> -->

<div class="lg:col-span-6">
    <!-- Outer wrapper to allow the offset brand accent frame to sit cleanly behind the card -->
    <div 
        x-data="{ 
            playing: false,
            playVideo() {
                this.playing = true;
            }
        }" 
        class="relative mx-auto w-full"
    >
     

        <!-- Main Video Card Container -->
        <div class="group relative aspect-video w-full overflow-hidden rounded-2xl bg-white ring-3 ring-white shadow-[0_25px_60px_-15px_rgba(2,17,38,0.45)]">
            
            <!-- Thumbnail & Interactive Cover Overlay -->
            <div 
                x-show="!playing"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-105"
                class="absolute inset-0 z-10 overflow-hidden bg-[#021126]"
            >
                <!-- Cover Image with Subtle Hover Zoom -->
                <img
                    src="https://img.youtube.com/vi/JMcMWzE27Nk/maxresdefault.jpg"
                    onerror="this.onerror=null;this.src='https://img.youtube.com/vi/JMcMWzE27Nk/hqdefault.jpg'"
                    alt="Don't Let Your Story Go Unnoticed - Video Preview"
                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                >

                <!-- Multi-layered Editorial Gradient Overlay for Maximum Contrast -->
                <div class="absolute inset-0 bg-gradient-to-t from-[#021126]/95 via-[#021126]/35 to-black/20 transition-opacity duration-300 group-hover:opacity-90"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-[#021126]/70 via-transparent to-transparent"></div>

                <!-- Interactive Trigger Area -->
                <button
                    type="button"
                    @click="playVideo()"
                    aria-label="Play video: Don't Let Your Story Go Unnoticed"
                    class="absolute inset-0 flex h-full w-full cursor-pointer flex-col justify-between p-6 text-left text-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-white sm:p-9"
                >
                    <!-- Top Bar: Subtle Eyebrow Pill -->
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/30 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-widest text-white/95 backdrop-blur-md">
                            <span class="h-2 w-2 rounded-full bg-[#ff2a2a] animate-pulse"></span>
                            Featured Story
                        </span>
                    </div>

                    <!-- Center: Glassmorphic Play Button -->
                    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
                        <div class="relative flex items-center justify-center">
                            <!-- Outer Ripple Ring on Hover -->
                            <span class="absolute h-24 w-24 rounded-full bg-white/15 opacity-0 transition-all duration-500 group-hover:scale-125 group-hover:opacity-100 sm:h-28 sm:w-28"></span>
                            
                            <!-- Main Glass Button -->
                            <span class="relative flex h-10 w-10 items-center justify-center rounded-full border border-white bg-transparent text-white transition-all duration-300 group-hover:scale-110 group-hover:border-white group-hover:bg-[#c90000] sm:h-14 sm:w-14">
                                <svg class="ml-1 h-7 w-7 sm:h-8 sm:w-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14Z" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Bottom: Bold Editorial Headline & Prompt -->
                    <div class="relative z-10 max-w-md">                     
                        <h3 class="text-xl font-extrabold uppercase leading-[1.1] tracking-tight text-white drop-shadow-sm sm:text-2xl lg:text-3xl">
                            Don’t Let Your<br>Story Go Unnoticed
                        </h3>
                    </div>
                </button>
            </div>

            <!-- Lazy-loaded YouTube Iframe (Only mounts into DOM after click) -->
            <template x-if="playing">
                <iframe
                    src="https://www.youtube.com/embed/JMcMWzE27Nk?autoplay=1&rel=0&modestbranding=1"
                    title="Open School Australia video"
                    class="absolute inset-0 h-full w-full border-0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen
                ></iframe>
            </template>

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
                    your previous workâ€”whether acquired on the job, through self-study, or in some cases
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
