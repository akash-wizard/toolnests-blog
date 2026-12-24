<?php

return [
    'api_url' => rtrim((string) env('TOOLNESTS_API_URL', 'https://toolnests.in/api/v1'), '/'),
    'site_url' => rtrim((string) env('TOOLNESTS_SITE_URL', 'https://toolnests.in'), '/'),
    'blog_url' => rtrim((string) env('APP_URL', 'https://blog.toolnests.in'), '/'),
    'legacy_blog_url' => rtrim((string) env('TOOLNESTS_LEGACY_BLOG_URL', 'https://toolnests.in/blog'), '/'),
    'timeout' => (int) env('TOOLNESTS_API_TIMEOUT', 8),
    'cache_seconds' => (int) env('TOOLNESTS_API_CACHE', 60),
    'default_language' => env('TOOLNESTS_BLOG_LANG', 'all'),
    'per_page' => 12,
    'indexing' => (bool) env('BLOG_INDEXING', false),
    'robots' => env('BLOG_ROBOTS', 'noindex, follow'),
    'ads' => [
        'enabled' => (bool) env('ADSENSE_ENABLED', true),
        'client' => env('ADSENSE_CLIENT', 'ca-pub-5594378889255861'),
        'slots' => [
            'header' => env('ADSENSE_HEADER_SLOT', '7460285014'),
            'in_article' => env('ADSENSE_IN_ARTICLE_SLOT', '9497213420'),
            'display' => env('ADSENSE_DISPLAY_SLOT', '1803621894'),
            'multiplex' => env('ADSENSE_MULTIPLEX_SLOT', '5293286675'),
        ],
    ],
];
