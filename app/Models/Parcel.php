<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parcel extends Model
{
    protected $fillable = [
        'tracking_number',
        'sender_id',
        'receiver_name',
        'receiver_phone',
        'pickup_address',
        'delivery_address',
        'parcel_type_id',
        'weight',
        'distance_km',
        'total_charge',
        'currency',
        'payment_status',
        'status',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'distance_km' => 'decimal:2',
        'total_charge' => 'decimal:2',
    ];

    // Relationship na User (sender)
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Relationship na ParcelType
    public function parcelType()
    {
        return $this->belongsTo(ParcelType::class);
    }

    // Relationship na ParcelItems
    public function items()
    {
        return $this->hasMany(ParcelItem::class);
    }

    // Relationship na Payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Relationship na Delivery
    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    // Relationship na TrackingHistories
    public function trackingHistories()
    {
        return $this->hasMany(TrackingHistory::class);
    }

    // Relationship na Review
    public function review()
    {
        return $this->hasOne(Review::class);
    }
}
