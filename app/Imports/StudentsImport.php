<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty($row['nama_santri'])) {
            return null;
        }

        return new Student([
            'generation_code' => $row['kode_angkatan'] ?? null,
            'name' => $row['nama_santri'] ?? null,
            'class_name' => $row['kelas'] ?? null,
            'level' => $row['jenjang'] ?? null,
            'dormitory' => $row['asrama'] ?? null,
            'guardian_phone' => $row['nomor_wa_wali'] ?? null,
            'is_active' => true,
        ]);
    }
}
