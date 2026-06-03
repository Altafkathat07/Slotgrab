<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessAvailability extends Model
{
    protected $fillable = ['business_id', 'day_of_week', 'date',  'start_time', 'end_time', 'slot_duration'];

    public function business()
    {
        return $this->belongsTo(\App\Models\User::class, 'business_id');
    }

    public function availabilities()
{
    return $this->hasMany(BusinessAvailability::class, 'business_id');
}

}
