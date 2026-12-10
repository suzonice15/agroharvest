<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, \App\Models\Concerns\Trackable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class)->withTrashed();
    }

    public function isAdmin(): bool
    {
        return (bool) $this->role?->isAdmin();
    }

    /** Menu permission check. $action: view | create | edit | delete */
    public function allows(string $menu, string $action = 'view'): bool
    {
        if ($this->is_active === false || ! $this->role) {
            return false;
        }

        return $this->isAdmin() || in_array($action, $this->role->permissions[$menu] ?? [], true);
    }

    public function deletionBlocker(): ?string
    {
        if ($this->id === Auth::id()) {
            return 'You cannot delete your own account.';
        }
        if ($this->isAdmin() && static::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->count() <= 1) {
            return 'This is the last administrator.';
        }

        return null;
    }
}
