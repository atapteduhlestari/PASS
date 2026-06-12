<?php
// app/Http/Controllers/Sbu/DashboardController.php

namespace App\Http\Controllers\Sbu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Penawaran;
use App\Models\MstPipeline;
use App\Models\ItemRequest;
use App\Models\PartnerKecamatan;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Ambil sbu_id dari user
        $sbuId = $user->sbu_id;

        if (!$sbuId) {
            return view('sbu.dashboard', $this->getEmptyData());
        }

        // Ambil daftar partner untuk filter
        $partners = Partner::where('sbu_koordinator_id', $sbuId)
            ->orderBy('nama_perusahaan')
            ->get(['id', 'nama_perusahaan', 'kode_partner']);

        // Ambil partner_id dari filter (jika ada)
        $selectedPartnerId = $request->input('partner_id');

        // Ambil semua provinsi_id yang terkait dengan SBU ini
        $provinsiIds = DB::table('sbu_koordinator_wilayah')
            ->where('sbu_koordinator_id', $sbuId)
            ->pluck('provinsi_id')
            ->toArray();

        // Ambil semua partner_id di bawah SBU ini
        $partnerIds = Partner::where('sbu_koordinator_id', $sbuId)
            ->when($selectedPartnerId, function ($query) use ($selectedPartnerId) {
                return $query->where('id', $selectedPartnerId);
            })
            ->pluck('id')
            ->toArray();

        // Statistik Utama
        $totalPartner = Partner::where('sbu_koordinator_id', $sbuId)->count();

        // Total Sales Order (status completed dan filter partner via penawaran)
        $totalSalesOrder = $this->getTotalSalesOrder($provinsiIds, $partnerIds);

        // Total Item Request
        $totalItemRequest = $this->getTotalItemRequest($provinsiIds, $partnerIds);

      $totalPipeline = MstPipeline::whereHas('partner', function($query) use ($sbuId) {
        $query->where('sbu_koordinator_id', $sbuId); // Sesuaikan dengan field relasi SBU
    })
    ->count();

    $totalPenawaran = Penawaran::whereHas('partner', function($query) use ($sbuId) {
        $query->where('sbu_koordinator_id', $sbuId); // Sesuaikan dengan field relasi SBU
    })
    ->count();
        // Total Pendapatan
        $totalPendapatan = $this->getTotalPendapatan($provinsiIds, $partnerIds);

        // ============ DATA UNTUK 3 BAR CHART ============
        $currentYear = Carbon::now()->year;
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        
        $salesData = [];
        $bonusData = [];
        $ekstraBonusData = [];
        
        for ($month = 1; $month <= 12; $month++) {
            // CHART 1: Penjualan (total_setelah_diskon dari sales_orders dengan status completed)
            $totalPenjualan = $this->getSalesByMonth($provinsiIds, $partnerIds, $currentYear, $month);
            $salesData[] = round($totalPenjualan, 0);
            
            // CHART 2: Bonus (total_penjualan - total_hpp)
            $totalBonus = $this->getBonusByMonth($provinsiIds, $partnerIds, $currentYear, $month);
            $bonusData[] = round(max(0, $totalBonus), 0);
            
            // CHART 3: Ekstra Bonus
            $totalEkstraBonus = $this->getEkstraBonusByMonth($provinsiIds, $partnerIds, $currentYear, $month);
            $ekstraBonusData[] = round($totalEkstraBonus, 0);
        }
        
        // Total keseluruhan untuk ditampilkan di card
        $totalBonusYear = array_sum($bonusData);
        $totalEkstraBonusYear = array_sum($ekstraBonusData);

        // Data untuk chart line (30 hari, bulanan, tahunan)
        $chartData = $this->getChartData($provinsiIds, $partnerIds, $request);

        // Aktivitas terbaru
        $recentActivities = $this->getRecentActivities($provinsiIds, $partnerIds);

        $pipelineDetails = MstPipeline::whereIn('partner_id', $partnerIds) // partnerIds adalah ID partner di bawah SBU
    ->leftJoin('mst_pipeline_stage', 'mst_pipeline.pipeline_stage', '=', 'mst_pipeline_stage.id')
    ->leftJoin('mst_pipeline_pf', 'mst_pipeline.pipeline_pf', '=', 'mst_pipeline_pf.id')
    ->leftJoin('partners', 'mst_pipeline.partner_id', '=', 'partners.id')
    ->select(
        'mst_pipeline.slug',
        'mst_pipeline.pipeline_id',
        'mst_pipeline.pipeline_code',
        'mst_pipeline.pipeline_name',
        'mst_pipeline.estimate_value',
        'mst_pipeline_stage.stage_name as pipeline_stage_name',
        'mst_pipeline_pf.pf_name as pipeline_pf_name',
        'partners.nama_perusahaan as partner_name'
    )
    ->orderBy('mst_pipeline.create_at', 'DESC')->limit(5)
    ->get();

    $penawaranDetails = Penawaran::join('partners', 'penawaran.partner_id', '=', 'partners.id')
    ->whereIn('penawaran.partner_id', $partnerIds)
    ->select(
        'penawaran.slug',
        'penawaran.no_penawaran',
        'penawaran.no_proyek',
        'penawaran.nama_proyek',
        'penawaran.tanggal_penawaran',
        'penawaran.harga_diskon',
        'partners.nama_perusahaan as partner_name'
    )
    ->orderBy('penawaran.tanggal_penawaran', 'DESC')->limit(5)
    ->get();
    $salesOrderDetails = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
    ->whereIn('penawaran.partner_id', $partnerIds)
    ->where('sales_orders.status', 'completed')
    ->select(
        'sales_orders.slug',
        'sales_orders.nomor_so',
        'sales_orders.tanggal_so',
        'sales_orders.status',
        'sales_orders.total_setelah_diskon',
        'penawaran.no_proyek',
        'penawaran.nama_proyek',
        'partners.nama_perusahaan'
    )
    ->orderBy('sales_orders.tanggal_so', 'DESC')->limit(5)
    ->get();
    $projectWin = MstPipeline::whereIn('partner_id', $partnerIds)
    ->where('pipeline_status', 'win')  // langsung dari kolom pipeline_status
    ->count();

