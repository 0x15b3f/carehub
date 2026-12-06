<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabProfile extends Model
{
    protected $table = 'lab_profiles';
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id','organization_name','license_number','lab_address','governorate','city','area','contact_phone','contact_email','service_description','home_visit_available','starting_price','is_verified',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
