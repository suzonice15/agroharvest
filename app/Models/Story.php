<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title', 'category', 'excerpt', 'body', 'image', 'author', 'read_time', 'is_featured', 'published_at'])]
class Story extends Model
{
    use \App\Models\Concerns\Trackable;

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'published_at' => 'date'];
    }

    /** Only the columns cards need — skips the long body text. */
    public function scopeCard($query)
    {
        return $query->select(['id', 'slug', 'title', 'category', 'excerpt', 'image', 'author', 'read_time', 'is_featured', 'published_at']);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function categoryLabel(): string
    {
        return config("agroharvest.story_categories.{$this->category}", ucfirst($this->category));
    }
}
