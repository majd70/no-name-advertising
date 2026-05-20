<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Testimonial extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'name',
        'role',
        'company',
        'quote',
        'photo',
        'order',
        'is_published',
    ];

    public array $translatable = ['name', 'role', 'company', 'quote'];

    protected $casts = [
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

        $label = $this->getTranslation('name', app()->getLocale(), false) ?: 'Client';
        return route('placeholder', ['label' => $label, 'w' => 600, 'h' => 600]);
    }
}
