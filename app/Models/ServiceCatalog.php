<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceCatalog extends Model
{
    protected $table = 'service_catalog';
    public $timestamps = false;

    protected $fillable = [
        'service_name','category','description','default_price','is_active',
    ];

}
