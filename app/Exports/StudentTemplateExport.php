<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'generation_code',
            'name',
            'class_name',
            'level',
            'dormitory',
            'guardian_phone',
        ];
    }

    public function array(): array
    {
        return [
            [
                'ANG-2025',
                'Ahmad Fauzi',
                'VII A',
                'MTs',
                'Al-Fatih',
                '628123456789',
            ],
            [
                'ANG-2025',
                'Muhammad Rizki',
                'VIII B',
                'MTs',
                'Al-Hikmah',
                '628987654321',
            ],
        ];
    }
}
