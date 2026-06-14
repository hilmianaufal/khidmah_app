<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeType extends Model
{
    protected $fillable = [
        'name',
        'period_type',
        'amount',
        'level',
        'is_active',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function payments()
{
    return $this->hasMany(Payment::class);
}

    public function studentBills()
    {
        return $this->hasMany(StudentBill::class);
    }
}
