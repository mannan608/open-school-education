    <section id="faq" class="bg-slate-50 py-16 sm:py-20 lg:py-24">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mx-auto max-w-3xl text-center">

                <span class="text-xs font-black uppercase tracking-[0.18em] text-brand-600">
                    Frequently Asked Questions
                </span>

                <h2 class="mt-5 text-3xl font-black leading-tight tracking-tight text-brand-950 sm:text-4xl">
                    Everything You Need
                    <span class="text-secondary-600">To Know</span>
                </h2>

                <p class="mt-4 text-sm leading-7 text-slate-600 sm:text-base">
                    Find answers to the most common questions about Recognition of Prior Learning,
                    eligibility, evidence and the qualification process.
                </p>

            </div>


            {{-- FAQ GRID --}}
            <div class="mt-12 grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">

                {{-- SIDEBAR --}}
                <div class="lg:col-span-4">

                    <div class="lg:sticky lg:top-28">

                        {{-- Contact --}}
                        <div class="rounded-2xl border border-brand-100 bg-white p-6 shadow-sm sm:p-7">

                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-100 text-brand-500">
                                <iconify-icon icon="lucide:messages-square" class="text-xl"></iconify-icon>
                            </div>

                            <h3 class="mt-5 text-xl font-black text-brand-950">
                                Have more questions?
                            </h3>

                            <p class="mt-3 text-sm leading-6 text-slate-500">
                                Our RPL specialists can help you understand the assessment process,
                                required evidence, eligibility and next steps.
                            </p>

                            <a href="mailto:info@openschooleducation.com"
                                class="group mt-6 flex items-center justify-between rounded-xl border border-brand-100 bg-brand-50 p-3.5 transition hover:border-brand-200 hover:bg-brand-100">

                                <span class="flex items-center gap-3">

                                    <span
                                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-white text-secondary-600">
                                        <iconify-icon icon="lucide:mail" class="text-lg"></iconify-icon>
                                    </span>

                                    <span>
                                        <span
                                            class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                            Email Us
                                        </span>

                                        <span class="mt-0.5 block text-sm font-extrabold text-brand-900">
                                            Our RPL Team
                                        </span>
                                    </span>

                                </span>

                                <span
                                    class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-brand-600 transition group-hover:translate-x-0.5">

                                    <iconify-icon icon="lucide:arrow-up-right" class="text-sm"></iconify-icon>

                                </span>

                            </a>

                        </div>


                        {{-- Help Card --}}
                        <div class="mt-4 rounded-2xl bg-brand-900 p-6 text-white">

                            <div class="flex items-start gap-3">

                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary-500/15">
                                    <iconify-icon icon="lucide:headphones"
                                        class="text-lg text-secondary-400"></iconify-icon>
                                </div>

                                <div>

                                    <p class="text-sm font-extrabold">
                                        Need personal guidance?
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-brand-200">
                                        Speak with our team about your experience and eligibility.
                                    </p>
                                    <a href="#assessment-form"
                                        class="mt-2 inline-flex items-center gap-2 text-sm sm:text-base md:text-lg font-black uppercase tracking-wider text-secondary-400 transition hover:text-secondary-300">

                                        5016540584

                                    </a>

                                </div>

                            </div>



                        </div>

                    </div>

                </div>


                {{-- FAQ LIST --}}
                <div class="lg:col-span-8" x-data="{
                    active: 0,
                    faqs: @js($course['faq'] ?? [])
                }">
                    <div class="space-y-3">

                        <template x-for="(faq, index) in faqs" :key="index">

                            <div class="overflow-hidden rounded-2xl border bg-white transition duration-200"
                                :class="active === index ?
                                    'border-secondary-300 shadow-sm' :
                                    'border-slate-200 hover:border-brand-200'">

                                <button type="button" class="flex w-full items-center gap-4 p-5 text-left sm:p-6"
                                    @click="active = active === index ? null : index" :aria-expanded="active === index">

                                    {{-- Icon --}}
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition"
                                        :class="active === index ?
                                            'bg-secondary-500 text-white' :
                                            'bg-brand-50 text-brand-500'">

                                        <iconify-icon icon="lucide:help-circle" class="text-xl">
                                        </iconify-icon>

                                    </div>


                                    {{-- Question --}}
                                    <span class="min-w-0 flex-1">

                                        <span class="mb-1 block text-[10px] font-black uppercase tracking-[0.16em]"
                                            :class="active === index ?
                                                'text-secondary-600' :
                                                'text-slate-400'">

                                            Question
                                            <span x-text="String(index + 1).padStart(2, '0')"></span>

                                        </span>

                                        <span class="block text-sm font-extrabold leading-6 text-brand-950 sm:text-base"
                                            x-text="faq.question">
                                        </span>

                                    </span>


                                    {{-- Toggle --}}
                                    <span
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border transition duration-200"
                                        :class="active === index ?
                                            'rotate-180 border-secondary-300 bg-secondary-50 text-secondary-600' :
                                            'border-slate-200 bg-white text-slate-500'">

                                        <iconify-icon icon="lucide:chevron-down" class="text-lg">
                                        </iconify-icon>

                                    </span>

                                </button>


                                {{-- Answer --}}


                                <div x-show="active === index" x-collapse.duration.300ms>
                                    <div class="border-t border-slate-100 px-5 pb-6 pt-5 sm:px-6">

                                        <div class="flex gap-4">

                                            <div class="hidden h-8 w-1 shrink-0 rounded-full bg-secondary-400 sm:block">
                                            </div>

                                            <div class="min-w-0 flex-1">

                                                {{-- Array → Unordered List --}}
                                                <template x-if="Array.isArray(faq.answer)">

                                                    <ul
                                                        class="list-disc space-y-2 pl-5 text-sm leading-7 text-slate-600 sm:text-[15px]">

                                                        <template x-for="(point, pointIndex) in faq.answer"
                                                            :key="pointIndex">

                                                            <li x-text="point"></li>

                                                        </template>

                                                    </ul>

                                                </template>


                                                {{-- String → Paragraph --}}
                                                <template x-if="typeof faq.answer === 'string'">

                                                    <p class="text-sm leading-7 text-slate-600 sm:text-[15px]"
                                                        x-text="faq.answer">
                                                    </p>

                                                </template>

                                            </div>

                                        </div>

                                    </div>

                                </div>



                            </div>

                        </template>

                    </div>

                </div>


            </div>

        </div>

    </section>
