<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\TrnForecastSales;
use App\Models\TrnForecastSalesDet;
use App\Models\MstProduct;
use App\Models\Unit;

class ForecastPenjualanController extends Controller
{
    public function index()
    {
        $forecasts = TrnForecastSales::with('details')->orderByDesc('forecast_date')->get();
        return view('forecast-penjualan.index', compact('forecasts'));
    }

    public function create()
    {
        $products = MstProduct::where('product_type', 'F')->get();
        $units = Unit::all();
        return view('forecast-penjualan.create', compact('products', 'units'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Buat nomor forecast otomatis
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

            foreach ($request->products as $i => $product_id) {
                $qty = $request->qtys[$i];
                $conv = $request->conversions[$i];
                $qty_small = $qty * $conv;
                $unit_price = 0; // sementara 0 karena tabel harga belum dibuat

                TrnForecastSalesDet::create([
                    'forecast_id' => $forecast->forecast_id,
                    'product_id' => $product_id,
                    'unit_id' => $request->units[$i],
                    'qty' => $qty,
                    'convertion_value' => $conv,
                    'qty_small' => $qty_small,
                    'unit_price' => $unit_price,
                    'create_user' => Auth::user()->id,
                    // 'update_user' => Auth::user()->id,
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
        $forecast = TrnForecastSales::with(['details.product', 'details.unit'])->findOrFail($id);
        return view('forecast-penjualan.show', compact('forecast'));
    }

    public function edit($id)
    {
        $forecast = TrnForecastSales::with('details')->findOrFail($id);
        $products = MstProduct::where('product_type', 'F')->get();
        $units = Unit::all();
        return view('forecast-penjualan.edit', compact('forecast', 'products', 'units'));
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $forecast = TrnForecastSales::findOrFail($id);
            $forecast->update([
                'forecast_date' => $request->forecast_date,
                'period_start' => $request->period_start,
                'period_end' => $request->period_end,
                'update_user' => Auth::user()->id,
            ]);

            // Hapus detail lama
            TrnForecastSalesDet::where('forecast_id', $id)->delete();

            // Simpan detail baru
            foreach ($request->products as $i => $product_id) {
                $qty = $request->qtys[$i];
                $conv = $request->conversions[$i];
                $qty_small = $qty * $conv;
                $unit_price = 0; // sementara 0

                TrnForecastSalesDet::create([
                    'forecast_id' => $id,
                    'product_id' => $product_id,
                    'unit_id' => $request->units[$i],
                    'qty' => $qty,
                    'convertion_value' => $conv,
                    'qty_small' => $qty_small,
                    'unit_price' => $unit_price,
                    // 'update_user' => Auth::user()->id,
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
}
