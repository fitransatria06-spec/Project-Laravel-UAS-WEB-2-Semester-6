<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // Menampilkan semua data produk
    public function index()
    {
        $products = Product::latest()->get();
        return view('Products.index', compact('products'));
    }

    // Menampilkan halaman form tambah item
    public function create()
    {
        return view('Products.create');
    }

    // Menyimpan data baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'harga'       => ['required', 'numeric', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Item berhasil ditambahkan.');
    }

    // Menampilkan halaman form edit item
    public function edit(Product $product)
    {
        return view('Products.edit', compact('product'));
    }

    // Memperbarui data item di database
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'harga'       => ['required', 'numeric', 'min:0'],
            'stok'        => ['required', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Item berhasil diperbarui.');
    }

    // Menghapus data item dari database
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Item berhasil dihapus.');
    }

    // Export data item ke PDF
    public function exportPdf()
    {
        $products = Product::orderBy('id')->get();

        $pdf = Pdf::loadView('Products.pdf', [
            'products'  => $products,
            'company'   => 'CV KESATRIA BANGKIT',
            'printedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-item-cv-kesatria-bangkit.pdf');
    }

    // Menampilkan satu halaman transaksi (form input + riwayat transaksi)
    public function transactions()
    {
        $products = Product::orderBy('nama_barang', 'asc')->get();

        $transactions = DB::getSchemaBuilder()->hasTable('transactions')
            ? DB::table('transactions')
                ->join('products', 'transactions.product_id', '=', 'products.id')
                ->select('transactions.*', 'products.nama_barang', 'products.harga')
                ->orderBy('transactions.id', 'desc')
                ->get()
            : collect();

        return view('Products.transactions', compact('products', 'transactions'));
    }

    // Menyimpan transaksi dan mengurangi stok barang
    public function storeTransaction(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ], [
            'product_id.required' => 'Silakan pilih barang terlebih dahulu.',
            'product_id.exists'   => 'Barang tidak ditemukan.',
            'quantity.required'   => 'Jumlah barang wajib diisi.',
            'quantity.integer'    => 'Jumlah harus berupa angka bulat.',
            'quantity.min'        => 'Jumlah minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($validated, &$product, &$totalPrice) {
                $product = Product::where('id', $validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($validated['quantity'] > $product->stok) {
                    throw new \RuntimeException(
                        'Jumlah melebihi stok yang tersedia (' . $product->stok . ').'
                    );
                }

                $hargaSatuan = $product->harga ?? $product->harga_satuan ?? 0;
                $totalPrice = $hargaSatuan * $validated['quantity'];

                if (DB::getSchemaBuilder()->hasTable('transactions')) {
                    DB::table('transactions')->insert([
                        'product_id'  => $product->id,
                        'quantity'    => $validated['quantity'],
                        'total_price' => $totalPrice,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }

                $product->decrement('stok', $validated['quantity']);
                $product->refresh();
            });
        } catch (\RuntimeException $e) {
            return back()
                ->withErrors(['quantity' => $e->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaksi "' . $product->nama_barang . '" (' . $validated['quantity'] . ' unit) berhasil disimpan! Stok tersisa: ' . $product->stok
            );
    }

    // Export riwayat transaksi ke PDF
    public function exportTransactionsPdf()
    {
        $transactions = DB::getSchemaBuilder()->hasTable('transactions')
            ? DB::table('transactions')
                ->join('products', 'transactions.product_id', '=', 'products.id')
                ->select('transactions.*', 'products.nama_barang', 'products.harga')
                ->orderBy('transactions.id', 'desc')
                ->get()
            : collect();

        $totalPendapatan = $transactions->sum('total_price');
        $totalUnit = $transactions->sum('quantity');

        $pdf = Pdf::loadView('Products.transactions_pdf', [
            'transactions'    => $transactions,
            'totalPendapatan' => $totalPendapatan,
            'totalUnit'       => $totalUnit,
            'company'         => 'CV KESATRIA BANGKIT',
            'printedAt'       => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('riwayat-transaksi-cv-kesatria-bangkit.pdf');
    }
}