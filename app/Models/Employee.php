<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $primaryKey = 'id_employees';

    protected $fillable = ['user_id', 'branch_id', 'name', 'phone', 'request_fee'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_users');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id_branches');
    }

    public function schedules()
    {
        return $this->hasMany(EmployeeSchedule::class, 'employee_id', 'id_employees');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'employee_id', 'id_employees');
    }
}