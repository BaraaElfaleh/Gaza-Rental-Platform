<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyPrice extends Model
{
    protected $fillable = ['rental_period', 'season_type', 'price', 'property_id'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