$projectLose = MstPipeline::whereIn('partner_id', $partnerIds)
    ->where('pipeline_status', 'lose')  // langsung dari kolom pipeline_status
    ->count();

    $totalProjectPipeline = $projectWin + $projectLose;

  $partnerKabupatenIds = Partner::where('sbu_koordinator_id', $user->sbu_id)
    ->pluck('id');

$totalPartnerKecamatan = PartnerKecamatan::whereIn('partner_induk_id', $partnerKabupatenIds)
    ->count();

// Ambil data detail partner kecamatan untuk modal
$partnerKecamatanDetails = PartnerKecamatan::whereIn('partner_induk_id', $partnerKabupatenIds)
    ->leftJoin('partners', 'partner_kecamatan.partner_induk_id', '=', 'partners.id')
    ->select(
        'partner_kecamatan.id',
        'partner_kecamatan.kode_partner',
        'partner_kecamatan.nama_perusahaan',
        'partner_kecamatan.alamat',
        'partner_kecamatan.no_hp',
        'partner_kecamatan.email',
        'partner_kecamatan.nama_pic',
        'partners.nama_perusahaan as kabupaten_name'
    )
    ->orderBy('partner_kecamatan.nama_perusahaan', 'ASC')->limit(5)
    ->get();
// Top 5 Partner berdasarkan total penjualan (sales order completed)
$topPartners = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
    ->leftJoin('wilayah_indo', 'partners.kabupaten_id', '=', 'wilayah_indo.id') // Join ke tabel wilayah
    ->whereIn('penawaran.partner_id', $partnerIds)
    ->where('sales_orders.status', 'completed')
    ->select(
        'partners.id',
        'partners.kode_partner',
        'partners.nama_perusahaan',
        'partners.kabupaten_id',
        'wilayah_indo.nama as kabupaten_nama', // Ambil nama wilayah
        DB::raw('SUM(sales_orders.total_setelah_diskon) as total_penjualan')
    )
    ->groupBy('partners.id', 'partners.kode_partner', 'partners.nama_perusahaan', 'partners.kabupaten_id', 'wilayah_indo.nama')
    ->orderBy('total_penjualan', 'DESC')
    ->limit(5)
    ->get();
    // Top 5 Customer berdasarkan total pembelian (sales order completed)
