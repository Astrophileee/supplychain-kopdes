<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Distribusi Hasil Panen</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11pt;
            color: #333333;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #059669;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #065f46;
            font-size: 16pt;
            text-transform: uppercase;
        }
        .header p {
            margin: 4px 0 0 0;
            font-size: 10pt;
            color: #4b5563;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 15px;
            font-size: 10pt;
        }
        .meta-table td {
            padding: 3px 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 9.5pt;
        }
        .data-table th, .data-table td {
            border: 1px solid #d1d5db;
            padding: 7px 9px;
            text-align: left;
        }
        .data-table th {
            background-color: #f3f4f6;
            color: #1f2937;
            font-weight: bold;
        }
        .data-table tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .footer-signature {
            margin-top: 40px;
            width: 100%;
        }
        .footer-signature td {
            vertical-align: top;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Koperasi Desa Cisarendi</h2>
        <p>Laporan Rekapitulasi Distribusi Hasil Panen</p>
        <p style="font-size: 9pt; color: #6b7280;">Jl. Raya Cisarendi No. 12, Bogor - Jawa Barat</p>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 15%;"><strong>Periode</strong></td>
            <td style="width: 2%;">:</td>
            <td>{{ \Carbon\Carbon::parse($tanggalMulai)->format('d F Y') }} s.d. {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d F Y') }}</td>
            <td style="width: 25%; text-align: right;"><strong>Tanggal Cetak:</strong></td>
            <td style="width: 20%; text-align: right;">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 12%;">Tgl Distribusi</th>
                <th style="width: 18%;">Nama Komoditas</th>
                <th style="width: 20%;">Mitra Penerima</th>
                <th style="width: 18%;">Petani Asal</th>
                <th class="text-center" style="width: 10%;">Prioritas</th>
                <th class="text-right" style="width: 17%;">Jumlah Keluar (Kg)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($distribusis as $dist)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($dist->tanggal_distribusi)->format('d/m/Y') }}</td>
                <td>{{ $dist->hasilPanen->nama_komoditas ?? '-' }}</td>
                <td>{{ $dist->mitra->name ?? '-' }}</td>
                <td>{{ $dist->hasilPanen->petani->name ?? '-' }}</td>
                <td class="text-center">{{ $dist->hasilPanen->label_prioritas ?? '-' }}</td>
                <td class="text-right font-bold">{{ number_format($dist->jumlah_keluar, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 15px; color: #9ca3af;">Tidak ada transaksi distribusi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #e5e7eb;">
                <td colspan="6" class="text-right font-bold">TOTAL DISTRIBUSI:</td>
                <td class="text-right font-bold" style="color: #065f46;">{{ number_format($totalJumlahKeluar, 0, ',', '.') }} Kg</td>
            </tr>
        </tfoot>
    </table>

    <table class="footer-signature">
        <tr>
            <td style="width: 60%;"></td>
            <td style="width: 40%; text-align: center;">
                <p>Cisarendi, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
                <p style="margin-top: -10px;">Ketua Koperasi Desa Cisarendi</p>
                <br><br><br>
                <p><strong>( .................................................. )</strong></p>
            </td>
        </tr>
    </table>

</body>
</html>
