<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\Payment;
use App\Models\PeriodMonth;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentBill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        StudentBill::query()->delete();
        Payment::query()->delete();
        PeriodMonth::query()->delete();
        Semester::query()->delete();
        AcademicYear::query()->delete();
        FeeType::query()->delete();
        Student::query()->delete();
        User::query()->delete();

        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */

        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@khidmah.my.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $bendahara = User::create([
            'name' => 'Bendahara',
            'email' => 'bendahara@khidmah.my.id',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
        ]);

        User::create([
            'name' => 'Pimpinan',
            'email' => 'pimpinan@khidmah.my.id',
            'password' => Hash::make('password'),
            'role' => 'pimpinan',
        ]);

        /*
        |--------------------------------------------------------------------------
        | TAHUN PELAJARAN
        |--------------------------------------------------------------------------
        */

        $tp = AcademicYear::create([
            'name' => '2025/2026',
            'is_active' => true,
        ]);

        $semester1 = Semester::create([
            'academic_year_id' => $tp->id,
            'name' => 'Semester 1',
            'is_active' => true,
        ]);

        $semester2 = Semester::create([
            'academic_year_id' => $tp->id,
            'name' => 'Semester 2',
            'is_active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | PERIODE BULAN
        |--------------------------------------------------------------------------
        */

        $bulan = [
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
        ];

        $periods = [];

        foreach ($bulan as $nomor => $nama) {
            $periods[$nomor] = PeriodMonth::create([
                'academic_year_id' => $tp->id,
                'semester_id' => $semester1->id,
                'month' => $nomor,
                'year' => 2026,
                'name' => $nama . ' 2026',
                'is_active' => true,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | JENIS TAGIHAN
        |--------------------------------------------------------------------------
        */

        $makan = FeeType::create([
            'name' => 'Iuran Makan',
            'period_type' => 'monthly',
            'amount' => 360000,
            'level' => 'Semua',
            'is_active' => true,
        ]);

        $pembangunan = FeeType::create([
            'name' => 'Pembangunan',
            'period_type' => 'yearly',
            'amount' => 500000,
            'level' => 'Semua',
            'is_active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SANTRI
        |--------------------------------------------------------------------------
        */

        $students = [
            [
                'generation_code' => 'A001',
                'name' => 'Abdullah',
                'class_name' => '7A',
                'level' => 'MTs',
                'dormitory' => 'Asrama Umar',
                'guardian_phone' => '081234567001',
            ],
            [
                'generation_code' => 'A002',
                'name' => 'Ahmad',
                'class_name' => '7A',
                'level' => 'MTs',
                'dormitory' => 'Asrama Umar',
                'guardian_phone' => '081234567002',
            ],
            [
                'generation_code' => 'A003',
                'name' => 'Bilal',
                'class_name' => '8A',
                'level' => 'MTs',
                'dormitory' => 'Asrama Ali',
                'guardian_phone' => '081234567003',
            ],
            [
                'generation_code' => 'A004',
                'name' => 'Zaid',
                'class_name' => '10 IPA',
                'level' => 'MA',
                'dormitory' => 'Asrama Abu Bakar',
                'guardian_phone' => '081234567004',
            ],
            [
                'generation_code' => 'A005',
                'name' => 'Umar',
                'class_name' => '11 IPA',
                'level' => 'MA',
                'dormitory' => 'Asrama Abu Bakar',
                'guardian_phone' => '081234567005',
            ],
        ];

        foreach ($students as $studentData) {

            $student = Student::create([
                ...$studentData,
                'is_active' => true,
            ]);

            foreach ($periods as $period) {

                StudentBill::create([
                    'student_id' => $student->id,
                    'fee_type_id' => $makan->id,
                    'academic_year_id' => $tp->id,
                    'semester_id' => $semester1->id,
                    'period_month_id' => $period->id,
                    'amount' => 360000,
                    'paid_amount' => 0,
                    'remaining_amount' => 360000,
                    'status' => 'unpaid',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | CONTOH STATUS
        |--------------------------------------------------------------------------
        */

        $abdullah = Student::where('name', 'Abdullah')->first();

        StudentBill::where('student_id', $abdullah->id)
            ->whereIn('period_month_id', [
                $periods[6]->id,
                $periods[7]->id,
            ])
            ->update([
                'paid_amount' => 360000,
                'remaining_amount' => 0,
                'status' => 'paid',
            ]);

        $bilal = Student::where('name', 'Bilal')->first();

        StudentBill::where('student_id', $bilal->id)
            ->where('period_month_id', $periods[6]->id)
            ->update([
                'paid_amount' => 180000,
                'remaining_amount' => 180000,
                'status' => 'installment',
            ]);

        Payment::create([
            'transaction_number' => 'KHD-DEMO-0001',
            'student_id' => $abdullah->id,
            'fee_type_id' => $makan->id,
            'user_id' => $bendahara->id,
            'period_start_month' => 6,
            'period_end_month' => 7,
            'period_count' => 2,
            'period_year' => '2026',
            'bill_amount' => 720000,
            'paid_amount' => 720000,
            'remaining_amount' => 0,
            'payment_method' => 'cash',
            'status' => 'paid',
            'payment_date' => now(),
        ]);
    }
}
