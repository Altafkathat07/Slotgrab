<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockedDate extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'date',
    ];

    /**
     * Get the business that owns the blocked date.
     */
    public function business()
    {
        return $this->belongsTo(User::class, 'business_id');
    }
}
