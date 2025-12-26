<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuDet;
use App\Models\MstProduct;
use App\Models\HppProduk;
use App\Models\HppProdukDet;
use Illuminate\Http\Request;
use App\Models\BiayaOverhead;
use App\Models\PenyusutanAset;
use App\Models\BiayaOverheadDet;
use App\Models\TrnForecastSales;
use App\Models\PenyusutanAsetDet;
use Illuminate\Support\Facades\DB;
use App\Models\TrnForecastPurchase;
use App\Models\TrnForecastSalesDet;

class HppProdukController extends Controller
{
    public function index()
    {
        $data = HppProduk::with('menu', 'forecast')->orderByDesc('id')->get();
        return view('hpp_produk.index', compact('data'));
    }

    public function create(Request $request)
    {
        $forecastId = $request->get('forecast_id');
        $forecasts = TrnForecastSales::orderByDesc('forecast_date')->get();

        $selectedForecast = $forecastId
            ? TrnForecastSales::with('details.menu.details.product', 'details.menu.details.unit')->find($forecastId)
            : null;

        // Definisikan nilai default terlebih dahulu
        $produk = [];
        $totalOverhead = 0;
        $totalAset = 0;
        $totalOperasional = 0;
        $totalBiayaTambahan = 0;

        

        if ($selectedForecast) {
            // Ambil forecast pembelian
            $forecastPurchase = TrnForecastPurchase::with('details')
                ->where('forecast_id', $selectedForecast->forecast_id)
                ->first();

            // Map pembelian per produk
            $forecastDetMap = [];
            if ($forecastPurchase) {
                foreach ($forecastPurchase->details as $det) {
                    $forecastDetMap[$det->product_id] = $det;
                }
            }

            // Ambil biaya overhead
            $totalOverhead = BiayaOverhead::where('forecast_id', $selectedForecast->forecast_id)
                ->with('details')->get()->flatMap->details->sum('amount');

            // Ambil penyusutan aset
            $totalAset = PenyusutanAset::where('forecast_id', $selectedForecast->forecast_id)
                ->with('details')->get()->flatMap->details->sum('penyusutan_perbulan');

            // Ambil biaya operasional
            $totalOperasional = \App\Models\BiayaOperasional::where('forecast_id', $selectedForecast->forecast_id)
                ->with('details')->get()->flatMap->details->sum('amount');

            $totalBiayaTambahan = $totalOverhead + $totalAset + $totalOperasional;

            // Hitung total jumlah produksi untuk pembagian biaya
            $totalProduksi = $selectedForecast->details->sum('qty');

            // Proses per menu
            foreach ($selectedForecast->details as $forecastDetail) {
                $menu = $forecastDetail->menu;
                if (!$menu) continue;

                $menu->loadMissing('details.product', 'details.unit');

                $bahanList = [];
                foreach ($menu->details as $bahan) {
                    $productId = $bahan->product_id;
                    $qtySmall = $bahan->qty * $bahan->convertion_value;
                    $unitName = $bahan->unit->unit_name ?? '-';
                    $hpp = 0;

                    if (isset($forecastDetMap[$productId])) {
                        $det = $forecastDetMap[$productId];
                        $hpp = $det->hpp ?? 0;
                    }

                    $bahanList[] = (object)[
                        'product_name' => $bahan->product->product_name,
                        'qty_kecil' => $qtySmall,
                        'satuan' => $unitName,
                        'hpp_price' => $hpp,
                    ];
                }

                $menu->resep = $bahanList;

                // ✅ FIX HPP total bahan TANPA dikalikan qty
                $menu->total_bahan = collect($bahanList)->sum('hpp_price');

                $menu->total_biaya = $totalProduksi > 0 ? ($totalBiayaTambahan / $totalProduksi) : 0;
                $menu->hpp_final = $menu->total_bahan + $menu->total_biaya;

                $produk[] = $menu;
            }
        }

        return view('hpp_produk.create', compact(
            'forecasts',
            'selectedForecast',
            'produk',
            'totalOverhead',
            'totalAset',
            'totalOperasional',
            'totalBiayaTambahan'
        ));
    }


    public function store(Request $request)
    {
        $request->validate([
            'forecast_id' => 'required|exists:trn_forecast_sales,forecast_id'
        ]);

        DB::transaction(function () use ($request) {
            $forecast_id = $request->forecast_id;

            $produkList = TrnForecastSalesDet::where('forecast_id', $forecast_id)->get();

            // Hitung total produksi seluruh forecast
            $totalProduksi = $produkList->sum('qty');

            // Hitung total biaya tambahan (overhead + aset + operasional)
            $totalOverhead = BiayaOverhead::where('forecast_id', $forecast_id)
                ->with('details')->get()->flatMap->details->sum('amount');

            $totalAset = PenyusutanAset::where('forecast_id', $forecast_id)
                ->with('details')->get()->flatMap->details->sum('penyusutan_perbulan');

            $totalOperasional = \App\Models\BiayaOperasional::where('forecast_id', $forecast_id)
                ->with('details')->get()->flatMap->details->sum('amount');

            $totalBiayaTambahan = $totalOverhead + $totalAset + $totalOperasional;

            // Hitung biaya per satuan produksi
            $biayaPerProduk = $totalProduksi > 0 ? ($totalBiayaTambahan / $totalProduksi) : 0;

            // Forecast purchase lookup untuk HPP bahan
            $forecastPurchase = TrnForecastPurchase::where('forecast_id', $forecast_id)->with('details')->first();
            $forecastDetMap = $forecastPurchase
                ? $forecastPurchase->details->keyBy('product_id')
                : collect();

            // Loop setiap menu pada forecast
            foreach ($produkList as $produk) {
                $menu = Menu::with('details.product')->find($produk->menu_id);
                if (!$menu) continue;

                $totalHppBahan = 0;

                $hppProduk = HppProduk::create([
                    'menu_id' => $menu->menu_id,
                    'forecast_id' => $forecast_id,
                    'total_bahan' => 0,
                    'total_biaya' => 0,
                    'hpp_final' => 0,
                ]);

                foreach ($menu->details as $bahan) {
                    $productId = $bahan->product_id;
                    $hppPrice = $forecastDetMap[$productId]->hpp ?? 0;

                    // Tambah total HPP bahan TANPA dikalikan qty resep
                    $totalHppBahan += $hppPrice;

                    HppProdukDet::create([
                        'hpp_produk_id' => $hppProduk->id,
                        'product_id' => $productId,
                        'hpp_price' => $hppPrice,
                        'keterangan' => $bahan->product->product_name ?? '',
                    ]);
                }

                $hppFinal = $totalHppBahan + $biayaPerProduk;

                $hppProduk->update([
                    'total_bahan' => $totalHppBahan,
                    'total_biaya' => $biayaPerProduk,
                    'hpp_final' => $hppFinal,
                ]);
            }
        });

        return redirect()->route('hpp-produk.index')->with('success', 'Perhitungan HPP berhasil disimpan.');
    }



    public function show($id)
    {
        $hpp = HppProduk::with('menu', 'forecast', 'details.product')->findOrFail($id);
        return view('hpp_produk.show', compact('hpp'));
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            HppProdukDet::where('hpp_produk_id', $id)->delete();
            HppProduk::destroy($id);
        });

        return redirect()->route('hpp-produk.index')->with('success', 'Data HPP berhasil dihapus.');
    }
}
