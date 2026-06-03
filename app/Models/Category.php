<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Business;

class Category extends Model
{
        use HasFactory;

      protected $fillable = ['name', 'image', 'status', 'featured', 'time'];

      public function subCategories()
        {
            return $this->hasMany(SubCategory::class);
        }

public function businesses()
{
    return $this->hasMany(Business::class, 'category_id', 'id')
                ->where('role', 'business')
                ->where('status', 'approved'); 
}

public function businessCheck()
{
    return $this->hasMany(Business::class, 'category_id', 'id');
}


}
