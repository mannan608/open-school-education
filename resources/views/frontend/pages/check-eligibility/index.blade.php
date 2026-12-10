@extends('frontend.layouts.app')

@section('content')
   <section aria-label="RPL Eligibility Check" class="relative overflow-hidden bg-gradient-to-b from-[#f4f8fe] via-white to-[#f5fcff] py-14 lg:py-20 -mb-14 lg:-mb-20">

    <!-- Subtle Ambient Brand Glows -->
    <div class="pointer-events-none absolute -top-24 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-[#22b5ff]/15 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-10 right-0 h-72 w-72 rounded-full bg-[#0d52b5]/10 blur-3xl"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" x-data="eligibilityForm()">

        <!-- Section Header -->
        <div class="mx-auto mb-10 max-w-3xl space-y-3 text-center sm:mb-12">
            <div class="inline-flex items-center gap-2 rounded-full border border-[#bce9fd] bg-[#effaff] px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-[#0284c7] shadow-2xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#0d52b5]" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Verified Accreditation</span>
            </div>

            <h2 class="text-3xl font-extrabold tracking-tight text-[#021126] sm:text-4xl lg:text-[42px]">
                Your Free
                <span class="bg-gradient-to-r from-[#0d52b5] via-[#0284c7] to-[#22b5ff] bg-clip-text text-transparent">
                    RPL Eligibility Check
                </span>
            </h2>

            <div class="mx-auto flex items-center justify-center gap-1.5">
                <span class="h-1 w-10 rounded-full bg-gradient-to-r from-[#0d52b5] to-[#22b5ff]"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
            </div>

            <p class="text-sm leading-7 text-[#0c4a6e] sm:text-base">
                Convert Your Experience into Nationally Recognized Qualifications through RPL
            </p>
        </div>

        <!-- Visual Guide Strip Above Form -->
        <div class="mx-auto mb-8 max-w-4xl rounded-3xl border border-[#22b5ff]/25 bg-gradient-to-r from-[#021126] via-[#062656] to-[#082f49] p-5 text-[#f4f8fe] shadow-xl sm:p-6">
            <div class="grid items-center gap-5 md:grid-cols-12">
                <div class="md:col-span-4">
                    <div class="overflow-hidden rounded-2xl border border-[#84d5fc]/30">
                        <img
                            src="{{ asset('/images/assesments.jfif') }}"
                            alt="Online assessment checklist shown on a desktop monitor"
                            class="h-36 w-full object-cover"
                        />
                    </div>
                </div>

                <div class="space-y-3 md:col-span-8">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#45c1fa]/30 bg-[#0d52b5]/40 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#84d5fc]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#22b5ff]"></span>
                        Quick Skill Match
                    </span>
                    <h3 class="text-lg font-extrabold text-white sm:text-xl">
                        See Which Qualification Matches Your skills in Minutes
                    </h3>
                    <div class="grid grid-cols-1 gap-2.5 pt-1 sm:grid-cols-3">
                        <div class="rounded-xl border border-[#8eb5e6]/20 bg-[#04193b]/75 px-3.5 py-2.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#45c1fa]">Step 1</p>
                            <p class="text-xs font-semibold text-white">Share your informations</p>
                        </div>
                        <div class="rounded-xl border border-[#8eb5e6]/20 bg-[#04193b]/75 px-3.5 py-2.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#45c1fa]">Step 2</p>
                            <p class="text-xs font-semibold text-white">Match to accredited units</p>
                        </div>
                        <div class="rounded-xl border border-[#8eb5e6]/20 bg-[#04193b]/75 px-3.5 py-2.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#45c1fa]">Step 3</p>
                            <p class="text-xs font-semibold text-white">Get assessor guidance</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Eligibility Form Container -->
        <div class="mx-auto max-w-3xl">    
            @include('frontend.pages.common-section.eligibility-form')
        </div>

       
    </div>
</section>
 <!-- Downstream Sections -->
         @include('frontend.pages.common-section.work-process')
            @include('frontend.pages.common-section.reviews')
            @include('frontend.pages.common-section.cta')
            @include('frontend.pages.common-section.patner')
@endsection
