<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\Booking;
class Service extends Model
{
    protected $fillable = ['name', 'status', 'category', 'description'];

    protected function casts(): array
    {
        return ['status' => 'boolean'];
    }

    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_services')
            ->withPivot('unit_price');
    }
}