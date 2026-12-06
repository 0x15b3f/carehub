<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderAvailability extends Model
{
    protected $table = 'provider_availability';
    public const UPDATED_AT = null;

    protected $fillable = [
        'provider_user_id','available_date','start_time','end_time','slot_status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
