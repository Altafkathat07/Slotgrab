<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentBooking extends Model
{
    use HasFactory;
    protected $table = 'appointment_booking';
    

    protected $fillable = [
        'business_id',
        'status',
        'booking_date',
        'slot',
        'customer_name',
        'customer_email',
        'attended',
        'cancelled_at',
    ];

    public function business()
    {
        return $this->belongsTo(User::class, 'business_id');
    }
}
