    @php
        $industries = json_decode(file_get_contents(resource_path('data/industries.json')), true);
        $qualifications = json_decode(file_get_contents(resource_path('data/qualifications.json')), true);

    @endphp
    <header class="fixed top-0 left-0 w-full z-50 border-0  bg-white backdrop-blur-md shadow-sm dark:bg-neutral-900/95">

        <div class="bg-brand-100">
            <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 flex items-center justify-between h-10 text-xs">
                <div class="flex items-center gap-2">
                    <span class="text-brand-500 text-xs font-medium hidden sm:inline">Nationally Recognised Australian
                        Qualifications accredited by AQF</span>
                       <span class="text-brand-500 text-xs font-bold inline sm:hidden">RTO : 8524</span> 
                </div>
                <div class="flex items-center gap-4 text-brand-500 font-bold">
                    <a href="{{ route('how-we-works') }}">How IT Work</a> |
                    <a href="#">Contact With Expert</a>
                    {{-- <span class=" items-center gap-1  font-semibold hidden sm:flex">
                        <iconify-icon icon="lucide:badge-check" class="text-base text-green-600"></iconify-icon>
                        Nationally Recognised</span> --}}
                    {{-- @include('frontend.layouts.language-selector') --}}
                </div>
            </div>
        </div>

        <nav class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">

            <div class="flex justify-between items-center h-18 md:h-20">
                <!-- Mobile Menu Button -->
                <button id="menuBtn" type="button" aria-label="Toggle navigation menu" aria-controls="mobileMenu"
                    aria-expanded="false"
                    class="flex h-10 w-10 border border-brand-500 items-center justify-center rounded-lg text-slate-700 transition hover:bg-slate-100 lg:hidden">

                    <svg id="menuOpenIcon" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16">
                        </path>
                    </svg>

                    <svg id="menuCloseIcon" class="hidden h-6 w-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
                <!-- Logo -->
                <div class=" p-1.5">
                    <a href="/" class="flex items-center gap-2 font-semibold">
                        <img src="{{ asset('logo.png') }}" alt="Career Skills Institute Australia"
                            class="w-40 h-auto lg:w-auto">
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center gap-4 md:gap-6 lg:gap-8 text-[13px] font-bold uppercase">
                    {{-- about --}}
                    <a href="{{ route('about') }}"
                        class="relative transition-all duration-300
                            {{ request()->routeIs('about') ? 'text-brand-600 after:w-full' : 'text-neutral-600 hover:text-brand-600 after:w-0 hover:after:w-full' }}
                            after:absolute after:left-0 after:-bottom-1.5
                            after:h-0.5 after:bg-brand-600 after:transition-all after:duration-300">
                        About Us
                    </a>

                    {{-- Industry --}}
                    <a href="#" id="dropdownHoverButton" data-dropdown-toggle="industryDropdownHover"
                        data-dropdown-trigger="hover"
                        class="flex items-center relative transition-all duration-300
                        {{ request()->routeIs('courses.*') ? 'text-brand-600 after:w-full' : 'text-neutral-600 hover:text-brand-600 after:w-0 hover:after:w-full' }}
                        after:absolute after:left-0 after:-bottom-1.5
                        after:h-0.5 after:bg-brand-600 after:transition-all after:duration-300"
                        type="button">

                        RPL Industry

                        <svg class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">

                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 9-7 7-7-7" />

                        </svg>
                    </a>


                    {{-- Industry Dropdown --}}
                    <div id="industryDropdownHover"
                        class="z-10 hidden top-full left-0 w-full bg-white shadow-xl capitalize ">

                        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-5 md:py-6 text-[#1C2826] font-sans antialiased">
                            <div class="grid grid-cols-12 gap-8">
                               <div class="col-span-4">
                                @include('frontend.layouts.trust-rating')
                               </div>

                                <div
                                    class="col-span-8 grid gap-x-6 lg:gap-x-8 grid-cols-1 md:grid-cols-2 border-t border-brand-300 pt-4">

                                    @foreach ($industries as $industry)
                                        <a href="{{ route('industries.index', ['slug' => $industry['slug']]) }}"
                                            class="group/item relative flex items-start gap-3.5 p-3 rounded-xl border border-transparent bg-slate-50/50 hover:bg-brand-50/40 hover:border-brand-200/60 transition-all duration-200">

                                            <!-- industry Icon -->
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white shadow-sm border border-slate-200/60 text-brand-600 group-hover/item:bg-brand-600 group-hover/item:text-white group-hover/item:border-brand-600 transition-colors duration-200">
                                                <iconify-icon icon="lucide:{{ $industry['icon'] }}"
                                                    class="text-xl"></iconify-icon>
                                            </div>

                                            <!-- industry Content -->
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between">
                                                    <h4
                                                        class="text-sm font-bold text-slate-900 group-hover/item:text-brand-600 transition-colors duration-200 truncate">
                                                        {{ $industry['name'] }}
                                                    </h4>
                                                    <iconify-icon icon="lucide:arrow-up-right"
                                                        class="text-slate-400 group-hover/item:text-brand-600 text-sm shrink-0 transition-transform duration-200 group-hover/item:translate-x-0.5 group-hover/item:-translate-y-0.5"></iconify-icon>
                                                </div>
                                                <p class="text-xs text-slate-500 mt-1 line-clamp-1 leading-relaxed">
                                                    {{ $industry['short_description'] }}
                                                </p>
                                            </div>
                                        </a>
                                    @endforeach

                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- Courses --}}
                    <a href="#" id="dropdownHoverButton" data-dropdown-toggle="courseDropdownHover"
                        data-dropdown-trigger="hover"
                        class="flex items-center relative  transition-all duration-300
                        {{ request()->routeIs('courses.*') ? 'text-brand-600  after:w-full' : 'text-neutral-600 hover:text-brand-600 after:w-0 hover:after:w-full' }}
                        after:absolute after:left-0 after:-bottom-1.5
                        after:h-0.5 after:bg-brand-600 after:transition-all after:duration-300"
                        type="button">

                        Qualifications

                        <svg class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">

                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m19 9-7 7-7-7" />

                        </svg>
                    </a>


                    {{-- Courses Dropdown --}}
                    <div id="courseDropdownHover"
                        class="z-10 hidden top-full left-0 w-full bg-white shadow-xl capitalize ">

                        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-5 md:py-6 text-[#1C2826] font-sans antialiased">
                            <div class="grid grid-cols-12 gap-8">
                                <div class="col-span-4">
                                @include('frontend.layouts.trust-rating')
                               </div>

                                <div
                                    class="col-span-8 grid grid-cols-1 gap-x-6 gap-y-1 border-t border-brand-200 pt-4 md:grid-cols-2 lg:gap-x-8">

                                    @foreach (array_slice($qualifications, 0, 10) as $qualification)
                                        <a href="{{ route('course.show', ['slug' => $qualification['slug']]) }}"
                                            class="group/item flex items-start gap-3.5 rounded-xl border border-transparent bg-slate-50/50 p-3 transition-all duration-200 hover:border-brand-200/60 hover:bg-brand-50/50">

                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <h4
                                                        class="truncate text-sm font-bold text-slate-900 transition-colors duration-200 group-hover/item:text-brand-600">
                                                        {{ $qualification['name'] }}
                                                    </h4>

                                                    <iconify-icon icon="lucide:arrow-up-right"
                                                        class="shrink-0 text-sm text-slate-400 transition-all duration-200 group-hover/item:-translate-y-0.5 group-hover/item:translate-x-0.5 group-hover/item:text-brand-600">
                                                    </iconify-icon>
                                                </div>

                                                <p class="mt-1 line-clamp-1 text-xs leading-relaxed text-slate-500">
                                                    {{ $qualification['short_description'] }}
                                                </p>
                                            </div>
                                        </a>
                                    @endforeach

                                    {{-- View All Qualifications Footer --}}
                                    <div
                                        class="col-span-1 mt-4 flex flex-col gap-4 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-between md:col-span-2">

                                        <div class="flex items-start gap-3">
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                                <iconify-icon icon="lucide:graduation-cap"
                                                    class="text-xl"></iconify-icon>
                                            </div>

                                            <div>
                                                <p class="text-sm font-bold text-slate-900">
                                                    Explore all qualifications
                                                </p>
                                                <p class="mt-0.5 text-xs leading-relaxed text-slate-500">
                                                    Discover more courses and find the right qualification for your
                                                    career.
                                                </p>
                                            </div>
                                        </div>

                                        <a href="{{route('qualifications')}}"
                                            class="group inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-brand-600/20 transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-700 hover:shadow-md">

                                            View All Qualifications

                                            <iconify-icon icon="lucide:arrow-right"
                                                class="text-base transition-transform duration-300 group-hover:translate-x-1">
                                            </iconify-icon>
                                        </a>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                    <a href="{{route('patners')}}"
                        class="relative transition-all duration-300
                        {{ request()->routeIs('patners') ? 'text-brand-600 after:w-full' : 'text-neutral-600 hover:text-brand-600 after:w-0 hover:after:w-full' }}
                        after:absolute after:left-0 after:-bottom-1.5
                        after:h-0.5 after:bg-brand-600 after:transition-all after:duration-300">
                        Our Partners
                    </a>

                    {{-- contact --}}
                    <a href="{{ route('contact') }}"
                        class="relative  transition-all duration-300
                            {{ request()->routeIs('contact') ? 'text-brand-600 after:w-full' : 'text-neutral-600 hover:text-brand-600 after:w-0 hover:after:w-full' }}
                            after:absolute after:left-0 after:-bottom-1.5
                            after:h-0.5 after:bg-brand-600 after:transition-all after:duration-300">
                        Contact Us
                    </a>


                </div>

                <div class="hidden lg:flex items-center gap-4 lg:gap-6">
                    <!-- Right Side -->
                    <a href="{{ route('eligibility.show') }}"
                        class="hidden lg:flex text-sm uppercase bg-brand-600 text-white px-4 py-2 lg:px-6 lg:py-2.5 rounded-lg font-medium hover:bg-brand-600 transition">
                        Check Your Eligibility
                    </a>
                </div>
            </div>

        </nav>

        <!-- Mobile Menu -->
       
        <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 bg-white shadow-xl">

            <div class="max-h-[calc(100vh-7rem)] overflow-y-auto px-4 py-5 sm:px-6">

                <div class="flex flex-col gap-2 text-sm font-bold" x-data="{ industryOpen: false, qualificationOpen: false }">

                    {{-- About Us --}}
                    <a href="{{ route('about') }}"
                        class="flex items-center justify-between rounded-xl px-4 py-1.5 text-slate-700 transition hover:bg-brand-50 hover:text-brand-600">
                        About Us
                        <iconify-icon icon="lucide:arrow-up-right" class="text-base text-slate-400"></iconify-icon>
                    </a>
                     <a href="{{ route('patners') }}"
                        class="flex items-center justify-between rounded-xl px-4 py-1.5 text-slate-700 transition hover:bg-brand-50 hover:text-brand-600">

                        Our Partners

                        <iconify-icon icon="lucide:arrow-up-right" class="text-base text-slate-400"></iconify-icon>
                    </a>
                     {{-- Contact Us --}}
                    <a href="{{ route('contact') }}"
                        class="mb-3 flex items-center justify-between rounded-xl px-4 py-1.5 text-slate-700 transition hover:bg-brand-50 hover:text-brand-600">

                        Contact Us

                        <iconify-icon icon="lucide:arrow-up-right" class="text-base text-slate-400"></iconify-icon>
                    </a>

                    {{-- Industry Accordion --}}
                    <div class="overflow-hidden rounded-xl border border-slate-200">

                        <button type="button" @click="industryOpen = !industryOpen; qualificationOpen = false"
                            class="flex w-full items-center justify-between bg-slate-50 px-4 py-3.5 text-left font-semibold text-slate-800 transition hover:bg-brand-50">

                            <span class="flex items-center gap-3">
                                <iconify-icon icon="lucide:building-2" class="text-lg text-brand-600"></iconify-icon>
                                RPL Industry

                                <span class="rounded-full bg-brand-100 px-2 py-0.5 text-xs text-brand-700">
                                    {{ count($industries) }}
                                </span>
                            </span>

                            <iconify-icon icon="lucide:chevron-down"
                                class="text-lg text-slate-500 transition-transform duration-300"
                                ::class="{ 'rotate-180': industryOpen }">
                            </iconify-icon>
                        </button>

                        <div x-show="industryOpen" x-collapse class="border-t border-slate-200 bg-white">

                            <div class="space-y-1 p-2">

                                @foreach ($industries as $industry)
                                    <a href="{{ route('industries.index', ['slug' => $industry['slug']]) }}"
                                        class="group flex items-start gap-3 p-3 transition hover:bg-brand-50 border-b border-neutral-200 last:border-0">

                                        {{-- <div
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">

                                            <iconify-icon icon="lucide:{{ $industry['icon'] }}"
                                                class="text-xl"></iconify-icon>
                                        </div> --}}

                                        <div class="min-w-0 flex-1">
                                            <p
                                                class="truncate text-sm font-semibold text-slate-800 group-hover:text-brand-600">
                                                {{ $industry['name'] }}
                                            </p>

                                            <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">
                                                {{ $industry['short_description'] }}
                                            </p>
                                        </div>

                                        <iconify-icon icon="lucide:arrow-up-right"
                                            class="shrink-0 text-slate-400 transition group-hover:text-brand-600">
                                        </iconify-icon>

                                    </a>
                                @endforeach

                            </div>
                        </div>
                    </div>

                    {{-- Qualifications Accordion --}}
                    <div class="overflow-hidden rounded-xl border border-slate-200">

                        <button type="button" @click="qualificationOpen = !qualificationOpen; industryOpen = false"
                            class="flex w-full items-center justify-between bg-slate-50 px-4 py-3.5 text-left font-semibold text-slate-800 transition hover:bg-brand-50">

                            <span class="flex items-center gap-3">
                                <iconify-icon icon="lucide:graduation-cap"
                                    class="text-lg text-brand-600"></iconify-icon>

                                RPL Qualifications

                                <span class="rounded-full bg-brand-100 px-2 py-0.5 text-xs text-brand-700">
                                    {{ count($qualifications) }}
                                </span>
                            </span>

                            <iconify-icon icon="lucide:chevron-down"
                                class="text-lg text-slate-500 transition-transform duration-300"
                                ::class="{ 'rotate-180': qualificationOpen }">
                            </iconify-icon>
                        </button>

                        <div x-show="qualificationOpen" x-collapse class="border-t border-slate-200 bg-white">

                            <div class="space-y-1 p-2">

                                @foreach (array_slice($qualifications, 0, 12) as $qualification)
                                    <a href="{{ route('course.show', ['slug' => $qualification['slug']]) }}"
                                        class="group flex items-start gap-3 p-3 transition hover:bg-brand-50 border-b border-neutral-200 last:border-0">                                     

                                        <div class="min-w-0 flex-1">

                                            <div class="flex items-center justify-between gap-2">
                                                <h4
                                                    class="truncate text-sm font-semibold text-slate-800 group-hover:text-brand-600">
                                                    {{ $qualification['name'] }}
                                                </h4>

                                                <iconify-icon icon="lucide:arrow-up-right"
                                                    class="shrink-0 text-sm text-slate-400 group-hover:text-brand-600">
                                                </iconify-icon>
                                            </div>

                                            <p class="mt-1 text-xs font-medium text-brand-600">
                                                {{ $qualification['code'] }}
                                                <span class="mx-1 text-slate-300">|</span>
                                                {{ $qualification['level'] }}
                                            </p>

                                        </div>
                                    </a>
                                @endforeach

                            </div>

                            {{-- View All Qualifications --}}
                            <div class="border-t border-slate-200 bg-slate-50 p-3">

                                <a href="{{route('qualifications')}}"
                                    class="group flex w-full items-center justify-center gap-2 rounded-xl border border-brand-600 bg-brand-50 px-5 py-3 text-sm font-semibold text-brand-600 shadow-sm transition hover:bg-brand-600 hover:text-white">

                                    View All Qualifications

                                    <iconify-icon icon="lucide:arrow-right"
                                        class="text-base transition-transform group-hover:translate-x-1">
                                    </iconify-icon>
                                </a>

                            </div>
                        </div>
                    </div>

                   

                    {{-- Eligibility CTA --}}
                    <div class="pt-3">
                        <a href="{{ route('eligibility.show') }}"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3.5 text-xs font-bold uppercase tracking-wide text-white shadow-md shadow-brand-600/20 transition hover:bg-brand-700">

                            Check Your Eligibility

                            <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon>
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </header>
<script>
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    const openIcon = document.getElementById('menuOpenIcon');
    const closeIcon = document.getElementById('menuCloseIcon');

    menuBtn.addEventListener('click', () => {
        const isOpening = mobileMenu.classList.contains('hidden');

        mobileMenu.classList.toggle('hidden');

        openIcon.classList.toggle('hidden', isOpening);
        closeIcon.classList.toggle('hidden', !isOpening);

        menuBtn.setAttribute('aria-expanded', isOpening);
    });
</script>
