<?php

namespace App\Http\Controllers;

use App\Models\Distribusi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function distribusi(Request $request)
    {
        $tanggalMulai = $request->get('tanggal_mulai', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = $request->get('tanggal_selesai', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $distribusis = Distribusi::with(['hasilPanen.petani', 'mitra', 'user'])
            ->whereBetween('tanggal_distribusi', [$tanggalMulai, $tanggalSelesai])
            ->orderBy('tanggal_distribusi', 'asc')
            ->get();

        $totalJumlahKeluar = $distribusis->sum('jumlah_keluar');

        return view('laporan.distribusi', compact('distribusis', 'tanggalMulai', 'tanggalSelesai', 'totalJumlahKeluar'));
    }

    public function cetakPdf(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
        ]);

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;

        $distribusis = Distribusi::with(['hasilPanen.petani', 'mitra', 'user'])
            ->whereBetween('tanggal_distribusi', [$tanggalMulai, $tanggalSelesai])
            ->orderBy('tanggal_distribusi', 'asc')
            ->get();

        $totalJumlahKeluar = $distribusis->sum('jumlah_keluar');

        $pdf = Pdf::loadView('laporan.pdf_distribusi', compact('distribusis', 'tanggalMulai', 'tanggalSelesai', 'totalJumlahKeluar'));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Laporan_Distribusi_' . $tanggalMulai . '_s.d_' . $tanggalSelesai . '.pdf';
        return $pdf->stream($filename);
    }
}
