<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Ebook extends Model
{
    protected $fillable = [
        'author_id',
        'publisher_id',
        'category_id',
        'title',
        'cover_path',
        'epub_path',
        'description',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function readingProgresses(): HasMany
    {
        return $this->hasMany(ReadingProgress::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ─── Helpers ────────────────────────────────────────────────

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_path && Storage::disk('covers')->exists($this->cover_path)) {
            return Storage::disk('covers')->url($this->cover_path);
        }
        return asset('images/no-cover.png');
    }

    public function epubExists(): bool
    {
        return Storage::disk('epub')->exists($this->epub_path);
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeSearch($query, ?string $keyword)
    {
        if (! $keyword) return $query;
        return $query->where('title', 'LIKE', "%{$keyword}%");
    }

    public function scopeByCategory($query, ?string $categoryId)
    {
        if (! $categoryId) return $query;
        return $query->where('category_id', $categoryId);
    }
}
