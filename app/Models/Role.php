<?php

namespace App\Models;

use App\Models\Concerns\Trackable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Role extends Model
{
    use Trackable;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['permissions' => 'array'];
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function isAdmin(): bool
    {
        return $this->slug === 'admin';
    }

    public function adminDefaults(array $data): array
    {
        $slug = Str::slug($data['name']) ?: 'role';
        $c = $slug;
        for ($i = 2; static::withTrashed()->where('slug', $c)->exists(); $i++) {
            $c = $slug.'-'.$i;
        }

        return ['slug' => $c];
    }

    public function deletionBlocker(): ?string
    {
        if ($this->isAdmin()) {
            return 'The Administrator role is built in and cannot be deleted.';
        }
        $n = $this->users()->count();

        return $n ? "This role is assigned to {$n} user(s). Move them to another role first." : null;
    }
}
