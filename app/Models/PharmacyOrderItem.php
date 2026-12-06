<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyOrderItem extends Model
{
    protected $table = 'pharmacy_order_items';
    public $timestamps = false;

    protected $fillable = [
        'pharmacy_order_id','medicine_name','strength','quantity','notes','unit_price',
    ];

}
