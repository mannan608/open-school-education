@extends('frontend.layouts.app')

@section('title', '100 Points of ID – Identity Verification')

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('pointsIdChecker', () => ({
            selected: [],
            docs: [
                // Category A (70 pts - Primary)
                { id: 'a1', cat: 'A', pts: 70, name: 'Birth certificate or extract' },
                { id: 'a2', cat: 'A', pts: 70, name: 'Australian citizenship certificate' },
                { id: 'a3', cat: 'A', pts: 70, name: 'Passport' },
                { id: 'a4', cat: 'A', pts: 70, name: 'Australian driver’s licence or permit' },
                { id: 'a5', cat: 'A', pts: 70, name: 'Proof of age card' },

                // Category B (30 pts)
                { id: 'b1', cat: 'B', pts: 30, name: 'Department of Veterans’ Affairs (DVA) card' },
                { id: 'b2', cat: 'B', pts: 30, name: 'Government employee identification card' },
                { id: 'b3', cat: 'B', pts: 30, name: 'Secondary or Tertiary student identification card' },
                { id: 'b4', cat: 'B', pts: 30, name: 'Seniors / Medicare / private health card' },

                // Category C (15 pts)
                { id: 'c1', cat: 'C', pts: 15, name: 'Council rates / property insurance papers' },
                { id: 'c2', cat: 'C', pts: 15, name: 'Professional or trade association card' },
                { id: 'c3', cat: 'C', pts: 15, name: 'International driver’s licence' },
                { id: 'c4', cat: 'C', pts: 15, name: 'Bank or credit card (with number covered/blocked out for security)' },
                { id: 'c5', cat: 'C', pts: 15, name: 'Utilities bill (telephone, gas, electricity or water)' },
                { id: 'c6', cat: 'C', pts: 15, name: 'Tax notice / superannuation statements' },
                { id: 'c7', cat: 'C', pts: 15, name: 'Motor vehicle registration / insurance papers' },
                { id: 'c8', cat: 'C', pts: 15, name: 'Rental property lease agreement' },
            ],

            toggle(id) {
                if (this.selected.includes(id)) {
                    this.selected = this.selected.filter((item) => item !== id);
                } else {
                    this.selected.push(id);
                }
            },

            removeDoc(id) {
                this.selected = this.selected.filter((item) => item !== id);
            },

            reset() {
                this.selected = [];
            },

            docsByCategory(cat) {
                return this.docs.filter((doc) => doc.cat === cat);
            },

            get selectedDocs() {
                return this.selected
                    .map((id) => this.docs.find((d) => d.id === id))
                    .filter(Boolean);
            },

            get totalPoints() {
                return this.selectedDocs.reduce((sum, doc) => sum + doc.pts, 0);
            },

            get hasCategoryA() {
                return this.selectedDocs.some((doc) => doc.cat === 'A');
            },

            get meetsPointTarget() {
                return this.totalPoints >= 100;
            },

            get isComplete() {
                return this.meetsPointTarget && this.hasCategoryA;
            },

            get progressWidth() {
                return Math.min(100, Math.round((this.totalPoints / 100) * 100));
            },

            get pointsRemaining() {
                return Math.max(0, 100 - this.totalPoints);
            },
        }));
    });
</script>
@endpush

