@extends('frontend.layouts.app')

@section('content')
    @php($storyVideoUrl = $storyVideoUrl ?? '')

    {{-- One Alpine scope so the buttons in every section share the same modal state. --}}
    <div x-data="{
        storyOpen: false,
        ebookOpen: false,
        ebookSubmitted: false,
        ebookName: '',
        ebookEmail: '',
        assessmentOpen: false,
        assessmentStep: 1,
        assessmentProgram: '',
        activeStep: 0,
        activeIndustry: 0,
        openChapter: 1,
        storyVideo: {{ json_encode($storyVideoUrl) }},
        openAssessment(program = '') {
            this.assessmentProgram = program;
            this.assessmentStep = 1;
            this.assessmentOpen = true;
        },
        closeModals() {
            this.storyOpen = false;
            this.ebookOpen = false;
            this.assessmentOpen = false;
        },
        chapters: [
            { num: 1, title: 'Introduction to RPL', summary: 'What Recognition of Prior Learning (RPL) is, its significance in Australian professional development, and the broad advantages of leveraging past experiences.' },
            { num: 2, title: 'Eligibility and Suitability', summary: 'How paid work, overseas qualifications, and informal on-the-job training are evaluated against Australian Qualifications Framework standards.' },
            { num: 3, title: 'Choosing a Qualification', summary: 'Mapping your current role and career trajectory to the right Certificate III, Certificate IV, Diploma, or Advanced Diploma.' },
            { num: 4, title: 'Gathering Evidence', summary: 'Practical checklists for work samples, statutory declarations, video demonstrations, and employer references.' },
            { num: 5, title: 'Assessment Process', summary: 'Inside the RTO validation workflow—what assessors look for and how competency conversations work.' },
            { num: 6, title: 'A Successful Application', summary: 'Structuring your portfolio to avoid common delays and achieve first-round competency sign-off.' },
            { num: 7, title: 'Life After RPL', summary: 'Using your accredited qualification for trade licensing, promotions, migration pathways, or university credit.' },
            { num: 8, title: 'Selecting an RPL Consultant', summary: 'Key compliance and transparency standards to verify before partnering with an education consultancy.' },
            { num: 9, title: 'Why STUDYIN?', summary: 'How our network of 120+ Registered Training Organizations delivers faster, guided accreditation.' },
            { num: 10, title: 'Reflecting on Your RPL Experience', summary: 'Turning newly formalised credentials into long-term professional leverage.' },
            { num: 11, title: 'Client Testimonials', summary: 'Verified stories from Australian tradespeople, chefs, carers, and managers.' },
            { num: 12, title: 'Starting Your Assessment', summary: 'A step-by-step action plan for your 40-second skill evaluation.' }
        ]
    }"
        x-effect="document.body.classList.toggle('overflow-hidden', storyOpen || ebookOpen || assessmentOpen)"
        @keydown.escape.window="closeModals()">

        <!-- 2. PROCESS SECTION: HOW TO GET CERTIFIED THROUGH RPL -->
        <section id="process" aria-labelledby="process-heading" class="bg-white pt-12 pb-10 sm:pt-14 sm:pb-12">
            <div class="max-w-[1180px] mx-auto px-5 sm:px-8">
                <div class="text-center max-w-2xl mx-auto">
                    <p class="text-[11px] font-bold tracking-[0.18em] uppercase text-[#475569]">
                        A Simple, Proven Process
                    </p>
                    <h2 id="process-heading"
                        class="mt-2 text-[26px] sm:text-[32px] font-extrabold tracking-tight text-[#152232]">
                        How to Get Certified Through RPL
                    </h2>
                    <p class="mt-2 text-[14px] sm:text-[15px] text-[#475569]">
                        From skills assessment to a nationally recognised qualification &mdash; it&apos;s a clear, guided
                        journey.
                    </p>
                </div>

                <div class="relative mt-10">
                    <!-- Horizontal Connector Line -->
                    <div class="hidden lg:block absolute top-[32px] left-[12%] right-[12%] h-[1.5px] bg-[#CBD5E1]"
                        aria-hidden="true"></div>

                    <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6 relative z-10">
                        <!-- Step 1 -->
                        <li class="flex flex-col items-center text-center px-2">
                            <div class="relative flex items-center justify-center mb-4">
                                <span
                                    class="w-7 h-7 rounded-full bg-brand-500 text-white text-xs font-bold flex items-center justify-center shadow-sm tabular-nums -mr-3 z-20 ring-4 ring-white"
                                    aria-hidden="true">1</span>
                                <div
                                    class="w-16 h-16 rounded-full bg-secondary-100 flex items-center justify-center border border-secondary-100 ring-4 ring-white">
                                    <svg class="w-6 h-6 text-brand-500" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
                                        <path
                                            d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                        <path d="m9 14 2 2 4-4" />
                                    </svg>
                                </div>
                            </div>
                            <h3 class="text-[15.5px] font-bold text-[#152232]">RPL Skill Assessment</h3>
                            <p class="mt-2 text-[13px] leading-[1.55] text-[#475569] max-w-[235px]">
                                Start with a quick, 40-second skill check to see if you&apos;re eligible for RPL.
                            </p>
                        </li>

                        <!-- Step 2 -->
                        <li class="flex flex-col items-center text-center px-2">
                            <div class="relative flex items-center justify-center mb-4">
                                <span
                                    class="w-7 h-7 rounded-full bg-brand-500 text-white text-xs font-bold flex items-center justify-center shadow-sm tabular-nums -mr-3 z-20 ring-4 ring-white"
                                    aria-hidden="true">2</span>
                                <div
                                    class="w-16 h-16 rounded-full bg-secondary-100 flex items-center justify-center border border-secondary-100 ring-4 ring-white">
                                    <svg class="w-6 h-6 text-brand-500" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="m6 14 1.5-2.9A2 2 0 0 1 9.24 10H20a2 2 0 0 1 1.94 2.5l-1.54 6a2 2 0 0 1-1.95 1.5H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3.9a2 2 0 0 1 1.69.9l.81 1.2a2 2 0 0 0 1.67.9H18a2 2 0 0 1 2 2v2" />
                                    </svg>
                                </div>
                            </div>
                            <h3 class="text-[15.5px] font-bold text-[#152232]">Build Your Evidence Portfolio</h3>
                            <p class="mt-2 text-[13px] leading-[1.55] text-[#475569] max-w-[235px]">
                                We&apos;ll help you collect and organise your work experience, skills and relevant
                                documents.
                            </p>
                        </li>

                        <!-- Step 3 -->
                        <li class="flex flex-col items-center text-center px-2">
                            <div class="relative flex items-center justify-center mb-4">
                                <span
                                    class="w-7 h-7 rounded-full bg-brand-500 text-white text-xs font-bold flex items-center justify-center shadow-sm tabular-nums -mr-3 z-20 ring-4 ring-white"
                                    aria-hidden="true">3</span>
                                <div
                                    class="w-16 h-16 rounded-full bg-secondary-100 flex items-center justify-center border border-secondary-100 ring-4 ring-white">
                                    <svg class="w-6 h-6 text-brand-500" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                    </svg>
                                </div>
                            </div>
                            <h3 class="text-[15.5px] font-bold text-[#152232]">Review by the RTO</h3>
                            <p class="mt-2 text-[13px] leading-[1.55] text-[#475569] max-w-[235px]">
                                A qualified Australian RTO reviews your evidence against the national training standards.
                            </p>
                        </li>

                        <!-- Step 4 -->
                        <li class="flex flex-col items-center text-center px-2">
                            <div class="relative flex items-center justify-center mb-4">
                                <span
                                    class="w-7 h-7 rounded-full bg-brand-500 text-white text-xs font-bold flex items-center justify-center shadow-sm tabular-nums -mr-3 z-20 ring-4 ring-white"
                                    aria-hidden="true">4</span>
                                <div
                                    class="w-16 h-16 rounded-full bg-secondary-100 flex items-center justify-center border border-secondary-100 ring-4 ring-white">
                                    <svg class="w-6 h-6 text-brand-500" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                </div>
                            </div>
                            <h3 class="text-[15.5px] font-bold text-[#152232]">Achieve Certification</h3>
                            <p class="mt-2 text-[13px] leading-[1.55] text-[#475569] max-w-[235px]">
                                Receive your nationally recognised Australian qualification, with the same value as
                                traditional
                                study.
                            </p>
                        </li>
                    </ol>
                </div>
            </div>
        </section>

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
                                    STUDYIN AUSTRALIA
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

       <!-- SECTION 5: E-BOOK ("Transforming Careers The RPL Way") -->
