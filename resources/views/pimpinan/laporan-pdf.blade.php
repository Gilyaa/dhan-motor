<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pimpinan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111827;
        }

        h1, h2, h3, p {
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
        }

        .header h1 {
            font-size: 22px;
            margin-bottom: 6px;
        }

        .header p {
            font-size: 12px;
            color: #6b7280;
        }

        .summary {
            width: 100%;
            margin-bottom: 24px;
        }

        .summary td {
            width: 33.33%;
            border: 1px solid #d1d5db;
            padding: 12px;
            vertical-align: top;
        }

        .summary .label {
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 6px;
        }

        .summary .value {
            font-size: 18px;
            font-weight: bold;
            color: #111827;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            margin-top: 18px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.data th,
        table.data td {
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }

        table.data th {
            background: #f3f4f6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Dashboard Pimpinan</h1>
        <p>Tanggal cetak: {{ date('d-m-Y H:i') }}</p>

        @if($startDate && $endDate)
            <p>Periode: {{ date('d-m-Y', strtotime($startDate)) }} s/d {{ date('d-m-Y', strtotime($endDate)) }}</p>
        @else
            <p>Periode: Semua Data</p>
        @endif
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Mobil</div>
                <div class="value">{{ $totalMobil }}</div>
            </td>
            <td>
                <div class="label">Total Penjualan</div>
                <div class="value">{{ $totalPenjualan }}</div>
            </td>
            <td>
                <div class="label">Total Omzet</div>
                <div class="value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Data Mobil Terbaru</div>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Merek</th>
                <th>Tipe</th>
                <th>Tahun</th>
                <th>Harga Jual</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mobilTerbaru as $index => $mobil)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $mobil->merek }}</td>
                    <td>{{ $mobil->tipe }}</td>
                    <td>{{ $mobil->tahun }}</td>
                    <td>Rp {{ number_format($mobil->harga_jual, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($mobil->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada data mobil.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">Data Penjualan Terbaru</div>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Mobil</th>
                <th>Pelanggan</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penjualanTerbaru as $index => $penjualan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $penjualan->kode_penjualan }}</td>
                    <td>{{ $penjualan->tanggal_penjualan }}</td>
                    <td>{{ $penjualan->mobil->merek ?? '-' }} {{ $penjualan->mobil->tipe ?? '' }}</td>
                    <td>{{ $penjualan->pelanggan->nama ?? '-' }}</td>
                    <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Tidak ada data penjualan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>