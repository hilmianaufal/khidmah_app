<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class ArrearsController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['student', 'feeType'])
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

        $arrears = $query->latest()->paginate(10)->withQueryString();

        $classes = \App\Models\Student::whereNotNull('class_name')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $levels = \App\Models\Student::whereNotNull('level')
            ->distinct()
            ->orderBy('level')
            ->pluck('level');

        return view('arrears.index', compact('arrears', 'classes', 'levels'));
    }
}
