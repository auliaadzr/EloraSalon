<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $primaryKey = 'id_branches';

    protected $fillable = ['name', 'address', 'open_time', 'close_time'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'branch_id', 'id_branches');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'branch_id', 'id_branches');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'branch_id', 'id_branches');
    }
}