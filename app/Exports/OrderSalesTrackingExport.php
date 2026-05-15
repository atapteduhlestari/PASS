<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class OrderSalesTrackingExport implements FromCollection, WithMapping, WithStyles, ShouldAutoSize
{
    protected $data;
    
    public function __construct($data)
    {
        $this->data = $data;
    }
    
    public function collection()
    {
        return $this->data;
    }
    
    public function map($row): array
    {
        return [
            $row['No'] ?? '',
            $row['Kode Partner'] ?? '',
            $row['Nama Partner'] ?? '',
            $row['SBU'] ?? '',
            $row['Status SO'] ?? '',
            $row['Nomor SO'] ?? '',
            $row['Nama Proyek'] ?? '',
            $row['Sub Total'] ?? '',
            $row['Diskon %'] ?? '',
            $row['Diskon Nominal'] ?? '',
            $row['Total Setelah Diskon'] ?? '',
            $row['PPN %'] ?? '',
            $row['PPN'] ?? '',
            $row['Grand Total'] ?? '',
            $row['Due Date'] ?? '',
            $row['Tanggal SO'] ?? '',
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        
        // Cari posisi header tabel (baris yang berisi "No")
        $headerRow = null;
        for ($row = 1; $row <= min(20, $highestRow); $row++) {
            $cellValue = $sheet->getCell('A' . $row)->getValue();
            if ($cellValue === 'No') {
                $headerRow = $row;
                break;
            }
        }
        
        $styles = [];
        
        // Style untuk filter (baris sebelum header)
        if ($headerRow && $headerRow > 1) {
            for ($row = 1; $row < $headerRow; $row++) {
                $styles[$row] = [
                    'font' => ['size' => 10, 'color' => ['rgb' => '374151']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
                ];
            }
        }
        
        // Style untuk header tabel
        if ($headerRow) {
            $styles[$headerRow] = [
                'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E40AF']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ];
        }
        
        // Style untuk data tabel
        if ($headerRow) {
            $dataStartRow = $headerRow + 1;
            
            // Cari baris kosong atau summary
            for ($row = $dataStartRow; $row <= $highestRow; $row++) {
                $cellValue = $sheet->getCell('B' . $row)->getValue();
                if (in_array($cellValue, ['TOTAL SETELAH DISKON', 'TOTAL PPN', 'GRAND TOTAL', 'JUMLAH SALES ORDER'])) {
                    // Style untuk summary
                    $styles[$row] = [
                        'font' => ['bold' => true, 'size' => 11],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
                    ];
                    $sheet->getStyle('C' . $row)->applyFromArray([
                        'font' => ['bold' => true],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                    ]);
                }
            }
        }
        
        // Auto size untuk semua kolom
        foreach (range('A', $highestColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        return $styles;
    }
}