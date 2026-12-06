<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyProfile extends Model
{
    protected $table = 'pharmacy_profiles';
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id','organization_name','license_number','pharmacy_address','governorate','city','area','contact_phone','contact_email','delivery_available','is_verified',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
