<section aria-label="Why Choose Us" class="relative overflow-hidden bg-gradient-to-b from-[#f4f8fe] via-white to-[#f5fcff] py-20 lg:py-24">

    <!-- Subtle Ambient Brand Glows -->
    <div class="pointer-events-none absolute -top-28 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-[#22b5ff]/10 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-0 right-0 h-72 w-72 rounded-full bg-[#0d52b5]/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="mx-auto mb-12 max-w-3xl text-center">

            <span
                class="inline-flex items-center gap-2 rounded-full border border-[#bce9fd] bg-[#effaff] px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.18em] text-[#0284c7] shadow-xs">
                <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
                Why We're Different
            </span>

            <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-[#021126] sm:text-4xl lg:text-[42px]">
                Why Choose
                <span class="bg-gradient-to-r from-[#0d52b5] via-[#0284c7] to-[#22b5ff] bg-clip-text text-transparent">
                    Open School Education?
                </span>
            </h2>

            <div class="mx-auto mt-4 flex items-center justify-center gap-1.5">
                <span class="h-1 w-10 rounded-full bg-gradient-to-r from-[#0d52b5] to-[#22b5ff]"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
            </div>

            <p class="mt-5 text-sm leading-7 text-[#0c4a6e] sm:text-base">
                We deliver the quickest, most transparent, and fully accredited pathway to achieving your nationally
                recognized qualification.
            </p>

        </div>

        {{-- Visual Feature Banner --}}
        <div class="mb-14 grid gap-6 rounded-3xl border border-[#d9e8fa] bg-gradient-to-r from-[#021126] via-[#062656] to-[#082f49] p-6 text-[#f4f8fe] shadow-xl lg:grid-cols-12 lg:items-center lg:p-8">

            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-2xl border border-[#22b5ff]/30 shadow-lg">
                    <img
                        src="https://certifyassessment.com/wp-content/uploads/2024/12/remote-assessment-software-certify-1.jpg"
                        alt="Laptop, headphones, and notebook arranged on a table for remote assessment"
                        class="h-56 w-full object-cover sm:h-64"
                    />
                </div>
            </div>

            <div class="space-y-4 lg:col-span-7 lg:pl-4">
                <span class="inline-flex items-center rounded-full bg-[#0d52b5]/40 px-3 py-1 text-xs font-semibold text-[#84d5fc] border border-[#45c1fa]/30">
                    100% Remote &amp; Streamlined Process
                </span>

                <h3 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                    Turn Existing Work Experience Into a Nationally Recognized Credential
                </h3>

                <p class="text-sm leading-relaxed text-[#b9d2f2]">
                    Skip traditional classrooms and repetitive coursework. Upload your evidence from anywhere, get guided
                    support from qualified assessors, and earn accredited recognition faster.
                </p>

                <div class="grid grid-cols-1 gap-3 pt-2 sm:grid-cols-3">
                    <div class="rounded-2xl border border-[#8eb5e6]/20 bg-[#04193b]/70 p-3.5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#45c1fa]">Turnaround</p>
                        <p class="mt-1 text-base font-extrabold text-white">Fast-Track</p>
                    </div>
                    <div class="rounded-2xl border border-[#8eb5e6]/20 bg-[#04193b]/70 p-3.5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#45c1fa]">Delivery</p>
                        <p class="mt-1 text-base font-extrabold text-white">Zero Classes</p>
                    </div>
                    <div class="rounded-2xl border border-[#8eb5e6]/20 bg-[#04193b]/70 p-3.5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#45c1fa]">Standard</p>
                        <p class="mt-1 text-base font-extrabold text-white">Accredited</p>
                    </div>
                </div>
            </div>

        </div>

        @php
            $benefits = [
                [
                    'num' => '01',
                    'badge' => 'Speed',
                    'title' => 'Swift and Stellar',
                    'text' =>
                        "Experience the galaxy's quickest Recognition of Prior Learning services with rapid turnaround.",
                    'icon' =>
                        '<path d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>',
                ],
                [
                    'num' => '02',
                    'badge' => 'Simple',
                    'title' => 'Convenience at Your Fingertips',
                    'text' =>
                        'Simply submit and email your documents; our team handles the compliance and paperwork for you.',
                    'icon' =>
                        '<path d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>',
                ],
                [
                    'num' => '03',
                    'badge' => 'Remote',
                    'title' => 'No Classroom Required',
                    'text' =>
                        'Forget the hassle of attending physical classes; our assessment process is conducted entirely remotely.',
                    'icon' =>
                        '<path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>',
                ],
                [
                    'num' => '04',
                    'badge' => 'Trusted',
                    'title' => 'Secure and Dependable',
                    'text' =>
                        'Our process is rigorous, compliant, and backed by registered RTO partners across Australia.',
                    'icon' =>
                        '<path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>',
                ],
                [
                    'num' => '05',
                    'badge' => 'Guidance',
                    'title' => 'Elite Expertise',
                    'text' =>
                        'Our top-tier qualified assessors guide you through each piece of portfolio evidence smoothly.',
                    'icon' =>
                        '<path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>',
                ],
                [
                    'num' => '06',
                    'badge' => 'National',
                    'title' => 'Prestigious & Accredited',
                    'text' =>
                        'Receive a genuine, nationally recognized qualification accepted by Australian employers and authorities.',
                    'icon' =>
                        '<path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>',
                ],
                [
                    'num' => '07',
                    'badge' => 'Affordable',
                    'title' => 'Exceptional Value',
                    'text' =>
                        'Achieve the best certifications at affordable and competitive pricing with flexible payment plans.',
                    'icon' =>
                        '<path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>',
                ],
                [
                    'num' => '08',
                    'badge' => 'Growth',
                    'title' => 'Career Catalyst',
                    'text' =>
                        'Elevate your career prospects and licensing options. #Get_Certified for a brighter future.',
                    'icon' =>
                        '<path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>',
                ],
            ];
        @endphp

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

            @foreach ($benefits as $benefit)
                <article
                    class="group relative flex flex-col justify-between rounded-2xl border border-[#d9e8fa] bg-white p-6 shadow-xs transition duration-300 hover:-translate-y-1.5 hover:border-[#22b5ff] hover:shadow-xl hover:shadow-[#0d52b5]/10">

                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0d52b5] to-[#22b5ff] text-white shadow-md shadow-[#0d52b5]/20 transition-transform duration-300 group-hover:scale-105">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $benefit['icon'] !!}
                                </svg>
                            </div>

                            <span class="rounded-full bg-[#effaff] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-[#0284c7] border border-[#dff5fe]">
                                {{ $benefit['badge'] }}
                            </span>
                        </div>

                        <h3 class="mt-5 text-base font-extrabold text-[#021126] group-hover:text-[#0d52b5] transition-colors">
                            {{ $benefit['title'] }}
                        </h3>

                        <p class="mt-2 text-xs leading-6 text-[#075985]">
                            {{ $benefit['text'] }}
                        </p>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-[#edf4fd] pt-3.5">
                        <span class="text-[11px] font-bold tracking-widest text-[#5d91d4]">
                            BENEFIT {{ $benefit['num'] }}
                        </span>
                        <span class="h-1 w-8 rounded-full bg-gradient-to-r from-[#0d52b5] to-[#22b5ff] transition-all duration-300 group-hover:w-12"></span>
                    </div>

                </article>
            @endforeach

        </div>

    </div>
</section>