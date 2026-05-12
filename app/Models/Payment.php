<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'parcel_id',
        'amount',
        'currency',
        'payment_method',
        'mpesa_phone',
        'transaction_id',
        'confirmed_by',
        'status',
        'paid_at',
        'confirmed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    // Relationship na Parcel
    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }

    // Relationship na Admin aliyethibitisha
    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
