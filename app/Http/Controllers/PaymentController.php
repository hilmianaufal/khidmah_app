<?php

namespace App\Http\Controllers;

use App\Models\FeeType;
use App\Models\Payment;
use App\Models\PaymentItem;
use App\Models\PeriodMonth;
use App\Models\Student;
use App\Models\StudentBill;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['student', 'feeType', 'user'])
            ->latest()
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $students = Student::where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedStudent = null;
        $studentBills = collect();

        if ($request->filled('student_id')) {
            $selectedStudent = Student::find($request->student_id);

            $studentBills = StudentBill::with(['feeType', 'periodMonth', 'academicYear', 'semester'])
                ->where('student_id', $request->student_id)
                ->whereIn('status', ['unpaid', 'installment'])
                ->where('remaining_amount', '>', 0)
                ->orderBy('period_month_id')
                ->get();
        }

        return view('payments.create', compact(
            'students',
            'selectedStudent',
            'studentBills'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'student_bill_ids' => 'required|array|min:1',
            'student_bill_ids.*' => 'exists:student_bills,id',
            'payment_method' => 'required|in:cash,transfer',
            'payment_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $bills = StudentBill::with(['feeType', 'periodMonth'])
            ->where('student_id', $request->student_id)
            ->whereIn('id', $request->student_bill_ids)
            ->whereIn('status', ['unpaid', 'installment'])
            ->where('remaining_amount', '>', 0)
            ->get();

        if ($bills->isEmpty()) {
            return back()->withErrors([
                'student_bill_ids' => 'Tidak ada tagihan yang dipilih.',
            ])->withInput();
        }

        $total = $bills->sum('remaining_amount');

        $firstBill = $bills->first();

        $payment = Payment::create([
            'transaction_number' => $this->generateTransactionNumber(),
            'student_id' => $request->student_id,
            'fee_type_id' => $firstBill->fee_type_id,
            'user_id' => auth()->id(),

            'period_month' => null,
            'period_start_month' => null,
            'period_end_month' => null,
            'period_count' => $bills->count(),
            'period_year' => $firstBill->periodMonth->year ?? date('Y'),

            'bill_amount' => $total,
            'paid_amount' => $total,
            'remaining_amount' => 0,
            'payment_method' => $request->payment_method,
            'status' => 'paid',
            'payment_date' => $request->payment_date,
            'note' => $request->note,
        ]);

        foreach ($bills as $bill) {
            PaymentItem::create([
                'payment_id' => $payment->id,
                'student_bill_id' => $bill->id,
                'amount' => $bill->remaining_amount,
            ]);

            $bill->update([
                'paid_amount' => $bill->amount,
                'remaining_amount' => 0,
                'status' => 'paid',
            ]);

            $payment->studentBills()->syncWithoutDetaching([$bill->id]);
        }

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'Pembayaran multi tagihan berhasil disimpan.');
    }
    public function show(Payment $payment)
    {
        $payment->load([
            'student',
            'feeType',
            'user',
            'items.studentBill.feeType',
            'items.studentBill.periodMonth',
            'items.studentBill.academicYear',
            'items.studentBill.semester',
        ]);

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $students = Student::where('is_active', true)->orderBy('name')->get();
        $feeTypes = FeeType::where('is_active', true)->orderBy('name')->get();

        return view('payments.edit', compact('payment', 'students', 'feeTypes'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_type_id' => 'required|exists:fee_types,id',
            'period_start_month' => 'nullable|integer|min:1|max:12',
            'period_end_month' => 'nullable|integer|min:1|max:12',
            'period_year' => 'nullable|string|max:10',
            'bill_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer',
            'payment_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $this->resetLinkedMonthlyBills($payment);

        $periodCount = $this->calculatePeriodCount(
            $request->period_start_month,
            $request->period_end_month
        );

        $billAmount = (float) $request->bill_amount;
        $paidAmount = (float) $request->paid_amount;
        $remainingAmount = max($billAmount - $paidAmount, 0);

        $status = $this->calculateStatus($billAmount, $paidAmount);

        $payment->update([
            'student_id' => $request->student_id,
            'fee_type_id' => $request->fee_type_id,

            'period_month' => null,
            'period_start_month' => $request->period_start_month,
            'period_end_month' => $request->period_end_month,
            'period_count' => $periodCount,
            'period_year' => $request->period_year,

            'bill_amount' => $billAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'payment_method' => $request->payment_method,
            'status' => $status,
            'payment_date' => $request->payment_date,
            'note' => $request->note,
        ]);

        $this->syncMonthlyBills($payment);

        return redirect()
            ->route('payments.index')
            ->with('success', 'Pembayaran berhasil diperbarui.');
    }

        public function destroy(Payment $payment)
        {
            $this->resetLinkedMonthlyBills($payment);

            $payment->delete();

            return redirect()
                ->route('payments.index')
                ->with('success', 'Pembayaran berhasil dihapus dan tagihan dikembalikan menjadi belum bayar.');
        }
    public function receiptPdf(Payment $payment)
    {
        $payment->load([
            'student',
            'feeType',
            'user',
            'items.studentBill.feeType',
            'items.studentBill.periodMonth',
            'items.studentBill.academicYear',
            'items.studentBill.semester',
        ]);

        $pdf = Pdf::loadView('payments.receipt-pdf', compact('payment'))
            ->setPaper('a5', 'portrait');

        return $pdf->download('kwitansi-' . $payment->transaction_number . '.pdf');
    }

    public function sendReceiptWhatsapp(Payment $payment)
    {
        $payment->load([
            'student',
            'feeType',
            'user',
            'items.studentBill.feeType',
            'items.studentBill.periodMonth',
            'items.studentBill.academicYear',
            'items.studentBill.semester',
        ]);

        $phone = $payment->student->guardian_phone;

        if (! $phone) {
            return back()->with('error', 'Nomor WhatsApp wali belum diisi.');
        }

        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $message = "Assalamu'alaikum Wr. Wb.\n\n";
        $message .= "Yth. Wali Santri dari *{$payment->student->name}*\n\n";
        $message .= "Pembayaran telah kami terima:\n";
        $message .= "No. Transaksi: {$payment->transaction_number}\n";
        $message .= "Tanggal: " . $payment->payment_date->format('d/m/Y') . "\n";
        $message .= "Metode: " . ($payment->payment_method === 'cash' ? 'Tunai' : 'Transfer') . "\n\n";

        $message .= "*Rincian Pembayaran:*\n";

        if ($payment->items->count()) {
            foreach ($payment->items as $index => $item) {
                $bill = $item->studentBill;

                $message .= ($index + 1) . ". ";
                $message .= ($bill->feeType->name ?? '-') . " - ";
                $message .= ($bill->periodMonth->name ?? 'Tagihan Tahunan');
                $message .= " : Rp " . number_format($item->amount, 0, ',', '.') . "\n";
            }
        } else {
            $message .= "1. " . ($payment->feeType->name ?? '-') . " : Rp " . number_format($payment->paid_amount, 0, ',', '.') . "\n";
        }

        $message .= "\nTotal Dibayar: *Rp " . number_format($payment->paid_amount, 0, ',', '.') . "*\n";
        $message .= "Status: {$payment->status_label}\n";

        if ($payment->remaining_amount > 0) {
            $message .= "Sisa Tagihan: Rp " . number_format($payment->remaining_amount, 0, ',', '.') . "\n";
        }

        $message .= "\nTerima kasih.\n";
        $message .= "Bendahara MQ Nurul Hakim\n";
        $message .= "KHIDMAH";

        $url = 'https://wa.me/' . $phone . '?text=' . urlencode($message);

        return redirect()->away($url);
    }

    private function calculatePeriodCount($startMonth, $endMonth): int
    {
        if (! $startMonth || ! $endMonth) {
            return 1;
        }

        if ((int) $endMonth < (int) $startMonth) {
            return 1;
        }

        return ((int) $endMonth - (int) $startMonth) + 1;
    }

    private function calculateStatus(float $billAmount, float $paidAmount): string
    {
        if ($paidAmount >= $billAmount) {
            return 'paid';
        }

        if ($paidAmount > 0 && $paidAmount < $billAmount) {
            return 'installment';
        }

        return 'unpaid';
    }

    private function syncMonthlyBills(Payment $payment): void
    {
        if (! $payment->period_start_month || ! $payment->period_end_month || ! $payment->period_year) {
            return;
        }

        if ($payment->paid_amount < $payment->bill_amount) {
            return;
        }

        $periodMonthIds = PeriodMonth::whereBetween('month', [
                $payment->period_start_month,
                $payment->period_end_month,
            ])
            ->where('year', $payment->period_year)
            ->pluck('id');

        if ($periodMonthIds->isEmpty()) {
            return;
        }

        $bills = StudentBill::where('student_id', $payment->student_id)
            ->where('fee_type_id', $payment->fee_type_id)
            ->whereIn('period_month_id', $periodMonthIds)
            ->whereIn('status', ['unpaid', 'installment'])
            ->get();

        foreach ($bills as $bill) {
            $bill->update([
                'paid_amount' => $bill->amount,
                'remaining_amount' => 0,
                'status' => 'paid',
            ]);

            $payment->studentBills()->syncWithoutDetaching([$bill->id]);
        }
    }

        private function resetLinkedMonthlyBills(Payment $payment): void
        {
            $payment->loadMissing([
                'items.studentBill',
                'studentBills',
            ]);

            foreach ($payment->items as $item) {
                if ($item->studentBill) {
                    $item->studentBill->update([
                        'paid_amount' => 0,
                        'remaining_amount' => $item->studentBill->amount,
                        'status' => 'unpaid',
                    ]);
                }
            }

            foreach ($payment->studentBills as $bill) {
                $bill->update([
                    'paid_amount' => 0,
                    'remaining_amount' => $bill->amount,
                    'status' => 'unpaid',
                ]);
            }

            $payment->studentBills()->detach();
            $payment->items()->delete();
        }

    private function formatPaymentPeriod(Payment $payment): string
    {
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

        if ($payment->period_start_month && $payment->period_end_month) {
            $start = $months[(int) $payment->period_start_month] ?? $payment->period_start_month;
            $end = $months[(int) $payment->period_end_month] ?? $payment->period_end_month;

            if ($payment->period_start_month == $payment->period_end_month) {
                return $start . ' ' . $payment->period_year;
            }

            return $start . ' - ' . $end . ' ' . $payment->period_year;
        }

        return trim(($payment->period_month ?? '-') . ' ' . ($payment->period_year ?? ''));
    }

    private function generateTransactionNumber(): string
    {
        $date = Carbon::now()->format('Ymd');

        $lastPayment = Payment::whereDate('created_at', Carbon::today())
            ->latest('id')
            ->first();

        $sequence = $lastPayment ? ((int) substr($lastPayment->transaction_number, -4)) + 1 : 1;

        return 'KHD-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
