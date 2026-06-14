<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodMonth extends Model
{
    protected $fillable = [
        'academic_year_id',
        'semester_id',
        'month',
        'year',
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
}
