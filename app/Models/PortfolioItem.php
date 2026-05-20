<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PortfolioItem extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'slug',
        'title',
        'description',
        'category',
        'cover_image',
        'images',
        'link',
        'client_name',
        'year',
        'order',
        'is_published',
    ];

    public array $translatable = ['title', 'description'];

    protected $casts = [
        'images'       => 'array',
        'is_published' => 'boolean',
        'order'        => 'integer',
        'year'         => 'integer',
    ];

    // ---------- Scopes ----------
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderByDesc('id');
    }

    public function scopeCategory($query, ?string $category)
    {
        return $category ? $query->where('category', $category) : $query;
    }

    // ---------- Helpers ----------
    public function coverUrl(): ?string
    {
        return $this->resolveImageUrl($this->cover_image);
    }

    public function galleryUrls(): array
    {
        return collect($this->images ?? [])
            ->map(fn ($path) => $this->resolveImageUrl($path))
            ->filter()
            ->values()
            ->all();
    }

    protected function resolveImageUrl(?string $path): ?string
    {
        if (! $path) return null;
        return str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
    }
}