<section class="bg-neutral-50 py-16 sm:py-24 border-b border-neutral-200">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <!-- Left 5 Cols: Book Showcase & Download CTA -->
            <div class="lg:col-span-5">
                <div class="rounded-2xl overflow-hidden border border-neutral-200/90 bg-white shadow-sm hover:shadow-md transition-shadow duration-300">
                    <div class="relative aspect-[4/3] overflow-hidden bg-neutral-100 border-b border-neutral-200/70">
                        <img src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6?q=80&w=1200&auto=format&fit=crop"
                            alt="Transforming Careers The RPL Way hardcover guide on a travertine desk"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-500 ease-out">
                        <div class="absolute top-3.5 left-3.5 flex items-center gap-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/95 text-neutral-900 shadow-sm backdrop-blur-sm">
                                Free E-Book
                            </span>
                        </div>
                    </div>

                    <div class="p-6 sm:p-7 flex flex-col gap-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-secondary-600">
                                Comprehensive Guide · 12 Chapters
                            </span>
                            <span class="text-[11px] font-mono text-neutral-400">PDF EDITION</span>
                        </div>

                        <div class="flex flex-col gap-2">
                            <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight text-neutral-900 leading-snug">
                                Transforming Careers: The RPL Way
                            </h3>
                            <p class="text-sm text-neutral-600 leading-relaxed text-pretty">
                                Master Recognition of Prior Learning with our complete roadmap for advancing in your
                                current field or unlocking new Australian career opportunities.
                            </p>
                        </div>

                        <div class="pt-2">
                            <button type="button" @click="ebookOpen = true; ebookSubmitted = false"
                                class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-secondary-600 text-white font-bold text-sm shadow-sm hover:bg-secondary-700 active:scale-[0.99] transition-all duration-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary-600 cursor-pointer">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M12 3v12m-5-5 5 5 5-5" />
                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                                </svg>
                                <span>Download Our Free E-book</span>
                            </button>
                        </div>

                        <p class="text-center text-xs text-neutral-400">
                            Instant access · No classroom study required
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right 7 Cols: Interactive Table of Contents -->
            <div class="lg:col-span-7 flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-secondary-600">
                        Discover the Full Potential of RPL
                    </span>
                    <h2 class="text-3xl md:text-[40px] font-extrabold tracking-tight text-neutral-900 leading-tight text-balance">
                        Table of Contents Preview
                    </h2>
                    <p class="text-sm text-neutral-600 max-w-2xl">
                        Explore how each chapter walks you through eligibility, evidence gathering, skills assessment, and post-qualification pathways.
                    </p>
                </div>

                <!-- COMPONENT: accordion-group -->
                <div data-component-id="accordion-group" data-component-type="accordion"
                    data-component-variant="group"
                    class="rounded-2xl border border-neutral-200/90 bg-white divide-y divide-neutral-200/80 shadow-sm overflow-hidden">
                    <template x-for="ch in chapters" :key="ch.num">
                        <div class="transition-colors duration-200"
                            :class="openChapter === ch.num ? 'bg-neutral-50/80' : 'bg-white hover:bg-neutral-50/50'">
                            <button type="button" @click="openChapter = openChapter === ch.num ? null : ch.num"
                                :aria-expanded="openChapter === ch.num"
                                class="w-full px-5 sm:px-6 py-4 flex items-center justify-between gap-4 text-left font-bold text-base transition-colors duration-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-inset focus-visible:outline-secondary-600 cursor-pointer"
                                :class="openChapter === ch.num ? 'text-secondary-600' : 'text-neutral-900 hover:text-secondary-600'">
                                <span class="flex items-center gap-3.5 min-w-0">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg font-mono text-[11px] font-bold tabular-nums shrink-0 transition-colors duration-200"
                                        :class="openChapter === ch.num ? 'bg-secondary-600 text-white' : 'bg-neutral-100 text-neutral-600'"
                                        x-text="String(ch.num).padStart(2, '0')">01</span>
                                    <span class="truncate sm:whitespace-normal" x-text="ch.title">Introduction to RPL</span>
                                </span>
                                <span class="w-7 h-7 rounded-full flex items-center justify-center text-neutral-500 transition-all duration-200 shrink-0"
                                    :class="openChapter === ch.num ? 'rotate-45 text-secondary-600 bg-secondary-50' : ''"
                                    aria-hidden="true">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        aria-hidden="true">
                                        <path d="M12 5v14M5 12h14" />
                                    </svg>
                                </span>
                            </button>

                            <div x-show="openChapter === ch.num" x-collapse x-cloak
                                class="px-5 sm:px-6 pb-5 pt-0.5 pl-[4.25rem] sm:pl-[4.75rem] pr-8">
                                <p class="text-sm text-neutral-600 leading-relaxed text-pretty" x-text="ch.summary"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </div>
