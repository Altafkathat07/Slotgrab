<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['booking_slot_id', 'customer_id', 'notes'];

    public function slot()
    {
        return $this->belongsTo(BookingSlot::class, 'booking_slot_id');
    }

    public function customer()
    {
        return $this->belongsTo(\App\Models\User::class, 'customer_id');
    }
}
