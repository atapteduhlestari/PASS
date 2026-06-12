<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Partner;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Penawaran;
use App\Models\MstPipeline;
use App\Models\SbuKoordinator;
use App\Models\ProjectRegister;
use App\Models\ItemRequest;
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

        // Atau jika project register memiliki relasi dengan partner/SBU
$totalProjectRegister = ProjectRegister::when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->whereHas('partner', function($q) use ($selectedSbuId) {
            $q->where('sbu_koordinator_id', $selectedSbuId);
        });
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('partner_id', $selectedPartnerId);
    })
    ->count();

    // Total Pipeline (dari tabel mst_pipeline)
$totalPipeline = MstPipeline::when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->whereHas('partner', function($q) use ($selectedSbuId) {
            $q->where('sbu_koordinator_id', $selectedSbuId);
        });
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('partner_id', $selectedPartnerId);
    })
    ->count();

    $totalPenawaran = Penawaran::when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->whereHas('partner', function($q) use ($selectedSbuId) {
            $q->where('sbu_koordinator_id', $selectedSbuId);
        });
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('partner_id', $selectedPartnerId);
    })
    ->count();
    // Total Item Request (dari tabel item_requests)
$totalItemRequest = ItemRequest::when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->whereHas('salesOrder.penawaran.partner', function($q) use ($selectedSbuId) {
            $q->where('sbu_koordinator_id', $selectedSbuId);
        });
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->whereHas('salesOrder.penawaran', function($q) use ($selectedPartnerId) {
            $q->where('partner_id', $selectedPartnerId);
        });
    })
    ->count();
    $projectWin = MstPipeline::when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->whereHas('partner', function($q) use ($selectedSbuId) {
            $q->where('sbu_koordinator_id', $selectedSbuId);
        });
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('partner_id', $selectedPartnerId);
    })
    ->where('pipeline_status', 'win')
    ->count();

$projectLose = MstPipeline::when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->whereHas('partner', function($q) use ($selectedSbuId) {
            $q->where('sbu_koordinator_id', $selectedSbuId);
        });
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('partner_id', $selectedPartnerId);
    })
    ->where('pipeline_status', 'lose')
    ->count();

$totalProjectPipeline = $projectWin + $projectLose;

// Top 5 SBU berdasarkan total penjualan (sales order completed)
$topSbu = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
    ->join('sbu_koordinators', 'partners.sbu_koordinator_id', '=', 'sbu_koordinators.id')
    ->where('sales_orders.status', 'completed')
    ->when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->where('partners.sbu_koordinator_id', $selectedSbuId);
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('penawaran.partner_id', $selectedPartnerId);
    })
    ->select(
        'sbu_koordinators.id',
        'sbu_koordinators.nama_sbu',
        DB::raw('SUM(sales_orders.total_setelah_diskon) as total_penjualan')
    )
    ->groupBy('sbu_koordinators.id', 'sbu_koordinators.nama_sbu')
    ->orderBy('total_penjualan', 'DESC')
    ->limit(5)
    ->get();
    // Top 5 Partner berdasarkan total penjualan (sales order completed)
$topPartners = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
    ->leftJoin('wilayah_indo', 'partners.kabupaten_id', '=', 'wilayah_indo.id')
    ->where('sales_orders.status', 'completed')
    ->when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->where('partners.sbu_koordinator_id', $selectedSbuId);
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('penawaran.partner_id', $selectedPartnerId);
    })
    ->select(
        'partners.id',
        'partners.kode_partner',
        'partners.nama_perusahaan',
        'wilayah_indo.nama as kabupaten_nama',
        DB::raw('SUM(sales_orders.total_setelah_diskon) as total_penjualan')
    )
    ->groupBy('partners.id', 'partners.kode_partner', 'partners.nama_perusahaan', 'wilayah_indo.nama')
    ->orderBy('total_penjualan', 'DESC')
    ->limit(5)
    ->get();

    // Top 5 Customer berdasarkan total pembelian (sales order completed)
