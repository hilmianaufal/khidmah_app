<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\PeriodMonth;
use App\Models\Student;
use App\Models\StudentBill;
use Illuminate\Database\Seeder;

class StudentBillSeeder extends Seeder
{
    public function run(): void
    {
        StudentBill::query()->delete();

        $students = Student::take(10)->get();

        $feeType = FeeType::first();

        $academicYear = AcademicYear::first();

        $periodMonths = PeriodMonth::take(10)->get();

        foreach ($students as $index => $student) {

            $amount = 360000;

            if ($index <= 2) {

                StudentBill::create([
                    'student_id' => $student->id,
                    'fee_type_id' => $feeType->id,
                    'academic_year_id' => $academicYear->id,
                    'period_month_id' => $periodMonths[$index]->id,
                    'amount' => $amount,
                    'paid_amount' => $amount,
                    'remaining_amount' => 0,
                    'status' => 'paid',
                    'due_date' => now(),
                ]);

            } elseif ($index <= 5) {

                StudentBill::create([
                    'student_id' => $student->id,
                    'fee_type_id' => $feeType->id,
                    'academic_year_id' => $academicYear->id,
                    'period_month_id' => $periodMonths[$index]->id,
                    'amount' => $amount,
                    'paid_amount' => 0,
                    'remaining_amount' => $amount,
                    'status' => 'unpaid',
                    'due_date' => now(),
                ]);

            } else {

                StudentBill::create([
                    'student_id' => $student->id,
                    'fee_type_id' => $feeType->id,
                    'academic_year_id' => $academicYear->id,
                    'period_month_id' => $periodMonths[$index]->id,
                    'amount' => $amount,
                    'paid_amount' => 200000,
                    'remaining_amount' => 160000,
                    'status' => 'installment',
                    'due_date' => now(),
                ]);
            }
        }
    }
}
