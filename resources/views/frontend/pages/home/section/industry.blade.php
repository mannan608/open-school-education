 <section id="directory" x-data="industryExplorer(@js($industries))" class="border-b border-slate-200 bg-[#FAF8F5] py-20 lg:py-28">
     <div class="mx-auto max-w-7xl px-6 lg:px-10">

         {{-- Section Heading --}}
         <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
             <div class="max-w-2xl">
                 <p class="text-xs font-semibold tracking-wider text-[#9F1239] uppercase">
                     National Industry Index
                 </p>

                 <h2 class="font-display mt-3 text-3xl font-bold tracking-tight text-[#0F172A] lg:text-4xl">
                     Explore RPL Across Diverse Industries.
                 </h2>

                 <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                     Discover industry-specific qualifications and find out
                     how your existing skills and professional experience
                     may contribute towards a nationally recognised qualification.
                 </p>
             </div>

             <div class="flex items-center gap-3">
                 <span class="font-mono text-3xl font-bold text-[#0F172A]"
                     x-text="industries.length.toString().padStart(2, '0')">
                 </span>
                 <span class="text-xs leading-relaxed text-slate-500">
                     Industry<br>Pathways
                 </span>
             </div>
         </div>


         {{-- Master Detail Layout --}}
         <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">

             {{-- ==================================================
                LEFT: INDUSTRY LIST
            =================================================== --}}
             <div class="lg:col-span-5">

                 <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">

                     {{-- Search --}}
                     <div class="border-b border-slate-200 p-4">
                         <div class="relative">
                             <iconify-icon icon="lucide:search"
                                 class="absolute left-3 top-1/2 -translate-y-1/2 text-lg text-slate-400">
                             </iconify-icon>

                             <input type="search" x-model="search" placeholder="Search industries..."
                                 class="w-full rounded-md border border-slate-200 bg-[#FAF8F5] py-3 pl-10 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#9F1239] focus:ring-2 focus:ring-[#9F1239]/10">
                         </div>
                     </div>

                     {{-- Industry Counter --}}
                     <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                         <span class="text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                             Available Industries
                         </span>

                         <span class="font-mono text-xs text-[#9F1239]"
                             x-text="filteredIndustries.length + ' / ' + industries.length">
                         </span>
                     </div>

                     {{-- Industry Items --}}
                     <div class="max-h-[650px] divide-y divide-slate-100 overflow-y-auto">

                         <template x-for="industry in filteredIndustries" :key="industry.id">

                             <button type="button" @click="selectIndustry(industry)"
                                 class="group flex w-full items-center justify-between gap-3 px-5 py-4 text-left transition-all duration-200"
                                 :class="selectedSlug === industry.slug ?
                                     'bg-[#0F172A] text-white' :
                                     'bg-white text-[#0F172A] hover:bg-[#FAF8F5]'">

                                 <div class="flex min-w-0 items-center gap-4">

                                     {{-- Icon --}}
                                     <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md transition-colors"
                                         :class="selectedSlug === industry.slug ?
                                             'bg-white/10 text-[#D4AD63]' :
                                             'bg-[#FAF8F5] text-[#9F1239] group-hover:bg-white'">
                                         <iconify-icon :icon="'lucide:' + industry.icon" class="text-xl">
                                         </iconify-icon>
                                     </div>

                                     {{-- Name --}}
                                     <div class="min-w-0">
                                         <p class="font-display text-sm font-bold leading-snug" x-text="industry.name">
                                         </p>

                                         <p class="mt-1 line-clamp-1 text-xs"
                                             :class="selectedSlug === industry.slug ?
                                                 'text-slate-300' :
                                                 'text-slate-500'"
                                             x-text="industry.short_description">
                                         </p>
                                     </div>

                                 </div>

                                 {{-- Arrow --}}
                                 <iconify-icon icon="lucide:arrow-right"
                                     class="shrink-0 text-lg transition-transform duration-200"
                                     :class="selectedSlug === industry.slug ?
                                         'translate-x-0 text-[#D4AD63]' :
                                         '-translate-x-1 text-slate-400 opacity-0 group-hover:translate-x-0 group-hover:opacity-100'">
                                 </iconify-icon>

                             </button>

                         </template>

                         {{-- Empty Search --}}
                         <div x-show="filteredIndustries.length === 0" x-cloak class="px-5 py-12 text-center">
                             <iconify-icon icon="lucide:search-x" class="text-3xl text-slate-300">
                             </iconify-icon>

                             <p class="mt-3 text-sm font-semibold text-slate-700">
                                 No industries found
                             </p>

                             <p class="mt-1 text-xs text-slate-500">
                                 Try another industry name.
                             </p>
                         </div>

                     </div>

                     {{-- List Footer --}}
                     <div class="border-t border-slate-200 bg-[#FAF8F5] px-5 py-3">
                         <p class="text-[11px] text-slate-500">
                             Select an industry to explore its RPL pathways.
                         </p>
                     </div>

                 </div>
             </div>


             {{-- ==================================================
                RIGHT: INDUSTRY DETAIL
            =================================================== --}}
             <div class="lg:col-span-7">

                 <div x-show="selectedIndustry" x-cloak class="lg:sticky lg:top-24">

                     <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">

                         {{-- Industry Banner --}}
                         <div class="relative h-52 overflow-hidden bg-[#0F172A] sm:h-64">

                             <img :src="selectedIndustry?.banner" :alt="selectedIndustry?.name"
                                 class="h-full w-full object-cover opacity-60" x-on:error="$el.style.display = 'none'">

                             <div
                                 class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0F172A]/40 to-transparent">
                             </div>

                             <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">

                                 <div class="flex items-center gap-2">
                                     <span
                                         class="rounded-sm border border-white/30 bg-white/10 px-2.5 py-1 text-[10px] font-semibold tracking-wider text-white uppercase backdrop-blur-sm">
                                         RPL Industry
                                     </span>

                                     <span class="font-mono text-xs text-[#D4AD63]"
                                         x-text="'#' + String(selectedIndustry?.id).padStart(2, '0')">
                                     </span>
                                 </div>

                                 <h3 class="font-display mt-3 text-2xl font-bold text-white sm:text-3xl"
                                     x-text="selectedIndustry?.name">
                                 </h3>

                             </div>
                         </div>


                         {{-- Detail Content --}}
                         <div class="p-6 sm:p-9">

                             {{-- Industry Meta --}}
                             <div
                                 class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-5">

                                 <div class="flex items-center gap-3">

                                     <div
                                         class="flex h-12 w-12 items-center justify-center rounded-md bg-[#FAF8F5] text-[#9F1239]">
                                         <iconify-icon :icon="'lucide:' + (selectedIndustry?.icon || 'layers')"
                                             class="text-2xl">
                                         </iconify-icon>
                                     </div>

                                     <div>
                                         <p class="text-xs font-semibold text-[#0F172A]"
                                             x-text="selectedIndustry?.short_name">
                                         </p>

                                         <p class="mt-1 font-mono text-[10px] text-slate-400"
                                             x-text="selectedIndustry?.slug">
                                         </p>
                                     </div>

                                 </div>

                                 <span
                                     class="rounded-full bg-emerald-50 px-3 py-1.5 text-[10px] font-semibold text-emerald-700">
                                     Industry Pathway
                                 </span>

                             </div>


                             {{-- Overview --}}
                             <div class="mt-6">

                                 <p class="text-xs font-semibold tracking-wider text-[#9F1239] uppercase">
                                     Industry Overview
                                 </p>

                                 <h4 class="font-display mt-2 text-xl font-bold text-[#0F172A]">
                                     Build Your Career Through Recognised Skills.
                                 </h4>

                                 <p class="mt-3 text-sm leading-7 text-slate-600" x-text="selectedIndustry?.overview">
                                 </p>

                             </div>


                             {{-- Highlights --}}
                             <div class="mt-7 rounded-md border border-slate-200 bg-[#FAF8F5] p-5">

                                 <div class="flex items-center gap-2">
                                     <iconify-icon icon="lucide:badge-check" class="text-lg text-[#9F1239]">
                                     </iconify-icon>

                                     <p class="text-xs font-bold text-[#0F172A]">
                                         Industry Highlights
                                     </p>
                                 </div>

                                 <p class="mt-3 text-sm leading-relaxed text-slate-600"
                                     x-text="selectedIndustry?.highlights">
                                 </p>

                             </div>


                             {{-- Description --}}
                             <div class="mt-7">

                                 <p class="text-xs font-semibold text-[#0F172A]">
                                     Explore This Industry
                                 </p>

                                 <p class="mt-2 text-sm leading-7 text-slate-600"
                                     x-text="selectedIndustry?.description">
                                 </p>

                             </div>


                             {{-- CTA --}}
                             <div
                                 class="mt-8 flex flex-col gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">

                                 <div>
                                     <p class="text-sm font-bold text-[#0F172A]">
                                         Have relevant industry experience?
                                     </p>

                                     <p class="mt-1 text-xs text-slate-500">
                                         Find out whether your skills may qualify for RPL.
                                     </p>
                                 </div>

                                 <a href="#contact"
                                     class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md bg-[#9F1239] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#881337]">
                                     Discuss Your RPL Options

                                     <iconify-icon icon="lucide:arrow-right" class="text-base">
                                     </iconify-icon>
                                 </a>

                             </div>

                         </div>

                     </div>

                 </div>

             </div>

         </div>
     </div>
 </section>

 <script>
     document.addEventListener('alpine:init', () => {

     
         Alpine.data('industryExplorer', (industries = []) => ({

             industries: Array.isArray(industries) ? industries : [],

             selectedSlug: Array.isArray(industries) ?
                 (industries[0]?.slug ?? null) : null,

             search: '',

             get selectedIndustry() {
                 return this.industries.find(
                     industry => industry.slug === this.selectedSlug
                 ) ?? null;
             },

             get filteredIndustries() {
                 const keyword = this.search.trim().toLowerCase();

                 if (!keyword) {
                     return this.industries;
                 }

                 return this.industries.filter(industry => {
                     return [
                         industry.name,
                         industry.short_name,
                         industry.short_description,
                         industry.description
                     ].some(value =>
                         String(value ?? '').toLowerCase().includes(keyword)
                     );
                 });
             },

             selectIndustry(industry) {
                 if (industry?.slug) {
                     this.selectedSlug = industry.slug;
                 }
             }

         }));

     });
 </script>
