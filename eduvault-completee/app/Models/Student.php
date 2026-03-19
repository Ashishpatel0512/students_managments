<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'roll_number', 'class',
        'dob', 'gender', 'email', 'parent_name', 'contact',
        'status', 'photo', 'address',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

    public function getAverageGradeAttribute(): float
    {
        $avg = $this->grades()->avg('score');
        return $avg ? round($avg, 1) : 0;
    }

    public function getAttendancePercentageAttribute(): float
    {
        $total = $this->attendance()->count();
        if (!$total) return 0;
        $present = $this->attendance()->where('status', 'Present')->count();
        return round(($present / $total) * 100, 1);
    }

    public function getGradeLabelAttribute(): string
    {
        $avg = $this->average_grade;
        if ($avg >= 90) return 'A';
        if ($avg >= 80) return 'B';
        if ($avg >= 70) return 'C';
        if ($avg >= 60) return 'D';
        return 'F';
    }
}
