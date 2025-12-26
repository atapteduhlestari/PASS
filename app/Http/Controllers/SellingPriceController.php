<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\HppProduk;
use App\Models\SellingPrice;
use Illuminate\Http\Request;
use App\Models\TrnForecastSales;
use App\Models\SellingPriceDetail;
use Illuminate\Support\Facades\DB;
use App\Models\TrnForecastSalesDet;

class SellingPriceController extends Controller
{
    public function index()
    {
        $sellingPriceDetails = SellingPriceDetail::with(['menu', 'sellingPrice.forecast'])
            ->orderByDesc('id')
            ->get();

        return view('selling-price.index', compact('sellingPriceDetails'));
    }

    public function create()
    {
        $forecasts = TrnForecastSales::orderBy('forecast_date', 'desc')->get();
        return view('selling-price.create', compact('forecasts'));
    }

    public function showDetail($id, $menu_id)
    {
        $sellingPrice = SellingPrice::with(['forecast'])->findOrFail($id);

        $detail = SellingPriceDetail::with('menu')
            ->where('selling_price_id', $id)
            ->where('menu_id', $menu_id)
            ->firstOrFail();

        return view('selling-price.show', compact('sellingPrice', 'detail'));
    }


    public function store(Request $request)
    {
        $decoded = json_decode($request->products, true);
        $request->merge(['products' => $decoded]);
        $request->validate([
            'forecast_id' => 'required|integer',
            'products' => 'required|array',
            'products.*.menu_id' => 'required|integer',
            'products.*.hpp_final' => 'required|numeric',
            'products.*.margin_percent' => 'nullable|numeric',
            'products.*.target_price' => 'nullable|numeric',
            'products.*.diskon_percent' => 'nullable|numeric',
            'products.*.pajak_percent' => 'nullable|numeric',
            'products.*.harga_jual_final' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $sellingPrice = SellingPrice::create([
                'forecast_id' => $request->forecast_id,
                'total_produk' => count($request->products),
                'total_harga_jual' => collect($request->products)->sum('harga_jual_final'),
                'create_user' => auth()->id(),
                'create_date' => now(),
                'update_user' => auth()->id(),
                'update_date' => now(),
            ]);

            foreach ($request->products as $product) {
                SellingPriceDetail::create([
                    'selling_price_id' => $sellingPrice->id,
                    'menu_id' => $product['menu_id'],
                    'hpp_final' => $product['hpp_final'],
                    'margin_percent' => $product['margin_percent'],
                    'margin_value' => $product['margin_value'] ?? null,
                    'target_price' => $product['target_price'] ?? null,
                    'harga_setelah_margin' => $product['harga_setelah_margin'],
                    'diskon_percent' => $product['diskon_percent'] ?? null,
                    'nilai_diskon' => $product['nilai_diskon'] ?? null,
                    'pajak_percent' => $product['pajak_percent'] ?? null,
                    'nilai_pajak' => $product['nilai_pajak'] ?? null,
                    'harga_jual_final' => $product['harga_jual_final'],
                ]);

                
                $menuId = $product['menu_id'];
                $hargaJualFinal = $product['harga_jual_final'];

                $menu = \App\Models\Menu::with('product')->find($menuId);

                if ($menu && $menu->product && $menu->product->productUnits) {
                    foreach ($menu->product->productUnits as $unit) {
                        $konversi = $unit->convertion_value > 0 ? $unit->convertion_value : 1;

                        $unit->update([
                            'unit_price' => $hargaJualFinal,
                            'unit_price_small' => $hargaJualFinal / $konversi,
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('selling-price.index')->with('success', 'Harga jual berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // Optional untuk AJAX
    public function getForecastMenus($forecast_id)
    {
        // Ambil semua detail forecast termasuk menu
        $details = TrnForecastSalesDet::with(['menu'])->where('forecast_id', $forecast_id)->get();

        // Ambil semua HPP final berdasarkan menu_id dan forecast_id
        $hppData = HppProduk::where('forecast_id', $forecast_id)
            ->get()
            ->keyBy('menu_id');

        // Format respons JSON dengan menggabungkan HPP ke menu
        $response = $details->map(function ($detail) use ($hppData) {
            $menu = $detail->menu;

            return [
                'menu_id' => $menu->menu_id,
                'menu_name' => $menu->menu_name,
                'hpp_final' => $hppData[$menu->menu_id]->hpp_final ?? 0,
            ];
        });

        return response()->json($response);
    }

    public function destroy($id)
    {
        $sellingPrice = SellingPrice::findOrFail($id);

        // Hapus semua detail
        SellingPriceDetail::where('selling_price_id', $id)->delete();

        // Hapus header selling price
        $sellingPrice->delete();

        return redirect()->route('selling-price.index')->with('success', 'Selling price dan semua produk berhasil dihapus.');
    }
}
