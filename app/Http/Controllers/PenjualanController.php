<?php

namespace App\Http\Controllers;

use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenjualanController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories')->get();

        $products = DB::table('mst_menu as m')
            ->join('mst_product as p', 'm.product_id', '=', 'p.product_id')
            ->join('mst_product_unit as pu', 'p.product_id', '=', 'pu.product_id')
            ->join('mst_unit as u', 'pu.unit_id', '=', 'u.unit_id')
            ->leftJoin('product_categories as pc', 'p.product_id', '=', 'pc.product_id')
            ->select(
                'pu.id as product_unit_id',
                'm.menu_name as product_name',
                'm.gambar as image_path',
                'pu.unit_price',
                'u.unit_name',
                'pc.category_id'
            )
            ->whereNotNull('pu.unit_price')
            ->get();


        return view('Penjualan.index', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_unit_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'uang_tunai' => 'required|numeric|min:0'
        ]);

        $total = collect($request->items)->sum(function ($item) {
            return $item['quantity'] * $item['unit_price'];
        });

        $uangTunai = $request->uang_tunai;
        $kembalian = max(0, $uangTunai - $total);

        DB::beginTransaction();
        try {
            $order = SalesOrder::create([
                'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
                'total' => $total,
                'payment_method' => 'cash',
                'uang_tunai' => $uangTunai,
                'kembalian' => $kembalian,
            ]);

            foreach ($request->items as $item) {
                SalesOrderItem::create([
                    'sales_order_id' => $order->id,
                    'product_unit_id' => $item['product_unit_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'order_id' => $order->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function invoice($id)
    {
        $order = SalesOrder::with('items')->findOrFail($id);

        $items = DB::table('sales_order_items as soi')
            ->join('mst_product_unit as pu', 'soi.product_unit_id', '=', 'pu.id')
            ->join('mst_product as p', 'pu.product_id', '=', 'p.product_id')
            ->join('mst_unit as u', 'pu.unit_id', '=', 'u.unit_id')
            ->leftJoin('mst_menu as m', 'm.product_id', '=', 'p.product_id')
            ->where('soi.sales_order_id', $order->id)
            ->select(
                'p.product_name',
                'm.menu_name',
                'm.gambar as image_path',
                'u.unit_name',
                'soi.quantity',
                'soi.unit_price',
                'soi.total_price'
            )
            ->get();

        return view('Penjualan.invoice', compact('order', 'items'));
    }
}
