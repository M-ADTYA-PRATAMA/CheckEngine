<section id="panelInput"
     x-data="{ visible: false }" @splash-done.window="visible = true"
     :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
     class="transition-all duration-700 delay-300ms ease-out bg-white border border-gray-200 rounded-2xl p-6 relative overflow-hidden shadow-xl shadow-teal-500/20 scroll-mt-24">
  <div class="absolute top-0 inset-x-0 h-0.5 bg-linear-to-r from-teal-500 to-transparent"></div>

  <div class="flex items-baseline justify-between border-b border-gray-200 pb-3 mb-5">
    <div>
      <span class="text-[10px] font-bold tracking-widest text-teal-500 uppercase font-mono">ISI DATA SESUAI KENDARAAN ANDA</span>
      <h2 class="text-lg font-bold text-gray-900 font-['Rajdhani'] mt-0.5">Input Data Kendaraan Anda</h2>
      <p class="text-xs text-gray-500 mt-1">Kilometer awal adalah acuan sejak perawatan terakhir, kilometer akhir adalah angka odometer saat ini.</p>
    </div>
  </div>

  <div class="mb-5">
    <label class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-2">Jenis Sepeda Motor</label>
    <div class="flex gap-2 max-w-xs bg-gray-100 p-1 rounded-xl border border-gray-200">
      <button type="button" @click="pilihJenisMotor('matic')" :class="jenisMotor === 'matic' ? 'bg-teal-500 text-white font-bold shadow-sm' : 'text-gray-500 hover:text-gray-900'" class="flex-1 text-center py-1.5 rounded-lg text-xs font-['Rajdhani'] tracking-wide transition-all">Matic</button>
      <button type="button" @click="pilihJenisMotor('kopling')" :class="jenisMotor === 'kopling' ? 'bg-teal-500 text-white font-bold shadow-sm' : 'text-gray-500 hover:text-gray-900'" class="flex-1 text-center py-1.5 rounded-lg text-xs font-['Rajdhani'] tracking-wide transition-all">Kopling (Manual)</button>
    </div>
  </div>

  <div class="flex gap-5 flex-wrap items-start">
    <div class="w-full sm:w-auto">
      <label class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Kilometer Awal</label>
      <div class="flex items-center gap-2 border rounded-xl px-4 py-3 transition-all sm:min-w-70"
           :class="fieldErrors.startKm ? 'bg-red-50 border-red-400 focus-within:ring-2 focus-within:ring-red-500/20' : 'bg-gray-50 border-gray-200 focus-within:border-teal-500 focus-within:ring-2 focus-within:ring-teal-500/20'">
        <input type="text" inputmode="numeric" autocomplete="off" x-model="startKm" placeholder="0" class="flex-1 bg-transparent border-none outline-none text-gray-900 font-mono font-bold text-xl w-full" />
        <span class="text-sm font-bold text-gray-400 font-['Rajdhani']">KM</span>
      </div>
      <p x-show="fieldErrors.startKm" x-cloak x-text="fieldErrors.startKm" class="text-[11px] text-red-600 mt-1.5 leading-snug max-w-70"></p>
    </div>

    <div class="w-full sm:w-auto">
      <label class="block text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Kilometer Akhir</label>
      <div class="flex items-center gap-2 border rounded-xl px-4 py-3 transition-all sm:min-w-70"
           :class="fieldErrors.endKm ? 'bg-red-50 border-red-400 focus-within:ring-2 focus-within:ring-red-500/20' : 'bg-gray-50 border-gray-200 focus-within:border-teal-500 focus-within:ring-2 focus-within:ring-teal-500/20'">
        <input type="text" inputmode="numeric" autocomplete="off" x-model="endKm" placeholder="0" class="flex-1 bg-transparent border-none outline-none text-gray-900 font-mono font-bold text-xl w-full" />
        <span class="text-sm font-bold text-gray-400 font-['Rajdhani']">KM</span>
      </div>
      <p x-show="fieldErrors.endKm" x-cloak x-text="fieldErrors.endKm" class="text-[11px] text-red-600 mt-1.5 leading-snug max-w-70"></p>
    </div>
  </div>

  <button type="button" @click="jalankanAnalisis()" class="mt-6 inline-flex items-center gap-2 bg-teal-500 hover:bg-teal-400 text-white font-bold text-sm px-5 py-2.5 rounded-xl transition-all shadow-md shadow-teal-500/20 font-['Rajdhani'] tracking-wide">
    Mulai Analisis Komponen Kendaraan →
  </button>
</section>