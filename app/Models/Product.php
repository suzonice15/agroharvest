<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'name', 'category', 'summary', 'description', 'features', 'image', 'is_featured', 'sort'])]
class Product extends Model
{
    use \App\Models\Concerns\Trackable;

    protected function casts(): array
    {
        return ['features' => 'array', 'is_featured' => 'boolean'];
    }

    /** Only the columns cards need — skips the long body text. */
    public function scopeCard($query)
    {
        return $query->select(['id', 'slug', 'name', 'category', 'summary', 'image', 'sort', 'is_featured']);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function categoryLabel(): string
    {
        return config("agroharvest.product_categories.{$this->category}", ucfirst($this->category));
    }
}
