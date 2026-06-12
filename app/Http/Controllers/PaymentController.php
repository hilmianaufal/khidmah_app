<?php

namespace App\Http\Controllers;

use App\Models\FeeType;
use App\Models\Payment;
use App\Models\Student;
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

    public function create()
    {
        $students = Student::where('is_active', true)
            ->orderBy('name')
            ->get();

        $feeTypes = FeeType::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('payments.create', compact('students', 'feeTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_type_id' => 'required|exists:fee_types,id',
            'period_month' => 'nullable|string|max:20',
            'period_year' => 'nullable|string|max:10',
            'bill_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer',
            'payment_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $billAmount = (float) $request->bill_amount;
        $paidAmount = (float) $request->paid_amount;
        $remainingAmount = max($billAmount - $paidAmount, 0);

        $status = 'unpaid';

        if ($paidAmount >= $billAmount) {
            $status = 'paid';
        } elseif ($paidAmount > 0 && $paidAmount < $billAmount) {
            $status = 'installment';
        }

        Payment::create([
            'transaction_number' => $this->generateTransactionNumber(),
            'student_id' => $request->student_id,
            'fee_type_id' => $request->fee_type_id,
            'user_id' => auth()->id(),
            'period_month' => $request->period_month,
            'period_year' => $request->period_year,
            'bill_amount' => $billAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'payment_method' => $request->payment_method,
            'status' => $status,
            'payment_date' => $request->payment_date,
            'note' => $request->note,
        ]);

        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil disimpan.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['student', 'feeType', 'user']);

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
            'period_month' => 'nullable|string|max:20',
            'period_year' => 'nullable|string|max:10',
            'bill_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer',
            'payment_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $billAmount = (float) $request->bill_amount;
        $paidAmount = (float) $request->paid_amount;
        $remainingAmount = max($billAmount - $paidAmount, 0);

        $status = 'unpaid';

        if ($paidAmount >= $billAmount) {
            $status = 'paid';
        } elseif ($paidAmount > 0 && $paidAmount < $billAmount) {
            $status = 'installment';
        }

        $payment->update([
            'student_id' => $request->student_id,
            'fee_type_id' => $request->fee_type_id,
            'period_month' => $request->period_month,
            'period_year' => $request->period_year,
            'bill_amount' => $billAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'payment_method' => $request->payment_method,
            'status' => $status,
            'payment_date' => $request->payment_date,
            'note' => $request->note,
        ]);

        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Pembayaran berhasil dihapus.');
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

    public function receiptPdf(Payment $payment)
    {
        $payment->load(['student', 'feeType', 'user']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('payments.receipt-pdf', compact('payment'))
            ->setPaper('a5', 'portrait');

        return $pdf->download('kwitansi-' . $payment->transaction_number . '.pdf');
    }
    public function sendReceiptWhatsapp(Payment $payment)
{
    $payment->load(['student', 'feeType', 'user']);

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
    $message .= "Jenis Tagihan: {$payment->feeType->name}\n";
    $message .= "Periode: {$payment->period_month} {$payment->period_year}\n";
    $message .= "Nominal Dibayar: Rp " . number_format($payment->paid_amount, 0, ',', '.') . "\n";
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
}