$topCustomers = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->join('customers', 'penawaran.customer_id', '=', 'customers.id')
    ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
    ->leftJoin('customer_types', 'customers.customer_type_id', '=', 'customer_types.id')
    ->where('sales_orders.status', 'completed')
    ->when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->where('partners.sbu_koordinator_id', $selectedSbuId);
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('penawaran.partner_id', $selectedPartnerId);
    })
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
    ->leftJoin('mst_unit', 'products.unit_id', '=', 'mst_unit.unit_id')
    ->where('sales_orders.status', 'completed')
    ->when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->whereHas('salesOrder.penawaran.partner', function($q) use ($selectedSbuId) {
            $q->where('sbu_koordinator_id', $selectedSbuId);
        });
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->whereHas('salesOrder.penawaran', function($q) use ($selectedPartnerId) {
            $q->where('partner_id', $selectedPartnerId);
        });
    })
    ->select(
        'products.id',
        'products.nama_produk',
        'products.kode_produk',
        'mst_unit.unit_name as satuan',
        DB::raw('SUM(sales_order_items.qty) as total_qty_terjual'),
        DB::raw('SUM(sales_order_items.hpp_produk * sales_order_items.qty) as total_nilai_penjualan')
    )
    ->groupBy('products.id', 'products.nama_produk', 'products.kode_produk', 'mst_unit.unit_name')
    ->orderBy('total_qty_terjual', 'DESC')
    ->limit(5)
    ->get();

    // Ambil data detail partner untuk modal
$partnerDetails = Partner::when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->where('sbu_koordinator_id', $selectedSbuId);
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('id', $selectedPartnerId);
    })
    ->leftJoin('sbu_koordinators', 'partners.sbu_koordinator_id', '=', 'sbu_koordinators.id')
    ->leftJoin('wilayah_indo', 'partners.kabupaten_id', '=', 'wilayah_indo.id')
    ->select(
        'partners.slug',
        'partners.kode_partner',
        'partners.nama_perusahaan',
        'partners.nama_pic',
        'partners.status_partner',
        'sbu_koordinators.nama_sbu',
        'wilayah_indo.nama as wilayah_name'
    )
    ->orderBy('partners.nama_perusahaan', 'ASC')->limit(5)
    ->get();

   // Ambil data detail project register untuk modal (tanpa filter apapun)
$projectRegisterDetails = ProjectRegister::leftJoin('mst_projectreg_sh', 'mst_projectreg.id', '=', 'mst_projectreg_sh.projectreg_id')
    ->leftJoin('wilayah_indo', 'mst_projectreg.kode_wilayah_id', '=', 'wilayah_indo.id')
    ->select(
        'mst_projectreg.slug',
        'mst_projectreg.projectreg_code as atl_kode_proyek',
        'mst_projectreg.projectreg_name',
        'mst_projectreg.estimate_value',
        'wilayah_indo.nama as wilayah_name',
        'mst_projectreg_sh.send_status'
    )
    ->orderBy('mst_projectreg.created_at', 'DESC')
    ->limit(5)
    ->get();
    // Ambil data detail pipeline untuk modal
$pipelineDetails = MstPipeline::leftJoin('partners', 'mst_pipeline.partner_id', '=', 'partners.id')
    ->leftJoin('sbu_koordinators', 'partners.sbu_koordinator_id', '=', 'sbu_koordinators.id')
    ->leftJoin('mst_pipeline_stage', 'mst_pipeline.pipeline_stage', '=', 'mst_pipeline_stage.id')
    ->leftJoin('mst_pipeline_pf', 'mst_pipeline.pipeline_pf', '=', 'mst_pipeline_pf.id')
    ->when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->where('partners.sbu_koordinator_id', $selectedSbuId);
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('mst_pipeline.partner_id', $selectedPartnerId);
    })
    ->select(
        'mst_pipeline.pipeline_id',
        'mst_pipeline.slug',
        'mst_pipeline.pipeline_code as kode_proyek',
        'mst_pipeline.pipeline_name as nama_proyek',
        'mst_pipeline.estimate_value',
        'mst_pipeline_stage.stage_name as pipeline_stage',
        'mst_pipeline_pf.pf_name as pipeline_pf',
        'partners.nama_perusahaan as partner_name',
        'sbu_koordinators.nama_sbu as sbu_name'
    )
    ->orderBy('mst_pipeline.create_at', 'DESC')
    ->limit(5)
    ->get();
    // Ambil data detail penawaran untuk modal
$penawaranDetails = Penawaran::leftJoin('partners', 'penawaran.partner_id', '=', 'partners.id')
    ->leftJoin('sbu_koordinators', 'partners.sbu_koordinator_id', '=', 'sbu_koordinators.id')
    ->when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->where('partners.sbu_koordinator_id', $selectedSbuId);
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('penawaran.partner_id', $selectedPartnerId);
    })
    ->select(
        'penawaran.slug',
        'penawaran.no_penawaran',
        'penawaran.no_proyek',
        'penawaran.nama_proyek',
        'penawaran.tanggal_penawaran',
        'penawaran.harga_diskon'
    )
    ->orderBy('penawaran.tanggal_penawaran', 'DESC')
    ->limit(5)
    ->get();

    // Ambil data detail sales order untuk modal
