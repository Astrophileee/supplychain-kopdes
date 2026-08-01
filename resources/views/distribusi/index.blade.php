@extends('layouts.app')

@section('title', 'Data Distribusi Panen')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" 
     x-data="{ showModal: false, editMode: false, currentData: {} }"
     @open-edit-modal.window="showModal = true; editMode = true; currentData = $event.detail">
    <div>
        <h2 class="text-2xl font-bold text-white">Distribusi Panen</h2>
        <p class="text-slate-400 mt-1">Kelola pencatatan keluar barang (distribusi) ke Mitra.</p>
    </div>
    
    <button @click="showModal = true; editMode = false; currentData = {id_hasil_panen: '', id_mitra: ''}" class="bg-amber-600 hover:bg-amber-500 text-white px-5 py-2.5 rounded-xl font-medium transition-all shadow-lg shadow-amber-950/40 flex items-center gap-2">
        <i class="fas fa-truck-fast"></i> Catat Distribusi
    </button>

    {{-- MODAL TAMBAH/EDIT --}}
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" aria-hidden="true" @click="showModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-slate-900 border border-slate-800 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl w-full">
                
                <form :action="editMode ? '{{ url('distribusi') }}/' + currentData.id : '{{ route('distribusi.store') }}'" method="POST">
                    @csrf
                    <template x-if="editMode">
                        @method('PUT')
                    </template>
                    
                    <div class="bg-slate-900 px-6 pt-6 pb-4 sm:p-8 sm:pb-6">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-xl font-bold text-white mb-6" id="modal-title" x-text="editMode ? 'Edit Distribusi' : 'Catat Distribusi Baru'"></h3>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="sm:col-span-2">
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Hasil Panen (Komoditas)</label>
                                        <select name="id_hasil_panen" x-model="currentData.id_hasil_panen" required class="w-full rounded-xl bg-slate-950 border-slate-800 text-slate-100 shadow-sm focus:border-amber-500 focus:ring-amber-500/50 text-sm">
                                            <option value="" disabled>Pilih Komoditas - Stok</option>
                                            @foreach($hasilPanens as $hp)
                                                <option value="{{ $hp->id }}">{{ $hp->nama_komoditas }} - Sisa Stok: {{ $hp->jumlah_stok }} Kg (Kualitas: {{ $hp->kualitas }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Mitra Tujuan</label>
                                        <select name="id_mitra" x-model="currentData.id_mitra" required class="w-full rounded-xl bg-slate-950 border-slate-800 text-slate-100 shadow-sm focus:border-amber-500 focus:ring-amber-500/50 text-sm">
                                            <option value="" disabled>Pilih Mitra</option>
                                            @foreach($mitras as $mitra)
                                                <option value="{{ $mitra->id }}">{{ $mitra->name }} - {{ $mitra->alamat }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Tgl Distribusi</label>
                                        <input type="date" name="tanggal_distribusi" x-model="currentData.tanggal_distribusi" required class="w-full rounded-xl bg-slate-950 border-slate-800 text-slate-100 shadow-sm focus:border-amber-500 focus:ring-amber-500/50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Jumlah Keluar (Kg)</label>
                                        <input type="number" step="0.01" name="jumlah_keluar" x-model="currentData.jumlah_keluar" required class="w-full rounded-xl bg-slate-950 border-slate-800 text-slate-100 shadow-sm focus:border-amber-500 focus:ring-amber-500/50">
                                    </div>
                                </div>
                                <p class="text-xs text-amber-400 mt-3 flex items-center gap-1"><i class="fas fa-circle-info"></i> Menyimpan data distribusi akan otomatis mengurangi sisa stok pada Penerimaan Panen terkait.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-slate-950/80 px-4 py-4 sm:px-8 sm:flex sm:flex-row-reverse border-t border-slate-800">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2.5 bg-amber-600 text-base font-medium text-white hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Simpan
                        </button>
                        <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-700 shadow-sm px-5 py-2.5 bg-slate-800 text-base font-medium text-slate-300 hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="bg-slate-900/80 rounded-2xl shadow-xl border border-slate-800/90 overflow-hidden">
    <div class="p-6">
        <table id="distribusiTable" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-950/60 text-slate-400 text-sm border-b border-slate-800">
                    <th class="py-4 px-4 font-semibold w-16">No</th>
                    <th class="py-4 px-4 font-semibold">Tgl Distribusi</th>
                    <th class="py-4 px-4 font-semibold">Komoditas</th>
                    <th class="py-4 px-4 font-semibold">Mitra Penerima</th>
                    <th class="py-4 px-4 font-semibold">Jml Keluar (Kg)</th>
                    <th class="py-4 px-4 font-semibold">Diproses Oleh</th>
                    <th class="py-4 px-4 font-semibold w-28 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-300">
                @foreach($distribusis as $dist)
                <tr class="border-b border-slate-800/60 hover:bg-slate-800/40 transition-colors">
                    <td class="py-3.5 px-4 text-slate-400">{{ $loop->iteration }}</td>
                    <td class="py-3.5 px-4 text-slate-300">{{ \Carbon\Carbon::parse($dist->tanggal_distribusi)->format('d M Y') }}</td>
                    <td class="py-3.5 px-4 font-semibold text-white">{{ $dist->hasilPanen->nama_komoditas ?? '-' }}</td>
                    <td class="py-3.5 px-4 text-slate-300">{{ $dist->mitra->name ?? '-' }}</td>
                    <td class="py-3.5 px-4"><span class="font-bold text-amber-400">{{ $dist->jumlah_keluar }}</span></td>
                    <td class="py-3.5 px-4 text-slate-400">{{ $dist->user->name ?? '-' }}</td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-center gap-2">
                            <button type="button" onclick='window.dispatchEvent(new CustomEvent("open-edit-modal", { detail: @json($dist) }))' class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500/20 flex items-center justify-center transition-colors border border-blue-500/20">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('distribusi.destroy', $dist->id) }}" method="POST" class="inline-block delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 flex items-center justify-center transition-colors border border-red-500/20 btn-delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
