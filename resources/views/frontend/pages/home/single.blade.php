@extends('frontend.layouts.app')

@section('content')
<!-- ══════════ HERO + LEAD FORM ══════════ -->
<section class="relative overflow-hidden bg-neutral-950">
  <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=2000&auto=format&fit=crop" alt="Healthcare professional providing allied health support" class="absolute inset-0 h-full w-full object-cover opacity-30" />
  <div class="absolute inset-0 bg-gradient-to-br from-red-800/95 via-red-700/85 to-neutral-950/95"></div>
  <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-amber-400/20 blur-3xl"></div>
  <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-teal-400/20 blur-3xl"></div>

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
    <div class="grid gap-10 lg:grid-cols-12 lg:gap-12 items-start">

      <!-- Hero copy -->
      <div class="lg:col-span-7 text-white">
        <div class="flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-white text-red-700 px-3.5 py-1.5 text-xs font-extrabold tracking-wide shadow"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> HLT43021</span>
          <span class="inline-flex rounded-full bg-white/15 ring-1 ring-white/30 backdrop-blur px-3.5 py-1.5 text-xs font-bold">Recognition of Prior Learning • Australia</span>
          <span class="inline-flex rounded-full bg-amber-400 text-neutral-900 px-3.5 py-1.5 text-xs font-extrabold">No Classroom Study</span>
        </div>

        <h1 class="mt-6 text-4xl sm:text-5xl xl:text-[3.6rem] font-extrabold leading-[1.05] tracking-tight">Certificate IV in <span class="text-amber-300">Allied Health</span> Assistance</h1>
        <p class="mt-3 text-lg sm:text-xl font-semibold text-red-100">Turn the experience you already have into a nationally recognised qualification.</p>
        <p class="mt-4 max-w-2xl text-base sm:text-lg leading-relaxed text-neutral-100/95">Are you working 20+ hours per week providing therapeutic and program-related support to persons in health, aged-care, and disability settings, but have yet to obtain your Certificate IV in Allied Health Assistance qualification? With Recognition of Prior Learning (RPL), you can leverage your existing skills and work experience to gain this qualification via our partner RTOs, without classroom study.</p>

        <div class="mt-7 flex flex-col sm:flex-row gap-3">
          <a href="#assessment" class="inline-flex justify-center items-center gap-2 rounded-full bg-white px-7 py-3.5 text-base font-extrabold text-red-700 shadow-xl hover:bg-amber-300 hover:text-neutral-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-red-700 transition min-h-[52px]">Your Free RPL Eligibility Check <span aria-hidden="true">→</span></a>
          <a href="#how-it-works" class="inline-flex justify-center items-center rounded-full bg-white/10 ring-1 ring-white/40 backdrop-blur px-7 py-3.5 text-base font-bold text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white min-h-[52px]">See How RPL Works</a>
        </div>

        <!-- Trust chips -->
        <ul class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-3 max-w-2xl">
          <li class="flex items-center gap-3 rounded-2xl bg-white/10 ring-1 ring-white/20 backdrop-blur px-4 py-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-400 text-neutral-900 text-lg font-extrabold">✓</span><span class="text-sm font-bold leading-snug">20+ hrs/week<br /><span class="font-medium text-red-100">experience</span></span></li>
          <li class="flex items-center gap-3 rounded-2xl bg-white/10 ring-1 ring-white/20 backdrop-blur px-4 py-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-400 text-neutral-900 text-lg font-extrabold">◷</span><span class="text-sm font-bold leading-snug">4–12 week<br /><span class="font-medium text-red-100">RPL process</span></span></li>
          <li class="flex items-center gap-3 rounded-2xl bg-white/10 ring-1 ring-white/20 backdrop-blur px-4 py-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-400 text-neutral-900 text-lg font-extrabold">✦</span><span class="text-sm font-bold leading-snug">No classroom<br /><span class="font-medium text-red-100">study</span></span></li>
        </ul>

        <div class="mt-8 hidden lg:block overflow-hidden rounded-3xl ring-1 ring-white/25 shadow-2xl max-w-2xl">
          <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?q=80&w=1400&auto=format&fit=crop" alt="Smiling female doctor in a modern healthcare setting" class="h-56 w-full object-cover" />
        </div>
      </div>

      <!-- Lead form -->
      <div id="assessment" class="lg:col-span-5 lg:sticky lg:top-24">
        <div class="overflow-hidden rounded-[1.75rem] bg-white shadow-2xl ring-1 ring-neutral-900/10">
          <div class="bg-neutral-50 border-b border-neutral-100 px-6 py-4">
            <div class="flex items-center justify-between gap-3">
              <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow ring-1 ring-neutral-200 text-2xl font-extrabold"><span class="text-sky-600">G</span></span>
                <div>
                  <div class="flex items-center gap-1 text-amber-500 text-sm tracking-tight" aria-label="Rated 4.9 out of 5 stars"><span>★★★★★</span><span class="ml-1 text-neutral-900 font-extrabold">4.9</span></div>
                  <p class="text-xs font-semibold text-neutral-600">Top Rated Service<br />Verified by Trustindex</p>
                </div>
              </div>
              <span class="rounded-full bg-emerald-100 text-emerald-800 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wide">Free • 40 sec</span>
            </div>
          </div>
          <div class="px-6 py-6 sm:px-7">
            <h2 class="text-xl sm:text-2xl font-extrabold leading-tight text-neutral-900">Start Your Free Personalized RPL Assessment Today!</h2>
            <p class="mt-1 font-semibold text-red-600">Advance Your Career with RPL</p>
            <form action="#" method="POST" class="mt-5 space-y-4">
              <div>
                <label for="name" class="mb-1.5 block text-sm font-bold text-neutral-800">Name <span class="text-red-600">*</span></label>
                <input id="name" name="name" type="text" required autocomplete="name" placeholder="Your full name" class="w-full rounded-xl border-neutral-300 bg-neutral-50 px-4 py-3 text-base shadow-sm ring-1 ring-neutral-200 placeholder:text-neutral-400 focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-600 min-h-[48px]" />
              </div>
              <div class="grid sm:grid-cols-2 gap-4">
                <div>
                  <label for="email" class="mb-1.5 block text-sm font-bold text-neutral-800">Email <span class="text-red-600">*</span></label>
                  <input id="email" name="email" type="email" required autocomplete="email" placeholder="you@email.com" class="w-full rounded-xl border-neutral-300 bg-neutral-50 px-4 py-3 text-base shadow-sm ring-1 ring-neutral-200 placeholder:text-neutral-400 focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-600 min-h-[48px]" />
                </div>
                <div>
                  <label for="phone" class="mb-1.5 block text-sm font-bold text-neutral-800">Phone <span class="text-red-600">*</span></label>
                  <input id="phone" name="phone" type="tel" required autocomplete="tel" placeholder="04xx xxx xxx" class="w-full rounded-xl border-neutral-300 bg-neutral-50 px-4 py-3 text-base shadow-sm ring-1 ring-neutral-200 placeholder:text-neutral-400 focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-600 min-h-[48px]" />
                </div>
              </div>
              <div>
                <label for="message" class="mb-1.5 block text-sm font-bold text-neutral-800">Message</label>
                <textarea id="message" name="message" rows="3" placeholder="Tell us about your experience…" class="w-full rounded-xl border-neutral-300 bg-neutral-50 px-4 py-3 text-base shadow-sm ring-1 ring-neutral-200 placeholder:text-neutral-400 focus:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-600"></textarea>
              </div>
              <label for="consent" class="flex cursor-pointer items-start gap-3 rounded-xl bg-neutral-50 p-3 ring-1 ring-neutral-200">
                <input id="consent" name="consent" type="checkbox" required class="mt-1 h-5 w-5 shrink-0 rounded border-neutral-300 accent-red-600 focus:ring-red-600" />
                <span class="text-[13px] leading-relaxed text-neutral-600">I understand and accept the websites terms and conditions and privacy policy. I agree that STUDYIN may contact me about the services it provides.</span>
              </label>
              <button type="submit" class="w-full rounded-xl bg-red-600 px-6 py-3.5 text-base font-extrabold text-white shadow-lg shadow-red-600/30 hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2 transition min-h-[52px]">Submit — Check My Eligibility →</button>
              <p class="text-center text-xs text-neutral-500">No obligation. Your details are used only to assess your RPL eligibility.</p>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══════════ KEY INFORMATION ══════════ -->
