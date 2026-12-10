@extends('frontend.layouts.app')

@section('title', 'Student Admission & Course Enrolment – OPENSCHOOLEDUCATION')

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('admissionEnrolmentForm', () => ({
                fullName: '',
                mobileNumber: '',
                email: '',
                visaType: '',
                state: '',
                acceptTerms: false,
                submitting: false,
            }));
        });
    </script>
@endpush

@section('content')
    <div x-data="admissionEnrolmentForm()"
        class="min-h-screen bg-gradient-to-b from-brand-25 via-white to-slate-50/80 text-slate-700 antialiased">
        {{-- Compact Hero Header --}}
        <section class="relative overflow-hidden bg-gradient-to-br from-brand-950 via-brand-800 to-brand-600 py-10 sm:py-14">
            <div aria-hidden="true"
                class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-secondary-500/20 blur-3xl">
            </div>

            <div class="relative mx-auto max-w-7xl px-5 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1 text-xs font-bold tracking-[0.14em] text-secondary-200 uppercase backdrop-blur-md">
                        <span class="h-1.5 w-1.5 rounded-full bg-secondary-400"></span>
                        Onshore Enrolment · Australia
                    </span>

                    <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-white sm:text-4xl lg:leading-[1.15]">
                        Student Admission &amp; Course Enrolment
                    </h1>

                    <p class="mt-2.5 text-sm leading-relaxed text-brand-100 sm:text-base">
                        For visa holders residing in Australia seeking Certificate II–IV, Diploma, Advanced Diploma,
                        Bachelor’s, Master’s, or Short Courses with OPENSCHOOLEDUCATION.
                    </p>
                </div>
            </div>
        </section>

        {{-- Main Split Layout: Form Highlighted First --}}
        <section class="mx-auto max-w-7xl px-5 py-10 sm:px-6 sm:py-14 lg:px-8">
            <div class="grid grid-cols-1 items-start md:gap-6 lg:grid-cols-12 lg:gap-8">

                {{-- HIGHLIGHTED ADMISSION FORM (7 Cols on Desktop, First on Mobile) --}}
                <div class="lg:col-span-8">
                    <div
                        class="overflow-hidden rounded-3xl border-2 border-brand-200 bg-white shadow-[0_24px_60px_-15px_rgba(11,67,148,0.16)]">

                        {{-- Form Header --}}
                        <div class="border-b border-brand-100 bg-brand-25/70 px-6 py-6 sm:px-8">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-brand-600 px-3 py-1 text-[11px] font-bold tracking-wider text-white uppercase">
                                    Start Here · Free Assessment
                                </span>
                                <span class="text-xs font-semibold text-brand-700">
                                    Takes under 1 minute
                                </span>
                            </div>

                            <h2 class="mt-3 text-xl font-extrabold tracking-tight text-brand-950 sm:text-2xl">
                                Enrolment Enquiry for Visa Holders in Australia
                            </h2>

                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                Complete your details below and a OPENSCHOOLEDUCATION consultant will match you with
                                suitable Australian courses and institutions.
                            </p>
                        </div>

                        {{-- Form --}}
                        <form action="" method="POST" @submit="submitting = true"
                            class="space-y-4 px-6 py-6 sm:px-8 sm:py-8">
                            @csrf

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                {{-- Full Name --}}
                                <div>
                                    <label for="full_name" class="block text-xs font-bold text-brand-950">
                                        Full Name <span class="text-brand-600">*</span>
                                    </label>
                                    <input id="full_name" name="full_name" type="text" required x-model="fullName"
                                        placeholder="Enter your full name"
                                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-brand-950 shadow-2xs outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                </div>

                                {{-- Phone / Mobile --}}
                                <div>
                                    <label for="mobile_number" class="block text-xs font-bold text-brand-950">
                                        Phone/Mobile <span class="text-brand-600">*</span>
                                    </label>
                                    <input id="mobile_number" name="mobile_number" type="tel" required
                                        x-model="mobileNumber" placeholder="e.g. 0412 345 678"
                                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-brand-950 shadow-2xs outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                </div>
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email_address" class="block text-xs font-bold text-brand-950">
                                    Email <span class="text-brand-600">*</span>
                                </label>
                                <input id="email_address" name="email_address" type="email" required x-model="email"
                                    placeholder="you@example.com"
                                    class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-brand-950 shadow-2xs outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                {{-- Current Australian VISA --}}
                                <div>
                                    <label for="current_visa" class="block text-xs font-bold text-brand-950">
                                        What is your current Australian VISA? <span class="text-brand-600">*</span>
                                    </label>
                                    <select id="current_visa" name="current_visa" required x-model="visaType"
                                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-brand-950 shadow-2xs outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                        <option value="">Select your current visa</option>
                                        <option value="Student Visa (Subclass 500)">Student Visa (Subclass 500)</option>
                                        <option value="Temporary Graduate Visa (Subclass 485)">Temporary Graduate Visa
                                            (Subclass 485)</option>
                                        <option value="Working Holiday Visa (Subclass 417 / 462)">Working Holiday Visa
                                            (Subclass 417 / 462)</option>
                                        <option value="Temporary Skill Shortage (Subclass 482)">Temporary Skill Shortage
                                            (Subclass 482)</option>
                                        <option value="Skilled Work Regional (Subclass 491)">Skilled Work Regional (Subclass
                                            491)</option>
                                        <option value="Partner / Dependent Visa">Partner / Dependent Visa</option>
                                        <option value="Visitor Visa (Subclass 600)">Visitor Visa (Subclass 600)</option>
                                        <option value="Bridging Visa (A / B / C / E)">Bridging Visa (A / B / C / E)</option>
                                        <option value="Permanent Resident / Citizen">Permanent Resident / Australian Citizen
                                        </option>
                                        <option value="Other Australian Visa">Other Australian Visa</option>
                                    </select>
                                </div>

                                {{-- State of Residence --}}
                                <div>
                                    <label for="residence_state" class="block text-xs font-bold text-brand-950">
                                        What state do you live in? <span class="text-brand-600">*</span>
                                    </label>
                                    <select id="residence_state" name="residence_state" required x-model="state"
                                        class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-brand-950 shadow-2xs outline-none transition focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15">
                                        <option value="">Select your state</option>
                                        <option value="NSW">New South Wales (NSW)</option>
                                        <option value="VIC">Victoria (VIC)</option>
                                        <option value="QLD">Queensland (QLD)</option>
                                        <option value="WA">Western Australia (WA)</option>
                                        <option value="SA">South Australia (SA)</option>
                                        <option value="TAS">Tasmania (TAS)</option>
                                        <option value="ACT">Australian Capital Territory (ACT)</option>
                                        <option value="NT">Northern Territory (NT)</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Terms & Privacy Checkbox --}}
                            <div class="rounded-xl border border-brand-100 bg-brand-25/60 p-3.5">
                                <label class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-slate-600">
                                    <input type="checkbox" name="accept_terms" required x-model="acceptTerms"
                                        class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                                    <span>
                                        I understand and accept the website's
                                        <a href="{{ url('/terms-and-conditions') }}"
                                            class="font-semibold text-brand-600 underline decoration-brand-300 underline-offset-2 hover:text-brand-700">terms
                                            and conditions</a>
                                        and
                                        <a href="{{ url('/privacy-policy') }}"
                                            class="font-semibold text-brand-600 underline decoration-brand-300 underline-offset-2 hover:text-brand-700">privacy
                                            policy</a>.
                                        I agree that OPENSCHOOLEDUCATION may contact me about the services it provides.
                                    </span>
                                </label>
                            </div>

                            {{-- Primary Submit Button --}}
                            <button type="submit" :disabled="submitting"
                                class="group inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-4 text-sm font-bold text-white shadow-md transition-all duration-200 hover:bg-brand-700 hover:shadow-lg focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/25 disabled:cursor-not-allowed disabled:opacity-70">
                                <span x-text="submitting ? 'Submitting Enquiry...' : 'Submit Enrolment Enquiry'"></span>
                                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </button>

                            <p class="text-center text-[11px] font-medium text-slate-400">
                                Confidential consultation · No obligation
                            </p>
                        </form>
                    </div>
                </div>

                {{-- SUPPORTING INFO COLUMN (5 Cols, Concise & Scannable) --}}
                <div class="space-y-6 lg:col-span-4">
                    <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-2xs">
                        <span class="text-[11px] font-bold tracking-[0.14em] text-brand-600 uppercase">
                            How OPENSCHOOLEDUCATION Helps
                        </span>
                        <h2 class="mt-1.5 text-xl font-extrabold tracking-tight text-brand-950">
                            Why Choose Our Services?
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            We connect visa holders in Australia with accredited institutions and flexible study pathways.
                        </p>

                        <ul class="mt-5 space-y-3.5 text-sm text-slate-700">
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-600"></span>
                                <span><strong class="font-bold text-brand-950">Extensive Institution Network:</strong>
                                    Hundreds of courses across affiliated Australian campuses.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-secondary-500"></span>
                                <span><strong class="font-bold text-brand-950">Flexible Study Options:</strong> On-campus,
                                    off-campus, online, or face-to-face learning modes.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-600"></span>
                                <span><strong class="font-bold text-brand-950">Expert Guidance:</strong> Clear advice to
                                    match your goals and visa situation.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-secondary-500"></span>
                                <span><strong class="font-bold text-brand-950">Credit Transfer &amp; RPL:</strong>
                                    Fast-track study using prior experience or qualifications.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-600"></span>
                                <span><strong class="font-bold text-brand-950">Hassle-Free Enrolment:</strong> Step-by-step
                                    consultant support from start to finish.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-brand-200/80 bg-brand-50/70 p-5">
                        <p class="text-xs font-bold tracking-wider text-brand-700 uppercase">
                            Let’s Get Started
                        </p>
                        <p class="mt-1.5 text-sm leading-relaxed text-brand-950">
                            Not sure which course or institution fits best? Submit the form and our team will guide you to
                            the right option.
                        </p>
                    </div>
                </div>

            </div>
        </section>
    </div>
@endsection
