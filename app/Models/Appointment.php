<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    protected $fillable = [
        'service_id',
        'customer_name',
        'customer_number',
        'appointment_date',
        'appointment_time',
        'status',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class); //Each appointment only selects ONE service
    }
}
