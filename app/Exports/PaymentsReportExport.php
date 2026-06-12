<?php

namespace App\Exports;

use App\Models\Payment;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PaymentsReportExport implements FromCollection, WithHeadings
{
    public function __construct(
        public string $type = 'daily',
        public string $date = ''
    ) {}

    public function collection()
    {
        $date = Carbon::parse($this->date ?: now()->toDateString());

        $query = Payment::with(['student', 'feeType', 'user']);

        if ($this->type === 'daily') {
            $query->whereDate('payment_date', $date);
        } elseif ($this->type === 'weekly') {
            $query->whereBetween('payment_date', [
                $date->copy()->startOfWeek(),
                $date->copy()->endOfWeek(),
            ]);
        } elseif ($this->type === 'monthly') {
            $query->whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year);
        } else {
            $query->whereYear('payment_date', $date->year);
        }

        return $query->latest()->get()->map(function ($payment) {
            return [
                'No Transaksi' => $payment->transaction_number,
                'Tanggal' => $payment->payment_date->format('d/m/Y'),
                'Nama Santri' => $payment->student->name ?? '-',
                'Kelas' => $payment->student->class_name ?? '-',
                'Jenjang' => $payment->student->level ?? '-',
                'Jenis Tagihan' => $payment->feeType->name ?? '-',
                'Tagihan' => $payment->bill_amount,
                'Dibayar' => $payment->paid_amount,
                'Sisa' => $payment->remaining_amount,
                'Status' => $payment->status_label,
                'Metode' => $payment->payment_method === 'cash' ? 'Tunai' : 'Transfer',
                'Bendahara' => $payment->user->name ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No Transaksi',
            'Tanggal',
            'Nama Santri',
            'Kelas',
            'Jenjang',
            'Jenis Tagihan',
            'Tagihan',
            'Dibayar',
            'Sisa',
            'Status',
            'Metode',
            'Bendahara',
        ];
    }
}
