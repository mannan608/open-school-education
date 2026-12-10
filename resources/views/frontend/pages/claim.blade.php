@extends('frontend.layouts.app')

@section('title', 'Claim Referral Fee – Open School Education')

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('referralClaimForm', () => ({
            hasCardId: 'no',
            cardId: '',
            refereeFirstName: '',
            refereeLastName: '',
            phone: '',
            email: '',
            claimingAmount: '',
            address: '',
            city: '',
            abn: '',
            state: '',
            postcode: '',
            referredClientName: '',
            referredClientEmail: '',
            dateReferred: '',
            consultantName: '',
            agreeTerms: false,
            acknowledgeRejection: false,
            acknowledgeGenuine: false,

            get allAcknowledged() {
                return this.agreeTerms && this.acknowledgeRejection && this.acknowledgeGenuine;
            },
        }));
    });
</script>
@endpush

@section('content')
<div
    x-data="referralClaimForm()"
    class="min-h-screen bg-gradient-to-b from-brand-25 via-white to-slate-50/80 py-10 text-slate-700 antialiased sm:py-14 lg:py-16"
>
    <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">

        {{-- Main Form Card --}}
        <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-[0_24px_60px_-15px_rgba(2,17,38,0.09)]">

            {{-- Top Brand Header --}}
            <div class="relative overflow-hidden bg-gradient-to-br from-brand-950 via-brand-800 to-brand-600 px-6 py-8 text-white sm:px-10 sm:py-10">
                <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-secondary-500/20 blur-3xl"></div>

                <div class="relative flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1 text-[11px] font-bold tracking-[0.16em] text-secondary-200 uppercase backdrop-blur-md">
                            <span class="h-1.5 w-1.5 rounded-full bg-secondary-400"></span>
                            Partner &amp; Referral Portal
                        </div>

                        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-white sm:text-3xl lg:text-4xl">
                            Claim Referral Fee
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-brand-100">
                            Submit your referral details and supporting information for client or service introductions verified by Open School Education.
                        </p>
                    </div>

                    {{-- Brand Logo Container --}}
                    <div class="shrink-0 rounded-2xl border border-white/15 bg-white/95 p-3 shadow-sm">
                        <img
                            src="{{ asset('logo.png') }}"
                            alt="Open School Education Logo"
                            class="h-11 w-auto object-contain sm:h-12"
                        >
                    </div>
                </div>
            </div>

            {{-- Form Body --}}
            <form action="" method="POST" class="divide-y divide-slate-100 px-6 py-8 sm:px-10 sm:py-10">
                @csrf

                {{-- Section 1: Referee & Claim Details --}}
                <section aria-labelledby="section-referee" class="pb-8 sm:pb-10">
                    <div class="flex flex-col gap-1 border-b border-slate-100 pb-4">
                        <span class="text-[11px] font-bold tracking-[0.14em] text-brand-600 uppercase">
                            Step 01 · Your Details
                        </span>
                        <h2 id="section-referee" class="text-lg font-extrabold tracking-tight text-brand-950 sm:text-xl">
                            Are you claiming Referral Fees for a client/service you referred?
                        </h2>
                    </div>

                    {{-- Previous Card ID Prompt --}}
                    <div class="mt-6 rounded-2xl border border-brand-200/70 bg-brand-25/70 p-4 sm:p-5">
                        <p class="text-sm font-medium text-brand-950">
                            If you have previously received any card ID numbers from us, kindly input the relevant card ID number here.
                        </p>

                        <div class="mt-3.5 flex flex-wrap items-center gap-6">
                            <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-brand-950">
                                <input
                                    type="radio"
                                    name="has_card_id"
                                    value="yes"
                                    x-model="hasCardId"
                                    class="h-4 w-4 border-slate-300 text-brand-600 focus:ring-brand-500"
                                >
                                <span>Yes</span>
                            </label>

                            <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-brand-950">
                                <input
                                    type="radio"
                                    name="has_card_id"
                                    value="no"
                                    x-model="hasCardId"
                                    class="h-4 w-4 border-slate-300 text-brand-600 focus:ring-brand-500"
                                >
                                <span>No</span>
                            </label>
                        </div>

                        <div x-show="hasCardId === 'yes'" x-transition x-cloak class="mt-4 max-w-sm">
                            <label for="card_id" class="block text-xs font-bold tracking-wide text-brand-800 uppercase">
                                Card ID Number
                            </label>
                            <input
                                id="card_id"
                                name="card_id"
                                type="text"
                                x-model="cardId"
                                placeholder="Enter your Card ID number"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-brand-950 shadow-2xs outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>
                    </div>

                    {{-- Referee Contact & Address Fields --}}
                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label for="referee_first_name" class="block text-xs font-bold text-slate-700">
                                Referee First Name <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="referee_first_name"
                                name="referee_first_name"
                                type="text"
                                required
                                x-model="refereeFirstName"
                                placeholder="Referee First Name"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>

                        <div>
                            <label for="referee_last_name" class="block text-xs font-bold text-slate-700">
                                Referee Last Name <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="referee_last_name"
                                name="referee_last_name"
                                type="text"
                                required
                                x-model="refereeLastName"
                                placeholder="Referee Last Name"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-slate-700">
                                Phone / Mobile <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="phone"
                                name="phone"
                                type="number"
                                required
                                x-model="phone"
                                placeholder="Referee Last Name"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700">
                                Email Address <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                required
                                x-model="email"
                                placeholder="you@example.com"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <label for="claiming_amount" class="block text-xs font-bold text-slate-700">
                                Claiming Amount <span class="text-brand-600">*</span>
                            </label>
                            <div class="relative mt-1.5">
                                <span class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 font-mono text-sm font-bold text-slate-400">$</span>
                                <input
                                    id="claiming_amount"
                                    name="claiming_amount"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    required
                                    x-model="claimingAmount"
                                    placeholder="0.00"
                                    class="w-full rounded-xl border border-slate-200 bg-brand-25/30 py-2.5 pr-3.5 pl-8 font-mono text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="address" class="block text-xs font-bold text-slate-700">
                                Address <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="address"
                                name="address"
                                type="text"
                                required
                                x-model="address"
                                placeholder="Street address"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>

                        <div>
                            <label for="city" class="block text-xs font-bold text-slate-700">
                                City / Suburb <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="city"
                                name="city"
                                type="text"
                                required
                                x-model="city"
                                placeholder="City or suburb"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label for="abn" class="block text-xs font-bold text-slate-700">
                                ABN Number <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="abn"
                                name="abn"
                                type="text"
                                required
                                x-model="abn"
                                placeholder="11-digit ABN"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 font-mono text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>

                        <div>
                            <label for="state" class="block text-xs font-bold text-slate-700">
                                State / Territory <span class="text-brand-600">*</span>
                            </label>
                            <select
                                id="state"
                                name="state"
                                required
                                x-model="state"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                                <option value="">- Select State -</option>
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

                        <div>
                            <label for="postcode" class="block text-xs font-bold text-slate-700">
                                Postcode <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="postcode"
                                name="postcode"
                                type="text"
                                required
                                x-model="postcode"
                                placeholder="Postcode"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 font-mono text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>
                    </div>
                </section>

                {{-- Section 2: Referred Client Details --}}
                <section aria-labelledby="section-referred" class="py-8 sm:py-10">
                    <div class="flex flex-col gap-1 border-b border-slate-100 pb-4">
                        <span class="text-[11px] font-bold tracking-[0.14em] text-brand-600 uppercase">
                            Step 02 · Referred Client
                        </span>
                        <h2 id="section-referred" class="text-lg font-extrabold tracking-tight text-brand-950 sm:text-xl">
                            Person You Referred — Please Include His/Her Details To Claim Commission
                        </h2>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label for="referred_client_name" class="block text-xs font-bold text-slate-700">
                                Referred Client Name <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="referred_client_name"
                                name="referred_client_name"
                                type="text"
                                required
                                x-model="referredClientName"
                                placeholder="Full name of referred client"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>

                        <div>
                            <label for="referred_client_email" class="block text-xs font-bold text-slate-700">
                                Email Address <span class="text-brand-600">*</span>
                            </label>
                            <input
                                id="referred_client_email"
                                name="referred_client_email"
                                type="email"
                                required
                                x-model="referredClientEmail"
                                placeholder="client@example.com"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>

                        <div>
                            <label for="date_referred" class="block text-xs font-bold text-slate-700">
                                Date You Referred To
                            </label>
                            <input
                                id="date_referred"
                                name="date_referred"
                                type="date"
                                x-model="dateReferred"
                                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            >
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="consultant_name" class="block text-xs font-bold text-slate-700">
                            Name of Your Open School Education RPL Consultant <span class="text-brand-600">*</span>
                        </label>
                        <input
                            id="consultant_name"
                            name="consultant_name"
                            type="text"
                            required
                            x-model="consultantName"
                            placeholder="Your Open School Education RPL Consultant's Name"
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-brand-25/30 px-3.5 py-2.5 text-sm text-brand-950 outline-none transition placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                        >
                    </div>
                </section>

                {{-- Section 3: Acknowledgements & Submit --}}
                <section aria-labelledby="section-declarations" class="pt-8 sm:pt-10">
                    <h2 id="section-declarations" class="sr-only">Declarations and Terms</h2>

                    <div class="space-y-3 rounded-2xl border border-slate-200/80 bg-brand-25/40 p-4 sm:p-5">
                        <label class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-slate-700 sm:text-sm">
                            <input
                                type="checkbox"
                                name="agree_terms"
                                required
                                x-model="agreeTerms"
                                class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                            >
                            <span>I agree with the terms and conditions.</span>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-slate-700 sm:text-sm">
                            <input
                                type="checkbox"
                                name="acknowledge_rejection"
                                required
                                x-model="acknowledgeRejection"
                                class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                            >
                            <span>I acknowledge that if information is not verified, Open School Education may reject my claim.</span>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3 text-xs leading-relaxed text-slate-700 sm:text-sm">
                            <input
                                type="checkbox"
                                name="acknowledge_genuine"
                                required
                                x-model="acknowledgeGenuine"
                                class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                            >
                            <span>I acknowledge all information provided is genuine and can be verified based on the details submitted.</span>
                        </label>
                    </div>

                    <div class="mt-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand-600 px-8 py-3.5 text-sm font-bold text-white shadow-sm transition-all duration-200 hover:bg-brand-700 hover:shadow-md focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/25"
                        >
                            <span>Submit Claim</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </button>

                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                            <span class="h-2 w-2 rounded-full bg-secondary-500"></span>
                            Claims are reviewed against consultant &amp; client records
                        </span>
                    </div>

                    {{-- RPL Informational Footer Note --}}
                    <div class="mt-8 rounded-2xl border border-brand-100 bg-brand-50/60 p-5">
                        <div class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-brand-600"></span>
                            <p class="text-xs leading-relaxed text-slate-600 sm:text-sm">
                                <strong class="font-bold text-brand-950">About Recognition of Prior Learning (RPL):</strong>
                                RPL is an assessment process that allows you to have your prior knowledge and learning outcomes assessed and recognised by a Recognised Training Organisation (RTO). RPL offers an opportunity for you to gain formal recognition equivalent to learning outcomes of Australian Qualifications with regard to your previously acquired knowledge and experience, enabling you to track your educational and career progression[cite: 1].
                            </p>
                        </div>
                    </div>
                </section>

            </form>
        </div>

    </div>
</div>
@endsection