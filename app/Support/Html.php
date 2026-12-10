<?php

namespace App\Support;

class Html
{
    private const ALLOWED = '<p><h2><h3><h4><ul><ol><li><strong><b><em><i><a><br><blockquote>';

    /** Plain text (blank line = paragraph, "## " = heading) or basic HTML → safe HTML. */
    public static function clean(string $text): string
    {
        $text = trim($text);
        if (! preg_match('/<\w+[^>]*>/', $text)) {
            $text = collect(preg_split('/\R{2,}/', $text))->map(function ($b) {
                $b = trim($b);

                return str_starts_with($b, '## ') ? '<h2>'.e(substr($b, 3)).'</h2>' : '<p>'.nl2br(e($b)).'</p>';
            })->implode("\n");
        }
        $clean = strip_tags($text, self::ALLOWED);

        return preg_replace(['/\son\w+\s*=\s*("[^"]*"|\'[^\']*\')/i', '/javascript:/i'], '', $clean);
    }
}
