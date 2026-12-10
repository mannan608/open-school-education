@extends('frontend.layouts.app')

@section('content')
    <!-- Main Container -->

    <!-- About Us Section -->
@include('frontend.pages.about.section')
  @include('frontend.pages.about.why')

<!-- MISSION AND VALUES -->
<section aria-label="Mission and Values" class="relative overflow-hidden bg-gradient-to-b from-[#f4f8fe] via-white to-[#f5fcff] py-20 lg:py-24">

    <!-- Subtle Ambient Glows -->
    <div class="pointer-events-none absolute -top-24 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-[#22b5ff]/15 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-0 right-10 h-64 w-64 rounded-full bg-[#0d52b5]/10 blur-3xl"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="mx-auto mb-14 max-w-3xl text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#bce9fd] bg-[#effaff] px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.18em] text-[#0284c7]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
                Our Foundation
            </span>

            <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-[#021126] sm:text-4xl lg:text-[42px]">
                Driven by Purpose,
                <span class="bg-gradient-to-r from-[#0d52b5] via-[#0284c7] to-[#22b5ff] bg-clip-text text-transparent">
                    Built on Recognition
                </span>
            </h2>

            <div class="mx-auto mt-4 flex items-center justify-center gap-1.5">
                <span class="h-1 w-10 rounded-full bg-gradient-to-r from-[#0d52b5] to-[#22b5ff]"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
            </div>
        </div>

        <!-- Main Grid: Mission + Visual Showcase -->
        <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12">

            <!-- Left Column: Mission & Core Values (7 cols) -->
            <div class="flex flex-col justify-between gap-6 lg:col-span-7">

                <!-- Primary Mission Card -->
                <div class="group relative overflow-hidden rounded-3xl border border-[#d9e8fa] bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-[#22b5ff] hover:shadow-xl hover:shadow-[#0d52b5]/10 sm:p-10">
                  
                    <div class="mb-6 flex items-center gap-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0d52b5] to-[#22b5ff] text-white shadow-lg shadow-[#0d52b5]/25 transition-transform duration-300 group-hover:scale-105">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16 8l2-2" />
                            </svg>
                        </div>

                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#0284c7]">
                                What Drives Us
                            </span>
                            <h3 class="text-2xl font-extrabold text-[#021126]">
                                Our Mission
                            </h3>
                        </div>
                    </div>

                    <p class="text-base leading-relaxed text-[#075985]">
                        To enable skilled individuals to achieve formal qualifications through
                        <span class="font-semibold text-[#0d52b5]">Recognition of Prior Learning (RPL)</span>,
                        fostering career advancement and professional recognition across Australia.
                    </p>

                    <!-- Visual Core Value Pills -->
                    <div class="mt-8 grid grid-cols-1 gap-3 border-t border-[#edf4fd] pt-6 sm:grid-cols-3">
                        <div class="rounded-2xl border border-[#dff5fe] bg-[#f5fcff] p-3.5">
                            <p class="text-xs font-extrabold text-[#0d52b5]">Integrity First</p>
                            <p class="mt-1 text-[11px] leading-5 text-[#0c4a6e]">Compliant, transparent RTO pathways.</p>
                        </div>
                        <div class="rounded-2xl border border-[#dff5fe] bg-[#f5fcff] p-3.5">
                            <p class="text-xs font-extrabold text-[#0d52b5]">Skill Empowerment</p>
                            <p class="mt-1 text-[11px] leading-5 text-[#0c4a6e]">Real experience turned into credentials.</p>
                        </div>
                        <div class="rounded-2xl border border-[#dff5fe] bg-[#f5fcff] p-3.5">
                            <p class="text-xs font-extrabold text-[#0d52b5]">National Impact</p>
                            <p class="mt-1 text-[11px] leading-5 text-[#0c4a6e]">Recognized across Australian industries.</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Framed Visual Card (5 cols) -->
            <div class="lg:col-span-5">
                <div class="group relative flex h-full min-h-[340px] flex-col justify-end overflow-hidden rounded-3xl border border-[#22b5ff]/30 bg-gradient-to-br from-[#021126] via-[#062656] to-[#082f49] p-5 shadow-xl transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-[#0d52b5]/20">

                    <!-- Background Image -->
                    <img
                        src="{{ asset('mission-vission.webp') }}"
                        alt="Skilled professionals achieving career recognition through RPL"
                        class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />

                    <!-- Gradient Scrim for Contrast -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#021126] via-[#04193b]/55 to-transparent"></div>

                    <!-- Floating Vision & Impact Overlay Card -->
                    <div class="relative z-10 rounded-2xl border border-[#8eb5e6]/25 bg-[#04193b]/80 p-5 backdrop-blur-xl">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#0d52b5]/50 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#84d5fc] border border-[#45c1fa]/30">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
                                Our Vision
                            </span>
                            <span class="text-xs font-extrabold text-[#bce9fd]">Australia-Wide</span>
                        </div>

                        <p class="mt-3 text-sm font-medium leading-relaxed text-[#f4f8fe]">
                            Bridging hands-on industry mastery with nationally accredited qualifications—without putting careers on hold.
                        </p>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>
@endsection
