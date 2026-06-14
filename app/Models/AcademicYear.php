<?php

namespace App\Models;

use App\Models\PeriodMonth;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function semesters()
    {
        return $this->hasMany(Semester::class);
    }

    public function periodMonths()
{
    return $this->hasMany(PeriodMonth::class);
}
}
