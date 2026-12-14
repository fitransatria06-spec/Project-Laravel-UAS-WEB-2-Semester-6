<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - CV Kesatria Bangkit</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-heading { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-orange-50/70 via-amber-50/50 to-slate-100 p-6 md:p-10 text-slate-800">
    <div class="max-w-6xl mx-auto">
        <!-- Header Banner Oren Cerah dengan Sentuhan Kuning Tipis -->
        <div class="bg-gradient-to-r from-orange-500 via-orange-400 to-amber-300 rounded-2xl p-6 md:p-8 shadow-lg text-white mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span class="uppercase tracking-widest text-xs font-semibold bg-white/25 text-white px-3 py-1 rounded-full">
                        Sistem Inventaris
                    </span>
                    <h1 class="font-heading text-2xl md:text-3xl font-bold mt-3 drop-shadow-sm">
                        Transaksi CV KESATRIA BANGKIT
                    </h1>
                    <p class="text-white/95 text-sm mt-1">
                        Input transaksi barang keluar, hitung total otomatis, dan pantau stok barang
                    </p>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-orange-700 shadow-sm transition hover:bg-orange-50">
                        <span>Table Item</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-amber-50">
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Notifikasi Sukses / Error -->
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-300 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-rose-300 bg-rose-50 px-5 py-3.5 text-sm text-rose-800 shadow-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Konten Utama Satu Halaman -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Form Input Transaksi -->
            <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-orange-100 overflow-hidden">
                <div class="bg-slate-900 text-white px-6 py-4">
                    <h2 class="font-heading text-sm font-semibold uppercase tracking-wider">
                        Input Transaksi
                    </h2>
                </div>

                <form action="{{ route('transactions.store') }}" method="POST" class="p-6 space-y-5">
                    @csrf

                    <div>
                        <label for="product_id" class="block text-sm font-semibold text-slate-700 mb-2">
                            Pilih Barang
                        </label>
                        <select name="product_id" id="product_id" required
                                class="w-full rounded-xl border border-amber-200 bg-amber-50/50 px-4 py-3 text-sm text-slate-800 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-400/30">
                            <option value="" data-harga="0" data-stok="0">-- Pilih Item --</option>
                            @foreach ($products as $product)
                                @php
                                    $itemHarga = $product->harga_satuan ?? $product->harga ?? 0;
                                @endphp
                                <option value="{{ $product->id }}"
                                        data-harga="{{ $itemHarga }}"
                                        data-stok="{{ $product->stok }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->nama_barang }} (Stok: {{ $product->stok }} | Rp {{ number_format($itemHarga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="quantity" class="block text-sm font-semibold text-slate-700">
                                Jumlah
                            </label>
                            <span id="info-stok" class="text-xs font-semibold text-teal-600 hidden">
                                Stok tersedia: <span id="stok-tersedia">0</span>
                            </span>
                        </div>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" required
                               class="w-full rounded-xl border border-amber-200 bg-amber-50/50 px-4 py-3 text-sm text-slate-800 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-400/30">
                    </div>

                    <div class="rounded-xl border border-orange-100 bg-orange-50/40 px-4 py-3.5 flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-600">Total Harga</span>
                        <span id="total-harga" class="text-base font-bold text-emerald-600">Rp 0</span>
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:opacity-95">
                        Simpan Transaksi
                    </button>
                </form>
            </div>

            <!-- Tabel Riwayat Transaksi -->
            <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-orange-100 overflow-hidden">
                <div class="bg-slate-900 text-white px-6 py-4 flex items-center justify-between gap-3">
                    <h2 class="font-heading text-sm font-semibold uppercase tracking-wider">
                        Riwayat Transaksi
                    </h2>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-300 font-medium">
                            {{ count($transactions ?? []) }} Transaksi
                        </span>
                        <a href="{{ route('transactions.pdf') }}"
                           class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-red-700">
                            <span>Simpan ke PDF</span>
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-900 text-white text-xs uppercase tracking-wider border-t border-slate-800">
                                <th class="py-3.5 px-5 font-semibold">NO</th>
                                <th class="py-3.5 px-5 font-semibold">NAMA BARANG</th>
                                <th class="py-3.5 px-5 font-semibold">JUMLAH</th>
                                <th class="py-3.5 px-5 font-semibold">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm">
                            @forelse ($transactions ?? [] as $index => $trx)
                                <tr class="hover:bg-orange-50/40 transition">
                                    <td class="py-4 px-5 text-orange-500 font-semibold">{{ $index + 1 }}</td>
                                    <td class="py-4 px-5 font-medium text-slate-900">{{ $trx->nama_barang }}</td>
                                    <td class="py-4 px-5 text-teal-600 font-medium whitespace-nowrap">{{ $trx->quantity }} unit</td>
                                    <td class="py-4 px-5 font-semibold text-emerald-600 whitespace-nowrap">
                                        Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 px-5 text-center text-slate-500">
                                        Belum ada data transaksi tersimpan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const selectProduct = document.getElementById('product_id');
        const inputQty = document.getElementById('quantity');
        const displayTotal = document.getElementById('total-harga');
        const infoStok = document.getElementById('info-stok');
        const stokTersedia = document.getElementById('stok-tersedia');

        function hitungTotal() {
            const opt = selectProduct.options[selectProduct.selectedIndex];
            const harga = opt ? (parseFloat(opt.getAttribute('data-harga')) || 0) : 0;
            const stok = opt ? (parseInt(opt.getAttribute('data-stok')) || 0) : 0;
            const qty = Math.max(0, parseInt(inputQty.value) || 0);

            if (opt && opt.value !== '') {
                infoStok.classList.remove('hidden');
                stokTersedia.textContent = stok;
                if (stok > 0) {
                    inputQty.max = stok;
                } else {
                    inputQty.removeAttribute('max');
                }
            } else {
                infoStok.classList.add('hidden');
                inputQty.removeAttribute('max');
            }

            displayTotal.textContent = 'Rp ' + (harga * qty).toLocaleString('id-ID');
        }

        selectProduct.addEventListener('change', hitungTotal);
        inputQty.addEventListener('input', hitungTotal);
        window.addEventListener('DOMContentLoaded', hitungTotal);
    </script>
</body>
</html>