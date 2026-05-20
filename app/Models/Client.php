<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'website',
        'order',
        'is_published',
    ];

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

    public function logoUrl(): string
    {
        if ($this->logo) {
            return str_starts_with($this->logo, 'http')
                ? $this->logo
                : asset('storage/'.$this->logo);
        }

        return route('placeholder', [
            'label' => $this->name,
            'w'     => 400,
            'h'     => 160,
            'tone'  => 'line',  // hairline border on white — reads as a logo card
        ]);
    }
}
