<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentBill extends Model
{
    protected $fillable = [
        'student_id',
        'fee_type_id',
        'academic_year_id',
        'semester_id',
        'period_month_id',
        'amount',
        'paid_amount',
        'remaining_amount',
        'status',
        'due_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function feeType()
    {
        return $this->belongsTo(FeeType::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function periodMonth()
    {
        return $this->belongsTo(PeriodMonth::class);
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'paid' => 'Lunas',
            'installment' => 'Cicilan',
            default => 'Belum Bayar',
        };
    }
    public function payments()
    {
        return $this->belongsToMany(Payment::class, 'payment_student_bill')
            ->withTimestamps();
    }
    public function paymentItems()
    {
        return $this->hasMany(PaymentItem::class);
    }

}
