<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderProfile extends Model
{
    protected $table = 'provider_profiles';
    public $timestamps = false;

    protected $fillable = [
        'user_id','service_name','service_category','qualification','university','experience_years','price','price_unit','bio','certificates','verified','is_available','average_rating','review_count',
    ];

}
