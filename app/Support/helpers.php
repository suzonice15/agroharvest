<?php

use App\Support\Content;
use Illuminate\Support\HtmlString;

if (! function_exists('t')) {
    /** Editable text for a public page: t('home.hero_title'). */
    function t(string $key): string
    {
        return Content::get($key);
    }
}
if (! function_exists('th')) {
    function th(string $key): HtmlString
    {
        return Content::highlight($key);
    }
}
if (! function_exists('trich')) {
    function trich(string $key): HtmlString
    {
        return Content::html($key);
    }
}
