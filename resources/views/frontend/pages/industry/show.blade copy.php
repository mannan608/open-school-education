@extends('frontend.layouts.app')

@section('title', $course['name'])

@section('content')



    @include('frontend.pages.industry.intro')
    @include('frontend.pages.industry.work-process')






    {{-- =========================================================
    QUALIFICATION OVERVIEW
========================================================== --}}
    <section class="border-b border-slate-100 bg-white py-16 sm:py-20">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class=" text-justify">

                <span class="text-xs font-black uppercase tracking-[0.18em] text-brand-600">
                    Qualification Overview
                </span>

                <h2 class="mt-3 text-2xl font-black tracking-tight text-brand-950 sm:text-3xl lg:text-4xl">
                    Certify Your Skills and Advance Your Career
                </h2>

                <p class="mt-5 text-sm leading-7 text-slate-600 sm:text-base">
                    {{ $course['overview'] }}
                    <strong class="font-bold text-brand-800">{{ $course['level'] }} {{ $course['name'] }}</strong>
                    can help formalise your existing skills and experience.
                </p>

            </div>


            {{-- BENEFIT CARDS --}}
            <div class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-4">

                {{-- Card 1 --}}
                <div
                    class="group rounded-2xl border border-brand-100 bg-brand-50/50 p-6 transition duration-200 hover:-translate-y-1 hover:border-brand-200 hover:bg-white hover:shadow-lg">

                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-100 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                        <iconify-icon icon="lucide:school" class="text-xl"></iconify-icon>
                    </div>

                    <h3 class="mt-5 text-base font-black text-brand-950">
                        No Classroom Sitting
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Convert your existing on-the-job vehicle service experience into recognised
                        units of competency without interrupting your paid job.
                    </p>

                </div>


                {{-- Card 2 --}}
                <div
                    class="group rounded-2xl border border-secondary-100 bg-secondary-50/50 p-6 transition duration-200 hover:-translate-y-1 hover:border-secondary-200 hover:bg-white hover:shadow-lg">

                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-secondary-100 text-secondary-600 transition group-hover:bg-secondary-500 group-hover:text-white">
                        <iconify-icon icon="lucide:zap" class="text-xl"></iconify-icon>
                    </div>

                    <h3 class="mt-5 text-base font-black text-brand-950">
                        Fast-Track Timeline
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Achieve your certificate in an estimated 4 to 12 weeks once your workplace
                        evidence, videos, and referee reports are compiled.
                    </p>

                </div>


                {{-- Card 3 --}}
                <div
                    class="group rounded-2xl border border-brand-100 bg-brand-50/50 p-6 transition duration-200 hover:-translate-y-1 hover:border-brand-200 hover:bg-white hover:shadow-lg">

                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-100 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                        <iconify-icon icon="lucide:file-check-2" class="text-xl"></iconify-icon>
                    </div>

                    <h3 class="mt-5 text-base font-black text-brand-950">
                        Trade Licensing Ready
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        AUR30320 provides the foundational technical qualification relevant to trade
                        licensing and motor vehicle repair requirements.
                    </p>

                </div>


                {{-- Card 4 --}}
                <div
                    class="group rounded-2xl border border-secondary-100 bg-secondary-50/50 p-6 transition duration-200 hover:-translate-y-1 hover:border-secondary-200 hover:bg-white hover:shadow-lg">

                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-secondary-100 text-secondary-600 transition group-hover:bg-secondary-500 group-hover:text-white">
                        <iconify-icon icon="lucide:trending-up" class="text-xl"></iconify-icon>
                    </div>

                    <h3 class="mt-5 text-base font-black text-brand-950">
                        Higher Earning Potential
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Formal trade credentials can help position experienced automotive electricians
                        for higher-level roles and specialist opportunities.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
    STATISTICS
