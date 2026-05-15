<?php
// app/Http/Controllers/Sbu/DashboardController.php

namespace App\Http\Controllers\Sbu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Penawaran;
use App\Models\ItemRequest;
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
            'ekstraBonusData'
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
    private function getEkstraBonusByMonth($provinsiIds, $partnerIds, $year, $month)
    {
        // Cek apakah kolom 'ekstra_bonus' ada di tabel sales_orders
        $hasEkstraBonusColumn = Schema::hasColumn('sales_orders', 'ekstra_bonus');
        
        if ($hasEkstraBonusColumn) {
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
            
            return $query->sum('ekstra_bonus');
        }
        
        // Jika tidak ada kolom, hitung 10% dari bonus
        $bonus = $this->getBonusByMonth($provinsiIds, $partnerIds, $year, $month);
        return $bonus * 0.10; // 10% dari bonus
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
    public function getDashboardData(Request $request)
{
    try {
        $user = auth()->user();
        $sbuId = $user->sbu_id;
        $partnerId = $request->get('partner_id');
        
        if (!$sbuId) {
            return response()->json(['success' => false, 'message' => 'SBU tidak ditemukan']);
        }
        
        // Ambil semua provinsi_id yang terkait dengan SBU ini
        $provinsiIds = DB::table('sbu_koordinator_wilayah')
            ->where('sbu_koordinator_id', $sbuId)
            ->pluck('provinsi_id')
            ->toArray();
        
        // Ambil partner_id di bawah SBU ini (dengan filter jika ada)
        $partnerIds = Partner::where('sbu_koordinator_id', $sbuId)
            ->when($partnerId, function ($query) use ($partnerId) {
                return $query->where('id', $partnerId);
            })
            ->pluck('id')
            ->toArray();
        
        // ============ DATA UNTUK BAR CHART ============
        $currentYear = Carbon::now()->year;
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        
        $salesData = [];
        $bonusData = [];
        $ekstraBonusData = [];
        
        for ($month = 1; $month <= 12; $month++) {
            $totalPenjualan = $this->getSalesByMonth($provinsiIds, $partnerIds, $currentYear, $month);
            $salesData[] = round($totalPenjualan, 0);
            
            $totalBonus = $this->getBonusByMonth($provinsiIds, $partnerIds, $currentYear, $month);
            $bonusData[] = round(max(0, $totalBonus), 0);
            
            $totalEkstraBonus = $this->getEkstraBonusByMonth($provinsiIds, $partnerIds, $currentYear, $month);
            $ekstraBonusData[] = round($totalEkstraBonus, 0);
        }
        
        // ============ DATA UNTUK LINE CHART (30 HARI) ============
        $dates = [];
        $lineChartData = [];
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
            $lineChartData[] = $dailySales ? (float) $dailySales : 0;
        }
        
        // ============ STATISTIK ============
        $totalSalesOrder = $this->getTotalSalesOrder($provinsiIds, $partnerIds);
        $totalPendapatan = $this->getTotalPendapatan($provinsiIds, $partnerIds);
        
        // ============ AKTIVITAS TERBARU ============
        $recentActivities = $this->getRecentActivities($provinsiIds, $partnerIds);
        
        // Format recent activities untuk JSON
        $formattedActivities = array_map(function($activity) {
            return [
                'tanggal_so' => $activity->tanggal_so ? Carbon::parse($activity->tanggal_so)->format('d/m/Y') : '-',
                'nomor_so' => $activity->nomor_so ?? '-',
                'partner_name' => $activity->partner_name ?? '-',
                'total' => $activity->total ?? 0,
                'status' => $activity->status ?? '-'
            ];
        }, $recentActivities);
        
        return response()->json([
            'success' => true,
            'months' => $months,
            'salesData' => $salesData,
            'bonusData' => $bonusData,
            'ekstraBonusData' => $ekstraBonusData,
            'dates30Hari' => $dates,
            'data30Hari' => $lineChartData,
            'totalSalesOrder' => $totalSalesOrder,
            'totalPendapatan' => $totalPendapatan,
            'totalPenjualan' => array_sum($salesData),
            'totalBonus' => array_sum($bonusData),
            'totalEkstraBonus' => array_sum($ekstraBonusData),
            'rataPenjualan' => array_sum($salesData) / max(1, count($salesData)),
            'rataBonus' => array_sum($bonusData) / max(1, count($bonusData)),
            'rataEkstraBonus' => array_sum($ekstraBonusData) / max(1, count($ekstraBonusData)),
            'recentActivities' => $formattedActivities
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error in getDashboardData: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
}