<?php

namespace App\Exports\Report;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Illuminate\Support\Facades\DB;

class ExtraBonusRekapMultiSheetExport implements WithMultipleSheets
{
    protected $tahun;
    protected $quarter;
    
    public function __construct($tahun, $quarter = null)
    {
        $this->tahun = $tahun;
        $this->quarter = $quarter;
    }
    
    public function sheets(): array
    {
        $sheets = [];
        
        // Ambil semua SBU
        $sbuList = DB::table('sbu_koordinators')
            ->orderBy('nama_sbu')
            ->get();
        
        foreach ($sbuList as $sbu) {
            // Ambil partner IDs untuk SBU ini
            $partnerIds = DB::table('partners')
                ->where('sbu_koordinator_id', $sbu->id)
                ->pluck('id')
                ->toArray();
            
            if (!empty($partnerIds)) {
                $sheets[] = new ExtraBonusReportExport(
                    $this->tahun, 
                    $partnerIds, 
                    $this->quarter, 
                    $sbu->nama_sbu
                );
            }
        }
        
        return $sheets;
    }
}