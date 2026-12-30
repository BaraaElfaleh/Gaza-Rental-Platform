<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Slider extends Model
{
    protected $fillable = ['title', 'description', 'image'];

    public function imageUrl(): ?string
    {
        return $this->image ? Storage::disk(config('filesystems.uploads'))->url($this->image) : null;
    }
}