========================================================== --}}
    <section class="bg-brand-950 py-16 text-white sm:py-20">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mx-auto max-w-3xl text-center">

                <span class="text-xs font-black uppercase tracking-[0.18em] text-secondary-400">
                    Graduate Outcomes
                </span>

                <h2 class="mt-3 text-2xl font-black leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl">
                    Career Outcomes That Show the Value of Qualification
                </h2>

                <p class="mt-4 text-sm leading-7 text-brand-100 sm:text-base">
                    Did you know that
                    <strong class="font-black text-secondary-400">
                        {{ $course['graduate_outcomes']['overall_outcome']['percentage'] }}</strong>
                    of {{ $course['level'] }} {{ $course['name'] }} graduates
                    secured a new job, earned a promotion, or received higher pay after obtaining their qualification?
                </p>

                <p class="mt-2 text-xs text-brand-300">
                    {{ $course['graduate_outcomes']['source_note'] }}
                </p>

            </div>


            {{-- Stats --}}
            <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                @foreach ($course['graduate_outcomes']['statistics'] as $index => $stat)
                    <div
                        class="rounded-2xl border border-brand-800 bg-brand-900 p-6 text-center transition hover:-translate-y-1 hover:border-brand-700">

                        {{-- Icon --}}
                        <div
                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl
                {{ $index % 2 === 0 ? 'bg-brand-800 text-brand-200' : 'bg-secondary-500/15 text-secondary-400' }}">

                            <iconify-icon icon="{{ $stat['icon'] }}" class="text-xl">
                            </iconify-icon>

                        </div>

                        {{-- Label --}}
                        <p class="mt-5 text-[10px] font-black uppercase tracking-wider text-brand-300">
                            {{ $stat['label'] }}
                        </p>

                        {{-- Value --}}
                        <p
                            class="mt-2 text-4xl font-black
                {{ $index % 2 === 0 ? 'text-white' : 'text-secondary-400' }}">
                            {{ $stat['value'] }}
                        </p>

                        {{-- Description --}}
                        <p class="mt-2 text-sm leading-6 text-brand-200">
                            {{ $stat['description'] }}
                        </p>

                    </div>
                @endforeach

            </div>

        </div>

    </section>


    {{-- =========================================================
    RPL GUIDE
========================================================== --}}
    <section class="bg-white py-16 sm:py-20">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-3xl bg-brand-50">

                <div class="grid grid-cols-1 lg:grid-cols-12">

                    {{-- Guide Preview --}}
                    <div class="p-6 sm:p-10 lg:col-span-5 lg:p-12">

                        <div class="rounded-2xl border border-brand-200 bg-white p-7 shadow-sm">

                            <div
                                class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-sm">
                                <iconify-icon icon="lucide:book-open-check" class="text-2xl"></iconify-icon>
                            </div>

                            <span class="mt-6 block text-xs font-black uppercase tracking-[0.18em] text-brand-600">
                                Free Comprehensive Guide
                            </span>

                            <h3 class="mt-2 text-xl font-black leading-tight text-brand-950">
                                Master Recognition of Prior Learning
                            </h3>

                            <p class="mt-3 text-sm leading-6 text-slate-500">
                                Learn how to document vehicle electrical competencies,
                                work experience, evidence and assessor requirements.
                            </p>

                            <div class="mt-5 flex items-center gap-2 text-xs font-semibold text-slate-500">

                                <iconify-icon icon="lucide:download" class="text-base text-secondary-500">
                                </iconify-icon>

                                Over 5,000+ trade guides downloaded

                            </div>

                        </div>

                    </div>


                    {{-- Content --}}
                    <div class="flex flex-col justify-center p-6 sm:p-10 lg:col-span-7 lg:p-12">

                        <span class="text-xs font-black uppercase tracking-[0.18em] text-secondary-600">
                            Unlock Your Trade Potential
                        </span>

                        <h2
                            class="mt-3 max-w-2xl text-2xl font-black leading-tight tracking-tight text-brand-950 sm:text-3xl lg:text-4xl">
                            Discover the Full Potential of Open School Education
                        </h2>

                        <p class="mt-5 max-w-2xl text-sm leading-7 text-slate-600 sm:text-base">
                            Master Recognition of Prior Learning with our comprehensive guide.
                            Learn how your existing skills and experience can contribute toward
                            nationally recognised qualifications.
                        </p>

                        <div class="mt-7">

                            <a href="#inquiry-form"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-500 px-6 py-3.5 text-sm font-extrabold text-white transition hover:bg-brand-800">

                                <iconify-icon icon="lucide:download" class="text-lg"></iconify-icon>

                                Download Free Assessment Guide

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- SECTION 1: Career Pathways & Qualification Banner -->

    <section class=" bg-white text-white pb-16  lg:pb-20">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mx-auto max-w-3xl text-center mb-8">

                <span class="text-xs font-black uppercase tracking-[0.18em] text-brand-600">
                    Career Pathways
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Further RPL Qualifications <span
                        class="text-brand font-semibold block sm:inline text-2xl sm:text-3xl">(Career Pathways)</span>
                </h2>

                <p class="mt-4 text-sm leading-7 text-slate-600 sm:text-base">
                    Gaining a <strong>{{ $course['level'] }} in {{ $course['name'] }}</strong> can also be a stepping
                    stone to more specialized roles and can open up opportunities for professional development and career
                    pathways.
                </p>

            </div>

            <div class="relative overflow-hidden rounded-3xl bg-brand-600 px-6 py-10 sm:px-10 lg:px-12">

                {{-- Subtle background image --}}
                <div class="absolute inset-0 opacity-10">
                    <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuD73VTZPW1GD8oymxYSkKHoyNSM2quckKcvPe2LERChkVToRk746QL_glBYdDIhhMc4ko5Kzz3y89rVJ0FYW9hWUo2FEa7YtexPW0JfsHhMI4-nyGb3S5lwO_fY_12MtdOBC1N0KVbsuUdsn2I4hfNPe3-eRYmHozShCZ_7CXSL9LPhP69pvjFwFETcCTqlczcVS6QRXsJ1vfStGL9mysBmxFL6EEjxeXi0rSA0Q8AcdJjnd-Jsb9A0Uw"
                        alt="" class="h-full w-full object-cover">
                </div>

                <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">

                    <div class="max-w-2xl">

                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-secondary-200">
                            Explore Opportunities
                        </span>

                        <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                            Explore Related Qualifications
                        </h2>

                        <p class="mt-4 text-sm leading-7 text-blue-100 sm:text-base">
                            {{ $course['career_pathways']['related_category'] }}
                        </p>

                    </div>

                    <a href="#eligibility-form"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-slate-900 transition hover:bg-slate-100">
                        Browse Courses

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" />
                        </svg>

                    </a>

                </div>

            </div>

        </div>
    </section>


    {{-- FAQ SECTION --}}
    @include('frontend.pages.industry.faqs')

    {{--  Reviews --}}
    @include('frontend.pages.common-section.reviews')
    {{--  FINAL CTA --}}
    @include('frontend.pages.common-section.cta')
    @include('frontend.pages.common-section.patner')

@endsection
