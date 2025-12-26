<?php

namespace App\Http\Controllers;

use App\Models\TrnForecastPurchase;
use App\Models\TrnForecastPurchaseDet;
use App\Models\TrnForecastSales;
use App\Models\MstProduct;
use App\Models\Menu;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForecastPurchaseController extends Controller
{
    public function index()
    {
        $forecastPurchases = TrnForecastPurchase::with('forecastSales')->paginate(10);
        return view('forecast_purchase.index', compact('forecastPurchases'));
    }

    public function create()
    {
        $forecastSales = TrnForecastSales::orderBy('forecast_date', 'desc')->get();
        return view('forecast_purchase.create', compact('forecastSales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'forecast_id' => 'required|exists:trn_forecast_sales,forecast_id',
        ]);

        DB::beginTransaction();

        try {
            $forecastSales = TrnForecastSales::with('details.menu.product', 'details.menu.details')->findOrFail($request->forecast_id);
            $year = date('Y');
            $last = TrnForecastPurchase::whereYear('forecast_date', $year)->latest('forecast_purchase_id')->first();
            $lastNumber = $last ? intval(substr($last->forecast_no, -4)) : 0;
            $forecastNo = 'FP' . $year . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

            $purchase = TrnForecastPurchase::create([
                'forecast_no' => $forecastNo,
                'forecast_date' => now(),
                'forecast_id' => $forecastSales->forecast_id,
                'create_user' => auth()->id(),
                'update_user' => auth()->id(),
                'update_date' => now(),
            ]);

            $bahanBakuAggregated = [];

            foreach ($forecastSales->details as $detail) {
                $menu = $detail->menu;
                $product = $menu?->product;

                if (!$product) {
                    throw new \Exception("Detail forecast sales ID {$detail->id} tidak memiliki produk.");
                }

                if ($product->product_type === 'F') {

                    // Finish good harus punya menu
                    $menu = $product->menu;
                    if (!$menu || $menu->details->isEmpty()) {
                        throw new \Exception("Produk {$product->product_name} tidak memiliki resep/bahan baku (menu).");
                    }

                    foreach ($menu->details as $bahan) {
                        $key = $bahan->product_id;
                        $qtyNeed = $detail->qty * $bahan->qty;

                        if (!isset($bahanBakuAggregated[$key])) {
                            $bahanBakuAggregated[$key] = [
                                'product_id' => $bahan->product_id,
                                'qty_need' => 0,
                                'unit_id' => $bahan->unit_id,
                                'convertion_value' => $bahan->convertion_value,
                            ];
                        }

                        $bahanBakuAggregated[$key]['qty_need'] += $qtyNeed;
                    }
                }
            }

            foreach ($bahanBakuAggregated as $bahan) {
                TrnForecastPurchaseDet::create([
                    'forecast_purchase_id' => $purchase->forecast_purchase_id,
                    'product_id' => $bahan['product_id'],
                    'qty_need' => $bahan['qty_need'],
                    'unit_id' => $bahan['unit_id'],
                    'convertion_value' => $bahan['convertion_value'],
                    'qty_small' => 0,
                    'supplier_det_id' => null,
                    'qty' => 0,
                    'total_price' => 0,
                    'unit_price' => 0,
                ]);
            }

            DB::commit();

            return redirect()->route('forecast_purchase.edit', $purchase->forecast_purchase_id)
                ->with('success', 'Forecast purchase berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal membuat forecast purchase: ' . $e->getMessage()])
                ->withInput();
        }
    }


    public function edit($id)
    {
        $forecastPurchase = TrnForecastPurchase::with('details.product', 'details.supplierDetail', 'details.unit')->findOrFail($id);
        $suppliers = Supplier::where('is_active', 1)
            ->with(['supplierDetails.product', 'supplierDetails.unit'])
            ->get();
            $forecastPurchase = TrnForecastPurchase::with('details.product', 'details.supplierDetail', 'details.unit')->findOrFail($id);
        $totalForecastQty = optional($forecastPurchase->forecastSales)?->details->sum('qty') ?? 1;



        $suppliersByProduct = [];

        foreach ($suppliers as $supplier) {
            $productNames = $supplier->supplierDetails->map(fn($sd) => $sd->product->product_name)->unique()->toArray();

            foreach ($supplier->supplierDetails as $supplierDetail) {
                $productId = $supplierDetail->product_id;

                if (!isset($suppliersByProduct[$productId])) {
                    $suppliersByProduct[$productId] = [];
                }

                $suppliersByProduct[$productId][] = (object)[
                    'id' => $supplierDetail->id,
                    'supplier_name' => $supplier->supplier_name,
                    'unit_price' => $supplierDetail->unit_price,
                    'unit_id' => $supplierDetail->unit_id,
                    'convertion_value' => $supplierDetail->convertion_value,
                    'unit_name' => $supplierDetail->unit->unit_name ?? '',
                ];
            }
        }

        $convertionValues = [];
        foreach ($forecastPurchase->details as $det) {
            $convertionValues[$det->id] = $det->convertion_value;
        }

        return view('forecast_purchase.edit', compact('forecastPurchase', 'suppliersByProduct', 'convertionValues', 'totalForecastQty'));
    }


    public function update(Request $request, $id)
    {
        $purchase = TrnForecastPurchase::with('details')->findOrFail($id);

        $request->validate([
            'forecast_date' => 'required|date',
            'details' => 'required|array',
            'details.*.qty' => 'required|numeric|min:0',
            'details.*.convertion' => 'required|numeric|min:0.0001',
            'details.*.supplier_det_id' => 'required|exists:mst_supplier_det,id',
            'details.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Update tanggal forecast
            $purchase->update([
                'forecast_date' => $request->input('forecast_date'),
                'update_user' => auth()->id(),
                'update_date' => now(),
            ]);

            foreach ($request->input('details') as $detailId => $detailData) {
                $detail = $purchase->details()->find($detailId);
                if (!$detail) {
                    continue;
                }

                $qty = floatval($detailData['qty']); // qty pembelian user input
                $convertion = floatval($detailData['convertion']);
                $supplierDetId = $detailData['supplier_det_id'];
                $unitPrice = floatval($detailData['unit_price']);

                $qtySmall = $qty * $convertion;
                $totalPrice = $qty * $unitPrice;

                $detail->update([

                    'qty' => $qty, // qty pembelian dari supplier (user input)
                    'convertion_value' => $convertion,
                    'supplier_det_id' => $supplierDetId,
                    'unit_price' => $unitPrice,
                    'qty_small' => $qtySmall,
                    'total_price' => $totalPrice,
                ]);
            }

            DB::commit();

            return redirect()->route('forecast_purchase.index')
                ->with('success', 'Forecast pembelian berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()
                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()])
                ->withInput();
        }
    }




    public function show($id)
    {
        $forecastPurchase = TrnForecastPurchase::with('details.product', 'details.unit', 'details.supplierDetail.supplier')->findOrFail($id);
        return view('forecast_purchase.show', compact('forecastPurchase')); 

    }

    public function destroy($id)
    {
        $purchase = TrnForecastPurchase::findOrFail($id);
        DB::transaction(function () use ($purchase) {
            $purchase->details()->delete();
            $purchase->delete();
        });
        return redirect()->route('forecast_purchase.index')->with('success', 'Forecast purchase berhasil dihapus.');
    }
}
