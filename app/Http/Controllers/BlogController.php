<?php

namespace App\Http\Controllers;

use App\Exceptions\ToolNestsApiException;
use App\Services\ToolNestsBlogClient;
use App\Support\BlogHtml;
use App\Support\BlogUrls;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(private readonly ToolNestsBlogClient $api) {}

    public function home(Request $request): View|Response
    {
        return $this->render(function () use ($request) {
            $lang = $this->resolveLanguage($request);
            $listing = $this->api->list([
                'lang' => $lang,
                'page' => 1,
                'per_page' => 12,
            ]);
            $meta = $this->api->meta();

            $featured = $listing['featured'] ?? null;
            $posts = $listing['posts'] ?? [];
            $popular = $listing['popular'] ?? [];
            $categories = $listing['categories'] ?? [];

            return view('home', [
                'featured' => $featured,
                'latest' => array_slice($posts, 0, 6),
                'more' => array_slice($posts, 6, 6),
                'popular' => $popular,
                'categories' => $categories,
                'metaCatalog' => $meta,
                'lang' => $lang,
                'seo' => $this->seo(
                    'ToolNests Journal',
                    'Guides, explainers, and practical writing from ToolNests.',
                    BlogUrls::canonicalHome()
                ),
            ]);
        });
    }

    public function latest(Request $request): View|Response
    {
        return $this->listing($request, 'Latest stories', 'The newest published articles from ToolNests.');
    }

    public function trending(Request $request): View|Response
    {
        return $this->render(function () use ($request) {
            $lang = $this->resolveLanguage($request);
            $listing = $this->api->list([
                'lang' => $lang,
                'page' => 1,
                'per_page' => 12,
            ]);

            return view('listing', [
                'heading' => 'Trending now',
                'intro' => 'The most-read ToolNests stories, ranked by real article views.',
                'posts' => $listing['popular'] ?? [],
                'categories' => $listing['categories'] ?? [],
                'pagination' => null,
                'lang' => $lang,
                'seo' => $this->seo('Trending stories', 'Most-read articles on ToolNests Journal.', url('/trending')),
            ]);
        });
    }

    public function category(Request $request, string $category): View|Response
    {
        return $this->listing(
            $request,
            null,
            null,
            ['category' => $category]
        );
    }

    public function search(Request $request): View|Response
    {
        $query = trim((string) $request->query('q', ''));

        return $this->render(function () use ($request, $query) {
            $lang = $this->resolveLanguage($request);
            $listing = $query === ''
                ? ['posts' => [], 'categories' => [], 'meta' => ['current_page' => 1, 'last_page' => 1, 'total' => 0]]
                : $this->api->list([
                    'lang' => $lang,
                    'q' => $query,
                    'page' => max(1, (int) $request->integer('page', 1)),
                    'per_page' => (int) config('toolnests.per_page'),
                ]);

            if ($query === '') {
                $fallback = $this->api->list(['lang' => $lang, 'page' => 1, 'per_page' => 1]);
                $listing['categories'] = $fallback['categories'] ?? [];
            }

            return view('search', [
                'query' => $query,
                'posts' => $listing['posts'] ?? [],
                'categories' => $listing['categories'] ?? [],
                'pagination' => $listing['meta'] ?? null,
                'lang' => $lang,
                'seo' => $this->seo(
                    $query === '' ? 'Search' : 'Search: '.$query,
                    'Search ToolNests Journal articles.',
                    url('/search')
                ),
            ]);
        });
    }

    public function article(Request $request, string $slug): View|Response
    {
        return $this->render(function () use ($slug) {
            $payload = $this->api->article($slug);
            $post = $payload['post'] ?? [];
            $content = BlogHtml::prepare($post['content_html'] ?? '');

            return view('article', [
                'post' => $post,
                'content' => $content,
                'related' => $payload['related'] ?? [],
                'relatedTools' => $payload['related_tools'] ?? [],
                'seo' => $this->seo(
                    $post['meta_title'] ?: ($post['title'] ?? 'Article'),
                    $post['meta_description'] ?: ($post['excerpt'] ?? ''),
                    BlogUrls::canonicalArticle((string) ($post['slug'] ?? $slug)),
                    $post['image_url'] ?? null,
                    'article',
                    $post
                ),
            ]);
        });
    }

    public function language(Request $request): RedirectResponse
    {
        $lang = (string) $request->string('lang', 'all');
        $request->session()->put('blog_lang', $lang);

        return redirect()->back(fallback: route('home'));
    }

    public function page(string $page): View
    {
        $pages = [
            'about' => [
                'title' => 'About ToolNests Journal',
                'body' => '<p>ToolNests Journal is the editorial home for explainers, guides, and practical writing published by ToolNests. Articles are authored and managed in the existing ToolNests publishing system, then delivered here through the public blog API.</p><p>The original blog at <a href="https://toolnests.in/blog">toolnests.in/blog</a> remains available. This site is a separate reading experience built on the same published articles.</p>',
            ],
            'privacy' => [
                'title' => 'Privacy',
                'body' => '<p>This site reads published articles from the ToolNests API. It does not create a second copy of the blog database. Newsletter emails, if you subscribe, are stored only for this journal. Standard server logs may record IP address, browser, and pages requested.</p><p>This journal shows Google AdSense ads using publisher ID ca-pub-5594378889255861. Google may use cookies to serve and measure ads. You can manage ad personalization in your Google account settings.</p><p>ToolNests tools and the original website are covered by the policies on <a href="https://toolnests.in">toolnests.in</a>.</p>',
            ],
            'terms' => [
                'title' => 'Terms',
                'body' => '<p>Articles on ToolNests Journal are provided for general information. Always verify financial, tax, legal, and technical details against official sources. Use of ToolNests calculators and tools is subject to the terms on toolnests.in.</p>',
            ],
        ];

        abort_unless(isset($pages[$page]), 404);

        return view('page', [
            'title' => $pages[$page]['title'],
            'body' => $pages[$page]['body'],
            'seo' => $this->seo($pages[$page]['title'], $pages[$page]['title'], url('/'.$page)),
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [
            ['loc' => BlogUrls::canonicalHome(), 'changefreq' => 'hourly'],
            ['loc' => url('/latest'), 'changefreq' => 'hourly'],
            ['loc' => url('/trending'), 'changefreq' => 'hourly'],
        ];

        $page = 1;
        $lastPage = 1;

        do {
            $listing = $this->api->list(['page' => $page, 'per_page' => 24, 'lang' => 'all']);
            foreach ($listing['posts'] ?? [] as $post) {
                $urls[] = [
                    'loc' => BlogUrls::canonicalArticle((string) $post['slug']),
                    'lastmod' => $post['updated_at'] ?? $post['published_at'] ?? null,
                    'changefreq' => 'weekly',
                ];
            }
            if ($page === 1 && ! empty($listing['featured']['slug'])) {
                array_splice($urls, 3, 0, [[
                    'loc' => BlogUrls::canonicalArticle((string) $listing['featured']['slug']),
                    'lastmod' => $listing['featured']['updated_at'] ?? null,
                    'changefreq' => 'weekly',
                ]]);
            }
            foreach ($listing['categories'] ?? [] as $category) {
                $urls[] = [
                    'loc' => url('/category/'.$category['slug']),
                    'changefreq' => 'daily',
                ];
            }
            $lastPage = (int) ($listing['meta']['last_page'] ?? 1);
            $page++;
        } while ($page <= $lastPage && $page <= 20);

        $unique = [];
        foreach ($urls as $url) {
            $unique[$url['loc']] = $url;
        }

        return response()
            ->view('sitemap', ['urls' => array_values($unique)])
            ->header('Content-Type', 'application/xml');
    }

    public function feed(): Response
    {
        $listing = $this->api->list(['page' => 1, 'per_page' => 20, 'lang' => 'all']);
        $posts = $listing['posts'] ?? [];
        if (! empty($listing['featured'])) {
            array_unshift($posts, $listing['featured']);
        }

        return response()
            ->view('feed', ['posts' => array_slice($posts, 0, 20)])
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $indexing = (bool) config('toolnests.indexing');
        $lines = [
            'User-agent: *',
            'Allow: /ads.txt',
            'Allow: /google78638dbef13b59ff.html',
            $indexing ? 'Allow: /' : 'Disallow: /',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain']);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function listing(Request $request, ?string $heading, ?string $intro, array $filters = []): View|Response
    {
        return $this->render(function () use ($request, $heading, $intro, $filters) {
            $lang = $this->resolveLanguage($request);
            $listing = $this->api->list(array_merge($filters, [
                'lang' => $lang,
                'page' => max(1, (int) $request->integer('page', 1)),
                'per_page' => (int) config('toolnests.per_page'),
            ]));

            $posts = $listing['posts'] ?? [];
            if (($listing['meta']['current_page'] ?? 1) === 1 && ! empty($listing['featured'])) {
                array_unshift($posts, $listing['featured']);
            }

            $category = $filters['category'] ?? null;
            $label = $heading;
            if ($category) {
                $label = collect($listing['categories'] ?? [])->firstWhere('slug', $category)['label']
                    ?? str($category)->replace('-', ' ')->headline()->toString();
            }

            return view('listing', [
                'heading' => $label ?? 'Stories',
                'intro' => $intro ?? ('Articles filed under '.$label.'.'),
                'posts' => $posts,
                'categories' => $listing['categories'] ?? [],
                'pagination' => $listing['meta'] ?? null,
                'lang' => $lang,
                'seo' => $this->seo(($label ?? 'Stories').' · ToolNests Journal', $intro ?? 'Browse ToolNests articles.', url()->current()),
            ]);
        });
    }

    private function resolveLanguage(Request $request): string
    {
        $lang = (string) $request->query('lang', $request->session()->get('blog_lang', config('toolnests.default_language')));

        if ($request->filled('lang')) {
            $request->session()->put('blog_lang', $lang);
        }

        return $lang !== '' ? $lang : 'all';
    }

    /**
     * @param  array<string, mixed>|null  $article
     * @return array<string, mixed>
     */
    private function seo(string $title, string $description, string $canonical, ?string $image = null, string $type = 'website', ?array $article = null): array
    {
        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'image' => $image,
            'type' => $type,
            'robots' => BlogUrls::robots(),
            'article' => $article,
        ];
    }

    private function render(callable $callback): View|Response
    {
        try {
            return $callback();
        } catch (ToolNestsApiException $exception) {
            report($exception);

            return response()->view('errors.api', [
                'message' => 'The journal could not load articles from ToolNests right now.',
                'seo' => $this->seo('Temporarily unavailable', 'ToolNests Journal is temporarily unavailable.', url()->current()),
            ], 503);
        }
    }
}
