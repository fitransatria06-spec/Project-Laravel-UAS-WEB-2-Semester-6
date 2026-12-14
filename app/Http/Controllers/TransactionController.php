<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $products = Product::orderBy('name')->get();
        $transactions = Transaction::latest()->get();

        // Mengarah ke resources/views/transactions/index.blade.php
        return view('transactions.index', compact('products', 'transactions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ], [
            'product_id.required' => 'Silakan pilih barang terlebih dahulu.',
            'product_id.exists'   => 'Barang tidak ditemukan di tabel products.',
            'quantity.required'   => 'Jumlah barang wajib diisi.',
            'quantity.integer'    => 'Jumlah harus berupa angka.',
            'quantity.min'        => 'Jumlah minimal 1.',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $product = Product::where('id', $validated['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($validated['quantity'] > $product->stock) {
                    throw new \RuntimeException(
                        "Stok {$product->name} tidak cukup (tersedia: {$product->stock})."
                    );
                }

                $totalPrice = $product->price * $validated['quantity'];

                $product->decrement('stock', $validated['quantity']);

                Transaction::create([
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'quantity'     => $validated['quantity'],
                    'unit_price'   => $product->price,
                    'total_price'  => $totalPrice,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan ke riwayat transaksi.');
    }
}