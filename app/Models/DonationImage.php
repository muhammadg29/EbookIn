<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class DonationImage extends Model
{
    protected $fillable = ['donation_id', 'image_path'];

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('donations')->url($this->image_path);
    }
}
