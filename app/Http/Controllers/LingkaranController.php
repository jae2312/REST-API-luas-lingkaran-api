<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LingkaranController extends Controller
{
    /**
     * Menghitung luas lingkaran dari query parameter 'jari'.
     */
    public function hitung(Request $request)
    {
        // 1. Ambil nilai 'jari' dari query parameter
        // Parameter POST yang Anda kirimkan akan diakses via $request->get('jari')
        $jari_jari = $request->get('jari');

        // --- 2. VALIDASI ---
        if (empty($jari_jari) || !is_numeric($jari_jari) || $jari_jari <= 0) {
            return response()->json([
                'error' => 'Input jari-jari tidak valid. Mohon masukkan angka positif.'
            ], 400); // Kode status 400 Bad Request
        }

        // 3. Rumus Luas Lingkaran: Luas = PI * r^2
        $pi = 3.14159;
        $luas = $pi * $jari_jari * $jari_jari;

        // 4. Format hasil sesuai permintaan JSON (string, 2 desimal)
        $luas_terformat = round($luas, 2);

        // 5. Kembalikan data dalam format JSON
        return response()->json([
            'Luas Lingkaran' => (string)$luas_terformat
        ], 200); // Kode status 200 OK
    }
}
