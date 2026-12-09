  <div
    x-data="{
      open: false,
      selected: 'en',
      languages: [
        {
          code: 'en',
          label: 'English',
          region: 'United States',
          sub: 'EN • United States',
          flag: `<svg class='w-full h-full' viewBox='0 0 32 32'><rect width='32' height='32' fill='#B22234'/><path d='M0 4h32M0 9h32M0 14h32M0 19h32M0 24h32M0 29h32' stroke='#fff' stroke-width='2.4'/><rect width='16' height='17' fill='#3C3B6E'/></svg>`
        },
        {
          code: 'bn',
          label: 'বাংলা',
          region: 'Bengali',
          sub: 'BN • বাংলাদেশ',
          flag: `<svg class='w-full h-full' viewBox='0 0 32 32'><rect width='32' height='32' fill='#006A4E'/><circle cx='14.5' cy='16' r='7.5' fill='#F42A41'/></svg>`
        },
        {
          code: 'es',
          label: 'Español',
          region: 'Spanish',
          sub: 'ES • España',
          flag: `<svg class='w-full h-full' viewBox='0 0 32 32'><rect width='32' height='32' fill='#AA151B'/><rect y='8' width='32' height='16' fill='#F1BF00'/></svg>`
        },
        {
          code: 'ar',
          label: 'العربية',
          region: 'Arabic',
          sub: 'AR • السعودية',
          flag: `<svg class='w-full h-full' viewBox='0 0 32 32'><rect width='32' height='32' fill='#006C35'/><path d='M9 14h14M11 19h10' stroke='#fff' stroke-width='2' stroke-linecap='round'/></svg>`
        }
      ],
      get current() {
        return this.languages.find(l => l.code === this.selected);
      },
      select(code) {
        this.selected = code;
        this.open = false;
      }
    }"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
    class="relative inline-block text-left"
  >
    <!-- Hidden Input (Optional: useful if placed inside a <form>) -->
    <input type="hidden" name="language" :value="selected" />

    <!-- Trigger Button -->
    <button
      type="button"
      @click="open = !open"
      aria-haspopup="listbox"
      :aria-expanded="open"
      class="group inline-flex items-center justify-between gap-3.5 min-w-[185px] bg-white hover:bg-neutral-50 text-neutral-900 px-3.5 py-2.5 rounded-2xl border border-neutral-200/90 shadow-[0_2px_10px_rgba(0,0,0,0.04)] hover:shadow-[0_4px_16px_rgba(0,0,0,0.07)] hover:border-neutral-300 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#990F0F]/20 focus:border-[#990F0F]"
    >
      <span class="flex items-center gap-3">
        <span
          x-html="current.flag"
          class="w-6 h-6 rounded-full overflow-hidden shrink-0 ring-1 ring-black/10 flex items-center justify-center"
        ></span>

        <span class="flex flex-col text-left leading-none">
          <span x-text="current.label" class="text-[13.5px] font-bold text-neutral-900"></span>
          <span x-text="current.sub" class="text-[10.5px] font-medium text-neutral-400 mt-0.5"></span>
        </span>
      </span>

      <span class="w-6 h-6 rounded-lg bg-neutral-100 group-hover:bg-neutral-200/70 flex items-center justify-center transition-colors">
        <svg
          :class="open && 'rotate-180'"
          class="w-3.5 h-3.5 text-neutral-600 transition-transform duration-200"
          fill="none"
          stroke="currentColor"
          stroke-width="2.4"
          viewBox="0 0 24 24"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
      </span>
    </button>

    <!-- Dropdown Options List -->
    <div
      x-cloak
      x-show="open"
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 -translate-y-1.5 scale-95"
      x-transition:enter-end="opacity-100 translate-y-0 scale-100"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 translate-y-0 scale-100"
      x-transition:leave-end="opacity-0 -translate-y-1.5 scale-95"
      role="listbox"
      class="absolute right-0 mt-2.5 w-64 origin-top-right bg-white/95 backdrop-blur-md rounded-2xl border border-neutral-200/80 shadow-[0_14px_38px_-6px_rgba(0,0,0,0.12)] p-1.5 z-50"
    >
      <div class="px-3 py-1.5 text-[10.5px] font-bold uppercase tracking-wider text-neutral-400">
        Select Language
      </div>

      <template x-for="lang in languages" :key="lang.code">
        <button
          type="button"
          role="option"
          :aria-selected="selected === lang.code"
          @click="select(lang.code)"
          :class="selected === lang.code ? 'bg-[#990F0F]/[0.06] text-neutral-900' : 'hover:bg-neutral-100/80 text-neutral-700'"
          class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors cursor-pointer mb-0.5 last:mb-0"
        >
          <span class="flex items-center gap-3">
            <span
              x-html="lang.flag"
              class="w-6 h-6 rounded-full overflow-hidden shrink-0 ring-1 ring-black/10"
            ></span>
            <span class="flex flex-col text-left leading-tight">
              <span
                x-text="lang.label"
                :class="selected === lang.code ? 'font-bold text-neutral-900' : 'font-semibold text-neutral-800'"
                class="text-[13.5px]"
              ></span>
              <span x-text="lang.region" class="text-[11px] font-medium text-neutral-500"></span>
            </span>
          </span>

          <span
            x-show="selected === lang.code"
            class="w-5 h-5 rounded-full bg-[#990F0F] text-white flex items-center justify-center"
          >
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
          </span>
        </button>
      </template>
    </div>
  </div>