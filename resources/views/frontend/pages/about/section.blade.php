<section id="about" aria-label="About Open School Education" class="relative overflow-hidden bg-gradient-to-b from-white via-[#f4f8fe]/60 to-[#f5fcff] py-20 lg:py-24">

    <!-- Subtle Ambient Brand Glows -->
    <div class="pointer-events-none absolute -top-24 right-0 h-80 w-80 rounded-full bg-[#22b5ff]/10 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-10 -left-24 h-72 w-72 rounded-full bg-[#0d52b5]/10 blur-3xl"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-14">

            {{-- Left Column: Framed Visual Showcase (6 cols) --}}
            <div class="lg:col-span-6">
                <div class="group relative overflow-hidden rounded-3xl border border-[#d9e8fa] bg-gradient-to-br from-[#021126] via-[#062656] to-[#082f49] p-3 shadow-2xl shadow-[#0d52b5]/15">

                    <div class="relative overflow-hidden rounded-2xl">
                        <img
                            src="{{ asset('/images/about-us.jpeg') }}"
                            alt="Students together in modern campus library"
                            class="h-[440px] w-full object-cover transition-transform duration-500 group-hover:scale-105"
                        />

                        <!-- Subtle Dark Brand Gradient Scrim -->
                        <div class="absolute inset-0 bg-gradient-to-t from-[#021126]/85 via-[#021126]/15 to-transparent"></div>

                        <!-- Top-Left Accredited Pill -->
                        <div class="absolute top-4 left-4 inline-flex items-center gap-2 rounded-full border border-[#84d5fc]/40 bg-[#04193b]/80 px-3.5 py-1.5 text-xs font-bold text-[#dff5fe] backdrop-blur-md">
                            <span class="h-2 w-2 rounded-full bg-[#22b5ff] animate-pulse"></span>
                            Nationally Recognized RPL
                        </div>

                        <!-- Bottom Floating Glass Metric Card -->
                        <div class="absolute inset-x-4 bottom-4 flex items-center justify-between gap-4 rounded-2xl border border-[#8eb5e6]/30 bg-[#04193b]/85 p-5 backdrop-blur-xl shadow-lg">
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0d52b5] to-[#22b5ff] text-base font-extrabold text-white shadow-md">
                                    10+
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-[#f4f8fe]">
                                        Years of Excellence
                                    </p>
                                    <p class="mt-0.5 text-xs text-[#b9d2f2]">
                                        Helping qualified professionals Australia-wide
                                    </p>
                                </div>
                            </div>

                            <span class="hidden rounded-full border border-[#45c1fa]/30 bg-[#0d52b5]/40 px-3 py-1 text-[11px] font-bold text-[#84d5fc] sm:inline-block">
                                RTO Backed
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Right Column: Editorial Content & Industry Pills (6 cols) --}}
            <div class="lg:col-span-6">

                <span class="inline-flex items-center gap-2 rounded-full border border-[#bce9fd] bg-[#effaff] px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.18em] text-[#0284c7]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
                    About Us
                </span>

                <h2 class="mt-4 text-3xl font-extrabold leading-[1.18] tracking-tight text-[#021126] sm:text-4xl lg:text-[40px]">
                    Welcome to
                    <span class="bg-gradient-to-r from-[#0d52b5] via-[#0284c7] to-[#22b5ff] bg-clip-text text-transparent">
                        Open School Education
                    </span>
                </h2>

                <div class="mt-4 flex items-center gap-1.5">
                    <span class="h-1 w-12 rounded-full bg-gradient-to-r from-[#0d52b5] to-[#22b5ff]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
                </div>

                <p class="mt-6 text-base font-semibold leading-8 text-[#062656]">
                    <strong class="font-extrabold text-[#0d52b5]">
                        Empowering Your Career Through Recognition:
                    </strong>
                    At Open School Education, we specialize in transforming your real-world experience into nationally
                    recognized qualifications.
                </p>

                <p class="mt-3 text-sm leading-7 text-[#0c4a6e]">
                    With over a decade of dedicated service, we assist professionals across diverse industries accelerate
                    their careers without the need for redundant traditional study.
                </p>

                {{-- Scannable Industry Chips --}}
                <div class="mt-6">
                    <p class="mb-2.5 text-[11px] font-bold uppercase tracking-wider text-[#5d91d4]">
                        Key Industries We Serve
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['IT & Tech', 'Business & Leadership', 'Construction & Trades', 'Hairdressing & Beauty', 'Healthcare & Community'] as $industry)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#d9e8fa] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#062656] shadow-2xs">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
                                {{ $industry }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Gradient CTA Button --}}
                <div class="mt-8">
                    <a href="#courses"
                        class="group inline-flex items-center gap-2.5 rounded-full bg-gradient-to-r from-[#0d52b5] via-[#0284c7] to-[#22b5ff] px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#0d52b5]/25 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-[#22b5ff]/35">
                        Explore Qualifications
                        <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" />
                        </svg>
                    </a>
                </div>

            </div>

        </div>

        {{-- Bottom Value Cards --}}
        <div class="mt-16 grid gap-6 md:grid-cols-2">

            <!-- Card 1: Brand Accent -->
            <div class="group relative overflow-hidden rounded-3xl border border-[#d9e8fa] bg-white p-7 shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-[#0d52b5] hover:shadow-xl hover:shadow-[#0d52b5]/10">
             
                <div class="flex items-start gap-5">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0d52b5] to-[#083372] text-white shadow-md shadow-[#0d52b5]/20 transition-transform duration-300 group-hover:scale-105">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                        </svg>
                    </div>

                    <div>
                        <span class="inline-block rounded-full bg-[#edf4fd] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#0d52b5]">
                            Official Recognition
                        </span>
                        <h3 class="mt-2 text-lg font-extrabold text-[#021126]">
                            Earn Nationally Accredited Qualifications
                        </h3>
                        <p class="mt-2 text-xs leading-6 text-[#075985] sm:text-sm sm:leading-6">
                            Let your genuine experience earn you an official Australian qualification without study.
                            Give your career and immigration points a much-needed boost today.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Secondary Accent -->
            <div class="group relative overflow-hidden rounded-3xl border border-[#dff5fe] bg-white p-7 shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-[#22b5ff] hover:shadow-xl hover:shadow-[#22b5ff]/10">
                

                <div class="flex items-start gap-5">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0284c7] to-[#22b5ff] text-white shadow-md shadow-[#22b5ff]/25 transition-transform duration-300 group-hover:scale-105">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                        </svg>
                    </div>

                    <div>
                        <span class="inline-block rounded-full bg-[#effaff] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#0284c7]">
                            Fast &amp; Hassle-Free
                        </span>
                        <h3 class="mt-2 text-lg font-extrabold text-[#021126]">
                            Save Money &amp; Effort
                        </h3>
                        <p class="mt-2 text-xs leading-6 text-[#075985] sm:text-sm sm:leading-6">
                            Provide verifiable evidence of your knowledge and job experience in the relevant industry.
                            We hold your hand and manage paperwork throughout the entire journey.
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>