<section aria-labelledby="key-info-heading" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 -mt-2 py-10 sm:py-12">
  <div class="flex items-center gap-3">
    <span class="h-8 w-1.5 rounded-full bg-red-600"></span>
    <h2 id="key-info-heading" class="text-sm font-extrabold uppercase tracking-widest text-neutral-900">Key Information</h2>
  </div>
  <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200/80 border-t-4 border-red-600">
      <p class="text-xs font-extrabold uppercase tracking-widest text-red-600">Course Code</p>
      <p class="mt-2 text-2xl font-extrabold text-neutral-900">HLT43021</p>
      <a href="#overview" class="mt-3 inline-flex font-bold text-red-600 hover:text-red-700 underline underline-offset-4 py-1">View Details →</a>
    </article>
    <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200/80 border-t-4 border-teal-500">
      <p class="text-xs font-extrabold uppercase tracking-widest text-teal-700">Partner RTOs</p>
      <p class="mt-2 font-bold text-neutral-900 leading-snug">Melbourne Polytechnic <span class="text-neutral-500 font-semibold">(RTO - 3075)</span></p>
      <a href="#partners" class="mt-2 inline-flex text-sm font-semibold text-teal-700 hover:underline underline-offset-4 py-1">Other Registered Training Organisations (RTOs)</a>
    </article>
    <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200/80 border-t-4 border-amber-400">
      <p class="text-xs font-extrabold uppercase tracking-widest text-amber-600">Duration</p>
      <p class="mt-2 font-bold text-neutral-900">RPL Process: Estimated 4-12 weeks</p>
      <p class="mt-1 text-sm text-neutral-600 leading-relaxed">may vary based on specific conditions. Terms &amp; Conditions Apply.</p>
    </article>
    <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200/80 border-t-4 border-sky-500">
      <p class="text-xs font-extrabold uppercase tracking-widest text-sky-700">Study Pathways</p>
      <p class="mt-2 text-sm leading-relaxed text-neutral-700">Contact the STUDYIN admissions team or visit the institution's website for further information.</p>
      <a href="#assessment" class="mt-2 inline-flex text-sm font-bold text-sky-700 hover:underline underline-offset-4 py-1">Talk to Admissions →</a>
    </article>
  </div>
</section>

