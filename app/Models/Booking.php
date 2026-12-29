<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany, HasOne};

use App\Models\{Payment, Promotion, Property, Review, Service, User};
class Booking extends Model
{
    // 'status' and 'tenant_id' are left out on purpose: set them in code
    protected $fillable = [
        'booking_date', 'rental_period', 'start_date', 'end_date',
        'property_id', 'promotion_id',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'booking_services')
            ->withPivot('unit_price');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}