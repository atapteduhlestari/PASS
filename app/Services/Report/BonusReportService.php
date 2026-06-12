<?php

namespace App\Services\Report;

use App\Models\Partner;
use App\Models\SalesOrder;
use App\Models\SbuKoordinator;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BonusReportService
{
    public function getReportData($request)
    {
        $user = Auth::user();

        Log::info('Bonus Report Access', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_role' => $user->role,
        ]);

        // 🔥 PERBAIKAN: Query dengan subquery untuk ambil penawaran revisi tertinggi
        $query = $this->getBaseQueryWithLatestPenawaran();

        // FILTER BERDASARKAN ROLE
        $query = $this->applyRoleFilterToQuery($query, $user);

        // FILTER BULAN DAN TAHUN
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('so.tanggal_so', $request->month)
                ->whereYear('so.tanggal_so', $request->year);
            Log::info('Month filter', [
                'month' => $request->month,
                'year' => $request->year
            ]);
        } elseif ($request->filled('year')) {
            $query->whereYear('so.tanggal_so', $request->year);
            Log::info('Year filter', ['year' => $request->year]);
        }

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('so.nomor_so', 'like', "%{$search}%")
                    ->orWhere('so.nama_proyek', 'like', "%{$search}%");
            });
        }

        Log::info('Final Query', [
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings()
        ]);

        $salesOrders = $query->get();

        Log::info('Report Result', [
            'total_data' => $salesOrders->count()
        ]);

        // Proses data...
        $reportData = [];
        $summary = $this->initializeSummary();

        foreach ($salesOrders as $so) {
            $itemData = $this->processSalesOrder($so);
            $reportData[] = $itemData;
            $this->updateSummary($summary, $itemData);
        }

        $summary['avg_gp'] = $summary['total_so'] > 0 ? $summary['total_gp'] / $summary['total_so'] : 0;
        $summary['avg_bonus'] = $summary['total_so'] > 0 ? $summary['total_bonus'] / $summary['total_so'] : 0;

        return [
            'data' => $reportData,
            'summary' => $summary
        ];
    }

    /**
     * 🔥 METHOD BARU: Query dengan subquery untuk ambil revisi penawaran tertinggi
     */
    private function getBaseQueryWithLatestPenawaran()
    {
        // Subquery untuk ambil penawaran terbaru (revisi tertinggi) per no_penawaran
        $latestPenawaran = DB::table('penawaran as p1')
            ->select('p1.no_penawaran', 'p1.partner_id')
            ->leftJoin('penawaran as p2', function($join) {
                $join->on('p1.no_penawaran', '=', 'p2.no_penawaran')
                     ->whereRaw('p1.revisi_penawaran < p2.revisi_penawaran');
            })
            ->whereNull('p2.no_penawaran')
            ->select('p1.no_penawaran', 'p1.partner_id');
        
        return SalesOrder::from('sales_orders as so')
            ->joinSub($latestPenawaran, 'latest_p', function($join) {
                $join->on('so.no_penawaran', '=', 'latest_p.no_penawaran');
            })
            ->leftJoin('users as creator', 'so.user_create', '=', 'creator.id')
            ->leftJoin('partners as partner', 'latest_p.partner_id', '=', 'partner.id')
            ->with(['items.product'])
            ->select(
                'so.*',
                'creator.name as creator_name',
                'partner.nama_perusahaan as partner_name',
                'partner.kode_partner as partner_code'
            )
            ->where('so.status', SalesOrder::STATUS_COMPLETED);
    }

    /**
     * 🔥 METHOD ALTERNATIF: Ambil ID penawaran tertinggi per nomor
     */
    private function getBaseQueryWithMaxId()
    {
        // Ambil ID maksimum dari penawaran per no_penawaran
        $latestPenawaranIds = DB::table('penawaran')
            ->select(DB::raw('MAX(id) as id'))
            ->groupBy('no_penawaran');
        
        return SalesOrder::from('sales_orders as so')
            ->join('penawaran as p', 'so.no_penawaran', '=', 'p.no_penawaran')
            ->whereIn('p.id', $latestPenawaranIds)
            ->leftJoin('users as creator', 'so.user_create', '=', 'creator.id')
            ->leftJoin('partners as partner', 'p.partner_id', '=', 'partner.id')
            ->with(['items.product'])
            ->select(
                'so.*',
                'creator.name as creator_name',
                'partner.nama_perusahaan as partner_name',
                'partner.kode_partner as partner_code'
            )
            ->where('so.status', SalesOrder::STATUS_COMPLETED);
    }

    public function getChartData($request)
    {
        $user = Auth::user();

        // Query dasar untuk monthly chart dengan revisi penawaran tertinggi
        $monthlyQuery = $this->getBaseQueryWithLatestPenawaran();
        $monthlyQuery = $this->applyRoleFilterToQuery($monthlyQuery, $user);

        // Filter tahun untuk monthly chart
        if ($request->filled('year')) {
            $monthlyQuery->whereYear('so.tanggal_so', $request->year);
        } else {
            $monthlyQuery->whereYear('so.tanggal_so', now()->year);
        }

        $salesOrders = $monthlyQuery->get();

        // Data monthly chart
        $chartData = [
            'monthly' => [
                'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                'gp' => array_fill(0, 12, 0),
                'bonus' => array_fill(0, 12, 0),
                'total_so' => array_fill(0, 12, 0)
            ]
        ];

        foreach ($salesOrders as $so) {
            $month = date('n', strtotime($so->tanggal_so)) - 1;

            $totalHpp = $so->items->sum(function ($item) {
                return $item->qty * ($item->product->harga_pokok_pembelian ?? 0);
            });

            $gp = $so->total_setelah_diskon - $totalHpp;
            $bonus = $gp; // BONUS SAMA DENGAN GP

            $chartData['monthly']['gp'][$month] += $gp;
            $chartData['monthly']['bonus'][$month] += $bonus;
            $chartData['monthly']['total_so'][$month] += 1;
        }

        // CHART KEDUA BERDASARKAN ROLE
        if ($user->isAdmin()) {
            $chartData['secondary'] = $this->getTopWilayahData($request, $user);
        } elseif ($user->isSbu()) {
            $chartData['secondary'] = $this->getTopPartnerData($request, $user);
        } elseif ($user->isPartner()) {
            $chartData['secondary'] = $this->getTopProductData($request, $user);
        }

        return $chartData;
    }

    private function initializeSummary()
    {
        return [
            'total_so' => 0,
            'total_price_list' => 0,
            'total_subtotal' => 0,
            'total_setelah_diskon' => 0,
            'total_ppn' => 0,
            'total_grand_total' => 0,
            'total_hpp' => 0,
            'total_gp' => 0,
            'total_bonus' => 0,
            'avg_gp' => 0,
            'avg_bonus' => 0,
        ];
    }

    private function processSalesOrder($so)
    {
        $totalPriceList = $so->items->sum(function ($item) {
            return $item->qty * ($item->product->harga_price_list ?? $item->harga);
        });

        $totalHpp = $so->items->sum(function ($item) {
            return $item->qty * ($item->product->harga_pokok_pembelian ?? 0);
        });

        $gp = $so->total_setelah_diskon - $totalHpp;
        $bonus = $gp; // BONUS SAMA DENGAN GP

        return [
            'tanggal_so' => $so->tanggal_so instanceof \DateTime ? $so->tanggal_so->format('d/m/Y') : date('d/m/Y', strtotime($so->tanggal_so)),
            'nomor_so' => $so->nomor_so,
            'nama_proyek' => $so->nama_proyek,
            'total_price_list' => $totalPriceList,
            'subtotal' => $so->subtotal ?? 0,
            'diskon_header' => $so->diskon ?? 0,
            'total_setelah_diskon' => $so->total_setelah_diskon ?? 0,
            'ppn' => $so->ppn ?? 0,
            'grand_total' => $so->total ?? 0,
            'total_hpp' => $totalHpp,
            'gp' => $gp,
            'bonus' => $bonus,
            'status' => $so->status,
            'created_by' => $so->creator_name ?? '-',
            'created_by_id' => $so->user_create,
            'partner_name' => $so->partner_name ?? '-',
            'kode_wilayah' => $so->kode_wilayah,
            'items_count' => $so->items->count(),
        ];
    }

    private function updateSummary(&$summary, $item)
    {
        $summary['total_so']++;
        $summary['total_price_list'] += $item['total_price_list'];
        $summary['total_subtotal'] += $item['subtotal'];
        $summary['total_setelah_diskon'] += $item['total_setelah_diskon'];
        $summary['total_ppn'] += $item['ppn'];
        $summary['total_grand_total'] += $item['grand_total'];
        $summary['total_hpp'] += $item['total_hpp'];
        $summary['total_gp'] += $item['gp'];
        $summary['total_bonus'] += $item['bonus'];
    }

    private function getTopWilayahData($request, $user)
    {
        $query = $this->getBaseQueryWithLatestPenawaran();
        $query = $this->applyRoleFilterToQuery($query, $user);

        if ($request->filled('year')) {
            $query->whereYear('so.tanggal_so', $request->year);
        }

        $salesOrders = $query->with('items.product')->get();

        $wilayahData = [];
        foreach ($salesOrders as $so) {
            $wilayah = $so->kode_wilayah ?? '00.00';
            if (!isset($wilayahData[$wilayah])) {
                $wilayahData[$wilayah] = [
                    'total_gp' => 0,
                    'total_bonus' => 0,
                    'total_so' => 0
                ];
            }

            $totalHpp = $so->items->sum(function ($item) {
                return $item->qty * ($item->product->harga_pokok_pembelian ?? 0);
            });

            $gp = $so->total_setelah_diskon - $totalHpp;

            $wilayahData[$wilayah]['total_gp'] += $gp;
            $wilayahData[$wilayah]['total_bonus'] += $gp;
            $wilayahData[$wilayah]['total_so'] += 1;
        }

        uasort($wilayahData, fn($a, $b) => $b['total_gp'] <=> $a['total_gp']);
        $topData = array_slice($wilayahData, 0, 5, true);

        return [
            'labels' => array_values(array_keys($topData)),
            'total_gp' => array_values(array_map(fn($d) => round($d['total_gp'], 2), $topData)),
            'total_bonus' => array_values(array_map(fn($d) => round($d['total_bonus'], 2), $topData)),
            'total_so' => array_values(array_map(fn($d) => $d['total_so'], $topData))
        ];
    }

    private function getTopPartnerData($request, $user)
{
    $query = $this->getBaseQueryWithLatestPenawaran();
    $query = $this->applyRoleFilterToQuery($query, $user);

    if ($request->filled('year')) {
        $query->whereYear('so.tanggal_so', $request->year);
    }

    $salesOrders = $query->with('items.product')->get();

    $partnerData = [];
    foreach ($salesOrders as $so) {
        // 🔥 AMBIL PARTNER DARI CUSTOMER VIA PEMESAN
        $customerId = $so->pemesan; // customer ID dari SO
        $partnerName = null;
        $partnerId = null;
        
        if ($customerId) {
            // Cari customer lalu dapatkan partner_id-nya
            $customer = \App\Models\Customer::where('id', $customerId)->first();
            if ($customer && $customer->partner_id) {
                $partner = \App\Models\Partner::find($customer->partner_id);
                if ($partner) {
                    $partnerId = $partner->id;
                    $partnerName = ($partner->kode_partner ? $partner->kode_partner . ' - ' : '') . $partner->nama_perusahaan;
                }
            }
        }
        
        // Fallback: pakai partner_name dari query (dari penawaran)
        if (!$partnerName) {
            $partnerName = $so->partner_name ?? 'Unknown Partner';
        }
        
        // Gunakan partner_id sebagai key (biar groupingnya benar)
        $key = $partnerId ?: $partnerName;
        
        if (!isset($partnerData[$key])) {
            $partnerData[$key] = [
                'name' => $partnerName,
                'total_gp' => 0,
                'total_bonus' => 0,
                'total_so' => 0
            ];
        }

        $totalHpp = $so->items->sum(function ($item) {
            return $item->qty * ($item->product->harga_pokok_pembelian ?? 0);
        });

        $gp = $so->total_setelah_diskon - $totalHpp;

        $partnerData[$key]['total_gp'] += $gp;
        $partnerData[$key]['total_bonus'] += $gp;
        $partnerData[$key]['total_so'] += 1;
    }

    uasort($partnerData, fn($a, $b) => $b['total_gp'] <=> $a['total_gp']);
    $topData = array_slice($partnerData, 0, 5, true);

    return [
        'labels' => array_values(array_map(fn($d) => $d['name'], $topData)),
        'total_gp' => array_values(array_map(fn($d) => round($d['total_gp'], 2), $topData)),
        'total_bonus' => array_values(array_map(fn($d) => round($d['total_bonus'], 2), $topData)),
        'total_so' => array_values(array_map(fn($d) => $d['total_so'], $topData))
    ];
}

    private function getTopProductData($request, $user)
    {
        $query = $this->getBaseQueryWithLatestPenawaran();
        $query = $this->applyRoleFilterToQuery($query, $user);

        if ($request->filled('year')) {
            $query->whereYear('so.tanggal_so', $request->year);
        }

        $salesOrders = $query->with('items.product')->get();

        $productData = [];
        foreach ($salesOrders as $so) {
            foreach ($so->items as $item) {
                $productId = $item->product_id;
                $productName = $item->nama_produk;

                if (!isset($productData[$productId])) {
                    $productData[$productId] = [
                        'name' => $productName,
                        'total_qty' => 0,
                        'total_revenue' => 0,
                        'total_gp' => 0
                    ];
                }

                $hpp = $item->product->harga_pokok_pembelian ?? 0;
                $revenue = $item->jumlah;
                $gp = $revenue - ($item->qty * $hpp);

                $productData[$productId]['total_qty'] += $item->qty;
                $productData[$productId]['total_revenue'] += $revenue;
                $productData[$productId]['total_gp'] += $gp;
            }
        }

        uasort($productData, fn($a, $b) => $b['total_revenue'] <=> $a['total_revenue']);
        $topData = array_slice($productData, 0, 5, true);

        return [
            'labels' => array_values(array_map(fn($d) => $d['name'], $topData)),
            'total_qty' => array_values(array_map(fn($d) => $d['total_qty'], $topData)),
            'total_revenue' => array_values(array_map(fn($d) => round($d['total_revenue'], 2), $topData)),
            'total_gp' => array_values(array_map(fn($d) => round($d['total_gp'], 2), $topData))
        ];
    }

    /**
     * 🔥 PERBAIKAN: Apply role filter dengan join ke partner yang benar
     */
    private function applyRoleFilterToQuery($query, $user)
    {
        if ($user->isPartner()) {
            // Partner hanya lihat SO dari partner mereka sendiri
            return $query->where('latest_p.partner_id', $user->partner_id);
            
        } elseif ($user->isSbu()) {
            $sbuKoordinatorId = $user->sbu_id;

            if ($sbuKoordinatorId) {
                $partnerIds = Partner::where('sbu_koordinator_id', $sbuKoordinatorId)
                    ->pluck('id')
                    ->toArray();

                if (!empty($partnerIds)) {
                    return $query->whereIn('latest_p.partner_id', $partnerIds);
                }
            }
            return $query->whereRaw('1 = 0');
        }

        return $query; // Admin: no filter
    }
}