</section>

        <!-- =================================================================== -->
        <!-- 7. INSIGHTS & ADVISORY (1 Featured + 3 Stacked Editorial List)      -->
        <!-- =================================================================== -->
        <section class="bg-neutral-50 py-16 sm:py-24 border-b border-neutral-200">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-12">
                <!-- Section Header -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-12">
                    <div class="flex flex-col gap-2">
                        <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-orange-600">
                            RPL Advisory &amp; Briefings
                        </span>
                        <h2 class="text-3xl md:text-[38px] font-extrabold tracking-tight text-neutral-900 leading-tight">
                            Latest Career &amp; Licensing Briefings
                        </h2>
                    </div>
                    <a href="#all-briefings"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-neutral-600 hover:text-orange-600 transition-colors">
                        <span>View all blogs</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                </div>

                <!-- Main Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch">

                    <!-- Featured Left Article -->
                    <article
                        class="group lg:col-span-6 flex flex-col rounded-2xl overflow-hidden border border-neutral-200/80 bg-white shadow-sm hover:shadow-md transition-all duration-300">
                        <div class="relative overflow-hidden aspect-[16/10] bg-neutral-100">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1200&auto=format&fit=crop"
                                alt="Community services leaders collaborating"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            <div class="absolute top-4 left-4">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/95 text-neutral-900 shadow-sm backdrop-blur-sm">
                                    Featured Guide
                                </span>
                            </div>
                        </div>

                        <div class="p-6 sm:p-8 flex flex-col flex-1 justify-between gap-6">
                            <div class="flex flex-col gap-3">
                                <div
                                    class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.14em] text-amber-600">
                                    <span>Leadership</span>
                                    <span class="text-neutral-300">•</span>
                                    <span>Community Sector</span>
                                    <span class="text-neutral-300">•</span>
                                    <span class="text-neutral-400 font-mono font-normal">5 MIN READ</span>
                                </div>

                                <h3
                                    class="text-xl sm:text-2xl font-extrabold text-neutral-900 group-hover:text-orange-600 transition-colors leading-snug">
                                    Can Senior Community Services Leaders Get Their Advanced Diploma Through RPL?
                                </h3>

                                <p class="text-sm text-neutral-600 leading-relaxed">
                                    Explore how program coordinators, case managers, and team leads convert existing
                                    operational oversight into a nationally recognised CHC62015 qualification without
                                    classroom attendance.
                                </p>
                            </div>

                            <div class="pt-4 border-t border-neutral-100 flex items-center justify-between">
                                <button type="button" @click="openAssessment('CHC62015 Advanced Diploma')"
                                    class="inline-flex items-center gap-2 text-sm font-bold text-orange-600 hover:text-orange-700 transition-colors">
                                    <span>Read Briefing</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14m-6-6 6 6-6 6" />
                                    </svg>
                                </button>
                                <span class="text-xs font-mono text-neutral-400">CHC62015</span>
                            </div>
                        </div>
                    </article>

                    <!-- Stacked Right List -->
                    <div class="lg:col-span-6 flex flex-col divide-y divide-neutral-200 border-y border-neutral-200">

                        <!-- Item 1 -->
                        <article
                            class="group py-6 first:pt-2 last:pb-2 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                            <div
                                class="w-full sm:w-36 h-44 sm:h-32 shrink-0 rounded-xl overflow-hidden bg-neutral-100 border border-neutral-200/60">
                                <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=600&auto=format&fit=crop"
                                    alt="Supervisor reviewing accreditation documents"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            </div>
                            <div class="flex flex-col gap-2 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="inline-block w-2 h-2 rounded-full bg-orange-500"></span>
                                    <span
                                        class="font-mono text-[11px] font-semibold uppercase tracking-wider text-orange-600">
                                        Seasonal Offer · RPL
                                    </span>
                                </div>
                                <h3
                                    class="text-lg font-bold text-neutral-900 group-hover:text-orange-600 transition-colors leading-snug">
                                    Save up to $200 on Your Accredited Qualification This Month
                                </h3>
                                <p class="text-xs text-neutral-500 line-clamp-2">
                                    Fast-track your skills assessment before the end-of-month intake closes across trade and
                                    community qualifications.
                                </p>
                                <button type="button" @click="openAssessment('Seasonal RPL Offer')"
                                    class="inline-flex items-center gap-1.5 text-sm font-bold text-orange-600 hover:text-orange-700 pt-1 w-fit">
                                    <span>Claim Assessment Offer</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14m-6-6 6 6-6 6" />
                                    </svg>
                                </button>
                            </div>
                        </article>

                        <!-- Item 2 -->
                        <article class="group py-6 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                            <div
                                class="w-full sm:w-36 h-44 sm:h-32 shrink-0 rounded-xl overflow-hidden bg-neutral-100 border border-neutral-200/60">
                                <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?q=80&w=600&auto=format&fit=crop"
                                    alt="Community support coordinator"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            </div>
                            <div class="flex flex-col gap-2 flex-1">
                                <span class="font-mono text-[11px] uppercase tracking-wider text-neutral-500">
                                    Career Pathways · Diploma
                                </span>
                                <h3
                                    class="text-lg font-bold text-neutral-900 group-hover:text-orange-600 transition-colors leading-snug">
                                    Diploma of Community Services Through RPL Without Going Back to Study
                                </h3>
                                <p class="text-xs text-neutral-500 line-clamp-2">
                                    Learn what workplace evidence, case notes, and supervisor references are required for
                                    CHC52021 certification.
                                </p>
                                <button type="button" @click="openAssessment('CHC52021 Diploma')"
                                    class="inline-flex items-center gap-1.5 text-sm font-bold text-orange-600 hover:text-orange-700 pt-1 w-fit">
                                    <span>Read Briefing</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14m-6-6 6 6-6 6" />
                                    </svg>
                                </button>
                            </div>
                        </article>

                        <!-- Item 3 -->
                        <article class="group py-6 last:pb-2 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                            <div
                                class="w-full sm:w-36 h-44 sm:h-32 shrink-0 rounded-xl overflow-hidden bg-neutral-100 border border-neutral-200/60">
                                <img src="https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?q=80&w=600&auto=format&fit=crop"
                                    alt="Aged care specialist assisting senior resident"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            </div>
                            <div class="flex flex-col gap-2 flex-1">
                                <span class="font-mono text-[11px] uppercase tracking-wider text-neutral-500">
                                    Aged Care · Cert IV
                                </span>
                                <h3
                                    class="text-lg font-bold text-neutral-900 group-hover:text-orange-600 transition-colors leading-snug">
                                    How Aged Care Workers Upgrade to Certificate IV Through Prior Learning
                                </h3>
                                <p class="text-xs text-neutral-500 line-clamp-2">
                                    Step into team leader and senior support roles by mapping your hands-on care hours to
                                    CHC43015 units.
                                </p>
                                <button type="button" @click="openAssessment('CHC43015 Certificate IV')"
                                    class="inline-flex items-center gap-1.5 text-sm font-bold text-orange-600 hover:text-orange-700 pt-1 w-fit">
                                    <span>Read Briefing</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14m-6-6 6 6-6 6" />
                                    </svg>
                                </button>
                            </div>
                        </article>

                    </div>
                </div>
            </div>
        </section>

        <section id="partners" aria-label="Our RTO Partners and Affiliates" class="bg-[#FAF9F6] py-8">
            <div class="max-w-[1160px] mx-auto px-5 sm:px-8">
                <div class="flex flex-col lg:flex-row lg:items-center gap-6 lg:gap-8">
                    <div class="lg:pr-8 lg:border-r lg:border-slate-300 shrink-0">
                        <p class="text-[11px] font-extrabold tracking-[0.06em] uppercase text-[#152232] leading-snug">
                            Our RTO Partners<br class="hidden lg:inline" /> and Affiliates
                        </p>
                    </div>

                    {{-- Two identical copies make the -50% loop seamless (no gap, no pause). --}}
                    <div class="marquee-mask relative overflow-hidden flex-1"
                        aria-label="Partner logos scrolling continuously">
                        <div class="animate-marquee flex w-max items-center" style="--marquee-duration: 40s">
                            @foreach ([0, 1] as $copy)
                                <div class="flex shrink-0 items-center gap-6 pr-6"
                                    @if ($copy) aria-hidden="true" @endif>
                                    <!-- TAFE NSW -->
                                    <div class="flex items-center gap-2 select-none" aria-label="TAFE NSW">
                                        <span class="w-4 h-4 rounded-full bg-[#DC2626] inline-block"
                                            aria-hidden="true"></span>
                                        <div class="leading-none">
                                            <span
                                                class="block text-[17px] font-extrabold tracking-tight text-[#1E293B]">TAFE</span>
                                            <span
                                                class="block text-[10px] font-bold tracking-widest text-[#1E293B]">NSW</span>
                                        </div>
                                    </div>
                                    <!-- KCBT -->
                                    <div class="leading-tight select-none" aria-label="KCBT Australia">
                                        <span class="block text-[15px] font-extrabold text-[#1E3A8A]">KCBT</span>
                                        <span class="block text-[10px] font-semibold text-[#334155]">(Australia)</span>
                                    </div>
                                    <!-- MELBOURNE POLYTECHNIC -->
                                    <div class="leading-none select-none" aria-label="Melbourne Polytechnic">
                                        <span
                                            class="block text-[11px] font-extrabold tracking-wide text-[#1E3A5F]">MELBOURNE</span>
                                        <span
                                            class="block text-[10px] font-semibold tracking-wide text-[#475569] mt-0.5">POLYTECHNIC</span>
                                    </div>
                                    <!-- REACH -->
                                    <div class="leading-none text-right select-none"
                                        aria-label="Reach Training Australia">
                                        <span
                                            class="block text-[14px] font-extrabold tracking-tight text-[#1E293B]">REACH</span>
                                        <span
                                            class="block text-[6.5px] font-bold tracking-wider text-[#475569] uppercase mt-0.5">TRAINING
                                            AUSTRALIA</span>
                                    </div>
                                    <!-- BC -->
                                    <div class="flex items-center gap-1.5 select-none" aria-label="BC Australia Training">
                                        <span
                                            class="text-[22px] font-black tracking-tighter text-[#D97706] leading-none">BC</span>
                                        <div
                                            class="leading-none text-[7.5px] font-extrabold tracking-wider text-[#334155]">
                                            <span class="block">AUSTRALIA</span>
                                            <span class="block mt-0.5">TRAINING</span>
                                        </div>
                                    </div>
                                    <!-- TECHIE INSTITUTE -->
                                    <div class="leading-none select-none" aria-label="Techie Institute">
                                        <span
                                            class="block text-[13px] font-extrabold tracking-wide text-[#0369A1]">TECHIE</span>
                                        <span
                                            class="block text-[9.5px] font-semibold tracking-wider text-[#334155] mt-0.5">INSTITUTE</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dialogs: hidden until a CTA is clicked, so they do not affect the page layout. -->
        <div x-cloak x-show="storyOpen" x-transition.opacity.duration.200ms @click.self="storyOpen = false"
            class="fixed inset-0 z-99999 flex items-center justify-center bg-neutral-950/80 p-4 backdrop-blur-sm"
            role="dialog" aria-modal="true" aria-label="Client story">
            <div class="relative w-full max-w-3xl overflow-hidden rounded-lg bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-neutral-200 px-5 py-4">
                    <h3 class="text-base font-extrabold text-neutral-900">Client Story</h3>
                    <button type="button" @click="storyOpen = false" aria-label="Close dialog"
                        class="flex h-8 w-8 items-center justify-center rounded-full text-neutral-500 hover:bg-neutral-100 hover:text-neutral-900">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="aspect-video w-full bg-neutral-900">
                    <template x-if="storyVideo">
                        <iframe :src="storyVideo" title="Client story video" class="h-full w-full"
                            allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
                    </template>
                    <template x-if="!storyVideo">
                        <div class="relative flex h-full w-full items-center justify-center">
                            <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=1600&auto=format&fit=crop"
                                alt="" class="absolute inset-0 h-full w-full object-cover opacity-50">
                            <div class="relative max-w-md px-6 text-center text-white">
                                <svg class="mx-auto w-12 h-12" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path
                                        d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72l-11-6.86A1 1 0 0 0 8 5.14Z" />
                                </svg>
                                <p class="mt-3 text-base font-extrabold">Real stories. Real qualifications.</p>
                                <button type="button" @click="storyOpen = false; openAssessment()"
                                    class="mt-4 rounded bg-secondary-600 px-5 py-3 text-sm font-bold text-white hover:bg-secondary-700">
                                    Check Your Eligibility
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Wire @submit.prevent to the lead endpoint when the integration is ready. --}}
        <div x-cloak x-show="ebookOpen" x-transition.opacity.duration.200ms @click.self="ebookOpen = false"
            class="fixed inset-0 z-99999 flex items-center justify-center bg-neutral-950/80 p-4 backdrop-blur-sm"
            role="dialog" aria-modal="true" aria-labelledby="ebook-modal-title">
            <div class="relative w-full max-w-lg overflow-hidden rounded-lg bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-4 bg-brand-900 px-6 py-5 text-white">
                    <div>
                        <h3 id="ebook-modal-title" class="text-base font-extrabold">Transforming Careers: The RPL Way</h3>
                    </div>
                    <button type="button" @click="ebookOpen = false" aria-label="Close dialog"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/10 hover:bg-white/20">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-6">
                    <div x-show="!ebookSubmitted">
                        <p class="text-[13px] text-neutral-600">Enter your details and we&apos;ll send the free 12-chapter
                            guide to your inbox.</p>
                        <form class="mt-4 space-y-4" @submit.prevent="ebookSubmitted = true">
                            <input type="text" required autocomplete="name" x-model="ebookName"
                                placeholder="Your name"
                                class="w-full rounded border-neutral-200 bg-neutral-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            <input type="email" required autocomplete="email" x-model="ebookEmail"
                                placeholder="you@email.com"
                                class="w-full rounded border-neutral-200 bg-neutral-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            <button type="submit"
                                class="w-full rounded bg-brand-600 px-6 py-3 text-sm font-bold text-white hover:bg-brand-700">
                                Send Me the Free E-book
                            </button>
                        </form>
                    </div>
                    <div x-show="ebookSubmitted" x-cloak class="py-6 text-center">
                        <p class="text-base font-extrabold text-neutral-900">Thanks! Your guide is on its way.</p>
                        <button type="button" @click="ebookOpen = false"
                            class="mt-5 rounded bg-neutral-900 px-6 py-3 text-sm font-bold text-white hover:bg-brand-600">Done</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Wire @submit.prevent to the lead endpoint when the assessment flow is connected. --}}
        <div x-cloak x-show="assessmentOpen" x-transition.opacity.duration.200ms @click.self="assessmentOpen = false"
            class="fixed inset-0 z-99999 flex items-center justify-center bg-neutral-950/80 p-4 backdrop-blur-sm"
            role="dialog" aria-modal="true" aria-labelledby="assessment-modal-title">
            <div class="relative w-full max-w-xl overflow-hidden rounded-lg bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-4 bg-brand-900 px-6 py-5 text-white">
                    <div>
                        <h3 id="assessment-modal-title" class="text-base font-extrabold">Your RPL Skill Assessment</h3>
                        <p class="mt-1 text-[11px] text-brand-100">Step <span x-text="assessmentStep">1</span> of 2</p>
                    </div>
                    <button type="button" @click="assessmentOpen = false" aria-label="Close dialog"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/10 hover:bg-white/20">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="M18 6 6 18M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="p-6">
                    <div x-show="assessmentStep === 1">
                        <template x-if="assessmentProgram">
                            <p class="mb-4 rounded bg-brand-50 px-4 py-3 text-[13px] font-semibold text-brand-700">
                                Interest: <span x-text="assessmentProgram"></span>
                            </p>
                        </template>
                        <form class="space-y-4" @submit.prevent="assessmentStep = 2">
                            <input type="text" required autocomplete="name" placeholder="Your name"
                                class="w-full rounded border-neutral-200 bg-neutral-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            <input type="email" required autocomplete="email" placeholder="you@email.com"
                                class="w-full rounded border-neutral-200 bg-neutral-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            <input type="tel" required autocomplete="tel" placeholder="04xx xxx xxx"
                                class="w-full rounded border-neutral-200 bg-neutral-50 px-4 py-3 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            <label class="flex items-start gap-3 text-[12px] text-neutral-600">
                                <input type="checkbox" required class="mt-0.5 h-4 w-4 accent-brand-600">
                                <span>I agree to be contacted about my RPL eligibility and accept the terms and privacy
                                    policy.</span>
                            </label>
                            <button type="submit"
                                class="w-full rounded bg-brand-600 px-6 py-3 text-sm font-bold text-white hover:bg-brand-700">
                                Check My Eligibility
                            </button>
                        </form>
                    </div>
                    <div x-show="assessmentStep === 2" x-cloak class="py-6 text-center">
                        <p class="text-base font-extrabold text-neutral-900">Assessment submitted</p>
                        <p class="mt-1 text-[13px] text-neutral-600">Our admissions team will be in touch shortly.</p>
                        <button type="button" @click="assessmentOpen = false"
                            class="mt-5 rounded bg-neutral-900 px-6 py-3 text-sm font-bold text-white hover:bg-brand-600">Done</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
