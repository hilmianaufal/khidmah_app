<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\Student;
use App\Models\StudentBill;
use Illuminate\Http\Request;

class AnnualBillGenerateController extends Controller
{
    public function create()
    {
        $academicYears = AcademicYear::latest()->get();

        $feeTypes = FeeType::where('is_active', true)
            ->whereIn('period_type', ['yearly', 'once'])
            ->orderBy('name')
            ->get();

        return view('student-bills.generate-annual', compact(
            'academicYears',
            'feeTypes'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'fee_type_id' => 'required|exists:fee_types,id',
        ]);

        $feeType = FeeType::findOrFail($request->fee_type_id);

        $students = Student::where('is_active', true)->get();

        $created = 0;

        foreach ($students as $student) {
            $bill = StudentBill::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'fee_type_id' => $feeType->id,
                    'academic_year_id' => $request->academic_year_id,
                    'period_month_id' => null,
                ],
                [
                    'semester_id' => null,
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

        return redirect()
            ->route('student-bills.generate.annual')
            ->with('success', "Tagihan tahunan berhasil dibuat. Data baru: {$created}");
    }
}
