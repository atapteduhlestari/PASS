<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Unit;
use App\Models\MenuDetail;
use App\Models\MstProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
    public function index()
    {
        $menus = Menu::with('product')->get();
        return view('resep.index', compact('menus'));
    }

    public function show($id)
    {
        $menu = Menu::with(['details.product', 'details.unit'])->findOrFail($id);
        return view('resep.show', compact('menu'));
    }

    public function create()
    {
        $finishGoods = MstProduct::where('product_type', 'F')->get();
        $rawMaterials = MstProduct::where('product_type', 'R')->get();
        $units = Unit::all();
        return view('resep.create', compact('finishGoods', 'units', 'rawMaterials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bahan' => 'required|array',
            'bahan.*.product_id' => 'required|exists:mst_product,id',
            'bahan.*.unit_id' => 'required|exists:units,id',
            'bahan.*.qty' => 'required|numeric|min:0',
            'bahan.*.convertion_value' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'bahan.*.product_id.required' => 'Product ID wajib diisi.',
            'bahan.*.product_id.exists' => 'Product ID tidak valid.',
        ]);

        // Simpan gambar jika ada
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('public/resep');
        }

        // Simpan data utama resep
        $resep = new Menu();
        $resep->product_id = $request->input('product_id'); // pastikan ini tidak null
        $resep->gambar = $gambarPath;
        $resep->save();

        // Simpan detail bahan
        foreach ($request->bahan as $bahan) {
            $detail = new MenuDetail();
            $detail->resep_id = $resep->id;
            $detail->product_id = $bahan['product_id'];
            $detail->unit_id = $bahan['unit_id'];
            $detail->qty = $bahan['qty'];
            $detail->convertion_value = $bahan['convertion_value'];
            $detail->qty_small = $bahan['qty_small'] ?? ($bahan['qty'] * $bahan['convertion_value']);
            $detail->save();
        }

        return redirect()->route('resep.index')->with('success', 'Resep berhasil disimpan.');
    }



    public function edit($id)
    {
        $menu = Menu::with('details')->findOrFail($id);
        $products = MstProduct::all();
        $units = Unit::all();
        return view('resep.edit', compact('menu', 'products', 'units'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $menu->update($request->only('menu_name', 'product_id', 'gambar'));

        MenuDetail::where('menu_id', $menu->menu_id)->delete();

        if ($request->has('details')) {
            foreach ($request->details as $detail) {
                $detail['menu_id'] = $menu->menu_id;
                MenuDetail::create($detail);
            }
        }

        return redirect()->route('resep.index')->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        MenuDetail::where('menu_id', $menu->menu_id)->delete();
        $menu->delete();

        return redirect()->route('resep.index')->with('success', 'Resep berhasil dihapus.');
    }
}
