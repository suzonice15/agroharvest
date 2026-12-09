<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['job_opening_id', 'name', 'email', 'phone', 'resume_path', 'cover_letter'])]
class JobApplication extends Model
{
}
