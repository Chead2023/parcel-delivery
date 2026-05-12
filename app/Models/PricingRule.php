<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingRule extends Model
{
    protected $fillable = [
        'parcel_type_id',
        'base_price',
        'price_per_kg',
        'price_per_km',
        'currency',
        'is_active',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'price_per_km' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationship na ParcelType
    public function parcelType()
    {
        return $this->belongsTo(ParcelType::class);
    }
}
