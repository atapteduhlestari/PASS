<?php

namespace App\Exports\Report;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class BonusReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $reportData;

    public function __construct($reportData)
    {
        $this->reportData = $reportData;
    }

    public function collection()
    {
        // Tambahkan baris summary ke dalam collection
        $data = collect($this->reportData['data']);

        // Buat baris summary
        $summaryRow = [
            'summary' => true,
            'no' => '',
            'tanggal_so' => 'SUMMARY',
            'nomor_so' => '',
            'nama_proyek' => '',
            'total_price_list' => $this->reportData['summary']['total_price_list'],
            'subtotal' => $this->reportData['summary']['total_subtotal'],
            'diskon_header' => $this->reportData['summary']['total_setelah_diskon'] - $this->reportData['summary']['total_subtotal'],
            'total_setelah_diskon' => $this->reportData['summary']['total_setelah_diskon'],
            'ppn' => $this->reportData['summary']['total_ppn'],
            'grand_total' => $this->reportData['summary']['total_grand_total'],
            'total_hpp' => $this->reportData['summary']['total_hpp'],
            'gp' => $this->reportData['summary']['total_gp'],
            'bonus' => $this->reportData['summary']['total_bonus'],
            'status' => '',
            'created_by' => '',
            'kode_wilayah' => '',
            'items_count' => $this->reportData['summary']['total_so'],
        ];

        // Gabungkan data dengan summary
        $data->push((object) $summaryRow);

        return $data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal SO',
            'No. SO',
            'Nama Proyek',
            'Total Price List',
            'Sub Total',
            'Diskon',
            'Total Setelah Diskon',
            'PPN',
            'Grand Total',
            'Total HPP',
            'GP',
            'Bonus (10%)',
            'Status',
            'Dibuat Oleh',
            'Kode Wilayah',
            'Jumlah Item'
        ];
    }

    public function map($row): array
    {
        static $no = 0;

        // Jika ini adalah baris summary
        if (isset($row->summary) && $row->summary === true) {
            return [
                '',
                'SUMMARY',
                '',
                '',
                $this->formatRupiah($row->total_price_list),
                $this->formatRupiah($row->subtotal),
                $this->formatRupiah($row->diskon_header),
                $this->formatRupiah($row->total_setelah_diskon),
                $this->formatRupiah($row->ppn),
                $this->formatRupiah($row->grand_total),
                $this->formatRupiah($row->total_hpp),
                $this->formatRupiah($row->gp),
                $this->formatRupiah($row->bonus),
                '',
                '',
                '',
                $row->items_count
            ];
        }

        $no++;

        return [
            $no,
            $row['tanggal_so'],
            $row['nomor_so'],
            $row['nama_proyek'],
            $this->formatRupiah($row['total_price_list']),
            $this->formatRupiah($row['subtotal']),
            $this->formatRupiah($row['diskon_header']),
            $this->formatRupiah($row['total_setelah_diskon']),
            $this->formatRupiah($row['ppn']),
            $this->formatRupiah($row['grand_total']),
            $this->formatRupiah($row['total_hpp']),
            $this->formatRupiah($row['gp']),
            $this->formatRupiah($row['bonus']),
            $row['status'],
            $row['created_by'],
            $row['kode_wilayah'],
            $row['items_count']
        ];
    }

    private function formatRupiah($value)
    {
        return 'Rp ' . number_format($value, 0, ',', '.');
    }

    public function styles(Worksheet $sheet)
    {
        // Style untuk header
        $sheet->getStyle('A1:Q1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Style untuk baris summary (baris terakhir)
        $lastRow = $sheet->getHighestRow();

        // Cari baris yang berisi "SUMMARY" di kolom B
        for ($row = 2; $row <= $lastRow; $row++) {
            $cellValue = $sheet->getCell('B' . $row)->getValue();
            if ($cellValue === 'SUMMARY') {
                // Style untuk baris SUMMARY
                $sheet->getStyle('A' . $row . ':Q' . $row)->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFD966'],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ]);

                // Style untuk kolom B (SUMMARY)
                $sheet->getStyle('B' . $row)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);

                // Style untuk kolom angka (rata kanan)
                $columns = ['E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'Q'];
                foreach ($columns as $col) {
                    $sheet->getStyle($col . $row)->applyFromArray([
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                    ]);
                }
                break;
            }
        }

        // Border untuk seluruh data
        $sheet->getStyle('A1:Q' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);

        return [];
    }

    public function title(): string
    {
        return 'Bonus Report';
    }
}
