<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentItem extends Model
{
    use \App\Models\Concerns\Trackable;

    protected $guarded = [];

    public function scopeGroup($query, string $group)
    {
        return $query->where('group', $group)->orderBy('sort')->orderBy('id');
    }
}
