<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingStatusHistory extends Model
{
    protected $table = 'booking_status_history';
    public const UPDATED_AT = null;

    protected $fillable = [
        'entity_type','entity_id','old_status','new_status','changed_by','note',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
