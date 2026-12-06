<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyOrder extends Model
{
    protected $table = 'pharmacy_orders';

    protected $fillable = [
        'order_code','customer_id','pharmacy_user_id','source_emergency_id','patient_name','phone','address','governorate','city','area','prescription_path','status','pharmacist_note','total_amount','delivery_fee','is_urgent',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
