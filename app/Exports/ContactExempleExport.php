<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ContactExempleExport implements FromArray, ShouldAutoSize, WithStyles
{
    use Exportable;

    public function array(): array
    {
        return [
            ['Nome', 'Telefone'],
            ['Joaquim', '999999999'],
        ];
    }

    public function styles(Worksheet $sheet)
    {

        return [
            'A1' => ['fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFF00']]],
            'B1' => ['fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFF00']]],
        ];
    }
}
