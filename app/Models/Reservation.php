<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $primaryKey = 'id_reservation';

    protected $fillable = [
        'branch_id', 'employee_id', 'customer_name', 'customer_phone',
        'booking_code', 'reservation_date', 'reservation_time',
        'total_price', 'status',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
        ];
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id_branches');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id_employees');
    }

    public function details()
    {
        return $this->hasMany(ReservationDetail::class, 'reservation_id', 'id_reservation');
    }

    // Total durasi (menit) = jumlah durasi semua layanan yang dipesan
    public function getTotalDurationAttribute(): int
    {
        return (int) $this->details->sum('duration');
    }
}