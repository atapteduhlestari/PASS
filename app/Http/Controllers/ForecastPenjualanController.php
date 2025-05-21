<?php

namespace App\Http\Controllers;

use App\Models\MstProduct;
use App\Models\TrnForecastSales;
use App\Models\TrnForecastSalesDet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForecastPenjualanController extends Controller
{
    public function index()
    {
        $forecasts = TrnForecastSales::orderBy('forecast_date', 'desc')->get();
        return view('forecast-penjualan.index', compact('forecasts'));
    }

    public function create()
    {
        $products = MstProduct::where('product_type', 'Finish Good')->get();
        return view('forecast-penjualan.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'forecast_date' => 'required|date',
            'period_start' => 'required|date',
            'period_end' => 'required|date',
            'products.*.product_id' => 'required|exists:mst_product,product_id',
            'products.*.qty' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {
            // Ambil nomor terakhir
            $latest = TrnForecastSales::orderBy('forecast_id', 'desc')->first();
            $lastNumber = $latest ? intval(substr($latest->forecast_no, -2)) : 0;
            $nextNo = 'FOP-' . date('y/m/d') . '-' . str_pad($lastNumber + 1, 2, '0', STR_PAD_LEFT);

            // Simpan header forecast
            $forecast = TrnForecastSales::create([
                'forecast_no' => $nextNo,
                'forecast_date' => $request->forecast_date,
                'period_start' => $request->period_start,
                'period_end' => $request->period_end,
                'create_user' => auth()->user()->name ?? 'system',
                'create_date' => now(),
            ]);

            // Simpan detail forecast
            foreach ($request->products as $product) {
                TrnForecastSalesDet::create([
                    'forecast_id' => $forecast->forecast_id,
                    'product_id' => $product['product_id'],
                    'qty' => $product['qty'],
                ]);
            }

            DB::commit();
            return redirect()->route('forecast-penjualan.index')->with('success', 'Forecast berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $forecast = TrnForecastSales::with('details.product')->findOrFail($id);
        return view('forecast-penjualan.show', compact('forecast'));
    }

    // Edit - Menampilkan form untuk mengedit forecast penjualan
    public function edit($id)
    {
        $forecast = TrnForecastSales::with('details')->findOrFail($id);
        $products = MstProduct::all();
        return view('forecast-penjualan.edit', compact('forecast', 'products'));
    }

    // Update - Menyimpan perubahan data forecast penjualan
    public function update(Request $request, $id)
    {
        $request->validate([
            'forecast_date' => 'required|date',
            'period_start' => 'required|date',
            'period_end' => 'required|date',
            'products.*.product_id' => 'required|exists:mst_product,product_id',
            'products.*.qty' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {
            // Ambil data forecast berdasarkan ID
            $forecast = TrnForecastSales::findOrFail($id);

            // Update header forecast
            $forecast->update([
                'forecast_date' => $request->forecast_date,
                'period_start' => $request->period_start,
                'period_end' => $request->period_end,
                'update_user' => auth()->user()->name ?? 'system',
                'update_date' => now(),
            ]);

            // Hapus detail lama dan simpan detail baru
            TrnForecastSalesDet::where('forecast_id', $forecast->forecast_id)->delete();

            foreach ($request->products as $product) {
                TrnForecastSalesDet::create([
                    'forecast_id' => $forecast->forecast_id,
                    'product_id' => $product['product_id'],
                    'qty' => $product['qty'],
                ]);
            }

            DB::commit();
            return redirect()->route('forecast-penjualan.index')->with('success', 'Forecast berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

}

