<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencyRequest extends Model
{
    protected $table = 'emergency_requests';

    protected $fillable = [
        'request_code','customer_id','service_type','route_type','linked_service_booking_id','linked_lab_booking_id','linked_pharmacy_order_id','assigned_user_id','full_name','phone','governorate','city','area','address','request_details','status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
