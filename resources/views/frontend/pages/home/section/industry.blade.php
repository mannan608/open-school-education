<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('industryExplorer', (industries = []) => ({
            industries: Array.isArray(industries) ? industries : [],
            selectedSlug: Array.isArray(industries) && industries.length ? industries[0].slug : null,
            search: '',

            get filteredIndustries() {
                const query = this.search.trim().toLowerCase();

                if (!query) return this.industries;

                return this.industries.filter((item) => [
                    item.name,
                    item.short_name,
                    item.short_description,
                    item.overview,
                    item.description,
                    item.highlights,
                ].some((field) => String(field ?? '').toLowerCase().includes(query)));
            },

            get selectedIndustry() {
                return this.industries.find((item) => item.slug === this.selectedSlug)
                    ?? this.filteredIndustries[0]
                    ?? null;
            },

            get selectedIndex() {
                if (!this.selectedIndustry) return 1;
                const idx = this.industries.findIndex((item) => item.slug === this.selectedIndustry.slug);
                return idx >= 0 ? idx + 1 : 1;
            },

            selectIndustry(industry) {
                if (industry?.slug) this.selectedSlug = industry.slug;
            },

            clearSearch() {
                this.search = '';
            },
        }));
    });
</script>

<section id="directory" x-data="industryExplorer(@js($industries ?? []))"
    class="relative overflow-hidden border-b border-brand-100/80 bg-gradient-to-b from-brand-25 via-white to-slate-50/70 py-16 sm:py-24 lg:py-28">

    <!-- Subtle Brand Ambient Glow -->
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-32 right-0 h-[28rem] w-[28rem] rounded-full bg-brand-500/[0.04] blur-3xl"></div>
        <div class="absolute bottom-0 -left-32 h-[26rem] w-[26rem] rounded-full bg-secondary-500/[0.045] blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">

        {{-- Section Heading --}}
        <div class="flex flex-col justify-between gap-6 pb-8 sm:pb-12 lg:flex-row lg:items-end">
            <div class="max-w-2xl space-y-3.5">
                <div class="inline-flex items-center gap-2 rounded-full border border-brand-200/80 bg-brand-50/90 px-3.5 py-1.5 shadow-2xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-secondary-500"></span>
                    <span class="text-[11px] font-bold tracking-[0.16em] text-brand-700 uppercase">
                        National Industry Index
                    </span>
                </div>

                <h2 class="font-display text-2xl font-extrabold tracking-tight text-brand-950 sm:text-3xl lg:text-4xl lg:leading-[1.15]">
                    Explore RPL Across Diverse Industries.
                </h2>

                <p class="max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                    Discover industry-specific qualifications and find out how your existing
                    skills and professional experience may contribute towards a nationally
                    recognised qualification.
                </p>
            </div>

            <div class="hidden items-center gap-2.5 rounded-xl border border-brand-100 bg-white/80 px-4 py-2.5 text-xs font-medium text-slate-600 shadow-2xs backdrop-blur-xs lg:flex">
                <iconify-icon icon="lucide:shield-check" class="text-base text-secondary-600"></iconify-icon>
                <span>Mapped to Australian Qualifications Framework (AQF)</span>
            </div>
        </div>


        {{-- =========================================================
            MOBILE / TABLET INDUSTRY DIRECTORY
            Visible below 1024px
        ========================================================== --}}
        <div class="w-full lg:hidden">
            <div class="overflow-hidden ">

                {{-- Search --}}
                <div class="border-b border-slate-200/80 bg-brand-25/50 py-4 sm:py-5">
                    <div class="relative">
                        <iconify-icon icon="lucide:search"
                            class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-lg text-slate-400"></iconify-icon>

                        <input type="search" x-model="search" placeholder="Search industries or sectors..."
                            aria-label="Search industries"
                            class="w-full rounded-xl border border-slate-200/90 bg-white py-3 pr-10 pl-10 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">

                        <button type="button" x-show="search.length > 0" @click="clearSearch()" aria-label="Clear search"
                            class="absolute top-1/2 right-3 -translate-y-1/2 rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                            <iconify-icon icon="lucide:x" class="text-base"></iconify-icon>
                        </button>
                    </div>
                </div>

                {{-- List Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 py-3.5">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-brand-950 uppercase">
                            Explore Industries
                        </p>
                        <p class="mt-0.5 text-[11px] text-slate-500">
                            Tap an industry to view its RPL pathways.
                        </p>
                    </div>

                    <span
                        class="rounded-full border border-brand-200/80 bg-brand-50 px-3 py-1 font-mono text-xs font-bold text-brand-700 tabular-nums"
                        x-text="filteredIndustries.length + ' / ' + industries.length"></span>
                </div>

                {{-- Mobile Industry Items --}}
                <div class="divide-y divide-slate-200">
                    <template x-for="industry in filteredIndustries" :key="industry.id">
                        <a :href="'{{ url('/industries') }}/' + encodeURIComponent(industry.slug)"
                            class="group -mx-4 flex min-w-0 items-center justify-between gap-3 px-4 py-4 transition-colors duration-200 hover:bg-brand-25/70 active:bg-brand-50 sm:-mx-5 sm:px-5">

                            <div class="flex min-w-0 items-center gap-3.5">
                                {{-- Icon --}}
                                <div
                                    class="flex h-10 w-10 md:h-11 md:w-11 shrink-0 items-center justify-center rounded-xl border border-brand-100 bg-brand-50/80 text-brand-600 transition-colors group-hover:border-brand-200 group-hover:bg-brand-600 group-hover:text-white">
                                    <iconify-icon :icon="'lucide:' + (industry.icon || 'layers')"
                                        class="text-xl"></iconify-icon>
                                </div>

                                {{-- Industry Information --}}
                                <div class="min-w-0">
                                    <p class="font-display truncate text-sm font-bold leading-snug text-brand-950 group-hover:text-brand-600"
                                        x-text="industry.name"></p>

                                    <p class="line-clamp-1 text-xs leading-relaxed text-slate-500"
                                        x-text="industry.short_description"></p>
                                </div>
                            </div>

                            {{-- Arrow --}}
                            <div
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 transition-all duration-200 group-hover:border-brand-600 group-hover:bg-brand-600 group-hover:text-white">
                                <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
                            </div>
                        </a>
                    </template>

                    {{-- Empty State --}}
                    <div x-show="filteredIndustries.length === 0" x-cloak class="px-4 py-12 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-500">
                            <iconify-icon icon="lucide:search-x" class="text-2xl"></iconify-icon>
                        </div>

                        <p class="mt-3 text-sm font-bold text-brand-950">
                            No industries found
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            Try another industry name or keyword.
                        </p>

                        <button type="button" @click="clearSearch()"
                            class="mt-4 inline-flex items-center gap-1.5 rounded-lg border border-brand-200 bg-brand-50 px-3.5 py-1.5 text-xs font-bold text-brand-700 transition hover:bg-brand-100">
                            Reset search
                        </button>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-center border-t border-slate-100 bg-brand-25/40 py-3.5">
                    <p class="text-[11px] font-medium text-slate-500">
                        Select any sector above to view eligible qualifications.
                    </p>
                </div>

            </div>
        </div>


        {{-- =========================================================
            DESKTOP MASTER-DETAIL LAYOUT
            Visible at 1024px and above
        ========================================================== --}}
        <div class="hidden items-start gap-7 lg:grid lg:grid-cols-12 lg:gap-8">

            {{-- LEFT: INDUSTRY LIST --}}
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-[0_20px_50px_-15px_rgba(2,17,38,0.07)]">

                    {{-- Search --}}
                    <div class="border-b border-slate-200/80 bg-brand-25/50 p-4">
                        <div class="relative">
                            <iconify-icon icon="lucide:search"
                                class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-lg text-slate-400"></iconify-icon>

                            <input type="search" x-model="search" placeholder="Search industries or sectors..."
                                aria-label="Search industries"
                                class="w-full rounded-xl border border-slate-200/90 bg-white py-2.5 pr-10 pl-10 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10">

                            <button type="button" x-show="search.length > 0" @click="clearSearch()" aria-label="Clear search"
                                class="absolute top-1/2 right-3 -translate-y-1/2 rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                                <iconify-icon icon="lucide:x" class="text-sm"></iconify-icon>
                            </button>
                        </div>
                    </div>

                    {{-- Counter --}}
                    <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 px-5 py-2.5">
                        <span class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">
                            Available Industries
                        </span>

                        <span class="rounded-md bg-brand-50 px-2 py-0.5 font-mono text-xs font-bold text-brand-700 tabular-nums"
                            x-text="filteredIndustries.length + ' / ' + industries.length"></span>
                    </div>

                    {{-- Scrollable Industry Items --}}
                    <div class="industry-scroll max-h-[530px] divide-y divide-slate-100 overflow-y-auto scroll-smooth">

                        <template x-for="industry in filteredIndustries" :key="industry.id">
                            <button type="button" @click="selectIndustry(industry)"
                                class="group relative flex w-full cursor-pointer items-center justify-between gap-3.5 px-5 py-4 text-left transition-all duration-150"
                                :class="selectedIndustry?.slug === industry.slug ?
                                    'bg-brand-950 text-white' :
                                    'bg-white text-brand-950 hover:bg-brand-25/80'">

                                {{-- Active Left Accent Bar --}}
                                <span x-show="selectedIndustry?.slug === industry.slug"
                                    class="absolute inset-y-0 left-0 w-1 bg-secondary-500"></span>

                                <div class="flex min-w-0 items-center gap-3.5">
                                    {{-- Icon --}}
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-colors"
                                        :class="selectedIndustry?.slug === industry.slug ?
                                            'border border-white/15 bg-brand-800/80 text-secondary-400' :
                                            'border border-brand-100 bg-brand-50/70 text-brand-600 group-hover:border-brand-200 group-hover:bg-white'">
                                        <iconify-icon :icon="'lucide:' + (industry.icon || 'layers')"
                                            class="text-xl"></iconify-icon>
                                    </div>

                                    {{-- Industry Information --}}
                                    <div class="min-w-0">
                                        <p class="font-display truncate text-sm font-bold leading-snug"
                                            x-text="industry.name"></p>

                                        <p class="mt-0.5 line-clamp-1 text-xs"
                                            :class="selectedIndustry?.slug === industry.slug ?
                                                'text-brand-200' :
                                                'text-slate-500'"
                                            x-text="industry.short_description"></p>
                                    </div>
                                </div>

                                {{-- Indicator Arrow --}}
                                <iconify-icon icon="lucide:arrow-right"
                                    class="shrink-0 text-lg transition-all duration-200"
                                    :class="selectedIndustry?.slug === industry.slug ?
                                        'translate-x-0 text-secondary-400 opacity-100' :
                                        '-translate-x-1 text-slate-400 opacity-0 group-hover:translate-x-0 group-hover:text-brand-600 group-hover:opacity-100'"></iconify-icon>
                            </button>
                        </template>

                        {{-- Empty State --}}
                        <div x-show="filteredIndustries.length === 0" x-cloak class="px-5 py-12 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-500">
                                <iconify-icon icon="lucide:search-x" class="text-2xl"></iconify-icon>
                            </div>

                            <p class="mt-3 text-sm font-bold text-brand-950">
                                No industries found
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                Try another industry name or keyword.
                            </p>

                            <button type="button" @click="clearSearch()"
                                class="mt-4 inline-flex items-center gap-1.5 rounded-lg border border-brand-200 bg-brand-50 px-3.5 py-1.5 text-xs font-bold text-brand-700 transition hover:bg-brand-100">
                                Reset search
                            </button>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="flex items-center justify-between border-t border-slate-200/80 bg-brand-25/60 px-5 py-3">
                        <p class="text-[11px] font-medium text-slate-500">
                            Select an industry to preview RPL pathways.
                        </p>
                        <span class="text-[11px] font-semibold text-brand-600">AQF Aligned</span>
                    </div>

                </div>
            </div>


            {{-- RIGHT: INDUSTRY DETAIL --}}
            <div x-ref="detailCard" class="scroll-mt-24 lg:col-span-7">

                <div x-show="selectedIndustry" x-cloak class="lg:sticky lg:top-24">

                    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-[0_20px_50px_-15px_rgba(2,17,38,0.08)]">

                        {{-- Banner --}}
                        <div class="relative h-60 overflow-hidden bg-brand-950 sm:h-64">

                            <img :src="selectedIndustry?.banner || selectedIndustry?.image"
                                :alt="selectedIndustry?.name"
                                x-on:error="$el.style.display = 'none'"
                                x-on:load="$el.style.display = 'block'"
                                class="h-full w-full object-cover opacity-60 transition-all duration-500">

                            <!-- Deep Brand Navy Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/55 to-brand-900/20"></div>
                            <div class="absolute inset-0 bg-gradient-to-r from-brand-950/70 via-transparent to-transparent"></div>

                            <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                                <div class="flex items-center gap-2.5">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[10px] font-bold tracking-wider text-white uppercase backdrop-blur-md">
                                        <span class="h-1.5 w-1.5 rounded-full bg-secondary-400"></span>
                                        RPL Industry Sector
                                    </span>

                                    <span class="rounded-md border border-secondary-400/30 bg-secondary-500/15 px-2 py-0.5 font-mono text-xs font-bold text-secondary-300 backdrop-blur-xs"
                                        x-text="'#' + String(selectedIndex).padStart(2, '0')"></span>
                                </div>

                                <h3 class="font-display mt-3 text-2xl font-extrabold tracking-tight text-white sm:text-3xl"
                                    x-text="selectedIndustry?.name"></h3>
                            </div>
                        </div>


                        {{-- Detail Content --}}
                        <div class="p-6 sm:p-8">

                            {{-- Overview --}}
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>
                                    <p class="text-[11px] font-bold tracking-[0.14em] text-brand-600 uppercase">
                                        Industry Overview
                                    </p>
                                </div>

                                <h4 class="font-display mt-1.5 text-xl font-bold text-brand-950">
                                    Build Your Career Through Recognised Skills.
                                </h4>

                                <p class="mt-3 line-clamp-3 text-sm leading-7 text-slate-600"
                                    x-text="selectedIndustry?.overview"></p>
                            </div>


                            {{-- Highlights --}}
                            <div class="mt-6 rounded-xl border border-brand-200/80 bg-gradient-to-r from-brand-50/80 via-secondary-25/50 to-brand-25/40 p-5">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-6 w-6 items-center justify-center rounded-md bg-brand-600 text-white">
                                        <iconify-icon icon="lucide:badge-check" class="text-sm"></iconify-icon>
                                    </div>

                                    <p class="text-xs font-bold tracking-wide text-brand-950 uppercase">
                                        Industry Highlights &amp; Outcomes
                                    </p>
                                </div>

                                <p class="mt-2.5 line-clamp-2 text-sm leading-relaxed text-slate-700"
                                    x-text="selectedIndustry?.highlights"></p>
                            </div>


                            {{-- CTA --}}
                            <div class="mt-8 flex flex-col gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm font-bold text-brand-950">
                                        Have relevant industry experience?
                                    </p>

                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Find out whether your skills qualify for formal RPL certification.
                                    </p>
                                </div>

                                <a :href="selectedIndustry?.slug ? '{{ url('/industries') }}/' + encodeURIComponent(selectedIndustry.slug) : '{{ url('/industries') }}'"
                                    class="group/cta inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-600 px-5 py-3 text-xs font-bold text-white shadow-sm transition-all duration-200 hover:bg-brand-700 hover:shadow-md focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/25">
                                    <span>Explore Industry</span>

                                    <iconify-icon icon="lucide:arrow-right"
                                        class="text-base transition-transform duration-200 group-hover/cta:translate-x-0.5"></iconify-icon>
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>