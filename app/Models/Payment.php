<?php

namespace App\Models;

use App\Models\PaymentItem;
use App\Models\ReminderLog;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'transaction_number',
        'student_id',
        'fee_type_id',
        'user_id',
        'period_month',
        'period_year',
        'bill_amount',
        'paid_amount',
        'remaining_amount',
        'payment_method',
        'status',
        'payment_date',
        'note',
        'period_start_month',
        'period_end_month',
        'period_count',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'bill_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function feeType()
    {
        return $this->belongsTo(FeeType::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'paid' => 'Lunas',
            'installment' => 'Cicilan',
            default => 'Belum Bayar',
        };
    }

    public function reminderLogs()
    {
        return $this->hasMany(ReminderLog::class);
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'paid' => 'emerald',
            'installment' => 'amber',
            default => 'red',
        };
    }

    public function studentBills()
    {
        return $this->belongsToMany(StudentBill::class, 'payment_student_bill')
            ->withTimestamps();
    }
    public function items()
    {
        return $this->hasMany(PaymentItem::class);
    }


    public function studentBill()
    {
        return $this->belongsTo(StudentBill::class);
    }




}
