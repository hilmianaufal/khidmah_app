<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Student([
            'generation_code' => $row['generation_code'] ?? null,
            'name' => $row['name'] ?? null,
            'class_name' => $row['class_name'] ?? null,
            'level' => $row['level'] ?? null,
            'dormitory' => $row['dormitory'] ?? null,
            'guardian_phone' => $row['guardian_phone'] ?? null,
            'is_active' => true,
        ]);
    }
}
