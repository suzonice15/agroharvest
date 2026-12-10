<?php

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

/** Soft delete that also remembers WHO deleted the row (deleted_by) and WHEN (deleted_at). */
trait Trackable
{
    use SoftDeletes;

    public static function bootTrackable(): void
    {
        static::deleting(function ($model) {
            if (! $model->isForceDeleting() && Auth::id()) {
                $model->newQueryWithoutScopes()->whereKey($model->getKey())->update(['deleted_by' => Auth::id()]);
                $model->setAttribute('deleted_by', Auth::id());
            }
        });
        static::saved(fn () => \App\Support\Site::bust());
        static::deleted(fn () => \App\Support\Site::bust());
        static::restored(fn () => \App\Support\Site::bust());
        static::restoring(fn ($model) => $model->setAttribute('deleted_by', null));
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by')->withTrashed();
    }
}
