<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class StandardTransactionReportExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithColumnWidths, WithEvents
{
    protected int $rowIndex = 0;

    public function __construct(
        protected Collection $dataList,
        protected string $title,
        protected string $startDate,
        protected string $endDate,
        protected int $weighingCount,
        protected float $totalNetto = 0.0,
        protected string $reportType = 'daily'
    ) {}

    public function collection(): Collection
    {
        return $this->dataList;
    }

    public function startCell(): string
    {
        return 'A7';
    }

    public function headings(): array
    {
        if ($this->reportType === 'editTransaction') {
            return [
                'No.',
                'ID Transaksi',
                'Sequence',
                'Berat 1',
                'Berat 2',
                'Nett',
                'Alasan Edit',
                'Tipe Edit',
                'Waktu Edit',
                'Diedit Oleh',
            ];
        }

        return [
            'No.',
            'ID.',
            'Masuk',
            'Keluar',
            'Jml. Print',
            'No. Polisi',
            'Perusahaan',
            'Material',
            'Keterangan',
            'Berat 1',
            'Berat 2',
            'Nett',
            'Sopir',
            'Operator 1',
            'Operator 2',
        ];
    }

    public function map($row): array
    {
        $this->rowIndex++;

        if ($this->reportType === 'editTransaction') {
            return [
                $this->rowIndex,
                $row->TransactionID,
                $row->Sequence,
                (float) ($row->Gross ?? 0),
                (float) ($row->Tare ?? 0),
                (float) ($row->Nett ?? 0),
                $row->EditReason ?? '-',
                $row->EditReasonType ?? '-',
                $row->dtModified ?? '-',
                $row->name ?? '-',
            ];
        }

        return [
            $this->rowIndex,
            $row->TransactionID,
            $row->Masuk,
            $row->Keluar,
            $row->printCount,
            $row->TruckNo,
            $row->CompanyName,
            $row->MaterialName,
            $row->Remark1,
            (float) ($row->Gross ?? 0),
            (float) ($row->Tare ?? 0),
            (float) ($row->Nett ?? 0),
            $row->DriverName,
            $row->userAdd,
            $row->userEdit,
        ];
    }

    public function columnWidths(): array
    {
        if ($this->reportType === 'editTransaction') {
            return [
                'A' => 6,
                'B' => 20,
                'C' => 12,
                'D' => 16,
                'E' => 16,
                'F' => 16,
                'G' => 30,
                'H' => 20,
                'I' => 22,
                'J' => 24,
            ];
        }

        return [
            'A' => 6,
            'B' => 18,
            'C' => 22,
            'D' => 22,
            'E' => 12,
            'F' => 18,
            'G' => 28,
            'H' => 28,
            'I' => 28,
            'J' => 16,
            'K' => 16,
            'L' => 16,
            'M' => 22,
            'N' => 22,
            'O' => 22,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->setCellValue('A1', 'PT. Central Motor Wheel Indonesia');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15);

                $sheet->setCellValue('A2', $this->title);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);

                $sheet->mergeCells('A4:B4');
                $sheet->setCellValue('A4', 'Tanggal');
                $sheet->setCellValue('C4', ': ' . date('d/m/Y', strtotime($this->startDate)) . ' s/d ' . date('d/m/Y', strtotime($this->endDate)));
                $sheet->getStyle('A4:C4')->getFont()->setBold(true);

                $sheet->setCellValue('F4', 'Total Data');
                $sheet->getStyle('F4')->getFont()->setBold(true);
                $sheet->setCellValue('G4', $this->weighingCount);

                $sheet->mergeCells('A5:B5');
                $sheet->setCellValue('A5', 'Waktu');
                $sheet->setCellValue('C5', ': ' . date('d/m/Y H:i:s'));
                $sheet->getStyle('A5:C5')->getFont()->setBold(true);

                if ($this->reportType !== 'editTransaction') {
                    $sheet->setCellValue('F5', 'Total Berat Bersih');
                    $sheet->getStyle('F5')->getFont()->setBold(true);
                    $sheet->setCellValue('G5', number_format($this->totalNetto, 2, ',', '.') . ' Kg');
                    $sheet->getStyle('G5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                $lastCol = $this->reportType === 'editTransaction' ? 'J' : 'O';
                $lastRow = 7 + max(0, $this->dataList->count());

                $sheet->getStyle("A7:{$lastCol}7")->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '24D646'],
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);

                if ($lastRow > 7) {
                    $sheet->getStyle("A8:{$lastCol}{$lastRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                        ],
                    ]);
                    $sheet->getStyle("A8:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    $numCols = $this->reportType === 'editTransaction' ? ['D', 'E', 'F'] : ['J', 'K', 'L'];
                    foreach ($numCols as $col) {
                        $sheet->getStyle("{$col}8:{$col}{$lastRow}")
                            ->getNumberFormat()
                            ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                    }
                }
            },
        ];
    }
}
