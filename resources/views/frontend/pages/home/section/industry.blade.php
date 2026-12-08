
<section
    id="directory"
    x-data="industryExplorer(@js($industries ?? []))"
    class="border-b border-slate-200/80 bg-[#FAF8F5] py-16 sm:py-20 lg:py-28"
>
    <div class="">

        {{-- Section Heading --}}
        <div class="mx-auto max-w-7xl px-6 sm:px-8">
        <div class="flex flex-col justify-between gap-6 pb-7 sm:pb-8 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <p class="text-xs font-bold tracking-[0.16em] text-[#9F1239] uppercase">
                    National Industry Index
                </p>

                <h2 class="font-display mt-2.5 text-3xl font-extrabold tracking-tight text-[#0F172A] sm:text-4xl lg:leading-[1.15]">
                    Explore RPL Across Diverse Industries.
                </h2>

                <p class="mt-3.5 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                    Discover industry-specific qualifications and find out how your existing
                    skills and professional experience may contribute towards a nationally
                    recognised qualification.
                </p>
            </div>
        </div>
        </div>


        {{-- =========================================================
            MOBILE / TABLET INDUSTRY DIRECTORY
            Visible below 1024px
        ========================================================== --}}
        <div class="lg:hidden w-full">

            <div class="overflow-hidden bg-white px-6 sm:px-8">

                {{-- Search --}}
                <div class="border-b border-slate-200/80 py-4">
                    <div class="relative">
                        <iconify-icon
                            icon="lucide:search"
                            class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-lg text-slate-400"
                        ></iconify-icon>

                        <input
                            type="search"
                            x-model="search"
                            placeholder="Search industries..."
                            aria-label="Search industries"
                            class="w-full rounded-xl border border-slate-200 bg-[#FAF8F5] py-3 pl-10 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#9F1239] focus:bg-white focus:ring-4 focus:ring-[#9F1239]/10"
                        >
                    </div>
                </div>

                {{-- List Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/70 py-4">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-[#0F172A] uppercase">
                            Explore Industries
                        </p>
                        <p class="mt-0.5 text-[11px] text-slate-500">
                            Select an industry to view its RPL page.
                        </p>
                    </div>

                    <span
                        class="rounded-full bg-[#9F1239]/10 px-3 py-1 font-mono text-xs font-bold text-[#9F1239] tabular-nums"
                        x-text="filteredIndustries.length + ' / ' + industries.length"
                    ></span>
                </div>

                {{-- Mobile Industry Items --}}
                <div class="divide-y divide-slate-100">

                    <template x-for="(industry, index) in filteredIndustries" :key="industry.id">
                        <a
                            :href="industry.url || '#'"
                            class="group flex min-w-0 items-center justify-between gap-3 py-4 transition-colors duration-200 hover:bg-[#FAF8F5] active:bg-slate-100"
                        >

                            <div class="flex min-w-0 items-center gap-3.5">

                                {{-- Icon --}}
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FAF8F5] text-[#9F1239] transition-colors group-hover:bg-[#9F1239]/10">
                                    <iconify-icon
                                        :icon="'lucide:' + (industry.icon || 'layers')"
                                        class="text-xl"
                                    ></iconify-icon>
                                </div>

                                {{-- Industry Information --}}
                                <div class="min-w-0">
                                    <p
                                        class="font-display truncate text-sm font-bold leading-snug text-[#0F172A]"
                                        x-text="industry.name"
                                    ></p>

                                    <p
                                        class="mt-1 text-xs leading-relaxed text-slate-500 line-clamp-1"
                                        x-text="industry.short_description"
                                    ></p>
                                </div>
                            </div>

                            {{-- Always Visible Arrow --}}
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 transition-all duration-200 group-hover:border-[#9F1239] group-hover:bg-[#9F1239] group-hover:text-white">
                                <iconify-icon
                                    icon="lucide:arrow-right"
                                    class="text-lg"
                                ></iconify-icon>
                            </div>

                        </a>
                    </template>

                    {{-- Empty State --}}
                    <div
                        x-show="filteredIndustries.length === 0"
                        x-cloak
                        class="px-5 py-12 text-center"
                    >
                        <iconify-icon
                            icon="lucide:search-x"
                            class="text-3xl text-slate-300"
                        ></iconify-icon>

                        <p class="mt-3 text-sm font-semibold text-slate-700">
                            No industries found
                        </p>

                        <p class="mt-1 text-xs text-slate-500">
                            Try another industry name or keyword.
                        </p>
                    </div>

                </div>

                {{-- Footer --}}
                <div class=" py-5 flex justify-center items-center">
                    <p class="text-[11px] text-slate-500">
                        Browse our industry-specific RPL pathways.
                    </p>
                </div>

            </div>
        </div>


        {{-- =========================================================
            DESKTOP MASTER-DETAIL LAYOUT
            Visible at 1024px and above
        ========================================================== --}}
        <div class="mx-auto max-w-7xl px-6 sm:px-8">
        <div class="hidden items-start gap-7 lg:grid lg:grid-cols-12 lg:gap-8">

            {{-- LEFT: INDUSTRY LIST --}}
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm">

                    {{-- Search --}}
                    <div class="border-b border-slate-200/80 p-4">
                        <div class="relative">
                            <iconify-icon
                                icon="lucide:search"
                                class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-lg text-slate-400"
                            ></iconify-icon>

                            <input
                                type="search"
                                x-model="search"
                                placeholder="Search industries..."
                                aria-label="Search industries"
                                class="w-full rounded-xl border border-slate-200 bg-[#FAF8F5] py-2.5 pl-10 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#9F1239] focus:bg-white focus:ring-4 focus:ring-[#9F1239]/10"
                            >
                        </div>
                    </div>

                    {{-- Counter --}}
                    <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/70 px-5 py-2.5">
                        <span class="text-[11px] font-bold tracking-wider text-slate-500 uppercase">
                            Available Industries
                        </span>

                        <span
                            class="font-mono text-xs font-bold text-[#9F1239] tabular-nums"
                            x-text="filteredIndustries.length + ' / ' + industries.length"
                        ></span>
                    </div>

                    {{-- Scrollable Industry Items --}}
                    <div class="industry-scroll max-h-[530px] divide-y divide-slate-100 overflow-y-auto scroll-smooth">

                        <template x-for="industry in filteredIndustries" :key="industry.id">

                            <button
                                type="button"
                                @click="selectIndustry(industry)"
                                class="group flex w-full cursor-pointer items-center justify-between gap-3.5 px-5 py-4 text-left transition-colors duration-150"
                                :class="selectedSlug === industry.slug
                                    ? 'bg-[#0F172A] text-white'
                                    : 'bg-white text-[#0F172A] hover:bg-[#FAF8F5]'"
                            >

                                <div class="flex min-w-0 items-center gap-3.5">

                                    {{-- Icon --}}
                                    <div
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-colors"
                                        :class="selectedSlug === industry.slug
                                            ? 'bg-white/10 text-[#D4AD63]'
                                            : 'bg-[#FAF8F5] text-[#9F1239] group-hover:bg-white'"
                                    >
                                        <iconify-icon
                                            :icon="'lucide:' + (industry.icon || 'layers')"
                                            class="text-xl"
                                        ></iconify-icon>
                                    </div>

                                    {{-- Industry Information --}}
                                    <div class="min-w-0">
                                        <p
                                            class="font-display truncate text-sm font-bold leading-snug"
                                            x-text="industry.name"
                                        ></p>

                                        <p
                                            class="mt-0.5 line-clamp-1 text-xs"
                                            :class="selectedSlug === industry.slug
                                                ? 'text-slate-300'
                                                : 'text-slate-500'"
                                            x-text="industry.short_description"
                                        ></p>
                                    </div>

                                </div>

                                {{-- Always Visible Arrow --}}
                                <iconify-icon
                                    icon="lucide:arrow-right"
                                    class="shrink-0 hidden text-lg transition-all duration-200"
                                    :class="selectedSlug === industry.slug
                                        ? 'translate-x-0 text-[#D4AD63] block'
                                        : 'translate-x-0 text-slate-400 group-hover:translate-x-1 group-hover:text-[#9F1239]'"
                                ></iconify-icon>

                            </button>

                        </template>

                        {{-- Empty State --}}
                        <div
                            x-show="filteredIndustries.length === 0"
                            x-cloak
                            class="px-5 py-12 text-center"
                        >
                            <iconify-icon
                                icon="lucide:search-x"
                                class="text-3xl text-slate-300"
                            ></iconify-icon>

                            <p class="mt-3 text-sm font-semibold text-slate-700">
                                No industries found
                            </p>

                            <p class="mt-1 text-xs text-slate-500">
                                Try another industry name or keyword.
                            </p>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div class="border-t border-slate-200/80 bg-[#FAF8F5] px-5 py-3">
                        <p class="text-[11px] text-slate-500">
                            Select an industry to explore its RPL pathways.
                        </p>
                    </div>

                </div>
            </div>


            {{-- RIGHT: INDUSTRY DETAIL --}}
            <div
                x-ref="detailCard"
                class="scroll-mt-24 lg:col-span-7"
            >

                <div
                    x-show="selectedIndustry"
                    x-cloak
                    class="lg:sticky lg:top-24"
                >

                    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm">

                        {{-- Banner --}}
                        <div class="relative h-56 overflow-hidden bg-[#0F172A] sm:h-64">

                            <img
                                :src="selectedIndustry?.banner || selectedIndustry?.image"
                                :alt="selectedIndustry?.name"
                                x-on:error="$el.style.display = 'none'"
                                x-on:load="$el.style.display = 'block'"
                                class="h-full w-full object-cover opacity-65 transition-all duration-500"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0F172A]/45 to-transparent"></div>

                            <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">

                                <div class="flex items-center gap-2">
                                    <span class="rounded border border-white/25 bg-white/10 px-2.5 py-0.5 text-[10px] font-semibold tracking-wider text-white uppercase backdrop-blur-xs">
                                        RPL Industry
                                    </span>

                                    <span
                                        class="font-mono text-xs font-semibold text-[#D4AD63]"
                                        x-text="'#' + String(selectedIndustry?.id ?? 1).padStart(2, '0')"
                                    ></span>
                                </div>

                                <h3
                                    class="font-display mt-2.5 text-2xl font-extrabold text-white sm:text-3xl"
                                    x-text="selectedIndustry?.name"
                                ></h3>

                            </div>
                        </div>


                        {{-- Detail Content --}}
                        <div class="px-4 py-5 sm:px-5 lg:px-7">

                            {{-- Overview --}}
                            <div>
                                <p class="text-[11px] font-bold tracking-wider text-[#9F1239] uppercase">
                                    Industry Overview
                                </p>

                                <h4 class="font-display mt-1.5 text-xl font-bold text-[#0F172A]">
                                    Build Your Career Through Recognised Skills.
                                </h4>

                                <p
                                    class="mt-3 line-clamp-3 text-sm leading-7 text-slate-600"
                                    x-text="selectedIndustry?.overview"
                                ></p>
                            </div>


                            {{-- Highlights --}}
                            <div class="mt-6 rounded-xl border border-slate-200/80 bg-[#FAF8F5] p-5">

                                <div class="flex items-center gap-2">
                                    <iconify-icon
                                        icon="lucide:badge-check"
                                        class="text-lg text-[#9F1239]"
                                    ></iconify-icon>

                                    <p class="text-xs font-bold tracking-wide text-[#0F172A] uppercase">
                                        Industry Highlights
                                    </p>
                                </div>

                                <p
                                    class="mt-2.5 line-clamp-2 text-sm leading-relaxed text-slate-600"
                                    x-text="selectedIndustry?.highlights"
                                ></p>

                            </div>


                            {{-- CTA --}}
                            <div class="mt-8 flex flex-col gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">

                                <div>
                                    <p class="text-sm font-bold text-[#0F172A]">
                                        Have relevant industry experience?
                                    </p>

                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Find out whether your skills may qualify for RPL.
                                    </p>
                                </div>

                                <a
                                    :href="selectedIndustry?.url || '#contact'"
                                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#9F1239] px-5 py-3 text-xs font-bold text-white transition hover:bg-[#881337]"
                                >
                                    <span>Explore Industry</span>

                                    <iconify-icon
                                        icon="lucide:arrow-right"
                                        class="text-base"
                                    ></iconify-icon>
                                </a>

                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
        </div>

    </div>
</section>


{{-- =========================================================
    ALPINE JS
========================================================== --}}
<script>
    document.addEventListener('alpine:init', () => {

        Alpine.data('industryExplorer', (industries = []) => ({

            industries: Array.isArray(industries) ? industries : [],

            selectedSlug: Array.isArray(industries) && industries.length
                ? industries[0].slug
                : null,

            search: '',

            // Filter industries
            get filteredIndustries() {

                const q = this.search.trim().toLowerCase();

                if (!q) {
                    return this.industries;
                }

                return this.industries.filter(item => {

                    const searchableFields = [
                        item.name,
                        item.short_name,
                        item.short_description,
                        item.overview,
                        item.description,
                        item.highlights
                    ];

                    return searchableFields.some(field =>
                        String(field ?? '').toLowerCase().includes(q)
                    );

                });
            },


            // Currently selected industry (desktop)
            get selectedIndustry() {

                return this.industries.find(
                    item => item.slug === this.selectedSlug
                ) ?? this.filteredIndustries[0] ?? null;

            },


            // Select industry (desktop only)
            selectIndustry(industry) {

                if (!industry?.slug) {
                    return;
                }

                this.selectedSlug = industry.slug;

            }

        }));

    });
</script>
