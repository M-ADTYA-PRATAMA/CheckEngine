<nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex h-16 items-center justify-between">
      <div class="flex items-center">
        <div x-data="{ visible: false }" @splash-done.window="visible = true"
             :class="visible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-3'"
             class="transition-all duration-500 ease-out shrink-0 flex items-center gap-2">
          <img src="{{ asset('images/ce_backlit_transparent.png') }}" alt="CHECKENGINE" class="h-10 w-auto">
          <div class="font-bold text-xl tracking-tight text-gray-900 font-['Rajdhani']">CHECK<span class="text-teal-500">ENGINE</span></div>
        </div>
      </div>

      <div class="hidden sm:flex items-center gap-6">
        <button @click="document.getElementById('panelInput').scrollIntoView({ behavior: 'smooth', block: 'start' })"
                class="bg-teal-500 hover:bg-teal-400 text-white px-4 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-widest font-['Rajdhani'] transition-colors shadow-sm shadow-teal-500/20">
          Mulai Hitung
        </button>
        <button @click="document.getElementById('panelResult').scrollIntoView({ behavior: 'smooth', block: 'start' })"
                class="text-[11px] font-bold text-gray-500 hover:text-gray-900 uppercase tracking-widest font-['Rajdhani'] transition-colors flex items-center gap-1">
          Lihat Hasil
        </button>
        <button @click="document.getElementById('kontak').scrollIntoView({ behavior: 'smooth', block: 'start' })"
        class="text-[11px] font-bold text-gray-400 hover:text-gray-900 uppercase tracking-widest font-['Rajdhani'] transition-colors border-l border-gray-200 pl-6">
          Contact
        </button>
      </div>

      <div class="-mr-2 flex md:hidden">
        <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-900">
          <svg x-show="!mobileMenuOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-6">
            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <svg x-show="mobileMenuOpen" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-6">
            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <div x-show="mobileMenuOpen" x-transition class="block md:hidden bg-white border-t border-gray-200 px-4 py-4 space-y-4 shadow-xl">
    <button @click="document.getElementById('panelInput').scrollIntoView({ behavior: 'smooth', block: 'start' }); mobileMenuOpen = false;"
            class="w-full block text-center bg-teal-500 hover:bg-teal-400 text-white py-3 rounded-xl text-xs font-bold uppercase tracking-widest font-['Rajdhani'] shadow-lg shadow-teal-500/10 transition-colors">
      Mulai Hitung
    </button>
    <button @click="document.getElementById('panelResult').scrollIntoView({ behavior: 'smooth', block: 'start' }); mobileMenuOpen = false;"
            class="w-full block text-center bg-white border border-gray-200 text-gray-700 hover:text-gray-900 hover:bg-gray-50 py-3 rounded-xl text-xs font-bold uppercase tracking-widest font-['Rajdhani'] transition-colors">
      Lihat Hasil
    </button>
    <button @click="document.getElementById('kontak').scrollIntoView({ behavior: 'smooth', block: 'start' }); mobileMenuOpen = false;"
        class="w-full block text-center bg-white border border-gray-200 text-gray-700 hover:text-gray-900 hover:bg-gray-50 py-3 rounded-xl text-xs font-bold uppercase tracking-widest font-['Rajdhani'] transition-colors">
      Contact
    </button>
    <div class="text-xs text-gray-400 text-center pt-2 border-t border-gray-200">
      &copy; 2026 CHECKENGINE &bull; All Rights Reserved.
    </div>
  </div>
</nav>