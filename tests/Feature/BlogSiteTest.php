<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BlogSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'toolnests.api_url' => 'https://toolnests.in/api/v1',
            'toolnests.cache_seconds' => 0,
            'toolnests.indexing' => false,
        ]);

        Http::fake(function ($request) {
            $url = $request->url();

            if (str_ends_with($url, '/blog/meta')) {
                return Http::response([
                    'ok' => true,
                    'default_language' => 'en',
                    'languages' => [
                        ['code' => 'en', 'name' => 'English', 'native' => 'English', 'dir' => 'ltr'],
                    ],
                    'categories' => [
                        ['slug' => 'technology', 'label' => 'Technology'],
                    ],
                ]);
            }

            if (str_contains($url, '/blog/missing-story')) {
                return Http::response(['message' => 'Not found'], 404);
            }

            if (preg_match('#/blog/([A-Za-z0-9\-]+)$#', parse_url($url, PHP_URL_PATH) ?? '', $matches)) {
                return Http::response([
                    'ok' => true,
                    'post' => $this->detail($matches[1]),
                    'related' => [$this->card('related-story', 'Related Story')],
                    'related_tools' => [
                        ['name' => 'GST Calculator', 'url' => '/gst-calculator'],
                    ],
                ]);
            }

            $query = [];
            parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $query);

            if (($query['category'] ?? null) === 'unknown-topic') {
                return Http::response(['message' => 'Not found'], 404);
            }

            $posts = [$this->card('second-story', 'Second Story')];
            if (($query['q'] ?? '') === 'gst') {
                $posts = [$this->card('gst-guide', 'Searchable GST Guide')];
            }

            return Http::response([
                'ok' => true,
                'language' => $query['lang'] ?? 'all',
                'featured' => $this->card('featured-story', 'Featured Story'),
                'posts' => $posts,
                'popular' => [$this->card('popular-story', 'Popular Story', 900)],
                'categories' => [
                    ['slug' => 'technology', 'label' => 'Technology', 'total' => 4],
                ],
                'meta' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 12,
                    'total' => 2,
                ],
            ]);
        });
    }
    

    public function test_robots_allows_google_to_crawl(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee("Allow: /\n", false)
            ->assertDontSee('Disallow: /', false);
    }

    public function test_home_renders_api_stories(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Featured Story')
            ->assertSee('Second Story')
            ->assertSee('Popular Story')
            ->assertSee('images/logo-header.png', false)
            ->assertSee('favicon.ico', false)
            ->assertSee('noindex, follow', false);
    }

    public function test_article_page_uses_api_content_and_legacy_canonical(): void
    {
        $this->get('/featured-story')
            ->assertOk()
            ->assertSee('Featured Story')
            ->assertSee('GST Calculator')
            ->assertSee('https://toolnests.in/blog/featured-story', false)
            ->assertSee('Article body from the API');
    }

    public function test_search_uses_query_parameter(): void
    {
        $this->get('/search?q=gst')
            ->assertOk()
            ->assertSee('Searchable GST Guide');
    }

    public function test_missing_article_returns_not_found(): void
    {
        $this->get('/missing-story')->assertNotFound();
    }

    public function test_adsense_units_render_when_enabled(): void
    {
        config([
            'toolnests.ads.enabled' => true,
            'toolnests.ads.client' => 'ca-pub-5594378889255861',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('google-adsense-account', false)
            ->assertSee('ca-pub-5594378889255861', false)
            ->assertSee('adsbygoogle', false)
            ->assertSee('pagead2.googlesyndication.com/pagead/js/adsbygoogle.js', false);

        $this->get('/featured-story')
            ->assertOk()
            ->assertSee('data-ad-slot="9497213420"', false)
            ->assertSee('GST Calculator');

        $this->get('/ads.txt')
            ->assertOk()
            ->assertSee('pub-5594378889255861', false);

        $this->get('/google78638dbef13b59ff.html')
            ->assertOk()
            ->assertSee('google-site-verification: google78638dbef13b59ff.html', false);
    }

    public function test_newsletter_subscription_is_stored_locally(): void
    {
        $this->from('/')->post('/newsletter', ['email' => 'reader@example.com'])
            ->assertRedirect('/');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function card(string $slug, string $title, int $views = 12): array
    {
        return [
            'id' => 1,
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $title.' excerpt',
            'category' => 'technology',
            'category_label' => 'Technology',
            'language' => 'en',
            'language_label' => 'English',
            'image_url' => 'https://toolnests.in/images/blog/demo.jpg',
            'views' => $views,
            'reading_time' => 4,
            'published_at' => '2026-12-24T08:03:49+00:00',
            'updated_at' => '2026-12-24T16:24:58+00:00',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function detail(string $slug): array
    {
        return [
            ...$this->card($slug, 'Featured Story'),
            'content_html' => '<h1>Featured Story</h1><p>Article body from the API</p>',
            'meta_title' => 'Featured Story',
            'meta_description' => 'A featured article',
            'keywords' => 'featured',
            'dir' => 'ltr',
            'show_ads' => ['top' => false, 'mid' => true, 'bottom' => false],
        ];
    }
}
