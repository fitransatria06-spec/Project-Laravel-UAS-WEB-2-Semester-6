<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Item - CV Kesatria Bangkit</title>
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
                        Table Item CV KESATRIA BANGKIT
                    </h1>
                    <p class="text-white/95 text-sm mt-1">
                        Kelola daftar produk, harga, dan ketersediaan stok barang Anda dengan mudah
                    </p>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('products.create') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-orange-700 shadow-sm transition hover:bg-orange-50">
                        <span>+ Tambah Item</span>
                    </a>

                    <a href="{{ route('transactions.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm transition hover:bg-amber-50">
                        <span>Transaksi</span>
                    </a>

                    <a href="{{ route('products.pdf') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                        <span>Simpan Sebagai Pdf</span>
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

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-300 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Item -->
        <div class="bg-white rounded-2xl shadow-sm border border-orange-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-white text-xs uppercase tracking-wider">
                            <th class="py-4 px-5 font-semibold">NO</th>
                            <th class="py-4 px-5 font-semibold">NAMA BARANG</th>
                            <th class="py-4 px-5 font-semibold">HARGA SATUAN</th>
                            <th class="py-4 px-5 font-semibold">STOK</th>
                            <th class="py-4 px-5 font-semibold">DESKRIPSI</th>
                            <th class="py-4 px-5 font-semibold text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($products as $index => $product)
                            @php
                                $hargaSatuan = $product->harga_satuan ?? $product->harga ?? 0;
                            @endphp
                            <tr class="hover:bg-orange-50/40 transition">
                                <td class="py-4 px-5 text-orange-500 font-semibold">{{ $index + 1 }}</td>
                                <td class="py-4 px-5 font-medium text-slate-900">{{ $product->nama_barang }}</td>
                                <td class="py-4 px-5 font-semibold text-emerald-600 whitespace-nowrap">
                                    Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-5 text-teal-600 font-medium whitespace-nowrap">
                                    {{ $product->stok }} Tersedia
                                </td>
                                <td class="py-4 px-5 text-slate-500">
                                    {{ $product->deskripsi ?: '-' }}
                                </td>
                                <td class="py-4 px-5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('products.edit', $product->id) }}"
                                           class="inline-flex items-center rounded-md bg-amber-400 px-3 py-1 text-xs font-semibold text-slate-900 shadow-sm transition hover:bg-amber-500">
                                            Edit
                                        </a>

                                        <form action="{{ route('products.destroy', $product->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus item ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-md bg-rose-500 px-3 py-1 text-xs font-semibold text-white shadow-sm transition hover:bg-rose-600">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 px-5 text-center text-slate-500">
                                    Belum ada data item tersimpan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>