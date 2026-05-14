<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_name',
        'price',
        'duration',
        'description',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class); //One service can appear in many bookings
    }
}
