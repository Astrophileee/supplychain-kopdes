<?php

namespace App\Http\Controllers;

use App\Models\Distribusi;
use App\Models\HasilPanen;
use App\Models\Mitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DistribusiController extends Controller
{
    public function index()
    {
        $distribusis = Distribusi::with(['hasilPanen', 'mitra', 'user'])->latest()->get();
        // Hanya ambil hasil panen yang stoknya masih ada > 0
        $hasilPanens = HasilPanen::where('jumlah_stok', '>', 0)->get();
        $mitras = Mitra::all();
        
        return view('distribusi.index', compact('distribusis', 'hasilPanens', 'mitras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_hasil_panen' => 'required|exists:hasil_panens,id',
            'id_mitra' => 'required|exists:mitras,id',
            'tanggal_distribusi' => 'required|date',
            'jumlah_keluar' => 'required|numeric|min:1',
        ]);

        try {
            DB::beginTransaction();

            $hasilPanen = HasilPanen::findOrFail($request->id_hasil_panen);

            if ($request->jumlah_keluar > $hasilPanen->jumlah_stok) {
                return back()->with('error', 'Jumlah keluar melebihi stok yang tersedia (Maksimal: ' . $hasilPanen->jumlah_stok . ' Kg).');
            }

            // Kurangi stok hasil panen
            $hasilPanen->jumlah_stok -= $request->jumlah_keluar;
            $hasilPanen->save();

            // Simpan log distribusi
            Distribusi::create([
                'id_hasil_panen' => $request->id_hasil_panen,
                'id_mitra' => $request->id_mitra,
                'id_user' => Auth::id(),
                'tanggal_distribusi' => $request->tanggal_distribusi,
                'jumlah_keluar' => $request->jumlah_keluar,
            ]);

            DB::commit();
            return redirect()->route('distribusi.index')->with('success', 'Data Distribusi berhasil ditambahkan dan stok telah dikurangi.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Distribusi $distribusi)
    {
        // Untuk update distribusi, logikanya sedikit kompleks karena kita harus 
        // mengembalikan stok lama terlebih dahulu sebelum mengurangi stok baru.
        // Demi kesederhanaan sistem, kita batasi form update agar admin tidak bisa mengubah jumlah keluar secara sembarangan,
        // namun untuk keperluan tugas ini kita asumsikan dapat diubah.
        
        $request->validate([
            'id_hasil_panen' => 'required|exists:hasil_panens,id',
            'id_mitra' => 'required|exists:mitras,id',
            'tanggal_distribusi' => 'required|date',
            'jumlah_keluar' => 'required|numeric|min:1',
        ]);

        try {
            DB::beginTransaction();

            // Kembalikan stok lama ke hasil panen yang lama
            $oldHasilPanen = HasilPanen::findOrFail($distribusi->id_hasil_panen);
            $oldHasilPanen->jumlah_stok += $distribusi->jumlah_keluar;
            $oldHasilPanen->save();

            // Cek ketersediaan stok untuk yang baru
            $newHasilPanen = HasilPanen::findOrFail($request->id_hasil_panen);
            if ($request->jumlah_keluar > $newHasilPanen->jumlah_stok) {
                DB::rollBack();
                return back()->with('error', 'Jumlah keluar melebihi stok yang tersedia pada komoditas terpilih.');
            }

            // Kurangi stok baru
            $newHasilPanen->jumlah_stok -= $request->jumlah_keluar;
            $newHasilPanen->save();

            // Update log distribusi
            $distribusi->update([
                'id_hasil_panen' => $request->id_hasil_panen,
                'id_mitra' => $request->id_mitra,
                'id_user' => Auth::id(),
                'tanggal_distribusi' => $request->tanggal_distribusi,
                'jumlah_keluar' => $request->jumlah_keluar,
            ]);

            DB::commit();
            return redirect()->route('distribusi.index')->with('success', 'Data Distribusi berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function destroy(Distribusi $distribusi)
    {
        try {
            DB::beginTransaction();

            // Kembalikan stok ke hasil panen saat dihapus
            $hasilPanen = HasilPanen::find($distribusi->id_hasil_panen);
            if ($hasilPanen) {
                $hasilPanen->jumlah_stok += $distribusi->jumlah_keluar;
                $hasilPanen->save();
            }

            $distribusi->delete();

            DB::commit();
            return redirect()->route('distribusi.index')->with('success', 'Data Distribusi berhasil dihapus dan stok telah dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus distribusi.');
        }
    }
}
