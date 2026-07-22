<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Data dummy untuk dashboard
        $stats = [
            'total_petani' => \App\Models\Petani::count(),
            'total_mitra' => \App\Models\Mitra::count(),
            'total_hasil_panen' => \App\Models\HasilPanen::sum('jumlah_stok'),
            'total_distribusi' => \App\Models\Distribusi::sum('jumlah_keluar')
        ];
        
        return view('dashboard', compact('stats'));
    }
}
