<?php

namespace App\Services\Report;

use App\Models\ExtraBonusTier;
use App\Models\Partner;
use App\Models\SalesOrder;
use App\Models\User;
use App\Models\SbuKoordinator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExtraBonusReportService
{
    /**
     * Quarters configuration
     */
    private $quarters = [
        1 => ['months' => [1, 2, 3], 'name' => 'Kuartal I (Jan - Mar)'],
        2 => ['months' => [4, 5, 6], 'name' => 'Kuartal II (Apr - Jun)'],
        3 => ['months' => [7, 8, 9], 'name' => 'Kuartal III (Jul - Sep)'],
        4 => ['months' => [10, 11, 12], 'name' => 'Kuartal IV (Okt - Des)'],
    ];

    /**
     * Month names
     */
    private $monthNames = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    /**
     * Get Extra Bonus Report Data
     */
    public function getReportData($request)
    {
        $user = Auth::user();
        $year = $request->year ?? now()->year;
        $selectedQuarter = $request->quarter;
        $selectedSbu = $request->sbu_id;
        $selectedPartner = $request->partner_id;

        // Get sales data based on role and filters
        $salesData = $this->getSalesDataByRole($user, $year, $selectedSbu, $selectedPartner);

        // Process each quarter
        $reportData = [];
        $summary = [
            'total_penjualan_tahunan' => 0,
            'total_bonus_bulanan_tahunan' => 0,
            'total_bonus_kuartal_tahunan' => 0,
            'total_bonus_akumulasi_tahunan' => 0,
            'total_eb_tahunan' => 0,
        ];

        for ($quarterNum = 1; $quarterNum <= 4; $quarterNum++) {
            if ($selectedQuarter && $selectedQuarter != $quarterNum) {
                continue;
            }

            $quarterConfig = $this->quarters[$quarterNum];
            $quarterData = $this->processQuarter($quarterNum, $quarterConfig, $salesData);

            $reportData[$quarterNum] = $quarterData;

            $summary['total_penjualan_tahunan'] += $quarterData['total_penjualan_kuartal'];
            $summary['total_bonus_bulanan_tahunan'] += $quarterData['total_bonus_bulanan'];
            $summary['total_bonus_kuartal_tahunan'] += $quarterData['bonus_akumulasi'];
            $summary['total_bonus_akumulasi_tahunan'] += $quarterData['bonus_akumulasi'];
            $summary['total_eb_tahunan'] += $quarterData['total_eb'];
        }

        ksort($reportData);

        // Hitung akumulasi tahunan
        $totalPenjualanTahunan = $summary['total_penjualan_tahunan'];
        $annualTier = ExtraBonusTier::getTierByAmount($totalPenjualanTahunan);
        $annualPercentage = $annualTier ? $annualTier->percentage : 0;
        $annualBonusAkumulasi = $totalPenjualanTahunan * ($annualPercentage / 100);
        $totalBonusKuartalTahunan = $summary['total_bonus_kuartal_tahunan'];
        $sisaAkumulasiTahunan = $annualBonusAkumulasi - $totalBonusKuartalTahunan;
        if ($sisaAkumulasiTahunan < 0) {
            $sisaAkumulasiTahunan = 0;
        }
        $totalExtraBonusTahunan = $annualBonusAkumulasi + $sisaAkumulasiTahunan;

        $summary['annual'] = [
            'total_penjualan' => $totalPenjualanTahunan,
            'tier_code' => $annualTier ? $annualTier->code : '-',
            'percentage' => $annualPercentage,
            'bonus_akumulasi' => $annualBonusAkumulasi,
            'total_bonus_kuartal' => $totalBonusKuartalTahunan,
            'sisa_akumulasi' => $sisaAkumulasiTahunan,
            'total_extra_bonus' => $totalExtraBonusTahunan,
        ];

        // ========== GET LISTS FOR DROPDOWN ==========
        $sbuList = [];
        $partnerList = [];

        if ($user->isAdmin()) {
            // Ambil dari tabel sbu_koordinators
            $sbuList = SbuKoordinator::orderBy('nama_sbu')
                ->get(['id', 'nama_sbu as name']);

            if ($selectedSbu) {
                $partnerList = Partner::where('sbu_koordinator_id', $selectedSbu)
                    ->orderBy('nama_perusahaan')
                    ->get(['id', 'nama_perusahaan']);
            }
        } elseif ($user->isSbu()) {
            // Untuk SBU: cari partner berdasarkan sbu_id dari user
            // sbu_id di tabel users adalah ID dari tabel sbu_koordinators
            $sbuKoordinatorId = $user->sbu_id;
            if ($sbuKoordinatorId) {
                $partnerList = Partner::where('sbu_koordinator_id', $sbuKoordinatorId)
                    ->orderBy('nama_perusahaan')
                    ->get(['id', 'nama_perusahaan']);
            }
        }

        $extraBonusTiers = $this->getExtraBonusTiers();

        return [
            'data' => $reportData,
            'quarters' => $this->quarters,
            'summary' => $summary,
            'month_names' => $this->monthNames,
            'year' => $year,
            'selected_quarter' => $selectedQuarter,
            'selected_sbu' => $selectedSbu,
            'selected_partner' => $selectedPartner,
            'sbu_list' => $sbuList,
            'partner_list' => $partnerList,
            'extra_bonus_tiers' => $extraBonusTiers, // TAMBAHKAN INI
        ];
    }

    /**
     * Get sales data based on user role and filters
     */
 private function getSalesDataByRole($user, $year, $selectedSbu = null, $selectedPartner = null)
{
    // 🔥 SUBQUERY: Ambil penawaran terbaru (revisi tertinggi) untuk setiap nomor_penawaran
    $latestPenawaran = DB::table('penawaran as p1')
        ->select('p1.no_penawaran', 'p1.partner_id', 'p1.revisi_penawaran')
        ->leftJoin('penawaran as p2', function($join) {
            $join->on('p1.no_penawaran', '=', 'p2.no_penawaran')
                 ->whereRaw('p1.revisi_penawaran < p2.revisi_penawaran');
        })
        ->whereNull('p2.no_penawaran')
        ->select('p1.no_penawaran', 'p1.partner_id');
    
    $query = SalesOrder::where('sales_orders.status', SalesOrder::STATUS_COMPLETED)
        ->whereYear('sales_orders.tanggal_so', $year)
        ->joinSub($latestPenawaran, 'latest_penawaran', function($join) {
            $join->on('sales_orders.no_penawaran', '=', 'latest_penawaran.no_penawaran');
        });
    
    // Filter berdasarkan role
    if ($user->isPartner()) {
        $query->where('sales_orders.user_create', $user->id);
        
    } elseif ($user->isSbu()) {
        $sbuKoordinatorId = $user->sbu_id;
        if ($sbuKoordinatorId) {
            $partnerIds = Partner::where('sbu_koordinator_id', $sbuKoordinatorId)
                ->pluck('id')
                ->toArray();
            
            if (!empty($partnerIds)) {
                $query->whereIn('latest_penawaran.partner_id', $partnerIds);
                
                if ($selectedPartner) {
                    $query->where('latest_penawaran.partner_id', $selectedPartner);
                }
            } else {
                return $this->getEmptyMonthlySales();
            }
        } else {
            return $this->getEmptyMonthlySales();
        }
        
    } elseif ($user->isAdmin()) {
        if ($selectedSbu) {
            $partnerIds = Partner::where('sbu_koordinator_id', $selectedSbu)
                ->pluck('id')
                ->toArray();
            
            if (!empty($partnerIds)) {
                $query->whereIn('latest_penawaran.partner_id', $partnerIds);
            } else {
                return $this->getEmptyMonthlySales();
            }
        }
        
        if ($selectedPartner) {
            $query->where('latest_penawaran.partner_id', $selectedPartner);
        }
    }
    
    // Hitung monthly sales
    $monthlySales = $query->select(
        DB::raw('EXTRACT(MONTH FROM sales_orders.tanggal_so) as month'),
        DB::raw('SUM(sales_orders.total_setelah_diskon) as total_penjualan')
    )
        ->groupBy(DB::raw('EXTRACT(MONTH FROM sales_orders.tanggal_so)'))
        ->pluck('total_penjualan', 'month')
        ->toArray();
    
    $result = [];
    for ($i = 1; $i <= 12; $i++) {
        $result[$i] = $monthlySales[$i] ?? 0;
    }
    
    return $result;
}
    private function getEmptyMonthlySales()
    {
        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result[$i] = 0;
        }
        return $result;
    }

    /**
     * Process a single quarter
     */
    private function processQuarter($quarterNum, $quarterConfig, $monthlySales)
    {
        $months = $quarterConfig['months'];
        $monthlyDetails = [];
        $totalPenjualanKuartal = 0;
        $totalBonusBulanan = 0;

        foreach ($months as $month) {
            $penjualan = $monthlySales[$month] ?? 0;
            $tier = ExtraBonusTier::getTierByAmount($penjualan);
            $percentage = $tier ? $tier->percentage : 0;
            $bonusBulanan = $penjualan * ($percentage / 100);

            $monthlyDetails[] = [
                'month' => $month,
                'month_name' => $this->monthNames[$month],
                'penjualan' => $penjualan,
                'percentage' => $percentage,
                'bonus' => $bonusBulanan,
                'tier_code' => $tier ? $tier->code : '-',
            ];

            $totalPenjualanKuartal += $penjualan;
            $totalBonusBulanan += $bonusBulanan;
        }

        $accumulatedTier = ExtraBonusTier::getTierByAmount($totalPenjualanKuartal);
        $accumulatedPercentage = $accumulatedTier ? $accumulatedTier->percentage : 0;
        $bonusAkumulasi = $totalPenjualanKuartal * ($accumulatedPercentage / 100);

        $sisaEB = $bonusAkumulasi - $totalBonusBulanan;
        if ($sisaEB < 0) {
            $sisaEB = 0;
        }

        $totalEB = $bonusAkumulasi + $sisaEB;

        return [
            'quarter' => $quarterNum,
            'quarter_name' => $quarterConfig['name'],
            'months' => $monthlyDetails,
            'total_penjualan_kuartal' => $totalPenjualanKuartal,
            'total_bonus_bulanan' => $totalBonusBulanan,
            'accumulated_tier_code' => $accumulatedTier ? $accumulatedTier->code : '-',
            'accumulated_percentage' => $accumulatedPercentage,
            'bonus_akumulasi' => $bonusAkumulasi,
            'sisa_eb' => $sisaEB,
            'total_eb' => $totalEB,
        ];
    }

    /**
     * Get available years for filter
     */
    public function getAvailableYears()
    {
        $years = SalesOrder::where('status', SalesOrder::STATUS_COMPLETED)
            ->selectRaw('EXTRACT(YEAR FROM tanggal_so) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->map(function ($year) {
                return (int) $year;
            })
            ->toArray();

        if (empty($years)) {
            $years = [now()->year];
        }

        return $years;
    }

    /**
     * Get Extra Bonus Tiers data for reference
     */
    public function getExtraBonusTiers()
    {
        return ExtraBonusTier::where('is_active', true)
            ->orderBy('min_amount')
            ->get();
    }
}
