<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Item - {{ $company }}</title>
    <style>
        @page { margin: 24px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #111827;
            margin: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 12px;
        }
        .title {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }
        .subtitle {
            font-size: 10px;
            color: #4b5563;
            margin: 0;
        }
        .divider {
            border: 0;
            border-top: 2px solid #d97706;
            margin: 12px 0 16px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #f3f4f6;
            color: #111827;
            font-size: 10.5px;
            font-weight: bold;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        td {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .nowrap { white-space: nowrap; }
        .footer {
            margin-top: 10px;
            font-size: 9.5px;
            color: #4b5563;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">LAPORAN DATA ITEM — {{ $company }}</div>
        <div class="subtitle">Dicetak secara otomatis oleh sistem &bull; {{ $printedAt }} WIB</div>
    </div>

    <hr class="divider">

    <table>
        <thead>
            <tr>
                <th class="center" style="width: 6%;">NO</th>
                <th style="width: 24%;">NAMA BARANG</th>
                <th class="right" style="width: 16%;">HARGA SATUAN</th>
                <th style="width: 14%;">STOK</th>
                <th style="width: 40%;">DESKRIPSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $item)
                @php
                    $namaBarang = $item->nama_barang ?? $item->nama_item ?? $item->name ?? '-';
                    $hargaSatuan = $item->harga_satuan ?? $item->harga ?? $item->price ?? 0;
                    $stokBarang = $item->stok ?? $item->stock ?? 0;
                    $deskripsiBarang = $item->deskripsi ?? $item->description ?? '-';
                @endphp
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $namaBarang }}</td>
                    <td class="right nowrap">Rp {{ number_format((float) $hargaSatuan, 0, ',', '.') }}</td>
                    <td class="nowrap">{{ $stokBarang }} Tersedia</td>
                    <td>{{ $deskripsiBarang }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="center">Belum ada data item.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Item: {{ $products->count() }} jenis barang &bull; {{ $company }}
    </div>
</body>
</html>