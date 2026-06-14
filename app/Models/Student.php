<?php

namespace App\Models;

use App\Models\ReminderLog;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'generation_code',
        'name',
        'class_name',
        'level',
        'dormitory',
        'guardian_phone',
        'is_active',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function reminderLogs()
    {
        return $this->hasMany(ReminderLog::class);
    }
    public function bills()
    {
        return $this->hasMany(StudentBill::class);
    }
}