@section('content')
<div x-data="pointsIdChecker()" class="min-h-screen bg-gradient-to-b from-brand-25 via-white to-slate-50/80 text-slate-700 antialiased">

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-950 via-brand-800 to-brand-600 py-16 sm:py-20 lg:py-24">
        {{-- Ambient Brand Glows --}}
        <div aria-hidden="true" class="pointer-events-none absolute -top-28 -right-28 h-[28rem] w-[28rem] rounded-full bg-secondary-500/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -left-24 h-80 w-80 rounded-full bg-brand-400/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-5 sm:px-8">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-bold tracking-[0.16em] text-secondary-200 uppercase backdrop-blur-md">
                <span class="h-1.5 w-1.5 rounded-full bg-secondary-400"></span>
                Identity Verification
            </div>

            <h1 class="mt-5 text-3xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl lg:leading-[1.08]">
                100 Points Of ID
            </h1>

            <p class="mt-4 max-w-2xl text-base leading-relaxed text-brand-100 sm:text-lg">
                Verify your identity online using Australian or state-issued documents totaling at least
                <strong class="font-semibold text-white">100 points</strong>, including at least
                <strong class="font-semibold text-secondary-300">one Category A primary document</strong>.
            </p>

            <div class="mt-7 flex flex-wrap items-center gap-4 text-xs font-semibold text-brand-100/90 sm:text-sm">
                <span class="inline-flex items-center gap-2 rounded-lg border border-white/15 bg-brand-950/40 px-3.5 py-2 backdrop-blur-xs">
                    <span class="h-2 w-2 rounded-full bg-secondary-400"></span>
                    Minimum 100 Points Required
                </span>
                <span class="inline-flex items-center gap-2 rounded-lg border border-white/15 bg-brand-950/40 px-3.5 py-2 backdrop-blur-xs">
                    <span class="h-2 w-2 rounded-full bg-brand-300"></span>
                    At Least 1 Primary Document (70 pts)
                </span>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <div class="mx-auto max-w-6xl px-5 py-12 sm:px-8 sm:py-16">

        {{-- Overview Card --}}
        <section aria-labelledby="overview-heading" class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-[0_16px_40px_-15px_rgba(2,17,38,0.06)] sm:p-8 lg:p-10">
            <div class="max-w-3xl">
                <p class="text-xs font-bold tracking-[0.16em] text-brand-600 uppercase">
                    Verification Standard
                </p>
                <h2 id="overview-heading" class="mt-2 text-2xl font-extrabold tracking-tight text-brand-950 sm:text-3xl">
                    Providing 100 points of identification
                </h2>
            </div>

            <div class="mt-6 rounded-r-xl border-l-4 border-brand-600 bg-brand-50/70 py-4 pr-5 pl-5">
                <p class="text-base leading-relaxed font-medium text-brand-950 sm:text-lg">
                    You must provide a total of 100 points of Australian or state-issued documents to prove your identity online. Different types of identity documents are worth different points. You can use different combinations of documents to make up your 100 points, but you must include at least 1 primary document as part of your 100 points.
                </p>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-5 text-sm leading-relaxed text-slate-600 sm:text-base md:grid-cols-2">
                <p>
                    The 100 Points of ID system was introduced by the Australian Government to combat identity theft and fraud. The system requires that an individual provide a mix of documents, as either originals or certified copies to establish that an individual is who they claim to be. 100 Points of ID requirement can be varied based on the state department or organisation.
                </p>
                <p>
                    Education and training providers generally follow the standard document categories below to verify applicant identity and comply with regulatory requirements.
                </p>
            </div>
        </section>

     

        {{-- Document List Header --}}
        <div class="mt-12 mb-6 flex flex-col justify-between gap-2 border-b border-slate-200 pb-4 sm:flex-row sm:items-end">
            <p class="text-base font-bold text-brand-950 sm:text-lg">
                You must show a verifying officer original identity documents from the list below that add up to 100 points (minimum).
            </p>
        </div>

        {{-- Category Cards Grid --}}
        <section aria-label="Identity Document Categories" class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- Category A (70 points - Primary) --}}
            <article class="flex flex-col overflow-hidden rounded-2xl border-2 border-brand-600/80 bg-white shadow-[0_18px_40px_-15px_rgba(11,67,148,0.14)] transition duration-200 hover:-translate-y-0.5">
                <div class="border-b border-brand-100 bg-gradient-to-br from-brand-50 via-secondary-25/50 to-white p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-xl font-extrabold tracking-tight text-brand-950">Category A</h3>
                        <span class="rounded-full bg-brand-600 px-3.5 py-1 font-mono text-xs font-bold tracking-wide text-white shadow-2xs">
                            70 points
                        </span>
                    </div>
                    <span class="mt-2.5 inline-flex items-center gap-1.5 text-[11px] font-bold tracking-[0.14em] text-brand-700 uppercase">
                        <span class="h-1.5 w-1.5 rounded-full bg-secondary-500"></span>
                        Primary document (Required)
                    </span>
                </div>

                <fieldset class="flex-1 p-5 sm:p-6">
                    <legend class="sr-only">Category A Primary Documents</legend>
                    <ul class="divide-y divide-slate-100">
                        <template x-for="item in docsByCategory('A')" :key="item.id">
                            <li class="py-3 first:pt-0 last:pb-0">
                                <label class="group flex cursor-pointer items-start gap-3.5 text-sm leading-relaxed text-slate-700 transition hover:text-brand-950">
                                    <input
                                        type="checkbox"
                                        :checked="selected.includes(item.id)"
                                        @change="toggle(item.id)"
                                        class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                                    >
                                    <span class="flex-1" x-text="item.name"></span>
                                    <span class="shrink-0 font-mono text-xs font-bold text-brand-600">70p</span>
                                </label>
                            </li>
                        </template>
                    </ul>
                </fieldset>
            </article>

            {{-- Category B (30 points) --}}
            <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-md">
                <div class="border-b border-slate-200/80 bg-brand-25/60 p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-xl font-extrabold tracking-tight text-brand-950">Category B</h3>
                        <span class="rounded-full bg-brand-950 px-3.5 py-1 font-mono text-xs font-bold tracking-wide text-white">
                            30 points
                        </span>
                    </div>
                    <span class="mt-2.5 inline-block text-[11px] font-bold tracking-[0.14em] text-slate-500 uppercase">
                        Secondary identification
                    </span>
                </div>

                <fieldset class="flex-1 p-5 sm:p-6">
                    <legend class="sr-only">Category B Secondary Documents</legend>
                    <ul class="divide-y divide-slate-100">
                        <template x-for="item in docsByCategory('B')" :key="item.id">
                            <li class="py-3 first:pt-0 last:pb-0">
                                <label class="group flex cursor-pointer items-start gap-3.5 text-sm leading-relaxed text-slate-700 transition hover:text-brand-950">
                                    <input
                                        type="checkbox"
                                        :checked="selected.includes(item.id)"
                                        @change="toggle(item.id)"
                                        class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                                    >
                                    <span class="flex-1" x-text="item.name"></span>
                                    <span class="shrink-0 font-mono text-xs font-semibold text-slate-500">30p</span>
                                </label>
                            </li>
                        </template>
                    </ul>
                </fieldset>
            </article>

            {{-- Category C (15 points) --}}
            <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-md">
                <div class="border-b border-slate-200/80 bg-brand-25/60 p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-xl font-extrabold tracking-tight text-brand-950">Category C</h3>
                        <span class="rounded-full bg-brand-950 px-3.5 py-1 font-mono text-xs font-bold tracking-wide text-white">
                            15 points
                        </span>
                    </div>
                    <span class="mt-2.5 inline-block text-[11px] font-bold tracking-[0.14em] text-slate-500 uppercase">
                        Supporting address &amp; financial
                    </span>
                </div>

                <fieldset class="flex-1 p-5 sm:p-6">
                    <legend class="sr-only">Category C Supporting Documents</legend>
                    <ul class="divide-y divide-slate-100">
                        <template x-for="item in docsByCategory('C')" :key="item.id">
                            <li class="py-3 first:pt-0 last:pb-0">
                                <label class="group flex cursor-pointer items-start gap-3.5 text-sm leading-relaxed text-slate-700 transition hover:text-brand-950">
                                    <input
                                        type="checkbox"
                                        :checked="selected.includes(item.id)"
                                        @change="toggle(item.id)"
                                        class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                                    >
                                    <span class="flex-1" x-text="item.name"></span>
                                    <span class="shrink-0 font-mono text-xs font-semibold text-slate-500">15p</span>
                                </label>
                            </li>
                        </template>
                    </ul>
                </fieldset>
            </article>

        </section>

        {{-- Special Cases --}}
        <section aria-label="Special Applicant Provisions" class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
            <article class="rounded-2xl border border-brand-200/70 border-l-4 border-l-brand-600 bg-white p-6 shadow-xs sm:p-7">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold tracking-[0.14em] text-brand-600 uppercase">
                        Aboriginal applicants
                    </span>
                    <span class="rounded-md bg-brand-50 px-2.5 py-0.5 font-mono text-xs font-bold text-brand-700">
                        50 pts each
                    </span>
                </div>
                <p class="mt-3.5 text-sm leading-relaxed text-slate-600 sm:text-base">
                    For Aboriginal applicants who reside in remote or isolated locations, apart from the standard identity items above, there is an added option of two letters of verification provided by Community Leaders (recognised as leaders of the community to which the applicant belongs). Each verification scores 50 points.
                </p>
            </article>

            <article class="rounded-2xl border border-brand-200/70 border-l-4 border-l-secondary-600 bg-white p-6 shadow-xs sm:p-7">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold tracking-[0.14em] text-secondary-700 uppercase">
                        Applicants under 18
                    </span>
                    <span class="rounded-md bg-secondary-50 px-2.5 py-0.5 font-mono text-xs font-bold text-secondary-800">
                        50 pts statement
                    </span>
                </div>
                <p class="mt-3.5 text-sm leading-relaxed text-slate-600 sm:text-base">
                    For applicants under 18: One Category A document must be provided. However, a statement from an educational institution, signed by the principal or deputy principal, confirming that the child attends the institution (statement must be on the institution’s letterhead) may also be provided. Such a statement scores 50 points.
                </p>
            </article>
        </section>

        {{-- Contact Note --}}
        <aside aria-label="Support Contact" class="mt-10 rounded-2xl border border-dashed border-brand-300 bg-brand-25/60 p-6 sm:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <p class="text-sm font-medium text-brand-950 sm:text-base">
                    <strong class="font-bold text-brand-800">Note:</strong> If you need more information you can contact Open School Education –
                    <a
                        href="mailto:info@openschooleducation.com"
                        class="font-bold text-brand-600 underline decoration-brand-300 underline-offset-4 transition hover:text-brand-700 hover:decoration-brand-600"
                    >
                        info@openschooleducation.com
                    </a>
                </p>
                <a
                    href="mailto:info@openschooleducation.com"
                    class="inline-flex shrink-0 items-center justify-center rounded-xl bg-brand-600 px-4 py-2.5 text-xs font-bold text-white shadow-2xs transition hover:bg-brand-700 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/25"
                >
                    Email Support
                </a>
            </div>
        </aside>

    </div>
</div>
@endsection