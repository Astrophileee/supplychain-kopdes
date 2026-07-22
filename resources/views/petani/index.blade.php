@extends('layouts.app')

@section('title', 'Data Petani')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" 
     x-data="{ showModal: false, editMode: false, currentPetani: {} }"
     @open-edit-modal.window="showModal = true; editMode = true; currentPetani = $event.detail">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Data Petani</h2>
        <p class="text-slate-500 mt-1">Kelola data petani Koperasi Cisarendi.</p>
    </div>
    
    <button @click="showModal = true; editMode = false; currentPetani = {}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm shadow-emerald-600/20 flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Petani
    </button>

    {{-- MODAL TAMBAH/EDIT --}}
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" @click="showModal = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                
                <form :action="editMode ? '{{ url('petani') }}/' + currentPetani.id : '{{ route('petani.store') }}'" method="POST">
                    @csrf
                    <template x-if="editMode">
                        @method('PUT')
                    </template>
                    
                    <div class="bg-white px-6 pt-6 pb-4 sm:p-8 sm:pb-6">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-xl font-bold text-slate-800 mb-6" id="modal-title" x-text="editMode ? 'Edit Petani' : 'Tambah Petani'"></h3>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Petani</label>
                                        <input type="text" name="name" x-model="currentPetani.name" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">No. Telepon</label>
                                        <input type="text" name="no_telp" x-model="currentPetani.no_telp" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                                        <textarea name="alamat" x-model="currentPetani.alamat" rows="3" required class="w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50"></textarea>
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
        <table id="petaniTable" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-slate-600 text-sm border-b border-gray-200">
                    <th class="py-4 px-4 font-semibold w-16">No</th>
                    <th class="py-4 px-4 font-semibold">Nama Petani</th>
                    <th class="py-4 px-4 font-semibold">No. Telepon</th>
                    <th class="py-4 px-4 font-semibold">Alamat</th>
                    <th class="py-4 px-4 font-semibold w-28 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700">
                @foreach($petanis as $petani)
                <tr class="border-b border-gray-100 hover:bg-emerald-50/50 transition-colors">
                    <td class="py-3 px-4">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4 font-medium">{{ $petani->name }}</td>
                    <td class="py-3 px-4">{{ $petani->no_telp }}</td>
                    <td class="py-3 px-4 text-slate-500 truncate max-w-xs">{{ $petani->alamat }}</td>
                    <td class="py-3 px-4">
                        <div class="flex items-center justify-center gap-2">
                            <button type="button" onclick='window.dispatchEvent(new CustomEvent("open-edit-modal", { detail: @json($petani) }))' class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition-colors">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('petani.destroy', $petani->id) }}" method="POST" class="inline-block delete-form">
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
