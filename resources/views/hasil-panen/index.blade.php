@extends('layouts.app')

@section('title', 'Data Hasil Panen')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" 
     x-data="{ showModal: false, editMode: false, currentPanen: {} }"
     @open-edit-modal.window="showModal = true; editMode = true; currentPanen = $event.detail">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Hasil Panen</h2>
        <p class="text-slate-500 mt-1">Kelola data penerimaan hasil panen dari petani.</p>
    </div>
    
    <button @click="showModal = true; editMode = false; currentPanen = {id_petani: ''}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm shadow-emerald-600/20 flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Hasil Panen
    </button>

    {{-- MODAL TAMBAH/EDIT --}}
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" @click="showModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl w-full">
                
                <form :action="editMode ? '{{ url('hasil-panen') }}/' + currentPanen.id : '{{ route('hasil-panen.store') }}'" method="POST">
                    @csrf
                    <template x-if="editMode">
                        @method('PUT')
                    </template>
                    
                    <div class="bg-white px-6 pt-6 pb-4 sm:p-8 sm:pb-6">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-xl font-bold text-slate-800 mb-6" id="modal-title" x-text="editMode ? 'Edit Hasil Panen' : 'Tambah Hasil Panen'"></h3>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="sm:col-span-2">
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Petani</label>
                                        <select name="id_petani" x-model="currentPanen.id_petani" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50">
                                            <option value="" disabled>Pilih Petani</option>
                                            @foreach($petanis as $petani)
                                                <option value="{{ $petani->id }}">{{ $petani->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Komoditas</label>
                                        <input type="text" name="nama_komoditas" x-model="currentPanen.nama_komoditas" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50" placeholder="Misal: Padi, Jagung">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Stok (Kg)</label>
                                        <input type="number" step="0.01" name="jumlah_stok" x-model="currentPanen.jumlah_stok" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Kualitas Fisik (1-10)</label>
                                        <input type="number" step="0.1" max="10" name="kualitas" x-model="currentPanen.kualitas" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Masuk</label>
                                        <input type="date" name="tanggal_masuk" x-model="currentPanen.tanggal_masuk" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-4 sm:px-8 sm:flex sm:flex-row-reverse border-t border-gray-100">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2.5 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Simpan
                        </button>
                        <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-5 py-2.5 bg-white text-base font-medium text-slate-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6">
        <table id="panenTable" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-slate-600 text-sm border-b border-gray-200">
                    <th class="py-4 px-4 font-semibold w-16">No</th>
                    <th class="py-4 px-4 font-semibold">Komoditas</th>
                    <th class="py-4 px-4 font-semibold">Petani</th>
                    <th class="py-4 px-4 font-semibold">Stok (Kg)</th>
                    <th class="py-4 px-4 font-semibold">Tgl Masuk</th>
                    <th class="py-4 px-4 font-semibold">Kualitas</th>
                    <th class="py-4 px-4 font-semibold">Prioritas</th>
                    <th class="py-4 px-4 font-semibold w-28 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700">
                @foreach($hasilPanens as $panen)
                <tr class="border-b border-gray-100 hover:bg-emerald-50/50 transition-colors">
                    <td class="py-3 px-4">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4 font-medium">{{ $panen->nama_komoditas }}</td>
                    <td class="py-3 px-4">{{ $panen->petani->name }}</td>
                    <td class="py-3 px-4">{{ $panen->jumlah_stok }}</td>
                    <td class="py-3 px-4">{{ \Carbon\Carbon::parse($panen->tanggal_masuk)->format('d M Y') }}</td>
                    <td class="py-3 px-4">{{ $panen->kualitas }}</td>
                    <td class="py-3 px-4">
                        @if($panen->label_prioritas == 'Tinggi')
                            <span class="px-2 py-1 bg-red-100 text-red-600 rounded text-xs font-semibold">Tinggi</span>
                        @elseif($panen->label_prioritas == 'Sedang')
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-600 rounded text-xs font-semibold">Sedang</span>
                        @elseif($panen->label_prioritas == 'Rendah')
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-600 rounded text-xs font-semibold">Rendah</span>
                        @else
                            <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-xs font-semibold">Belum</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex items-center justify-center gap-2">
                            <button type="button" onclick='window.dispatchEvent(new CustomEvent("open-edit-modal", { detail: @json($panen) }))' class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('hasil-panen.destroy', $panen->id) }}" method="POST" class="inline-block delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors btn-delete">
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

@push('scripts')
@endpush
