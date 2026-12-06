<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabBooking extends Model
{
    protected $table = 'lab_bookings';

    protected $fillable = [
        'booking_code','customer_id','lab_user_id','source_emergency_id','patient_name','phone','service_type','address','governorate','city','area','appointment_date','appointment_time','status','notes','price',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
