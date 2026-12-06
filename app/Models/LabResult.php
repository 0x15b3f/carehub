<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabResult extends Model
{
    protected $table = 'lab_results';
    public const UPDATED_AT = null;

    protected $fillable = [
        'result_code','lab_booking_id','lab_user_id','customer_id','test_name','result_text','result_file_path','result_date','entered_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
