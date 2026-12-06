<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabBookingTest extends Model
{
    protected $table = 'lab_booking_tests';
    public $timestamps = false;

    protected $fillable = [
        'lab_booking_id','test_name','notes',
    ];

}
