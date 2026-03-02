<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// class SalesOrderController extends Controller
// {
//     /* =======================
//      | LIST SO
//      ======================= */
//     public function index()
//     {
//         $salesOrders = SalesOrder::with('customer')
//             ->byPartner(auth()->user()->partner_id)
//             ->latest()
//             ->paginate(15);

//         return view('partner.sales-orders.index', compact('salesOrders'));
//     }

//     /* =======================
//      | FORM CREATE
//      ======================= */
//     public function create()
//     {
//         $customers = Customer::where('partner_id', auth()->user()->partner_id)
//             ->orderBy('nama')
//             ->get();

//         return view('partner.sales-orders.create', compact('customers'));
//     }

//     /* =======================
//      | STORE (INTI TRANSAKSI)
//      ======================= */
//     public function store(Request $request)
//     {
//         $request->validate([
//             'customer_id' => 'required|exists:customers,id',
//             'so_date' => 'required|date',
//             'payment_term' => 'required|string',
//             'delivery_address' => 'required|string',

//             'items' => 'required|array|min:1',
//             'items.*.item_name' => 'required|string',
//             'items.*.quantity' => 'required|numeric|min:0.01',
//             'items.*.unit' => 'required|string',
//             'items.*.unit_price' => 'required|numeric|min:0',
//         ]);

//         DB::transaction(function () use ($request) {

//             /* =======================
//              | 1. CREATE SO HEADER
//              ======================= */
//             $salesOrder = SalesOrder::create([
//                 'partner_id' => auth()->user()->partner_id,
//                 'customer_id' => $request->customer_id,
//                 'so_number' => $this->generateSoNumber(),
//                 'so_date' => $request->so_date,
//                 'project_number' => $request->project_number,
//                 'project_name' => $request->project_name,
//                 'reference_number' => $request->reference_number,
//                 'payment_term' => $request->payment_term,
//                 'delivery_address' => $request->delivery_address,
//                 'sub_total' => 0,
//                 'ppn_percentage' => 11,
//                 'ppn_amount' => 0,
//                 'grand_total' => 0,
//                 'terbilang' => '',
//                 'status' => 'draft',
//             ]);

//             /* =======================
//              | 2. CREATE ITEMS
//              ======================= */
//             $subTotal = 0;
//             $lineNumber = 1;

//             foreach ($request->items as $item) {

//                 $totalPrice = $item['quantity'] * $item['unit_price'];
//                 $subTotal += $totalPrice;

//                 SalesOrderItem::create([
//                     'sales_order_id' => $salesOrder->id,
//                     'line_number' => $lineNumber++,
//                     'item_name' => $item['item_name'],
//                     'item_code' => $item['item_code'] ?? null,
//                     'specification' => $item['specification'] ?? null,
//                     'quantity' => $item['quantity'],
//                     'unit' => $item['unit'],
//                     'unit_price' => $item['unit_price'],
//                     'total_price' => $totalPrice,
//                     'item_type' => $item['item_type'] ?? 'product',
//                 ]);
//             }

//             /* =======================
//              | 3. HITUNG PPN & TOTAL
//              ======================= */
//             $ppnAmount = $subTotal * 0.11;
//             $grandTotal = $subTotal + $ppnAmount;

//             $salesOrder->update([
//                 'sub_total' => $subTotal,
//                 'ppn_amount' => $ppnAmount,
//                 'grand_total' => $grandTotal,
//                 'terbilang' => terbilang($grandTotal),
//             ]);
//         });

//         return redirect()
//             ->route('partner.sales-orders.index')
//             ->with('success', 'Sales Order berhasil dibuat');
//     }

//     /* =======================
//      | SHOW DETAIL
//      ======================= */
//     public function show($id)
//     {
//         $salesOrder = SalesOrder::with(['customer', 'items'])
//             ->byPartner(auth()->user()->partner_id)
//             ->findOrFail($id);

//         return view('partner.sales-orders.show', compact('salesOrder'));
//     }

//     /* =======================
//      | PRINT SO
//      ======================= */
//     public function print($id)
//     {
//         $salesOrder = SalesOrder::with([
//             'partner',
//             'customer',
//             'items'
//         ])
//             ->byPartner(auth()->user()->partner_id)
//             ->findOrFail($id);

//         return view('partner.sales-orders.print', compact('salesOrder'));
//     }

//     /* =======================
//      | GENERATE SO NUMBER
//      ======================= */
//     private function generateSoNumber(): string
//     {
//         $lastSo = SalesOrder::latest('id')->first();
//         $nextNumber = $lastSo ? ((int) substr($lastSo->so_number, -4)) + 1 : 1;

//         return 'SO-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
//     }
// }
