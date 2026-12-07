<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title', 'slug', 'category', 'location', 'year', 'area', 'client',
    'excerpt', 'description', 'cover_image', 'gallery', 'scope',
    'featured', 'sort_order', 'is_active',
])]
#[RouteKey('slug')]
class Project extends Model
{
    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'scope' => 'array',
            'featured' => 'boolean',
            'is_active' => 'boolean',
            'year' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderByDesc('year');
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn (): string => asset($this->cover_image));
    }

    protected function thumbUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $thumb = preg_replace('#/projects/(?!thumbs/)#', '/projects/thumbs/', $this->cover_image);

            return asset($thumb);
        });
    }

    protected function galleryUrls(): Attribute
    {
        return Attribute::get(fn (): array => collect($this->gallery ?? [])
            ->map(fn (string $image): string => asset($image))
            ->all());
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
