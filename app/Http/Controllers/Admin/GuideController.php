<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class GuideController extends Controller
{
    public function index()
    {
        return view('admin.guide', ['guide' => config('admin_guide')]);
    }
}
