<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = ['city_name', 'code'];

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }
}
