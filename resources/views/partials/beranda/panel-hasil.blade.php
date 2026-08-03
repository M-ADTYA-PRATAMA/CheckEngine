<section id="panelResult"
     x-data="{ visible: false }" @splash-done.window="visible = true"
     :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
     class="transition-all duration-700 delay-400ms ease-out bg-white border border-gray-200 rounded-2xl p-6 relative overflow-hidden shadow-xl shadow-teal-500/20 scroll-mt-20">
  <div class="absolute top-0 inset-x-0 h-0.5 bg-linear-to-r from-gray-200 to-transparent" :class="showResult ? 'from-teal-500' : 'from-gray-200'"></div>

  <div class="flex items-baseline justify-between border-b border-gray-200 pb-3 mb-4">
    <div>
      <span class="text-[10px] font-bold tracking-widest text-gray-500 uppercase font-mono" :class="showResult ? 'text-teal-500' : 'text-gray-500'">Hasil Analisis</span>
      <h2 class="text-lg font-bold text-gray-900 font-['Rajdhani'] mt-0.5">Hasil Rekomendasi Perawatan</h2>
    </div>
  </div>

  <div x-show="!showResult" class="py-12 text-center text-gray-600 text-xs">
    <span class="text-2xl block mb-2 opacity-50">⛔</span>
    Belum ada hasil analisis. Lengkapi data di atas lalu klik <strong class="text-gray-800">Mulai Analisis Komponen Kendaraan →</strong>.
  </div>

  <div x-show="showResult" x-transition>
    <div class="flex items-center gap-4 flex-wrap text-[11px] text-gray-500 font-semibold uppercase tracking-wider mb-5">
      <div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Layak Digunakan</div>
      <div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-amber-500"></span> Perlu Dicek</div>
      <div class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-red-500"></span> Perlu Diganti</div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <template x-for="res in hasilKomponen" :key="res.name">
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex flex-col justify-between gap-4">
          <div class="flex items-start justify-between gap-2">
            <div>
              <h3 class="font-bold text-gray-900 font-['Rajdhani'] text-base" x-text="res.name"></h3>
              <p class="text-[10px] text-gray-500 font-medium tracking-wide uppercase mt-0.5" x-text="res.cat"></p>
            </div>
            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full flex items-center gap-1.5"
                  :class="res.state === 'over' ? 'bg-red-100 text-red-700 border border-red-200' :
                           res.state === 'soon' ? 'bg-amber-100 text-amber-700 border border-amber-200' :
                           'bg-emerald-100 text-emerald-700 border border-emerald-200'">
              <span class="h-1.5 w-1.5 rounded-full"
                    :class="res.state === 'over' ? 'bg-red-500' : res.state === 'soon' ? 'bg-amber-500' : 'bg-emerald-500'"></span>
              <span x-text="res.state === 'over' ? 'Perlu Diganti' : res.state === 'soon' ? 'Perlu Diperiksa' : 'Layak Digunakan'"></span>
            </span>
          </div>
          <div class="w-full bg-gray-200 h-1.5 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all duration-500"
                 :style="`width: ${res.progress}%;`"
                 :class="res.state === 'over' ? 'bg-red-500' : res.state === 'soon' ? 'bg-amber-500' : 'bg-emerald-500'"></div>
          </div>
          <div class="border-t border-gray-200 pt-3 text-xs text-gray-500 space-y-1 font-sans">
            <div class="flex justify-between"><span>Interval Perawatan:</span><b class="text-gray-800 font-mono" x-text="`${fmt(res.interval)} KM`"></b></div>
            <div class="flex justify-between"><span>Total Pemakaian:</span><b class="text-gray-800 font-mono" x-text="`${fmt(res.used)} KM`"></b></div>
            <div class="pt-1 text-[11px] font-medium"
                 :class="res.state === 'over' ? 'text-red-600' : res.state === 'soon' ? 'text-amber-600' : 'text-emerald-600'">
              <span x-show="res.remaining <= 0" x-text="`Lewat ${fmt(Math.abs(res.remaining))} KM dari batas`"></span>
              <span x-show="res.remaining > 0" x-text="`${fmt(res.remaining)} KM lagi menuju jadwal`"></span>
            </div>
          </div>
        </div>
      </template>
    </div>

    <div class="mt-6 pt-5 border-t border-gray-200 flex justify-end">
      <button type="button" @click="resetData()"
              class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 hover:text-gray-900 font-bold text-sm px-5 py-2.5 rounded-xl transition-all border border-gray-300 shadow-sm font-['Rajdhani'] tracking-wide">
        <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
        Hitung Ulang (Reset Data)
      </button>
    </div>
  </div>
</section>