<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/** Editable page text: admin override (settings table, already in config) or the default from config/page_content.php. */
class Content
{
    public static function get(string $key): string
    {
        $v = config("agroharvest.t.{$key}");
        if (is_string($v) && $v !== '') {
            return $v;
        }
        [$page, $field] = explode('.', $key, 2);

        return (string) config("page_content.pages.{$page}.fields.{$field}.1", '');
    }

    /** Escaped text where *word* is highlighted. */
    public static function highlight(string $key): HtmlString
    {
        $safe = e(self::get($key));

        return new HtmlString(preg_replace('/\*(.+?)\*/', '<span class="text-leaf-400 drop-shadow">$1</span>', $safe));
    }

    /** Admin-written rich text (already sanitised on save). */
    public static function html(string $key): HtmlString
    {
        return new HtmlString(self::get($key));
    }
}
