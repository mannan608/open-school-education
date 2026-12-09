@php
    $partners = $partners ?? [
        [
            'name' => "Australian Scholars' College",
            'image' => 'patner-image/asc.png',
            'rto' => '45631',
            'cricos' => null,
        ],
        [
            'name' => 'The Wales Institute',
            'image' => 'patner-image/twi.webp',
            'rto' => '46027',
            'cricos' => null,
        ],
        [
            'name' => 'Infinity Business College',
            'image' => 'patner-image/ibc.png',
            'rto' => '46027',
            'cricos' => '04149B',
        ],
        [
            'name' => 'AVM Skills Institute',
            'image' => 'patner-image/AVM-Skill.png',
            'rto' => '46359',
            'cricos' => '04347G',
        ],
        [
            'name' => 'Australis College / NOMI',
            'image' => 'patner-image/nomi.png',
            'rto' => '31518',
            'cricos' => null,
        ],
        [
            'name' => 'Sydney International School',
            'image' => 'patner-image/sydney.png',
            'rto' => '41487',
            'cricos' => '03714G',
        ],
    ];
@endphp

<section class="py-16 lg:py-24 bg-slate-50 relative overflow-hidden">
    <!-- Decorative background glow -->
    <div
        class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-32 bg-blue-500/5 blur-3xl rounded-full pointer-events-none">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-16 space-y-3">
            <div
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-100 text-blue-700 text-xs font-semibold uppercase tracking-wider">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Verified Accreditation</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Our Trusted Education & Training Partners
            </h2>
            <p class="text-base text-slate-600">
                We collaborate with leading registered training organizations (RTOs) to deliver nationally recognized
                qualifications.
            </p>
        </div>

        <!-- Partner Cards Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-8">
            @foreach ($partners as $partner)
                <article
                    class="group relative flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xs transition-all duration-300 hover:-translate-y-1.5 hover:border-blue-500/30 hover:shadow-xl hover:shadow-blue-950/[0.06] sm:p-7">


                    <!-- Ambient Corner Glow on Hover -->
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -right-12 -top-12 h-32 w-32 rounded-full bg-blue-500/10 blur-2xl transition-opacity duration-300 opacity-0 group-hover:opacity-100">
                    </div>

                    <div class="relative z-10 flex flex-col items-center text-center">
                        <!-- Framed Logo Well -->
                        <div
                            class="flex h-24 w-full items-center justify-center rounded-2xl border border-slate-100 bg-gradient-to-b from-slate-50/90 to-white px-5 py-3 transition-all duration-300 group-hover:border-blue-100 group-hover:bg-blue-50/30">
                            <img src="{{ asset($partner['image']) }}" alt="{{ $partner['name'] }}"
                                class="max-h-14 w-auto max-w-full object-contain transition-transform duration-300 group-hover:scale-105" />
                        </div>

                        <!-- Partner Title -->
                        <h3
                            class="mt-5 text-lg font-extrabold tracking-tight text-slate-900 transition-colors duration-200 group-hover:text-blue-700">
                            {{ $partner['name'] }}
                        </h3>
                    </div>

                    <!-- Highlighted RTO & CRICOS Strip -->
                    <div class="relative z-10 mt-6 border-t border-slate-100 pt-4">
                        <div class="flex flex-wrap items-center justify-center gap-2">
                            @if (!empty($partner['rto']))
                                <div
                                    class="inline-flex items-center overflow-hidden rounded-lg border border-slate-200 bg-slate-50 text-xs shadow-2xs">
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-slate-900 px-2.5 py-1.5 font-mono text-[11px] font-bold uppercase tracking-wider text-white">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        RTO
                                    </span>
                                    <span class="px-2.5 py-1.5 font-mono font-bold text-slate-800">
                                        {{ $partner['rto'] }}
                                    </span>
                                </div>
                            @endif

                            @if (!empty($partner['cricos']))
                                <div
                                    class="inline-flex items-center overflow-hidden rounded-lg border border-blue-200/80 bg-blue-50/70 text-xs shadow-2xs">
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-blue-600 px-2.5 py-1.5 font-mono text-[11px] font-bold uppercase tracking-wider text-white">
                                        <span class="h-1.5 w-1.5 rounded-full bg-sky-200"></span>
                                        CRICOS
                                    </span>
                                    <span class="px-2.5 py-1.5 font-mono font-bold text-blue-900">
                                        {{ $partner['cricos'] }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <!-- Bottom Assurance Banner -->
        <div class="mt-12 text-center flex items-center justify-center gap-2 text-xs text-slate-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>All partner RTO & CRICOS registrations are officially verified under Australian Education
                Standards.</span>
        </div>

    </div>
</section>
