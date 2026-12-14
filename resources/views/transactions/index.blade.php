<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Transaksi - CV KESATRIA BANGKIT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen font-sans antialiased text-gray-800">

    <div class="max-w-5xl mx-auto px-4 py-8">
        
        <!-- HEADER BANNER (Menyesuaikan Konsep Gambar 2) -->
        <div class="rounded-2xl p-6 md:p-8 mb-8 text-white shadow-lg bg-gradient-to-r from-[#e62e2d] via-[#e59819] to-[#009970] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="inline-block bg-white/20 text-white text-[11px] font-bold px-3 py-1 rounded-full tracking-wider uppercase mb-2">
                    SISTEM INVENTARIS
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                    Transaksi CV KESATRIA BANGKIT
                </h1>
                <p class="text-white/90 text-sm mt-1">
                    Catat transaksi barang keluar dan perbarui ketersediaan stok secara otomatis
                </p>
            </div>

            <!-- Tombol Navigasi (Selaras dengan tombol di Gambar 2) -->
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ url('/products') }}" class="bg-white text-gray-800 hover:bg-gray-100 font-semibold text-sm px-4 py-2.5 rounded-lg shadow-sm transition flex items-center gap-2">
                    <i class="fa-solid fa-box-open text-amber-600"></i> Data Item
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-white text-gray-800 hover:bg-gray-100 font-semibold text-sm px-4 py-2.5 rounded-lg shadow-sm transition flex items-center gap-2">
                        <i class="fa-solid fa-right-from-bracket text-red-600"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- NOTIFIKASI SUKSES / ERROR -->
        @if(session('success'))
            <div class="max-w-xl mx-auto mb-6 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-lg shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="max-w-xl mx-auto mb-6 bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-lg shadow-sm">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- CARD FORM INPUT TRANSAKSI (Menyesuaikan Struktur Gambar 1) -->
        <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
            <!-- Header Card Gelap (Mengadopsi warna Header Tabel Gambar 2) -->
            <div class="bg-[#0f172a] px-6 py-4 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <h2 class="text-white font-bold text-lg tracking-wide">Input Transaksi</h2>
            </div>

            <!-- Form Body -->
            <form action="{{ route('transactions.store') }}" method="POST" class="p-6 md:p-8 space-y-6">
                @csrf

                <!-- Dropdown Pilih Barang -->
                <div>
                    <label for="product_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Pilih Barang
                    </label>
                    <div class="relative">
                        <select name="product_id" id="product_id" required
                            class="w-full bg-amber-50/70 border border-amber-200 text-gray-800 text-sm rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 block p-3.5 transition cursor-pointer">
                            <option value="" data-harga="0" data-stok="0">-- Pilih Item --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" 
                                        data-harga="{{ $product->harga_satuan }}" 
                                        data-stok="{{ $product->stok }}">
                                    {{ $product->nama_barang }} (Stok: {{ $product->stok }} | Rp {{ number_format($product->harga_satuan, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Input Jumlah Barang -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="quantity" class="block text-sm font-semibold text-gray-700">
                            Jumlah Pembelian
                        </label>
                        <span id="info-stok" class="text-xs font-medium text-emerald-600 hidden">
                            Tersedia: <strong id="stok-tersedia">0</strong> unit
                        </span>
                    </div>
                    <input type="number" name="quantity" id="quantity" value="1" min="1" required
                        class="w-full bg-amber-50/70 border border-amber-200 text-gray-800 text-sm rounded-xl focus:ring-2 focus:ring-amber-500 focus:border-amber-500 block p-3.5 transition">
                </div>

                <!-- Ringkasan Estimasi Harga Otomatis -->
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 flex justify-between items-center">
                    <span class="text-sm text-gray-600 font-medium">Estimasi Total Harga:</span>
                    <span id="total-harga" class="text-lg font-extrabold text-gray-900">Rp 0</span>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" 
                    class="w-full text-white font-bold text-sm px-5 py-3.5 rounded-xl shadow-md hover:opacity-95 transition flex items-center justify-center gap-2 bg-gradient-to-r from-[#009970] to-[#059669]">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Transaksi
                </button>
            </form>
        </div>

    </div>

    <!-- Script Otomatisasi Hitung Harga & Cek Stok -->
    <script>
        const selectProduct = document.getElementById('product_id');
        const inputQty = document.getElementById('quantity');
        const displayTotal = document.getElementById('total-harga');
        const infoStok = document.getElementById('info-stok');
        const stokTersedia = document.getElementById('stok-tersedia');

        function hitungTotal() {
            const selectedOption = selectProduct.options[selectProduct.selectedIndex];
            const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
            const stok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
            const qty = parseInt(inputQty.value) || 0;

            if (stok > 0) {
                infoStok.classList.remove('hidden');
                stokTersedia.textContent = stok;
                inputQty.max = stok;
            } else {
                infoStok.classList.add('hidden');
            }

            const total = harga * qty;
            displayTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        selectProduct.addEventListener('change', hitungTotal);
        inputQty.addEventListener('input', hitungTotal);
    </script>

</body>
</html>