<!-- ══════════ OVERVIEW ══════════ -->
<section id="overview" class="bg-white border-y border-neutral-200/70">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
    <div class="grid lg:grid-cols-12 gap-10 items-start">
      <div class="lg:col-span-7">
        <p class="text-sm font-extrabold uppercase tracking-widest text-red-600">Overview • HLT43021</p>
        <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-neutral-900 leading-tight">Certify your Skills and Advance Your Career in <span class="text-red-600">Allied Health Assistance</span></h2>
        <p class="mt-5 text-base sm:text-lg leading-relaxed text-neutral-700">If you're already providing therapeutic and program-related support to persons, in the health, aged care, disability and any other settings where Allied Health Professionals provide services, certifying your skills with a HLT43021 – Certificate IV in Allied Health Assistance qualification can significantly enhance your career prospects.</p>
        <p class="mt-4 leading-relaxed text-neutral-600">This qualification can open doors to roles such as Diversional Therapy Assistant, Nutrition Assistant, Occupational Therapy Assistant, Physiotherapy Assistant, Speech Pathology Assistant and Therapy Assistant. These positions not only come with greater responsibilities but also offer higher pay, as many employers prefer and reward employees with recognized qualifications. By formalizing your experience through Recognition of Prior Learning (RPL), you position yourself for long-term success and advancement in this expanding sector.</p>
        <a href="#assessment" class="mt-7 inline-flex items-center gap-2 rounded-full bg-neutral-900 px-6 py-3 font-bold text-white hover:bg-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 min-h-[48px] transition">Check If You Qualify — It's Free →</a>
      </div>
      <div class="lg:col-span-5">
        <div class="overflow-hidden rounded-3xl shadow-lg ring-1 ring-neutral-200">
          <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=1400&auto=format&fit=crop" alt="Allied health professional reviewing care notes on a tablet" class="h-60 sm:h-72 w-full object-cover" />
          <div class="bg-neutral-900 px-6 py-4 flex items-center justify-between text-white"><span class="font-bold text-sm">Roles this qualification opens</span><span class="rounded-full bg-red-600 px-3 py-1 text-xs font-extrabold">6 PATHWAYS</span></div>
        </div>
      </div>
    </div>

    <!-- Roles -->
    <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <article class="group rounded-3xl bg-red-50 p-5 ring-1 ring-red-100 hover:bg-red-600 transition"><div class="flex items-start gap-4"><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-red-600 text-white text-xl group-hover:bg-white group-hover:text-red-600">🎭</span><div><h3 class="font-extrabold text-neutral-900 group-hover:text-white">Diversional Therapy Assistant</h3><p class="mt-1 text-sm text-neutral-600 group-hover:text-red-100">Program &amp; lifestyle support</p></div></div></article>
      <article class="group rounded-3xl bg-emerald-50 p-5 ring-1 ring-emerald-100 hover:bg-emerald-600 transition"><div class="flex items-start gap-4"><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-white text-xl group-hover:bg-white group-hover:text-emerald-600">🥗</span><div><h3 class="font-extrabold text-neutral-900 group-hover:text-white">Nutrition Assistant</h3><p class="mt-1 text-sm text-neutral-600 group-hover:text-emerald-100">Nutrition &amp; meal support</p></div></div></article>
      <article class="group rounded-3xl bg-sky-50 p-5 ring-1 ring-sky-100 hover:bg-sky-600 transition"><div class="flex items-start gap-4"><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-sky-600 text-white text-xl group-hover:bg-white group-hover:text-sky-600">🧩</span><div><h3 class="font-extrabold text-neutral-900 group-hover:text-white">Occupational Therapy Assistant</h3><p class="mt-1 text-sm text-neutral-600 group-hover:text-sky-100">Daily living &amp; rehab support</p></div></div></article>
      <article class="group rounded-3xl bg-amber-50 p-5 ring-1 ring-amber-100 hover:bg-amber-500 transition"><div class="flex items-start gap-4"><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-white text-xl group-hover:bg-white group-hover:text-amber-600">🏃</span><div><h3 class="font-extrabold text-neutral-900 group-hover:text-white">Physiotherapy Assistant</h3><p class="mt-1 text-sm text-neutral-600 group-hover:text-amber-100">Movement &amp; exercise support</p></div></div></article>
      <article class="group rounded-3xl bg-teal-50 p-5 ring-1 ring-teal-100 hover:bg-teal-600 transition"><div class="flex items-start gap-4"><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-teal-600 text-white text-xl group-hover:bg-white group-hover:text-teal-600">💬</span><div><h3 class="font-extrabold text-neutral-900 group-hover:text-white">Speech Pathology Assistant</h3><p class="mt-1 text-sm text-neutral-600 group-hover:text-teal-100">Communication support</p></div></div></article>
      <article class="group rounded-3xl bg-neutral-100 p-5 ring-1 ring-neutral-200 hover:bg-neutral-900 transition"><div class="flex items-start gap-4"><span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-neutral-900 text-white text-xl group-hover:bg-white group-hover:text-neutral-900">❤️</span><div><h3 class="font-extrabold text-neutral-900 group-hover:text-white">Therapy Assistant</h3><p class="mt-1 text-sm text-neutral-600 group-hover:text-neutral-300">General therapy support</p></div></div></article>
    </div>
  </div>
</section>

