<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'parcel_id',
        'driver_id',
        'assigned_by',
        'status',
        'assigned_at',
        'delivered_at',
        'notes',
        'proof_of_delivery',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    // Relationship na Parcel
    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }

    // Relationship na Driver
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    // Relationship na Admin aliyeassign
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}