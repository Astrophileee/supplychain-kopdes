@extends('layouts.app')

@section('title', 'Laporan Distribusi')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-white">Laporan Distribusi Hasil Panen</h2>
        <p class="text-slate-400 mt-1">Filter dan cetak laporan distribusi berdasarkan rentang waktu.</p>
    </div>
</div>

{{-- FILTER FORM CARD --}}
<div class="bg-slate-900/80 rounded-2xl p-6 shadow-xl border border-slate-800/90 mb-6">
    <form action="{{ route('laporan.distribusi') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" required class="w-full rounded-xl bg-slate-950 border-slate-800 text-slate-100 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" required class="w-full rounded-xl bg-slate-950 border-slate-800 text-slate-100 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50 text-sm">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl font-medium transition-colors shadow-lg shadow-emerald-950/40 text-sm flex items-center justify-center gap-2">
                <i class="fas fa-filter"></i> Filter
            </button>
            <a href="{{ route('laporan.distribusi.pdf', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]) }}" target="_blank" class="flex-1 bg-red-600 hover:bg-red-500 text-white px-4 py-2.5 rounded-xl font-medium transition-colors shadow-lg shadow-red-950/40 text-sm flex items-center justify-center gap-2">
                <i class="fas fa-file-pdf"></i> Cetak PDF
            </a>
        </div>
    </form>
</div>

{{-- DATA TABLE CARD --}}
<div class="bg-slate-900/80 rounded-2xl shadow-xl border border-slate-800/90 overflow-hidden">
    <div class="p-6">
        <div class="mb-4 flex items-center justify-between">
            <p class="text-sm text-slate-400">Menampilkan periode: <strong class="text-white">{{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }}</strong> s.d. <strong class="text-white">{{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }}</strong></p>
            <p class="text-sm text-slate-400">Total Distribusi: <strong class="text-emerald-400 font-bold">{{ number_format($totalJumlahKeluar, 0, ',', '.') }} Kg</strong></p>
        </div>

        <table id="laporanTable" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-950/60 text-slate-400 text-sm border-b border-slate-800">
                    <th class="py-4 px-4 font-semibold w-12">No</th>
                    <th class="py-4 px-4 font-semibold">Tgl Distribusi</th>
                    <th class="py-4 px-4 font-semibold">Komoditas</th>
                    <th class="py-4 px-4 font-semibold">Mitra Penerima</th>
                    <th class="py-4 px-4 font-semibold">Petani Asal</th>
                    <th class="py-4 px-4 font-semibold">Prioritas</th>
                    <th class="py-4 px-4 font-semibold">Jml Keluar (Kg)</th>
                    <th class="py-4 px-4 font-semibold">Petugas</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-300">
                @foreach($distribusis as $dist)
                <tr class="border-b border-slate-800/60 hover:bg-slate-800/40 transition-colors">
                    <td class="py-3.5 px-4 text-slate-400">{{ $loop->iteration }}</td>
                    <td class="py-3.5 px-4 text-slate-300">{{ \Carbon\Carbon::parse($dist->tanggal_distribusi)->format('d M Y') }}</td>
                    <td class="py-3.5 px-4 font-semibold text-white">{{ $dist->hasilPanen->nama_komoditas ?? '-' }}</td>
                    <td class="py-3.5 px-4 text-slate-300">{{ $dist->mitra->name ?? '-' }}</td>
                    <td class="py-3.5 px-4 text-slate-300">{{ $dist->hasilPanen->petani->name ?? '-' }}</td>
                    <td class="py-3.5 px-4">
                        @if(($dist->hasilPanen->label_prioritas ?? '') == 'Tinggi')
                            <span class="px-2.5 py-1 bg-red-500/10 text-red-400 border border-red-500/20 rounded-lg text-xs font-semibold">Tinggi</span>
                        @elseif(($dist->hasilPanen->label_prioritas ?? '') == 'Sedang')
                            <span class="px-2.5 py-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-lg text-xs font-semibold">Sedang</span>
                        @elseif(($dist->hasilPanen->label_prioritas ?? '') == 'Rendah')
                            <span class="px-2.5 py-1 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-lg text-xs font-semibold">Rendah</span>
                        @else
                            <span class="px-2.5 py-1 bg-slate-800 text-slate-400 border border-slate-700 rounded-lg text-xs font-semibold">-</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 font-bold text-amber-400">{{ number_format($dist->jumlah_keluar, 0, ',', '.') }}</td>
                    <td class="py-3.5 px-4 text-slate-400">{{ $dist->user->name ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
