<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Item Baru - CV Kesatria Bangkit</title>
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
<body class="min-h-screen bg-gradient-to-br from-orange-50/70 via-amber-50/50 to-slate-100 p-6 md:p-10 text-slate-800 flex items-center justify-center">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg border border-orange-100 overflow-hidden">
        <!-- Header Oren Cerah dengan Sentuhan Kuning Tipis -->
        <div class="bg-gradient-to-r from-orange-500 via-orange-400 to-amber-300 px-6 md:px-8 py-6 text-white">
            <span class="uppercase tracking-widest text-xs font-semibold bg-white/25 text-white px-3 py-1 rounded-full">
                Sistem Inventaris
            </span>
            <h1 class="font-heading text-2xl font-bold mt-3 drop-shadow-sm">
                Tambah Item Baru
            </h1>
            <p class="text-white/95 text-sm mt-1">
                Masukkan detail produk untuk disimpan ke CV KESATRIA BANGKIT.
            </p>
        </div>

        <!-- Notifikasi Error Validasi -->
        @if ($errors->any())
            <div class="mx-6 md:mx-8 mt-6 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Input Item -->
        <form action="{{ route('products.store') }}" method="POST" class="p-6 md:p-8 space-y-5">
            @csrf

            <div>
                <label for="nama_barang" class="block text-sm font-semibold text-slate-700 mb-2">
                    Nama Barang
                </label>
                <input type="text"
                       name="nama_barang"
                       id="nama_barang"
                       value="{{ old('nama_barang') }}"
                       placeholder="Contoh: Kampas Rem Mobil"
                       required
                       class="w-full rounded-xl border border-amber-200 bg-amber-50/40 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-400/30">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="harga" class="block text-sm font-semibold text-slate-700 mb-2">
                        Harga (Rp)
                    </label>
                    <input type="number"
                           name="harga"
                           id="harga"
                           value="{{ old('harga') }}"
                           placeholder="Contoh: 150000"
                           min="0"
                           step="any"
                           required
                           class="w-full rounded-xl border border-amber-200 bg-amber-50/40 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-400/30">
                </div>

                <div>
                    <label for="stok" class="block text-sm font-semibold text-slate-700 mb-2">
                        Stok
                    </label>
                    <input type="number"
                           name="stok"
                           id="stok"
                           value="{{ old('stok') }}"
                           placeholder="Contoh: 25"
                           min="0"
                           required
                           class="w-full rounded-xl border border-amber-200 bg-amber-50/40 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-400/30">
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-slate-700 mb-2">
                    Deskripsi
                </label>
                <textarea name="deskripsi"
                          id="deskripsi"
                          rows="4"
                          placeholder="Tulis keterangan produk (opsional)..."
                          class="w-full rounded-xl border border-amber-200 bg-amber-50/40 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-orange-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-400/30">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:opacity-95">
                    Simpan ke Database
                </button>
            </div>
        </form>
    </div>
</body>
</html>