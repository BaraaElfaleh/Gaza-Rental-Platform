<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class PropertyService extends Pivot
{
    protected $table = 'property_services';

    public $timestamps = false;

    protected $fillable = ['property_id', 'service_id', 'price', 'is_available'];
}