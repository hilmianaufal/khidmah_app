<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\StudentBill;
use Illuminate\Http\Request;

class MonthlyArrearController extends Controller
{
    public function index(Request $request)
    {
        $academicYears = AcademicYear::latest()->get();

        $feeTypes = FeeType::where('period_type', 'monthly')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $academicYearId = $request->academic_year_id;
        $feeTypeId = $request->fee_type_id;

        $query = StudentBill::with(['student', 'feeType', 'periodMonth', 'academicYear'])
            ->where('status', 'unpaid')
            ->where('remaining_amount', '>', 0);

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        if ($feeTypeId) {
            $query->where('fee_type_id', $feeTypeId);
        }

        $bills = $query->get()
            ->groupBy(function ($bill) {
                return $bill->student_id . '-' . $bill->fee_type_id;
            });

        $arrears = $bills->map(function ($items) {
            $first = $items->first();

            return [
                'student' => $first->student,
                'feeType' => $first->feeType,
                'months' => $items->pluck('periodMonth.name')->filter()->values(),
                'total' => $items->sum('remaining_amount'),
                'count' => $items->count(),
            ];
        });

        return view('monthly-arrears.index', compact(
            'arrears',
            'academicYears',
            'feeTypes',
            'academicYearId',
            'feeTypeId'
        ));
    }

    public function show($studentId, $feeTypeId)
{
    $bills = \App\Models\StudentBill::with([
            'student',
            'feeType',
            'academicYear',
            'semester',
            'periodMonth',
        ])
        ->where('student_id', $studentId)
        ->where('fee_type_id', $feeTypeId)
        ->whereIn('status', ['unpaid', 'installment'])
        ->where('remaining_amount', '>', 0)
        ->orderBy('period_month_id')
        ->get();

    abort_if($bills->isEmpty(), 404);

    $student = $bills->first()->student;
    $feeType = $bills->first()->feeType;
    $academicYear = $bills->first()->academicYear;

    $totalBill = $bills->sum('amount');
    $totalPaid = $bills->sum('paid_amount');
    $totalRemaining = $bills->sum('remaining_amount');

    return view('monthly-arrears.show', compact(
        'bills',
        'student',
        'feeType',
        'academicYear',
        'totalBill',
        'totalPaid',
        'totalRemaining'
    ));
}
}
