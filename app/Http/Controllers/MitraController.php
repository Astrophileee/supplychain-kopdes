<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function index()
    {
        $mitras = Mitra::latest()->get();
        return view('mitra.index', compact('mitras'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak_mitra' => 'required|string|max:255',
        ]);

        Mitra::create($request->all());

        return redirect()->route('mitra.index')->with('success', 'Data mitra berhasil ditambahkan.');
    }

    public function update(Request $request, Mitra $mitra)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak_mitra' => 'required|string|max:255',
        ]);

        $mitra->update($request->all());

        return redirect()->route('mitra.index')->with('success', 'Data mitra berhasil diperbarui.');
    }

    public function destroy(Mitra $mitra)
    {
        $mitra->delete();
        return redirect()->route('mitra.index')->with('success', 'Data mitra berhasil dihapus.');
    }
}
