<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Unit;
use App\Models\MstProduct;
use App\Models\ProductUnit;
use App\Models\SellingPrice;
use Illuminate\Http\Request;
use App\Models\TrnForecastSales;
use App\Models\SellingPriceDetail;
use Illuminate\Support\Facades\DB;
use App\Models\TrnForecastSalesDet;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ForecastPenjualanController extends Controller
{
    public function index()
    {
        $forecasts = TrnForecastSales::with('details.menu')->orderByDesc('forecast_date')->get();
        return view('forecast-penjualan.index', compact('forecasts'));
    }

    public function create()
    {
        $menus = Menu::with('product.productUnits')->get();
        $units = Unit::all();
        return view('forecast-penjualan.create', compact('menus', 'units'));
    }

    public function store(Request $request)
    {
        foreach ($request->menus as $menu_id) {
            $menu = Menu::with('product.productUnits')->find($menu_id);

            if (!$menu || !$menu->product || $menu->product->productUnits->isEmpty()) {
                return back()
                    ->withErrors("Menu '{$menu->menu_name}' tidak memiliki satuan pada produk. Silakan tambahkan satuan terlebih dahulu di master produk.")
                    ->withInput();
            }
        }

        DB::beginTransaction();

        try {
            $date = now()->format('Y-m-d');
            $count = TrnForecastSales::whereDate('forecast_date', $date)->count() + 1;
            $forecast_no = 'FOP-' . now()->format('dmY') . '-' . str_pad($count, 2, '0', STR_PAD_LEFT);

            $forecast = TrnForecastSales::create([
                'forecast_no' => $forecast_no,
                'forecast_date' => $request->forecast_date,
                'period_start' => $request->period_start,
                'period_end' => $request->period_end,
                'create_user' => Auth::user()->id,
                'create_date' => now(),
            ]);

            // Ambil semua harga jual terbaru
            $latestSellingPrices = SellingPriceDetail::with('sellingPrice')
                ->whereHas('sellingPrice')
                ->get()
                ->groupBy('menu_id');

            foreach ($request->menus as $i => $menu_id) {
                $qty = $request->qtys[$i];
                $conv = $request->conversions[$i];
                $qty_small = $qty * $conv;

                $harga_jual = 0;
                TrnForecastSalesDet::create([
                    'forecast_id' => $forecast->forecast_id,
                    'menu_id' => $menu_id,
                    'unit_id' => $request->units[$i],
                    'qty' => $qty,
                    'convertion_value' => $conv,
                    'qty_small' => $qty_small,
                    'unit_price' => $harga_jual,
                    'create_user' => Auth::user()->id,
                ]);
            }

            DB::commit();
            return redirect()->route('forecast-penjualan.index')->with('success', 'Forecast berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }


    public function show($id)
    {
        $forecast = TrnForecastSales::with(['details.menu', 'details.unit'])->findOrFail($id);
        return view('forecast-penjualan.show', compact('forecast'));
    }


    public function edit($id)
    {
        $forecast = TrnForecastSales::with('details')->findOrFail($id);
        $menus = Menu::all();
        $units = Unit::all();
        return view('forecast-penjualan.edit', compact('forecast', 'menus', 'units'));
    }

    public function update(Request $request, $id)
    {
        foreach ($request->menus as $menu_id) {
            $menu = Menu::with('product.productUnits')->find($menu_id);

            if (!$menu || !$menu->product || $menu->product->productUnits->isEmpty()) {
                return back()
                    ->withErrors("Menu '{$menu->menu_name}' tidak memiliki satuan pada produk. Silakan tambahkan satuan terlebih dahulu di master produk.")
                    ->withInput();
            }
        }

        DB::beginTransaction();

        try {
            $forecast = TrnForecastSales::findOrFail($id);
            $forecast->update([
                'forecast_date' => $request->forecast_date,
                'period_start' => $request->period_start,
                'period_end' => $request->period_end,
                'update_user' => Auth::user()->id,
            ]);

            TrnForecastSalesDet::where('forecast_id', $id)->delete();

            $latestSellingPrices = SellingPriceDetail::with('sellingPrice')
                ->whereHas('sellingPrice')
                ->get()
                ->groupBy('menu_id');

            foreach ($request->menus as $i => $menu_id) {
                $qty = $request->qtys[$i];
                $conv = $request->conversions[$i];
                $qty_small = $qty * $conv;

                $harga_jual = 0;

                TrnForecastSalesDet::create([
                    'forecast_id' => $forecast->forecast_id,
                    'menu_id' => $menu_id,
                    'unit_id' => $request->units[$i],
                    'qty' => $qty,
                    'convertion_value' => $conv,
                    'qty_small' => $qty_small,
                    'unit_price' => $harga_jual,
                    'create_user' => Auth::user()->id,
                ]);
            }

            DB::commit();
            return redirect()->route('forecast-penjualan.index')->with('success', 'Forecast berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }



    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            TrnForecastSalesDet::where('forecast_id', $id)->delete();
            TrnForecastSales::destroy($id);

            DB::commit();
            return redirect()->route('forecast-penjualan.index')->with('success', 'Forecast berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function getProductUnits($menuId)
    {
        $menu = Menu::with('product.productUnits.unit')->findOrFail($menuId);

        $units = $menu->product->productUnits->map(function ($pu) {
            return [
                'unit_id' => $pu->unit_id,
                'unit_name' => $pu->unit->unit_name,
                'convertion_value' => $pu->convertion_value,
                'unit_price' => $pu->unit_price,
            ];
        });

        return response()->json(['units' => $units]);
    }
    public function updateForecastPrices($forecastId)
    {
        DB::beginTransaction();

        try {
            $forecast = TrnForecastSales::with('details')->findOrFail($forecastId);
            Log::info("=== START UPDATE FORECAST PRICES ===");
            Log::info("Forecast ID: " . $forecastId . ", Date: " . $forecast->forecast_date);

            $updatedCount = 0;

            foreach ($forecast->details as $detail) {
                Log::info("Processing Menu ID: " . $detail->menu_id);

                // Query utama (versi sederhana)
                $sellingPriceDetail = DB::table('trn_selling_price_det')
                    ->where('menu_id', $detail->menu_id)
                    ->orderBy('id', 'desc')
                    ->first(['harga_jual_final']);

                Log::info("Query result: " . json_encode($sellingPriceDetail));

                if ($sellingPriceDetail && $sellingPriceDetail->harga_jual_final) {
                    $detail->update([
                        'unit_price' => $sellingPriceDetail->harga_jual_final
                        // Kolom update_user dihapus karena tidak ada di tabel
                    ]);
                    $updatedCount++;
                    Log::info("Successfully updated price to: " . $sellingPriceDetail->harga_jual_final);
                } else {
                    Log::warning("No valid selling price found for Menu ID: " . $detail->menu_id);
                }
            }

            DB::commit();

            Log::info("=== UPDATE COMPLETE: Updated " . $updatedCount . " prices ===");
            return redirect()->route('forecast-penjualan.show', $forecastId)
                ->with('success', "Berhasil memperbarui $updatedCount harga!");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("UPDATE FAILED: " . $e->getMessage());
            return redirect()->route('forecast-penjualan.show', $forecastId)
                ->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }
}
