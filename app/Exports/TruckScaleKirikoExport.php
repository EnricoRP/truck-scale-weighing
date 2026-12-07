<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Protection;

class TruckScaleKirikoExport implements FromArray, WithTitle, WithColumnWidths, WithEvents
{
    public function __construct(
        protected Collection $dataList,
        protected string $startDate,
        protected string $endDate,
        protected string $dataDateLabel
    ) {}

    public function title(): string
    {
        return $this->dataDateLabel;
    }

    public function array(): array
    {
        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5, 'B' => 20, 'C' => 35, 'D' => 15, 'E' => 7, 'F' => 15, 'G' => 12,
            'H' => 15, 'I' => 15, 'J' => 15, 'K' => 10, 'L' => 10, 'M' => 10, 'N' => 10,
            'O' => 10, 'P' => 10, 'Q' => 13, 'R' => 10, 'S' => 10, 'T' => 15,
            'U' => 3, 'X' => 3,
            'Y' => 20, 'Z' => 35, 'AA' => 15, 'AB' => 7, 'AC' => 15, 'AD' => 12,
            'AE' => 15, 'AF' => 15, 'AG' => 15, 'AH' => 10, 'AI' => 10, 'AJ' => 10,
            'AK' => 10, 'AL' => 10, 'AM' => 13, 'AN' => 10, 'AO' => 10, 'AP' => 15,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                set_time_limit(240);
                $sheet = $event->sheet->getDelegate();

                $sheet->setCellValue('A1', 'PT. CENTRAL MOTOR WHEEL INDONESIA');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15);

                $sheet->setCellValue('A2', 'OUTGOING RETURNABLE MATERIAL DAILY RECORD');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(15);

                $period = '';
                $today = date('Y-m-d');
                if (date('Y-m-d', strtotime($this->startDate)) !== $today) {
                    $period .= date('d-F-Y', strtotime($this->startDate)) . ' s/d ';
                }
                $period .= ': ' . date('d-F-Y', strtotime($this->endDate));

                $sheet->mergeCells('A3:B3');
                $sheet->setCellValue('A3', 'PERIODE');
                $sheet->setCellValue('C3', $period);
                $sheet->setCellValue('D3', $this->indonesianDay($this->endDate));
                $sheet->getStyle('A3:D3')->getFont()->setBold(true);

                $sheet->setCellValue('Q1', 'Printed Date')->getStyle('Q1')->getFont()->setSize(9);
                $sheet->setCellValue('S1', date('d/m/Y'))->getStyle('S1')->getFont()->setSize(9);

                $sheet->mergeCells('Y1:AD1');
                $sheet->mergeCells('Y2:AD2');
                $sheet->setCellValue('Y1', 'PT. CENTRAL MOTOR WHEEL INDONESIA');
                $sheet->setCellValue('Y2', 'BC 2.7 OUTGOING RMM DAILY RECORD');
                $sheet->setCellValue('Y3', 'PERIODE');
                $sheet->setCellValue('Z3', $period);
                $sheet->setCellValue('AA3', $this->indonesianDay($this->endDate));
                $sheet->getStyle('AA3')->getFont()->setBold(true);

                // Header rows 5-7
                $sheet->getRowDimension(5)->setRowHeight(40);
                $sheet->getStyle('A5:AP7')->getAlignment()->setWrapText(true)->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
                $sheet->getStyle('A5:AP7')->getFont()->setBold(true);

                $sheet->mergeCells('B5:C5');
                $sheet->mergeCells('I5:T5');
                $sheet->mergeCells('Y5:AD5');
                $sheet->mergeCells('AE5:AP5');

                foreach (['A', 'D', 'E', 'F', 'G', 'AA', 'AB', 'AC', 'AD'] as $col) {
                    $sheet->mergeCells("{$col}5:{$col}7");
                }
                foreach (['B', 'C', 'H', 'K', 'V', 'W', 'Y', 'Z', 'AH'] as $col) {
                    $sheet->mergeCells("{$col}6:{$col}7");
                }

