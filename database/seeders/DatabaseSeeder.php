<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\FeeType;
use App\Models\Payment;
use App\Models\PaymentItem;
use App\Models\PeriodMonth;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentBill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        PaymentItem::query()->delete();
        Payment::query()->delete();
        StudentBill::query()->delete();
        PeriodMonth::query()->delete();
        Semester::query()->delete();
        AcademicYear::query()->delete();
        FeeType::query()->delete();
        Student::query()->delete();
        User::query()->delete();

        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@khidmah.my.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $bendahara = User::create([
            'name' => 'Bendahara',
            'email' => 'bendahara@khidmah.my.id',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
        ]);

        User::create([
            'name' => 'Pimpinan',
            'email' => 'pimpinan@khidmah.my.id',
            'password' => Hash::make('password'),
            'role' => 'pimpinan',
        ]);

        $tp = AcademicYear::create([
            'name' => '2025/2026',
            'is_active' => true,
        ]);

        $semester1 = Semester::create([
            'academic_year_id' => $tp->id,
            'name' => 'Semester 1',
            'is_active' => true,
        ]);

        $semester2 = Semester::create([
            'academic_year_id' => $tp->id,
            'name' => 'Semester 2',
            'is_active' => true,
        ]);

        $bulanSemester1 = [
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $bulanSemester2 = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
        ];

        $periods = [];

        foreach ($bulanSemester1 as $nomor => $nama) {
            $periods[$nomor] = PeriodMonth::create([
                'academic_year_id' => $tp->id,
                'semester_id' => $semester1->id,
                'month' => $nomor,
                'year' => 2026,
                'name' => $nama . ' 2026',
                'is_active' => true,
            ]);
        }

        foreach ($bulanSemester2 as $nomor => $nama) {
            $periods[$nomor] = PeriodMonth::create([
                'academic_year_id' => $tp->id,
                'semester_id' => $semester2->id,
                'month' => $nomor,
                'year' => 2027,
                'name' => $nama . ' 2027',
                'is_active' => true,
            ]);
        }

        $makan = FeeType::create([
            'name' => 'Iuran Makan',
            'period_type' => 'monthly',
            'amount' => 360000,
            'level' => 'Semua',
            'is_active' => true,
        ]);

        $kepondokan = FeeType::create([
            'name' => 'Iuran Kepondokan',
            'period_type' => 'monthly',
            'amount' => 200000,
            'level' => 'Semua',
            'is_active' => true,
        ]);

        $pembangunan = FeeType::create([
            'name' => 'Pembangunan',
            'period_type' => 'yearly',
            'amount' => 500000,
            'level' => 'Semua',
            'is_active' => true,
        ]);

        $studentsData = [
            ['A001', 'Abdullah', '7A', 'MTs', 'Asrama Umar', '081234567001'],
            ['A002', 'Ahmad', '7A', 'MTs', 'Asrama Umar', '081234567002'],
            ['A003', 'Bilal', '8A', 'MTs', 'Asrama Ali', '081234567003'],
            ['A004', 'Zaid', '10 IPA', 'MA', 'Asrama Abu Bakar', '081234567004'],
            ['A005', 'Umar', '11 IPA', 'MA', 'Asrama Abu Bakar', '081234567005'],
            ['A006', 'Hamzah', '7B', 'MTs', 'Asrama Utsman', '081234567006'],
            ['A007', 'Yusuf', '8B', 'MTs', 'Asrama Ali', '081234567007'],
            ['A008', 'Musa', '10 IPS', 'MA', 'Asrama Umar', '081234567008'],
            ['A009', 'Ibrahim', '11 IPS', 'MA', 'Asrama Utsman', '081234567009'],
            ['A010', 'Hasan', '12 IPA', 'MA', 'Asrama Abu Bakar', '081234567010'],
        ];

        $students = collect();

        foreach ($studentsData as [$code, $name, $class, $level, $dorm, $phone]) {
            $students->push(Student::create([
                'generation_code' => $code,
                'name' => $name,
                'class_name' => $class,
                'level' => $level,
                'dormitory' => $dorm,
                'guardian_phone' => $phone,
                'is_active' => true,
            ]));
        }

        foreach ($students as $index => $student) {
            foreach ([6, 7, 8] as $month) {
                StudentBill::create([
                    'student_id' => $student->id,
                    'fee_type_id' => $makan->id,
                    'academic_year_id' => $tp->id,
                    'semester_id' => $semester1->id,
                    'period_month_id' => $periods[$month]->id,
                    'amount' => $makan->amount,
                    'paid_amount' => 0,
                    'remaining_amount' => $makan->amount,
                    'status' => 'unpaid',
                    'due_date' => now(),
                ]);
            }

            StudentBill::create([
                'student_id' => $student->id,
                'fee_type_id' => $kepondokan->id,
                'academic_year_id' => $tp->id,
                'semester_id' => $semester1->id,
                'period_month_id' => $periods[6]->id,
                'amount' => $kepondokan->amount,
                'paid_amount' => 0,
                'remaining_amount' => $kepondokan->amount,
                'status' => 'unpaid',
                'due_date' => now(),
            ]);

            StudentBill::create([
                'student_id' => $student->id,
                'fee_type_id' => $pembangunan->id,
                'academic_year_id' => $tp->id,
                'semester_id' => null,
                'period_month_id' => null,
                'amount' => $pembangunan->amount,
                'paid_amount' => 0,
                'remaining_amount' => $pembangunan->amount,
                'status' => 'unpaid',
                'due_date' => now(),
            ]);
        }

        // Abdullah lunas Iuran Makan Juni & Juli, untuk test payment_items dan kwitansi multi rincian.
        $abdullah = Student::where('name', 'Abdullah')->first();

        $abdullahBills = StudentBill::where('student_id', $abdullah->id)
            ->where('fee_type_id', $makan->id)
            ->whereIn('period_month_id', [$periods[6]->id, $periods[7]->id])
            ->get();

        $payment = Payment::create([
            'transaction_number' => 'KHD-DEMO-0001',
            'student_id' => $abdullah->id,
            'fee_type_id' => $makan->id,
            'user_id' => $bendahara->id,
            'period_start_month' => 6,
            'period_end_month' => 7,
            'period_count' => 2,
            'period_year' => '2026',
            'bill_amount' => $abdullahBills->sum('remaining_amount'),
            'paid_amount' => $abdullahBills->sum('remaining_amount'),
            'remaining_amount' => 0,
            'payment_method' => 'cash',
            'status' => 'paid',
            'payment_date' => now(),
        ]);

        foreach ($abdullahBills as $bill) {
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
        }

        // Bilal cicilan Iuran Makan Juni.
        $bilal = Student::where('name', 'Bilal')->first();

        StudentBill::where('student_id', $bilal->id)
            ->where('fee_type_id', $makan->id)
            ->where('period_month_id', $periods[6]->id)
            ->update([
                'paid_amount' => 180000,
                'remaining_amount' => 180000,
                'status' => 'installment',
            ]);

        // Zaid cicilan Pembangunan.
        $zaid = Student::where('name', 'Zaid')->first();

        StudentBill::where('student_id', $zaid->id)
            ->where('fee_type_id', $pembangunan->id)
            ->whereNull('period_month_id')
            ->update([
                'paid_amount' => 300000,
                'remaining_amount' => 200000,
                'status' => 'installment',
            ]);

        // Ahmad lunas semua makan Juni, Juli, Agustus.
        $ahmad = Student::where('name', 'Ahmad')->first();

        StudentBill::where('student_id', $ahmad->id)
            ->where('fee_type_id', $makan->id)
            ->whereIn('period_month_id', [
                $periods[6]->id,
                $periods[7]->id,
                $periods[8]->id,
            ])
            ->update([
                'paid_amount' => 360000,
                'remaining_amount' => 0,
                'status' => 'paid',
            ]);
    }
}
