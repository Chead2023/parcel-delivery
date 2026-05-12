<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParcelType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationship na PricingRule
    public function pricingRule()
    {
        return $this->hasOne(PricingRule::class);
    }

    // Relationship na Parcels
    public function parcels()
    {
        return $this->hasMany(Parcel::class);
    }
}