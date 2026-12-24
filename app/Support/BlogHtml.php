<?php

namespace App\Support;

class BlogHtml
{
    public static function prepare(?string $html): string
    {
        $html = (string) $html;
        $html = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $html) ?? $html;
        $html = preg_replace('/<iframe\b[^>]*>.*?<\/iframe>/is', '', $html) ?? $html;
        $html = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
        $html = preg_replace('/<h1\b[^>]*>.*?<\/h1>/is', '', $html, 1) ?? $html;

        $site = rtrim((string) config('toolnests.site_url'), '/');
        $html = preg_replace('#(src|href)=([\'"])/(?!/)#i', '$1=$2'.$site.'/', $html) ?? $html;
        $html = preg_replace('/<img\b(?![^>]*\bloading=)/i', '<img loading="lazy" decoding="async"', $html) ?? $html;

        return $html;
    }

    public static function injectMidAd(string $html, string $adHtml): string
    {
        if ($adHtml === '' || $html === '') {
            return $html;
        }

        if (! preg_match_all('/<\/p>/i', $html, $matches, PREG_OFFSET_CAPTURE) || count($matches[0]) < 3) {
            return $html.$adHtml;
        }

        $index = (int) floor(count($matches[0]) / 2);
        $offset = $matches[0][$index][1] + strlen($matches[0][$index][0]);

        return substr($html, 0, $offset).$adHtml.substr($html, $offset);
    }
}