<!-- ══════════ ACCORDION ══════════ -->
<section class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
  <div class="text-center max-w-2xl mx-auto">
    <p class="text-sm font-extrabold uppercase tracking-widest text-red-600">Questions, Answered</p>
    <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-neutral-900">Everything you need to know about RPL</h2>
  </div>
  <div class="mt-10 space-y-4">
    <details open class="group rounded-3xl bg-white shadow-sm ring-1 ring-neutral-200 overflow-hidden">
      <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 font-extrabold text-neutral-900 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 min-h-[56px]"><span>Who can apply for RPL?</span><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-red-600 text-white font-bold group-open:rotate-180 transition">⌄</span></summary>
      <div class="border-t border-neutral-100 px-6 py-6">
        <ul class="space-y-4">
          <li class="flex gap-3"><span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700 text-sm font-extrabold">1</span><p class="text-neutral-700"><strong class="text-neutral-900">Seasoned Professionals:</strong> Individuals with extensive experience in their field but lacking a current formal qualification.</p></li>
          <li class="flex gap-3"><span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-teal-100 text-teal-800 text-sm font-extrabold">2</span><p class="text-neutral-700"><strong class="text-neutral-900">Experienced Workers:</strong> Workers who began their careers before formal qualifications became a requirement.</p></li>
          <li class="flex gap-3"><span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-800 text-sm font-extrabold">3</span><p class="text-neutral-700"><strong class="text-neutral-900">Qualification Upgraders:</strong> Professionals seeking to upgrade their qualifications by having their practical experience recognized.</p></li>
          <li class="flex gap-3"><span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sky-800 text-sm font-extrabold">4</span><p class="text-neutral-700"><strong class="text-neutral-900">Career Progressors (CPD):</strong> Employees aiming to advance in their careers by formally validating their skills.</p></li>
          <li class="flex gap-3"><span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-800 text-sm font-extrabold">5</span><p class="text-neutral-700"><strong class="text-neutral-900">Advanced Learners:</strong> Individuals looking to pursue further education who can obtain course credits by demonstrating existing expertise in the qualification units.</p></li>
        </ul>
      </div>
    </details>
    <details class="group rounded-3xl bg-white shadow-sm ring-1 ring-neutral-200 overflow-hidden">
      <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 font-extrabold text-neutral-900 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 min-h-[56px]"><span>Comprehensive Evidence for RPL in Certificate IV in Allied Health Assistance?</span><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-neutral-900 text-white font-bold group-open:rotate-180 transition">⌄</span></summary>
      <div class="border-t border-neutral-100 px-6 py-6"><p class="text-neutral-600 leading-relaxed">Your assessor will guide you on the evidence needed for your experience. Start with a free assessment and we'll outline exactly what to prepare for HLT43021.</p><a href="#assessment" class="mt-3 inline-flex font-bold text-red-600 hover:underline underline-offset-4 py-1">Start your free assessment →</a></div>
    </details>
    <details class="group rounded-3xl bg-white shadow-sm ring-1 ring-neutral-200 overflow-hidden">
      <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 font-extrabold text-neutral-900 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 min-h-[56px]"><span>Qualification Specialisations?</span><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-neutral-900 text-white font-bold group-open:rotate-180 transition">⌄</span></summary>
      <div class="border-t border-neutral-100 px-6 py-6"><p class="text-neutral-600 leading-relaxed">Specialisation options depend on your experience and the partner RTO. Complete the free assessment and the STUDYIN team will confirm the best pathway for you.</p><a href="#assessment" class="mt-3 inline-flex font-bold text-red-600 hover:underline underline-offset-4 py-1">Check your options →</a></div>
    </details>
    <details class="group rounded-3xl bg-white shadow-sm ring-1 ring-neutral-200 overflow-hidden">
      <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 font-extrabold text-neutral-900 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 min-h-[56px]"><span>What Are the Benefits of RPL?</span><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-neutral-900 text-white font-bold group-open:rotate-180 transition">⌄</span></summary>
      <div class="border-t border-neutral-100 px-6 py-6"><p class="text-neutral-600 leading-relaxed">RPL recognises the skills you already have — without classroom study. Find out what it could mean for your role and pay with a free, personalised assessment.</p><a href="#assessment" class="mt-3 inline-flex font-bold text-red-600 hover:underline underline-offset-4 py-1">Get your free assessment →</a></div>
    </details>
  </div>
</section>

