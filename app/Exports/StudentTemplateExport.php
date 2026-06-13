<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'kode_angkatan',
            'nama_santri',
            'kelas',
            'jenjang',
            'asrama',
            'nomor_wa_wali',
        ];
    }

    public function array(): array
    {
        return [
            [
                'ANG-2025',
                'Ahmad Fauzi',
                '8B',
                'Wustha Putra',
                '5',
                '628123456789',
            ],
        ];
    }
}
