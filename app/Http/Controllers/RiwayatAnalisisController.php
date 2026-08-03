<?php

namespace App\Http\Controllers;

use App\Models\RiwayatAnalisis;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RiwayatAnalisisController extends Controller
{
    /**
     * Simpan hasil analisis (dikirim dari Alpine.js setelah user klik "Mulai Analisis").
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'jenis_motor'      => 'required|string|in:matic,kopling',
            'km_awal'          => 'required|integer|min:0',
            'km_akhir'         => 'required|integer|gte:km_awal',
            'hasil_analisis'   => 'required|array|min:1',
        ]);

        $riwayat = RiwayatAnalisis::create([
            'jenis_motor'    => $validated['jenis_motor'],
            'km_awal'        => $validated['km_awal'],
            'km_akhir'       => $validated['km_akhir'],
            'km_terpakai'    => $validated['km_akhir'] - $validated['km_awal'],
            'hasil_analisis' => $validated['hasil_analisis'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat analisis berhasil disimpan.',
            'data'    => $riwayat,
        ], 201);
    }

    /**
     * (Opsional, buat nanti) Ambil daftar riwayat, terbaru duluan.
     */
    public function index(): JsonResponse
    {
        $riwayat = RiwayatAnalisis::latest()->limit(50)->get();

        return response()->json([
            'success' => true,
            'data'    => $riwayat,
        ]);
    }
}