<!-- ══════════ STATS ══════════ -->
<section class="bg-neutral-900 text-white overflow-hidden relative">
  <div class="absolute -top-20 right-0 h-80 w-80 rounded-full bg-red-600/30 blur-3xl"></div>
  <div class="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-teal-500/20 blur-3xl"></div>
  <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
    <div class="grid lg:grid-cols-12 gap-10 items-center">
      <div class="lg:col-span-5">
        <span class="inline-flex rounded-full bg-red-600 px-3 py-1 text-xs font-extrabold uppercase tracking-widest">Did you know?</span>
        <p class="mt-5 text-6xl sm:text-7xl font-extrabold text-amber-400">74.9%</p>
        <p class="mt-4 text-xl sm:text-2xl font-bold leading-snug">of Certificate IV in Allied Health Assistance graduates secured a new job, transitioned into more skilled roles, earned a promotion, or received higher pay after obtaining their qualification.</p>
        <a href="#assessment" class="mt-7 inline-flex rounded-full bg-white px-6 py-3 font-extrabold text-neutral-900 hover:bg-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-white min-h-[48px]">Start Your Free Check →</a>
      </div>
      <div class="lg:col-span-7 grid gap-4 sm:grid-cols-2">
        <article class="rounded-3xl bg-white text-neutral-900 p-6 shadow-xl sm:col-span-2 flex flex-col sm:flex-row items-center gap-6">
          <div class="relative shrink-0">
            <svg width="128" height="128" class="h-32 w-32 max-w-[128px] max-h-[128px] shrink-0 -rotate-90" viewBox="0 0 120 120" role="img" aria-label="30.3 percent top occupation"><circle cx="60" cy="60" r="52" fill="none" stroke="#e5e5e5" stroke-width="12"/><circle cx="60" cy="60" r="52" fill="none" stroke="#dc2626" stroke-width="12" stroke-linecap="round" stroke-dasharray="99 327"/></svg>
            <span class="absolute inset-0 flex items-center justify-center text-2xl font-extrabold">30.3</span>
          </div>
          <div class="text-center sm:text-left"><p class="text-xs font-extrabold uppercase tracking-widest text-red-600">Top Occupation</p><h3 class="mt-1 text-xl font-extrabold">Community and Personal Service Workers</h3><p class="mt-1 text-sm text-neutral-600">The leading occupation for graduates of this qualification.</p></div>
        </article>
        <div class="rounded-3xl bg-white/10 ring-1 ring-white/15 backdrop-blur p-6 sm:col-span-2">
          <h3 class="font-extrabold text-lg">Top Industries Employing Graduates</h3>
          <div class="mt-5 space-y-5">
            <div><div class="flex justify-between text-sm font-bold"><span>Health care and social assistance</span><span class="text-teal-300">26%</span></div><div class="mt-2 h-3 rounded-full bg-white/15 overflow-hidden"><div class="h-full w-[26%] rounded-full bg-gradient-to-r from-teal-400 to-emerald-400"></div></div></div>
            <div><div class="flex justify-between text-sm font-bold"><span>Professional, scientific and technical services</span><span class="text-sky-300">8%</span></div><div class="mt-2 h-3 rounded-full bg-white/15 overflow-hidden"><div class="h-full w-[8%] rounded-full bg-gradient-to-r from-sky-400 to-blue-500"></div></div></div>
            <div><div class="flex justify-between text-sm font-bold"><span>Construction</span><span class="text-amber-300">7%</span></div><div class="mt-2 h-3 rounded-full bg-white/15 overflow-hidden"><div class="h-full w-[7%] rounded-full bg-gradient-to-r from-amber-400 to-orange-500"></div></div></div>
          </div>
          <div class="mt-6 grid grid-cols-3 gap-3 text-center">
            <div class="rounded-2xl bg-white text-neutral-900 py-3"><p class="text-xl font-extrabold text-teal-600">26%</p><p class="text-[11px] font-bold text-neutral-500 px-1">Health care</p></div>
            <div class="rounded-2xl bg-white text-neutral-900 py-3"><p class="text-xl font-extrabold text-sky-600">8%</p><p class="text-[11px] font-bold text-neutral-500 px-1">Professional</p></div>
            <div class="rounded-2xl bg-white text-neutral-900 py-3"><p class="text-xl font-extrabold text-amber-600">7%</p><p class="text-[11px] font-bold text-neutral-500 px-1">Construction</p></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ E-BOOK ══════════ -->
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
  <div class="overflow-hidden rounded-[2rem] bg-gradient-to-br from-neutral-900 via-neutral-800 to-teal-950 text-white shadow-2xl">
    <div class="grid lg:grid-cols-2">
      <div class="relative flex items-center justify-center p-10 sm:p-14 bg-gradient-to-br from-teal-600/30 to-transparent">
        <div class="relative w-56 sm:w-64 rotate-[-4deg] hover:rotate-0 transition duration-300">
          <div class="absolute inset-0 translate-x-4 translate-y-3 rounded-r-2xl rounded-l-md bg-neutral-700"></div>
          <div class="relative rounded-r-2xl rounded-l-md bg-white text-neutral-900 shadow-2xl overflow-hidden ring-1 ring-black/10">
            <div class="bg-red-600 px-5 py-3 text-white"><p class="text-[10px] font-extrabold tracking-widest">STUDYIN • COMPREHENSIVE GUIDE</p></div>
            <div class="px-5 py-6">
              <p class="text-xs font-extrabold tracking-widest text-teal-700">TRANSFORMING CAREERS</p>
              <p class="mt-2 text-4xl font-extrabold leading-none">THE RPL<br />WAY</p>
              <div class="mt-5 h-28 rounded-xl bg-gradient-to-br from-sky-400 via-teal-400 to-amber-300 flex items-end justify-center overflow-hidden"><span class="text-5xl pb-2">🧍</span></div>
              <div class="mt-5 flex items-end justify-between"><p class="text-[11px] font-semibold text-neutral-500 leading-snug">A comprehensive guide to<br />Recognition of Prior Learning</p><p class="text-right"><span class="block text-3xl font-extrabold text-red-600">12</span><span class="text-[10px] font-extrabold tracking-widest text-neutral-500">TOPICS</span></p></div>
            </div>
          </div>
        </div>
      </div>
      <div class="p-8 sm:p-12 lg:p-14 flex flex-col justify-center">
        <span class="inline-flex w-fit rounded-full bg-amber-400 px-3 py-1 text-xs font-extrabold text-neutral-900 uppercase tracking-wide">Free E-book</span>
        <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold leading-tight">Discover the Full Potential of RPL</h2>
        <p class="mt-2 text-lg font-bold text-teal-300">Master Recognition of Prior Learning with Our Comprehensive Guide</p>
        <p class="mt-4 leading-relaxed text-neutral-300">Unlock the secrets to accelerating your professional development through Recognition of Prior Learning (RPL). Our detailed e-book explains how RPL can transform your existing skills and experiences into valuable, nationally recognized qualifications. Whether you're aiming to advance in your current field or explore new career opportunities, this guide provides all the tools you need.</p>
        <ul class="mt-5 flex flex-wrap gap-2 text-sm font-bold"><li class="rounded-full bg-white/10 ring-1 ring-white/20 px-3 py-1.5">✓ 12 Topics</li><li class="rounded-full bg-white/10 ring-1 ring-white/20 px-3 py-1.5">✓ Step-by-step RPL</li><li class="rounded-full bg-white/10 ring-1 ring-white/20 px-3 py-1.5">✓ Evidence checklists</li></ul>
        <a href="#assessment" class="mt-7 inline-flex w-fit items-center gap-2 rounded-full bg-red-600 px-7 py-3.5 font-extrabold text-white shadow-lg shadow-red-900/40 hover:bg-red-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-white min-h-[52px]">⬇ Download Our Free E-book</a>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ HOW RPL WORKS ══════════ -->
