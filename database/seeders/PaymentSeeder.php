<?php

namespace Database\Seeders;

use App\Models\FeeType;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::all();
        $fees = FeeType::all();
        $user = User::first();

        foreach ($students as $student) {

            foreach ($fees as $fee) {

                $bill = $fee->amount;

                $status = fake()->randomElement([
                    'paid',
                    'paid',
                    'paid',
                    'installment',
                    'unpaid'
                ]);

                if ($status === 'paid') {
                    $paid = $bill;
                } elseif ($status === 'installment') {
                    $paid = rand($bill * 0.3, $bill * 0.8);
                } else {
                    $paid = 0;
                }

            Payment::create([
                'transaction_number' => 'KHD-' . now()->format('Ymd') . '-' . str_pad(Payment::count() + 1, 5, '0', STR_PAD_LEFT),
                'student_id' => $student->id,
                'fee_type_id' => $fee->id,
                'user_id' => $user?->id,
                'period_month' => now()->translatedFormat('F'),
                'period_year' => now()->year,
                'bill_amount' => $bill,
                'paid_amount' => $paid,
                'remaining_amount' => $bill - $paid,
                'payment_method' => fake()->randomElement(['cash', 'transfer']),
                'status' => $status,
                'payment_date' => now()->subDays(rand(0, 30)),
                'note' => null,
            ]);
            }
        }
    }
}
