<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Unit;
use App\Models\MenuDetail;
use App\Models\MstProduct;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ResepController extends Controller
{
    // Tampilkan index resep
    public function index()
    {
        // Ambil data menu lengkap dengan product, hanya product finish good (untuk safety)
        $menus = Menu::with('product')->get();

        return view('resep.index', compact('menus'));
    }

    // Tampilkan form create resep
    public function create()
    {
        // Produk finish good (product_type = 'F')
        $finishGoods = MstProduct::where('product_type', 'F')->get();

        // Produk bahan baku (raw material product_type = 'R')
        $rawMaterials = MstProduct::where('product_type', 'R')->get();

        // Unit
        $units = Unit::all();

        return view('resep.create', compact('finishGoods', 'rawMaterials', 'units'));
    }

    // Simpan data resep baru
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:mst_product,product_id',
            'gambar' => 'nullable|image|max:2048',
            'bahan_baku' => 'required|array|min:1',
            'bahan_baku.*.qty' => 'required|numeric|min:0.01',
            'bahan_baku.*.unit_id' => 'required|exists:mst_unit,unit_id',
            'bahan_baku.*.convertion_value' => 'required|numeric|min:0.01',
        ]);

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename); // <-- langsung ke public/images
        }


        // Simpan mst_menu
        $menu = new Menu();
        $menu->menu_name = MstProduct::findOrFail($request->product_id)->product_name;
        $menu->product_id = $request->product_id;
        $menu->gambar = $filename;
        $menu->save();

        // Simpan detail resep (mst_menu_det)
        foreach ($request->bahan_baku as $product_id => $detail) {
            $menuDetail = new MenuDetail();
            $menuDetail->menu_id = $menu->menu_id;
            $menuDetail->product_id = $product_id;
            $menuDetail->qty = $detail['qty'];
            $menuDetail->unit_id = $detail['unit_id'];
            $menuDetail->convertion_value = $detail['convertion_value'];
            $menuDetail->qty_small = $detail['qty'] * $detail['convertion_value'];
            $menuDetail->save();
        }


        return redirect()->route('resep.index')->with('success', 'Resep berhasil disimpan.');
    }


    public function show($id)
    {
        $menu = Menu::with('details.product', 'details.unit', 'product')->findOrFail($id);

        return view('resep.show', compact('menu'));
    }

    public function edit($id)
    {
        try {
            $menu = Menu::with(['details.product', 'details.unit'])
                ->findOrFail($id);

            $finishGoods = MstProduct::where('product_type', 'F')
                ->orderBy('product_name')
                ->get();

            $units = Unit::orderBy('unit_name')
                ->get();

            return view('resep.edit', compact('menu', 'finishGoods', 'units'));
        } catch (\Exception $e) {
            return redirect()->route('resep.index')
                ->with('error', 'Gagal memuat form edit: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        // Validate request
        $validated = $request->validate([
            'product_id' => 'required|exists:mst_product,product_id',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'bahan_baku' => 'required|array|min:1',
            'bahan_baku.*.product_id' => 'required|exists:mst_product,product_id',
            'bahan_baku.*.qty' => 'required|numeric|min:0.01',
            'bahan_baku.*.unit_id' => 'required|exists:mst_unit,unit_id',
            'bahan_baku.*.convertion_value' => 'required|numeric|min:0.01',
        ]);

        DB::beginTransaction();
        try {
            $menu = Menu::findOrFail($id);

            // Handle image upload
            if ($request->hasFile('gambar')) {
                // Delete old image if exists
                if ($menu->gambar && file_exists(public_path('images/' . $menu->gambar))) {
                    unlink(public_path('images/' . $menu->gambar));
                }

                // Store new image
                $file = $request->file('gambar');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images'), $filename);
                $menu->gambar = $filename;
            }

            // Update menu data
            $product = MstProduct::findOrFail($request->product_id);
            $menu->menu_name = $product->product_name;
            $menu->product_id = $product->product_id;
            $menu->save();

            // Delete old details
            MenuDetail::where('menu_id', $menu->menu_id)->delete();

            // Create new details
            foreach ($request->bahan_baku as $product_id => $detail) {
                MenuDetail::create([
                    'menu_id' => $menu->menu_id,
                    'product_id' => $product_id,
                    'qty' => $detail['qty'],
                    'unit_id' => $detail['unit_id'],
                    'convertion_value' => $detail['convertion_value'],
                    'qty_small' => $detail['qty'] * $detail['convertion_value'],
                ]);
            }

            DB::commit();
            return redirect()->route('resep.index')
                ->with('success', 'Resep berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Gagal memperbarui resep: ' . $e->getMessage());
        }
    }


    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        // Hapus detail terlebih dahulu untuk menghindari foreign key constraint
        $menu->details()->delete();

        // Hapus gambar jika ada
        if ($menu->gambar && file_exists(public_path('images/' . $menu->gambar))) {
            unlink(public_path('images/' . $menu->gambar));
        }

        $menu->delete();

        return redirect()->route('resep.index')->with('success', 'Resep berhasil dihapus.');
    }
}
