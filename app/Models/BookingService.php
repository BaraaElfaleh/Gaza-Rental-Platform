<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class BookingService extends Pivot
{
    protected $table = 'booking_services';

    public $timestamps = false;

    protected $fillable = ['booking_id', 'service_id', 'unit_price'];
}