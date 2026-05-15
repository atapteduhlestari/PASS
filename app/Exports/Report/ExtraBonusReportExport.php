<?php

namespace App\Exports\Report;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Facades\DB;

class ExtraBonusReportExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    protected $tahun;
    protected $partnerIds;
    protected $quarter;
    protected $sbuName;
    
    protected $tiers = [
        ['min' => 50000000, 'max' => 200000000, 'percentage' => 0.5],
        ['min' => 200000000, 'max' => 400000000, 'percentage' => 1.5],
        ['min' => 400000000, 'max' => 600000000, 'percentage' => 3.0],
        ['min' => 600000000, 'max' => null, 'percentage' => 5.0],
    ];
    
    protected $quarterMonths = [
        1 => [1, 2, 3],
        2 => [4, 5, 6],
        3 => [7, 8, 9],
        4 => [10, 11, 12],
    ];
    
    protected $monthNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function __construct($tahun, array $partnerIds, $quarter = null, $sbuName = null)
    {
        $this->tahun = $tahun;
        $this->partnerIds = $partnerIds;
        $this->quarter = $quarter;
        $this->sbuName = $sbuName;
    }

    protected function formatAngka($angka)
    {
        if ($angka == 0) return '0';
        return number_format($angka, 0, ',', '.');
    }

    protected function calculateEB($amount)
    {
        if ($amount < 50000000) return 0;
        foreach ($this->tiers as $tier) {
            if ($amount >= $tier['min']) {
                if ($tier['max'] === null || $amount < $tier['max']) {
                    return $amount * ($tier['percentage'] / 100);
                }
            }
        }
        return 0;
    }

    protected function getMonthlySales($partnerId, $tahun, $months = null)
    {
        $query = DB::table('sales_orders as so')
            ->join('penawaran as p', 'so.no_penawaran', '=', 'p.no_penawaran')
            ->where('so.status', 'completed')
            ->where('p.partner_id', $partnerId)
            ->whereYear('so.created_at', $tahun);
        
        if ($months && is_array($months)) {
            $query->whereIn(DB::raw('EXTRACT(MONTH FROM so.created_at)'), $months);
        }
        
        $sales = $query->select(
                DB::raw('EXTRACT(MONTH FROM so.created_at) as bulan'),
                DB::raw('SUM(so.total_setelah_diskon) as total')
            )
            ->groupBy(DB::raw('EXTRACT(MONTH FROM so.created_at)'))
            ->get()
            ->keyBy('bulan')
            ->map(function($item) { return (float) $item->total; })
            ->toArray();
        
        $result = [];
        $targetMonths = $months ?: range(1, 12);
        foreach ($targetMonths as $i) {
            $result[$i] = $sales[$i] ?? 0;
        }
        return $result;
    }

    public function array(): array
    {
        $rows = [];
        
        $targetMonths = range(1, 12);
        $quarterNum = null;
        
        if ($this->quarter && isset($this->quarterMonths[$this->quarter])) {
            $targetMonths = $this->quarterMonths[$this->quarter];
            $quarterNum = $this->quarter;
        }
        
        // HEADER REPORT
        $rows[] = ['REKAPITULASI EXTRA BONUS'];
        $rows[] = ['Tahun: ' . $this->tahun];
        if ($quarterNum) $rows[] = ['Kuartal: ' . $quarterNum];
        if ($this->sbuName) $rows[] = ['SBU: ' . $this->sbuName];
        $rows[] = ['Dicetak: ' . now()->format('d/m/Y H:i:s')];
        $rows[] = [];
        
        // HEADER KOLOM
        $headers = ['Partner'];
        $akumulasiPositions = [];
        
        for ($i = 0; $i < count($targetMonths); $i++) {
            $month = $targetMonths[$i];
            $headers[] = $this->monthNames[$month] . ' (P/EB)';
            
            if (($i + 1) % 3 == 0) {
                $startMonth = $targetMonths[$i-2];
                $endMonth = $month;
                $headers[] = 'AKUMULASI ( ' . $this->monthNames[$startMonth] . ' - ' . $this->monthNames[$endMonth] . ' ) (P/EBA)';
                $akumulasiPositions[] = count($headers) - 1;
            }
        }
        
        if (!$quarterNum) {
            $headers[] = 'TOTAL AKUMULASI TAHUNAN (P/EBA)';
            $totalAkumulasiPosition = count($headers) - 1;
        }
        
        $rows[] = $headers;
        
        // TOTAL KESELURUHAN (inisialisasi)
        $totalSalesValues = array_fill(0, count($targetMonths), 0);
        $totalEbValues = array_fill(0, count($targetMonths), 0);
        $totalQuarterPenjualan = [];
        $totalQuarterEBA = [];
        $totalQuarterEBABulanan = [];
        $totalQuarterIndex = 0;
        
        $firstPartner = true;
        
        foreach ($this->partnerIds as $partnerId) {
            $partner = DB::table('partners')->where('id', $partnerId)->first(['id', 'kode_partner', 'nama_perusahaan']);
            if (!$partner) continue;
            
            if (!$firstPartner) {
                $rows[] = [''];
                $rows[] = [''];
            }
            $firstPartner = false;
            
            $monthlySales = $this->getMonthlySales($partnerId, $this->tahun, $targetMonths);
            $partnerName = ($partner->kode_partner ? $partner->kode_partner . ' - ' : '') . $partner->nama_perusahaan;
            
            $salesValues = [];
            $ebValues = [];
            $quarterPenjualan = [];
            $quarterEBA = [];
            
            $tempPenjualan = 0;
            $tempEB = 0;
            
            foreach ($targetMonths as $idx => $month) {
                $sales = $monthlySales[$month];
                $eb = $this->calculateEB($sales);
                
                $salesValues[] = $sales;
                $ebValues[] = $eb;
                
                $totalSalesValues[$idx] += $sales;
                $totalEbValues[$idx] += $eb;
                
                $tempPenjualan += $sales;
                $tempEB += $eb;
                
                if (($idx + 1) % 3 == 0) {
                    $quarterPenjualan[] = $tempPenjualan;
                    
                    $ebFromQuarter = $this->calculateEB($tempPenjualan);
                    $eba = $ebFromQuarter - $tempEB;
                    if ($eba < 0) $eba = 0;
                    $quarterEBA[] = $eba;
                    
                    if (!isset($totalQuarterPenjualan[$totalQuarterIndex])) {
                        $totalQuarterPenjualan[$totalQuarterIndex] = 0;
                        $totalQuarterEBABulanan[$totalQuarterIndex] = 0;
                    }
                    $totalQuarterPenjualan[$totalQuarterIndex] += $tempPenjualan;
                    $totalQuarterEBABulanan[$totalQuarterIndex] += $tempEB;
                    
                    $totalEbFromQuarter = $this->calculateEB($totalQuarterPenjualan[$totalQuarterIndex]);
                    $totalEba = $totalEbFromQuarter - $totalQuarterEBABulanan[$totalQuarterIndex];
                    if ($totalEba < 0) $totalEba = 0;
                    $totalQuarterEBA[$totalQuarterIndex] = $totalEba;
                    
                    $tempPenjualan = 0;
                    $tempEB = 0;
                    $totalQuarterIndex++;
                }
            }
            
            $annualTotal = array_sum($salesValues);
            $annualEb = $this->calculateEB($annualTotal);
            $annualEba = $annualEb - array_sum($ebValues);
            if ($annualEba < 0) $annualEba = 0;
            
            // ROW 1: PENJUALAN
            $row1 = [$partnerName];
            for ($i = 0; $i < count($salesValues); $i++) {
                $row1[] = $this->formatAngka($salesValues[$i]);
                if (($i + 1) % 3 == 0) {
                    $qIdx = floor($i / 3);
                    if ($qIdx < count($quarterPenjualan)) {
                        $row1[] = $this->formatAngka($quarterPenjualan[$qIdx]);
                    }
                }
            }
            if (!$quarterNum) $row1[] = $this->formatAngka($annualTotal);
            $rows[] = $row1;
            
            // ROW 2: EB / EBA
            $row2 = [''];
            for ($i = 0; $i < count($ebValues); $i++) {
                $row2[] = $this->formatAngka($ebValues[$i]);
                if (($i + 1) % 3 == 0) {
                    $qIdx = floor($i / 3);
                    if ($qIdx < count($quarterEBA)) {
                        $row2[] = $this->formatAngka($quarterEBA[$qIdx]);
                    }
                }
            }
            if (!$quarterNum) $row2[] = $this->formatAngka($annualEba);
            $rows[] = $row2;
        }
      // ========== TOTAL KESELURUHAN ==========
$rows[] = [];
$rows[] = ['TOTAL KESELURUHAN'];

// BARIS 1: TOTAL PENJUALAN (KOLOM AKUMULASI PER 3 BULAN DIKOSONGKAN, TOTAL AKUMULASI TAHUNAN TETAP DIISI)
$rowTotalSales = ['Total Penjualan'];
for ($i = 0; $i < count($totalSalesValues); $i++) {
    $rowTotalSales[] = $this->formatAngka($totalSalesValues[$i]);
    if (($i + 1) % 3 == 0) {
        $rowTotalSales[] = ''; // KOSONGKAN KOLOM AKUMULASI PER 3 BULAN
    }
}
if (!$quarterNum) {
    $totalAnnualSales = array_sum($totalSalesValues);
    $rowTotalSales[] = $this->formatAngka($totalAnnualSales); // TETAP DIISI
}
$rows[] = $rowTotalSales;

// BARIS 2: TOTAL EB (KOLOM AKUMULASI PER 3 BULAN DIKOSONGKAN, TOTAL AKUMULASI TAHUNAN TETAP DIISI)
$rowTotalEB = ['Total EB'];
for ($i = 0; $i < count($totalEbValues); $i++) {
    $rowTotalEB[] = $this->formatAngka($totalEbValues[$i]);
    if (($i + 1) % 3 == 0) {
        $rowTotalEB[] = ''; // KOSONGKAN KOLOM AKUMULASI PER 3 BULAN
    }
}
if (!$quarterNum) {
    $totalAnnualEbSum = array_sum($totalEbValues);
    $rowTotalEB[] = $this->formatAngka($totalAnnualEbSum); // TETAP DIISI
}
$rows[] = $rowTotalEB;

// BARIS 3: TOTAL EBA (SEMUA KOLOM AKUMULASI DIISI, TERMASUK TOTAL AKUMULASI TAHUNAN)
$rowTotalEBA = array_fill(0, count($headers), '');
$rowTotalEBA[0] = 'Total EBA';

// Isi nilai EBA di posisi kolom akumulasi per 3 bulan
foreach ($akumulasiPositions as $pos => $colIndex) {
    if (isset($totalQuarterEBA[$pos])) {
        $rowTotalEBA[$colIndex] = $this->formatAngka($totalQuarterEBA[$pos]);
    }
}

// Isi Total Akumulasi Tahunan
if (!$quarterNum && isset($totalAkumulasiPosition)) {
    $totalAnnualSalesSum = array_sum($totalSalesValues);
    $totalAnnualEbSum = array_sum($totalEbValues);
    $totalAnnualEba = $this->calculateEB($totalAnnualSalesSum) - $totalAnnualEbSum;
    if ($totalAnnualEba < 0) $totalAnnualEba = 0;
    $rowTotalEBA[$totalAkumulasiPosition] = $this->formatAngka($totalAnnualEba);
}

$rows[] = $rowTotalEBA;
        
        return $rows;
    }

    public function headings(): array
    {
        return [];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:R1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 16],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        
        $sheet->getStyle('A4:' . $highestColumn . '4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2C3E50']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $sheet->getStyle('A4:' . $highestColumn . $highestRow)
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        $sheet->getColumnDimension('A')->setWidth(40);
        
        foreach (range('B', $highestColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return $sheet;
    }

    public function title(): string
    {
        $title = 'Rekap EB ' . $this->tahun;
        if ($this->quarter) $title .= ' - Kuartal ' . $this->quarter;
        if ($this->sbuName) $title .= ' - ' . $this->sbuName;
        return $title;
    }
}