                $sheet->setCellValue('A5', 'NO');
                $sheet->setCellValue('B5', 'SLIP NO');
                $sheet->setCellValue('D5', 'TIME');
                $sheet->setCellValue('E5', 'CODE');
                $sheet->setCellValue('F5', 'GROSS (Kg)');
                $sheet->setCellValue('G5', 'TARE (Kg)');
                $sheet->setCellValue('H5', 'Air Shooter');
                $sheet->setCellValue('I5', 'Pengiriman By Truck');
                $sheet->setCellValue('V5', 'Copy Denpyou');
                $sheet->setCellValue('Y5', 'SLIP NO');
                $sheet->setCellValue('AA5', 'TIME');
                $sheet->setCellValue('AB5', 'CODE');
                $sheet->setCellValue('AC5', 'GROSS (Kg)');
                $sheet->setCellValue('AD5', 'TARE (Kg)');
                $sheet->setCellValue('AE5', 'Pengiriman By Truck');

                $sheet->getStyle('I5:T5')->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'A05DE3']],
                    'font' => ['color' => ['rgb' => 'FFFFFF'], 'size' => 17, 'bold' => true],
                ]);
                $sheet->getStyle('AE5:AP5')->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '32DEE3']],
                    'font' => ['size' => 17, 'bold' => true],
                ]);

                // Row 6 headers
                $row6 = [
                    'B' => 'CMWI', 'C' => 'IST', 'H' => 'NC 1A-AS', 'I' => '2', 'J' => '3',
                    'K' => 'PCS', 'L' => '4', 'M' => '5', 'N' => '10', 'O' => '11',
                    'P' => '12', 'Q' => '13', 'R' => '14', 'S' => '15', 'T' => '18',
                    'V' => 'No. Denpyou', 'W' => 'Qty', 'Y' => 'CMWI', 'Z' => 'Type Wheel',
                    'AE' => '2', 'AF' => '3', 'AG' => '13', 'AH' => 'PCS', 'AI' => '4',
                    'AJ' => '5', 'AK' => '10', 'AL' => '11', 'AM' => '12', 'AN' => '14',
                    'AO' => '15', 'AP' => '18',
                ];
                foreach ($row6 as $col => $val) {
                    $sheet->setCellValue("{$col}6", $val);
                }

                // Row 7 headers
                $row7 = [
                    'I' => 'NC 2', 'J' => 'NC 2-P', 'L' => 'DROSS', 'M' => 'NC1A-JB',
                    'N' => 'NC1B-2ND', 'O' => 'NC 1B AS', 'P' => 'COOLANT', 'Q' => 'PALLET-DUMPLATE',
                    'R' => 'WASTE', 'S' => 'RIM', 'T' => 'RIM TILTING',
                    'AE' => 'NC 2', 'AF' => 'NC 2-P', 'AG' => 'PALLET-DUMPLATE', 'AI' => 'DROSS',
                    'AJ' => 'NC1A-JB', 'AK' => 'NC 1B 2ND', 'AL' => 'NC 1B AS', 'AM' => 'COOLANT',
                    'AN' => 'WASTE', 'AO' => 'RIM', 'AP' => 'RIM TILTING',
                ];
                foreach ($row7 as $col => $val) {
                    $sheet->setCellValue("{$col}7", $val);
                }

                $sheet->getStyle('A5:T7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('V5:W7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('Y5:AP7')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->freezePane('E8');

                // Rows 8..121 (114 rows)
                for ($i = 0; $i < 114; $i++) {
                    $row = 8 + $i;
                    $no = $i + 1;

                    $sheet->setCellValue("A{$row}", $no);
                    $sheet->setCellValue("I{$row}", "=IF(\$E{$row}=2,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("J{$row}", "=IF(\$E{$row}=3,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("L{$row}", "=IF(\$E{$row}=4,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("M{$row}", "=IF(\$E{$row}=5,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("N{$row}", "=IF(\$E{$row}=10,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("O{$row}", "=IF(\$E{$row}=11,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("P{$row}", "=IF(\$E{$row}=12,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("Q{$row}", "=IF(\$E{$row}=13,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("R{$row}", "=IF(\$E{$row}=14,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("S{$row}", "=IF(\$E{$row}=15,(\$F{$row}-\$G{$row}),\"\")");
                    $sheet->setCellValue("T{$row}", "=IF(\$E{$row}=18,(\$F{$row}-\$G{$row}),\"\")");

                    $sheet->setCellValue("U{$row}", "=RIGHT(C{$row},1)");
                    $sheet->setCellValue("Z{$row}", "=RIGHT(C{$row},1)");
                    $sheet->setCellValue("AA{$row}", "=+D{$row}");
                    $sheet->setCellValue("AB{$row}", "=+E{$row}");
                    $sheet->setCellValue("AE{$row}", "=IF(\$AB{$row}=2,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AF{$row}", "=IF(\$AB{$row}=3,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AG{$row}", "=IF(\$AB{$row}=13,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AH{$row}", "=+K{$row}");
                    $sheet->setCellValue("AI{$row}", "=IF(\$AB{$row}=4,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AJ{$row}", "=IF(\$AB{$row}=5,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AK{$row}", "=IF(\$AB{$row}=10,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AL{$row}", "=IF(\$AB{$row}=11,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AM{$row}", "=IF(\$AB{$row}=12,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AN{$row}", "=IF(\$AB{$row}=14,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AO{$row}", "=IF(\$AB{$row}=15,(\$AC{$row}-\$AD{$row}),\"\")");
                    $sheet->setCellValue("AP{$row}", "=IF(\$AB{$row}=18,(\$AC{$row}-\$AD{$row}),\"\")");
                }

                $sheet->getStyle('A8:T121')->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFE9CF']],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_DOTTED]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getStyle('V8:W121')->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFE9CF']],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_DOTTED]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getStyle('Y8:AP121')->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'B8FAF8']],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_DOTTED]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);

                // Populate stored procedure data into rows 8+
                $rowData = 8;
                foreach ($this->dataList as $item) {
                    if (!empty($item->SlipNo)) {
                        $sheet->setCellValue("Y{$rowData}", $item->SlipNo);
                        $sheet->getStyle("Y{$rowData}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
                    }
                    if (!empty($item->Time)) {
                        $sheet->setCellValue("D{$rowData}", date('H:i', strtotime($item->Time)));
                        $sheet->getStyle("D{$rowData}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
                        $sheet->getStyle("AA{$rowData}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
                    }
                    if (!empty($item->Code)) {
                        $sheet->setCellValue("E{$rowData}", $item->Code);
                        $sheet->getStyle("E{$rowData}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
                        $sheet->getStyle("AB{$rowData}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
                    }
                    if (!empty($item->Gross)) {
                        $sheet->setCellValue("AC{$rowData}", $item->Gross);
                        $sheet->getStyle("AC{$rowData}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
                        $sheet->getStyle("Z{$rowData}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
                    }
                    if (!empty($item->Tare)) {
                        $sheet->setCellValue("AD{$rowData}", $item->Tare);
                        $sheet->getStyle("AD{$rowData}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
                    }
                    $rowData++;
                }

                // Footer rows 122..124
                $sheet->getStyle('I122:AP124')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                $sheet->mergeCells('A122:G122');
                $sheet->setCellValue('A122', 'TOTAL (Kg)');
                for ($c = 8; $c <= 19; $c++) {
                    $col = Coordinate::stringFromColumnIndex($c + 1);
                    $endR = $col === 'K' ? 108 : 107;
                    $sheet->setCellValue("{$col}122", "=SUM({$col}8:{$col}{$endR})");
                }
                $sheet->setCellValue('U122', '=RIGHT(C122,1)');
                $sheet->setCellValue('W122', '=SUM(W8:W107)');

                $sheet->mergeCells('Y122:AD122');
                $sheet->setCellValue('Y122', 'TOTAL (Kg)');
                for ($c = 30; $c <= 41; $c++) {
                    $col = Coordinate::stringFromColumnIndex($c + 1);
                    $sheet->setCellValue("{$col}122", "=SUM({$col}8:{$col}107)");
                }
                $sheet->getStyle('M122')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFD33');

                $sheet->mergeCells('A123:G123');
                $sheet->setCellValue('A123', 'SUB TOTAL (Kg)');
                $sheet->setCellValue('I123', '=+I122-(Q122*0.5)');
                $sheet->setCellValue('J123', '=+J122-(Q122*0.5)');
                $sheet->setCellValue('N123', '=SUM(N122:O122)-P122');
                $sheet->setCellValue('S123', '=SUM(S122:T122)-R122');
                $sheet->getStyle('I123:J123')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFD33');

                $sheet->mergeCells('Y123:AD123');
                $sheet->setCellValue('Y123', 'NETT (Kg)');
                $sheet->setCellValue('AE123', '=SUM(AE122:AF122)-AG122');
                $sheet->setCellValue('AK123', '=SUM(AK122:AL122)-AM122');
                $sheet->setCellValue('AO123', '=SUM(AO122:AP122)-AN122');

                $sheet->mergeCells('A124:G124');
                $sheet->setCellValue('A124', 'GRANDTOTAL (Kg)');
                $sheet->mergeCells('I124:J124');
                $sheet->setCellValue('I124', '=SUM(I122:J122)-Q122');

                $sheet->mergeCells('Y124:AD124');
                $sheet->setCellValue('Y124', 'GROSS (Kg)');
                $sheet->setCellValue('AE124', '=SUM(AE122:AF122)');
                $sheet->setCellValue('AI124', '=SUMIF($AB$8:$AB$107,AI6,AC8:AC107)');
                $sheet->setCellValue('AJ124', '=SUMIF($AB$8:$AB$107,AJ6,AC8:AC107)');
                $sheet->setCellValue('AK124', '=SUMIF($AB$8:$AB$107,AK6,AC8:AC107)+SUMIF($AB$8:$AB$107,AL6,AC8:AC107)');
                $sheet->setCellValue('AO124', '=SUMIF($AB$8:$AB$107,AO6,AC8:AC107)');

                $sheet->getStyle('A122:T124')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('Y122:AP124')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('A122:AP124')->getFont()->setBold(true);

                // Signature blocks (row 126+)
                $sheet->mergeCells('P126:Q126');
                $sheet->mergeCells('R126:S126');
                $sheet->setCellValue('P126', 'PT. CMWI');
                $sheet->setCellValue('R126', 'PT. IST');
                $sheet->mergeCells('AL126:AM126');
                $sheet->mergeCells('AN126:AO126');
                $sheet->setCellValue('AL126', 'PT. CMWI');
                $sheet->setCellValue('AN126', 'PT. IST');

                $sheet->setCellValue('P129', 'Impex');
                $sheet->setCellValue('Q129', 'PPIC Dept.');
                $sheet->setCellValue('S129', 'Adm. Log');
                $sheet->setCellValue('AL129', 'Impex');
                $sheet->setCellValue('AM129', 'PPIC Dept.');
                $sheet->setCellValue('AO129', 'Adm. Log');

                $sheet->setCellValue('P130', 'Triadi');
                $sheet->setCellValue('Q130', 'Fitria');
                $sheet->setCellValue('S130', 'Judy');
                $sheet->setCellValue('AL130', 'Triadi');
                $sheet->setCellValue('AM130', 'Fitria');
                $sheet->setCellValue('AO130', 'Judy');

                $sheet->getStyle('P126:S130')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('AL126:AO130')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Sheet protection matching legacy
                $sheet->getProtection()->setSheet(true);
                $sheet->getProtection()->setPassword('cmwi_ist');
                foreach (['B8:H121', 'K8:K121', 'V8:W121', 'Y8:AD121'] as $unlockedRange) {
                    $sheet->getStyle($unlockedRange)->getProtection()->setLocked(Protection::PROTECTION_UNPROTECTED);
                }
            },
        ];
    }

    protected function indonesianDay(string $date): string
    {
        return match ((int) date('w', strtotime($date))) {
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            default => '?',
        };
    }
}
