<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservationDetail extends Model
{
    protected $primaryKey = 'id_reservation_detail';

    protected $fillable = ['reservation_id', 'service_id', 'service_price', 'duration'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id', 'id_reservation');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id_services');
    }
}