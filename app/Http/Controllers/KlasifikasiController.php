<?php

namespace App\Http\Controllers;

use App\Models\HasilPanen;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class KlasifikasiController extends Controller
{
    public function index()
    {
        // Tampilkan semua panen, bisa di-filter di view berdasarkan status
        $hasilPanens = HasilPanen::with('petani')->latest()->get();
        return view('klasifikasi.index', compact('hasilPanens'));
    }

    public function generate(Request $request)
    {
        if (auth()->user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak diizinkan untuk meng-generate rekomendasi. Fitur ini khusus Ketua Koperasi.'
            ], 403);
        }

        // Cari hasil panen yang belum diklasifikasi
        $unclassified = HasilPanen::whereNull('label_prioritas')->get();

        if ($unclassified->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Semua data hasil panen sudah terklasifikasi.'
            ]);
        }

        $successCount = 0;
        $failCount = 0;

        foreach ($unclassified as $item) {
            // Hitung waktu simpan hari (selisih hari dari tanggal masuk ke hari ini)
            $waktu_simpan = Carbon::parse($item->tanggal_masuk)->diffInDays(Carbon::now());
            
            // Minimal 0 hari
            if ($waktu_simpan < 0) $waktu_simpan = 0;

            try {
                // Tembak ke API Python
                $response = Http::timeout(10)->post('http://127.0.0.1:8000/predict', [
                    'nama_komoditas' => $item->nama_komoditas,
                    'jumlah_stok_kg' => (float)$item->jumlah_stok,
                    'waktu_simpan_hari' => (float)$waktu_simpan,
                    'kualitas_fisik' => (float)$item->kualitas
                ]);

                if ($response->successful()) {
                    $prediction = $response->json('prioritas_distribusi');
                    
                    // Update ke database
                    $item->update([
                        'label_prioritas' => $prediction
                    ]);
                    $successCount++;
                } else {
                    $failCount++;
                }
            } catch (\Exception $e) {
                // Koneksi ke Python API gagal (Server belum jalan / Error network)
                return response()->json([
                    'success' => false,
                    'message' => "Gagal terhubung ke API Python. Pastikan FastAPI sudah berjalan di port 8000. (Telah memproses $successCount data sebelumnya). Error: " . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'success' => true,
            'message' => "$successCount data berhasil diklasifikasi secara otomatis dengan KNN." . ($failCount > 0 ? " ($failCount data gagal)" : "")
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'label_prioritas' => 'required|in:Tinggi,Sedang,Rendah'
        ]);

        $hasilPanen = HasilPanen::findOrFail($id);
        $hasilPanen->update([
            'label_prioritas' => $request->label_prioritas
        ]);

        return redirect()->route('klasifikasi.index')->with('success', 'Label prioritas berhasil diperbarui secara manual.');
    }
}
