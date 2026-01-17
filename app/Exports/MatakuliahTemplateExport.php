<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MatakuliahTemplateExport implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    public function array(): array
    {
        return [
            ['MK001', 'Anatomi Dasar', 3, 1, 'Keperawatan', 'theory'],
            ['MK002', 'Praktikum Farmakologi', 1, 2, 'Farmasi', 'practicum'],
        ];
    }

    public function headings(): array
    {
        return [
            'code',
            'name',
            'sks',
            'semester',
            'prodi_name',
            'type',
        ];
    }

    public function title(): string
    {
        return 'Template Matakuliah';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}