<section id="how-it-works" class="bg-white border-y border-neutral-200/70">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
    <div class="text-center max-w-3xl mx-auto">
      <p class="text-sm font-extrabold uppercase tracking-widest text-red-600">Simple Process</p>
      <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-neutral-900">How <span class="text-red-600">RPL</span> Works?</h2>
      <p class="mt-3 font-bold text-neutral-800">All qualifications are awarded by Registered Training Organisations (RTOs) in Australia</p>
      <p class="mt-3 text-neutral-600 leading-relaxed">Our expertly crafted RPL process is designed to seamlessly transform your professional experience and prior learning into nationally recognized qualifications, ensuring a smooth and efficient pathway to formal certification.</p>
    </div>
    <ol class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4 list-none p-0">
      <li class="relative rounded-3xl bg-red-50 p-6 pt-8 ring-1 ring-red-100"><span class="absolute -top-4 left-6 flex h-10 w-10 items-center justify-center rounded-full bg-red-600 text-white font-extrabold shadow-lg">1</span><span class="text-3xl">📋</span><h3 class="mt-3 font-extrabold text-neutral-900 leading-snug">Free RPL Skill Assessment</h3><p class="mt-2 text-sm text-neutral-600 leading-relaxed">Start Your RPL Journey with a 40-Second Skills Check</p><span class="mt-4 block h-1.5 rounded-full bg-red-600"></span></li>
      <li class="relative rounded-3xl bg-amber-50 p-6 pt-8 ring-1 ring-amber-100"><span class="absolute -top-4 left-6 flex h-10 w-10 items-center justify-center rounded-full bg-amber-500 text-white font-extrabold shadow-lg">2</span><span class="text-3xl">🗂️</span><h3 class="mt-3 font-extrabold text-neutral-900 leading-snug">Build Your Experience Portfolio</h3><p class="mt-2 text-sm text-neutral-600 leading-relaxed">Document Your Professional Achievements</p><span class="mt-4 block h-1.5 rounded-full bg-amber-500"></span></li>
      <li class="relative rounded-3xl bg-sky-50 p-6 pt-8 ring-1 ring-sky-100"><span class="absolute -top-4 left-6 flex h-10 w-10 items-center justify-center rounded-full bg-sky-600 text-white font-extrabold shadow-lg">3</span><span class="text-3xl">🔍</span><h3 class="mt-3 font-extrabold text-neutral-900 leading-snug">Review By The RTO</h3><p class="mt-2 text-sm text-neutral-600 leading-relaxed">Validate Your Expertise by Experts</p><span class="mt-4 block h-1.5 rounded-full bg-sky-600"></span></li>
      <li class="relative rounded-3xl bg-emerald-50 p-6 pt-8 ring-1 ring-emerald-100"><span class="absolute -top-4 left-6 flex h-10 w-10 items-center justify-center rounded-full bg-emerald-600 text-white font-extrabold shadow-lg">4</span><span class="text-3xl">🎓</span><h3 class="mt-3 font-extrabold text-neutral-900 leading-snug">Achieve Your Certification</h3><p class="mt-2 text-sm text-neutral-600 leading-relaxed">Celebrate Your Success and Receive Your Certification</p><span class="mt-4 block h-1.5 rounded-full bg-emerald-600"></span></li>
    </ol>
  </div>
</section>

<!-- ══════════ RED CTA BAND ══════════ -->
<section class="bg-red-700">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="grid lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-5">
        <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?q=80&w=1400&auto=format&fit=crop" alt="Healthcare worker in scrubs smiling" class="h-64 sm:h-72 w-full object-cover rounded-3xl shadow-2xl ring-4 ring-white/20" />
      </div>
      <div class="lg:col-span-7 text-white text-center lg:text-left">
        <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight">Want to learn more or ready to take the next steps?</h2>
        <p class="mt-3 text-lg text-red-100">Why not complete our simple eligibility check</p>
        <a href="#assessment" class="mt-6 inline-flex rounded-full bg-white px-8 py-3.5 font-extrabold text-red-700 shadow-xl hover:bg-amber-300 hover:text-neutral-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-white min-h-[52px] items-center">Apply Now →</a>
      </div>
    </div>
  </div>
</section>

