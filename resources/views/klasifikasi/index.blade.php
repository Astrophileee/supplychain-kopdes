@extends('layouts.app')

@section('title', 'Klasifikasi Prioritas')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Klasifikasi KNN</h2>
        <p class="text-slate-500 mt-1">Generate label prioritas distribusi secara otomatis.</p>
    </div>
    
    <button id="btnGenerate" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm shadow-indigo-600/20 flex items-center gap-2">
        <i class="fas fa-magic"></i> Generate Klasifikasi
    </button>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6">
        <table id="klasifikasiTable" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-slate-600 text-sm border-b border-gray-200">
                    <th class="py-4 px-4 font-semibold w-16">No</th>
                    <th class="py-4 px-4 font-semibold">Komoditas</th>
                    <th class="py-4 px-4 font-semibold">Stok (Kg)</th>
                    <th class="py-4 px-4 font-semibold">Tgl Masuk (Waktu Simpan)</th>
                    <th class="py-4 px-4 font-semibold">Kualitas</th>
                    <th class="py-4 px-4 font-semibold">Status Prioritas</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700">
                @foreach($hasilPanens as $panen)
                <tr class="border-b border-gray-100 hover:bg-indigo-50/50 transition-colors">
                    <td class="py-3 px-4">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4 font-medium">{{ $panen->nama_komoditas }}</td>
                    <td class="py-3 px-4">{{ $panen->jumlah_stok }}</td>
                    <td class="py-3 px-4">
                        {{ \Carbon\Carbon::parse($panen->tanggal_masuk)->format('d M Y') }}
                        <span class="text-xs text-slate-400 ml-1">({{ intval(\Carbon\Carbon::parse($panen->tanggal_masuk)->diffInDays(\Carbon\Carbon::now())) }} hari)</span>
                    </td>
                    <td class="py-3 px-4">{{ $panen->kualitas }}</td>
                    <td class="py-3 px-4">
                        @if($panen->label_prioritas == 'Tinggi')
                            <span class="px-2 py-1 bg-red-100 text-red-600 rounded text-xs font-semibold"><i class="fas fa-arrow-up mr-1"></i>Tinggi</span>
                        @elseif($panen->label_prioritas == 'Sedang')
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-600 rounded text-xs font-semibold"><i class="fas fa-minus mr-1"></i>Sedang</span>
                        @elseif($panen->label_prioritas == 'Rendah')
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-600 rounded text-xs font-semibold"><i class="fas fa-arrow-down mr-1"></i>Rendah</span>
                        @else
                            <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-xs font-semibold">Menunggu Klasifikasi</span>
                        @endif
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
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Generate!',
                cancelButtonText: 'Batal',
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
                        icon: 'success'
                    }).then(() => {
                        window.location.reload();
                    });
                }
            });
        });
    });
</script>
@endpush
