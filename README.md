# ToolNests Journal

Standalone Laravel site for `blog.toolnests.in`.

It does not own blog posts. Every article, category, search result, and view count comes from the existing ToolNests APIs:

- `GET https://toolnests.in/api/v1/blog`
- `GET https://toolnests.in/api/v1/blog/{slug}`
- `GET https://toolnests.in/api/v1/blog/meta`

Publishing stays in the calculator/ToolNests admin. This project is the public reading experience.

## Local

```bash
cd Blog
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve --port=8001
```

Open http://127.0.0.1:8001

## Environment

```
APP_NAME="ToolNests Journal"
APP_URL=https://blog.toolnests.in
TOOLNESTS_API_URL=https://toolnests.in/api/v1
TOOLNESTS_SITE_URL=https://toolnests.in
TOOLNESTS_LEGACY_BLOG_URL=https://toolnests.in/blog
BLOG_INDEXING=false
ADSENSE_ENABLED=true
ADSENSE_CLIENT=ca-pub-5594378889255861
```

`robots.txt` allows Google to crawl the site. Until a planned migration, pages stay `noindex, follow` and article canonicals point at `https://toolnests.in/blog/{slug}`. Set `BLOG_INDEXING=true` only after the subdomain should be indexed as the public destination.

## Hostinger

Point `blog.toolnests.in` at this project's `public/` directory. Do not replace `https://toolnests.in/blog`.
