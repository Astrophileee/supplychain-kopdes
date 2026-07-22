<?php

namespace App\Http\Controllers;

use App\Models\HasilPanen;
use App\Models\Petani;
use Illuminate\Http\Request;

class HasilPanenController extends Controller
{
    public function index()
    {
        $hasilPanens = HasilPanen::with('petani')->latest()->get();
        $petanis = Petani::all();
        return view('hasil-panen.index', compact('hasilPanens', 'petanis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_petani' => 'required|exists:petanis,id',
            'nama_komoditas' => 'required|string|max:255',
            'jumlah_stok' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
            'kualitas' => 'required|numeric|min:1|max:10',
        ]);

        $data = $request->all();
        $data['label_prioritas'] = null; // Reset when created

        HasilPanen::create($data);

        return redirect()->route('hasil-panen.index')->with('success', 'Data Hasil Panen berhasil ditambahkan. Silakan generate klasifikasi jika diperlukan.');
    }

    public function update(Request $request, HasilPanen $hasilPanen)
    {
        $request->validate([
            'id_petani' => 'required|exists:petanis,id',
            'nama_komoditas' => 'required|string|max:255',
            'jumlah_stok' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
            'kualitas' => 'required|numeric|min:1|max:10',
        ]);

        $data = $request->all();
        // If they edit the metrics, we should probably reset the classification to null, 
        // but for simplicity, we'll reset it so it gets re-classified.
        $data['label_prioritas'] = null;

        $hasilPanen->update($data);

        return redirect()->route('hasil-panen.index')->with('success', 'Data Hasil Panen berhasil diperbarui.');
    }

    public function destroy(HasilPanen $hasilPanen)
    {
        $hasilPanen->delete();
        return redirect()->route('hasil-panen.index')->with('success', 'Data Hasil Panen berhasil dihapus.');
    }
}
