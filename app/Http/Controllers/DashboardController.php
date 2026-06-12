<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalStudents' => Student::count(),

            'todayPayments' => Payment::whereDate('payment_date', today())->count(),

            'monthlyIncome' => Payment::whereMonth('payment_date', now()->month)
                ->whereYear('payment_date', now()->year)
                ->sum('paid_amount'),

            'totalArrears' => Payment::whereIn('status', ['unpaid', 'installment'])
                ->where('remaining_amount', '>', 0)
                ->count(),

            'recentPayments' => Payment::with(['student', 'feeType'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('bendahara.dashboard', $data);
    }
}
