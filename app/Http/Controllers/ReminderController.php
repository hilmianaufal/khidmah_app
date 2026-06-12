<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\ReminderLog;
use App\Models\ReminderSetting;

class ReminderController extends Controller
{
    public function index()
    {
        $arrears = Payment::with(['student', 'feeType'])
            ->whereIn('status', ['unpaid', 'installment'])
            ->where('remaining_amount', '>', 0)
            ->latest()
            ->paginate(10);

        return view('reminders.index', compact('arrears'));
    }

    public function send(Payment $payment)
    {
        $payment->load(['student', 'feeType']);

        if (! $payment->student->guardian_phone) {
            ReminderLog::create([
                'payment_id' => $payment->id,
                'student_id' => $payment->student_id,
                'fee_type_id' => $payment->fee_type_id,
                'user_id' => auth()->id(),
                'guardian_phone' => null,
                'message' => null,
                'status' => 'failed',
                'note' => 'Nomor WhatsApp wali belum diisi.',
                'sent_at' => now(),
            ]);

            return back()->with('error', 'Nomor WhatsApp wali belum diisi.');
        }

        $phone = preg_replace('/[^0-9]/', '', $payment->student->guardian_phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $setting = ReminderSetting::where('is_active', true)
            ->where(function ($query) use ($payment) {
                $query->where('fee_type_id', $payment->fee_type_id)
                    ->orWhereNull('fee_type_id');
            })
            ->latest()
            ->first();

        $template = $setting?->message_template ?? $this->defaultTemplate();

        $message = str_replace(
            [
                '{nama_santri}',
                '{jenis_tagihan}',
                '{periode}',
                '{total_tagihan}',
                '{sudah_dibayar}',
                '{sisa_tunggakan}',
            ],
            [
                $payment->student->name,
                $payment->feeType->name,
                trim(($payment->period_month ?? '-') . ' ' . ($payment->period_year ?? '')),
                number_format($payment->bill_amount, 0, ',', '.'),
                number_format($payment->paid_amount, 0, ',', '.'),
                number_format($payment->remaining_amount, 0, ',', '.'),
            ],
            $template
        );
            ReminderLog::create([
                'payment_id' => $payment->id,
                'student_id' => $payment->student_id,
                'fee_type_id' => $payment->fee_type_id,
                'user_id' => auth()->id(),
                'guardian_phone' => $phone,
                'message' => $message,
                'status' => 'success',
                'note' => 'Reminder dibuka melalui WhatsApp.',
                'sent_at' => now(),
            ]);
        $url = 'https://wa.me/' . $phone . '?text=' . urlencode($message);

        return redirect()->away($url);
    }

    private function defaultTemplate(): string
    {
        return "Assalamu'alaikum Wr. Wb.\n\n"
            . "Yth. Wali Santri dari {nama_santri}\n\n"
            . "Kami informasikan bahwa masih terdapat tunggakan pembayaran {jenis_tagihan} periode {periode}.\n\n"
            . "Total tagihan: Rp {total_tagihan}\n"
            . "Sudah dibayar: Rp {sudah_dibayar}\n"
            . "Sisa tunggakan: Rp {sisa_tunggakan}\n\n"
            . "Mohon segera melakukan pembayaran kepada bendahara pesantren.\n\n"
            . "Terima kasih.\n"
            . "Bendahara MQ Nurul Hakim\n"
            . "KHIDMAH";
    }

    public function logs()
    {
        $logs = \App\Models\ReminderLog::with(['student', 'feeType', 'user'])
            ->latest()
            ->paginate(15);

        return view('reminders.logs', compact('logs'));
    }
}
