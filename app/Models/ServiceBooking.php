<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceBooking extends Model
{
    protected $table = 'service_bookings';

    protected $fillable = [
        'booking_code','customer_id','provider_user_id','service_id','service_name_snapshot','customer_name','phone','governorate','city','area','address','booking_date','booking_time','is_urgent','price','price_unit','notes','status','last_rejected_by','accepted_at','started_at','completed_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
