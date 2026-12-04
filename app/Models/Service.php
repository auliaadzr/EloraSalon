<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $primaryKey = 'id_services';

    protected $fillable = ['branch_id', 'name', 'description', 'price', 'duration', 'status'];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id_branches');
    }

    public function reservationDetails()
    {
        return $this->hasMany(ReservationDetail::class, 'service_id', 'id_services');
    }
}