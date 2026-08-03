<div
  x-data="{
      show: true,
      bootText: 'Menyalakan sistem...',
      init() {
          const steps = ['Menyalakan sistem...', 'Mengecek komponen...', 'Siap digunakan!'];
          let i = 0;
          const timer = setInterval(() => {
              i++;
              if (i < steps.length) {
                  this.bootText = steps[i];
              } else {
                  clearInterval(timer);
                  setTimeout(() => {
                      this.show = false;
                      this.$dispatch('splash-done');
                  }, 400);
              }
          }, 550);
      }
  }"
  x-show="show"
  @click="show = false"
  x-transition:leave="transition ease-in-out duration-700"
  x-transition:leave-start="opacity-100 scale-100"
  x-transition:leave-end="opacity-0 scale-105"
  class="fixed inset-0 z-9999 bg-gray-50 flex flex-col items-center justify-center cursor-pointer select-none"
>
  <div class="relative flex items-center justify-center">
    <span class="absolute h-24 w-24 rounded-2xl ce-splash-ring"></span>
    <img src="{{ asset('images/ce_backlit_transparent.png') }}" alt="CHECKENGINE" class="relative h-16 w-auto ce-splash-logo">
  </div>

  <div class="mt-7 text-[11px] font-bold tracking-[0.3em] text-gray-400 uppercase font-['Rajdhani']" x-text="bootText"></div>

  <div class="mt-4 w-40 h-1 bg-gray-200 rounded-full overflow-hidden">
    <div class="h-full bg-linear-to-r from-teal-500 to-emerald-600 rounded-full ce-splash-loadbar"></div>
  </div>

  <div class="mt-8 text-[10px] text-gray-300 font-medium">klik untuk lewati</div>
</div>

<style>
  @keyframes ce-splash-pulse {
      0%, 100% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.08); opacity: 0.85; }
  }
  .ce-splash-logo { animation: ce-splash-pulse 1.4s ease-in-out infinite; }

  @keyframes ce-splash-ring-anim {
      0% { box-shadow: 0 0 0 0 rgba(20, 184, 166, 0.35); }
      100% { box-shadow: 0 0 0 26px rgba(20, 184, 166, 0); }
  }
  .ce-splash-ring { animation: ce-splash-ring-anim 1.6s ease-out infinite; }

  @keyframes ce-splash-loadbar-anim {
      0% { width: 0%; }
      100% { width: 100%; }
  }
  .ce-splash-loadbar { animation: ce-splash-loadbar-anim 1.8s ease-in-out forwards; }
</style>