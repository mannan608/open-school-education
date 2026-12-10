 <section class="bg-brand-50 py-16 sm:py-20">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div
                class="relative overflow-hidden rounded-3xl bg-brand-900 px-6 py-12 text-center sm:px-10 lg:px-16 lg:py-16">

                {{-- Simple Accent --}}
                <div class="pointer-events-none absolute right-0 top-0 h-40 w-40 rounded-full bg-secondary-500/10"></div>
                <div class="pointer-events-none absolute bottom-0 left-0 h-32 w-32 rounded-full bg-brand-500/20"></div>

                <div class="relative z-10">

                    {{-- Badge --}}
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-secondary-400/20 bg-white/5 px-4 py-2">

                        <span
                            class="flex h-5 w-5 items-center justify-center rounded-full bg-secondary-500/15 text-secondary-400">
                            <iconify-icon icon="lucide:sparkles" class="text-xs"></iconify-icon>
                        </span>

                        <span class="text-[10px] font-black uppercase tracking-[0.18em] text-secondary-300">
                            Ready To Get Started?
                        </span>

                    </div>


                    {{-- Heading --}}
                    <h2
                        class="mx-auto mt-6 max-w-3xl text-3xl font-black leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">

                        Turn Your Experience Into a
                        <span class="text-secondary-400">
                            Qualification.
                        </span>

                    </h2>


                    {{-- Description --}}
                    <p class="mx-auto mt-5 max-w-2xl text-sm leading-7 text-brand-100 sm:text-base lg:text-lg">
                        Find out whether your existing automotive electrical skills can qualify you
                        for RPL. It takes less than a minute and costs nothing.
                    </p>


                    {{-- Buttons --}}
                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">

                        <a href="{{ route('eligibility.show') }}"
                            class="inline-flex items-center justify-center gap-2.5 rounded-xl bg-secondary-500 px-7 py-3.5 text-sm font-black text-white shadow-lg shadow-secondary-950/20 transition hover:bg-secondary-600">

                            Check Your Eligibility

                            <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon>

                        </a>


                        <a href="mailto:info@openschooleducation.com"
                            class="inline-flex items-center justify-center gap-2.5 rounded-xl border border-white/10 bg-white/5 px-7 py-3.5 text-sm font-bold text-white transition hover:border-secondary-400/30 hover:bg-white/10">

                            <iconify-icon icon="lucide:mail" class="text-lg text-secondary-400"></iconify-icon>

                            Email Our Team

                        </a>

                    </div>


                    {{-- Trust --}}
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-3">

                        <span class="inline-flex items-center gap-2 text-xs font-bold text-brand-200">
                            <iconify-icon icon="lucide:shield-check" class="text-base text-secondary-400"></iconify-icon>
                            Free assessment
                        </span>

                        <span class="hidden h-4 w-px bg-white/10 sm:block"></span>

                        <span class="inline-flex items-center gap-2 text-xs font-bold text-brand-200">
                            <iconify-icon icon="lucide:clock-3" class="text-base text-secondary-400"></iconify-icon>
                            60-second process
                        </span>

                        <span class="hidden h-4 w-px bg-white/10 sm:block"></span>

                        <span class="inline-flex items-center gap-2 text-xs font-bold text-brand-200">
                            <iconify-icon icon="lucide:badge-check" class="text-base text-secondary-400"></iconify-icon>
                            Expert guidance
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </section>