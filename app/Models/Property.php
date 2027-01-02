<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, BelongsToMany, HasMany};

class Property extends Model
{
    // 'status' and 'landlord_id' are left out on purpose: set them explicitly in code, never from user input
    protected $fillable = ['title', 'description', 'property_type', 'rooms_count', 'area_sqm', 'address_id'];

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'landlord_id');
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(PropertyPrice::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(Promotion::class);
    }

    public function ads(): HasMany
    {
        return $this->hasMany(Ad::class);
    }
    public function services(): BelongsToMany
    {
    return $this->belongsToMany(Service::class, 'property_services')
        ->using(PropertyService::class)
        ->withPivot('price', 'is_available');
    }
 
}