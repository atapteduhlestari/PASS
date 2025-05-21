<?php

namespace App\Http\Controllers;

use App\Models\MstProduct;
use App\Models\ProductUnit;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;

class ProductUnitController extends Controller
{
    public function index()
    {
        $productUnits = ProductUnit::with(['product', 'unit', 'unitSmall'])->get();
        return view('product_unit.index', compact('productUnits'));
    }

    public function create()
    {
        $products = MstProduct::all();
        $units = Unit::all();
        return view('product_unit.create', compact('products', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'unit_id' => 'required',
            'unit_id_small' => 'required',
            'convertion_value' => 'required|numeric',
            'unit_price' => 'required|numeric',
            'unit_price_small' => 'required|numeric',
        ]);

        ProductUnit::create($request->all());
        return redirect()->route('product_unit.index');
    }

    public function edit(ProductUnit $productUnit)
    {
        $products = MstProduct::all();
        $units = Unit::all();
        return view('product_unit.edit', compact('productUnit', 'products', 'units'));
    }

    public function update(Request $request, ProductUnit $productUnit)
    {
        $request->validate([

            'product_id' => 'required|exists:mst_products,id',
            'unit_id' => 'required|exists:units,id',
            'value' => 'required|numeric', 
        ]);

        $productUnit->update($request->all());
        return redirect()->route('product_unit.index');
    }
    public function destroy($id)
    {
        ProductUnit::destroy($id);
        return redirect()->route('product_unit.index');
    }
}
