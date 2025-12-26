<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MstProduct;
use Illuminate\Http\Request;
use App\Models\ProductCategory;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $finishGoods = MstProduct::where('product_type', 'F')->get();
        $categories = Category::all();
        return view('produk_kategori.index', compact('finishGoods', 'categories'));
    }

    public function update(Request $request, $productId)
    {
        $request->validate(['category_id' => 'required|exists:categories,id']);
        ProductCategory::updateOrCreate(
            ['product_id' => $productId],
            ['category_id' => $request->category_id]
        );
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }
}
