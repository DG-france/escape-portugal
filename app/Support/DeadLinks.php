<?php

namespace App\Support;

/**
 * Text copied from escapesportugal.com may link back to that site. Links to its pages become local paths
 * (the old addresses are 301s in routes/web.php); links to its uploaded files are dropped, keeping the words.
 */
class DeadLinks
{
    private const HOST = '(?:https?://(?:www\.)?escapesportugal\.com)';

    public static function strip(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }
        $html = preg_replace('~<a\b[^>]*?\bhref="'.self::HOST.'?/wp-content/[^"]*"[^>]*>(.*?)</a>~is', '$1', $html);

        return preg_replace('~(<a\b[^>]*?\bhref=")'.self::HOST.'(/[^"]*)"~i', '$1$2"', $html);
    }
}
