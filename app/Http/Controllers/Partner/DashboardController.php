<?php
// app/Http/Controllers/Partner/DashboardController.php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Penawaran;
use App\Models\PartnerKecamatan;
use App\Models\Customer;
use App\Models\MstPipeline;
use App\Models\Partner;
use App\Models\ItemRequest;
use App\Models\Product; // Tambahkan model Product
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
  public function index()
{
    $user = auth()->user();
    $partner = $user->partner;

    if (!$partner) {
        return view('partner.dashboard', [
            'totalPenjualan' => 0,
            'totalTransaksi' => 0,
            'dates' => [],
            'salesData' => [],
            'monthlyLabels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
            'monthlyData' => [],
            'yearlyLabels' => [],
            'yearlyData' => [],
            'barLabels' => [],
            'penjualanBarData' => [],
            'bonusBarData' => [],
            'extraBonusBarData' => [],
            'topProducts' => [],
            'topProductsLabels' => [],
            'topProductsData' => [],
            'pipelineDetails' => [],
            'topProductsUnit' => [] // <-- TAMBAHKAN INI
        ]);
    }

    // Query dasar untuk SalesOrder milik partner ini dengan status completed
    $baseQuery = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
        ->where('penawaran.partner_id', $partner->id)
        ->where('sales_orders.status', 'completed')
        ->select('sales_orders.*')->distinct();

    // Hitung total penjualan tahun ini
    $totalPenjualan = (clone $baseQuery)
        ->whereYear('sales_orders.created_at', Carbon::now()->year)
        ->sum('sales_orders.total_setelah_diskon');

        $totalPipeline = MstPipeline::where('partner_id', $partner->id)
    ->count(); // Sesuaikan nama kolom nominal
    $proyekMenang = MstPipeline::where('partner_id', $partner->id)
    ->where('pipeline_status', 'win') // Sesuaikan nilai status win
    ->count();

// Hitung jumlah pipeline yang kalah (lose)
$proyekKalah = MstPipeline::where('partner_id', $partner->id)
    ->where('pipeline_status', 'lose') // Sesuaikan nilai status lose
    ->count();

    $totalPartnerKecamatan = PartnerKecamatan::where('partner_induk_id', $partner->id)
    ->count();

    $totalPenawaran = Penawaran::where('partner_id', $partner->id)->count();

    $totalSO = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->where('penawaran.partner_id', $partner->id)
    ->count('sales_orders.id');
    $totalItemRequest = ItemRequest::join('sales_orders', 'item_requests.nomor_ref_so', '=', 'sales_orders.nomor_so')
    ->join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->where('penawaran.partner_id', $partner->id)
    ->count('item_requests.id');

 $pipelineDetails = MstPipeline::where('mst_pipeline.partner_id', $partner->id)
    ->leftJoin('mst_pipeline_stage', 'mst_pipeline.pipeline_stage', '=', 'mst_pipeline_stage.id')
    ->leftJoin('mst_pipeline_pf', 'mst_pipeline.pipeline_pf', '=', 'mst_pipeline_pf.id')
    ->select(
        'mst_pipeline.pipeline_id',
        'mst_pipeline.pipeline_code',
        'mst_pipeline.pipeline_name',
        'mst_pipeline.estimate_value',
        'mst_pipeline_stage.stage_name as pipeline_stage_name',
        'mst_pipeline_pf.pf_name as pipeline_pf_name'
    )
    ->orderBy('mst_pipeline.create_at', 'DESC')->limit('5')
    ->get();

    $partnerKecamatanDetails = PartnerKecamatan::where('partner_induk_id', $partner->id)
    ->select('id', 'kode_partner', 'nama_perusahaan', 'alamat', 'no_hp', 'email')
    ->orderBy('nama_perusahaan', 'ASC')->limit(5)
    ->get();
    $penawaranDetails = Penawaran::where('partner_id', $partner->id)
    ->select('id', 'no_proyek', 'no_penawaran', 'nama_proyek', 'tanggal_penawaran', 'harga_diskon')
    ->orderBy('tanggal_penawaran', 'DESC')->limit(5)
    ->get();
$totalPenjualanSO = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->where('penawaran.partner_id', $partner->id)
    ->where('sales_orders.status', 'completed')
    ->sum('sales_orders.total_setelah_diskon');

// Total HPP dari sales_order_items
$totalHpp = SalesOrderItem::join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
    ->join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->where('penawaran.partner_id', $partner->id)
    ->where('sales_orders.status', 'completed')
    ->selectRaw('SUM(sales_order_items.hpp_produk * sales_order_items.qty) as total_hpp')
    ->value('total_hpp');

// Hitung laba rugi
$labaRugi = $totalPenjualanSO - $totalHpp;

$topCustomers = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->join('customers', 'penawaran.customer_id', '=', 'customers.id')
    ->join('customer_types', 'customers.customer_type_id', '=', 'customer_types.id') // Join ke customer_types
    ->where('penawaran.partner_id', $partner->id)
    ->where('sales_orders.status', 'completed')
    ->select(
        'customers.id',
        'customers.customer_name',
        'customers.company_name',
        'customers.email',
        'customers.phone',
        'customer_types.kelompok as customer_type', // Ambil nama tipe customer
        DB::raw('SUM(sales_orders.total_setelah_diskon) as total_pembelian')
    )
    ->groupBy('customers.id', 'customers.customer_name', 'customers.company_name', 'customer_types.kelompok','customers.email','customers.phone')
    ->orderBy('total_pembelian', 'DESC')
    ->limit(5)
    ->get();

    // Hitung total transaksi tahun ini
 $totalTransaksi = (clone $baseQuery)
    ->whereYear('sales_orders.created_at', Carbon::now()->year)
    ->where('sales_orders.status', 'completed')  // 🔥 TAMBAHKAN INI
    ->count('sales_orders.id');

    // Data untuk chart 30 hari terakhir
    $dates = [];
    $salesData = [];

    for ($i = 29; $i >= 0; $i--) {
        $date = Carbon::now()->subDays($i);
        $dates[] = $date->format('d/m');

        $dailySales = (clone $baseQuery)
            ->whereDate('sales_orders.created_at', $date)
            ->sum('sales_orders.total_setelah_diskon');

        $salesData[] = $dailySales ? (float) $dailySales : 0;
    }

    // Data untuk bulanan
    $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
    $monthlyData = [];

    foreach (range(1, 12) as $month) {
        $monthlySales = (clone $baseQuery)
            ->whereYear('sales_orders.created_at', Carbon::now()->year)
            ->whereMonth('sales_orders.created_at', $month)
            ->sum('sales_orders.total_setelah_diskon');

        $monthlyData[] = $monthlySales ? (float) $monthlySales : 0;
    }

    // Data untuk tahunan
    $yearlyLabels = [];
    $yearlyData = [];
    $currentYear = Carbon::now()->year;

    for ($i = 4; $i >= 0; $i--) {
        $year = $currentYear - $i;
        $yearlyLabels[] = $year;

        $yearlySales = (clone $baseQuery)
            ->whereYear('sales_orders.created_at', $year)
            ->sum('sales_orders.total_setelah_diskon');

        $yearlyData[] = $yearlySales ? (float) $yearlySales : 0;
    }

    // ========== DATA UNTUK BAR CHARTS (6 BULAN TERAKHIR) ==========
    
    $months = collect();
    for ($i = 5; $i >= 0; $i--) {
        $months->push(Carbon::now()->subMonths($i));
    }
    
    $barLabels = $months->map(fn($m) => $m->format('M'))->toArray();
    
    // CHART 1: Penjualan (Total Setelah Diskon)
    $penjualanBarData = [];
    foreach ($months as $month) {
        $totalPenjualanBulan = (clone $baseQuery)
            ->whereYear('sales_orders.created_at', $month->year)
            ->whereMonth('sales_orders.created_at', $month->month)
            ->sum('sales_orders.total_setelah_diskon');
        
        $penjualanBarData[] = $totalPenjualanBulan ? (float) $totalPenjualanBulan : 0;
    }
    
    // CHART 2: Bonus (Laba Kotor = Penjualan - HPP)
    $bonusBarData = [];
    foreach ($months as $month) {
        // Ambil total penjualan bulan ini
        $totalPenjualanBulan = (clone $baseQuery)
            ->whereYear('sales_orders.created_at', $month->year)
            ->whereMonth('sales_orders.created_at', $month->month)
            ->sum('sales_orders.total_setelah_diskon');
        
        // Ambil no_penawaran bulan ini
        $noPenawaranList = (clone $baseQuery)
            ->whereYear('sales_orders.created_at', $month->year)
            ->whereMonth('sales_orders.created_at', $month->month)
            ->pluck('sales_orders.no_penawaran')
            ->toArray();
        
        // Hitung total HPP dari SalesOrderItem
        $totalHppBulan = 0;
        if (!empty($noPenawaranList)) {
            $totalHppBulan = SalesOrderItem::whereHas('salesOrder', function($query) use ($noPenawaranList, $month) {
                    $query->whereIn('no_penawaran', $noPenawaranList)
                        ->where('status', 'completed');
                })
                ->sum('hpp_produk');
        }
        
        // Laba Kotor = Penjualan - HPP
        $labaKotor = ($totalPenjualanBulan ?? 0) - ($totalHppBulan ?? 0);
        $bonusBarData[] = $labaKotor > 0 ? (float) $labaKotor : 0;
    }
    
    // CHART 3: Extra Bonus (berdasarkan tier penjualan)
    $extraBonusBarData = [];
    foreach ($months as $month) {
        $totalPenjualanBulan = (clone $baseQuery)
            ->whereYear('sales_orders.created_at', $month->year)
            ->whereMonth('sales_orders.created_at', $month->month)
            ->sum('sales_orders.total_setelah_diskon');
        
        $penjualan = $totalPenjualanBulan ?? 0;
        $extraBonus = 0;
        
        // Hitung extra bonus berdasarkan tier
        if ($penjualan >= 600000000) {
            $extraBonus = $penjualan * 0.05; // 5%
        } elseif ($penjualan >= 400000000) {
            $extraBonus = $penjualan * 0.03; // 3%
        } elseif ($penjualan >= 200000000) {
            $extraBonus = $penjualan * 0.015; // 1.5%
        } elseif ($penjualan >= 50000000) {
            $extraBonus = $penjualan * 0.005; // 0.5%
        }
        
        $extraBonusBarData[] = (float) $extraBonus;
    }

    // ========== TOP 5 PRODUK TERLARIS ==========
    $noPenawaranList = (clone $baseQuery)
        ->pluck('sales_orders.no_penawaran')
        ->toArray();

    $topProducts = [];
    $topProductsLabels = [];
    $topProductsData = [];
    $topProductsUnit = [];

     $salesOrderDetails = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->where('penawaran.partner_id', $partner->id)
    ->select(
        'sales_orders.id',
        'sales_orders.nomor_so',
        'sales_orders.tanggal_so',
        'sales_orders.status',
        'sales_orders.total_setelah_diskon',
        'penawaran.no_proyek',
        'penawaran.nama_proyek'
    )
    ->orderBy('sales_orders.tanggal_so', 'DESC')->limit('5')
    ->get();

    if (!empty($noPenawaranList)) {
        $topProducts = SalesOrderItem::select(
                'product_id',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('MAX(unit) as unit')
            )
            ->whereHas('salesOrder', function($query) use ($noPenawaranList) {
                $query->whereIn('no_penawaran', $noPenawaranList)
                    ->where('status', 'completed');
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_qty', 'DESC')
            ->limit(5)
            ->get();
           

        foreach ($topProducts as $item) {
            $productName = $item->product->nama_produk ?? 'Produk #' . $item->product_id;
            // Batasi panjang nama produk untuk chart
            if (strlen($productName) > 25) {
                $productName = substr($productName, 0, 22) . '...';
            }
            $topProductsLabels[] = $productName;
            $topProductsData[] = (int) $item->total_qty;
            $topProductsUnit[] = $item->unit ?? 'Unit';
        }
    }

    // Kirim semua data ke view
    return view('partner.dashboard', compact(
        'totalPenjualan',
        'totalTransaksi',
        'dates',
        'salesData',
        'monthlyLabels',
        'monthlyData',
        'yearlyLabels',
        'yearlyData',
        'barLabels',
        'penjualanBarData',
        'bonusBarData',
        'extraBonusBarData',
        'topProductsLabels',
        'topProductsData',
        'topProductsUnit',
        'totalPipeline',
        'proyekMenang',
        'proyekKalah',
        'totalPartnerKecamatan',
        'totalPenawaran',
        'totalSO',
        'totalItemRequest',
        'pipelineDetails',
        'partnerKecamatanDetails',
        'penawaranDetails',
        'salesOrderDetails',
        'labaRugi',
        'topCustomers'
        ));
}
}