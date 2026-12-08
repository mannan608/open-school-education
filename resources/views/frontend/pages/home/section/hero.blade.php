 <section id="home"
    x-data="{
        activeSlide: 0,
        slides: [
            {
                src: '/images/hero/rpl-construction-work-Studyin.webp',
                alt: 'Modern Australian collaborative learning space with natural window light'
            },
            {
                src: 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=2069&auto=format&fit=crop',
                alt: 'Contemporary architectural study lounge in Australia'
            },
            {
                src: 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=2070&auto=format&fit=crop',
                alt: 'Professionals collaborating in a bright modern Australian campus'
            }
        ],
        interval: null,
        init() {
            this.interval = setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
            }, 6000);
        }
    }"
    class="relative isolate min-h-[620px] lg:min-h-[760px] flex items-center overflow-hidden bg-slate-950 text-white">

    {{-- Full-Bleed Crossfading Cinematic Background Images --}}
    <div class="absolute inset-0 -z-20">
        <template x-for="(slide, index) in slides" :key="index">
            <img
                :src="slide.src"
                :alt="slide.alt"
                class="absolute inset-0 h-full w-full object-cover object-right transition-all duration-[2200ms] ease-in-out"
                :class="activeSlide === index ? 'opacity-100 scale-100' : 'opacity-0 scale-105'"
            >
        </template>
    </div>

    {{-- Strong Left-Only Deep Navy Gradient Overlay (Right side stays crystal clear & open) --}}
    <div
        aria-hidden="true"
        class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(4,14,34,0.97)_0%,rgba(6,24,58,0.92)_34%,rgba(9,36,84,0.62)_54%,rgba(9,36,84,0.12)_74%,rgba(9,36,84,0)_100%)]">
    </div>

    {{-- Mobile/Tablet Readability Scrim (Ensures crisp contrast on narrow viewports while staying transparent on desktop right) --}}
    <div
        aria-hidden="true"
        class="absolute inset-0 -z-10 bg-slate-950/65 lg:hidden">
    </div>

    {{-- Subtle Top & Bottom Cinematic Vignette --}}
    <div
        aria-hidden="true"
        class="absolute inset-x-0 bottom-0 -z-10 h-28 bg-gradient-to-t from-slate-950/50 to-transparent">
    </div>

    {{-- Subtle Left Ambient Glow --}}
    <div aria-hidden="true" class="pointer-events-none absolute -left-28 top-1/4 -z-10 h-80 w-80 rounded-full bg-blue-500/15 blur-3xl"></div>

    {{-- Content Container --}}
    <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8 lg:px-12 lg:py-28">
        <div class="grid grid-cols-1 items-center lg:grid-cols-12">

            {{-- Left Content Column (6 Cols) --}}
            <div class="space-y-8 lg:col-span-6">

                {{-- Glowing Pill Badge --}}
                <div class="inline-flex items-center gap-2.5 rounded-full border border-sky-300/25 bg-slate-900/60 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-sky-200 shadow-[0_0_25px_rgba(56,189,248,0.2)] backdrop-blur-md">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-sky-400 opacity-75"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.9)]"></span>
                    </span>
                    <span>Empower Your Future</span>
                </div>

                {{-- Headline with Elegant Gradient Text --}}
                <div class="space-y-4">
                    <h1 class="text-4xl font-black leading-[1.06] tracking-tight text-white sm:text-5xl lg:text-[64px]">
                        Turn Your Ambition
                        <span class="mt-1 block bg-gradient-to-r from-sky-300 via-white to-blue-200 bg-clip-text text-transparent">
                            Into Achievement
                        </span>
                    </h1>

                    <div class="h-1 w-20 rounded-full bg-gradient-to-r from-sky-400 to-blue-500 shadow-[0_0_12px_rgba(56,189,248,0.5)]"></div>
                </div>

                {{-- Description Paragraph --}}
                <p class="max-w-xl text-base leading-8 text-slate-200/95 sm:text-lg font-normal">
                    Develop real-world skills, earn nationally recognized credentials,
                    and receive personalized guidance to prepare for a successful and
                    rewarding career in Australia.
                </p>

            </div>

            {{-- Right Column Completely Empty & Open to Showcase the Background Photography --}}
            <div class="hidden lg:block lg:col-span-6" aria-hidden="true"></div>

        </div>
    </div>
</section>