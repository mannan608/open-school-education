@extends('frontend.layouts.app')

@section('title', $industry['name'])

@section('content')
    {{-- Hero Section --}}
    <section class="relative isolate overflow-hidden bg-brand-950 text-white">

        {{-- Background Image --}}
        <div class="absolute inset-0 -z-20">
            <img src="{{ asset($industry['image'] ?? 'images/industry/automotive-retail-service.jpeg') }}"
                alt="{{ $industry['name'] }}" class="h-full w-full object-cover">
        </div>

        {{-- Responsive Dark Overlay (Darker on small screens, lighter on desktop) --}}
        <div class="absolute inset-0 -z-10 bg-brand-950/85 sm:bg-brand-950/75 lg:bg-brand-950/45"></div>

        {{-- Bottom Fade --}}
        <div class="absolute inset-x-0 bottom-0 -z-10 h-32 bg-gradient-to-t from-brand-950/80 to-transparent">
        </div>
        <div class="mx-auto max-w-7xl px-4 py-8 sm:py-10 md:py-12 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="mb-4 sm:mb--6 md:mb-8 flex items-center gap-2 text-xs font-semibold text-brand-200">
                <a href="{{ url('/') }}" class="transition hover:text-white">Home</a>
                <span class="text-brand-500">/</span>
                <a href="{{ url('/industries') }}" class="transition hover:text-white">Industries</a>
                <span class="text-brand-500">/</span>
                <span class="text-secondary-400">
                    {{ $industry['name'] ?? '' }}
                </span>
            </nav>

            {{-- Main 2-Column Hero Grid --}}
            <div class="grid grid-cols-1 items-center gap-6 md:gap-8 lg:grid-cols-12 lg:gap-10">

                {{-- Left Column: Core Copy, CTA & Benefits (7 cols) --}}
                <div class="lg:col-span-7">

                    {{-- Top Badge --}}
                    <div
                        class="inline-flex items-center gap-2 rounded-full bg-brand-500/15 px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-secondary-400 ring-1 ring-inset ring-brand-400/30">
                        <span class="h-1.5 w-1.5 rounded-full bg-secondary-400 animate-pulse"></span>
                        Industry Qualifications Pathways
                    </div>

                    {{-- Heading --}}
                    <h1
                        class="mt-3 sm:mt-4 md:mt-5 text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl">
                       {{ $industry['name']}}
                    </h1>

                    {{-- Description --}}
                    <p class="mt-3 sm:mt-4 md:mt-5 text-base leading-5 sm:leading-6 text-brand-100 sm:text-lg">
                        {{ $industry['description'] ?? 'Looking to formalize your skills and experience With Recognition of Prior Learning (RPL)' }}
                    </p>

                    {{-- Primary Call to Action --}}
                    <div class="mt-6 md:mt-8 flex flex-wrap items-center gap-4">
                        {{-- <a href="#rpl-assessment"
                            class="group inline-flex items-center justify-center gap-2.5 rounded-xl bg-secondary-500 px-6 py-3.5 text-sm font-bold text-brand-950 shadow-lg shadow-secondary-500/20 transition-all duration-200 hover:bg-secondary-400 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-secondary-400 focus:ring-offset-2 focus:ring-offset-brand-950">
                            <span>Free 40 Sec. RPL Skill Assessment</span>
                            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none"
                                viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a> --}}
                        <a href="{{route('eligibility.show')}}"
                            class="group inline-flex items-center justify-center gap-2.5 rounded-xl bg-brand-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-secondary-500/20 transition-all duration-200 hover:bg-brand-600 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 focus:ring-offset-brand-950">
                            <span>Free 40 Sec. RPL Skill Assessment</span>
                            <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none"
                                viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>

                    {{-- Value Propositions List --}}
                    <div class="mt-5 sm:mt-7 md:mt-9 border-t border-white/10 pt-4 sm:pt-6 md:pt-8">
                        <p class="text-xs font-bold uppercase tracking-wider text-brand-200">
                            By achieving your qualifications through RPL, you can:
                        </p>

                        <div class="mt-3 sm:mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div
                                class="rounded-xl border border-white/10 bg-white/[0.03] p-3.5 backdrop-blur-xs transition hover:border-secondary-400/30 hover:bg-white/[0.06]">
                                <div class="flex items-center gap-2 text-secondary-400">
                                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                    <span class="text-xs font-bold text-white">Formal Recognition</span>
                                </div>
                                <p class="mt-1.5 text-xs leading-relaxed text-brand-200">
                                    Validate your hands-on experience with national credentials.
                                </p>
                            </div>

                            <div
                                class="rounded-xl border border-white/10 bg-white/[0.03] p-3.5 backdrop-blur-xs transition hover:border-secondary-400/30 hover:bg-white/[0.06]">
                                <div class="flex items-center gap-2 text-secondary-400">
                                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                    <span class="text-xs font-bold text-white">Career Mobility</span>
                                </div>
                                <p class="mt-1.5 text-xs leading-relaxed text-brand-200">
                                    Unlock senior roles, pay brackets, and promotions faster.
                                </p>
                            </div>

                            <div
                                class="rounded-xl border border-white/10 bg-white/[0.03] p-3.5 backdrop-blur-xs transition hover:border-secondary-400/30 hover:bg-white/[0.06]">
                                <div class="flex items-center gap-2 text-secondary-400">
                                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                    <span class="text-xs font-bold text-white">Industry Compliance</span>
                                </div>
                                <p class="mt-1.5 text-xs leading-relaxed text-brand-200">
                                    Meet regulatory standards for licensing and employer audits.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Right Column: Glassmorphism Highlights & Trust Card (5 cols) --}}
                <div class="lg:col-span-5 h-full flex items-end">
                    {{-- 3-Column Metrics Grid --}}
                    <div class="mt-0 sm:mt-4 md:mt-6 grid grid-cols-3 gap-3 sm:gap-4">
                        <div
                            class="rounded-xl border border-white/10 bg-brand-900/50 p-4 text-center transition hover:border-secondary-400/40">
                            <div class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                                45<span class="text-secondary-400">K+</span>
                            </div>
                            <div class="mt-1 text-xs font-medium text-brand-200">
                                Qualified
                            </div>
                        </div>

                        <div
                            class="rounded-xl border border-white/10 bg-brand-900/50 p-4 text-center transition hover:border-secondary-400/40">
                            <div class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                                30<span class="text-secondary-400">+</span>
                            </div>
                            <div class="mt-1 text-xs font-medium text-brand-200">
                                Industries
                            </div>
                        </div>

                        <div
                            class="rounded-xl border border-white/10 bg-brand-900/50 p-4 text-center transition hover:border-secondary-400/40">
                            <div class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                                90<span class="text-secondary-400">%</span>
                            </div>
                            <div class="mt-1 text-xs font-medium text-brand-200">
                                Advanced Careers
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    {{-- COURSE SECTION --}}
  @include('frontend.pages.industry.qualificationsSection')
    {{--  Reviews --}}
    @include('frontend.pages.common-section.reviews')
    {{--  FINAL CTA --}}
    @include('frontend.pages.common-section.cta')
    @include('frontend.pages.common-section.patner')
@endsection