$salesOrderDetails = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
    ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
    ->leftJoin('sbu_koordinators', 'partners.sbu_koordinator_id', '=', 'sbu_koordinators.id')
    ->where('sales_orders.status', 'completed')
    ->when($selectedSbuId, function($query) use ($selectedSbuId) {
        $query->where('partners.sbu_koordinator_id', $selectedSbuId);
    })
    ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
        $query->where('penawaran.partner_id', $selectedPartnerId);
    })
    ->select(
        'sales_orders.slug',
        'sales_orders.nomor_so',
        'sales_orders.tanggal_so',
        'sales_orders.status',
        'sales_orders.total_setelah_diskon',
        'penawaran.no_proyek',
        'penawaran.nama_proyek',
        'partners.nama_perusahaan',
        'sbu_koordinators.nama_sbu as sbu_name'
    )
    ->orderBy('sales_orders.tanggal_so', 'DESC')
    ->limit(5)
    ->get();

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
            'recentActivities',
            'totalProjectRegister',
            'totalPipeline',
            'totalPenawaran',
            'totalItemRequest',
            'projectWin',
            'projectLose',
            'totalProjectPipeline',
            'topSbu',
            'topPartners',
            'topCustomers',
            'topProducts',
            'partnerDetails',
            'projectRegisterDetails',
            'pipelineDetails',
            'penawaranDetails',
            'salesOrderDetails'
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
  public function getDashboardData(Request $request)
{
    // Log awal untuk debug
    \Log::info('getDashboardData called', [
        'sbu_id' => $request->sbu_id,
        'partner_id' => $request->partner_id,
        'user_id' => auth()->id()
    ]);
    
    try {
        $selectedSbuId = $request->sbu_id;
        $selectedPartnerId = $request->partner_id;
        
        \Log::info('Starting queries with filters', [
            'selectedSbuId' => $selectedSbuId,
            'selectedPartnerId' => $selectedPartnerId
        ]);
        
        // Data yang berubah sesuai filter
        $totalPartner = Partner::when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->where('sbu_koordinator_id', $selectedSbuId);
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->where('id', $selectedPartnerId);
            })
            ->count();
        
        \Log::info('totalPartner: ' . $totalPartner);
        
        $totalSalesOrder = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
            ->where('sales_orders.status', 'completed')
            ->when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->whereHas('penawaran.partner', function($q) use ($selectedSbuId) {
                    $q->where('sbu_koordinator_id', $selectedSbuId);
                });
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->where('penawaran.partner_id', $selectedPartnerId);
            })
            ->count();
        
        \Log::info('totalSalesOrder: ' . $totalSalesOrder);
        
        $totalPenawaran = Penawaran::when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->whereHas('partner', function($q) use ($selectedSbuId) {
                    $q->where('sbu_koordinator_id', $selectedSbuId);
                });
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->where('partner_id', $selectedPartnerId);
            })
            ->count();
        
        \Log::info('totalPenawaran: ' . $totalPenawaran);
        
        $totalPipeline = MstPipeline::when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->whereHas('partner', function($q) use ($selectedSbuId) {
                    $q->where('sbu_koordinator_id', $selectedSbuId);
                });
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->where('partner_id', $selectedPartnerId);
            })
            ->count();
        
        \Log::info('totalPipeline: ' . $totalPipeline);
        
       $totalProjectRegister = ProjectRegister::count();
        
        \Log::info('totalProjectRegister: ' . $totalProjectRegister);
        
        $totalItemRequest = ItemRequest::when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->whereHas('salesOrder.penawaran.partner', function($q) use ($selectedSbuId) {
                    $q->where('sbu_koordinator_id', $selectedSbuId);
                });
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->whereHas('salesOrder.penawaran', function($q) use ($selectedPartnerId) {
                    $q->where('partner_id', $selectedPartnerId);
                });
            })
            ->count();
        
        \Log::info('totalItemRequest: ' . $totalItemRequest);
        
        $projectWin = MstPipeline::when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->whereHas('partner', function($q) use ($selectedSbuId) {
                    $q->where('sbu_koordinator_id', $selectedSbuId);
                });
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->where('partner_id', $selectedPartnerId);
            })
            ->where('pipeline_status', 'win')
            ->count();
        
        $projectLose = MstPipeline::when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->whereHas('partner', function($q) use ($selectedSbuId) {
                    $q->where('sbu_koordinator_id', $selectedSbuId);
                });
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->where('partner_id', $selectedPartnerId);
            })
            ->where('pipeline_status', 'lose')
            ->count();
        
        \Log::info('projectWin: ' . $projectWin . ', projectLose: ' . $projectLose);
        
        // Top 5 SBU
        $topSbu = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
            ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
            ->join('sbu_koordinators', 'partners.sbu_koordinator_id', '=', 'sbu_koordinators.id')
            ->where('sales_orders.status', 'completed')
            ->when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->where('partners.sbu_koordinator_id', $selectedSbuId);
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->where('penawaran.partner_id', $selectedPartnerId);
            })
            ->select(
                'sbu_koordinators.nama_sbu',
                DB::raw('SUM(sales_orders.total_setelah_diskon) as total_penjualan')
            )
            ->groupBy('sbu_koordinators.nama_sbu')
            ->orderBy('total_penjualan', 'DESC')
            ->limit(5)
            ->get();
        
        \Log::info('topSbu count: ' . $topSbu->count());
        
        // Top 5 Partner
        $topPartners = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
            ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
            ->leftJoin('wilayah_indo', 'partners.kabupaten_id', '=', 'wilayah_indo.id')
            ->where('sales_orders.status', 'completed')
            ->when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->where('partners.sbu_koordinator_id', $selectedSbuId);
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->where('penawaran.partner_id', $selectedPartnerId);
            })
            ->select(
                'partners.nama_perusahaan',
                'partners.kode_partner',
                'wilayah_indo.nama as kabupaten_nama',
                DB::raw('SUM(sales_orders.total_setelah_diskon) as total_penjualan')
            )
            ->groupBy('partners.nama_perusahaan', 'partners.kode_partner', 'wilayah_indo.nama')
            ->orderBy('total_penjualan', 'DESC')
            ->limit(5)
            ->get();
        
        \Log::info('topPartners count: ' . $topPartners->count());
        
        // Top 5 Customer
        $topCustomers = SalesOrder::join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
            ->join('customers', 'penawaran.customer_id', '=', 'customers.id')
            ->join('partners', 'penawaran.partner_id', '=', 'partners.id')
            ->leftJoin('customer_types', 'customers.customer_type_id', '=', 'customer_types.id')
            ->where('sales_orders.status', 'completed')
            ->when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->where('partners.sbu_koordinator_id', $selectedSbuId);
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->where('penawaran.partner_id', $selectedPartnerId);
            })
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
        
        \Log::info('topCustomers count: ' . $topCustomers->count());
        
        // Top 5 Produk
        $topProducts = SalesOrderItem::join('sales_orders', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
            ->join('penawaran', 'sales_orders.no_penawaran', '=', 'penawaran.no_penawaran')
            ->join('products', 'sales_order_items.product_id', '=', 'products.id')
            ->leftJoin('mst_unit', 'products.unit_id', '=', 'mst_unit.unit_id')
            ->where('sales_orders.status', 'completed')
            ->when($selectedSbuId, function($query) use ($selectedSbuId) {
                $query->whereHas('salesOrder.penawaran.partner', function($q) use ($selectedSbuId) {
                    $q->where('sbu_koordinator_id', $selectedSbuId);
                });
            })
            ->when($selectedPartnerId, function($query) use ($selectedPartnerId) {
                $query->whereHas('salesOrder.penawaran', function($q) use ($selectedPartnerId) {
                    $q->where('partner_id', $selectedPartnerId);
                });
            })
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
        
        \Log::info('topProducts count: ' . $topProducts->count());
        \Log::info('All queries completed successfully');
        
        return response()->json([
            'success' => true,
            'totalPartner' => $totalPartner,
            'totalSalesOrder' => $totalSalesOrder,
            'totalPenawaran' => $totalPenawaran,
            'totalPipeline' => $totalPipeline,
            'totalProjectRegister' => $totalProjectRegister,
            'totalItemRequest' => $totalItemRequest,
            'projectWin' => $projectWin,
            'projectLose' => $projectLose,
            'totalProjectPipeline' => $projectWin + $projectLose,
            'topSbu' => $topSbu,
            'topPartners' => $topPartners,
            'topCustomers' => $topCustomers,
            'topProducts' => $topProducts,
        ]);
        
    } catch (\Exception $e) {
        \Log::error('getDashboardData error: ' . $e->getMessage());
        \Log::error('Line: ' . $e->getLine());
        \Log::error('File: ' . $e->getFile());
        \Log::error($e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ], 500);
    }
}
}
