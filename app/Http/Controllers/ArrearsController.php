<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\PeriodMonth;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentBill;
use Illuminate\Http\Request;

class ArrearsController extends Controller
{
    public function index(Request $request)
    {
        $query = StudentBill::with([
                'student',
                'feeType',
                'academicYear',
                'semester',
                'periodMonth',
            ])
            ->whereIn('status', ['unpaid', 'installment'])
            ->where('remaining_amount', '>', 0);

        if ($request->filled('class_name')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_name', $request->class_name);
            });
        }

        if ($request->filled('level')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('level', $request->level);
            });
        }

        $arrears = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $classes = Student::whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $levels = Student::whereNotNull('level')
            ->where('level', '!=', '')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        return view('arrears.index', compact('arrears', 'classes', 'levels'));
    }

    public function create()
    {
        $students = Student::where('is_active', true)
            ->orderBy('name')
            ->get();

        $feeTypes = FeeType::where('is_active', true)
            ->orderBy('name')
            ->get();

        $academicYears = AcademicYear::orderByDesc('id')->get();

        $semesters = Semester::with('academicYear')
            ->orderBy('name')
            ->get();

        $periodMonths = PeriodMonth::with('semester')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('arrears.create', compact(
            'students',
            'feeTypes',
            'academicYears',
            'semesters',
            'periodMonths'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_type_id' => 'required|exists:fee_types,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'period_month_id' => 'nullable|exists:period_months,id',
            'amount' => 'required|numeric|min:1',
            'paid_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
        ]);

        $amount = (float) $request->amount;
        $paidAmount = (float) ($request->paid_amount ?? 0);
        $remainingAmount = max($amount - $paidAmount, 0);

        $status = 'unpaid';

        if ($paidAmount >= $amount) {
            $status = 'paid';
        } elseif ($paidAmount > 0) {
            $status = 'installment';
        }

        StudentBill::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'fee_type_id' => $request->fee_type_id,
                'academic_year_id' => $request->academic_year_id,
                'period_month_id' => $request->period_month_id,
            ],
            [
                'semester_id' => $request->semester_id,
                'amount' => $amount,
                'paid_amount' => $paidAmount,
                'remaining_amount' => $remainingAmount,
                'status' => $status,
                'due_date' => $request->due_date,
            ]
        );

        return redirect()
            ->route('arrears.index')
            ->with('success', 'Tunggakan manual berhasil disimpan.');
    }

    public function edit(StudentBill $studentBill)
    {
        $students = Student::where('is_active', true)->orderBy('name')->get();
        $feeTypes = FeeType::where('is_active', true)->orderBy('name')->get();
        $academicYears = AcademicYear::orderByDesc('id')->get();

        $semesters = Semester::with('academicYear')
            ->orderBy('name')
            ->get();

        $periodMonths = PeriodMonth::with('semester')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('arrears.edit', compact(
            'studentBill',
            'students',
            'feeTypes',
            'academicYears',
            'semesters',
            'periodMonths'
        ));
    }

    public function update(Request $request, StudentBill $studentBill)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_type_id' => 'required|exists:fee_types,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'period_month_id' => 'nullable|exists:period_months,id',
            'amount' => 'required|numeric|min:1',
            'paid_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
        ]);

        $amount = (float) $request->amount;
        $paidAmount = (float) ($request->paid_amount ?? 0);
        $remainingAmount = max($amount - $paidAmount, 0);

        $status = 'unpaid';

        if ($paidAmount >= $amount) {
            $status = 'paid';
        } elseif ($paidAmount > 0) {
            $status = 'installment';
        }

        $studentBill->update([
            'student_id' => $request->student_id,
            'fee_type_id' => $request->fee_type_id,
            'academic_year_id' => $request->academic_year_id,
            'semester_id' => $request->semester_id,
            'period_month_id' => $request->period_month_id,
            'amount' => $amount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'status' => $status,
            'due_date' => $request->due_date,
        ]);

        return redirect()
            ->route('arrears.index')
            ->with('success', 'Tunggakan berhasil diperbarui.');
    }
}
