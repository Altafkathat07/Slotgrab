<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Category;
use App\Models\SubCategory;

class Business extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'business_name',
        'logo',
        'profile_image',
        'banner',
        'certificate',
        'latitude',
        'longitude',
        'status',
        'featured',
        'role',
        'category_id',
        'sub_category_id',
        'email_verified_at',
        'remember_token',
        'address',     
        'about_us',    
    ];

   
    public function scopeBusiness($query)
    {
        return $query->where('role', 'business');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id');
    }

    public function availabilities()
    {
        return $this->hasMany(BusinessAvailability::class, 'business_id');
    }
}