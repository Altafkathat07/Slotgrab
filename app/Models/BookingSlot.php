<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingSlot extends Model
{
    protected $fillable = ['business_id', 'date', 'start_time', 'end_time', 'is_booked', 'booked_by'];

    public function business()
    {
        return $this->belongsTo(\App\Models\User::class, 'business_id');
    }

    public function booking()
    {
        return $this->hasOne(Booking::class, 'booking_slot_id');
    }
}
