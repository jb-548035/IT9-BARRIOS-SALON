<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'amount',
        'payment_status',
        'payment_method',
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class); //Each payment is connected to ONE booking
    }
}
