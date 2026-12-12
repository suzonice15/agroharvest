<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Content;
use App\Support\Html;
use App\Support\Img;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Edit every headline, paragraph, button label and picture written into the public pages. */
class PageContentController extends Controller
{
    private function pages(): array
    {
        return config('page_content.pages');
    }

    public function edit(Request $request, ?string $page = null)
    {
        abort_unless($request->user()->allows('content'), 403);
        $page ??= array_key_first($this->pages());
        abort_unless(isset($this->pages()[$page]), 404);

        $fields = [];
        foreach ($this->pages()[$page]['fields'] as $name => $f) {
            $type = $f[2] ?? 'text';
            $fields[] = [
                'name' => 'f_'.$name, 'label' => $f[0], 'type' => $type, 'rules' => '',
                'rows' => $type === 'richtext' ? 12 : 3,
                'size' => $type === 'image' ? $this->size($name) : null,
                'min' => $type === 'image' ? [800, 500] : null,
                'removable' => $type === 'image' && ($f[1] ?? '') === '',
                'value' => Content::get("{$page}.{$name}"),
            ];
        }

        return view('admin.content', ['pages' => $this->pages(), 'page' => $page, 'fields' => $fields]);
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        abort_unless($request->user()->allows('content', 'edit'), 403);
        abort_unless(isset($this->pages()[$page]), 404);

        foreach ($this->pages()[$page]['fields'] as $name => $f) {
            $type = $f[2] ?? 'text';
            $key = "t.{$page}.{$name}";
            $input = 'f_'.$name;

            if ($type === 'image' && ($f[1] ?? '') === '' && $request->boolean($input.'_remove')) {
                $old = config("agroharvest.t.{$page}.{$name}");
                Setting::where('key', $key)->delete();
                if ($old) {
                    Img::deleteIfUnused($old);
                }
                continue;
            }

            if ($type === 'image') {
                $request->validate([$input.'_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192']]);
                $new = $request->file($input.'_file') ? Img::store($request->file($input.'_file')) : $request->input($input);
                if (! $new) {
                    continue; // keep what is there
                }
            } else {
                $request->validate([$input => ['nullable', 'string', 'max:'.($type === 'richtext' ? 20000 : 1000)]]);
                $new = (string) $request->input($input);
                if ($type === 'richtext') {
                    $new = Html::clean($new);
                }
            }

            $old = $type === 'image' ? config("agroharvest.t.{$page}.{$name}") : null;
            if ($type === 'image') {
                abort_unless($new === $old || $new === $f[1] || array_key_exists($new, Img::library()), 422, 'That image is not available.');
            }

            if ($new === '' || $new === $f[1]) {
                Setting::where('key', $key)->delete(); // back to the built-in text
            } else {
                Setting::updateOrCreate(['key' => $key], ['value' => $new]);
            }
            if ($old && $old !== $new) {
                Img::deleteIfUnused($old);
            }
        }
        Cache::forget('site_settings');

        return redirect()->route('admin.content', $page)->with('status', 'Page content saved. It is live on the website now.');
    }

    private function size(string $name): string
    {
        return match (true) {
            str_contains($name, 'hero') => '1920 × 1080 px (landscape, 16:9)',
            $name === 'intro_image' => '1200 × 1500 px (portrait, 4:5)',
            $name === 'intro_image2' => '800 × 800 px (square)',
            $name === 'image2' => '800 × 1000 px (portrait, 4:5)',
            default => '1600 × 1000 px (landscape, 16:10)',
        };
    }
}
