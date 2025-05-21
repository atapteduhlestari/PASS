<?php

namespace App\Http\Controllers;

use App\Models\MstProduct;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = MstProduct::orderBy('product_name')->get();
        return view('produk.index', compact('products'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255|unique:mst_product,product_name',
            'product_type' => 'required|string|in:F,W,R',
        ]);

        MstProduct::create([
            'product_name' => $request->product_name,
            'product_type' => $request->product_type,
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function show($product_id)
    {
        $product = MstProduct::findOrFail($product_id);
        return view('produk.show', compact('product'));
    }

    public function showAjax($product_id)
    {
        $product = MstProduct::findOrFail($product_id);
        return response()->json($product);  // Mengirimkan data produk dalam format JSON
    }


    public function edit($product_id)
    {
        $product = MstProduct::findOrFail($product_id);
        return view('produk.edit', compact('product'));
    }

    public function update(Request $request, $product_id)
    {
        $product = MstProduct::findOrFail($product_id);

        $request->validate([
            'product_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('mst_product', 'product_name')->ignore($product->product_id, 'product_id')
            ],
            'product_type' => 'required|string|in:F,W,R',
        ]);

        $product->update($request->all());

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui');
    }


    public function destroy($product_id)
    {
        $product = MstProduct::findOrFail($product_id);
        $product->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
