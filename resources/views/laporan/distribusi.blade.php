@extends('layouts.app')

@section('title', 'Laporan Distribusi')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Laporan Distribusi Hasil Panen</h2>
        <p class="text-slate-500 mt-1">Filter dan cetak laporan distribusi berdasarkan rentang waktu.</p>
    </div>
</div>

{{-- FILTER FORM CARD --}}
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
    <form action="{{ route('laporan.distribusi') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50 text-sm">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-medium transition-colors shadow-sm text-sm flex items-center justify-center gap-2">
                <i class="fas fa-filter"></i> Filter
            </button>
            <a href="{{ route('laporan.distribusi.pdf', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]) }}" target="_blank" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-xl font-medium transition-colors shadow-sm text-sm flex items-center justify-center gap-2">
                <i class="fas fa-file-pdf"></i> Cetak PDF
            </a>
        </div>
    </form>
</div>

{{-- DATA TABLE CARD --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6">
        <div class="mb-4 flex items-center justify-between">
            <p class="text-sm text-slate-600">Menampilkan periode: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }}</strong> s.d. <strong class="text-slate-800">{{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }}</strong></p>
            <p class="text-sm text-slate-600">Total Distribusi: <strong class="text-emerald-600 font-bold">{{ number_format($totalJumlahKeluar, 0, ',', '.') }} Kg</strong></p>
        </div>

        <table id="laporanTable" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-slate-600 text-sm border-b border-gray-200">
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
            <tbody class="text-sm text-slate-700">
                @forelse($distribusis as $dist)
                <tr class="border-b border-gray-100 hover:bg-emerald-50/50 transition-colors">
                    <td class="py-3 px-4">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4">{{ \Carbon\Carbon::parse($dist->tanggal_distribusi)->format('d M Y') }}</td>
                    <td class="py-3 px-4 font-medium">{{ $dist->hasilPanen->nama_komoditas ?? '-' }}</td>
                    <td class="py-3 px-4">{{ $dist->mitra->name ?? '-' }}</td>
                    <td class="py-3 px-4">{{ $dist->hasilPanen->petani->name ?? '-' }}</td>
                    <td class="py-3 px-4">
                        @if(($dist->hasilPanen->label_prioritas ?? '') == 'Tinggi')
                            <span class="px-2 py-0.5 bg-red-100 text-red-600 rounded text-xs font-semibold">Tinggi</span>
                        @elseif(($dist->hasilPanen->label_prioritas ?? '') == 'Sedang')
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-600 rounded text-xs font-semibold">Sedang</span>
                        @elseif(($dist->hasilPanen->label_prioritas ?? '') == 'Rendah')
                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-600 rounded text-xs font-semibold">Rendah</span>
                        @else
                            <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-xs font-semibold">-</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 font-bold text-slate-800">{{ number_format($dist->jumlah_keluar, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">{{ $dist->user->name ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-6 text-center text-slate-400">Tidak ada data distribusi pada rentang tanggal ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
