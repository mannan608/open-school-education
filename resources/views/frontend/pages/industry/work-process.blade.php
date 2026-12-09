<section
    id="rpl-process"
    x-data="{
        activeStep: 0,
        lineHeight: 0,
        ticking: false,
        steps: [
            {
                number: 1,
                stepLabel: 'STEP 1',
                title: 'Free 60-Second Skills Review',
                description: 'Submit your work history, CV, and photos of your past projects. Our advisor verifies which qualification matches best.'
            },
            {
                number: 2,
                stepLabel: 'STEP 2',
                title: 'Evidence Portfolio Compilation',
                description: 'We help you assemble payslips, employer reference letters, job photos, videos, and licenses into a structured portfolio.'
            },
            {
                number: 3,
                stepLabel: 'STEP 3',
                title: 'RTO Assessor Review & Interview',
                description: 'An ASQA-registered vocational assessor conducts a portfolio audit and short technical competency conversation.'
            },
            {
                number: 4,
                stepLabel: 'STEP 4',
                title: 'Nationally Recognised Certificate',
                description: 'Your official AQF qualification certificate and transcript of results are issued directly by the partner RTO.'
            }
        ],
        updateProgress() {
            const track = this.$refs.timeline;
            const nodes = this.$el.querySelectorAll('[data-step-node]');
            if (!track || !nodes.length) return;

            const trackRect = track.getBoundingClientRect();
            const triggerY = window.innerHeight * 0.62;

            // Smoothly calculate line fill between top of track and bottom of track
            const rawFill = triggerY - trackRect.top;
            this.lineHeight = Math.max(0, Math.min(trackRect.height, rawFill));

            // Activate all steps whose center node has crossed the scroll trigger line
            let currentActive = 0;
            nodes.forEach((node, idx) => {
                const nodeRect = node.getBoundingClientRect();
                const nodeCenter = nodeRect.top + nodeRect.height / 2;
                if (nodeCenter <= triggerY) {
                    currentActive = idx + 1;
                }
            });

            this.activeStep = currentActive;
        },
        onScroll() {
            if (!this.ticking) {
                window.requestAnimationFrame(() => {
                    this.updateProgress();
                    this.ticking = false;
                });
                this.ticking = true;
            }
        }
    }"
    x-init="updateProgress()"
    @scroll.window.passive="onScroll()"
    @resize.window.passive="onScroll()"
    class="relative overflow-x-clip bg-slate-50 py-16 md:py-24"
>
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="mx-auto max-w-2xl text-center">
            <div class="inline-flex items-center gap-3 text-[11px] font-extrabold uppercase tracking-[0.2em] text-brand-600">
                <span class="h-px w-6 bg-brand-300"></span>
                <span>Simple 4-Step Process</span>
                <span class="h-px w-6 bg-brand-300"></span>
            </div>

            <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl lg:text-[2.65rem] lg:leading-tight">
                From Experience to Qualification in
                <span class="text-brand-600">4 Easy Steps</span>
            </h2>

            <p class="mt-3.5 text-sm leading-7 text-slate-600 sm:text-base">
                No classrooms required. Your existing skills are assessed against national industry standards in four simple steps.
            </p>
        </div>

        {{-- Timeline Container --}}
        <div x-ref="timeline" class="relative mt-14 md:mt-16">

            {{-- Background Vertical Track Line --}}
            <div aria-hidden="true"
                class="absolute top-0 bottom-0 left-5 w-0.5 -translate-x-1/2 bg-slate-200 md:left-1/2">
            </div>

            {{-- Scroll-Driven Active Progress Line --}}
            <div aria-hidden="true"
                class="absolute top-0 left-5 w-0.5 -translate-x-1/2 bg-brand-600 transition-[height] duration-150 ease-out motion-reduce:transition-none md:left-1/2"
                :style="'height: ' + lineHeight + 'px'">
            </div>

            <div class="space-y-8 md:space-y-12">
                <template x-for="(step, index) in steps" :key="step.number">
                    <div
                        class="relative flex flex-col md:flex-row md:items-center"
                        :class="index % 2 === 0 ? 'md:justify-start' : 'md:justify-end'"
                    >

                        {{-- Step Number Node --}}
                        <div
                            data-step-node
                            :class="activeStep >= step.number
                                ? 'bg-brand-600 text-white border-brand-200 ring-4 ring-brand-500/20 shadow-sm'
                                : 'bg-white text-slate-500 border-slate-200 shadow-2xs'"
                            class="absolute left-5 top-7 z-10 flex h-9 w-9 -translate-x-1/2 items-center justify-center rounded-full border-2 text-xs font-extrabold transition-all duration-300 ease-out motion-reduce:transition-none md:left-1/2 md:top-1/2 md:-translate-y-1/2 md:h-10 md:w-10"
                        >
                            <span x-text="step.number"></span>
                        </div>

                        {{-- Step Card --}}
                        <div
                            :class="[
                                index % 2 === 0 ? 'md:mr-auto md:text-right' : 'md:ml-auto md:text-left',
                                activeStep >= step.number
                                    ? 'border-brand-400 bg-white shadow-md'
                                    : 'border-slate-200/80 bg-white/95 shadow-2xs'
                            ]"
                            class="ml-12 w-[calc(100%-3rem)] rounded-2xl border p-6 transition-all duration-300 ease-out motion-reduce:transition-none sm:p-7 md:ml-0 md:w-[calc(50%-2.5rem)]"
                        >
                            <span
                                class="block font-mono text-[11px] font-extrabold uppercase tracking-widest text-brand-600"
                                x-text="step.stepLabel"
                            ></span>

                            <h3
                                class="mt-1.5 text-lg font-extrabold leading-snug text-slate-900 sm:text-xl"
                                x-text="step.title"
                            ></h3>

                            <p
                                class="mt-2.5 text-sm leading-relaxed text-slate-600"
                                x-text="step.description"
                            ></p>
                        </div>

                    </div>
                </template>
            </div>

        </div>
    </div>
</section>