<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\PeriodMonth;
use App\Models\Student;
use App\Models\StudentBill;
use Illuminate\Http\Request;

class StudentBillGenerateController extends Controller
{
    public function create()
    {
        $academicYears = AcademicYear::latest()->get();
        $feeTypes = FeeType::where('is_active', true)
            ->where('period_type', 'monthly')
            ->orderBy('name')
            ->get();

        $periodMonths = PeriodMonth::with(['academicYear', 'semester'])
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('student-bills.generate', compact(
            'academicYears',
            'feeTypes',
            'periodMonths'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'fee_type_id' => 'required|exists:fee_types,id',
            'period_month_ids' => 'required|array',
            'period_month_ids.*' => 'exists:period_months,id',
        ]);

        $feeType = FeeType::findOrFail($request->fee_type_id);
        $students = Student::where('is_active', true)->get();
        $periodMonths = PeriodMonth::whereIn('id', $request->period_month_ids)->get();

        $created = 0;

        foreach ($students as $student) {
            foreach ($periodMonths as $periodMonth) {
                $bill = StudentBill::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'fee_type_id' => $feeType->id,
                        'academic_year_id' => $request->academic_year_id,
                        'period_month_id' => $periodMonth->id,
                    ],
                    [
                        'semester_id' => $periodMonth->semester_id,
                        'amount' => $feeType->amount,
                        'paid_amount' => 0,
                        'remaining_amount' => $feeType->amount,
                        'status' => 'unpaid',
                        'due_date' => now(),
                    ]
                );

                if ($bill->wasRecentlyCreated) {
                    $created++;
                }
            }
        }

        return redirect()
            ->route('student-bills.generate')
            ->with('success', "Tagihan berhasil digenerate. Data baru dibuat: {$created}");
    }
}
