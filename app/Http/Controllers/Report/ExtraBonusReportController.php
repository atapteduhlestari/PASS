<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Exports\Report\ExtraBonusReportExport;
use App\Services\Report\ExtraBonusReportService;
use App\Exports\Report\ExtraBonusRekapMultiSheetExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExtraBonusReportController extends Controller
{
    protected $extraBonusReportService;

    public function __construct(ExtraBonusReportService $extraBonusReportService)
    {
        $this->extraBonusReportService = $extraBonusReportService;
    }

    /**
     * Display Extra Bonus Report
     */
    public function index(Request $request)
    {
        $reportData = $this->extraBonusReportService->getReportData($request);
        $years = $this->extraBonusReportService->getAvailableYears();

        // Ambil data extra bonus tiers untuk panduan
        $extraBonusTiers = $this->extraBonusReportService->getExtraBonusTiers();

        $sbuList = $reportData['sbu_list'] ?? [];
        $partnerList = $reportData['partner_list'] ?? [];

        $filters = [
            'year' => $request->year ?? now()->year,
            'quarter' => $request->quarter,
            'sbu_id' => $request->sbu_id,
            'partner_id' => $request->partner_id,
        ];

        return view('report.extra-bonus.index', compact(
            'reportData',
            'years',
            'filters',
            'sbuList',
            'partnerList',
            'extraBonusTiers' // <-- INI YANG KURANG
        ));
    }

    /**
     * Export to Excel
     */
 public function exportExcel(Request $request)
{
    $tahun = $request->get('tahun', date('Y'));
    $quarter = $request->get('quarter');
    $sbuName = null;
    
    $user = auth()->user();
    
    // CEK JIKA ADMIN PUSAT DAN TIDAK ADA FILTER SBU SPECIFIC
    if ($user->isAdmin() && !$request->get('sbu_id')) {
        // ADMIN PUSAT: EXPORT PER SBU (MULTI FILE atau 1 FILE DENGAN SHEET TERPISAH)
        $sbuList = DB::table('sbu_koordinators')->orderBy('nama_sbu')->get();
        
        if ($request->get('all_partners') == 'true') {
            // Export semua partner per SBU ke 1 file dengan multiple sheets
            return Excel::download(
                new ExtraBonusRekapMultiSheetExport($tahun, $quarter),
                'rekapitulasi_extra_bonus_' . $tahun . '.xlsx'
            );
        } else {
            // Export specific partner (tetap normal)
            $partnerIds = $request->get('partner_ids', '');
            if (is_string($partnerIds) && !empty($partnerIds)) {
                $partnerIds = explode(',', $partnerIds);
            } else {
                $partnerIds = [];
            }
            $partnerIds = array_filter(array_map('intval', $partnerIds));
            
            return Excel::download(
                new ExtraBonusReportExport($tahun, $partnerIds, $quarter, null),
                'rekapitulasi_extra_bonus_' . $tahun . '.xlsx'
            );
        }
    }
    
    // NON-ADMIN atau admin dengan filter SBU specific
    if ($user->isAdmin() && $request->get('sbu_id')) {
        $sbu = DB::table('sbu_koordinators')->where('id', $request->get('sbu_id'))->first();
        $sbuName = $sbu ? $sbu->nama_sbu : null;
    } elseif ($user->isSbu()) {
        $sbu = DB::table('sbu_koordinators')->where('id', $user->sbu_id)->first();
        $sbuName = $sbu ? $sbu->nama_sbu : null;
    }
    
    // Ambil partner IDs
    if ($request->get('all_partners') == 'true') {
        $query = Partner::query();
        if ($user->isAdmin() && $request->get('sbu_id')) {
            $query->where('sbu_koordinator_id', $request->get('sbu_id'));
        } elseif ($user->isSbu()) {
            $query->where('sbu_koordinator_id', $user->sbu_id);
        } elseif ($user->isPartner()) {
            $query->where('id', $user->partner_id);
        }
        $partnerIds = $query->pluck('id')->toArray();
    } else {
        $partnerIds = $request->get('partner_ids', '');
        if (is_string($partnerIds) && !empty($partnerIds)) {
            $partnerIds = explode(',', $partnerIds);
        } else {
            $partnerIds = [];
        }
        $partnerIds = array_filter(array_map('intval', $partnerIds));
    }
    
    $fileName = 'rekapitulasi_extra_bonus_' . $tahun;
    if ($quarter) $fileName .= '_kuartal_' . $quarter;
    if ($sbuName) $fileName .= '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $sbuName);
    $fileName .= '.xlsx';
    
    return Excel::download(
        new ExtraBonusReportExport($tahun, $partnerIds, $quarter, $sbuName),
        $fileName
    );
}
    /**
     * Export to PDF
     */
   public function exportPdf(Request $request)
{
    $reportData = $this->extraBonusReportService->getReportData($request);
    $filters = $request->all();
    $generated_at = now()->format('d/m/Y H:i:s');

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('report.extra-bonus.export-pdf', [
        'reportData' => $reportData,
        'filters' => $filters,
        'generated_at' => $generated_at,
    ]);

    // UBAH KE PORTRAIT
    $pdf->setPaper('A4', 'portrait');
    
    // Optional: Set margin agar tidak kepotong
    $pdf->setOptions([
        'margin_left' => 10,
        'margin_right' => 10,
        'margin_top' => 10,
        'margin_bottom' => 10,
    ]);
    
    $fileName = 'extra_bonus_report_' . now()->format('Ymd_His') . '.pdf';
    return $pdf->download($fileName);
}
}
