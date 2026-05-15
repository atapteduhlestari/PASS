<?php

namespace App\Services\Report;

use App\Models\Partner;
use App\Models\SalesOrder;
use App\Models\SbuKoordinator;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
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

        // Query dasar
        $query = SalesOrder::with(['items.product', 'creator'])
            ->where('status', SalesOrder::STATUS_COMPLETED);

        // FILTER BERDASARKAN ROLE
        if ($user->isPartner()) {
            // PARTNER: hanya lihat SO yang dibuat sendiri
            $query->where('user_create', $user->id);
            Log::info('Partner filter', ['user_id' => $user->id]);
        } elseif ($user->isSbu()) {
            // SBU: cari sbu_koordinator_id dari user SBU
            // Asumsi: di tabel users, sbu_id menyimpan ID dari tabel sbu_koordinators
            $sbuKoordinatorId = $user->sbu_id; // Ini adalah ID di tabel sbu_koordinators

            Log::info('SBU Filter - Step 1', [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'sbu_koordinator_id' => $sbuKoordinatorId
            ]);

            if ($sbuKoordinatorId) {
                // Cari partner dengan sbu_koordinator_id = $sbuKoordinatorId
                $partnerIds = Partner::where('sbu_koordinator_id', $sbuKoordinatorId)
                    ->pluck('id')
                    ->toArray();

                Log::info('SBU Filter - Step 2', [
                    'sbu_koordinator_id' => $sbuKoordinatorId,
                    'partner_ids' => $partnerIds,
                    'jumlah_partner' => count($partnerIds)
                ]);

                if (!empty($partnerIds)) {
                    // Cari user yang memiliki partner_id di daftar tersebut
                    $partnerUserIds = User::where('role', 'partner')
                        ->whereIn('partner_id', $partnerIds)
                        ->pluck('id')
                        ->toArray();

                    Log::info('SBU Filter - Step 3', [
                        'partner_ids' => $partnerIds,
                        'user_ids' => $partnerUserIds,
                        'jumlah_user' => count($partnerUserIds)
                    ]);

                    if (!empty($partnerUserIds)) {
                        $query->whereIn('user_create', $partnerUserIds);
                        Log::info('SBU Filter - Applied', [
                            'user_ids' => $partnerUserIds
                        ]);
                    } else {
                        Log::warning('SBU Filter - Tidak ada user untuk partner', [
                            'partner_ids' => $partnerIds
                        ]);
                        $query->whereRaw('1 = 0');
                    }
                } else {
                    Log::warning('SBU Filter - Tidak ada partner terdaftar', [
                        'sbu_koordinator_id' => $sbuKoordinatorId
                    ]);
                    $query->whereRaw('1 = 0');
                }
            } else {
                Log::warning('SBU Filter - User SBU tidak memiliki sbu_id', [
                    'user_id' => $user->id
                ]);
                $query->whereRaw('1 = 0');
            }
        }
        // ADMIN: tanpa filter (lihat semua)

        // FILTER BULAN DAN TAHUN
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('tanggal_so', $request->month)
                ->whereYear('tanggal_so', $request->year);
            Log::info('Month filter', [
                'month' => $request->month,
                'year' => $request->year
            ]);
        } elseif ($request->filled('year')) {
            $query->whereYear('tanggal_so', $request->year);
            Log::info('Year filter', ['year' => $request->year]);
        }

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_so', 'like', "%{$search}%")
                    ->orWhere('nama_proyek', 'like', "%{$search}%");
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

    public function getChartData($request)
    {
        $user = Auth::user();

        // Query dasar untuk monthly chart
        $monthlyQuery = $this->applyRoleFilterToQuery(
            SalesOrder::where('status', SalesOrder::STATUS_COMPLETED),
            $user
        );

        // Filter tahun untuk monthly chart
        if ($request->filled('year')) {
            $monthlyQuery->whereYear('tanggal_so', $request->year);
        } else {
            $monthlyQuery->whereYear('tanggal_so', now()->year);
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
            $month = $so->tanggal_so->month - 1;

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
            'tanggal_so' => $so->tanggal_so->format('d/m/Y'),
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
            'created_by' => $so->creator->name ?? '-',
            'created_by_id' => $so->user_create,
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
        $query = $this->applyRoleFilterToQuery(
            SalesOrder::with('items.product')
                ->where('status', SalesOrder::STATUS_COMPLETED),
            $user
        );

        if ($request->filled('year')) {
            $query->whereYear('tanggal_so', $request->year);
        }

        $salesOrders = $query->get();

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
        $query = $this->applyRoleFilterToQuery(
            SalesOrder::with(['items.product', 'creator.partner'])
                ->where('status', SalesOrder::STATUS_COMPLETED),
            $user
        );

        if ($request->filled('year')) {
            $query->whereYear('tanggal_so', $request->year);
        }

        $salesOrders = $query->get();

        $partnerData = [];
        foreach ($salesOrders as $so) {
            $creator = $so->creator;
            if (!$creator) continue;

            $partnerId = $creator->partner_id ?? 'unknown';
            $partnerName = optional($creator->partner)->nama_perusahaan ?? $creator->name;

            if (!isset($partnerData[$partnerId])) {
                $partnerData[$partnerId] = [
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

            $partnerData[$partnerId]['total_gp'] += $gp;
            $partnerData[$partnerId]['total_bonus'] += $gp;
            $partnerData[$partnerId]['total_so'] += 1;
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
        $query = $this->applyRoleFilterToQuery(
            SalesOrder::with('items.product')
                ->where('status', SalesOrder::STATUS_COMPLETED),
            $user
        );

        if ($request->filled('year')) {
            $query->whereYear('tanggal_so', $request->year);
        }

        $salesOrders = $query->get();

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

    private function applyRoleFilterToQuery($query, $user)
    {
        if ($user->isPartner()) {
            return $query->where('user_create', $user->id);
        } elseif ($user->isSbu()) {
            // Ambil sbu_koordinator_id dari user (ini ID di tabel sbu_koordinators)
            $sbuKoordinatorId = $user->sbu_id;

            if ($sbuKoordinatorId) {
                // Cari partner dengan sbu_koordinator_id = $sbuKoordinatorId
                $partnerIds = Partner::where('sbu_koordinator_id', $sbuKoordinatorId)
                    ->pluck('id')
                    ->toArray();

                if (!empty($partnerIds)) {
                    // Cari user yang memiliki partner_id di daftar tersebut
                    $partnerUserIds = User::where('role', 'partner')
                        ->whereIn('partner_id', $partnerIds)
                        ->pluck('id')
                        ->toArray();

                    if (!empty($partnerUserIds)) {
                        return $query->whereIn('user_create', $partnerUserIds);
                    }
                }
            }

            return $query->whereRaw('1 = 0');
        }

        return $query; // Admin: no filter
    }
}
