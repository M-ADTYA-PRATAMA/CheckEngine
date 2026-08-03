@php
    $timPengembang = [
        'fairuzhabibiee',
        '_fkrdhy',
        'm.apratamaa',
        'irawan3548',
        'alfisyaahrin_',
    ];
@endphp

<footer id="kontak" class="bg-white border-t border-gray-200 mt-12 pt-8 pb-6 scroll-mt-20">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

    <div class="text-center text-[11px] text-gray-500 mb-8">
      Hasil rekomendasi mengacu pada interval perawatan standar dan <b class="text-gray-700">tidak menggantikan pemeriksaan langsung oleh mekanik</b>.
    </div>

    <div class="border-t border-gray-200 pt-6">
      <h4 class="text-center text-[11px] font-bold text-gray-500 uppercase tracking-widest font-['Rajdhani'] mb-5">
        Tim Pengembang (Contact Person)
      </h4>

      <div class="flex flex-wrap justify-center gap-x-6 gap-y-4">
        @foreach ($timPengembang as $handle)
          <x-instagram-contact :handle="$handle" />
        @endforeach
      </div>
    </div>

    <div class="text-center text-[10px] font-medium text-gray-400 mt-6 pt-4 border-t border-gray-200">
      &copy; {{ now()->year }} CHECKENGINE. All Rights Reserved.
    </div>
  </div>
</footer>
