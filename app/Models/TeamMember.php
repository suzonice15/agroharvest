<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use \App\Models\Concerns\Trackable;

    protected $guarded = [];
}
