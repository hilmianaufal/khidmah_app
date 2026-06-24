<?php

namespace App\Http\Controllers;

use App\Exports\StudentTemplateExport;
use App\Imports\StudentsImport;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->get();

        $levels = Student::whereNotNull('level')
            ->where('level', '!=', '')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        $classes = Student::whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $generations = Student::whereNotNull('generation_code')
            ->where('generation_code', '!=', '')
            ->distinct()
            ->orderBy('generation_code')
            ->pluck('generation_code');

        return view('students.index', compact(
            'students',
            'levels',
            'classes',
            'generations'
        ));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'generation_code' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'class_name' => 'nullable|string|max:100',
            'level' => 'nullable|string|max:100',
            'dormitory' => 'nullable|string|max:100',
            'guardian_phone' => 'nullable|string|max:30',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Data santri berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'generation_code' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'class_name' => 'nullable|string|max:100',
            'level' => 'nullable|string|max:100',
            'dormitory' => 'nullable|string|max:100',
            'guardian_phone' => 'nullable|string|max:30',
            'is_active' => 'nullable|boolean',
        ]);

        $student->update([
            'generation_code' => $request->generation_code,
            'name' => $request->name,
            'class_name' => $request->class_name,
            'level' => $request->level,
            'dormitory' => $request->dormitory,
            'guardian_phone' => $request->guardian_phone,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('students.index')->with('success', 'Data santri berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data santri berhasil dihapus.');
    }


    public function importForm()
    {
        return view('students.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new StudentsImport, $request->file('file'));

        return redirect()
            ->route('students.index')
            ->with('success', 'Data santri berhasil diimport dari Excel.');
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new StudentTemplateExport,
            'template-import-santri.xlsx'
        );
    }
}
