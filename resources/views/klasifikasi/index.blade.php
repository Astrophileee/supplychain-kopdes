@extends('layouts.app')

@section('title', 'Klasifikasi Prioritas')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" 
     x-data="{ showModal: false, currentPanen: {} }"
     @open-edit-modal.window="showModal = true; currentPanen = $event.detail">
    <div>
        <h2 class="text-2xl font-bold text-white">Klasifikasi KNN</h2>
        <p class="text-slate-400 mt-1">Generate label prioritas distribusi secara otomatis berbasis Machine Learning.</p>
    </div>
    
    @if(!Auth::user()->hasRole('admin'))
    <button id="btnGenerate" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white px-5 py-2.5 rounded-xl font-medium transition-all shadow-lg shadow-emerald-950/40 flex items-center gap-2">
        <i class="fas fa-magic"></i> Generate Klasifikasi
    </button>
    @endif

    {{-- MODAL EDIT MANUAL --}}
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" aria-hidden="true" @click="showModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-slate-900 border border-slate-800 rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                
                <form :action="'{{ url('klasifikasi') }}/' + currentPanen.id" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="bg-slate-900 px-6 pt-6 pb-4 sm:p-8 sm:pb-6">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-xl font-bold text-white mb-6" id="modal-title">Override Label Prioritas</h3>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-300 mb-1">Status Prioritas Baru</label>
                                        <select name="label_prioritas" x-model="currentPanen.label_prioritas" required class="w-full rounded-xl bg-slate-950 border-slate-800 text-slate-100 shadow-sm focus:border-emerald-500 focus:ring-emerald-500/50">
                                            <option value="Tinggi">Tinggi</option>
                                            <option value="Sedang">Sedang</option>
                                            <option value="Rendah">Rendah</option>
                                        </select>
                                    </div>
                                    <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-4 mt-4">
                                        <p class="text-xs text-emerald-300"><strong>Catatan:</strong> Mengubah label secara manual akan menimpa hasil prediksi dari Model Machine Learning (KNN).</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-slate-950/80 px-4 py-4 sm:px-8 sm:flex sm:flex-row-reverse border-t border-slate-800">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2.5 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Simpan Perubahan
                        </button>
                        <button type="button" @click="showModal = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-700 shadow-sm px-5 py-2.5 bg-slate-800 text-base font-medium text-slate-300 hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:mt-0 sm:w-auto sm:text-sm transition-colors">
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
        <table id="klasifikasiTable" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-950/60 text-slate-400 text-sm border-b border-slate-800">
                    <th class="py-4 px-4 font-semibold w-16">No</th>
                    <th class="py-4 px-4 font-semibold">Komoditas</th>
                    <th class="py-4 px-4 font-semibold">Stok (Kg)</th>
                    <th class="py-4 px-4 font-semibold">Tgl Masuk (Waktu Simpan)</th>
                    <th class="py-4 px-4 font-semibold">Kualitas</th>
                    <th class="py-4 px-4 font-semibold">Status Prioritas</th>
                    <th class="py-4 px-4 font-semibold w-20 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-300">
                @foreach($hasilPanens as $panen)
                <tr class="border-b border-slate-800/60 hover:bg-slate-800/40 transition-colors">
                    <td class="py-3.5 px-4 text-slate-400">{{ $loop->iteration }}</td>
                    <td class="py-3.5 px-4 font-semibold text-white">{{ $panen->nama_komoditas }}</td>
                    <td class="py-3.5 px-4 text-emerald-400 font-bold">{{ $panen->jumlah_stok }}</td>
                    <td class="py-3.5 px-4 text-slate-300">
                        {{ \Carbon\Carbon::parse($panen->tanggal_masuk)->format('d M Y') }}
                        <span class="text-xs text-slate-400 ml-1">({{ intval(\Carbon\Carbon::parse($panen->tanggal_masuk)->diffInDays(\Carbon\Carbon::now())) }} hari)</span>
                    </td>
                    <td class="py-3.5 px-4 text-slate-300">{{ $panen->kualitas }}</td>
                    <td class="py-3.5 px-4">
                        @if($panen->label_prioritas == 'Tinggi')
                            <span class="px-2.5 py-1 bg-red-500/10 text-red-400 border border-red-500/20 rounded-lg text-xs font-semibold"><i class="fas fa-arrow-up mr-1"></i>Tinggi</span>
                        @elseif($panen->label_prioritas == 'Sedang')
                            <span class="px-2.5 py-1 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-lg text-xs font-semibold"><i class="fas fa-minus mr-1"></i>Sedang</span>
                        @elseif($panen->label_prioritas == 'Rendah')
                            <span class="px-2.5 py-1 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-lg text-xs font-semibold"><i class="fas fa-arrow-down mr-1"></i>Rendah</span>
                        @else
                            <span class="px-2.5 py-1 bg-slate-800 text-slate-400 border border-slate-700 rounded-lg text-xs font-semibold">Menunggu Klasifikasi</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-center">
                            @if($panen->label_prioritas)
                            <button type="button" onclick='window.dispatchEvent(new CustomEvent("open-edit-modal", { detail: @json($panen) }))' class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 hover:bg-emerald-500/20 flex items-center justify-center transition-colors border border-emerald-500/20 tooltip" title="Edit Prioritas Manual">
                                <i class="fas fa-edit"></i>
                            </button>
                            @else
                            <span class="text-slate-600">-</span>
                            @endif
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $('#btnGenerate').on('click', function() {
            Swal.fire({
                title: 'Mulai Klasifikasi?',
                text: "Sistem akan menghubungkan ke Model Machine Learning untuk melabeli prioritas secara otomatis.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Generate!',
                cancelButtonText: 'Batal',
                background: '#1e293b',
                color: '#f8fafc',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch('{{ route("klasifikasi.generate") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.message)
                        }
                        return data;
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`)
                    })
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: result.value.message,
                        icon: 'success',
                        background: '#1e293b',
                        color: '#f8fafc'
                    }).then(() => {
                        window.location.reload();
                    });
                }
            });
        });
    });
</script>
@endpush
