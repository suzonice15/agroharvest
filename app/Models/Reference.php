<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'initials', 'designation', 'company', 'email', 'phone', 'note', 'sort_order'])]
class Reference extends Model
{
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order');
    }
}
