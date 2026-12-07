<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'category', 'icon', 'level', 'sort_order'])]
class Skill extends Model
{
    public const CATEGORY_SOFTWARE = 'software';

    public const CATEGORY_PROFESSIONAL = 'professional';

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order');
    }
}
