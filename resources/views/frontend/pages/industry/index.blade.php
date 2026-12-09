@extends('frontend.layouts.app')

@section('title', $industry['name'])

@section('content')
    {{-- Hero Section --}}
    <section class="relative isolate overflow-hidden bg-brand-950 text-white">

        {{-- Background Image --}}
        <div class="absolute inset-0 -z-20">
            <img src="{{ $industry['image'] }}" alt="{{ $industry['name'] }}" class="h-full w-full object-cover">
        </div>

        {{-- Brand Overlay --}}
        <div
            class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(2,17,38,0.88)_0%,rgba(4,25,59,0.65)_45%,rgba(13,82,181,0.35)_100%)]">
        </div>

        {{-- Bottom Fade --}}
        <div class="absolute inset-x-0 bottom-0 -z-10 h-32  bg-gradient-to-t from-brand-950/50 to-transparent">
        </div>


        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">

            {{-- Breadcrumb --}}
            <nav class="mb-6 flex items-center gap-2 text-xs font-semibold text-brand-200">

                <a href="{{ url('/') }}" class="transition hover:text-white">
                    Home
                </a>

                <span class="text-brand-400">/</span>

                <a href="{{ url('/industries') }}" class="transition hover:text-white">
                    Industries
                </a>

                <span class="text-brand-400">/</span>

                <span class="text-secondary-400">
                    {{ $industry['short_name'] }}
                </span>

            </nav>


            {{-- Hero Content --}}
            <div class="max-w-3xl">

                {{-- Badge --}}
                <span
                    class="inline-block rounded-full bg-brand-500/20   px-3 py-1 text-xs font-bold uppercase tracking-wider text-secondary-400 ring-1 ring-inset ring-brand-400/30">
                    Industry Qualifications Pathways
                </span>


                {{-- Heading --}}
                <h1 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight  sm:text-3xl lg:text-4xl">
                    {{ $industry['name'] }}
                </h1>


                {{-- Description --}}
                <p class="mt-4 max-w-2xl text-base leading-relaxed text-brand-100">
                    {{ $industry['description'] }}
                </p>

            </div>

        </div>

    </section>




    {{-- COURSE SECTION --}}
    <section id="courses" x-data="{
        activeFilter: 'All',
    
        courses: {{ Illuminate\Support\Js::from($courses) }},
    
        get filteredCourses() {
            if (this.activeFilter === 'All') {
                return this.courses;
            }
    
            return this.courses.filter(
                course => course.level === this.activeFilter
            );
        }
    }" class="bg-slate-50 py-12 md:py-16 lg:py-20">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Section header --}}
            <div class="mb-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">

                <div class="max-w-2xl mx-auto text-center">

                    <span
                        class="inline-flex rounded-full bg-brand-100 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.18em] text-brand-700">
                        Available Qualifications
                    </span>

                    <h2 class="mt-4 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">
                        Choose Your
                        <span class="text-brand-600">
                            Qualification
                        </span>
                    </h2>

                    <p class="mt-4 text-sm leading-7 text-slate-600">
                        Explore qualifications available within the
                        <span class="font-bold text-black"> {{ $industry['name'] }}</span>
                        industry and find the pathway that best matches your skills and experience.
                    </p>

                </div>

            </div>

            <div class="mb-8">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                    {{-- Search Input (Left) --}}
                    <div class="w-full md:w-5/12 lg:w-5/12">
                        <div class="relative flex items-center">
                            {{-- Search Icon --}}
                            <span class="pointer-events-none absolute left-3.5 text-gray-400 dark:text-gray-500">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                                </svg>
                            </span>

                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search courses by title, keyword, or topic..."
                                class="h-11 w-full rounded-xl border border-gray-200 bg-gray-50/50 pl-11 pr-10 text-sm text-gray-800 transition-all duration-200 placeholder:text-gray-400 hover:border-gray-300 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:hover:border-gray-600 dark:focus:border-brand-500 dark:focus:bg-gray-900">

                            {{-- Optional Clear Search Button --}}
                            @if (request('search'))
                                <a href="{{ url()->current() }}" title="Clear search"
                                    class="absolute right-3 rounded-md p-1 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Level Select Dropdown (Right) --}}
                    <div class="w-full md:w-3/12 lg:w-3/12">
                        <div class="relative flex items-center">
                            {{-- Leading Filter Icon --}}
                            <span class="pointer-events-none absolute left-3.5 text-gray-400 dark:text-gray-500">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                            </span>

                            <select name="level" x-model="selectedLevel"
                                class="h-11 w-full cursor-pointer appearance-none rounded-xl border border-gray-200 bg-gray-50/50 pl-10 pr-10 text-sm font-medium text-gray-700 transition-all duration-200 hover:border-gray-300 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:hover:border-gray-600 dark:focus:border-brand-500">
                                <option value="">All Levels</option>
                                <template x-for="level in levels" :key="level">
                                    <option :value="level" x-text="level"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Cards Grid --}}
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">

                <template x-for="course in filteredCourses" :key="course.slug">
                    <article
                        class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

                        {{-- Image Header --}}
                        <div class="relative aspect-video w-full overflow-hidden bg-brand-50">
                            <img :src="course.image" :alt="course.name"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">

                            <div class="absolute inset-0 bg-gradient-to-t from-brand-950/70 via-transparent to-transparent">
                            </div>

                            <span
                                class="absolute left-4 top-4 rounded-full bg-brand-600 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-white shadow-sm"
                                x-text="course.level"></span>

                            <div
                                class="absolute bottom-3 left-4 right-4 flex items-center gap-2 text-sm font-semibold text-brand-100">
                                <span class="rounded bg-brand-950/80 px-2 py-0.5 text-brand-300 backdrop-blur-sm"
                                    x-text="'CODE : ' + course.code"></span>
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div>
                                <h3
                                    class="text-base md:text-lg font-bold leading-snug text-slate-900 group-hover:text-brand-600 transition-colors">
                                    <span x-text="course.level"></span>
                                    <span x-text="course.name"></span>
                                </h3>

                                <!-- FIXED: Changed course.description to course.short_description -->
                                <p class="mt-3 text-sm leading-relaxed text-slate-600 line-clamp-2"
                                    x-text="course.short_description"></p>

                                {{-- Provider & Assessment details --}}
                                <div class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-sm text-slate-500">
                                    <div class="flex items-start gap-2">
                                        <svg class="h-4 w-4 shrink-0 text-brand-500 mt-0.5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <!-- FIXED: Mapped providers array to display names correctly -->
                                        <span class="line-clamp-1"><strong
                                                class="font-semibold text-slate-700 uppercase">Providers : </strong> <span
                                                x-text="course.providers.map(p => p.name).join(', ')"></span></span>
                                    </div>
                                </div>
                            </div>

                            {{-- Card Footer CTA --}}
                            <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
                                <div class="flex items-center gap-2">
                                    <svg class="h-4 w-4 shrink-0 text-emerald-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <!-- FIXED: Mapped rto_codes from the providers array -->
                                    <span class="text-sm"><strong class="font-semibold text-slate-700 uppercase">RTO CODE
                                            :</strong>
                                        <span x-text="course.providers.map(p => p.rto_code).join(' & ')"></span></span>
                                </div>

                                <a :href="'{{ route('course.show', ['slug' => '__SLUG__']) }}'.replace('__SLUG__', course.slug)"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2 text-sm font-bold text-white shadow-sm transition-all hover:bg-brand-700 hover:shadow">
                                    Read More
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div x-show="filteredCourses.length === 0" x-cloak class="mt-8 rounded-2xl  p-12 text-center">
                <h3 class="text-base font-bold text-slate-800">No qualifications found</h3>
                <p class="mt-1 text-xs text-slate-500">There are currently no active courses listed under this level.</p>
            </div>

        </div>

    </section>
@endsection
