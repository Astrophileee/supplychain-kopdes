@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Selamat datang kembali, {{ Auth::user()->name }}! 👋</h2>
    <p class="text-slate-400 mt-1">Berikut adalah ringkasan data real-time Supply Chain Koperasi Desa Cisarendi.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    {{-- Card 1: Petani --}}
    <div class="bg-slate-900/80 rounded-2xl p-6 border border-slate-800/90 shadow-xl flex items-center gap-4 hover:border-emerald-500/30 transition-all group">
        <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center text-2xl flex-shrink-0 group-hover:scale-110 transition-transform">
            <i class="fas fa-tractor"></i>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Petani</p>
            <p class="text-2xl font-black text-white mt-0.5">{{ $stats['total_petani'] ?? 0 }}</p>
        </div>
    </div>

    {{-- Card 2: Mitra --}}
    <div class="bg-slate-900/80 rounded-2xl p-6 border border-slate-800/90 shadow-xl flex items-center gap-4 hover:border-blue-500/30 transition-all group">
        <div class="w-14 h-14 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-400 flex items-center justify-center text-2xl flex-shrink-0 group-hover:scale-110 transition-transform">
            <i class="fas fa-handshake"></i>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Mitra</p>
            <p class="text-2xl font-black text-white mt-0.5">{{ $stats['total_mitra'] ?? 0 }}</p>
        </div>
    </div>

    {{-- Card 3: Stok Panen --}}
    <div class="bg-slate-900/80 rounded-2xl p-6 border border-slate-800/90 shadow-xl flex items-center gap-4 hover:border-amber-500/30 transition-all group">
        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center text-2xl flex-shrink-0 group-hover:scale-110 transition-transform">
            <i class="fas fa-seedling"></i>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sisa Stok Panen</p>
            <p class="text-2xl font-black text-white mt-0.5">{{ number_format($stats['total_hasil_panen'] ?? 0, 0, ',', '.') }} <span class="text-sm font-normal text-slate-400">Kg</span></p>
        </div>
    </div>

    {{-- Card 4: Distribusi --}}
    <div class="bg-slate-900/80 rounded-2xl p-6 border border-slate-800/90 shadow-xl flex items-center gap-4 hover:border-purple-500/30 transition-all group">
        <div class="w-14 h-14 rounded-2xl bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center text-2xl flex-shrink-0 group-hover:scale-110 transition-transform">
            <i class="fas fa-truck-fast"></i>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Distribusi</p>
            <p class="text-2xl font-black text-white mt-0.5">{{ number_format($stats['total_distribusi'] ?? 0, 0, ',', '.') }} <span class="text-sm font-normal text-slate-400">Kg</span></p>
        </div>
    </div>
</div>

<div class="bg-slate-900/80 rounded-2xl border border-slate-800/90 shadow-xl p-6 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/5 rounded-full blur-2xl pointer-events-none"></div>
    <div class="flex items-center gap-3 mb-4">
        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center text-sm">
            <i class="fas fa-circle-info"></i>
        </div>
        <h3 class="text-lg font-bold text-white">Informasi Sistem</h3>
    </div>
    <p class="text-slate-300 text-sm leading-relaxed max-w-3xl">
        Sistem Manajemen Supply Chain Hasil Panen Koperasi Desa Cisarendi dirancang untuk memantau siklus distribusi dari penerimaan hasil panen petani hingga ke mitra distribusi. Sistem Cerdas berbasis <strong class="text-emerald-400">K-Nearest Neighbors (KNN)</strong> membantu Ketua Koperasi dalam melabelkan prioritas distribusi secara otomatis dan presisi.
    </p>
</div>
@endsection