<!-- ══════════ CAREER PATHWAYS ══════════ -->
<section id="pathways" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
  <div class="text-center max-w-3xl mx-auto">
    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-neutral-900">Further RPL Qualifications <span class="text-red-600">(Career Pathways)</span></h2>
    <p class="mt-4 text-neutral-600 leading-relaxed">Gaining a Certificate III in Individual Support can also be a stepping stone to more specialized roles and can open up opportunities for professional development and career pathways.</p>
  </div>
  <div class="mt-10 overflow-hidden rounded-[2rem] relative shadow-xl">
    <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=1800&auto=format&fit=crop" alt="Health and community services team at work" class="absolute inset-0 h-full w-full object-cover" />
    <div class="absolute inset-0 bg-gradient-to-r from-neutral-950/90 via-neutral-900/80 to-red-900/70"></div>
    <div class="relative px-6 py-10 sm:px-10 text-center text-white">
      <h3 class="text-2xl sm:text-3xl font-extrabold">Explore Other Health and Community Services Qualifications</h3>
      <p class="mt-2 text-neutral-200">One qualification can open many doors — explore where your experience could take you next.</p>
    </div>
  </div>
  <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <a href="#assessment" class="block rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200 hover:shadow-lg hover:ring-red-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 transition"><span class="text-3xl">👵</span><h3 class="mt-3 font-extrabold text-neutral-900">Aged Care and Disability Support</h3><p class="mt-1 text-sm font-bold text-red-600">Explore pathway →</p></a>
    <a href="#assessment" class="block rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200 hover:shadow-lg hover:ring-teal-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 transition"><span class="text-3xl">🤝</span><h3 class="mt-3 font-extrabold text-neutral-900">Community Services</h3><p class="mt-1 text-sm font-bold text-teal-700">Explore pathway →</p></a>
    <a href="#assessment" class="block rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200 hover:shadow-lg hover:ring-amber-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 transition"><span class="text-3xl">🧒</span><h3 class="mt-3 font-extrabold text-neutral-900">Early Childhood and Youth Care</h3><p class="mt-1 text-sm font-bold text-amber-600">Explore pathway →</p></a>
    <a href="#assessment" class="block rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200 hover:shadow-lg hover:ring-sky-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 transition"><span class="text-3xl">🧠</span><h3 class="mt-3 font-extrabold text-neutral-900">Mental Health and Counseling</h3><p class="mt-1 text-sm font-bold text-sky-700">Explore pathway →</p></a>
    <a href="#assessment" class="block rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200 hover:shadow-lg hover:ring-emerald-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 transition"><span class="text-3xl">🏥</span><h3 class="mt-3 font-extrabold text-neutral-900">Health Administration and Assistance</h3><p class="mt-1 text-sm font-bold text-emerald-700">Explore pathway →</p></a>
    <a href="#assessment" class="block rounded-3xl bg-white p-6 shadow-sm ring-1 ring-neutral-200 hover:shadow-lg hover:ring-red-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 transition"><span class="text-3xl">🌿</span><h3 class="mt-3 font-extrabold text-neutral-900">Leisure and Health</h3><p class="mt-1 text-sm font-bold text-red-600">Explore pathway →</p></a>
  </div>
</section>

<!-- ══════════ REVIEWS ══════════ -->
<section id="reviews" class="bg-white border-y border-neutral-200/70">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
    <p class="text-sm font-extrabold uppercase tracking-widest text-red-600">Real-Life Success Stories</p>
    <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-neutral-900">How <span class="text-red-600">RPL</span> Transformed Our Client's <span class="text-red-600">Careers</span></h2>
    <p class="mt-4 max-w-4xl text-neutral-600 leading-relaxed">Meet the professionals whose careers have been revolutionized by RPL. In their own words, our clients share their RPL journey from experience to recognized qualifications, demonstrating the profound impact that our tailored RPL process has on their lives. Each story is a unique testament to the professional and professional growth facilitated by turning their hard-earned skills into official credentials.</p>

    <div class="mt-8 flex flex-col items-center rounded-3xl bg-neutral-50 ring-1 ring-neutral-200 px-6 py-6 text-center w-fit mx-auto sm:mx-0">
      <p class="text-sm font-extrabold tracking-widest text-neutral-900">EXCELLENT</p>
      <p class="mt-1 text-2xl text-amber-500 tracking-tight" aria-label="5 out of 5 stars">★★★★★</p>
      <p class="mt-1 text-sm text-neutral-600">Based on <strong class="text-neutral-900">337 reviews</strong></p>
      <p class="mt-1 text-xl font-bold"><span class="text-sky-600">G</span><span class="text-red-600">o</span><span class="text-amber-500">o</span><span class="text-sky-600">g</span><span class="text-emerald-600">l</span><span class="text-red-600">e</span></p>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
      <article class="rounded-3xl bg-white p-6 shadow-md ring-1 ring-neutral-200 border-t-4 border-red-500 flex flex-col">
        <div class="flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-full bg-neutral-800 text-white font-extrabold overflow-hidden"><img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop" alt="" class="h-full w-full object-cover" /></span><div><h3 class="font-extrabold text-sm text-neutral-900 leading-tight">Kazi Adnan Mostafa</h3><p class="text-xs text-neutral-500">1 month ago • Google</p></div></div>
        <p class="mt-3 text-amber-500" aria-label="5 stars">★★★★★</p>
        <p class="mt-2 text-sm leading-relaxed text-neutral-700">Sheryl is amazing, she get things rolling very efficiently and always guided when needed any help.</p>
      </article>
      <article class="rounded-3xl bg-white p-6 shadow-md ring-1 ring-neutral-200 border-t-4 border-purple-500 flex flex-col">
        <div class="flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-full bg-purple-600 text-white font-extrabold">M</span><div><h3 class="font-extrabold text-sm text-neutral-900 leading-tight">Michel Avatar</h3><p class="text-xs text-neutral-500">1 month ago • Google</p></div></div>
        <p class="mt-3 text-amber-500" aria-label="5 stars">★★★★★</p>
        <p class="mt-2 text-sm leading-relaxed text-neutral-700">Very happy to enlist the support of this amazing organization to accomplish my learning journey</p>
      </article>
      <article class="rounded-3xl bg-white p-6 shadow-md ring-1 ring-neutral-200 border-t-4 border-teal-500 flex flex-col">
        <div class="flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-full bg-teal-600 text-white font-extrabold">M</span><div><h3 class="font-extrabold text-sm text-neutral-900 leading-tight">Maribeth Lopez</h3><p class="text-xs text-neutral-500">2 months ago • Google</p></div></div>
        <p class="mt-3 text-amber-500" aria-label="5 stars">★★★★★</p>
        <p class="mt-2 text-sm leading-relaxed text-neutral-700">They are excellent!!! Very helpful especially Sheryl 😊</p>
      </article>
      <article class="rounded-3xl bg-white p-6 shadow-md ring-1 ring-neutral-200 border-t-4 border-rose-500 flex flex-col">
        <div class="flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-full bg-rose-600 text-white font-extrabold">R</span><div><h3 class="font-extrabold text-sm text-neutral-900 leading-tight">Ram Rai</h3><p class="text-xs text-neutral-500">2 months ago • Google</p></div></div>
        <p class="mt-3 text-amber-500" aria-label="5 stars">★★★★★</p>
        <p class="mt-2 text-sm leading-relaxed text-neutral-700">I'm very happy with the service I received from this education consultancy. The team was friendly, professional, and genuinely supportiv…</p>
        <button type="button" class="mt-2 self-start text-sm font-bold text-neutral-500 hover:text-red-600 py-1">Read more</button>
      </article>
    </div>
  </div>
