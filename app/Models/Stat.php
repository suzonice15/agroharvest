<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stat extends Model
{
    use \App\Models\Concerns\Trackable;

    protected $guarded = [];
}
