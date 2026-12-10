@extends('frontend.layouts.app')

{{-- @section('title', $industry['name']) --}}

@section('content')
    {{-- Hero Section --}}
    <section class="relative isolate overflow-hidden bg-brand-950 text-white">

        {{-- Background Image --}}
        <div class="absolute inset-0 -z-20">
            <img src="{{ asset(($industry['image']) ? $industry['banner'] : 'images/industry/automotive-retail-service.jpeg') }}" alt="{{ $industry['name'] }}"
                class="h-full w-full object-cover">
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
                    {{ $industry['short_name'] ?? 'Health & Community Services' }}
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
                        Health and Community Services
                    </h1>

                    {{-- Description --}}
                    <p class="mt-3 sm:mt-4 md:mt-5 text-base leading-5 sm:leading-6 text-brand-100 sm:text-lg">
                        {{ $industry['description'] ?? 'Looking to formalize your skills and experience in Health and Community Services? With Recognition of Prior Learning (RPL), you can earn nationally recognized qualifications awarded by Registered Training Organizations (RTOs). Whether your expertise lies in aged care, disability support, health services, or early childhood education, RPL offers a streamlined path to certification recognized across Australia.' }}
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
                        <a href="#rpl-assessment"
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
                        <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3.5 backdrop-blur-xs transition hover:border-secondary-400/30 hover:bg-white/[0.06]">
                            <div class="flex items-center gap-2 text-secondary-400">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <span class="text-xs font-bold text-white">Formal Recognition</span>
                            </div>
                            <p class="mt-1.5 text-xs leading-relaxed text-brand-200">
                                Validate your hands-on experience with national credentials.
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3.5 backdrop-blur-xs transition hover:border-secondary-400/30 hover:bg-white/[0.06]">
                            <div class="flex items-center gap-2 text-secondary-400">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                <span class="text-xs font-bold text-white">Career Mobility</span>
                            </div>
                            <p class="mt-1.5 text-xs leading-relaxed text-brand-200">
                                Unlock senior roles, pay brackets, and promotions faster.
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3.5 backdrop-blur-xs transition hover:border-secondary-400/30 hover:bg-white/[0.06]">
                            <div class="flex items-center gap-2 text-secondary-400">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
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
    <section id="courses" x-data="{
        searchQuery: @js(request('search', '')),
        selectedLevel: '',
        courses: {{ Illuminate\Support\Js::from($courses) }},
    
        get levels() {
            return [...new Set(
                this.courses
                .map(course => course.level)
                .filter(Boolean)
            )];
        },
    
        get filteredCourses() {
            const query = this.searchQuery.trim().toLowerCase();
    
            return this.courses.filter(course => {
                const matchesLevel = !this.selectedLevel || course.level === this.selectedLevel;
    
                if (!matchesLevel) return false;
                if (!query) return true;
    
                const providerNames = (course.providers || []).map(p => p.name || '').join(' ');
                const rtoCodes = (course.providers || []).map(p => p.rto_code || '').join(' ');
                const searchableText = [
                    course.code,
                    course.level,
                    course.name,
                    course.short_description,
                    providerNames,
                    rtoCodes
                ].join(' ').toLowerCase();
    
                return searchableText.includes(query);
            });
        },
    
        resetFilters() {
            this.searchQuery = '';
            this.selectedLevel = '';
        }
    }" class="bg-slate-50 py-14 md:py-20">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Section Header --}}
            <div class="mx-auto mb-12 max-w-2xl text-center">
                <span
                    class="inline-flex items-center rounded-full bg-brand-100/90 px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.16em] text-brand-700">
                    Available Qualifications
                </span>

                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Choose Your <span class="text-brand-600">Qualification</span>
                </h2>

                <p class="mt-3.5 text-sm leading-7 text-slate-600 sm:text-base">
                    Explore qualifications available within the
                    <span class="font-semibold text-slate-900">{{ $industry['name'] }}</span>
                    industry and find the pathway that matches your skills and experience.
                </p>
            </div>

            {{-- Search & Filter Toolbar --}}
            <div class="mb-8 rounded-2xl border border-slate-200/90 bg-white p-4 shadow-xs sm:p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    {{-- Search Input (Left) --}}
                    <div class="w-full lg:w-6/12">
                        <label for="course-search" class="sr-only">Search courses</label>
                        <div class="relative flex items-center">
                            <span class="pointer-events-none absolute left-3.5 text-slate-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                                </svg>
                            </span>

                            <input id="course-search" type="text" name="search" x-model="searchQuery"
                                placeholder="Search by title, code, keyword, or provider..."
                                class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50/70 pl-11 pr-10 text-sm text-slate-800 placeholder:text-slate-400 transition-all duration-150 hover:border-slate-300 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/15 focus:outline-hidden">

                            <button type="button" x-show="searchQuery.length > 0" x-cloak @click="searchQuery = ''"
                                aria-label="Clear search"
                                class="absolute right-2.5 rounded-lg p-1 text-slate-400 transition-colors hover:bg-slate-100 hover:text-slate-700">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Level Filter & Count (Right) --}}
                    <div class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-end lg:w-5/12">
                        <div class="relative w-full sm:w-64">
                            <label for="course-level" class="sr-only">Filter by level</label>
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                            </span>

                            <select id="course-level" name="level" x-model="selectedLevel"
                                class="h-11 w-full cursor-pointer appearance-none rounded-xl border border-slate-200 bg-slate-50/70 pl-10 pr-10 text-sm font-medium text-slate-700 transition-all duration-150 hover:border-slate-300 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/15 focus:outline-hidden">
                                <option value="">All Levels</option>
                                <template x-for="level in levels" :key="level">
                                    <option :value="level" x-text="level"></option>
                                </template>
                            </select>
                        </div>

                        <button type="button" x-show="searchQuery || selectedLevel" x-cloak @click="resetFilters()"
                            class="inline-flex h-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900">
                            Reset
                        </button>
                    </div>

                </div>

                {{-- Live Result Summary --}}
                <div
                    class="mt-3.5 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500">
                    <span>
                        Showing <strong class="font-semibold text-slate-800" x-text="filteredCourses.length"></strong>
                        of <strong class="font-semibold text-slate-800" x-text="courses.length"></strong> qualifications
                    </span>
                    <span x-show="selectedLevel" x-cloak class="font-medium text-brand-700"
                        x-text="'Level: ' + selectedLevel"></span>
                </div>
            </div>

            {{-- Cards Grid --}}
            <div x-show="filteredCourses.length > 0" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <template x-for="course in filteredCourses" :key="course.slug">
                    <article
                        class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-brand-200 hover:shadow-lg">

                        {{-- Image Header --}}
                        <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                            <img :src="course.image" :alt="course.name"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-900/15 to-transparent">
                            </div>

                            <span
                                class="absolute left-3.5 top-3.5 inline-flex items-center rounded-full bg-brand-600 px-3 py-1 text-[11px] font-bold tracking-wide text-white shadow-xs"
                                x-text="course.level"></span>

                            <span
                                class="absolute bottom-3 left-3.5 inline-flex items-center rounded-md bg-slate-950/75 px-2.5 py-1 font-mono text-[11px] font-semibold text-slate-100 backdrop-blur-xs"
                                x-text="'CODE: ' + course.code"></span>
                        </div>

                        {{-- Card Body --}}
                        <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
                            <div>
                                <h3
                                    class="text-lg font-bold leading-snug text-slate-900 transition-colors group-hover:text-brand-600">
                                    <span x-text="course.name"></span>
                                </h3>

                                <p class="mt-2.5 line-clamp-2 text-sm leading-relaxed text-slate-600"
                                    x-text="course.short_description"></p>

                                {{-- Provider Metadata --}}
                                <div
                                    class="mt-4 flex items-start gap-2.5 border-t border-slate-100 pt-4 text-xs text-slate-600">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span class="line-clamp-2 leading-relaxed">
                                        <strong
                                            class="font-semibold uppercase tracking-wide text-slate-800">Providers:</strong>
                                        <span x-text="(course.providers || []).map(p => p.name).join(', ')"></span>
                                    </span>
                                </div>
                            </div>

                            {{-- Card Footer --}}
                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                <div class="flex min-w-0 items-center gap-2 text-xs text-slate-600">
                                    <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="truncate">
                                        <strong class="font-semibold uppercase text-slate-800">RTO:</strong>
                                        <span
                                            x-text="(course.providers || []).map(p => p.rto_code).filter(Boolean).join(' & ')"></span>
                                    </span>
                                </div>

                                <a :href="'{{ route('course.show', ['slug' => '__SLUG__']) }}'.replace('__SLUG__', course.slug)"
                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-brand-600 px-3.5 py-2 text-sm font-bold text-white shadow-xs transition-all hover:bg-brand-700 focus:ring-4 focus:ring-brand-500/20 focus:outline-hidden">
                                    <span>View Details</span>
                                    <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>

                    </article>
                </template>
            </div>

            {{-- Empty State --}}
            <div x-show="filteredCourses.length === 0" x-cloak
                class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </div>
                <h3 class="mt-3.5 text-base font-bold text-slate-900">No matching qualifications</h3>
                <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                    Try clearing your search keyword or switching to another qualification level.
                </p>
                <button type="button" @click="resetFilters()"
                    class="mt-5 inline-flex items-center rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-brand-700">
                    Clear All Filters
                </button>
            </div>

        </div>
    </section>
      {{--  Reviews --}}
    @include('frontend.pages.common-section.reviews')
    {{--  FINAL CTA --}}
    @include('frontend.pages.common-section.cta')
    @include('frontend.pages.common-section.patner')
@endsection
