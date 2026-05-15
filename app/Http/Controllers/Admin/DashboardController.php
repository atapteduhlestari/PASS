<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Partner;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SbuKoordinator;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil filter dari request
        $selectedSbuId = $request->input('sbu_id');
        $selectedPartnerId = $request->input('partner_id');

        // Ambil semua SBU untuk dropdown
        $sbuList = SbuKoordinator::orderBy('nama_sbu')->get(['id', 'nama_sbu']);

        // Ambil partner berdasarkan SBU yang dipilih
        $partnerList = collect();
        if ($selectedSbuId) {
            $partnerList = Partner::where('sbu_koordinator_id', $selectedSbuId)
                ->orderBy('nama_perusahaan')
                ->get(['id', 'nama_perusahaan', 'kode_partner']);
        }

        // Build query conditions berdasarkan filter
        $conditions = $this->buildFilterConditions($selectedSbuId, $selectedPartnerId);

        // Statistik Utama dengan filter
        $totalPartner = $this->getTotalPartner($selectedSbuId);
        $totalSalesOrder = $this->getTotalSalesOrder($conditions);
        $totalProduk = Product::count(); // Produk tetap global
        $totalPendapatan = $this->getTotalPendapatan($conditions);

        // Statistik Tambahan
        $totalSbu = SbuKoordinator::count();
        $totalKategori = Category::count();
        $totalUnit = Unit::count();

        // Data untuk chart dengan filter (TETAP menggunakan filter, jangan reset)
        $chartData = $this->getChartData($conditions, $selectedSbuId, $selectedPartnerId);

        // Aktivitas terbaru dengan filter
        $recentActivities = $this->getRecentActivities($conditions);

        return view('admin.dashboard', compact(
            'sbuList',
            'partnerList',
            'selectedSbuId',
            'selectedPartnerId',
            'totalPartner',
            'totalSalesOrder',
            'totalProduk',
            'totalPendapatan',
            'totalSbu',
            'totalKategori',
            'totalUnit',
            'recentActivities'
        ) + $chartData);
    }

    private function buildFilterConditions($sbuId, $partnerId)
    {
        $conditions = [];

        if ($partnerId) {
            // Ambil data partner
            $partner = Partner::find($partnerId);
            if ($partner && $partner->kabupaten_id) {
                // Filter berdasarkan kabupaten_id partner
                $conditions['kode_wilayah'] = $partner->kabupaten_id;
            }
        } elseif ($sbuId) {
            // Ambil semua provinsi_id untuk SBU ini
            $provinsiIds = DB::table('sbu_koordinator_wilayah')
                ->where('sbu_koordinator_id', $sbuId)
                ->pluck('provinsi_id')
                ->toArray();

            $conditions['provinsi_ids'] = $provinsiIds;
        }

        return $conditions;
    }

    private function getTotalPartner($sbuId)
    {
        if ($sbuId) {
            return Partner::where('sbu_koordinator_id', $sbuId)->count();
        }
        return Partner::count();
    }

    private function getTotalSalesOrder($conditions)
    {
        $query = SalesOrder::query();

        // Terapkan filter berdasarkan kondisi (sama seperti di chart)
        if (isset($conditions['kode_wilayah'])) {
            // Filter untuk partner tertentu
            $query->where('kode_wilayah', 'LIKE', $conditions['kode_wilayah'] . '%');
        } elseif (isset($conditions['provinsi_ids'])) {
            // Filter untuk semua partner di SBU
            $query->where(function ($q) use ($conditions) {
                foreach ($conditions['provinsi_ids'] as $provId) {
                    $q->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                }
            });
        }

        return $query->count();
    }

    private function getTotalPendapatan($conditions)
    {
        $query = SalesOrder::whereYear('created_at', Carbon::now()->year);

        // Terapkan filter berdasarkan kondisi (sama seperti di chart)
        if (isset($conditions['kode_wilayah'])) {
            // Filter untuk partner tertentu
            $query->where('kode_wilayah', 'LIKE', $conditions['kode_wilayah'] . '%');
        } elseif (isset($conditions['provinsi_ids'])) {
            // Filter untuk semua partner di SBU
            $query->where(function ($q) use ($conditions) {
                foreach ($conditions['provinsi_ids'] as $provId) {
                    $q->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                }
            });
        }

        return $query->sum('total');
    }

    private function getChartData($conditions, $sbuId, $partnerId)
    {
        $dates = [];
        $salesData = [];
        $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyData = [];
        $yearlyLabels = [];
        $yearlyData = [];

        // Data 30 hari
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dates[] = $date->format('d/m');

            $query = SalesOrder::whereDate('created_at', $date);

            // Terapkan filter berdasarkan kondisi
            if (isset($conditions['kode_wilayah'])) {
                // Filter untuk partner tertentu - cari kode_wilayah yang diawali dengan kabupaten_id
                $query->where('kode_wilayah', 'LIKE', $conditions['kode_wilayah'] . '%');
            } elseif (isset($conditions['provinsi_ids'])) {
                // Filter untuk semua partner di SBU
                $query->where(function ($q) use ($conditions) {
                    foreach ($conditions['provinsi_ids'] as $provId) {
                        $q->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                    }
                });
            }

            $dailySales = $query->sum('total');
            $salesData[] = $dailySales ? (float) $dailySales : 0;
        }

        // Data bulanan
        foreach (range(1, 12) as $month) {
            $query = SalesOrder::whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $month);

            if (isset($conditions['kode_wilayah'])) {
                $query->where('kode_wilayah', 'LIKE', $conditions['kode_wilayah'] . '%');
            } elseif (isset($conditions['provinsi_ids'])) {
                $query->where(function ($q) use ($conditions) {
                    foreach ($conditions['provinsi_ids'] as $provId) {
                        $q->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                    }
                });
            }

            $monthlySales = $query->sum('total');
            $monthlyData[] = $monthlySales ? (float) $monthlySales : 0;
        }

        // Data tahunan
        $currentYear = Carbon::now()->year;
        for ($i = 4; $i >= 0; $i--) {
            $year = $currentYear - $i;
            $yearlyLabels[] = $year;

            $query = SalesOrder::whereYear('created_at', $year);

            if (isset($conditions['kode_wilayah'])) {
                $query->where('kode_wilayah', 'LIKE', $conditions['kode_wilayah'] . '%');
            } elseif (isset($conditions['provinsi_ids'])) {
                $query->where(function ($q) use ($conditions) {
                    foreach ($conditions['provinsi_ids'] as $provId) {
                        $q->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                    }
                });
            }

            $yearlySales = $query->sum('total');
            $yearlyData[] = $yearlySales ? (float) $yearlySales : 0;
        }

        // // Log untuk debug
        // \Log::info('Filter Debug:', [
        //     'sbu_id' => $sbuId,
        //     'partner_id' => $partnerId,
        //     'conditions' => $conditions,
        //     'salesData_sample' => array_slice($salesData, 0, 5),
        //     'total_salesData' => array_sum($salesData)
        // ]);

        return [
            'dates' => $dates,
            'salesData' => $salesData,
            'monthlyLabels' => $monthlyLabels,
            'monthlyData' => $monthlyData,
            'yearlyLabels' => $yearlyLabels,
            'yearlyData' => $yearlyData
        ];
    }

    private function getRecentActivities($conditions)
    {
        $query = SalesOrder::query();

        // Terapkan filter berdasarkan kondisi (sama seperti di chart)
        if (isset($conditions['kode_wilayah'])) {
            // Filter untuk partner tertentu
            $query->where('kode_wilayah', 'LIKE', $conditions['kode_wilayah'] . '%');
        } elseif (isset($conditions['provinsi_ids'])) {
            // Filter untuk semua partner di SBU
            $query->where(function ($q) use ($conditions) {
                foreach ($conditions['provinsi_ids'] as $provId) {
                    $q->orWhere('kode_wilayah', 'LIKE', $provId . '%');
                }
            });
        }

        $recentOrders = $query->latest()->take(5)->get();

        if ($recentOrders->isEmpty() && (isset($conditions['kode_wilayah']) || isset($conditions['provinsi_ids']))) {
            // Jika tidak ada data dengan filter, kembalikan koleksi kosong
            return collect();
        }

        return $recentOrders->map(function ($order) {
            return (object) [
                'tanggal_so' => $order->tanggal_so,
                'nomor_so' => $order->nomor_so,
                'pemesan' => $order->pemesan ?? '-',
                'total' => $order->total,
                'status' => $order->status
            ];
        });
    }
}