</section>

<!-- ══════════ FINAL CTA ══════════ -->
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
  <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-red-700 via-red-600 to-neutral-900 px-6 py-12 sm:px-12 sm:py-16 text-center text-white shadow-2xl">
    <div class="absolute -top-16 left-10 h-56 w-56 rounded-full bg-amber-400/30 blur-3xl"></div>
    <div class="absolute -bottom-16 right-10 h-56 w-56 rounded-full bg-teal-400/30 blur-3xl"></div>
    <div class="relative max-w-3xl mx-auto">
      <p class="text-2xl sm:text-3xl font-bold leading-snug">Inspired by these stories?</p>
      <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold leading-tight">Let your experience speak for itself and achieve the qualifications you deserve.</h2>
      <p class="mt-4 text-lg text-red-100">Start your Free RPL assessment today with <strong class="text-white">STUDYIN!</strong></p>
      <a href="#assessment" class="mt-8 inline-flex rounded-full bg-white px-8 py-4 font-extrabold text-red-700 shadow-xl hover:bg-amber-300 hover:text-neutral-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-white min-h-[56px] items-center">Start Your Free RPL Assessment →</a>
    </div>
  </div>
</section>

<!-- ══════════ RTO PARTNERS ══════════ -->
<section id="partners" class="bg-white border-t border-neutral-200/70">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
    <div class="text-center">
      <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-neutral-900">Our RTO Partners and Affiliates</h2>
      <p class="mt-3 text-neutral-600">All qualifications are awarded by our partner Registered Training Organisations.</p>
    </div>
    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <article class="rounded-3xl bg-neutral-50 p-6 ring-1 ring-neutral-200 text-center hover:bg-red-50 hover:ring-red-200 transition"><div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-600 text-white font-extrabold text-lg shadow">AC</div><h3 class="mt-4 font-extrabold text-neutral-900">ACCM</h3><p class="mt-1 text-sm text-neutral-600">RTO: 45886 | CRICOS: 04038J</p></article>
      <article class="rounded-3xl bg-neutral-50 p-6 ring-1 ring-neutral-200 text-center hover:bg-sky-50 hover:ring-sky-200 transition"><div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-700 text-white font-extrabold text-lg shadow">AL</div><h3 class="mt-4 font-extrabold text-neutral-900">Australian Leading Institute of Technology</h3><p class="mt-1 text-sm text-neutral-600">RTO No: 45156 | CRICOS No: 03981M</p></article>
      <article class="rounded-3xl bg-neutral-50 p-6 ring-1 ring-neutral-200 text-center hover:bg-amber-50 hover:ring-amber-200 transition"><div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-500 text-white font-extrabold text-lg shadow">BC</div><h3 class="mt-4 font-extrabold text-neutral-900">BC Business College</h3><p class="mt-1 text-sm text-neutral-600">RTO No: 91109 | CRICOS No: 02623G</p></article>
      <article class="rounded-3xl bg-neutral-50 p-6 ring-1 ring-neutral-200 text-center hover:bg-teal-50 hover:ring-teal-200 transition"><div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-700 text-white font-extrabold text-lg shadow">MP</div><h3 class="mt-4 font-extrabold text-neutral-900">Melbourne Polytechnic</h3><p class="mt-1 text-sm text-neutral-600">RTO No: 3075 | CRICOS No: 00724G</p></article>
      <article class="rounded-3xl bg-neutral-50 p-6 ring-1 ring-neutral-200 text-center hover:bg-emerald-50 hover:ring-emerald-200 transition"><div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-600 text-white font-extrabold text-lg shadow">RE</div><h3 class="mt-4 font-extrabold text-neutral-900">REACH Community College</h3><p class="mt-1 text-sm text-neutral-600">RTO No: 40747 | CRICOS No: 03904B</p></article>
      <article class="rounded-3xl bg-neutral-50 p-6 ring-1 ring-neutral-200 text-center hover:bg-neutral-100 hover:ring-neutral-300 transition"><div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-neutral-900 text-white font-extrabold text-lg shadow">TI</div><h3 class="mt-4 font-extrabold text-neutral-900">TECHIE International College</h3><p class="mt-1 text-sm text-neutral-600">RTO No: 45380 | CRICOS No: 03815C</p></article>
    </div>
  </div>
</section>
@endsection
