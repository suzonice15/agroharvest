<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InodeAuditLog extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public static function record(string $action, ?string $target = null, $details = null): void
    {
        try {
            $user = auth()->user();
            self::create([
                'user_id' => $user->id ?? null,
                'action' => $action,
                'target' => $target !== null ? mb_substr($target, 0, 500) : null,
                'details' => is_array($details) ? json_encode($details, JSON_UNESCAPED_SLASHES) : $details,
                'ip' => request()->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // The audit log must never break the action itself.
        }
    }
}
