<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'parcel_id',
        'customer_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // Relationship na Parcel
    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }

    // Relationship na Customer
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}