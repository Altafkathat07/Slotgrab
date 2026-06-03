<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
namespace App\Models;

// Yeh line add karein
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Authenticatable ke baad MustVerifyEmail add karein
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function availabilities()
    {
        return $this->hasMany(\App\Models\BusinessAvailability::class, 'business_id');
    }

    public function bookingSlots()
    {
        return $this->hasMany(\App\Models\BookingSlot::class, 'business_id');
    }

    public function bookings()
    {
        return $this->hasMany(\App\Models\Booking::class, 'customer_id');
    }

    public function category()
{
    return $this->belongsTo(\App\Models\Category::class, 'category_id');
}

public function subCategory()
{
    return $this->belongsTo(\App\Models\SubCategory::class, 'sub_category_id');
}

}
