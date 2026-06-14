<?php

namespace App\Console\Commands;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\PeriodMonth;
use App\Models\Student;
use App\Models\StudentBill;
use Illuminate\Console\Command;

class GenerateMonthlyBills extends Command
{
    protected $signature = 'bills:generate-monthly';

    protected $description = 'Generate tagihan bulanan otomatis untuk semua santri aktif';

    public function handle(): int
    {
        $academicYear = AcademicYear::where('is_active', true)->first();

        if (! $academicYear) {
            $this->error('Tahun pelajaran aktif belum ada.');
            return self::FAILURE;
        }

        $periodMonth = PeriodMonth::where('academic_year_id', $academicYear->id)
            ->where('month', now()->month)
            ->where('year', now()->year)
            ->where('is_active', true)
            ->first();

        if (! $periodMonth) {
            $this->error('Periode bulan aktif untuk bulan ini belum dibuat.');
            return self::FAILURE;
        }

        $feeTypes = FeeType::where('is_active', true)
            ->where('period_type', 'monthly')
            ->get();

        if ($feeTypes->isEmpty()) {
            $this->error('Jenis tagihan bulanan belum ada.');
            return self::FAILURE;
        }

        $students = Student::where('is_active', true)->get();

        $created = 0;

        foreach ($students as $student) {
            foreach ($feeTypes as $feeType) {
                $bill = StudentBill::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'fee_type_id' => $feeType->id,
                        'academic_year_id' => $academicYear->id,
                        'period_month_id' => $periodMonth->id,
                    ],
                    [
                        'semester_id' => $periodMonth->semester_id,
                        'amount' => $feeType->amount,
                        'paid_amount' => 0,
                        'remaining_amount' => $feeType->amount,
                        'status' => 'unpaid',
                        'due_date' => now()->startOfMonth()->addDays(10),
                    ]
                );

                if ($bill->wasRecentlyCreated) {
                    $created++;
                }
            }
        }

        $this->info("Generate tagihan selesai. Tagihan baru dibuat: {$created}");

        return self::SUCCESS;
    }
}
