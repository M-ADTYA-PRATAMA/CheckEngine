<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_analisis', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_motor', 20);            // 'matic' atau 'kopling'
            $table->unsignedInteger('km_awal');
            $table->unsignedInteger('km_akhir');
            $table->unsignedInteger('km_terpakai');         // km_akhir - km_awal
            $table->json('hasil_analisis');                 // array hasil per komponen
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_analisis');
    }
};
