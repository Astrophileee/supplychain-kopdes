@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Selamat datang, {{ Auth::user()->name }}!</h2>
    <p class="text-slate-500 mt-1">Ringkasan data supply chain Kopdes Cisarendi.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    {{-- Card 1 --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl flex-shrink-0">
            <i class="fas fa-tractor"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Total Petani</p>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['total_petani'] ?? 0 }}</p>
        </div>
    </div>

    {{-- Card 2 --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-2xl flex-shrink-0">
            <i class="fas fa-handshake"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Total Mitra</p>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['total_mitra'] ?? 0 }}</p>
        </div>
    </div>

    {{-- Card 3 --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-2xl flex-shrink-0">
            <i class="fas fa-seedling"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Stok Panen (kg)</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($stats['total_hasil_panen'] ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Card 4 --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-2xl flex-shrink-0">
            <i class="fas fa-truck-fast"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500">Total Distribusi (kg)</p>
            <p class="text-2xl font-bold text-slate-800">{{ number_format($stats['total_distribusi'] ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-4">Informasi Sistem</h3>
    <p class="text-slate-600 text-sm leading-relaxed">
        Sistem Manajemen Supply Chain Hasil Panen ini digunakan untuk memantau aliran hasil panen dari petani hingga mitra distribusi. Fitur sistem cerdas KNN untuk melabelkan prioritas distribusi akan diaktifkan di tahap pengembangan selanjutnya.
    </p>
</div>
@endsection
