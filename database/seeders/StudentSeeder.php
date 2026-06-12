<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = ['VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $asrama = ['Al-Fatih', 'Al-Hikmah', 'Al-Azhar', 'Al-Barokah'];

        for ($i = 1; $i <= 100; $i++) {
            Student::create([
                'generation_code' => 'ANG-' . rand(2023, 2026),
                'name' => 'Santri ' . $i,
                'class_name' => $kelas[array_rand($kelas)],
                'level' => rand(0, 1) ? 'MTs' : 'MA',
                'dormitory' => $asrama[array_rand($asrama)],
                'guardian_phone' => '62812345' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'is_active' => true,
            ]);
        }
    }
}
