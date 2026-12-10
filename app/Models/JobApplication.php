<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['job_opening_id', 'name', 'email', 'phone', 'resume_path', 'cover_letter'])]
class JobApplication extends Model
{
    use \App\Models\Concerns\Trackable;

    public function job(): BelongsTo
    {
        return $this->belongsTo(JobOpening::class, 'job_opening_id')->withTrashed();
    }
}
