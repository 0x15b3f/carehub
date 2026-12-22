<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** صورة إثبات مرفوعة مع طلب خدمة. */
class BookingPhoto extends Model
{
    protected $table = 'booking_photos';

    public $timestamps = false;

    protected $fillable = ['service_booking_id', 'path', 'sort'];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
