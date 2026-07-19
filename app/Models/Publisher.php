<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Publisher extends Model
{
    protected $fillable = ['name', 'city'];

    public function ebooks(): HasMany
    {
        return $this->hasMany(Ebook::class);
    }
}