$topCustomers = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->join('customers', 'penawaran.customer_id', '=', 'customers.id')
    ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
    ->leftJoin('customer_types', 'customers.customer_type_id', '=', 'customer_types.id')
    ->whereIn('penawaran.partner_id', $partnerIds)
    ->where('sales_orders.status', 'completed')
    ->select(
        'customers.id',
        'customers.customer_name',
        'customers.company_name',
        'customer_types.kelompok as customer_type',
        'partners.nama_perusahaan',
        DB::raw('SUM(sales_orders.total_setelah_diskon) as total_pembelian')
    )
    ->groupBy('customers.id', 'customers.customer_name', 'customers.company_name', 'customer_types.kelompok', 'partners.nama_perusahaan')
    ->orderBy('total_pembelian', 'DESC')
    ->limit(5)
    ->get();
// Top 5 Produk paling banyak terjual
$topProducts = SalesOrderItem::join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
    ->join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->join('products', 'sales_order_items.product_id', '=', 'products.id')
    ->leftJoin('mst_unit', 'products.unit_id', '=', 'mst_unit.unit_id') // Join ke tabel mst_unit
    ->whereIn('penawaran.partner_id', $partnerIds)
    ->where('sales_orders.status', 'completed')
    ->select(
        'products.id',
        'products.nama_produk',
        'products.kode_produk',
        'products.unit_id',
        'mst_unit.unit_name as satuan', // Ambil nama unit dari mst_unit
        DB::raw('SUM(sales_order_items.qty) as total_qty_terjual'),
        DB::raw('SUM(sales_order_items.hpp_produk * sales_order_items.qty) as total_nilai_penjualan')
    )
    ->groupBy('products.id', 'products.nama_produk', 'products.kode_produk', 'products.unit_id', 'mst_unit.unit_name')
    ->orderBy('total_qty_terjual', 'DESC')
    ->limit(5)
    ->get();
        return view('sbu.dashboard', compact(
            'partners',
            'selectedPartnerId',
            'totalPartner',
            'totalSalesOrder',
            'totalItemRequest',
            'totalPendapatan',
            'totalBonusYear',
            'totalEkstraBonusYear',
            'recentActivities',
            'months',
            'salesData',
            'bonusData',
            'ekstraBonusData',
            'totalPipeline',
            'totalPenawaran',
            'pipelineDetails',
            'penawaranDetails',
            'salesOrderDetails',
             'projectWin', 'projectLose',
             'totalProjectPipeline',
             'totalPartnerKecamatan',
             'partnerKecamatanDetails',
             'topPartners',
             'topCustomers',
             'topProducts'
        ) + $chartData);
    }

    /**
     * Get base query for SalesOrder with partner filter via Penawaran
     * Hanya mengambil status 'completed'
     */
    private function getSalesOrderQuery($provinsiIds, $partnerIds = null)
    {
        $query = SalesOrder::where('status', 'completed')
            ->whereHas('penawaran', function ($q) use ($provinsiIds, $partnerIds) {
                // Filter berdasarkan provinsi (kode_wilayah dari penawaran)
                if (!empty($provinsiIds)) {
                    $q->where(function ($subQ) use ($provinsiIds) {
                        foreach ($provinsiIds as $provId) {
                            $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                        }
                    });
                }
                
                // Filter berdasarkan partner (dari penawaran)
                if (!empty($partnerIds)) {
                    $q->whereIn('partner_id', $partnerIds);
                }
            });
        
        return $query;
    }

    /**
     * Get sales order total by month
     */
    private function getSalesByMonth($provinsiIds, $partnerIds, $year, $month)
    {
        $query = SalesOrder::where('status', 'completed')
            ->whereYear('tanggal_so', $year)
            ->whereMonth('tanggal_so', $month)
            ->whereHas('penawaran', function ($q) use ($provinsiIds, $partnerIds) {
                if (!empty($provinsiIds)) {
                    $q->where(function ($subQ) use ($provinsiIds) {
                        foreach ($provinsiIds as $provId) {
                            $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                        }
                    });
                }
                if (!empty($partnerIds)) {
                    $q->whereIn('partner_id', $partnerIds);
                }
            });
        
        return $query->sum('total_setelah_diskon');
    }

    /**
     * Get bonus by month (total_setelah_diskon - total_hpp_produk)
     */
    private function getBonusByMonth($provinsiIds, $partnerIds, $year, $month)
    {
        // Ambil semua sales order completed di bulan ini
        $salesOrderIds = SalesOrder::where('status', 'completed')
            ->whereYear('tanggal_so', $year)
            ->whereMonth('tanggal_so', $month)
            ->whereHas('penawaran', function ($q) use ($provinsiIds, $partnerIds) {
                if (!empty($provinsiIds)) {
                    $q->where(function ($subQ) use ($provinsiIds) {
                        foreach ($provinsiIds as $provId) {
                            $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                        }
                    });
                }
                if (!empty($partnerIds)) {
                    $q->whereIn('partner_id', $partnerIds);
                }
            })
            ->pluck('id');
        
        if ($salesOrderIds->isEmpty()) {
            return 0;
        }
        
        // Hitung total HPP dari sales_order_items
        $totalHpp = SalesOrderItem::whereIn('sales_order_id', $salesOrderIds)
            ->sum(DB::raw('hpp_produk * qty'));
        
        // Hitung total penjualan setelah diskon
        $totalPenjualan = SalesOrder::whereIn('id', $salesOrderIds)->sum('total_setelah_diskon');
        
        // Bonus = total_penjualan - total_hpp
        return $totalPenjualan - $totalHpp;
    }

    /**
     * Get ekstra bonus by month
     */
    /**
 * Get ekstra bonus by month
 * Extra Bonus dihitung berdasarkan tier penjualan:
 * - ≥ 600.000.000 → 5%
 * - ≥ 400.000.000 → 3%
 * - ≥ 200.000.000 → 1.5%
 * - ≥ 50.000.000 → 0.5%
 * - < 50.000.000 → 0%
 */
