<header class="bg-linear-to-b from-teal-500/10 via-transparent to-transparent border-b border-gray-200">
  <div x-data="{ visible: false }" @splash-done.window="visible = true"
       class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 text-center flex flex-col items-center">
    <span :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
          class="transition-all duration-700 ease-out text-[10px] font-bold tracking-widest text-teal-600 uppercase border border-teal-500/30 bg-teal-500/5 px-2 py-0.5 rounded">Sistem Rekomendasi Perawatan Motor Berkala</span>
    <h1 :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
        class="transition-all duration-700 delay-100ms ease-out text-2xl sm:text-3xl font-bold tracking-tight text-gray-900 font-['Rajdhani'] mt-3 max-w-xl leading-tight text-center">
      Cek komponen mana yang <span class="text-teal-500 italic">perlu diganti</span> berdasarkan kilometer.
    </h1>
    <p :class="visible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
       class="transition-all duration-700 delay-200ms ease-out text-xs sm:text-sm text-gray-600 mt-2 max-w-3xl leading-relaxed text-center">
      Pilih jenis motor, masukkan kilometer awal dan akhir biarkan sistem yang menampilkan hasilnya dengan akurat..!!
    </p>
  </div>
</header>