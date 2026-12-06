<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'reviews';
    public const UPDATED_AT = null;

    protected $fillable = [
        'customer_id','provider_user_id','service_booking_id','lab_booking_id','rating','comment',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
