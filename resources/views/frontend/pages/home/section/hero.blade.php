 <section id="home" x-data="{
     activeSlide: 0,
     slides: [{
             src: '/images/hero/rpl-construction-work.webp',
             alt: 'Modern Australian collaborative learning space with natural window light'
         },
         {
             src: '/images/hero/health-and-community-services.webp',
             alt: 'Contemporary architectural study lounge in Australia'
         },
         {
             src: '/images/hero/hospitality-commercial-cookery.webp',
             alt: 'Professionals collaborating in a bright modern Australian campus'
         }
     ],
     interval: null,
     init() {
         this.interval = setInterval(() => {
             this.activeSlide = (this.activeSlide + 1) % this.slides.length;
         }, 6000);
     }
 }"
     class="relative isolate min-h-[580px] lg:min-h-[660px] flex items-center overflow-hidden bg-slate-950 text-white">

     {{-- Full-Bleed Crossfading Cinematic Background Images --}}
     <div class="absolute inset-0 -z-20">
         <template x-for="(slide, index) in slides" :key="index">
             <img :src="slide.src" :alt="slide.alt"
                 class="absolute inset-0 h-full w-full object-contain object-right transition-all duration-[2200ms] ease-in-out"
                 :class="activeSlide === index ? 'opacity-100 scale-100' : 'opacity-0 scale-105'">
         </template>
     </div>

     {{-- Strong Left-Only Deep Navy Gradient Overlay (Right side stays crystal clear & open) --}}
     <div aria-hidden="true"
         class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(4,14,34,0.97)_0%,rgba(6,24,58,0.92)_34%,rgba(9,36,84,0.62)_54%,rgba(9,36,84,0.12)_74%,rgba(9,36,84,0)_100%)]">
     </div>

     {{-- Mobile/Tablet Readability Scrim (Ensures crisp contrast on narrow viewports while staying transparent on desktop right) --}}
     <div aria-hidden="true" class="absolute inset-0 -z-10 bg-slate-950/65 lg:hidden">
     </div>

     {{-- Subtle Top & Bottom Cinematic Vignette --}}
     <div aria-hidden="true"
         class="absolute inset-x-0 bottom-0 -z-10 h-28 bg-gradient-to-t from-slate-950/50 to-transparent">
     </div>

     {{-- Subtle Left Ambient Glow --}}
     <div aria-hidden="true"
         class="pointer-events-none absolute -left-28 top-1/4 -z-10 h-80 w-80 rounded-full bg-blue-500/15 blur-3xl">
     </div>

     {{-- Content Container --}}
     <div class="mx-auto w-full max-w-7xl px-5 py-20 sm:px-8 lg:px-12 lg:py-28">
         <div class="grid grid-cols-1 items-center lg:grid-cols-12">

             {{-- Left Content Column (6 Cols) --}}
             <div class="space-y-8 lg:col-span-6">

                 {{-- Glowing Pill Badge --}}
                 <div
                     class="inline-flex items-center gap-2.5 rounded-full border border-sky-300/25 bg-slate-900/60 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-sky-200 shadow-[0_0_25px_rgba(56,189,248,0.2)] backdrop-blur-md">
                     <span class="relative flex h-2.5 w-2.5">
                         <span
                             class="absolute inline-flex h-full w-full animate-ping rounded-full bg-sky-400 opacity-75"></span>
                         <span
                             class="relative inline-flex h-2.5 w-2.5 rounded-full bg-sky-400 shadow-[0_0_8px_rgba(56,189,248,0.9)]"></span>
                     </span>
                     <span>Empower Your Future</span>
                 </div>

                 {{-- Headline with Elegant Gradient Text --}}
                 <div class="space-y-4">
                     <h1
                         class="text-4xl font-black leading-[1.06] tracking-tight text-white sm:text-5xl lg:text-[64px]">
                         Turn Your Ambition
                         <span
                             class="mt-1 block bg-gradient-to-r from-sky-300 via-white to-blue-200 bg-clip-text text-transparent">
                             Into Achievement
                         </span>
                     </h1>

                     <div
                         class="h-1 w-20 rounded-full bg-gradient-to-r from-sky-400 to-blue-500 shadow-[0_0_12px_rgba(56,189,248,0.5)]">
                     </div>
                 </div>

                 {{-- Description Paragraph --}}
                 <p class="max-w-xl text-sm sm:text-base leading-6 text-slate-200/95 md:text-lg">
                     Develop real-world skills, earn nationally recognized credentials,
                     and receive personalized guidance to prepare for a successful and
                     rewarding career in Australia.
                 </p>
                 {{-- Action Buttons --}}
                 <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:flex-wrap sm:items-center sm:gap-5 sm:pt-2">
                     <a href="{{route('qualifications')}}"
                         class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-500/20 transition-all duration-300 hover:scale-[1.02] hover:bg-brand-600 hover:shadow-brand-500/30 active:scale-95 sm:w-auto sm:px-6">
                         <span>All Qualifications</span>
                         <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon>
                     </a>
                      <a href="{{route('eligibility.show')}}"
                         class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-extrabold text-brand-800 shadow-lg transition-all duration-300 hover:scale-[1.02]  active:scale-95 sm:w-auto sm:px-6">
                         <iconify-icon icon="lucide:clock-7" class="text-lg"></iconify-icon>
                         <span>Free 40 Sec. RPL Skill Assessment</span>
                     </a>

                 </div>

                 {{-- <div class=" bg-white px-3 py-3.5 sm:px-6 mt-5 sm:mt-6 rounded-2xl max-w-sm">
                     <div class="flex flex-nowrap items-center justify-center gap-3 sm:gap-6">

                         <!-- Google Rating -->
                         <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                             <span
                                 class="text-base font-extrabold tracking-tight text-[#182F5A] sm:text-xl">4.9/5</span>

                             <div class="flex flex-col leading-none">
                                 <!-- 5 Stars (Lucide via Iconify) -->
                                 <div class="flex items-center gap-0.5 text-amber-400"
                                     aria-label="4.9 out of 5 stars on Google">
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                 </div>

                                 <!-- Google Wordmark -->
                                 <span class="mt-0.5 text-xs font-bold tracking-tight sm:text-sm">
                                     <span class="text-[#4285F4]">G</span><span class="text-[#EA4335]">o</span><span
                                         class="text-[#FBBC05]">o</span><span class="text-[#4285F4]">g</span><span
                                         class="text-[#34A853]">l</span><span class="text-[#EA4335]">e</span>
                                 </span>
                             </div>
                         </div>

                         <!-- Vertical Divider -->
                         <div class="h-7 w-px shrink-0 bg-slate-200 sm:h-8" aria-hidden="true"></div>

                         <!-- Trustpilot Rating -->
                         <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                             <span
                                 class="text-base font-extrabold tracking-tight text-[#182F5A] sm:text-xl">4.7/5</span>

                             <div class="flex flex-col leading-none">
                                 <!-- 5 Trustpilot Boxes (Lucide Star via Iconify) -->
                                 <div class="flex items-center gap-0.5" aria-label="4.7 out of 5 stars on Trustpilot">
                                     <span
                                         class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                         <iconify-icon icon="lucide:star"
                                             class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                     <span
                                         class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                         <iconify-icon icon="lucide:star"
                                             class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                     <span
                                         class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                         <iconify-icon icon="lucide:star"
                                             class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                     <span
                                         class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                         <iconify-icon icon="lucide:star"
                                             class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                     <span
                                         class="relative inline-flex h-3.5 w-3.5 items-center justify-center overflow-hidden rounded-[2px] bg-slate-200 text-white sm:h-4 sm:w-4">
                                         <span class="absolute inset-y-0 left-0 w-3/4 bg-[#00B67A]"></span>
                                         <iconify-icon icon="lucide:star"
                                             class="relative z-10 h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                 </div>

                                 <!-- Trustpilot Brand -->
                                 <span
                                     class="mt-0.5 inline-flex items-center gap-1 text-[11px] font-bold tracking-tight text-slate-800 sm:text-xs">
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current text-[#00B67A] sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <span>Trustpilot</span>
                                 </span>
                             </div>
                         </div>

                     </div>
                 </div> --}}

             </div>

             {{-- Right Column Completely Empty & Open to Showcase the Background Photography --}}
             <div class="hidden lg:block lg:col-span-6 h-full" aria-hidden="true">
                 <div class="px-8 pt-11 pb-8  absolute bottom-0 right-0">                    

                     <div class=" bg-white px-3 py-3.5 sm:px-6 mt-5 sm:mt-6 rounded-2xl max-w-sm">
                     <div class="flex flex-nowrap items-center justify-center gap-3 sm:gap-6">

                         <!-- Google Rating -->
                         <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                             <span
                                 class="text-base font-extrabold tracking-tight text-[#182F5A] sm:text-xl">4.9/5</span>

                             <div class="flex flex-col leading-none">
                                 <!-- 5 Stars (Lucide via Iconify) -->
                                 <div class="flex items-center gap-0.5 text-amber-400"
                                     aria-label="4.9 out of 5 stars on Google">
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                 </div>

                                 <!-- Google Wordmark -->
                                 <span class="mt-0.5 text-xs font-bold tracking-tight sm:text-sm">
                                     <span class="text-[#4285F4]">G</span><span class="text-[#EA4335]">o</span><span
                                         class="text-[#FBBC05]">o</span><span class="text-[#4285F4]">g</span><span
                                         class="text-[#34A853]">l</span><span class="text-[#EA4335]">e</span>
                                 </span>
                             </div>
                         </div>

                         <!-- Vertical Divider -->
                         <div class="h-7 w-px shrink-0 bg-slate-200 sm:h-8" aria-hidden="true"></div>

                         <!-- Trustpilot Rating -->
                         <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                             <span
                                 class="text-base font-extrabold tracking-tight text-[#182F5A] sm:text-xl">4.7/5</span>

                             <div class="flex flex-col leading-none">
                                 <!-- 5 Trustpilot Boxes (Lucide Star via Iconify) -->
                                 <div class="flex items-center gap-0.5" aria-label="4.7 out of 5 stars on Trustpilot">
                                     <span
                                         class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                         <iconify-icon icon="lucide:star"
                                             class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                     <span
                                         class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                         <iconify-icon icon="lucide:star"
                                             class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                     <span
                                         class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                         <iconify-icon icon="lucide:star"
                                             class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                     <span
                                         class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                         <iconify-icon icon="lucide:star"
                                             class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                     <span
                                         class="relative inline-flex h-3.5 w-3.5 items-center justify-center overflow-hidden rounded-[2px] bg-slate-200 text-white sm:h-4 sm:w-4">
                                         <span class="absolute inset-y-0 left-0 w-3/4 bg-[#00B67A]"></span>
                                         <iconify-icon icon="lucide:star"
                                             class="relative z-10 h-2.5 w-2.5 fill-current"></iconify-icon>
                                     </span>
                                 </div>

                                 <!-- Trustpilot Brand -->
                                 <span
                                     class="mt-0.5 inline-flex items-center gap-1 text-[11px] font-bold tracking-tight text-slate-800 sm:text-xs">
                                     <iconify-icon icon="lucide:star"
                                         class="h-3 w-3 fill-current text-[#00B67A] sm:h-3.5 sm:w-3.5"></iconify-icon>
                                     <span>Trustpilot</span>
                                 </span>
                             </div>
                         </div>

                     </div>
                 </div>

                 </div>
             </div>

         </div>
     </div>
 </section>
