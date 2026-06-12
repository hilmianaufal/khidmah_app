<?php

namespace App\Http\Controllers;

use App\Exports\PaymentsReportExport;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;


class ReportController extends Controller
{
    public function payments(Request $request)
    {
        $type = $request->get('type', 'daily');
        $date = Carbon::parse($request->get('date', now()->toDateString()));

        $query = Payment::with(['student', 'feeType', 'user']);

        if ($type === 'daily') {
            $query->whereDate('payment_date', $date);
            $title = 'Laporan Harian';
        } elseif ($type === 'weekly') {
            $query->whereBetween('payment_date', [
                $date->copy()->startOfWeek(),
                $date->copy()->endOfWeek(),
            ]);
            $title = 'Laporan Pekanan';
        } elseif ($type === 'monthly') {
            $query->whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year);
            $title = 'Laporan Bulanan';
        } else {
            $query->whereYear('payment_date', $date->year);
            $title = 'Laporan Tahunan';
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        $totalPaid = (clone $query)->sum('paid_amount');
        $totalBill = (clone $query)->sum('bill_amount');
        $totalRemaining = (clone $query)->sum('remaining_amount');

        return view('reports.payments', compact(
            'payments',
            'type',
            'date',
            'title',
            'totalPaid',
            'totalBill',
            'totalRemaining'
        ));
    }

    public function paymentsPdf(Request $request)
{
    $type = $request->get('type', 'daily');
    $date = \Carbon\Carbon::parse($request->get('date', now()->toDateString()));

    $query = Payment::with(['student', 'feeType', 'user']);

    if ($type === 'daily') {
        $query->whereDate('payment_date', $date);
        $title = 'Laporan Harian';
        $period = $date->format('d/m/Y');
    } elseif ($type === 'weekly') {
        $query->whereBetween('payment_date', [
            $date->copy()->startOfWeek(),
            $date->copy()->endOfWeek(),
        ]);
        $title = 'Laporan Pekanan';
        $period = $date->copy()->startOfWeek()->format('d/m/Y') . ' - ' . $date->copy()->endOfWeek()->format('d/m/Y');
    } elseif ($type === 'monthly') {
        $query->whereMonth('payment_date', $date->month)
            ->whereYear('payment_date', $date->year);
        $title = 'Laporan Bulanan';
        $period = $date->translatedFormat('F Y');
    } else {
        $query->whereYear('payment_date', $date->year);
        $title = 'Laporan Tahunan';
        $period = $date->format('Y');
    }

    $payments = $query->latest()->get();

    $totalPaid = $payments->sum('paid_amount');
    $totalBill = $payments->sum('bill_amount');
    $totalRemaining = $payments->sum('remaining_amount');

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.payments-pdf', compact(
        'payments',
        'title',
        'period',
        'totalPaid',
        'totalBill',
        'totalRemaining'
    ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-pembayaran-' . now()->format('YmdHis') . '.pdf');
    }


        public function paymentsExcel(Request $request)
    {
        $type = $request->get('type', 'daily');
        $date = $request->get('date', now()->toDateString());

        return Excel::download(
            new PaymentsReportExport($type, $date),
            'laporan-pembayaran-' . now()->format('YmdHis') . '.xlsx'
        );
    }
}
