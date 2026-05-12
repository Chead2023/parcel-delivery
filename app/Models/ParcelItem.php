<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParcelItem extends Model
{
    protected $fillable = [
        'parcel_id',
        'item_name',
        'description',
        'quantity',
        'value',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'value' => 'decimal:2',
    ];

    // Relationship na Parcel
    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }
}