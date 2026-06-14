<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\PeriodMonth;
use App\Models\Semester;
use Illuminate\Http\Request;

class PeriodMonthController extends Controller
{
    public function index()
    {
        $periodMonths = PeriodMonth::with(['academicYear', 'semester'])
            ->orderByDesc('year')
            ->orderBy('month')
            ->paginate(12);

        return view('period-months.index', compact('periodMonths'));
    }

    public function create()
    {
        $academicYears = AcademicYear::latest()->get();
        $semesters = Semester::with('academicYear')->latest()->get();

        return view('period-months.create', compact('academicYears', 'semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester_id' => 'required|exists:semesters,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
            'is_active' => 'nullable|boolean',
        ]);

        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        PeriodMonth::updateOrCreate(
            [
                'academic_year_id' => $request->academic_year_id,
                'semester_id' => $request->semester_id,
                'month' => $request->month,
                'year' => $request->year,
            ],
            [
                'name' => $months[(int) $request->month] . ' ' . $request->year,
                'is_active' => $request->boolean('is_active', true),
            ]
        );

        return redirect()
            ->route('period-months.index')
            ->with('success', 'Periode bulan berhasil disimpan.');
    }

    public function edit(PeriodMonth $periodMonth)
    {
        $academicYears = AcademicYear::latest()->get();
        $semesters = Semester::with('academicYear')->latest()->get();

        return view('period-months.edit', compact('periodMonth', 'academicYears', 'semesters'));
    }

    public function update(Request $request, PeriodMonth $periodMonth)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester_id' => 'required|exists:semesters,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
            'is_active' => 'nullable|boolean',
        ]);

        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $periodMonth->update([
            'academic_year_id' => $request->academic_year_id,
            'semester_id' => $request->semester_id,
            'month' => $request->month,
            'year' => $request->year,
            'name' => $months[(int) $request->month] . ' ' . $request->year,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('period-months.index')
            ->with('success', 'Periode bulan berhasil diperbarui.');
    }

    public function destroy(PeriodMonth $periodMonth)
    {
        $periodMonth->delete();

        return redirect()
            ->route('period-months.index')
            ->with('success', 'Periode bulan berhasil dihapus.');
    }
}
