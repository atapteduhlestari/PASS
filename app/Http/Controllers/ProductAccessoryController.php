<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductAccessoryController extends Controller
{
    /**
     * Form kelola aksesoris produk utama
     */
    public function edit(Product $product)
    {
        // Guard: hanya produk utama
        if ($product->tipe_produk !== 'main') {
            abort(404);
        }

        $accessories = Product::where('tipe_produk', 'accessory')
            ->orderBy('nama_produk')
            ->get();

        $selectedAccessories = $product
            ->accessories
            ->pluck('id')
            ->toArray();

        return view('products.accessories', compact(
            'product',
            'accessories',
            'selectedAccessories'
        ));
    }

    /**
     * Simpan relasi aksesoris
     */
    public function store(Request $request, Product $product)
    {
        // Guard: hanya produk utama
        if ($product->tipe_produk !== 'main') {
            abort(404);
        }

        $request->validate([
            'accessories'   => 'nullable|array',
            'accessories.*' => 'exists:products,id'
        ]);

        // Sync relasi (hapus & tambah otomatis)
        $product->accessories()->sync($request->accessories ?? []);

        return redirect()
            ->route('products.index')
            ->with('success', 'Aksesoris berhasil diperbarui');
    }
}
