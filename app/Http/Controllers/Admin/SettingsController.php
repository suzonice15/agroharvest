<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function edit()
    {
        abort_unless(auth()->user()->allows('settings'), 403);
        return view('admin.settings', ['groups' => config('admin.settings')]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->allows('settings', 'edit'), 403);
        foreach (config('admin.settings') as $fields) {
            foreach ($fields as $f) {
                $input = str_replace('.', '_', $f['key']);
                $value = $request->input($input);
                $request->validate([$input => ['nullable', 'string', 'max:1000']]);
                Setting::updateOrCreate(['key' => $f['key']], ['value' => $value]);
            }
        }
        Cache::forget('site_settings');

        return back()->with('status', 'Settings saved. Changes are live on the website.');
    }
}
