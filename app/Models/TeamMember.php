<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class TeamMember extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'slug',
        'name',
        'role',
        'bio',
        'photo',
        'social_links',
        'order',
        'is_published',
    ];

    public array $translatable = ['name', 'role', 'bio'];

    protected $casts = [
        'social_links' => 'array',
        'is_published' => 'boolean',
        'order'        => 'integer',
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderByDesc('id');
    }

    public function photoUrl(): string
    {
        if ($this->photo) {
            return str_starts_with($this->photo, 'http')
                ? $this->photo
                : asset('storage/'.$this->photo);
        }

        $label = $this->getTranslation('name', app()->getLocale(), false) ?: 'Team';
        return route('placeholder', ['label' => $label, 'w' => 900, 'h' => 1100]);
    }
}
