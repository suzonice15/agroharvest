<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'title', 'department', 'location', 'type', 'summary', 'responsibilities', 'requirements', 'is_open', 'posted_at'])]
class JobOpening extends Model
{
    use \App\Models\Concerns\Trackable;

    protected function casts(): array
    {
        return ['responsibilities' => 'array', 'requirements' => 'array', 'is_open' => 'boolean', 'posted_at' => 'date'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