private function getEkstraBonusByMonth($provinsiIds, $partnerIds, $year, $month)
{
    // Ambil total penjualan bulan ini
    $totalPenjualan = $this->getSalesByMonth($provinsiIds, $partnerIds, $year, $month);
    
    // Hitung extra bonus berdasarkan tier
    return $this->calculateExtraBonus($totalPenjualan);
}

/**
 * Calculate Extra Bonus berdasarkan tier
 */
private function calculateExtraBonus($amount)
{
    if ($amount >= 600000000) {
        return $amount * 0.05; // 5%
    } elseif ($amount >= 400000000) {
        return $amount * 0.03; // 3%
    } elseif ($amount >= 200000000) {
        return $amount * 0.015; // 1.5%
    } elseif ($amount >= 50000000) {
        return $amount * 0.005; // 0.5%
    }
    
    return 0;
}

    private function getTotalSalesOrder($provinsiIds, $partnerIds)
    {
        $query = SalesOrder::where('status', 'completed')
            ->whereHas('penawaran', function ($q) use ($provinsiIds, $partnerIds) {
                if (!empty($provinsiIds)) {
                    $q->where(function ($subQ) use ($provinsiIds) {
                        foreach ($provinsiIds as $provId) {
                            $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                        }
                    });
                }
                if (!empty($partnerIds)) {
                    $q->whereIn('partner_id', $partnerIds);
                }
            });
        
        return $query->count();
    }

    private function getTotalItemRequest($provinsiIds, $partnerIds)
    {
        $query = ItemRequest::whereHas('salesOrder', function ($q) use ($provinsiIds, $partnerIds) {
            $q->where('status', 'completed');
            
            if (!empty($provinsiIds)) {
                $q->whereHas('penawaran', function ($subQ) use ($provinsiIds) {
                    foreach ($provinsiIds as $provId) {
                        $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                    }
                });
            }
            
            if (!empty($partnerIds)) {
                $q->whereHas('penawaran', function ($subQ) use ($partnerIds) {
                    $subQ->whereIn('partner_id', $partnerIds);
                });
            }
        });
        
        return $query->count();
    }

    private function getTotalPendapatan($provinsiIds, $partnerIds)
    {
        $query = SalesOrder::where('status', 'completed')
            ->whereYear('tanggal_so', Carbon::now()->year)
            ->whereHas('penawaran', function ($q) use ($provinsiIds, $partnerIds) {
                if (!empty($provinsiIds)) {
                    $q->where(function ($subQ) use ($provinsiIds) {
                        foreach ($provinsiIds as $provId) {
                            $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                        }
                    });
                }
                if (!empty($partnerIds)) {
                    $q->whereIn('partner_id', $partnerIds);
                }
            });
        
        return $query->sum('total_setelah_diskon');
    }

    private function getChartData($provinsiIds, $partnerIds, Request $request)
    {
        $dates = [];
        $salesData = [];
        $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyData = [];
        $yearlyLabels = [];
        $yearlyData = [];

        if (!empty($provinsiIds) || !empty($partnerIds)) {
            // Data 30 hari
            for ($i = 29; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $dates[] = $date->format('d/m');

                $query = SalesOrder::where('status', 'completed')
                    ->whereDate('tanggal_so', $date)
                    ->whereHas('penawaran', function ($q) use ($provinsiIds, $partnerIds) {
                        if (!empty($provinsiIds)) {
                            $q->where(function ($subQ) use ($provinsiIds) {
                                foreach ($provinsiIds as $provId) {
                                    $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                                }
                            });
                        }
                        if (!empty($partnerIds)) {
                            $q->whereIn('partner_id', $partnerIds);
                        }
                    });

                $dailySales = $query->sum('total_setelah_diskon');
                $salesData[] = $dailySales ? (float) $dailySales : 0;
            }

            // Data bulanan
            foreach (range(1, 12) as $month) {
                $query = SalesOrder::where('status', 'completed')
                    ->whereYear('tanggal_so', Carbon::now()->year)
                    ->whereMonth('tanggal_so', $month)
                    ->whereHas('penawaran', function ($q) use ($provinsiIds, $partnerIds) {
                        if (!empty($provinsiIds)) {
                            $q->where(function ($subQ) use ($provinsiIds) {
                                foreach ($provinsiIds as $provId) {
                                    $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                                }
                            });
                        }
                        if (!empty($partnerIds)) {
                            $q->whereIn('partner_id', $partnerIds);
                        }
                    });

                $monthlySales = $query->sum('total_setelah_diskon');
                $monthlyData[] = $monthlySales ? (float) $monthlySales : 0;
            }

            // Data tahunan
            $currentYear = Carbon::now()->year;
            for ($i = 4; $i >= 0; $i--) {
                $year = $currentYear - $i;
                $yearlyLabels[] = $year;

                $query = SalesOrder::where('status', 'completed')
                    ->whereYear('tanggal_so', $year)
                    ->whereHas('penawaran', function ($q) use ($provinsiIds, $partnerIds) {
                        if (!empty($provinsiIds)) {
                            $q->where(function ($subQ) use ($provinsiIds) {
                                foreach ($provinsiIds as $provId) {
                                    $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                                }
                            });
                        }
                        if (!empty($partnerIds)) {
                            $q->whereIn('partner_id', $partnerIds);
                        }
                    });

                $yearlySales = $query->sum('total_setelah_diskon');
                $yearlyData[] = $yearlySales ? (float) $yearlySales : 0;
            }
        }

        return [
            'dates' => $dates,
            'salesData' => $salesData,
            'monthlyLabels' => $monthlyLabels,
            'monthlyData' => $monthlyData,
            'yearlyLabels' => $yearlyLabels,
            'yearlyData' => $yearlyData
        ];
    }

    private function getRecentActivities($provinsiIds, $partnerIds)
    {
        $query = SalesOrder::with(['penawaran.partner'])
            ->where('status', 'completed')
            ->whereHas('penawaran', function ($q) use ($provinsiIds, $partnerIds) {
                if (!empty($provinsiIds)) {
                    $q->where(function ($subQ) use ($provinsiIds) {
                        foreach ($provinsiIds as $provId) {
                            $subQ->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                        }
                    });
                }
                if (!empty($partnerIds)) {
                    $q->whereIn('partner_id', $partnerIds);
                }
            });

        return $query->latest('tanggal_so')
            ->take(10)
            ->get()
            ->map(function ($order) {
                $partnerName = $order->penawaran->partner->nama_perusahaan ?? '-';
                
                return (object) [
                    'tanggal_so' => $order->tanggal_so,
                    'nomor_so' => $order->nomor_so,
                    'partner_name' => $partnerName,
                    'total' => $order->total_setelah_diskon,
                    'status' => $order->status
                ];
            })->toArray();
    }

    private function getEmptyData()
    {
        return [
            'partners' => [],
            'selectedPartnerId' => null,
            'totalPartner' => 0,
            'totalSalesOrder' => 0,
            'totalItemRequest' => 0,
            'totalPendapatan' => 0,
            'totalBonusYear' => 0,
            'totalEkstraBonusYear' => 0,
            'dates' => [],
            'salesData' => [],
            'monthlyLabels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
            'monthlyData' => [],
            'yearlyLabels' => [],
            'yearlyData' => [],
            'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
            'bonusData' => [],
            'ekstraBonusData' => [],
            'recentActivities' => []
        ];
    }
