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
        'is_hero_featured',
    ];

    public array $translatable = ['title', 'description'];

    protected $casts = [
        'images'           => 'array',
        'is_published'     => 'boolean',
        'is_hero_featured' => 'boolean',
        'order'            => 'integer',
        'year'             => 'integer',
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

    public function scopeHeroFeatured($query)
    {
        return $query->where('is_hero_featured', true);
    }

    public function scopeCategory($query, ?string $category)
    {
        return $category ? $query->where('category', $category) : $query;
    }

    // ---------- Helpers ----------
    public function coverUrl(): string
    {
        return $this->resolveImageUrl($this->cover_image, 1600, 1100);
    }

    public function galleryUrls(): array
    {
        return collect($this->images ?? [])
            ->map(fn ($path, $i) => $this->resolveImageUrl($path, 1600, 1100, $i + 1))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Resolve a stored image path to a public URL, falling back to a clean
     * B&W placeholder labelled with the item's title when null.
     *
     * For placeholders we deterministically hash the slug to pick a layout
     * variant + tonal palette, so the same item always renders the same way
     * but a row of items reads as five distinct pieces of work rather than
     * five identical grey rectangles.
     */
    protected function resolveImageUrl(?string $path, int $w = 1600, int $h = 1100, ?int $idx = null): string
    {
        if ($path) {
            return str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
        }

        $label = $this->getTranslation('title', app()->getLocale(), false) ?: 'Portfolio';
        if ($idx !== null) $label .= ' '.$idx;

        $seed     = abs(crc32(($this->slug ?? '').'-'.($idx ?? 0)));
        $variants = ['poster', 'monogram', 'split', 'stripes'];
        // Weight 'soft' more heavily so the strip stays predominantly light;
        // the occasional 'dark' or 'line' tile gives editorial contrast.
        $tones    = ['soft', 'soft', 'line', 'dark', 'soft'];

        return route('placeholder', [
            'label'   => $label,
            'w'       => $w,
            'h'       => $h,
            'variant' => $variants[$seed % \count($variants)],
            'tone'    => $tones[$seed % \count($tones)],
        ]);
    }
}
