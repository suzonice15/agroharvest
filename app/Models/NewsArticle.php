<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title', 'category', 'excerpt', 'body', 'image', 'published_at'])]
class NewsArticle extends Model
{
    use \App\Models\Concerns\Trackable;

    protected function casts(): array
    {
        return ['published_at' => 'date'];
    }

    /** Only the columns cards need — skips the long body text. */
    public function scopeCard($query)
    {
        return $query->select(['id', 'slug', 'title', 'category', 'excerpt', 'image', 'published_at']);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function categoryLabel(): string
    {
        return config("agroharvest.news_categories.{$this->category}", ucfirst($this->category));
    }
}