public function getData(Request $request)
{
    try {
        $user = auth()->user();
        $sbuId = $user->sbu_id;
        $selectedPartnerId = $request->partner_id;
        
        if (!$sbuId) {
            return response()->json(['success' => false, 'message' => 'SBU tidak ditemukan'], 404);
        }
        
        // Ambil SEMUA partner IDs (untuk Top Partner yang tidak berubah)
        $allPartnerIds = Partner::where('sbu_koordinator_id', $sbuId)
            ->pluck('id')
            ->toArray();
        
        // Ambil partner IDs dengan filter (untuk data yang berubah)
        $partnerQuery = Partner::where('sbu_koordinator_id', $sbuId);
        
        if ($selectedPartnerId && $selectedPartnerId != '') {
            $partnerQuery->where('id', $selectedPartnerId);
        }
        
        $partnerIds = $partnerQuery->pluck('id')->toArray();
        
        // Jika tidak ada partner, return data kosong
        if (empty($partnerIds)) {
            return response()->json([
                'success' => true,
                'totalPipeline' => 0,
                'projectWin' => 0,
                'projectLose' => 0,
                'totalPenawaran' => 0,
                'totalSalesOrder' => 0,
                'totalItemRequest' => 0,
                'totalPartnerKecamatan' => 0,
                'topCustomers' => [],
                'topProducts' => [],
            ]);
        }
        
        // Hitung data yang berubah sesuai filter
        $totalPipeline = MstPipeline::whereIn('partner_id', $partnerIds)->count();
        
        $projectWin = MstPipeline::whereIn('partner_id', $partnerIds)
            ->where('pipeline_status', 'win')
            ->count();
            
        $projectLose = MstPipeline::whereIn('partner_id', $partnerIds)
            ->where('pipeline_status', 'lose')
            ->count();
        
        $totalPenawaran = Penawaran::whereIn('partner_id', $partnerIds)->count();
        
        $totalSalesOrder = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
            ->whereIn('penawaran.partner_id', $partnerIds)
            ->where('sales_orders.status', 'completed')
            ->count();
        
        // Total Item Request
        $totalItemRequest = ItemRequest::whereHas('salesOrder.penawaran', function($q) use ($partnerIds) {
            $q->whereIn('partner_id', $partnerIds);
        })->count();
        
        // Total Partner Kecamatan
        $partnerKabupatenIds = Partner::where('sbu_koordinator_id', $sbuId)
            ->when($selectedPartnerId && $selectedPartnerId != '', function ($query) use ($selectedPartnerId) {
                return $query->where('id', $selectedPartnerId);
            })
            ->pluck('id');
        $totalPartnerKecamatan = PartnerKecamatan::whereIn('partner_induk_id', $partnerKabupatenIds)->count();
        
        // Top 5 Customer (berubah sesuai filter)
        $topCustomers = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
            ->join('customers', 'penawaran.customer_id', '=', 'customers.id')
            ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
            ->leftJoin('customer_types', 'customers.customer_type_id', '=', 'customer_types.id')
            ->whereIn('penawaran.partner_id', $partnerIds)
            ->where('sales_orders.status', 'completed')
            ->select(
                'customers.customer_name',
                'customers.company_name',
                'customer_types.kelompok as customer_type',
                'partners.nama_perusahaan',
                DB::raw('SUM(sales_orders.total_setelah_diskon) as total_pembelian')
            )
            ->groupBy('customers.customer_name', 'customers.company_name', 'customer_types.kelompok', 'partners.nama_perusahaan')
            ->orderBy('total_pembelian', 'DESC')
            ->limit(5)
            ->get();
        
        // Top 5 Produk (berubah sesuai filter)
        $topProducts = SalesOrderItem::join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
            ->join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
            ->join('products', 'sales_order_items.product_id', '=', 'products.id')
            ->leftJoin('mst_unit', 'products.unit_id', '=', 'mst_unit.unit_id')
            ->whereIn('penawaran.partner_id', $partnerIds)
            ->where('sales_orders.status', 'completed')
            ->select(
                'products.nama_produk',
                'products.kode_produk',
                'mst_unit.unit_name as satuan',
                DB::raw('SUM(sales_order_items.qty) as total_qty_terjual'),
                DB::raw('SUM(sales_order_items.hpp_produk * sales_order_items.qty) as total_nilai_penjualan')
            )
            ->groupBy('products.nama_produk', 'products.kode_produk', 'mst_unit.unit_name')
            ->orderBy('total_qty_terjual', 'DESC')
            ->limit(5)
            ->get();
        
        return response()->json([
            'success' => true,
            'totalPipeline' => $totalPipeline,
            'projectWin' => $projectWin,
            'projectLose' => $projectLose,
            'totalPenawaran' => $totalPenawaran,
            'totalSalesOrder' => $totalSalesOrder,
            'totalItemRequest' => $totalItemRequest,
            'totalPartnerKecamatan' => $totalPartnerKecamatan,
            'topCustomers' => $topCustomers,
            'topProducts' => $topProducts,
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Dashboard data error: ' . $e->getMessage() . ' at line ' . $e->getLine());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'line' => $e->getLine()
        ], 500);
    }
}
}