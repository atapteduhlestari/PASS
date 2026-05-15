<?php

namespace App\Http\Controllers\Report;

use App\Exports\Report\BonusReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\BonusReportRequest;
use App\Models\SalesOrder;
use App\Services\Report\BonusReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class BonusReportController extends Controller
{
    protected $bonusReportService;

    public function __construct(BonusReportService $bonusReportService)
    {
        $this->bonusReportService = $bonusReportService;
    }

    /**
     * Display bonus report
     */
    public function index(BonusReportRequest $request)
    {
        $reportData = $this->bonusReportService->getReportData($request);
        $chartData = $this->bonusReportService->getChartData($request);

        // Get filter values for form
        $filters = [
            'month' => $request->month,
            'year' => $request->year ?? now()->year,
            'search' => $request->search,
        ];

        // Get list of years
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

        // Get list of months for display
        $months = [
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

        return view('report.bonus.index', compact(
            'reportData',
            'chartData',
            'filters',
            'years',
            'months'
        ));
    }

    /**
     * Export to Excel
     */
    public function exportExcel(BonusReportRequest $request)
    {
        $reportData = $this->bonusReportService->getReportData($request);
        $fileName = 'bonus_report_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new BonusReportExport($reportData), $fileName);
    }

    /**
     * Export to PDF
     */
    public function exportPdf(BonusReportRequest $request)
    {
        $reportData = $this->bonusReportService->getReportData($request);
        $filters = $request->all();

        $pdf = PDF::loadView('report.exports.bonus-report-pdf', [
            'reportData' => $reportData,
            'filters' => $filters,
            'generated_at' => now()->format('d/m/Y H:i:s')
        ]);

        $pdf->setPaper('A4', 'landscape'); // Set A4 landscape

        $fileName = 'bonus_report_' . now()->format('Ymd_His') . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * Print report
     */
    public function print(BonusReportRequest $request)
    {
        $reportData = $this->bonusReportService->getReportData($request);
        $filters = $request->all();

        return view('report.exports.bonus-report-print', [
            'reportData' => $reportData,
            'filters' => $filters,
            'generated_at' => now()->format('d/m/Y H:i:s')
        ]);
    }
}
