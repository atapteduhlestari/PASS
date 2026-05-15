<?php
// app/Http/Controllers/Partner/DashboardController.php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Penawaran;
use App\Models\Partner;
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
            'topProductsUnit' => [] // <-- TAMBAHKAN INI
        ]);
    }

    // Query dasar untuk SalesOrder milik partner ini dengan status completed
    $baseQuery = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
        ->where('penawaran.partner_id', $partner->id)
        ->where('sales_orders.status', 'completed')
        ->select('sales_orders.*');

    // Hitung total penjualan tahun ini
    $totalPenjualan = (clone $baseQuery)
        ->whereYear('sales_orders.created_at', Carbon::now()->year)
        ->sum('sales_orders.total_setelah_diskon');

    // Hitung total transaksi tahun ini
    $totalTransaksi = (clone $baseQuery)
        ->whereYear('sales_orders.created_at', Carbon::now()->year)
        ->count();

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
        'topProductsUnit'
    ));
}
}