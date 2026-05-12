<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingHistory extends Model
{
    protected $fillable = [
        'parcel_id',
        'updated_by',
        'status',
        'location',
        'description',
    ];

    // Relationship na Parcel
    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }

    // Relationship na User aliyeupdate
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}