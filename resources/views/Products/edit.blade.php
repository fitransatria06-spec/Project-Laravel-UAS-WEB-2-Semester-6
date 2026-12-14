<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item - Toko Kesatria Bangkit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-heading { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-indigo-50 to-purple-100 p-6 md:p-10 text-slate-800">

    <div class="max-w-2xl mx-auto">
        <!-- Header Form Edit -->
        <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 rounded-t-2xl p-6 text-white shadow-lg">
            <h1 class="font-heading text-2xl font-bold">Edit Item Produk</h1>
            <p class="text-amber-100 text-sm mt-1">Perbarui detail produk untuk Toko Kesatria Bangkit.</p>
        </div>

        <!-- Form Input Edit -->
        <div class="bg-white rounded-b-2xl shadow-xl p-6 md:p-8 border border-slate-100">
            @if ($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-700 p-4 rounded-lg mb-5 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-heading text-sm font-semibold text-slate-700 mb-1.5">Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-heading text-sm font-semibold text-slate-700 mb-1.5">Harga (Rp)</label>
                        <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" required min="0"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition">
                    </div>

                    <div>
                        <label class="block font-heading text-sm font-semibold text-slate-700 mb-1.5">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" required min="0"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block font-heading text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none transition">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('products.index') }}" 
                       class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 font-semibold text-sm transition">
                        Batal
                    </a>
                    <button type="submit" 
                            class="bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-heading font-semibold px-6 py-2.5 rounded-xl shadow-md transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>