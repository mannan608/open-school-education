@php
    $partners = [
        [
            'name' => "Australian Scholars' College",
            'subtitle' => 'Pty Ltd',
            'image' => asset('patner-image/asc.png'),
            'rto' => '45631',
            'cricos' => null,
        ],
        [
            'name' => 'The Wales Institute',
            'subtitle' => 'Higher Education & Vocational Training',
            'image' => asset('patner-image/twi.webp'),
            'rto' => '46027',
            'cricos' => null,
        ],
        [
            'name' => 'Infinity Business College',
            'subtitle' => 'Pty Ltd',
            'image' => asset('patner-image/ibc.png'),
            'rto' => '46027',
            'cricos' => '04149B',
        ],
        [
            'name' => 'AVM Skills Institute',
            'subtitle' => 'Vocational Training Provider',
            'image' => asset('patner-image/AVM-Skill.png'),
            'rto' => '46359',
            'cricos' => '04347G',
        ],
        [
            'name' => 'Australis College / NOMI',
            'subtitle' => 'Skill & Career Education',
            'image' => asset('patner-image/nomi.png'),
            'rto' => '31518',
            'cricos' => null,
        ],
        [
            'name' => 'Sydney International School',
            'subtitle' => 'International Learning Center',
            'image' => asset('patner-image/sydney.png'),
            'rto' => '41487',
            'cricos' => '03714G',
        ],
    ];
@endphp

<section id="partners" aria-label="Our RTO Partners and Affiliates"
    class="pt-10">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-center gap-6 lg:gap-8">

            <!-- Left Label -->
            <div class="lg:pr-8 lg:border-r lg:border-slate-300 shrink-0">
                <span class="inline-flex items-center gap-1.5 text-sm font-extrabold uppercase tracking-wider text-brand-700 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Verified Accreditation
                </span>
                <p class="text-[10px] font-extrabold tracking-[0.06em] uppercase text-[#152232] leading-snug">
                    Our RTO Partners and Affiliates
                </p>
            </div>

            {{-- Two identical copies make the -50% loop seamless (no gap, no pause). --}}
            <div class="marquee-mask relative overflow-hidden flex-1"
                aria-label="Partner logos scrolling continuously">
                <div class="animate-marquee flex w-max items-center hover:[animation-play-state:paused]"
                    style="--marquee-duration: 45s">
                    @foreach ([0, 1] as $copy)
                        <div class="flex shrink-0 items-center gap-5 pr-5"
                            @if ($copy) aria-hidden="true" @endif>
                            @foreach ($partners as $partner)
                                <div
                                    class="group flex items-center gap-3.5 bg-white px-4 py-2.5 rounded-xl border border-slate-200/80 shadow-2xs hover:border-brand-300 hover:shadow-sm transition-all duration-200 select-none">
                                    <div class="h-10 w-24 shrink-0 flex items-center justify-center">
                                        <img src="{{ $partner['image'] }}" alt="{{ $partner['name'] }}"
                                            class="max-h-9 w-auto max-w-full object-contain group-hover:scale-105 transition-transform duration-200" />
                                    </div>
                                    <div class="leading-tight border-l border-slate-100 pl-3">
                                        <span class="block text-xs font-extrabold text-slate-900 whitespace-nowrap">
                                            {{ $partner['name'] }}
                                        </span>
                                        <div class="flex items-center gap-1.5 mt-1">
                                            <span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[10px] font-semibold">
                                                RTO: {{ $partner['rto'] }}
                                            </span>
                                            @if ($partner['cricos'])
                                                <span
                                                    class="inline-flex items-center px-1.5 py-0.5 rounded bg-brand-50 text-brand-700 font-mono text-[10px] font-semibold">
                                                    CRICOS: {{ $partner['cricos'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>