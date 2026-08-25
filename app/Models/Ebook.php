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
        'availability',
        'physical_price',
        'physical_stock',
        'physical_weight',
        'isbn',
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

    public function bookOrders(): HasMany
    {
        return $this->hasMany(BookOrder::class);
    }

    // ─── Availability Helpers ─────────────────────────────────────

    public function hasDigital(): bool
    {
        return in_array($this->availability, ['digital_only', 'both']);
    }

    public function hasPhysical(): bool
    {
        return in_array($this->availability, ['physical_only', 'both']);
    }

    public function isInStock(): bool
    {
        return $this->hasPhysical() && $this->physical_stock > 0;
    }

    public function availabilityLabel(): string
    {
        return match ($this->availability) {
            'digital_only'  => 'Digital Only',
            'physical_only' => 'Fisik Only',
            'both'          => 'Digital & Fisik',
            default         => '-',
        };
    }

    public function formattedPhysicalPrice(): string
    {
        if (! $this->physical_price) return '-';
        return 'Rp ' . number_format($this->physical_price, 0, ',', '.');
    }

    // ─── File Helpers ─────────────────────────────────────────────

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_path && Storage::disk('covers')->exists($this->cover_path)) {
            return Storage::disk('covers')->url($this->cover_path);
        }
        return asset('images/no-cover.png');
    }

    public function epubExists(): bool
    {
        return $this->epub_path && Storage::disk('epub')->exists($this->epub_path);
    }

    // ─── Review Helpers ───────────────────────────────────────────

    public function averageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeSearch($query, ?string $keyword)
    {
        if (! $keyword) return $query;
        return $query->where('title', 'LIKE', "%{$keyword}%")
            ->orWhereHas('author', fn($q) => $q->where('name', 'LIKE', "%{$keyword}%"));
    }

    public function scopeByCategory($query, ?string $categoryId)
    {
        if (! $categoryId) return $query;
        return $query->where('category_id', $categoryId);
    }

    public function scopeByAvailability($query, ?string $availability)
    {
        if (! $availability) return $query;
        return $query->where('availability', $availability);
    }

    public function scopeHasPhysical($query)
    {
        return $query->whereIn('availability', ['physical_only', 'both']);
    }

    public function scopeHasDigital($query)
    {
        return $query->whereIn('availability', ['digital_only', 'both']);
    }
}
