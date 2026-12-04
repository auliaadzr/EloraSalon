<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeSchedule extends Model
{
    protected $primaryKey = 'id_employee_schedule';

    protected $fillable = ['employee_id', 'day_of_week', 'start_time', 'end_time'];

    // 1 = Senin ... 7 = Minggu
    public const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id_employees');
    }

    // Dipakai di Blade: $schedule->day_name
    public function getDayNameAttribute(): string
    {
        return self::DAYS[$this->day_of_week] ?? '-';
    }
}