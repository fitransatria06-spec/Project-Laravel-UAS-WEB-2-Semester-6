<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Transaksi - {{ $company }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 24px;
        }
        .header {
            border-bottom: 2px solid #0f766e;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #111827;
        }
        .header p {
            margin: 2px 0;
            font-size: 11px;
            color: #4b5563;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #111827;
            color: #ffffff;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .summary-row td {
            background-color: #f3f4f6;
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            font-size: 10px;
            color: #6b7280;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN RIWAYAT TRANSAKSI — {{ $company }}</h1>
        <p>Rekapitulasi transaksi barang keluar &amp; total nilai penjualan</p>
        <p>Dicetak pada: {{ $printedAt }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 7%;">No</th>
                <th style="width: 38%;">Nama Barang</th>
                <th style="width: 18%;">Tanggal</th>
                <th class="text-center" style="width: 14%;">Jumlah</th>
                <th class="text-right" style="width: 23%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $index => $trx)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $trx->nama_barang }}</td>
                    <td>{{ \Carbon\Carbon::parse($trx->created_at)->format('d/m/Y H:i') }}</td>
                    <td class="text-center">{{ $trx->quantity }} unit</td>
                    <td class="text-right">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data riwayat transaksi.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($transactions->count() > 0)
            <tfoot>
                <tr class="summary-row">
                    <td colspan="3" class="text-right">Total Keseluruhan</td>
                    <td class="text-center">{{ $totalUnit }} unit</td>
                    <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        Sistem Inventaris {{ $company }}
    </div>
</body>
</html>