<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class BlogUrls
{
    public static function site(string $path = ''): string
    {
        $base = rtrim((string) config('toolnests.blog_url'), '/');

        return $path === '' ? $base : $base.'/'.ltrim($path, '/');
    }

    public static function toolnests(string $path = ''): string
    {
        $base = rtrim((string) config('toolnests.site_url'), '/');

        if ($path === '') {
            return $base;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return $base.'/'.ltrim($path, '/');
    }

    public static function article(string $slug): string
    {
        return url('/'.$slug);
    }

    public static function canonicalArticle(string $slug): string
    {
        if (config('toolnests.indexing')) {
            return self::site($slug);
        }

        return rtrim((string) config('toolnests.legacy_blog_url'), '/').'/'.$slug;
    }

    public static function canonicalHome(): string
    {
        if (config('toolnests.indexing')) {
            return self::site();
        }

        return rtrim((string) config('toolnests.legacy_blog_url'), '/');
    }

    public static function robots(): string
    {
        return config('toolnests.indexing')
            ? 'index, follow'
            : (string) config('toolnests.robots', 'noindex, follow');
    }

    public static function date(?string $value, string $format = 'M j, Y'): string
    {
        if (! $value) {
            return '';
        }

        return Carbon::parse($value)->timezone(config('app.timezone', 'UTC'))->format($format);
    }
}
