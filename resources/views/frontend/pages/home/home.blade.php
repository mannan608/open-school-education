@extends('frontend.layouts.app')

@section('content')

    @include('frontend.pages.home.section.hero')
  <!-- RPL Process Section -->
    {{-- <section class="py-16 md:py-24 px-5 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-12 md:mb-16">
                <span
                    class="inline-block text-xs sm:text-sm font-semibold uppercase tracking-widest text-[#1238C5] bg-blue-100/80 px-3.5 py-1.5 rounded-full mb-4">
                    A Simple, Proven Process
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-slate-900 mb-4">
                    How to Get Certified Through RPL
                </h2>
                <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
                    From skills assessment to a nationally recognised qualification — it's a clear, guided journey.
                </p>
            </div>

            <!-- 4-Step Interlocking Chevron Flow -->
            <div class="flex flex-col md:flex-row items-stretch justify-center">

                <!-- Step 1 -->
                <div
                    class="chevron-step-1 relative z-40 flex-1 bg-[#1238C5] text-white rounded-t-2xl md:rounded-t-none md:rounded-l-2xl pt-8 pb-12 px-6 md:py-10 md:pl-8 md:pr-12 flex flex-col items-center justify-center text-center min-h-[140px] md:min-h-[150px] transition-transform duration-200 hover:brightness-105">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-200 mb-1.5">
                        Step 1
                    </span>
                    <h3 class="text-base sm:text-lg lg:text-xl font-bold leading-snug">
                        RPL Skill Assessment
                    </h3>
                </div>

                <!-- Step 2 -->
                <div
                    class="chevron-step-mid relative z-30 flex-1 bg-[#267CEB] text-white -mt-[22px] md:mt-0 md:-ml-[32px] pt-12 pb-12 px-6 md:py-10 md:pl-14 md:pr-12 flex flex-col items-center justify-center text-center min-h-[150px] transition-transform duration-200 hover:brightness-105">
                    <span class="text-xs font-semibold uppercase tracking-wider text-blue-100 mb-1.5">
                        Step 2
                    </span>
                    <h3 class="text-base sm:text-lg lg:text-xl font-bold leading-snug">
                        Build Your Evidence Portfolio
                    </h3>
                </div>

                <!-- Step 3 -->
                <div
                    class="chevron-step-mid relative z-20 flex-1 bg-[#49B6F5] text-white -mt-[22px] md:mt-0 md:-ml-[32px] pt-12 pb-12 px-6 md:py-10 md:pl-14 md:pr-12 flex flex-col items-center justify-center text-center min-h-[150px] transition-transform duration-200 hover:brightness-105">
                    <span class="text-xs font-semibold uppercase tracking-wider text-sky-100 mb-1.5">
                        Step 3
                    </span>
                    <h3 class="text-base sm:text-lg lg:text-xl font-bold leading-snug">
                        Review by the RTO
                    </h3>
                </div>

                <!-- Step 4 -->
                <div
                    class="chevron-step-last relative z-10 flex-1 bg-[#A9E2FE] text-[#1238C5] -mt-[22px] md:mt-0 md:-ml-[32px] pt-12 pb-12 px-6 md:py-10 md:pl-14 md:pr-12 flex flex-col items-center justify-center text-center min-h-[150px] transition-transform duration-200 hover:brightness-95">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#1238C5]/80 mb-1.5">
                        Step 4
                    </span>
                    <h3 class="text-base sm:text-lg lg:text-xl font-bold leading-snug">
                        Achieve Certification
                    </h3>
                </div>

            </div>

        </div>
    </section> --}}

    {{-- , ['industries' => $industries] --}}

    @include('frontend.pages.home.section.get-certificate-process')
    @include('frontend.pages.home.section.industry')
    @include('frontend.pages.home.section.video')
    @include('frontend.pages.home.section.chapter')
    @include('frontend.pages.home.section.blogs')
    @include('frontend.pages.common-section.patner')
@endsection


